<?php
require_once 'config.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$hiba = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $azonosito = trim($_POST['email'] ?? $_POST['felhasznalonev'] ?? '');
    $jelszo = (string)($_POST['jelszo'] ?? $_POST['password'] ?? '');

    if ($azonosito === '' || $jelszo === '') {
        $hiba = 'Kérlek add meg az e-mail címedet és a jelszavadat.';
    } else {
        try {
            $userCols = $pdo->query("SHOW COLUMNS FROM felhasznalok")->fetchAll(PDO::FETCH_COLUMN);
            $loginCols = [];
            foreach (['email', 'felhasznalonev', 'username', 'nev'] as $col) {
                if (in_array($col, $userCols, true)) {
                    $loginCols[] = "$col = ?";
                }
            }

            if (empty($loginCols)) {
                $loginCols[] = "email = ?";
            }

            $sql = "SELECT * FROM felhasznalok WHERE (" . implode(" OR ", $loginCols) . ") LIMIT 1";
            $params = array_fill(0, count($loginCols), $azonosito);

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $user = $stmt->fetch();

            $hash = '';
            foreach (['jelszo', 'jelszo_hash', 'password', 'password_hash'] as $pCol) {
                if (!empty($user[$pCol])) {
                    $hash = (string)$user[$pCol];
                    break;
                }
            }

            $ok = false;
            if ($user && $hash !== '') {
                if (password_verify($jelszo, $hash) || hash_equals($hash, $jelszo)) {
                    $ok = true;
                }
            }

            if ($ok) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'] ?? ($user['felhasznalonev'] ?? $azonosito);
                header('Location: index.php');
                exit;
            } else {
                $hiba = 'Hibás e-mail cím vagy jelszó.';
            }
        } catch (Throwable $e) {
            $hiba = 'Hiba történt a bejelentkezés során: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bejelentkezés – VitaChef</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-wrap {
            min-height: calc(100vh - 70px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            padding: 34px;
            width: 100%;
            max-width: 420px;
        }
        .login-card h1 {
            margin: 0 0 8px 0;
            color: var(--primary);
            font-size: 1.75rem;
        }
        .login-sub {
            margin: 0 0 22px 0;
            color: var(--text-muted);
            font-size: 0.92rem;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border-soft);
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: inherit;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary-light);
        }
        .password-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrap .form-control {
            padding-right: 44px;
        }
        .toggle-password {
            position: absolute;
            right: 8px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            padding: 6px;
            border-radius: 6px;
            color: var(--text-muted);
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .toggle-password:hover {
            background: #eef7f2;
            color: var(--primary);
        }
        .submit-btn {
            width: 100%;
            margin-top: 6px;
            padding: 12px 18px;
        }
        .alert-err {
            background: #fee2e2;
            color: #991b1b;
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 0.9rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="index.php" class="brand">
                <span class="brand-badge">🥗</span>
                <span>VitaChef</span>
            </a>
        </div>
    </header>

    <main class="login-wrap">
        <div class="login-card">
            <h1>Bejelentkezés</h1>
            <p class="login-sub">Lépj be a VitaChef receptkezelő fiókodba.</p>

            <?php if ($hiba !== ''): ?>
                <div class="alert-err"><?php echo htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="email">E-mail cím</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        required
                        value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        placeholder="pelda@email.hu"
                    >
                </div>

                <div class="form-group">
                    <label for="jelszo">Jelszó</label>
                    <div class="password-wrap">
                        <input
                            type="password"
                            id="jelszo"
                            name="jelszo"
                            class="form-control"
                            required
                            placeholder="Add meg a jelszavad"
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Jelszó megjelenítése"
                            title="Jelszó megjelenítése"
                        >👁️</button>
                    </div>
                </div>

                <button type="submit" class="btn submit-btn">Bejelentkezés</button>
            </form>
        </div>
    </main>

    <script>
        const jelszoInput = document.getElementById('jelszo');
        const toggleBtn = document.getElementById('togglePassword');

        if (jelszoInput && toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                const lathato = jelszoInput.type === 'text';
                jelszoInput.type = lathato ? 'password' : 'text';
                toggleBtn.textContent = lathato ? '👁️' : '🙈';
                toggleBtn.setAttribute('aria-label', lathato ? 'Jelszó megjelenítése' : 'Jelszó elrejtése');
                toggleBtn.setAttribute('title', lathato ? 'Jelszó megjelenítése' : 'Jelszó elrejtése');
            });
        }
    </script>
</body>
</html>