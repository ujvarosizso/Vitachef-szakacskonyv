<?php
require_once 'config.php';
kotelezo_bejelentkezes();

$user_id = intval($_SESSION['user_id'] ?? 0);

// 1. Recept hozzávalóinak hozzáadása a bevásárlólistához
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'add_recipe') {
        $recept_id = intval($_POST['recept_id'] ?? 0);
        $adag_szorzo = max(0.25, floatval($_POST['adag_szorzo'] ?? 1));

        if ($recept_id > 0) {
            $stmt = $pdo->prepare("
                SELECT ra.mennyiseg, ra.egyseg, a.nev
                FROM recept_alapanyagok ra
                JOIN alapanyagok a ON ra.alapanyag_id = a.id
                WHERE ra.recept_id = ?
            ");
            $stmt->execute([$recept_id]);
            $hozzavalok = $stmt->fetchAll();

            $ins = $pdo->prepare("
                INSERT INTO bevasarlolista (user_id, nev, mennyiseg, egyseg, pipalva)
                VALUES (?, ?, ?, ?, 0)
            ");

            foreach ($hozzavalok as $h) {
                $menny = is_numeric($h['mennyiseg']) ? round(floatval($h['mennyiseg']) * $adag_szorzo, 2) : null;
                $ins->execute([$user_id, $h['nev'], $menny, $h['egyseg']]);
            }
        }
        header('Location: bevasarlolista.php');
        exit;
    }

    if ($action === 'add_item') {
        $nev = trim($_POST['nev'] ?? '');
        $menny_raw = trim($_POST['mennyiseg'] ?? '');
        $mennyiseg = ($menny_raw !== '' && is_numeric($menny_raw)) ? floatval($menny_raw) : null;
        $egyseg = trim($_POST['egyseg'] ?? '');
        $egyseg = $egyseg !== '' ? $egyseg : null;

        if ($nev !== '') {
            $ins = $pdo->prepare("
                INSERT INTO bevasarlolista (user_id, nev, mennyiseg, egyseg, pipalva)
                VALUES (?, ?, ?, ?, 0)
            ");
            $ins->execute([$user_id, $nev, $mennyiseg, $egyseg]);
        }
        header('Location: bevasarlolista.php');
        exit;
    }

    if ($action === 'toggle') {
        $item_id = intval($_POST['item_id'] ?? 0);
        if ($item_id > 0) {
            $upd = $pdo->prepare("
                UPDATE bevasarlolista
                SET pipalva = IF(pipalva = 1, 0, 1)
                WHERE id = ? AND user_id = ?
            ");
            $upd->execute([$item_id, $user_id]);
        }
        header('Location: bevasarlolista.php');
        exit;
    }

    if ($action === 'delete_item') {
        $item_id = intval($_POST['item_id'] ?? 0);
        if ($item_id > 0) {
            $del = $pdo->prepare("DELETE FROM bevasarlolista WHERE id = ? AND user_id = ?");
            $del->execute([$item_id, $user_id]);
        }
        header('Location: bevasarlolista.php');
        exit;
    }

    if ($action === 'clear_checked') {
        $del = $pdo->prepare("DELETE FROM bevasarlolista WHERE user_id = ? AND pipalva = 1");
        $del->execute([$user_id]);
        header('Location: bevasarlolista.php');
        exit;
    }
}

$recept_lista = $pdo->query("SELECT id, nev FROM receptek ORDER BY nev ASC")->fetchAll();

$stmt = $pdo->prepare("
    SELECT id, nev, mennyiseg, egyseg, pipalva
    FROM bevasarlolista
    WHERE user_id = ?
    ORDER BY pipalva ASC, id DESC
");
$stmt->execute([$user_id]);
$tetelek = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bevásárlólista - VitaChef</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 860px; margin: 30px auto; background: #ffffff; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e0e0e0; padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        h1 { color: #2e7d32; margin: 0; font-size: 1.7rem; }
        h2 { font-size: 1.15rem; margin: 0 0 12px 0; color: #1b5e20; }
        .btn { background-color: #2e7d32; color: #fff; border: none; padding: 9px 15px; border-radius: 6px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 6px; }
        .btn:hover { background-color: #1b5e20; }
        .btn-secondary { background-color: #757575; }
        .btn-secondary:hover { background-color: #616161; }
        .btn-danger { background-color: #d32f2f; }
        .btn-danger:hover { background-color: #b71c1c; }
        .panel { background: #f9fbf9; border: 1px solid #d7e7d8; border-radius: 10px; padding: 18px; margin-bottom: 20px; }
        .inline-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .inline-form select, .inline-form input { padding: 9px 11px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; }
        .inline-form select { min-width: 220px; flex: 1; }
        .item-list { list-style: none; padding: 0; margin: 0; }
        .item-row { display: flex; justify-content: space-between; align-items: center; padding: 11px 14px; border-bottom: 1px solid #eee; gap: 12px; }
        .item-row:last-child { border-bottom: none; }
        .item-left { display: flex; align-items: center; gap: 10px; flex: 1; }
        .item-text.done { text-decoration: line-through; color: #888; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h1>Bevásárlólista</h1>
            <a href="index.php" class="btn btn-secondary">&larr; Vissza a Főmenühöz</a>
        </div>

        <div class="panel">
            <h2>Hozzávalók betöltése receptből</h2>
            <form method="POST" class="inline-form">
                <input type="hidden" name="action" value="add_recipe">
                <select name="recept_id" required>
                    <option value="">-- Válassz receptet --</option>
                    <?php foreach ($recept_lista as $rec): ?>
                        <option value="<?php echo intval($rec['id']); ?>"><?php echo htmlspecialchars($rec['nev']); ?></option>
                    <?php endforeach; ?>
                </select>
                <label>
                    Szorzó:
                    <input type="number" name="adag_szorzo" step="0.25" min="0.25" max="20" value="1" style="width: 85px;">
                </label>
                <button type="submit" class="btn">Hozzáadás a listához</button>
            </form>
        </div>

        <div class="panel">
            <h2>Új tétel kézi felvétele</h2>
            <form method="POST" class="inline-form">
                <input type="hidden" name="action" value="add_item">
                <input type="text" name="nev" placeholder="Tétel neve (pl. Tej)" required style="flex: 2; min-width: 180px;">
                <input type="number" name="mennyiseg" step="0.01" placeholder="Mennyiség" style="width: 110px;">
                <input type="text" name="egyseg" placeholder="Egység (pl. l, g, db)" style="width: 120px;">
                <button type="submit" class="btn">Felvétel</button>
            </form>
        </div>

        <div class="panel">
            <div class="toolbar">
                <h2 style="margin: 0;">Tételek (<?php echo count($tetelek); ?>)</h2>
                <?php if (!empty($tetelek)): ?>
                    <form method="POST" style="margin: 0;">
                        <input type="hidden" name="action" value="clear_checked">
                        <button type="submit" class="btn btn-danger">Kipipáltak törlése</button>
                    </form>
                <?php endif; ?>
            </div>

            <?php if (empty($tetelek)): ?>
                <p style="color: #666; margin: 10px 0;">A bevásárlólista jelenleg üres.</p>
            <?php else: ?>
                <ul class="item-list">
                    <?php foreach ($tetelek as $t): ?>
                        <?php
                        $menny_str = '';
                        if ($t['mennyiseg'] !== null && $t['mennyiseg'] !== '') {
                            $menny_str = rtrim(rtrim(number_format((float)$t['mennyiseg'], 2, '.', ''), '0'), '.');
                        }
                        $reszletek = trim($menny_str . ' ' . ($t['egyseg'] ?? ''));
                        ?>
                        <li class="item-row">
                            <div class="item-left">
                                <form method="POST" style="margin: 0;">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="item_id" value="<?php echo intval($t['id']); ?>">
                                    <input type="checkbox" onchange="this.form.submit()" <?php echo !empty($t['pipalva']) ? 'checked' : ''; ?>>
                                </form>
                                <span class="item-text <?php echo !empty($t['pipalva']) ? 'done' : ''; ?>">
                                    <strong><?php echo htmlspecialchars($t['nev']); ?></strong>
                                    <?php if ($reszletek !== ''): ?>
                                        – <?php echo htmlspecialchars($reszletek); ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <form method="POST" style="margin: 0;">
                                <input type="hidden" name="action" value="delete_item">
                                <input type="hidden" name="item_id" value="<?php echo intval($t['id']); ?>">
                                <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 0.8rem;">Törlés</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>