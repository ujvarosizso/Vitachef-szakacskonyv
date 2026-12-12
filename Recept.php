<?php
require_once 'config.php';
kotelezo_bejelentkezes();

$kereses = trim($_GET['kereses'] ?? '');
$aktiv_kat = trim($_GET['kat'] ?? '');
$kivalasztott_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$oszlopok = [];
try {
    $oszlopok = $pdo->query("SHOW COLUMNS FROM receptek")->fetchAll(PDO::FETCH_COLUMN);
} catch (Throwable $e) {
    $oszlopok = [];
}

$has = function (string $col) use ($oszlopok): bool {
    return in_array($col, $oszlopok, true);
};

function getVal(array $row, array $candidates, string $default = ''): string {
    foreach ($candidates as $c) {
        if (array_key_exists($c, $row) && $row[$c] !== null && trim((string)$row[$c]) !== '') {
            return trim((string)$row[$c]);
        }
    }
    return $default;
}

function getBool(array $row, array $candidates): bool {
    foreach ($candidates as $c) {
        if (array_key_exists($c, $row)) {
            $v = $row[$c];
            if (is_bool($v)) return $v;
            if (is_numeric($v)) return intval($v) === 1;
            $s = mb_strtolower(trim((string)$v), 'UTF-8');
            if (in_array($s, ['1', 'igen', 'true', 'yes', 'van'], true)) return true;
        }
    }
    return false;
}

$hiba = '';
$egy_recept = null;
$hozzavalok = [];
$receptek = [];

// Feltolto JOIN összeállítása, ha van hozzá oszlop és felhasznalok tábla
$join = "";
$feltoltoSelect = "";
$fk = $has('feltolto_id') ? 'r.feltolto_id' : ($has('user_id') ? 'r.user_id' : ($has('felhasznalo_id') ? 'r.felhasznalo_id' : ''));
if ($fk !== '') {
    try {
        $userCols = $pdo->query("SHOW COLUMNS FROM felhasznalok")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('id', $userCols, true)) {
            $nameExpr = "NULL";
            foreach (['nev', 'name', 'teljes_nev', 'username', 'felhasznalonev', 'email'] as $uc) {
                if (in_array($uc, $userCols, true)) {
                    $nameExpr = "u.$uc";
                    break;
                }
            }
            $feltoltoSelect = ", $nameExpr AS feltolto_nev";
            $join = " LEFT JOIN felhasznalok u ON $fk = u.id";
        }
    } catch (Throwable $e) {
        // Ha nincs felhasznalok tábla, a receptek attól még betöltődnek
    }
}

if ($kivalasztott_id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT r.*{$feltoltoSelect} FROM receptek r{$join} WHERE r.id = ? LIMIT 1");
        $stmt->execute([$kivalasztott_id]);
        $egy_recept = $stmt->fetch();

        if (!$egy_recept) {
            $hiba = 'A keresett recept nem található az adatbázisban.';
        } else {
            // Hozzávalók lekérdezése a recept_alapanyagok és alapanyagok táblákból, ha léteznek
            try {
                $raCols = $pdo->query("SHOW COLUMNS FROM recept_alapanyagok")->fetchAll(PDO::FETCH_COLUMN);
                $recCol = in_array('recept_id', $raCols, true) ? 'recept_id' : (in_array('recipe_id', $raCols, true) ? 'recipe_id' : '');
                $alapCol = in_array('alapanyag_id', $raCols, true) ? 'alapanyag_id' : (in_array('ingredient_id', $raCols, true) ? 'ingredient_id' : '');

                if ($recCol !== '' && $alapCol !== '') {
                    $mennyExpr = in_array('mennyiseg', $raCols, true) ? 'ra.mennyiseg' : 'NULL';
                    $egysegExpr = in_array('egyseg', $raCols, true) ? 'ra.egyseg' : "''";

                    $sqlH = "
                        SELECT a.nev AS alapanyag_nev, {$mennyExpr} AS mennyiseg, {$egysegExpr} AS egyseg
                        FROM recept_alapanyagok ra
                        LEFT JOIN alapanyagok a ON ra.{$alapCol} = a.id
                        WHERE ra.{$recCol} = ?
                    ";
                    $stmtH = $pdo->prepare($sqlH);
                    $stmtH->execute([$kivalasztott_id]);
                    $hozzavalok = $stmtH->fetchAll();
                }
            } catch (Throwable $e) {
                $hozzavalok = [];
            }
        }
    } catch (Throwable $e) {
        $hiba = 'Hiba történt a recept megnyitásakor: ' . $e->getMessage();
    }
} else {
    try {
        $sql = "SELECT r.*{$feltoltoSelect} FROM receptek r{$join}";

        $params = [];
        $conditions = [];

        if ($aktiv_kat !== '') {
            $katParts = [];
            foreach (['etkezes', 'etkezes_tipusa', 'kategoria', 'tipus'] as $col) {
                if ($has($col)) {
                    $katParts[] = "r.$col LIKE ?";
                    $params[] = '%' . $aktiv_kat . '%';
                }
            }
            if (!empty($katParts)) {
                $conditions[] = "(" . implode(" OR ", $katParts) . ")";
            }
        }

        if ($kereses !== '') {
            $like = '%' . $kereses . '%';
            $whereParts = [];

            foreach (['nev', 'cim', 'kategoria', 'etkezes', 'etkezes_tipusa', 'tipus', 'feltolto', 'leiras', 'elkeszites'] as $col) {
                if ($has($col)) {
                    $whereParts[] = "r.$col LIKE ?";
                    $params[] = $like;
                }
            }

            if ($join !== '') {
                $whereParts[] = "u.nev LIKE ?";
                $params[] = $like;
            }

            $norm = mb_strtolower($kereses, 'UTF-8');
            if (str_contains($norm, 'glutén') || str_contains($norm, 'gluten')) {
                foreach (['glutenmentes', 'gluten_mentes'] as $dc) {
                    if ($has($dc)) $whereParts[] = "r.$dc = 1";
                }
            }
            if (str_contains($norm, 'tej')) {
                foreach (['tejmentes', 'tej_mentes'] as $dc) {
                    if ($has($dc)) $whereParts[] = "r.$dc = 1";
                }
            }
            if (str_contains($norm, 'cukor')) {
                foreach (['cukormentes', 'cukor_mentes'] as $dc) {
                    if ($has($dc)) $whereParts[] = "r.$dc = 1";
                }
            }

            if (!empty($whereParts)) {
                $conditions[] = "(" . implode(" OR ", $whereParts) . ")";
            }
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        if ($has('id')) {
            $sql .= " ORDER BY r.id DESC";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $receptek = $stmt->fetchAll();
    } catch (Throwable $e) {
        $hiba = 'Hiba történt a receptek betöltésekor: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptek - VitaChef</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; }
        .section-header h1 { margin: 0; color: var(--primary); font-size: 1.9rem; }
        .filter-bar { background: #ffffff; border: 1px solid var(--border-soft); border-radius: var(--radius-md); padding: 18px; margin-bottom: 24px; box-shadow: var(--shadow-sm); }
        .search-row { display: flex; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
        .search-input { flex: 1; min-width: 220px; padding: 11px 14px; border: 1px solid var(--border-soft); border-radius: 10px; font-size: 0.95rem; font-family: inherit; }
        .search-input:focus { outline: none; border-color: var(--primary-light); }
        .chip-group { display: flex; gap: 8px; flex-wrap: wrap; }
        .chip { text-decoration: none; padding: 6px 14px; border-radius: 999px; font-size: 0.85rem; font-weight: 600; background: #f1f5f3; color: var(--text-muted); border: 1px solid transparent; transition: all 0.2s ease; }
        .chip:hover, .chip.active { background: #d8f3dc; color: var(--primary); border-color: #95d5b2; }
        .recipe-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 22px; }
        .recipe-card { background: #ffffff; border: 1px solid var(--border-soft); border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .recipe-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
        .card-top-accent { height: 6px; background: linear-gradient(90deg, var(--primary) 0%, var(--primary-light) 100%); }
        .card-body { padding: 20px 22px; flex: 1; }
        .meal-badge { display: inline-block; background: #e8f5ee; color: var(--primary-mid); font-size: 0.78rem; font-weight: 700; padding: 4px 10px; border-radius: 999px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.03em; }
        .recipe-title { margin: 0 0 12px 0; color: var(--text-dark); font-size: 1.25rem; line-height: 1.3; }
        .meta-row { font-size: 0.9rem; color: var(--text-muted); margin-bottom: 5px; }
        .diet-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
        .diet-pill { background: #fdf0ed; color: #c2410c; border: 1px solid #fed7aa; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; }
        .card-footer { padding: 0 22px 20px; }
        .card-footer .btn { width: 100%; }

        /* Részletes recept nézet */
        .detail-card { background: #ffffff; border: 1px solid var(--border-soft); border-radius: var(--radius-lg); padding: 30px; box-shadow: var(--shadow-md); }
        .detail-meta { display: flex; flex-wrap: wrap; gap: 14px; margin: 14px 0 20px; color: var(--text-muted); font-size: 0.95rem; }
        .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin-top: 20px; }
        .detail-box { background: #f8faf9; border: 1px solid var(--border-soft); border-radius: var(--radius-md); padding: 20px; }
        .detail-box h2 { margin: 0 0 12px 0; font-size: 1.15rem; color: var(--primary); }
        .ing-list { margin: 0; padding-left: 18px; line-height: 1.7; }
        .leiras-szoveg { white-space: pre-line; line-height: 1.65; color: var(--text-dark); margin: 0; }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="index.php" class="brand">
                <span class="brand-badge">🥗</span>
                <span>VitaChef</span>
            </a>

            <nav class="nav-links">
                <a href="index.php" class="nav-link">Főmenü</a>
                <a href="recept.php" class="nav-link active">Receptek</a>
                <a href="alapanyagok.php" class="nav-link">Alapanyagok</a>
                <a href="bevasarlolista.php" class="nav-link">Bevásárlólista</a>
                <a href="stopper.php" class="nav-link">Stopper</a>
            </nav>

            <div class="user-pill">
                <span><strong><?php echo htmlspecialchars($_SESSION['user_email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong></span>
                <a href="kijelentkezes.php" class="logout-btn">Kijelentkezés</a>
            </div>
        </div>
    </header>

    <main class="page-wrap">
        <?php if ($hiba !== ''): ?>
            <div style="background:#fee2e2;color:#991b1b;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-weight:600;">
                <?php echo htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <?php if ($egy_recept): ?>
            <?php
            $rNev = getVal($egy_recept, ['nev', 'cim'], 'Névtelen recept');
            $rEtkezes = getVal($egy_recept, ['etkezes', 'etkezes_tipusa', 'kategoria', 'tipus'], '');
            $rIdoRaw = getVal($egy_recept, ['elkeszitesi_ido', 'ido', 'ido_perc'], '');
            $rIdo = $rIdoRaw !== '' ? (is_numeric($rIdoRaw) ? $rIdoRaw . ' perc' : $rIdoRaw) : '';
            $rAdag = getVal($egy_recept, ['adag', 'adagok'], '');
            $rFeltolto = getVal($egy_recept, ['feltolto_nev', 'feltolto', 'szerzo'], 'Ismeretlen');
            $rLeiras = getVal($egy_recept, ['leiras', 'elkeszites', 'leírás'], 'Nincs megadva elkészítési leírás.');

            $rGluten = getBool($egy_recept, ['glutenmentes', 'gluten_mentes']);
            $rTej    = getBool($egy_recept, ['tejmentes', 'tej_mentes']);
            $rCukor  = getBool($egy_recept, ['cukormentes', 'cukor_mentes']);
            ?>
            <div class="section-header">
                <a href="recept.php" class="btn btn-secondary">&larr; Vissza a receptekhez</a>
                <a href="Recept_hozzaadas.php" class="btn">+ Új recept</a>
            </div>

            <article class="detail-card">
                <?php if ($rEtkezes !== ''): ?>
                    <span class="meal-badge"><?php echo htmlspecialchars($rEtkezes, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>

                <h1 style="margin: 0; color: var(--primary); font-size: 2rem;"><?php echo htmlspecialchars($rNev, ENT_QUOTES, 'UTF-8'); ?></h1>

                <div class="detail-meta">
                    <?php if ($rIdo !== ''): ?>
                        <span>⏱️ <strong>Elkészítési idő:</strong> <?php echo htmlspecialchars($rIdo, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                    <?php if ($rAdag !== ''): ?>
                        <span>🍽️ <strong>Adag:</strong> <?php echo htmlspecialchars($rAdag, ENT_QUOTES, 'UTF-8'); ?> fő</span>
                    <?php endif; ?>
                    <span>👩‍🍳 <strong>Feltöltő:</strong> <?php echo htmlspecialchars($rFeltolto, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <div class="diet-tags" style="margin-top: 0;">
                    <?php if ($rGluten): ?><span class="diet-pill">Gluténmentes</span><?php endif; ?>
                    <?php if ($rTej): ?><span class="diet-pill">Tejmentes</span><?php endif; ?>
                    <?php if ($rCukor): ?><span class="diet-pill">Cukormentes</span><?php endif; ?>
                </div>

                <div class="detail-grid">
                    <div class="detail-box">
                        <h2>Hozzávalók</h2>
                        <?php if (empty($hozzavalok)): ?>
                            <p style="color: var(--text-muted); margin: 0;">Nincsenek rögzített hozzávalók ehhez a recepthez.</p>
                        <?php else: ?>
                            <ul class="ing-list">
                                <?php foreach ($hozzavalok as $h): ?>
                                    <?php
                                    $hNev = trim((string)($h['alapanyag_nev'] ?? ''));
                                    $hMenny = $h['mennyiseg'] !== null && $h['mennyiseg'] !== '' ? trim((string)$h['mennyiseg']) : '';
                                    $hEgyseg = trim((string)($h['egyseg'] ?? ''));
                                    $mennyText = trim($hMenny . ' ' . $hEgyseg);
                                    ?>
                                    <li>
                                        <strong><?php echo htmlspecialchars($hNev, ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <?php if ($mennyText !== ''): ?>
                                            – <?php echo htmlspecialchars($mennyText, ENT_QUOTES, 'UTF-8'); ?>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <div class="detail-box">
                        <h2>Elkészítés</h2>
                        <p class="leiras-szoveg"><?php echo htmlspecialchars($rLeiras, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
            </article>
        <?php elseif ($kivalasztott_id === 0): ?>
            <div class="section-header">
                <h1>Receptgyűjtemény</h1>
                <a href="Recept_hozzaadas.php" class="btn">+ Új recept felvétele</a>
            </div>

            <div class="filter-bar">
                <form method="GET" class="search-row">
                    <?php if ($aktiv_kat !== ''): ?>
                        <input type="hidden" name="kat" value="<?php echo htmlspecialchars($aktiv_kat, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>
                    <input
                        type="text"
                        name="kereses"
                        class="search-input"
                        value="<?php echo htmlspecialchars($kereses, ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="Keresés név, étkezés vagy diéta alapján (pl. gluténmentes, vacsora)..."
                    >
                    <button type="submit" class="btn">Keresés</button>
                    <?php if ($kereses !== '' || $aktiv_kat !== ''): ?>
                        <a href="recept.php" class="btn btn-secondary">Szűrők törlése</a>
                    <?php endif; ?>
                </form>

                <div class="chip-group">
                    <?php
                    $szurok = ['', 'Reggeli', 'Ebéd', 'Vacsora', 'Leves', 'Desszert'];
                    foreach ($szurok as $sz):
                        $cimke = $sz === '' ? 'Összes recept' : $sz;
                        $activeClass = ($aktiv_kat === $sz) ? 'active' : '';
                        $url = 'recept.php' . ($sz !== '' ? '?kat=' . urlencode($sz) : '');
                    ?>
                        <a href="<?php echo $url; ?>" class="chip <?php echo $activeClass; ?>">
                            <?php echo htmlspecialchars($cimke, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if (empty($receptek)): ?>
                <p style="color: var(--text-muted);">Nincs megjeleníthető recept a megadott feltételekkel.</p>
            <?php else: ?>
                <div class="recipe-grid">
                    <?php foreach ($receptek as $rec): ?>
                        <?php
                        $id = intval($rec['id'] ?? 0);
                        $nev = getVal($rec, ['nev', 'cim'], 'Névtelen recept');
                        $etkezes = getVal($rec, ['etkezes', 'etkezes_tipusa', 'kategoria', 'tipus'], '');
                        $idoRaw = getVal($rec, ['elkeszitesi_ido', 'ido', 'ido_perc'], '');
                        $idoText = $idoRaw !== '' ? (is_numeric($idoRaw) ? $idoRaw . ' perc' : $idoRaw) : '';
                        $feltolto = getVal($rec, ['feltolto_nev', 'feltolto', 'szerzo'], 'Ismeretlen');

                        $glutenMentes = getBool($rec, ['glutenmentes', 'gluten_mentes']);
                        $tejMentes    = getBool($rec, ['tejmentes', 'tej_mentes']);
                        $cukorMentes  = getBool($rec, ['cukormentes', 'cukor_mentes']);
                        ?>
                        <article class="recipe-card">
                            <div>
                                <div class="card-top-accent"></div>
                                <div class="card-body">
                                    <?php if ($etkezes !== ''): ?>
                                        <span class="meal-badge"><?php echo htmlspecialchars($etkezes, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php endif; ?>

                                    <h2 class="recipe-title"><?php echo htmlspecialchars($nev, ENT_QUOTES, 'UTF-8'); ?></h2>

                                    <?php if ($idoText !== ''): ?>
                                        <div class="meta-row">⏱️ <strong>Elkészítés:</strong> <?php echo htmlspecialchars($idoText, ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php endif; ?>
                                    <div class="meta-row">👩‍🍳 <strong>Feltöltő:</strong> <?php echo htmlspecialchars($feltolto, ENT_QUOTES, 'UTF-8'); ?></div>

                                    <div class="diet-tags">
                                        <?php if ($glutenMentes): ?><span class="diet-pill">Gluténmentes</span><?php endif; ?>
                                        <?php if ($tejMentes): ?><span class="diet-pill">Tejmentes</span><?php endif; ?>
                                        <?php if ($cukorMentes): ?><span class="diet-pill">Cukormentes</span><?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <a href="recept.php?id=<?php echo $id; ?>" class="btn">Recept megnyitása</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>