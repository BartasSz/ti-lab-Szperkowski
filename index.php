<?php
$firma = 'Szprycha';
$rok = date('Y');
$imie = trim($_GET['imie'] ?? '');
if ($imie === '') {
    $imie = 'Gościu';
}
date_default_timezone_set('Europe/Warsaw');
$dzienTygodnia = (int) date('N'); // 1 (poniedziałek) – 7 (niedziela)
$minutyDnia = ((int) date('H')) * 60 + (int) date('i');

$czyOtwarte = false;
$statusGodzin = 'Zamknięte · otwieramy w poniedziałek o 9:00';

if ($dzienTygodnia >= 1 && $dzienTygodnia <= 5) {
    if ($minutyDnia >= 9 * 60 && $minutyDnia < 18 * 60) {
        $czyOtwarte = true;
        $statusGodzin = 'Otwarte teraz (do 18:00)';
    } elseif ($minutyDnia < 9 * 60) {
        $statusGodzin = 'Zamknięte · otwieramy dzisiaj o 9:00';
    } elseif ($dzienTygodnia === 5) {
        $statusGodzin = 'Zamknięte · otwieramy w sobotę o 9:00';
    } else {
        $statusGodzin = 'Zamknięte · otwieramy jutro o 9:00';
    }
} elseif ($dzienTygodnia === 6) {
    if ($minutyDnia >= 9 * 60 && $minutyDnia < 14 * 60) {
        $czyOtwarte = true;
        $statusGodzin = 'Otwarte teraz (do 14:00)';
    } elseif ($minutyDnia < 9 * 60) {
        $statusGodzin = 'Zamknięte · otwieramy dzisiaj o 9:00';
    } else {
        $statusGodzin = 'Zamknięte · otwieramy w poniedziałek o 9:00';
    }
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
    <div class="scroll-progress" id="scroll-progress" aria-hidden="true"></div>

    <header class="site-header">
        <a class="logo" href="#">
            <svg viewBox="0 0 120 64" width="64" height="34" role="img" aria-labelledby="logo-tytul">
                <title id="logo-tytul">Szprycha</title>
                <circle class="logo-wheel" cx="28" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
                <circle class="logo-wheel" cx="92" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
                <polyline class="logo-frame" points="28,42 48,14 80,14 92,42" fill="none" stroke="#0B1120" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <polyline class="logo-frame" points="48,14 60,42 80,14" fill="none" stroke="#0B1120" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Szprycha</span>
        </a>

        <div class="header-controls">
            <button class="menu-toggle" type="button" aria-expanded="false">Menu</button>
            <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Przełącz tryb ciemny" aria-pressed="false" title="Zmień motyw">
                <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
                <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="5"/>
                    <line x1="12" y1="1" x2="12" y2="3"/>
                    <line x1="12" y1="21" x2="12" y2="23"/>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                    <line x1="1" y1="12" x2="3" y2="12"/>
                    <line x1="21" y1="12" x2="23" y2="12"/>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                </svg>
            </button>
        </div>

        <nav class="menu" aria-label="Nawigacja główna">
            <a href="#uslugi">Usługi</a>
            <a href="#proces">Jak działamy</a>
            <a href="#cennik">Cennik</a>
            <a href="#faq">FAQ</a>
            <a href="#kontakt">Kontakt</a>
            <a href="react.html">React</a>
            <a href="admin.php" class="menu-cta">Panel CMS</a>
        </nav>
    </header>

    <main>
        <section class="hero" aria-label="Wprowadzenie">
            <div>
                <p class="powitanie">
    <span id="status-dot" class="status-dot<?= $czyOtwarte ? '' : ' status-dot--closed' ?>" aria-hidden="true"></span>
    <span>Cześć, <?= htmlspecialchars($imie) ?>! <span id="status-godzin"><?= htmlspecialchars($statusGodzin) ?></span></span>
</p>
                <h1>Pracownia Rowerowa Szprycha</h1>
                <p class="hero-lead">
                    Precyzyjny serwis rowerowy w Bydgoszczy. Przygotowujemy rowery szosowe, gravelowe, MTB i miejskie — z jasnym cennikiem przed rozpoczęciem prac.
                </p>
                <div class="hero-actions">
                    
                    <a class="btn-primary" href="#cennik">Sprawdź aktualny cennik</a>
                    <a class="btn-secondary" href="#uslugi">Zobacz pakiety usług</a>
                </div>
                
                <p class="hero-rating">
                    <span class="stars" aria-hidden="true">★★★★★</span>
                    <strong>4.9 / 5.0</strong> — ocenione przez ponad 180 rowerzystów z Bydgoszczy
                </p>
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
                        <a class="card-link" href="#kontakt" class="card-link">Umów serwis &rarr;</a>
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
                    <h3>Serwis pełny</h3>
                    <p>Kompleksowa konserwacja całego roweru dla osób pokonujących regularnie dłuższe trasy.</p>
                    <ul class="card-features">
                        <li>Wszystko z przeglądu podstawowego</li>
                        <li>Myjka ultradźwiękowa całego napędu</li>
                        <li>Centrowanie obu kół i serwis łożysk</li>
                    </ul>
                    <div class="card-footer">
                        <p class="card_price">od 350 zł</p>
                        <a class="card-link" href="#kontakt" class="card-link">Umów serwis &rarr;</a>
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
                        <a class="card-link" href="#kontakt" class="card-link">Umów serwis &rarr;</a>
                    </div>
                </article>
            </div>
        </section>

        <section id="proces">
            <div class="section-head">
                <p class="section-kicker">Przejrzyste zasady</p>
                <h2>Jak wygląda serwis?</h2>
                <p class="section-desc">Bez niespodzianek przy odbiorze — każdą dodatkową część konsultujemy telefonicznie przed wymianą.</p>
            </div>

            <ol class="steps">
                <li class="step-card">
                    <span class="step-num" aria-hidden="true">01</span>
                    <h3>Zostawiasz rower</h3>
                    <p>Przywozisz sprzęt bez umawiania na prostą naprawę lub rezerwujesz termin przeglądu telefonicznie.</p>
                </li>
                <li class="step-card">
                    <span class="step-num" aria-hidden="true">02</span>
                    <h3>Diagnoza i wycena</h3>
                    <p>Sprawdzamy zużycie napędu, hamulców i łożysk, po czym podajemy dokładny koszt oraz czas odbioru.</p>
                </li>
                <li class="step-card">
                    <span class="step-num" aria-hidden="true">03</span>
                    <h3>SMS i odbiór</h3>
                    <p>Po jeździe próbnej wysyłamy wiadomość SMS, że rower jest gotowy do drogi z 30-dniową gwarancją.</p>
                </li>
            </ol>
        </section>

        <section id="cennik">
            <div class="section-head">
                <p class="section-kicker">Aktualne stawki na żywo</p>
                <h2>Cennik</h2>
                <p class="section-desc">Wybierz gotowy przedział cenowy albo wpisz własną kwotę maksymalną.</p>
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

                <div class="filter-meta">
                    <div class="filter-chips" role="group" aria-label="Szybkie progi cenowe">
                        <button type="button" class="chip<?= $maxRaw === '' ? ' chip--active' : '' ?>" data-max="">Wszystkie</button>
                        <button type="button" class="chip<?= $maxRaw === '50' ? ' chip--active' : '' ?>" data-max="50">Do 50 zł</button>
                        <button type="button" class="chip<?= $maxRaw === '100' ? ' chip--active' : '' ?>" data-max="100">Do 100 zł</button>
                        <button type="button" class="chip<?= $maxRaw === '200' ? ' chip--active' : '' ?>" data-max="200">Do 200 zł</button>
                    </div>
                    <p id="licznik-uslug" class="results-count">Wyświetlono usług: <?= count($uslugi) ?></p>
                </div>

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
                            <text class="svg-label" x="0" y="<?= $y + 16 ?>"><?= htmlspecialchars($usluga['nazwa']) ?></text>
                            <rect class="svg-track" x="200" y="<?= $y ?>" width="330" height="22" rx="11"/>
                            <?php if ($dlugosc > 0): ?>
                                <rect x="200" y="<?= $y ?>" width="<?= $dlugosc ?>" height="22" rx="11" fill="url(#barGrad)"/>
                            <?php endif; ?>
                            <text class="svg-value" x="546" y="<?= $y + 16 ?>"><?= $pop ?></text>
                        <?php endforeach; ?>
                    </svg>
                </div>
            </div>
        </section>

        <section id="faq">
            <div class="section-head">
                <p class="section-kicker">Baza wiedzy</p>
                <h2>Najczęstsze pytania</h2>
                <p class="section-desc">Krótkie odpowiedzi na pytania, które najczęściej zadają nam klienci przed pierwszą wizytą.</p>
            </div>

            <div class="faq-list">
                <details class="faq-item">
                    <summary>Czy muszę umawiać się wcześniej na wymianę dętki lub regulację?</summary>
                    <p class="faq-body">Drobne naprawy (wymiana dętki, regulacja przerzutki czy klocków) wykonujemy z marszu, często tego samego dnia. Na pełny przegląd sezonowy warto zadzwonić dzień wcześniej.</p>
                </details>
                <details class="faq-item">
                    <summary>Czy serwisujecie również rowery elektryczne (e-bike)?</summary>
                    <p class="faq-body">Tak — obsługujemy część mechaniczną wszystkich rowerów elektrycznych (napędy, hamulce hydrauliczne, wzmacniane koła i opony) oraz podstawową diagnostykę układów Bosch i Shimano Steps.</p>
                </details>
                <details class="faq-item">
                    <summary>Jakie formy płatności akceptujecie przy odbiorze?</summary>
                    <p class="faq-body">Możesz zapłacić kartą zbliżeniowo, telefonem (Apple Pay / Google Pay), BLIK-iem oraz gotówką. Na każdą usługę wystawiamy paragon lub fakturę VAT.</p>
                </details>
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

    <button id="back-to-top" class="back-to-top" type="button" aria-label="Wróć na górę strony" title="Wróć na górę">↑</button>
</body>
</html>