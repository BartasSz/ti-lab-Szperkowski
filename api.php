<?php
require 'baza.php';

// Informujemy klienta HTTP, że odpowiedź to czysty JSON w kodowaniu UTF-8
header('Content-Type: application/json; charset=utf-8');

// Funkcja pomocnicza: ustawia kod statusu HTTP, serializuje tablicę do JSON i kończy skrypt
function odpowiedz(int $kod, array $dane): void {
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);
    exit;
}

// Obsługa żądań odczytu (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $uslugi = $pdo->query('SELECT id, nazwa, cena, popularnosc FROM uslugi ORDER BY cena')->fetchAll();
    odpowiedz(200, $uslugi);
}

// Każda inna metoda HTTP (np. PUT, DELETE, POST na tym etapie) zwraca błąd 405
header('Allow: GET');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);