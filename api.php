<?php
require_once 'Config.php';

header('Content-Type: application/json; charset=utf-8');

function valasz(int $statusz, $adat): void
{
    http_response_code($statusz);
    if ($statusz !== 204) {
        echo json_encode($adat, JSON_UNESCAPED_UNICODE);
    }
    exit;
}

function hiba(int $statusz, string $uzenet): void
{
    valasz($statusz, ['hiba' => $uzenet]);
}

function bejelentkezett_felhasznalo(): int
{
    if (empty($_SESSION['user_id'])) {
        hiba(401, 'Ehhez be kell jelentkezni.');
    }
    return (int)$_SESSION['user_id'];
}

function json_body(): array
{
    $nyers = file_get_contents('php://input');
    $adat = json_decode($nyers, true);
    return is_array($adat) ? $adat : [];
}

$metodus   = $_SERVER['REQUEST_METHOD'];
$eroforras = $_GET['eroforras'] ?? '';
$id        = isset($_GET['id']) ? (int)$_GET['id'] : null;

try {
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        throw new RuntimeException('A $pdo kapcsolat nem érhető el a Config.php betöltése után.');
    }

    switch ($eroforras) {
        case 'receptek':
            receptek($pdo, $metodus, $id);
            break;

        case 'bevasarlolista':
            bevasarlolista($pdo, $metodus, $id);
            break;

        default:
            hiba(404, 'Nincs ilyen erőforrás.');
    }
} catch (Throwable $e) {
    hiba(500, 'Szerverhiba történt.');
}

function receptek(PDO $pdo, string $metodus, ?int $id): void
{
    bejelentkezett_felhasznalo();

    if ($metodus === 'GET' && $id !== null) {
        $stmt = $pdo->prepare('SELECT * FROM receptek WHERE id = ?');
        $stmt->execute([$id]);
        $recept = $stmt->fetch();

        if (!$recept) {
            hiba(404, 'A recept nem található.');
        }

        $stmt = $pdo->prepare(
            'SELECT a.nev, ra.mennyiseg, ra.egyseg
               FROM recept_alapanyagok ra
               JOIN alapanyagok a ON a.id = ra.alapanyag_id
              WHERE ra.recept_id = ?'
        );
        $stmt->execute([$id]);
        $recept['hozzavalok'] = $stmt->fetchAll();

        valasz(200, $recept);
    }

    if ($metodus === 'GET') {
        $kereses = trim($_GET['kereses'] ?? '');

        if ($kereses !== '') {
            $stmt = $pdo->prepare(
                'SELECT id, nev, kategoria, elkeszitesi_ido
                   FROM receptek
                  WHERE nev LIKE ? OR kategoria LIKE ?
                  ORDER BY nev'
            );
            $minta = '%' . $kereses . '%';
            $stmt->execute([$minta, $minta]);
        } else {
            $stmt = $pdo->query(
                'SELECT id, nev, kategoria, elkeszitesi_ido
                   FROM receptek ORDER BY nev'
            );
        }

        valasz(200, $stmt->fetchAll());
    }

    if ($metodus === 'DELETE') {
        if ($id === null) {
            hiba(400, 'Hiányzik a törlendő recept azonosítója.');
        }

        $stmt = $pdo->prepare('DELETE FROM receptek WHERE id = ?');
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            hiba(404, 'A recept nem található.');
        }

        valasz(204, null);
    }

    hiba(405, 'Ez a művelet nem támogatott.');
}

function bevasarlolista(PDO $pdo, string $metodus, ?int $id): void
{
    $user_id = bejelentkezett_felhasznalo();

    if ($metodus === 'GET') {
        $stmt = $pdo->prepare(
            'SELECT id, alapanyag_nev AS nev, mennyiseg, egyseg, pipalva
               FROM bevasarlolista
              WHERE user_id = ?
              ORDER BY pipalva ASC, id DESC'
        );
        $stmt->execute([$user_id]);
        valasz(200, $stmt->fetchAll());
    }

    if ($metodus === 'POST') {
        $adat = json_body();
        $nev = trim($adat['nev'] ?? '');

        if ($nev === '') {
            hiba(400, 'A tétel neve kötelező.');
        }

        $mennyiseg = is_numeric($adat['mennyiseg'] ?? null) ? (float)$adat['mennyiseg'] : 1;
        $egyseg    = trim($adat['egyseg'] ?? '') ?: 'db';

        $stmt = $pdo->prepare(
            'INSERT INTO bevasarlolista (user_id, alapanyag_nev, mennyiseg, egyseg, pipalva)
             VALUES (?, ?, ?, ?, 0)'
        );
        $stmt->execute([$user_id, $nev, $mennyiseg, $egyseg]);

        valasz(201, ['id' => (int)$pdo->lastInsertId()]);
    }

    if ($id === null) {
        hiba(400, 'Hiányzik a tétel azonosítója.');
    }

    if ($metodus === 'PUT') {
        $stmt = $pdo->prepare(
            'UPDATE bevasarlolista
                SET pipalva = 1 - pipalva
              WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$id, $user_id]);

        if ($stmt->rowCount() === 0) {
            hiba(404, 'A tétel nem található.');
        }
        valasz(200, ['id' => $id]);
    }

    if ($metodus === 'DELETE') {
        $stmt = $pdo->prepare('DELETE FROM bevasarlolista WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $user_id]);

        if ($stmt->rowCount() === 0) {
            hiba(404, 'A tétel nem található.');
        }
        valasz(204, null);
    }

    hiba(405, 'Ez a művelet nem támogatott.');
}