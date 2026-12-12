// 1. Obsługa menu mobilnego
const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

if (przycisk && menu) {
  przycisk.addEventListener('click', function () {
    const otwarte = menu.classList.toggle('menu--open');
    przycisk.setAttribute('aria-expanded', otwarte);
  });

  // Zamykanie menu mobilnego po kliknięciu linku
  menu.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', function () {
      if (menu.classList.contains('menu--open')) {
        menu.classList.remove('menu--open');
        przycisk.setAttribute('aria-expanded', 'false');
      }
    });
  });
}
// Synchronizacja statusu otwarcia z zegarem i kalendarzem systemowym
function aktualizujStatusOtwarcia() {
  const kropka = document.getElementById('status-dot');
  const tekstStatusu = document.getElementById('status-godzin');
  if (!kropka || !tekstStatusu) return;

  const teraz = new Date();
  const dzien = teraz.getDay(); // 0 = niedziela, 1 = poniedziałek, ..., 6 = sobota
  const minuty = teraz.getHours() * 60 + teraz.getMinutes();

  let otwarte = false;
  let komunikat = 'Zamknięte · otwieramy w poniedziałek o 9:00';

  if (dzien >= 1 && dzien <= 5) {
    if (minuty >= 9 * 60 && minuty < 18 * 60) {
      otwarte = true;
      komunikat = 'Otwarte teraz (do 18:00)';
    } else if (minuty < 9 * 60) {
      komunikat = 'Zamknięte · otwieramy dzisiaj o 9:00';
    } else if (dzien === 5) {
      komunikat = 'Zamknięte · otwieramy w sobotę o 9:00';
    } else {
      komunikat = 'Zamknięte · otwieramy jutro o 9:00';
    }
  } else if (dzien === 6) {
    if (minuty >= 9 * 60 && minuty < 14 * 60) {
      otwarte = true;
      komunikat = 'Otwarte teraz (do 14:00)';
    } else if (minuty < 9 * 60) {
      komunikat = 'Zamknięte · otwieramy dzisiaj o 9:00';
    } else {
      komunikat = 'Zamknięte · otwieramy w poniedziałek o 9:00';
    }
  }

  kropka.classList.toggle('status-dot--closed', !otwarte);
  tekstStatusu.textContent = komunikat;
}

aktualizujStatusOtwarcia();
setInterval(aktualizujStatusOtwarcia, 30000);
// 2. Tryb ciemny / jasny z zapamiętaniem w localStorage
const themeToggle = document.getElementById('theme-toggle');

function ustawMotyw(ciemny) {
  document.body.classList.toggle('dark', ciemny);
  if (themeToggle) {
    themeToggle.setAttribute('aria-pressed', String(ciemny));
    themeToggle.setAttribute(
      'aria-label',
      ciemny ? 'Przełącz na tryb jasny' : 'Przełącz na tryb ciemny'
    );
  }
}

const zapisanyMotyw = localStorage.getItem('szprycha-theme');
if (zapisanyMotyw === 'dark') {
  ustawMotyw(true);
}

if (themeToggle) {
  themeToggle.addEventListener('click', function () {
    const nowyStan = !document.body.classList.contains('dark');
    ustawMotyw(nowyStan);
    localStorage.setItem('szprycha-theme', nowyStan ? 'dark' : 'light');
  });
}

// 3. Pasek postępu przewijania i przycisk powrotu na górę
const scrollProgress = document.getElementById('scroll-progress');
const backToTop = document.getElementById('back-to-top');

window.addEventListener('scroll', function () {
  const maksPrzewiniecie =
    document.documentElement.scrollHeight - window.innerHeight;

  if (scrollProgress && maksPrzewiniecie > 0) {
    const procent = Math.min(100, (window.scrollY / maksPrzewiniecie) * 100);
    scrollProgress.style.width = procent + '%';
  }

  if (backToTop) {
    backToTop.classList.toggle('visible', window.scrollY > 360);
  }
}, { passive: true });

if (backToTop) {
  backToTop.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

// 4. Dynamiczny cennik, szybkie chipy, filtr i wykres SVG (index.php)
const statusInfo = document.getElementById('status');
const tabelaCialo = document.getElementById('cennik-cialo');
const poleMax = document.getElementById('max');
const wykres = document.getElementById('wykres');
const licznikUslug = document.getElementById('licznik-uslug');
const chipy = document.querySelectorAll('.chip');
const SVG_NS = 'http://www.w3.org/2000/svg';

function zaznaczAktywnyChip(wartosc) {
  chipy.forEach(function (chip) {
    chip.classList.toggle('chip--active', chip.dataset.max === wartosc);
  });
}

function pokazTabele(uslugi) {
  tabelaCialo.innerHTML = '';

  if (licznikUslug) {
    licznikUslug.textContent = 'Wyświetlono usług: ' + uslugi.length;
  }

  if (uslugi.length === 0) {
    const wiersz = document.createElement('tr');
    const komorka = document.createElement('td');
    komorka.colSpan = 2;
    komorka.textContent = 'Brak usług w wybranym przedziale cenowym.';
    wiersz.append(komorka);
    tabelaCialo.append(wiersz);
    return;
  }

  uslugi.forEach(function (usluga) {
    const wiersz = document.createElement('tr');

    const komorkaNazwa = document.createElement('td');
    komorkaNazwa.textContent = usluga.nazwa;

    const komorkaCena = document.createElement('td');
    komorkaCena.className = 'num';
    komorkaCena.textContent = usluga.cena + ' zł';

    wiersz.append(komorkaNazwa, komorkaCena);
    tabelaCialo.append(wiersz);
  });
}

function rysujWykres(uslugi) {
  wykres.innerHTML = '';
  const wysokosc = Math.max(60, uslugi.length * 44 + 8);
  wykres.setAttribute('viewBox', '0 0 600 ' + wysokosc);

  if (uslugi.length === 0) {
    const pusty = document.createElementNS(SVG_NS, 'text');
    pusty.setAttribute('class', 'svg-label');
    pusty.setAttribute('x', 0);
    pusty.setAttribute('y', 32);
    pusty.textContent = 'Brak danych do wyświetlenia na wykresie.';
    wykres.append(pusty);
    return;
  }

  const defs = document.createElementNS(SVG_NS, 'defs');
  const grad = document.createElementNS(SVG_NS, 'linearGradient');
  grad.setAttribute('id', 'barGrad');
  grad.setAttribute('x1', '0%');
  grad.setAttribute('y1', '0%');
  grad.setAttribute('x2', '100%');
  grad.setAttribute('y2', '0%');

  const stop1 = document.createElementNS(SVG_NS, 'stop');
  stop1.setAttribute('offset', '0%');
  stop1.setAttribute('stop-color', '#4426FF');

  const stop2 = document.createElementNS(SVG_NS, 'stop');
  stop2.setAttribute('offset', '100%');
  stop2.setAttribute('stop-color', '#7C3AED');

  grad.append(stop1, stop2);
  defs.append(grad);
  wykres.append(defs);

  const najwieksza = Math.max(1, ...uslugi.map(u => Number(u.popularnosc) || 0));

  uslugi.forEach(function (usluga, i) {
    const y = i * 44 + 8;
    const pop = Number(usluga.popularnosc) || 0;
    const dlugosc = (pop / najwieksza) * 330;

    const etykieta = document.createElementNS(SVG_NS, 'text');
    etykieta.setAttribute('class', 'svg-label');
    etykieta.setAttribute('x', 0);
    etykieta.setAttribute('y', y + 16);
    etykieta.textContent = usluga.nazwa;

    const tor = document.createElementNS(SVG_NS, 'rect');
    tor.setAttribute('class', 'svg-track');
    tor.setAttribute('x', 200);
    tor.setAttribute('y', y);
    tor.setAttribute('width', 330);
    tor.setAttribute('height', 22);
    tor.setAttribute('rx', 11);

    wykres.append(etykieta, tor);

    if (dlugosc > 0) {
      const pasek = document.createElementNS(SVG_NS, 'rect');
      pasek.setAttribute('x', 200);
      pasek.setAttribute('y', y);
      pasek.setAttribute('width', dlugosc);
      pasek.setAttribute('height', 22);
      pasek.setAttribute('rx', 11);
      pasek.setAttribute('fill', 'url(#barGrad)');
      wykres.append(pasek);
    }

    const wartosc = document.createElementNS(SVG_NS, 'text');
    wartosc.setAttribute('class', 'svg-value');
    wartosc.setAttribute('x', 546);
    wartosc.setAttribute('y', y + 16);
    wartosc.textContent = pop;

    wykres.append(wartosc);
  });
}

let aktywnyKontroler = null;

async function wczytajUslugi(max = '') {
  if (aktywnyKontroler) {
    aktywnyKontroler.abort();
  }
  aktywnyKontroler = new AbortController();

  try {
    statusInfo.textContent = 'Ładowanie cennika...';

    const adres = max === ''
      ? 'api.php'
      : 'api.php?max=' + encodeURIComponent(max);

    const odpowiedz = await fetch(adres, { signal: aktywnyKontroler.signal });
    if (!odpowiedz.ok) {
      throw new Error('HTTP ' + odpowiedz.status);
    }
    const uslugi = await odpowiedz.json();
    pokazTabele(uslugi);
    rysujWykres(uslugi);
    statusInfo.textContent = '';
  } catch (blad) {
    if (blad.name === 'AbortError') {
      return;
    }
    statusInfo.textContent = 'Nie udało się wczytać cennika.';
  }
}

if (tabelaCialo && statusInfo && poleMax && wykres) {
  let opoznienie;

  poleMax.addEventListener('input', function () {
    const wartosc = poleMax.value.trim();
    zaznaczAktywnyChip(wartosc);
    clearTimeout(opoznienie);
    opoznienie = setTimeout(function () {
      wczytajUslugi(wartosc);
    }, 300);
  });

  chipy.forEach(function (chip) {
    chip.addEventListener('click', function () {
      const wartosc = chip.dataset.max || '';
      poleMax.value = wartosc;
      zaznaczAktywnyChip(wartosc);
      clearTimeout(opoznienie);
      wczytajUslugi(wartosc);
    });
  });

  const formularzFiltra = poleMax.closest('form');
  if (formularzFiltra) {
    formularzFiltra.addEventListener('submit', function (event) {
      event.preventDefault();
      clearTimeout(opoznienie);
      const wartosc = poleMax.value.trim();
      zaznaczAktywnyChip(wartosc);
      wczytajUslugi(wartosc);
    });
  }

  const poczatkowa = poleMax.value.trim();
  zaznaczAktywnyChip(poczatkowa);
  wczytajUslugi(poczatkowa);
}