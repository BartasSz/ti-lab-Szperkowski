<?php
require 'auth.php';
require 'baza.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: admin.php');
    exit;
}

$blad = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Nieprawidłowy token CSRF.');
    }

    $nazwa = trim($_POST['nazwa'] ?? '');
    $cena = (int) ($_POST['cena'] ?? 0);
$popularnosc = max(0, (int) ($_POST['popularnosc'] ?? 0));
    if ($nazwa !== '' && mb_strlen($nazwa) <= 100 && $cena > 0) {
        $z = $pdo->prepare('UPDATE uslugi SET nazwa = :nazwa, cena = :cena, popularnosc = :popularnosc WHERE id = :id');
        $z->execute([
            'nazwa' => $nazwa,
            'cena' => $cena,
            'popularnosc' => $popularnosc,
            'id' => $id
        ]);
        header('Location: admin.php?ok=edytowano');
        exit;
    }

    $blad = 'Podaj poprawną nazwę (do 100 znaków) oraz cenę większą od 0.';
}

$z = $pdo->prepare('SELECT id, nazwa, cena, popularnosc FROM uslugi WHERE id = :id');
$z->execute(['id' => $id]);
$usluga = $z->fetch();

if (!$usluga) {
    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edycja usługi - Szprycha</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin.php">Szprycha — Panel CMS</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light">Zalogowany: <?= htmlspecialchars($_SESSION['uzytkownik']) ?></span>
                <a href="wyloguj.php" class="btn btn-sm btn-outline-light">Wyloguj</a>
            </div>
        </div>
    </nav>

    <div class="container" style="max-width: 520px;">
        <h2 class="mb-3">Edytuj usługę</h2>

        <?php if ($blad !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($blad) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
            <input type="hidden" name="id" value="<?= (int) $usluga['id'] ?>">

            <div class="mb-3">
                <label for="nazwa" class="form-label">Nazwa</label>
                <input id="nazwa" name="nazwa" class="form-control" required maxlength="100"
                       value="<?= htmlspecialchars($usluga['nazwa']) ?>">
            </div>

            <div class="mb-3">
                <label for="cena" class="form-label">Cena (zł)</label>
                <input id="cena" name="cena" type="number" min="1" class="form-control" required
                       value="<?= (int) $usluga['cena'] ?>">
            </div>
<div class="mb-3">
    <label for="popularnosc" class="form-label">Popularność (liczba realizacji)</label>
    <input id="popularnosc" name="popularnosc" type="number" min="0" class="form-control"
           value="<?= (int) $usluga['popularnosc'] ?>" required>
</div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Zapisz zmiany</button>
                <a href="admin.php" class="btn btn-outline-secondary">Anuluj</a>
            </div>
        </form>
    </div>
</body>
</html>