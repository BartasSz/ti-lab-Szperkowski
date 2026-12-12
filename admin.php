<?php
require 'auth.php';
require 'baza.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Nieprawidłowy token CSRF.');
    }

    $akcja = $_POST['akcja'] ?? '';

    if ($akcja === 'dodaj') {
        $nazwa = trim($_POST['nazwa'] ?? '');
        $cena = (int) ($_POST['cena'] ?? 0);

        if ($nazwa !== '' && mb_strlen($nazwa) <= 100 && $cena > 0) {
            $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena) VALUES (:nazwa, :cena)');
            $z->execute(['nazwa' => $nazwa, 'cena' => $cena]);
            header('Location: admin.php?ok=dodano');
            exit;
        }
    }

    if ($akcja === 'usun') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $z = $pdo->prepare('DELETE FROM uslugi WHERE id = :id');
            $z->execute(['id' => $id]);
            header('Location: admin.php?ok=usunieto');
            exit;
        }
    }
}

$uslugi = $pdo->query('SELECT id, nazwa, cena FROM uslugi ORDER BY nazwa')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel CMS - Szprycha</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <script src="admin.js" defer></script>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand">Szprycha — Panel CMS</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light">Zalogowany: <?= htmlspecialchars($_SESSION['uzytkownik']) ?></span>
                <a href="wyloguj.php" class="btn btn-sm btn-outline-light">Wyloguj</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div id="komunikat"></div>

        <?php if (isset($_GET['ok']) && $_GET['ok'] === 'dodano'): ?>
            <div class="alert alert-success">Usługa została dodana.</div>
        <?php elseif (isset($_GET['ok']) && $_GET['ok'] === 'edytowano'): ?>
            <div class="alert alert-info">Usługa została zaktualizowana.</div>
        <?php elseif (isset($_GET['ok']) && $_GET['ok'] === 'usunieto'): ?>
            <div class="alert alert-warning">Usługa została usunięta.</div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <h3>
                    Lista usług
                    <span id="spinner-panel" class="spinner-border spinner-border-sm text-primary ms-2 d-none" role="status">
                        <span class="visually-hidden">Ładowanie...</span>
                    </span>
                </h3>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Usługa</th>
                            <th>Cena</th>
                            <th>Akcja</th>
                        </tr>
                    </thead>
                    <tbody id="lista-uslug" data-csrf="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                        <?php foreach ($uslugi as $usluga): ?>
                            <tr>
                                <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
                                <td><?= (int) $usluga['cena'] ?> zł</td>
                                <td class="d-flex gap-1">
                                    <a href="edytuj.php?id=<?= (int) $usluga['id'] ?>" class="btn btn-sm btn-outline-secondary">Edytuj</a>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                        <input type="hidden" name="akcja" value="usun">
                                        <input type="hidden" name="id" value="<?= (int) $usluga['id'] ?>">
                                        <button class="btn btn-sm btn-outline-danger">Usuń</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="col-lg-4">
                <h3>Dodaj usługę</h3>
                <form id="formularz-dodaj" method="post">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                    <input type="hidden" name="akcja" value="dodaj">
                    <div class="mb-3">
                        <label for="nazwa" class="form-label">Nazwa</label>
                        <input id="nazwa" name="nazwa" class="form-control" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label for="cena" class="form-label">Cena (zł)</label>
                        <input id="cena" name="cena" type="number" min="1" class="form-control" required>
                    </div>
                    <button id="btn-dodaj" class="btn btn-primary w-100">
                        <span id="spinner-dodaj" class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true"></span>
                        <span>Dodaj</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>