<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host   = 'localhost';
$dbname = 'szakacskonyv0_db';
$user   = 'root';
$pass   = '';

// MySQLi kapcsolat ($conn)
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die('Adatbázis kapcsolódási hiba (MySQLi): ' . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8'));
}
$conn->set_charset('utf8mb4');

// PDO kapcsolat ($pdo)
try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Adatbázis kapcsolódási hiba (PDO): ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

if (!function_exists('kotelezo_bejelentkezes')) {
    function kotelezo_bejelentkezes(): void
    {
        if (empty($_SESSION['user_id']) || empty($_SESSION['user_email'])) {
            header('Location: Bejelentkezes.php');
            exit;
        }
    }
}