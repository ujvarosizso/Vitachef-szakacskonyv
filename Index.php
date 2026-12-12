<?php
require_once 'config.php';
kotelezo_bejelentkezes();

$user_id = intval($_SESSION['user_id'] ?? 0);

$recept_db = 0;
$alapanyag_db = 0;
$lista_db = 0;

try {
    $recept_db = (int)$pdo->query("SELECT COUNT(*) FROM receptek")->fetchColumn();
} catch (Throwable $e) {
}

try {
    $alapanyag_db = (int)$pdo->query("SELECT COUNT(*) FROM alapanyagok")->fetchColumn();
} catch (Throwable $e) {
}

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bevasarlolista WHERE user_id = ? AND pipalva = 0");
    $stmt->execute([$user_id]);
    $lista_db = (int)$stmt->fetchColumn();
} catch (Throwable $e) {
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VitaChef – Főmenü</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="index.php" class="brand">
                <span class="brand-badge">🥗</span>
                <span>VitaChef</span>
            </a>

            <nav class="nav-links">
                <a href="index.php" class="nav-link active">Főmenü</a>
                <a href="recept.php" class="nav-link">Receptek</a>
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
        <section class="hero-banner">
            <div class="hero-text">
                <h1>Üdvözlünk a VitaChef konyhájában!</h1>
                <p>Rendszerezd a kedvenc receptjeidet, szűrj diéta és étkezés szerint, állíts össze bevásárlólistát egy kattintással, és mérd a főzési időt pontosan.</p>
            </div>
            <div class="hero-stats">
                <div class="stat-box">
                    <span class="stat-num"><?php echo $recept_db; ?></span>
                    <span class="stat-label">Mentett recept</span>
                </div>
                <div class="stat-box">
                    <span class="stat-num"><?php echo $alapanyag_db; ?></span>
                    <span class="stat-label">Alapanyag</span>
                </div>
                <div class="stat-box">
                    <span class="stat-num"><?php echo $lista_db; ?></span>
                    <span class="stat-label">Bevásárló tétel</span>
                </div>
            </div>
        </section>

        <section class="dashboard-grid">
            <a href="recept.php" class="dash-card">
                <div class="dash-icon-wrap">
                    <img src="img/receptek.jfif" alt="Receptek" onerror="this.outerHTML='<span class=\'dash-icon-fallback\'>📖</span>';">
                </div>
                <div>
                    <h2 class="dash-title">Receptek böngészése</h2>
                    <p class="dash-desc">Keress név, étkezés (reggeli, ebéd, vacsora) vagy mentes diéta szerint.</p>
                </div>
                <span class="dash-arrow">Megnyitás &rarr;</span>
            </a>

            <a href="Recept_hozzaadas.php" class="dash-card">
                <div class="dash-icon-wrap">
                    <img src="img/recept_hozzaadas.jfif" alt="Recept hozzáadás" onerror="this.outerHTML='<span class=\'dash-icon-fallback\'>➕</span>';">
                </div>
                <div>
                    <h2 class="dash-title">Új recept hozzáadása</h2>
                    <p class="dash-desc">Rögzíts új ételt hozzávalókkal (akár mk vagy csipet pontossággal) és elkészítéssel.</p>
                </div>
                <span class="dash-arrow">Létrehozás &rarr;</span>
            </a>

            <a href="bevasarlolista.php" class="dash-card">
                <div class="dash-icon-wrap">
                    <img src="img/bevasarlolista.jfif" alt="Bevásárlólista" onerror="this.outerHTML='<span class=\'dash-icon-fallback\'>🛒</span>';">
                </div>
                <div>
                    <h2 class="dash-title">Bevásárlólista</h2>
                    <p class="dash-desc">Töltsd be egy recept hozzávalóit adagszorzóval, és pipáld ki a beszerzett tételeket.</p>
                </div>
                <span class="dash-arrow">Lista kezelése &rarr;</span>
            </a>

            <a href="alapanyagok.php" class="dash-card">
                <div class="dash-icon-wrap">
                    <img src="img/alapanyagok.jfif" alt="Alapanyagok" onerror="this.outerHTML='<span class=\'dash-icon-fallback\'>🥕</span>';">
                </div>
                <div>
                    <h2 class="dash-title">Alapanyagok</h2>
                    <p class="dash-desc">Tekintsd át és bővítsd a receptekhez használható alapanyag-adatbázist.</p>
                </div>
                <span class="dash-arrow">Megnyitás &rarr;</span>
            </a>

            <a href="receptek_kezelese.php" class="dash-card">
                <div class="dash-icon-wrap">
                    <img src="img/receptek_kezelese.jfif" alt="Receptek kezelése" onerror="this.outerHTML='<span class=\'dash-icon-fallback\'>🛠️</span>';">
                </div>
                <div>
                    <h2 class="dash-title">Receptek kezelése</h2>
                    <p class="dash-desc">Szerkeszd vagy töröld a korábban felvett recepteket és azok részleteit.</p>
                </div>
                <span class="dash-arrow">Kezelés &rarr;</span>
            </a>

            <a href="stopper.php" class="dash-card">
                <div class="dash-icon-wrap">
                    <img src="img/stopper.jfif" alt="Stopper" onerror="this.outerHTML='<span class=\'dash-icon-fallback\'>⏱️</span>';">
                </div>
                <div>
                    <h2 class="dash-title">Konyhai stopper</h2>
                    <p class="dash-desc">Visszaszámláló előre beállított főzési időkkel és hangjelzéssel.</p>
                </div>
                <span class="dash-arrow">Időzítő indítása &rarr;</span>
            </a>

            <button type="button" class="dash-card" onclick="openAboutModal()">
                <div class="dash-icon-wrap">
                    <img src="img/nevjegy.jfif" alt="Névjegy" onerror="this.outerHTML='<span class=\'dash-icon-fallback\'>ℹ️</span>';">
                </div>
                <div>
                    <h2 class="dash-title">Névjegy</h2>
                    <p class="dash-desc">Információk a VitaChef vizsgaremekről, a készítőkről és a technológiákról.</p>
                </div>
                <span class="dash-arrow">Részletek &rarr;</span>
            </button>
        </section>
    </main>

    <div id="aboutModal" class="modal-backdrop" onclick="if(event.target === this) closeAboutModal()">
        <div class="modal-box">
            <h2>Névjegy – VitaChef</h2>
            <p><strong>Alkalmazás:</strong> VitaChef Receptkezelő és Konyhai Időzítő</p>
            <p><strong>Jelleg:</strong> Szoftverfejlesztő és tesztelő tanfolyam vizsgaremeke</p>
            <p><strong>Készítők:</strong></p>
            <ul>
                <li>Ujvárosi Zsolt László</li>
                <li>Ujvárosi-Kovács Edina</li>
                <li>Lipták Aida</li>
            </ul>
            <p><strong>Felhasznált technológiák:</strong> PHP, SQL (MySQL/PDO), JavaScript, HTML5, CSS3</p>
            <p><strong>Adatbázis:</strong> <code>szakacskonyv0_db</code></p>
            <p><strong>Aktuális felhasználó:</strong> <?php echo htmlspecialchars($_SESSION['user_email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
            <button type="button" class="btn" onclick="closeAboutModal()" style="margin-top: 12px;">Bezárás</button>
        </div>
    </div>

    <script>
        function openAboutModal() {
            document.getElementById('aboutModal').classList.add('open');
        }
        function closeAboutModal() {
            document.getElementById('aboutModal').classList.remove('open');
        }
    </script>
</body>
</html>