<?php
require_once 'config.php';
require_once 'tapertel_helper.php';
kotelezo_bejelentkezes();

$uzenet = '';
$hiba = '';

// Hiányzó tápérték-oszlopok automatikus pótlása, ha még nem léteznek
$oszlopok = [];
try {
    $oszlopok = $pdo->query("SHOW COLUMNS FROM alapanyagok")->fetchAll(PDO::FETCH_COLUMN);
    foreach (['kaloria', 'feherje', 'szenhidrat'] as $ujOszlop) {
        if (!in_array($ujOszlop, $oszlopok, true)) {
            $pdo->exec("ALTER TABLE alapanyagok ADD COLUMN `{$ujOszlop}` DOUBLE DEFAULT 0");
        }
    }
    $oszlopok = $pdo->query("SHOW COLUMNS FROM alapanyagok")->fetchAll(PDO::FETCH_COLUMN);
} catch (Throwable $e) {
    $hiba = 'Az alapanyagok tábla előkészítése sikertelen: ' . $e->getMessage();
}

$hasKal = in_array('kaloria', $oszlopok, true);
$hasFeh = in_array('feherje', $oszlopok, true);
$hasSze = in_array('szenhidrat', $oszlopok, true);

// 1. Összes meglévő alapanyag automatikus kitöltése
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['akcio'] ?? '') === 'auto_frissit_mind') {
    try {
        $rows = $pdo->query("SELECT id, nev FROM alapanyagok")->fetchAll();
        $frissitett = 0;

        foreach ($rows as $r) {
            $id = intval($r['id']);
            $nev = (string)($r['nev'] ?? '');
            $t = alapanyag_alapertelmezett_tapertek($nev);

            $sets = [];
            $params = [];
            if ($hasKal) { $sets[] = "kaloria = ?"; $params[] = $t['kaloria']; }
            if ($hasFeh) { $sets[] = "feherje = ?"; $params[] = $t['feherje']; }
            if ($hasSze) { $sets[] = "szenhidrat = ?"; $params[] = $t['szenhidrat']; }

            if (!empty($sets)) {
                $params[] = $id;
                $stmt = $pdo->prepare("UPDATE alapanyagok SET " . implode(', ', $sets) . " WHERE id = ?");
                $stmt->execute($params);
                $frissitett++;
            }
        }
        $uzenet = "Sikeresen frissítve {$frissitett} alapanyag tápértéke (100 g / 100 ml-re vetítve).";
    } catch (Throwable $e) {
        $hiba = 'Hiba a tömeges frissítés során: ' . $e->getMessage();
    }
}

// 2. Új alapanyag hozzáadása automatikus kitöltéssel
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['akcio'] ?? '') === 'uj_alapanyag') {
    $nev = trim($_POST['nev'] ?? '');
    if ($nev === '') {
        $hiba = 'Add meg az alapanyag nevét.';
    } else {
        $becsult = alapanyag_alapertelmezett_tapertek($nev);

        $kalInput = trim($_POST['kaloria'] ?? '');
        $fehInput = trim($_POST['feherje'] ?? '');
        $szeInput = trim($_POST['szenhidrat'] ?? '');

        $kal = ($kalInput !== '' && is_numeric(str_replace(',', '.', $kalInput)))
            ? floatval(str_replace(',', '.', $kalInput))
            : $becsult['kaloria'];

        $feh = ($fehInput !== '' && is_numeric(str_replace(',', '.', $fehInput)))
            ? floatval(str_replace(',', '.', $fehInput))
            : $becsult['feherje'];

        $sze = ($szeInput !== '' && is_numeric(str_replace(',', '.', $szeInput)))
            ? floatval(str_replace(',', '.', $szeInput))
            : $becsult['szenhidrat'];

        try {
            $cols = ['nev'];
            $vals = [$nev];
            if ($hasKal) { $cols[] = 'kaloria';    $vals[] = $kal; }
            if ($hasFeh) { $cols[] = 'feherje';    $vals[] = $feh; }
            if ($hasSze) { $cols[] = 'szenhidrat'; $vals[] = $sze; }

            $placeholders = implode(', ', array_fill(0, count($cols), '?'));
            $stmt = $pdo->prepare("INSERT INTO alapanyagok (" . implode(', ', $cols) . ") VALUES ({$placeholders})");
            $stmt->execute($vals);
            $uzenet = "Az alapanyag („{$nev}”) mentve automatikus tápértékekkel.";
        } catch (Throwable $e) {
            $hiba = 'Hiba az alapanyag mentésekor: ' . $e->getMessage();
        }
    }
}

$alapanyagok = [];
try {
    $alapanyagok = $pdo->query("SELECT * FROM alapanyagok ORDER BY nev ASC")->fetchAll();
} catch (Throwable $e) {
    if ($hiba === '') {
        $hiba = 'Hiba a lista betöltésekor: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alapanyagok – VitaChef</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .top-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
        .top-row h1 { margin: 0; color: var(--primary); font-size: 1.9rem; }
        .panel { background: #fff; border: 1px solid var(--border-soft); border-radius: var(--radius-md); padding: 22px; box-shadow: var(--shadow-sm); margin-bottom: 24px; }
        .add-grid { display: grid; grid-template-columns: 2fr repeat(3, 1fr) auto; gap: 12px; align-items: end; }
        @media (max-width: 820px) { .add-grid { grid-template-columns: 1fr; } }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label { font-size: 0.85rem; font-weight: 700; color: var(--text-dark); }
        .field input { padding: 10px 12px; border: 1px solid var(--border-soft); border-radius: 10px; font-family: inherit; font-size: 0.95rem; }
        table.data-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm); }
        table.data-table th, table.data-table td { padding: 13px 16px; text-align: left; border-bottom: 1px solid var(--border-soft); font-size: 0.92rem; }
        table.data-table th { background: #eef7f2; color: var(--primary); font-weight: 700; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-weight: 600; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-weight: 600; }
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
                <a href="recept.php" class="nav-link">Receptek</a>
                <a href="alapanyagok.php" class="nav-link active">Alapanyagok</a>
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
        <div class="top-row">
            <h1>Alapanyagok és tápértékek (100 g / 100 ml)</h1>
            <form method="POST" style="margin: 0;">
                <input type="hidden" name="akcio" value="auto_frissit_mind">
                <button type="submit" class="btn btn-secondary">⚡ Összes meglévő automatikus kitöltése</button>
            </form>
        </div>

        <?php if ($uzenet !== ''): ?>
            <div class="alert-ok"><?php echo htmlspecialchars($uzenet, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <?php if ($hiba !== ''): ?>
            <div class="alert-err"><?php echo htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <section class="panel">
            <h2 style="margin: 0 0 12px 0; font-size: 1.15rem; color: var(--primary);">Új alapanyag (üres tápérték esetén automatikusan kitölti)</h2>
            <form method="POST" class="add-grid">
                <input type="hidden" name="akcio" value="uj_alapanyag">
                <div class="field">
                    <label for="nev">Alapanyag neve</label>
                    <input type="text" id="nev" name="nev" required placeholder="pl. Zabpehely, Csirkemell, Banán">
                </div>
                <div class="field">
                    <label for="kaloria">Kalória (kcal)</label>
                    <input type="text" id="kaloria" name="kaloria" placeholder="Automatikus">
                </div>
                <div class="field">
                    <label for="feherje">Fehérje (g)</label>
                    <input type="text" id="feherje" name="feherje" placeholder="Automatikus">
                </div>
                <div class="field">
                    <label for="szenhidrat">Szénhidrát (g)</label>
                    <input type="text" id="szenhidrat" name="szenhidrat" placeholder="Automatikus">
                </div>
                <button type="submit" class="btn">+ Hozzáadás</button>
            </form>
        </section>

        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Alapanyag</th>
                        <th>Kalória (100 g)</th>
                        <th>Fehérje (100 g)</th>
                        <th>Szénhidrát (100 g)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alapanyagok as $a): ?>
                        <?php
                        $aNev = (string)($a['nev'] ?? '');
                        $becs = alapanyag_alapertelmezett_tapertek($aNev);
                        $kVal = ($hasKal && isset($a['kaloria']) && $a['kaloria'] !== null && floatval($a['kaloria']) > 0) ? floatval($a['kaloria']) : $becs['kaloria'];
                        $fVal = ($hasFeh && isset($a['feherje']) && $a['feherje'] !== null && floatval($a['feherje']) > 0) ? floatval($a['feherje']) : $becs['feherje'];
                        $sVal = ($hasSze && isset($a['szenhidrat']) && $a['szenhidrat'] !== null && floatval($a['szenhidrat']) > 0) ? floatval($a['szenhidrat']) : $becs['szenhidrat'];
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($aNev, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            <td><?php echo htmlspecialchars((string)$kVal, ENT_QUOTES, 'UTF-8'); ?> kcal</td>
                            <td><?php echo htmlspecialchars((string)$fVal, ENT_QUOTES, 'UTF-8'); ?> g</td>
                            <td><?php echo htmlspecialchars((string)$sVal, ENT_QUOTES, 'UTF-8'); ?> g</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>