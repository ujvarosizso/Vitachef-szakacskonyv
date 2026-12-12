<?php
require_once 'config.php';

$hiba = "";
$siker = "";

if (isset($_GET['torles_id'])) {
    $del_id = intval($_GET['torles_id']);
    
    $r_chk = $pdo->prepare("SELECT id FROM receptek WHERE id = ?");
    $r_chk->execute([$del_id]);
    
    if ($r_chk->fetchColumn() === false) {
        $hiba = "A törölni kívánt recept nem található!";
    } else {
        $pdo->prepare("DELETE FROM recept_alapanyagok WHERE recept_id = ?")->execute([$del_id]);
        $pdo->prepare("DELETE FROM receptek WHERE id = ?")->execute([$del_id]);
        $siker = "A recept sikeresen törölve.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['csoportos_torles_ids'])) {
    $torlendo_tomb = $_POST['kijelolt_receptek'] ?? [];
    if (!empty($torlendo_tomb)) {
        $torolve_db = 0;
        foreach ($torlendo_tomb as $rid) {
            $rid = intval($rid);
            $r_chk = $pdo->prepare("SELECT id FROM receptek WHERE id = ?");
            $r_chk->execute([$rid]);
            
            if ($r_chk->fetchColumn() !== false) {
                $pdo->prepare("DELETE FROM recept_alapanyagok WHERE recept_id = ?")->execute([$rid]);
                $pdo->prepare("DELETE FROM receptek WHERE id = ?")->execute([$rid]);
                $torolve_db++;
            }
        }
        $siker = "$torolve_db darab kijelölt recept sikeresen törölve.";
    } else {
        $hiba = "Nem jelöltél ki egyetlen receptet sem a törléshez!";
    }
}

$limit = 10;
$osszes_db = $pdo->query("SELECT COUNT(*) FROM receptek")->fetchColumn();

$osszes_oldal = max(1, ceil($osszes_db / $limit));
$oldal = intval($_GET['oldal'] ?? 1);
if ($oldal < 1) { $oldal = 1; }
if ($oldal > $osszes_oldal) { $oldal = $osszes_oldal; }
$offset = ($oldal - 1) * $limit;

$stmt_list = $pdo->prepare("SELECT * FROM receptek ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt_list->bindValue(1, $limit, PDO::PARAM_INT);
$stmt_list->bindValue(2, $offset, PDO::PARAM_INT);
$stmt_list->execute();
$receptek = $stmt_list->fetchAll();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Receptek - VitaChef</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 1050px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .nav-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        h1 { color: #2e7d32; margin-top: 0; }
        .btn { background-color: #4caf50; color: white; padding: 8px 15px; text-decoration: none; border-radius: 6px; font-weight: bold; border: none; cursor: pointer; display: inline-block; font-size: 0.9rem; }
        .btn:hover { background-color: #388e3c; }
        .btn-secondary { background-color: #757575; }
        .btn-secondary:hover { background-color: #616161; }
        .btn-danger { background-color: #d32f2f; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .btn-danger:hover { background-color: #c62828; }
        .btn-view { background-color: #0288d1; color: white; text-decoration: none; border-radius: 4px; }
        .btn-view:hover { background-color: #0277bd; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px; table-layout: fixed; }
        th, td { border: 1px solid #ddd; padding: 12px 10px; text-align: left; vertical-align: middle; overflow: hidden; }
        th { background-color: #f1f8e9; color: #2e7d32; }
        
        .pagination-bar { background: #f9f9f9; padding: 12px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: center; align-items: center; gap: 8px; flex-wrap: wrap; border: 1px solid #ddd; }
        
        .alert-error { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-weight: bold; }
        .alert-success { background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-weight: bold; }

        .allando-ikon { display: inline-block; font-size: 2.5rem; vertical-align: middle; margin-right: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-bar">
            <a href="index.php" class="btn btn-secondary">&larr; Vissza a főmenübe</a>
        </div>

        <div style="display: flex; align-items: center; margin-bottom: 20px;">
            <span class="allando-ikon">📖</span>
            <h1 style="margin: 0;">Receptek listája</h1>
        </div>

        <?php if (!empty($hiba)): ?>
            <div class="alert-error"><?php echo htmlspecialchars($hiba); ?></div>
        <?php endif; ?>
        <?php if (!empty($siker)): ?>
            <div class="alert-success"><?php echo htmlspecialchars($siker); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <h3 style="margin: 0; color: #333;">Összes recept (Összesen: <?php echo $osszes_db; ?> db)</h3>
                <button type="submit" name="csoportos_torles_ids" class="btn btn-danger">🗑️ Kijelölt elemek törlése</button>
            </div>

            <?php if (empty($receptek)): ?>
                <p>Nincsenek receptek az adatbázisban.</p>
            <?php else: ?>
                <table>
                    <colgroup>
                        <col style="width: 45px; text-align: center;">
                        <col style="width: 45%;">
                        <col style="width: 25%;">
                        <col style="width: 25%;">
                        <col style="width: 100px; text-align: center;">
                    </colgroup>
                    <tr>
                        <th style="text-align: center;"><input type="checkbox" onclick="document.querySelectorAll('input[name=\'kijelolt_receptek[]\']').forEach(cb => cb.checked = this.checked);"></th>
                        <th>Recept neve</th>
                        <th>Feltöltő</th>
                        <th>Feltöltés ideje</th>
                        <th style="text-align: center;">Műveletek</th>
                    </tr>
                    <?php foreach ($receptek as $r): ?>
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" name="kijelolt_receptek[]" value="<?php echo $r['id']; ?>">
                            </td>
                            <td><strong><?php echo htmlspecialchars($r['nev']); ?></strong></td>
                            <td><?php echo htmlspecialchars($r['feltolto_nev'] ?? 'Ismeretlen'); ?></td>
                            <td><?php echo htmlspecialchars($r['letrehozas_ideje'] ?? '-'); ?></td>
                            <td style="text-align: center;">
                                <a href="recept.php?id=<?php echo $r['id']; ?>" class="btn btn-view" style="padding: 5px 8px; font-size: 0.8rem;" title="Megtekintés">👁️</a>
                                <a href="receptek_kezelese.php?torles_id=<?php echo $r['id']; ?>" class="btn btn-danger" style="padding: 5px 8px; font-size: 0.8rem;" title="Törlés">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </form>

        <?php if ($osszes_oldal > 1): ?>
            <div class="pagination-bar">
                <a href="receptek_kezelese.php?oldal=1" class="btn" style="background-color:#388e3c;">⏮️ Legelső</a>
                <a href="receptek_kezelese.php?oldal=<?php echo max(1, $oldal - 10); ?>" class="btn" style="background-color:#0288d1;">-10 Hátra</a>
                <a href="receptek_kezelese.php?oldal=<?php echo max(1, $oldal - 1); ?>" class="btn">&larr; 1-et Hátra</a>
                
                <span style="padding: 0 10px; font-weight: bold; color: #2e7d32;">Oldal: <?php echo $oldal; ?> / <?php echo $osszes_oldal; ?></span>

                <a href="receptek_kezelese.php?oldal=<?php echo min($osszes_oldal, $oldal + 1); ?>" class="btn">1-et Előre &rarr;</a>
                <a href="receptek_kezelese.php?oldal=<?php echo min($osszes_oldal, $oldal + 10); ?>" class="btn" style="background-color:#0288d1;">+10 Előre</a>
                <a href="receptek_kezelese.php?oldal=<?php echo $osszes_oldal; ?>" class="btn" style="background-color:#388e3c;">Legutolsó ⏭️</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>