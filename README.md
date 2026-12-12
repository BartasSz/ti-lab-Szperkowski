# Pracownia Rowerowa Szprycha — projekt semestralny (Technologie Internetowe)

Kompletna aplikacja webowa wraz z mini-CMS i REST API zrealizowana w ramach laboratoriów 1–4.

## Technologie
- **Frontend:** HTML5 (semantyka, WCAG 2.1), CSS3 (Flexbox, RWD, animacje), JavaScript (Fetch API, debounce, AbortController, SVG), React 18 (CDN), Bootstrap 5 (panel CMS)
- **Backend:** PHP 8.3 (PDO, sesje, tokeny CSRF, JSON API)
- **Baza danych:** SQLite (`szprycha.sqlite`, wykluczona w `.gitignore`)

## Zrealizowany zakres (Lab 1–4 + bonusy)
- **Lab 1:** Semantyczna strona główna (`index.html`, `style.css`), nawigacja Flexbox, responsywne karty usług z efektem hover (`-6px` + cień), media queries (`< 600px`), wynik Lighthouse Accessibility **100/100**, publikacja na GitHub Pages.
- **Lab 2:** Mobilne menu w `app.js` (`defer`, `aria-expanded`), strona dynamiczna `index.php`, logo wektorowe SVG, powitanie z parametru `GET` (`?imie=`) chronione przez `htmlspecialchars()`, wykres popularności SVG generowany po stronie PHP.
- **Lab 3:** Baza SQLite (`baza.php`, idempotentny `setup.php`), logowanie z `password_hash()` / `password_verify()` i regeneracją sesji (`login.php`, `auth.php`, `wyloguj.php`), panel CMS (`admin.php`) z Bootstrapem 5, edycja usług (`edytuj.php`), ochrona CSRF (`hash_equals()`), filtr ceny `?max=` po stronie PHP (`prepare()`).
- **Lab 4:** REST API (`api.php`) obsługujące `GET` (z filtrem `?max=`), `POST` (`201`, weryfikacja sesji `401`, `Content-Type: application/json` `415`, walidacja `400`) oraz `DELETE` (`204 No Content`), filtrowanie na żywo z debounce i `AbortController`, dynamiczny wykres SVG, panel CMS bez przeładowania ze wskaźnikami `spinner-border` oraz osobny widok cennika w React (`react.html`).

## Uruchomienie lokalne / w Codespaces
```bash
php setup.php
php -S 0.0.0.0:8000