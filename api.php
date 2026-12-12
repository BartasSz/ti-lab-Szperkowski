<?php
require 'baza.php';

header('Content-Type: application/json; charset=utf-8');

function odpowiedz(int $kod, array $dane): void {
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $maxRaw = trim($_GET['max'] ?? '');

    if ($maxRaw !== '' && is_numeric($maxRaw)) {
        $z = $pdo->prepare('SELECT id, nazwa, cena, popularnosc FROM uslugi WHERE cena <= :max ORDER BY cena');
        $z->execute(['max' => (int) $maxRaw]);
        $uslugi = $z->fetchAll();
    } else {
        $uslugi = $pdo->query('SELECT id, nazwa, cena, popularnosc FROM uslugi ORDER BY cena')->fetchAll();
    }

    odpowiedz(200, $uslugi);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();

    if (empty($_SESSION['uzytkownik'])) {
        odpowiedz(401, ['blad' => 'Brak autoryzacji. Zaloguj się.']);
    }

    if (!str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
        odpowiedz(415, ['blad' => 'Wymagany nagłówek Content-Type: application/json.']);
    }

    $dane = json_decode(file_get_contents('php://input'), true);
    if (!is_array($dane)) {
        odpowiedz(400, ['blad' => 'Nieprawidłowy format JSON.']);
    }

    $nazwa = trim($dane['nazwa'] ?? '');
    $cena = (int) ($dane['cena'] ?? 0);

    if ($nazwa === '' || mb_strlen($nazwa) > 100 || $cena <= 0) {
        odpowiedz(400, ['blad' => 'Podaj nazwę usługi oraz cenę większą od 0.']);
    }

    $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena) VALUES (:nazwa, :cena)');
    $z->execute(['nazwa' => $nazwa, 'cena' => $cena]);
    $id = (int) $pdo->lastInsertId();

    odpowiedz(201, [
        'id' => $id,
        'nazwa' => $nazwa,
        'cena' => $cena,
        'popularnosc' => 0
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    session_start();

    if (empty($_SESSION['uzytkownik'])) {
        odpowiedz(401, ['blad' => 'Brak autoryzacji. Zaloguj się.']);
    }

    $id = (int) ($_GET['id'] ?? 0);
    if ($id <= 0) {
        odpowiedz(400, ['blad' => 'Nieprawidłowe ID usługi.']);
    }

    $z = $pdo->prepare('DELETE FROM uslugi WHERE id = :id');
    $z->execute(['id' => $id]);

    if ($z->rowCount() === 0) {
        odpowiedz(404, ['blad' => 'Nie znaleziono usługi o podanym ID.']);
    }

    http_response_code(204);
    exit;
}

header('Allow: GET, POST, DELETE');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);