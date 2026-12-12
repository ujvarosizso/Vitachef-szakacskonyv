<?php
// nevjegy.php - Névjegy, Vizsgaremek információk és animált konyhai piktogramok
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: bejelentkezes.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Névjegy & Rendszerinformáció - VitaChef</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 850px; margin: 20px auto; background: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        
        .btn-secondary { background-color: #757575; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block; }
        .btn-secondary:hover { background-color: #616161; }
        
        /* Animált forgó serpenyő stílusa */
        .pan-container { text-align: center; margin: 20px 0; }
        .spinning-pan {
            display: inline-block;
            font-size: 5rem;
            animation: spinPan 6s linear infinite;
            transform-origin: center;
        }

        h1 { color: #2e7d32; text-align: center; margin-top: 10px; }
        .pictogram-bar { display: flex; justify-content: center; gap: 20px; font-size: 2rem; margin: 15px 0; }
        
        .about-card { background: #f9f9f9; border: 1px solid #e0e0e0; border-left: 6px solid #4caf50; padding: 25px; border-radius: 8px; line-height: 1.6; margin-top: 25px; }
        .meaning-box { background: #e8f5e9; padding: 18px; border-radius: 8px; margin-top: 15px; border: 1px solid #c8e6c9; }
        
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-top: 20px; }
        .info-box { background: #ffffff; border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center; }
        .info-box span.icon { font-size: 2rem; display: block; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <p><a href="index.php" class="btn-secondary">&larr; Vissza a Főmenübe</a></p>

        <!-- Animált Serpenyő és Piktogramok Header -->
        <div class="pan-container">
            <span class="spinning-pan" title="VitaChef Főzőserpenyő">🍳</span>
        </div>

        <h1>Névjegy & Rendszerinformáció</h1>

        <div class="pictogram-bar">
            <span title="Tápértékek">🥗</span>
            <span title="Receptek">📖</span>
            <span title="Heti menü">📅</span>
            <span title="Költségvetés">💰</span>
            <span title="Séf mester">👨‍🍳</span>
            <span title="Egészség">🍎</span>
        </div>

        <div class="about-card">
            <h2 style="color: #2e7d32; margin-top: 0;">A VitaChef Program Célja</h2>
            <p>A <strong>VitaChef</strong> egy komplex, modern gasztronómiai és konyhamenedzsment szoftver. Elsődleges célja, hogy tudatos támogatást nyújtson a háztartások és éttermek számára a receptek rendszerezésében, az automatikus kalória- és tápérték-számításban.</p>
            
            <div class="meaning-box">
                <strong>Miért éppen VitaChef? (A név magyarázata):</strong><br>
                A <em>Vita</em> kettős jelentést hordoz: egyrészt az életet és a vitalitást (egészséges táplálkozás, optimális makrotápanyagok) szimbolizálja, másrészt a latin eredetű önéletrajz/összegzés (vita) szóra utal, hiszen a szoftver összefoglalja a konyha teendőit. A <em>Chef</em> pedig a kulináris mesterséget és a konyha feletti teljes, professzionális irányítást jelent – így válik a VitaChef az Ön digitális főszakácsává.
            </div>

            <h3 style="margin-top: 25px; color: #1b5e20;">Projekt részletek és Vizsgainformáció</h3>
            <div class="info-grid">
                <div class="info-box">
                    <span class="icon">👨‍💻</span>
                    <strong>Fejlesztők, tesztelők, feltöltők és megevészügyi lektorok</strong>
                    <p style="margin: 5px 0 0 0;">Ujvárosi Zsolt<br>& Ujvárosi - Kovács Edina& Lipták Aida</p>
                </div>
                <div class="info-box">
                    <span class="icon">🎓</span>
                    <strong>Projekt Típusa</strong>
                    <p style="margin: 5px 0 0 0;">Hivatalos Vizsgaremek</p>
                </div>
                <div class="info-box">
                    <span class="icon">📜</span>
                    <strong>Szakképesítés</strong>
                    <p style="margin: 5px 0 0 0;">Szoftverfejlesztő és tesztelő</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>