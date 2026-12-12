<?php
$firma = 'Szprycha';
$rok = date('Y');
$imie = trim($_GET['imie'] ?? '');
if ($imie === '') {
    $imie = 'Gościu';
}

require 'baza.php';

$maxRaw = trim($_GET['max'] ?? '');
if ($maxRaw !== '' && is_numeric($maxRaw)) {
    $z = $pdo->prepare('SELECT nazwa, cena, popularnosc FROM uslugi WHERE cena <= :max ORDER BY cena');
    $z->execute(['max' => (int) $maxRaw]);
    $uslugi = $z->fetchAll();
} else {
    $uslugi = $pdo->query('SELECT nazwa, cena, popularnosc FROM uslugi ORDER BY cena')->fetchAll();
}

$najwiekszaPop = 1;
foreach ($uslugi as $u) {
    if ((int) $u['popularnosc'] > $najwiekszaPop) {
        $najwiekszaPop = (int) $u['popularnosc'];
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Pracownia Rowerowa Szprycha w Bydgoszczy — przeglądy, naprawy i cennik usług serwisowych.">
    <title>Szprycha - serwis rowerowy</title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="logo" href="#">
            <svg viewBox="0 0 120 64" width="72" height="38" role="img" aria-labelledby="logo-tytul">
                <title id="logo-tytul">Szprycha</title>
                <circle cx="28" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
                <circle cx="92" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
                <polyline points="28,42 48,14 80,14 92,42" fill="none" stroke="#111" stroke-width="5"/>
                <polyline points="48,14 60,42 80,14" fill="none" stroke="#111" stroke-width="5"/>
            </svg>
            <span>Szprycha</span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false">Menu</button>
        <nav class="menu" aria-label="Nawigacja główna">
            <a href="#uslugi">Usługi</a>
            <a href="#cennik">Cennik</a>
            <a href="#kontakt">Kontakt</a>
            <a href="react.html">Wersja React</a>
        </nav>
    </header>

    <main>
        <section class="hero" aria-label="Wprowadzenie">
            <p class="powitanie">Cześć, <?= htmlspecialchars($imie) ?>!</p>
            <h1>Pracownia Rowerowa Szprycha</h1>
            <p class="hero-lead">
                Kompleksowy serwis rowerowy w Bydgoszczy. Szybkie przeglądy, precyzyjne centrowanie kół i przejrzysty cennik bez ukrytych kosztów.
            </p>
            <a class="btn-primary" href="#cennik">Sprawdź aktualny cennik</a>
        </section>

        <section id="uslugi">
            <h2>Usługi</h2>
            <div class="cards">
                <article class="card">
                    <h3>Przegląd podstawowy</h3>
                    <p>Regulacja hamulców i przerzutek, smarowanie napędu oraz kontrola ciśnienia i luzów.</p>
                    <p class="card_price">od 120 zł</p>
                </article>

                <article class="card card--highlight">
                    <span class="card-badge">Najczęściej wybierane</span>
                    <h3>Przegląd rozszerzony</h3>
                    <p>Kompleksowy serwis całego roweru z czyszczeniem napędu, centrowaniem kół i przeglądem łożysk.</p>
                    <p class="card_price">od 200 zł</p>
                </article>

                <article class="card">
                    <h3>Centrowanie koła</h3>
                    <p>Precyzyjne wyrównanie naciągu szprych oraz kontrola bicia bocznego i promieniowego obręczy.</p>
                    <p class="card_price">od 60 zł</p>
                </article>
            </div>
        </section>

        <section id="cennik">
            <h2>Cennik</h2>
            <div class="panel-box">
                <form class="filter-bar" method="get" action="index.php#cennik">
                    <label for="max">Cena maksymalna (zł):</label>
                    <input id="max" name="max" type="number" min="1" placeholder="np. 150"
                           value="<?= htmlspecialchars($maxRaw) ?>">
                    <button type="submit">Filtruj</button>
                    <?php if ($maxRaw !== ''): ?>
                        <a href="index.php#cennik">Wyczyść</a>
                    <?php endif; ?>
                </form>

                <p id="status" role="status"></p>

                <table class="price-table">
                    <thead>
                        <tr>
                            <th>Usługa</th>
                            <th class="num">Cena</th>
                        </tr>
                    </thead>
                    <tbody id="cennik-cialo">
                        <?php foreach ($uslugi as $usluga): ?>
                            <tr>
                                <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
                                <td class="num"><?= (int) $usluga['cena'] ?> zł</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <h3 class="chart-title">Popularność usług</h3>
                <div class="chart-wrap">
                    <svg id="wykres" width="520" height="<?= max(40, count($uslugi) * 40) ?>" role="img" aria-label="Wykres popularności usług">
                        <?php foreach ($uslugi as $i => $usluga): ?>
                            <?php
                                $y = $i * 40;
                                $pop = (int) $usluga['popularnosc'];
                                $dlugosc = ($pop / $najwiekszaPop) * 260;
                            ?>
                            <text x="0" y="<?= $y + 19 ?>" font-size="14" fill="#1E293B"><?= htmlspecialchars($usluga['nazwa']) ?></text>
                            <rect x="180" y="<?= $y ?>" width="<?= $dlugosc ?>" height="28" rx="6" fill="#4426FF"/>
                            <text x="<?= 180 + $dlugosc + 8 ?>" y="<?= $y + 19 ?>" font-size="14" font-weight="600" fill="#1E293B"><?= $pop ?></text>
                        <?php endforeach; ?>
                    </svg>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontakt">
        <h2>Kontakt</h2>
        <div class="footer-grid">
            <div>
                <p><strong>Pracownia Rowerowa Szprycha</strong></p>
                <p>Bydgoszcz, ul. Fordońska 123</p>
                <p>Telefon: <a href="tel:+48500100200">500 100 200</a></p>
                <p>E-mail: <a href="mailto:kontakt@szprycha.pl">kontakt@szprycha.pl</a></p>
            </div>
            <div class="footer-links">
                <p><strong>Skróty projektu</strong></p>
                <a href="react.html">Cennik w wersji React (API)</a>
                <a href="admin.php">Panel administratora CMS</a>
            </div>
        </div>
        <p class="footer-copy">© <?= $rok ?> <?= htmlspecialchars($firma) ?></p>
    </footer>
</body>
</html>