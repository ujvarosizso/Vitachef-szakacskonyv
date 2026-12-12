<?php
require_once 'config.php';
kotelezo_bejelentkezes();

$user_id = intval($_SESSION['user_id'] ?? 0);
$uzenet = '';
$hiba = '';

$kategoriak = [
    'Reggeli',
    'Ebéd',
    'Vacsora',
    'Leves',
    'Desszert',
    'Uzsonna / Tízórai',
];

$egysegek = [
    'g'      => 'g',
    'dkg'    => 'dkg',
    'kg'     => 'kg',
    'ml'     => 'ml',
    'dl'     => 'dl',
    'l'      => 'l',
    'db'     => 'db',
    'ek'     => 'ek (evőkanál)',
    'tk'     => 'tk (teáskanál)',
    'kk'     => 'kk (kávéskanál)',
    'mk'     => 'mk (mokkáskanál)',
    'csipet' => 'csipet',
];

$meglevo_alapanyagok = [];
try {
    $stmt = $pdo->query("SELECT id, nev FROM alapanyagok ORDER BY nev ASC");
    $meglevo_alapanyagok = $stmt->fetchAll();
} catch (Throwable $e) {
    // Kézi bevitel is működik
}

$nev = trim($_POST['nev'] ?? '');
$kategoria = trim($_POST['kategoria'] ?? '');
$elkeszitesi_ido = intval($_POST['elkeszitesi_ido'] ?? 0);
$adag = intval($_POST['adag'] ?? 4);
$leiras = trim($_POST['leiras'] ?? '');

$glutenmentes = isset($_POST['glutenmentes']) ? 1 : 0;
$cukormentes  = isset($_POST['cukormentes']) ? 1 : 0;
$tejmentes    = isset($_POST['tejmentes']) ? 1 : 0;

$post_alapanyag_nevek = $_POST['alapanyag_nev'] ?? [];
$post_mennyisegek    = $_POST['mennyiseg'] ?? [];
$post_egysegek       = $_POST['egyseg'] ?? [];

$sorok = [];
$sor_db = max(count($post_alapanyag_nevek), count($post_mennyisegek), count($post_egysegek), 3);

for ($i = 0; $i < $sor_db; $i++) {
    $sorok[] = [
        'alapanyag_nev' => trim($post_alapanyag_nevek[$i] ?? ''),
        'mennyiseg'     => trim($post_mennyisegek[$i] ?? ''),
        'egyseg'        => trim($post_egysegek[$i] ?? ''),
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nev === '') {
        $hiba = 'A recept nevének megadása kötelező.';
    } elseif ($kategoria === '') {
        $hiba = 'Válaszd ki, hogy reggeli, ebéd, vacsora vagy más kategória.';
    } elseif ($leiras === '') {
        $hiba = 'Az elkészítési leírás megadása kötelező.';
    } else {
        $ervenyes_hozzavalok = [];
        foreach ($sorok as $s) {
            if ($s['alapanyag_nev'] === '' && $s['mennyiseg'] === '' && $s['egyseg'] === '') {
                continue;
            }
            if ($s['alapanyag_nev'] === '') {
                $hiba = 'Minden kitöltött hozzávaló sorhoz add meg az alapanyag nevét.';
                break;
            }
            if (!array_key_exists($s['egyseg'], $egysegek)) {
                $hiba = 'Érvénytelen mértékegység lett kiválasztva.';
                break;
            }
            $menny_ertek = null;
            if ($s['mennyiseg'] !== '') {
                $normalized = str_replace(',', '.', $s['mennyiseg']);
                if (!is_numeric($normalized) || floatval($normalized) <= 0) {
                    $hiba = 'A mennyiségnek pozitív számnak kell lennie (vagy hagyd üresen pl. csipet esetén).';
                    break;
                }
                $menny_ertek = round(floatval($normalized), 2);
            }
            $ervenyes_hozzavalok[] = [
                'nev'       => $s['alapanyag_nev'],
                'mennyiseg' => $menny_ertek,
                'egyseg'    => $s['egyseg'],
            ];
        }

        if ($hiba === '' && empty($ervenyes_hozzavalok)) {
            $hiba = 'Legalább egy alapanyagot adj meg a recepthez.';
        }

        if ($hiba === '') {
            try {
                $pdo->beginTransaction();

                $oszlopok = $pdo->query("SHOW COLUMNS FROM receptek")->fetchAll(PDO::FETCH_COLUMN);
                $insert_adatok = [
                    'nev'       => $nev,
                    'kategoria' => $kategoria,
                ];

                if (in_array('elkeszitesi_ido', $oszlopok, true)) {
                    $insert_adatok['elkeszitesi_ido'] = $elkeszitesi_ido > 0 ? $elkeszitesi_ido : null;
                } elseif (in_array('ido', $oszlopok, true)) {
                    $insert_adatok['ido'] = $elkeszitesi_ido > 0 ? $elkeszitesi_ido : null;
                }

                if (in_array('adag', $oszlopok, true)) {
                    $insert_adatok['adag'] = $adag > 0 ? $adag : 4;
                } elseif (in_array('adagok', $oszlopok, true)) {
                    $insert_adatok['adagok'] = $adag > 0 ? $adag : 4;
                }

                if (in_array('leiras', $oszlopok, true)) {
                    $insert_adatok['leiras'] = $leiras;
                } elseif (in_array('elkeszites', $oszlopok, true)) {
                    $insert_adatok['elkeszites'] = $leiras;
                }

                if (in_array('glutenmentes', $oszlopok, true)) {
                    $insert_adatok['glutenmentes'] = $glutenmentes;
                } elseif (in_array('gluten_mentes', $oszlopok, true)) {
                    $insert_adatok['gluten_mentes'] = $glutenmentes;
                }

                if (in_array('cukormentes', $oszlopok, true)) {
                    $insert_adatok['cukormentes'] = $cukormentes;
                } elseif (in_array('cukor_mentes', $oszlopok, true)) {
                    $insert_adatok['cukor_mentes'] = $cukormentes;
                }

                if (in_array('tejmentes', $oszlopok, true)) {
                    $insert_adatok['tejmentes'] = $tejmentes;
                } elseif (in_array('tej_mentes', $oszlopok, true)) {
                    $insert_adatok['tej_mentes'] = $tejmentes;
                }

                if (in_array('user_id', $oszlopok, true)) {
                    $insert_adatok['user_id'] = $user_id;
                } elseif (in_array('felhasznalo_id', $oszlopok, true)) {
                    $insert_adatok['felhasznalo_id'] = $user_id;
                }

                $mezok = array_keys($insert_adatok);
                $helyorzo = array_map(function ($m) {
                    return ':' . $m;
                }, $mezok);
                $sql = "INSERT INTO receptek (" . implode(', ', $mezok) . ") VALUES (" . implode(', ', $helyorzo) . ")";
                $stmtRec = $pdo->prepare($sql);
                $stmtRec->execute($insert_adatok);

                $recept_id = intval($pdo->lastInsertId());

                $selAlap = $pdo->prepare("SELECT id FROM alapanyagok WHERE LOWER(nev) = LOWER(?) LIMIT 1");
                $insAlap = $pdo->prepare("INSERT INTO alapanyagok (nev) VALUES (?)");
                $insKapcs = $pdo->prepare("
                    INSERT INTO recept_alapanyagok (recept_id, alapanyag_id, mennyiseg, egyseg)
                    VALUES (?, ?, ?, ?)
                ");

                foreach ($ervenyes_hozzavalok as $h) {
                    $selAlap->execute([$h['nev']]);
                    $alap_id = $selAlap->fetchColumn();

                    if (!$alap_id) {
                        $insAlap->execute([$h['nev']]);
                        $alap_id = intval($pdo->lastInsertId());
                    }

                    $insKapcs->execute([
                        $recept_id,
                        intval($alap_id),
                        $h['mennyiseg'],
                        $h['egyseg'],
                    ]);
                }

                $pdo->commit();
                $uzenet = 'A recept és a hozzávalók sikeresen elmentve.';

                $nev = '';
                $kategoria = '';
                $elkeszitesi_ido = 0;
                $adag = 4;
                $leiras = '';
                $glutenmentes = 0;
                $cukormentes = 0;
                $tejmentes = 0;
                $sorok = [
                    ['alapanyag_nev' => '', 'mennyiseg' => '', 'egyseg' => ''],
                    ['alapanyag_nev' => '', 'mennyiseg' => '', 'egyseg' => ''],
                    ['alapanyag_nev' => '', 'mennyiseg' => '', 'egyseg' => ''],
                ];
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $hiba = 'Hiba történt a mentés során: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Új recept hozzáadása - VitaChef</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 880px;
            margin: 24px auto;
            background: #ffffff;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }
        h1 {
            color: #2e7d32;
            margin: 0;
            font-size: 1.7rem;
        }
        h2 {
            color: #1b5e20;
            font-size: 1.2rem;
            margin: 24px 0 12px;
        }
        .btn {
            background-color: #2e7d32;
            color: #ffffff;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn:hover { background-color: #1b5e20; }
        .btn-secondary { background-color: #757575; }
        .btn-secondary:hover { background-color: #616161; }
        .btn-outline {
            background-color: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #81c784;
        }
        .btn-outline:hover { background-color: #c8e6c9; }
        .btn-remove {
            background-color: #e53935;
            padding: 8px 12px;
            font-size: 0.85rem;
        }
        .btn-remove:hover { background-color: #b71c1c; }

        .alert-success {
            background-color: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #81c784;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .alert-error {
            background-color: #ffebee;
            color: #b71c1c;
            border: 1px solid #e57373;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }
        label {
            font-weight: bold;
            font-size: 0.92rem;
            color: #444;
        }
        input[type="text"],
        input[type="number"],
        select,
        textarea {
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.95rem;
            font-family: inherit;
            box-sizing: border-box;
            width: 100%;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2e7d32;
        }
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        .diet-box {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            background-color: #f1f8e9;
            border: 1px solid #c5e1a5;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 18px;
        }
        .diet-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-weight: 600;
            color: #1b5e20;
            margin: 0;
        }
        .diet-label input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #2e7d32;
            cursor: pointer;
        }
        .ingredient-box {
            background-color: #f9fbf9;
            border: 1px solid #d7e7d8;
            border-radius: 10px;
            padding: 16px;
        }
        .ingredient-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1.3fr auto;
            gap: 10px;
            align-items: center;
            margin-bottom: 10px;
        }
        @media (max-width: 680px) {
            .ingredient-row {
                grid-template-columns: 1fr;
            }
        }
        .hint {
            font-size: 0.85rem;
            color: #666;
            margin-top: 6px;
        }
        .submit-bar {
            margin-top: 24px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h1>Új recept hozzáadása</h1>
            <a href="index.php" class="btn btn-secondary">&larr; Vissza a Főmenühöz</a>
        </div>

        <?php if ($uzenet !== ''): ?>
            <div class="alert-success"><?php echo htmlspecialchars($uzenet, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if ($hiba !== ''): ?>
            <div class="alert-error"><?php echo htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="POST" id="recipeForm">
            <div class="form-grid">
                <div class="form-group">
                    <label for="nev">Recept neve *</label>
                    <input type="text" id="nev" name="nev" required value="<?php echo htmlspecialchars($nev, ENT_QUOTES, 'UTF-8'); ?>" placeholder="pl. Zabkása, Csirkepaprikás">
                </div>
                <div class="form-group">
                    <label for="kategoria">Étkezés / Kategória *</label>
                    <select id="kategoria" name="kategoria" required>
                        <option value="">-- Válassz kategóriát --</option>
                        <?php foreach ($kategoriak as $kat): ?>
                            <option value="<?php echo htmlspecialchars($kat, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($kategoria === $kat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($kat, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="elkeszitesi_ido">Elkészítési idő (perc)</label>
                    <input type="number" id="elkeszitesi_ido" name="elkeszitesi_ido" min="0" value="<?php echo intval($elkeszitesi_ido); ?>">
                </div>
                <div class="form-group">
                    <label for="adag">Adag (fő)</label>
                    <input type="number" id="adag" name="adag" min="1" value="<?php echo intval($adag); ?>">
                </div>
            </div>

            <div class="diet-box">
                <label class="diet-label">
                    <input type="checkbox" name="glutenmentes" value="1" <?php echo $glutenmentes ? 'checked' : ''; ?>>
                    Gluténmentes
                </label>
                <label class="diet-label">
                    <input type="checkbox" name="cukormentes" value="1" <?php echo $cukormentes ? 'checked' : ''; ?>>
                    Cukormentes
                </label>
                <label class="diet-label">
                    <input type="checkbox" name="tejmentes" value="1" <?php echo $tejmentes ? 'checked' : ''; ?>>
                    Tejmentes
                </label>
            </div>

            <h2>Alapanyagok és adagok</h2>
            <div class="ingredient-box">
                <datalist id="alapanyagLista">
                    <?php foreach ($meglevo_alapanyagok as $alap): ?>
                        <option value="<?php echo htmlspecialchars($alap['nev'], ENT_QUOTES, 'UTF-8'); ?>"></option>
                    <?php endforeach; ?>
                </datalist>

                <div id="ingredientRows">
                    <?php foreach ($sorok as $s): ?>
                        <div class="ingredient-row">
                            <input
                                type="text"
                                name="alapanyag_nev[]"
                                list="alapanyagLista"
                                value="<?php echo htmlspecialchars($s['alapanyag_nev'], ENT_QUOTES, 'UTF-8'); ?>"
                                placeholder="Alapanyag neve (pl. Só, Pirospaprika)"
                            >
                            <input
                                type="text"
                                name="mennyiseg[]"
                                value="<?php echo htmlspecialchars($s['mennyiseg'], ENT_QUOTES, 'UTF-8'); ?>"
                                placeholder="Mennyiség (pl. 1 vagy 0.5)"
                            >
                            <select name="egyseg[]">
                                <option value="">-- Egység --</option>
                                <?php foreach ($egysegek as $ertek => $cimke): ?>
                                    <option value="<?php echo htmlspecialchars($ertek, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($s['egyseg'] === $ertek) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cimke, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="button" class="btn btn-remove" onclick="removeRow(this)" title="Sor törlése">&times;</button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="button" class="btn btn-outline" onclick="addRow()">+ Új alapanyag sor</button>
                <div class="hint">
                    Elérhető egységek: <strong>mk</strong> (mokkáskanál), <strong>csipet</strong>, <strong>kk</strong> (kávéskanál), <strong>tk</strong> (teáskanál), <strong>ek</strong> (evőkanál), valamint <strong>g, dkg, kg, ml, dl, l, db</strong>. A mennyiség <em>csipet</em> esetén üresen is hagyható.
                </div>
            </div>

            <h2>Elkészítés</h2>
            <div class="form-group">
                <label for="leiras">Elkészítési leírás *</label>
                <textarea id="leiras" name="leiras" required placeholder="Írd le az elkészítés lépéseit..."><?php echo htmlspecialchars($leiras, ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="submit-bar">
                <button type="submit" class="btn">Recept mentése</button>
                <a href="recept.php" class="btn btn-secondary">Receptek listája</a>
            </div>
        </form>
    </div>

    <template id="rowTemplate">
        <div class="ingredient-row">
            <input type="text" name="alapanyag_nev[]" list="alapanyagLista" placeholder="Alapanyag neve (pl. Só, Pirospaprika)">
            <input type="text" name="mennyiseg[]" placeholder="Mennyiség (pl. 1 vagy 0.5)">
            <select name="egyseg[]">
                <option value="">-- Egység --</option>
                <?php foreach ($egysegek as $ertek => $cimke): ?>
                    <option value="<?php echo htmlspecialchars($ertek, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($cimke, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="button" class="btn btn-remove" onclick="removeRow(this)" title="Sor törlése">&times;</button>
        </div>
    </template>

    <script>
        function addRow() {
            const container = document.getElementById('ingredientRows');
            const template = document.getElementById('rowTemplate');
            container.appendChild(template.content.cloneNode(true));
        }

        function removeRow(btn) {
            const container = document.getElementById('ingredientRows');
            const rows = container.querySelectorAll('.ingredient-row');
            if (rows.length > 1) {
                btn.closest('.ingredient-row').remove();
            } else {
                rows[0].querySelectorAll('input').forEach(inp => inp.value = '');
                rows[0].querySelectorAll('select').forEach(sel => sel.selectedIndex = 0);
            }
        }
    </script>
</body>
</html>