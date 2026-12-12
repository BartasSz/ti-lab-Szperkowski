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
$wysokoscWykresu = max(60, count($uslugi) * 44 + 8);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Pracownia Rowerowa Szprycha w Bydgoszczy — profesjonalne przeglądy, centrowanie kół i przejrzysty cennik serwisu rowerowego.">
    <title>Szprycha — Pracownia Rowerowa w Bydgoszczy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="logo" href="#">
            <svg viewBox="0 0 120 64" width="64" height="34" role="img" aria-labelledby="logo-tytul">
                <title id="logo-tytul">Szprycha</title>
                <circle cx="28" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
                <circle cx="92" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
                <polyline points="28,42 48,14 80,14 92,42" fill="none" stroke="#0B1120" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <polyline points="48,14 60,42 80,14" fill="none" stroke="#0B1120" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Szprycha</span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false">Menu</button>
        <nav class="menu" aria-label="Nawigacja główna">
            <a href="#uslugi">Usługi</a>
            <a href="#cennik">Cennik</a>
            <a href="#kontakt">Kontakt</a>
            <a href="react.html">Wersja React</a>
            <a href="admin.php" class="menu-cta">Panel CMS</a>
        </nav>
    </header>

    <main>
        <section class="hero" aria-label="Wprowadzenie">
            <div>
                <p class="powitanie">
                    <span class="status-dot" aria-hidden="true"></span>
                    Cześć, <?= htmlspecialchars($imie) ?>! Otwarte dzisiaj do 18:00
                </p>
                <h1>Pracownia Rowerowa Szprycha</h1>
                <p class="hero-lead">
                    Precyzyjny serwis rowerowy w Bydgoszczy. Przygotowujemy rowery szosowe, gravelowe, MTB i miejskie — z jasnym cennikiem przed rozpoczęciem prac.
                </p>
                <div class="hero-actions">
                    <a class="btn-primary" href="#cennik">Sprawdź aktualny cennik</a>
                    <a class="btn-secondary" href="#uslugi">Zobacz pakiety usług</a>
                </div>
            </div>

            <div class="hero-panel" aria-label="Atuty pracowni">
                <p class="hero-panel-title">Dlaczego rowerzyści wybierają nas</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-value">24–48h</span>
                        <span class="stat-label">standardowy czas realizacji</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">1 200+</span>
                        <span class="stat-label">serwisów rocznie w Bydgoszczy</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">30 dni</span>
                        <span class="stat-label">gwarancji na regulację</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">0 zł</span>
                        <span class="stat-label">wstępna diagnoza i wycena</span>
                    </div>
                </div>
                <p class="hero-location">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#A5B4FC" stroke-width="2" aria-hidden="true">
                        <path d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10z"/>
                        <circle cx="12" cy="11" r="2.5"/>
                    </svg>
                    Bydgoszcz, ul. Fordońska 123 — bezpłatny parking pod serwisem
                </p>
            </div>
        </section>

        <section id="uslugi">
            <div class="section-head">
                <p class="section-kicker">Oferta serwisu</p>
                <h2>Usługi</h2>
                <p class="section-desc">Wybierz pakiet dopasowany do stanu Twojego roweru albo skorzystaj z pojedynczych napraw z cennika poniżej.</p>
            </div>

            <div class="cards">
                <article class="card">
                    <div class="card-top">
                        <span class="card-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                            </svg>
                        </span>
                    </div>
                    <h3>Przegląd podstawowy</h3>
                    <p>Idealny przed rozpoczęciem sezonu, gdy rower stał zimą i wymaga dokładnej regulacji.</p>
                    <ul class="card-features">
                        <li>Regulacja przerzutek i hamulców</li>
                        <li>Smarowanie łańcucha i linek</li>
                        <li>Kontrola luzów oraz ciśnienia w oponach</li>
                    </ul>
                    <div class="card-footer">
                        <p class="card_price">od 120 zł</p>
                        <a class="card-link" href="#cennik">Szczegóły →</a>
                    </div>
                </article>

                <article class="card card--highlight">
                    <div class="card-top">
                        <span class="card-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"/>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                        </span>
                        <span class="card-badge">Najczęściej wybierane</span>
                    </div>
                    <h3>Przegląd rozszerzony</h3>
                    <p>Kompleksowa konserwacja całego roweru dla osób pokonujących regularnie dłuższe trasy.</p>
                    <ul class="card-features">
                        <li>Wszystko z przeglądu podstawowego</li>
                        <li>Myjka ultradźwiękowa całego napędu</li>
                        <li>Centrowanie obu kół i serwis łożysk</li>
                    </ul>
                    <div class="card-footer">
                        <p class="card_price">od 200 zł</p>
                        <a class="card-link" href="#cennik">Szczegóły →</a>
                    </div>
                </article>

                <article class="card">
                    <div class="card-top">
                        <span class="card-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <circle cx="12" cy="12" r="2"/>
                                <line x1="12" y1="3" x2="12" y2="10"/>
                                <line x1="12" y1="14" x2="12" y2="21"/>
                                <line x1="3" y1="12" x2="10" y2="12"/>
                                <line x1="14" y1="12" x2="21" y2="12"/>
                            </svg>
                        </span>
                    </div>
                    <h3>Centrowanie koła</h3>
                    <p>Usuwanie bicia bocznego i promieniowego na profesjonalnej centrownicy z tensometrem.</p>
                    <ul class="card-features">
                        <li>Wyrównanie naciągu szprych</li>
                        <li>Kontrola obręczy i nypli</li>
                        <li>Pomiar symetrii koła względem ramy</li>
                    </ul>
                    <div class="card-footer">
                        <p class="card_price">od 60 zł</p>
                        <a class="card-link" href="#cennik">Szczegóły →</a>
                    </div>
                </article>
            </div>
        </section>

        <section id="cennik">
            <div class="section-head">
                <p class="section-kicker">Aktualne stawki na żywo</p>
                <h2>Cennik</h2>
                <p class="section-desc">Lista aktualizowana bezpośrednio z naszej bazy usług. Wpisz budżet maksymalny, aby natychmiast zawęzić wyniki.</p>
            </div>

            <div class="panel-box">
                <form class="filter-bar" method="get" action="index.php#cennik">
                    <label for="max">Cena maksymalna (zł):</label>
                    <input id="max" name="max" type="number" min="1" placeholder="np. 150"
                           value="<?= htmlspecialchars($maxRaw) ?>">
                    <button type="submit">Filtruj</button>
                    <?php if ($maxRaw !== ''): ?>
                        <a href="index.php#cennik">Wyczyść filtr</a>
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

                <div class="chart-header">
                    <h3 class="chart-title">Popularność usług</h3>
                    <p class="chart-subtitle">Liczba realizacji w bieżącym sezonie</p>
                </div>
                <div class="chart-wrap">
                    <svg id="wykres" viewBox="0 0 600 <?= $wysokoscWykresu ?>" role="img" aria-label="Wykres popularności usług">
                        <defs>
                            <linearGradient id="barGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#4426FF"/>
                                <stop offset="100%" stop-color="#7C3AED"/>
                            </linearGradient>
                        </defs>
                        <?php foreach ($uslugi as $i => $usluga): ?>
                            <?php
                                $y = $i * 44 + 8;
                                $pop = (int) $usluga['popularnosc'];
                                $dlugosc = ($pop / $najwiekszaPop) * 330;
                            ?>
                            <text x="0" y="<?= $y + 16 ?>" font-size="14" font-weight="600" fill="#1E293B"><?= htmlspecialchars($usluga['nazwa']) ?></text>
                            <rect x="200" y="<?= $y ?>" width="330" height="22" rx="11" fill="#E2E8F0"/>
                            <?php if ($dlugosc > 0): ?>
                                <rect x="200" y="<?= $y ?>" width="<?= $dlugosc ?>" height="22" rx="11" fill="url(#barGrad)"/>
                            <?php endif; ?>
                            <text x="546" y="<?= $y + 16 ?>" font-size="14" font-weight="700" fill="#0B1120"><?= $pop ?></text>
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
                <p class="footer-heading">Pracownia Rowerowa Szprycha</p>
                <p>ul. Fordońska 123, 85-739 Bydgoszcz</p>
                <p>Telefon: <a href="tel:+48500100200">500 100 200</a></p>
                <p>E-mail: <a href="mailto:kontakt@szprycha.pl">kontakt@szprycha.pl</a></p>
            </div>
            <div>
                <p class="footer-heading">Godziny otwarcia</p>
                <p>Poniedziałek – Piątek: 9:00 – 18:00</p>
                <p>Sobota: 9:00 – 14:00</p>
                <p>Niedziela: nieczynne</p>
            </div>
            <div class="footer-links">
                <p class="footer-heading">Skróty projektu</p>
                <a href="react.html">Cennik w wersji React (API)</a>
                <a href="admin.php">Panel administratora CMS</a>
                <a href="api.php">Podgląd surowego JSON (API)</a>
            </div>
        </div>
        <div class="footer-copy">
            <span>© <?= $rok ?> <?= htmlspecialchars($firma) ?>. Wszelkie prawa zastrzeżone.</span>
            <span>Bydgoszcz · Serwis rowerowy</span>
        </div>
    </footer>
</body>
</html>