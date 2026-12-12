<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profilom - VitaChef</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 650px; margin: 30px auto; background: #ffffff; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h1 { color: #2e7d32; margin-top: 0; }
        .nav-bar { margin-bottom: 25px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .btn { background-color: #4caf50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; border: none; cursor: pointer; display: inline-block; font-size: 0.95rem; }
        .btn:hover { background-color: #388e3c; }
        .btn-secondary { background-color: #757575; }
        .btn-secondary:hover { background-color: #616161; }
        
        .info-card { background: #e8f5e9; border: 1px solid #c8e6c9; padding: 20px; border-radius: 8px; margin-bottom: 25px; }
        .info-card p { margin: 8px 0; font-size: 1.05rem; }
        
        .form-section { background: #fafafa; border: 1px solid #ddd; padding: 25px; border-radius: 8px; }
        .form-group { margin-bottom: 15px; position: relative; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 0.9rem; }
        
        .password-wrapper { position: relative; display: flex; align-items: center; }
        .password-wrapper input { width: 100%; padding: 10px 40px 10px 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 1rem; }
        
        .toggle-password { position: absolute; right: 12px; cursor: pointer; font-size: 1.2rem; user-select: none; color: #666; }
        
        .rules-box { background: #fff3e0; border: 1px solid #ffe0b2; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem; color: #e65100; line-height: 1.5; }
        .rules-box ul { margin: 5px 0 0 20px; padding: 0; }
    </style>
    <script>
        function jelszoMutat(inputId, iconElement) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                iconElement.textContent = "👁️‍🗨️";
            } else {
                input.type = "password";
                iconElement.textContent = "👁️";
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="nav-bar">
            <a href="index.php" class="btn btn-secondary">&larr; Vissza a főoldalra</a>
        </div>

        <h1>Felhasználói Profilom</h1>

        <div class="info-card">
            <h3 style="margin-top: 0; color: #2e7d32;">Regisztrációs Adatok</h3>
            <p><strong>Felhasználónév (E-mail cím):</strong> pelda@vitachef.hu</p>
            <p><strong>Név:</strong> Felhasználó</p>
            <p><strong>Regisztráció ideje:</strong> 2026-01-01</p>
        </div>

        <div class="form-section">
            <h3 style="margin-top: 0; color: #333;">Jelszó megváltoztatása</h3>
            
            <div class="rules-box">
                <strong>A jelszóadás feltételei:</strong>
                <ul>
                    <li>Minimum 8 karakter hosszú legyen.</li>
                    <li>Legyen benne legalább egy kisbetű (a-z).</li>
                    <li>Legyen benne legalább egy nagybetű (A-Z).</li>
                    <li>Legyen benne legalább egy speciális karakter (pl. !@#$%^&*).</li>
                </ul>
                <br>
                <strong>Tiltott karakterek:</strong> Szóköz, valamint a következő karakterek: <code>&lt; &gt; ' " ; `</code>
            </div>

            <form method="POST" onsubmit="return false;">
                <div class="form-group">
                    <label for="jelenlegi_jelszo">Jelenlegi jelszó:</label>
                    <div class="password-wrapper">
                        <input type="password" id="jelenlegi_jelszo" name="jelenlegi_jelszo" autocomplete="current-password">
                        <span class="toggle-password" onclick="jelszoMutat('jelenlegi_jelszo', this)">👁️</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="uj_jelszo">Új jelszó:</label>
                    <div class="password-wrapper">
                        <input type="password" id="uj_jelszo" name="uj_jelszo" autocomplete="new-password">
                        <span class="toggle-password" onclick="jelszoMutat('uj_jelszo', this)">👁️</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="uj_jelszo_ismet">Új jelszó mégegyszer:</label>
                    <div class="password-wrapper">
                        <input type="password" id="uj_jelszo_ismet" name="uj_jelszo_ismet" autocomplete="new-password">
                        <span class="toggle-password" onclick="jelszoMutat('uj_jelszo_ismet', this)">👁️</span>
                    </div>
                </div>

                <button type="button" class="btn">Jelszó frissítése</button>
            </form>
        </div>
    </div>
</body>
</html>