// Obsługa menu mobilnego
const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

if (przycisk && menu) {
  przycisk.addEventListener('click', function () {
    const otwarte = menu.classList.toggle('menu--open');
    przycisk.setAttribute('aria-expanded', otwarte);
  });
}

// Elementy cennika, filtra i wykresu
const statusInfo = document.getElementById('status');
const tabelaCialo = document.getElementById('cennik-cialo');
const poleMax = document.getElementById('max');
const wykres = document.getElementById('wykres');
const SVG_NS = 'http://www.w3.org/2000/svg';

function pokazTabele(uslugi) {
  tabelaCialo.innerHTML = '';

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
    pusty.setAttribute('x', 0);
    pusty.setAttribute('y', 32);
    pusty.setAttribute('font-size', '14');
    pusty.setAttribute('fill', '#475569');
    pusty.textContent = 'Brak danych do wyświetlenia na wykresie.';
    wykres.append(pusty);
    return;
  }

  // Definicja gradientu dla słupków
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
    etykieta.setAttribute('x', 0);
    etykieta.setAttribute('y', y + 16);
    etykieta.setAttribute('font-size', '14');
    etykieta.setAttribute('font-weight', '600');
    etykieta.setAttribute('fill', '#1E293B');
    etykieta.textContent = usluga.nazwa;

    const tor = document.createElementNS(SVG_NS, 'rect');
    tor.setAttribute('x', 200);
    tor.setAttribute('y', y);
    tor.setAttribute('width', 330);
    tor.setAttribute('height', 22);
    tor.setAttribute('rx', 11);
    tor.setAttribute('fill', '#E2E8F0');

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
    wartosc.setAttribute('x', 546);
    wartosc.setAttribute('y', y + 16);
    wartosc.setAttribute('font-size', '14');
    wartosc.setAttribute('font-weight', '700');
    wartosc.setAttribute('fill', '#0B1120');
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
    clearTimeout(opoznienie);
    opoznienie = setTimeout(function () {
      wczytajUslugi(poleMax.value.trim());
    }, 300);
  });

  const formularzFiltra = poleMax.closest('form');
  if (formularzFiltra) {
    formularzFiltra.addEventListener('submit', function (event) {
      event.preventDefault();
      clearTimeout(opoznienie);
      wczytajUslugi(poleMax.value.trim());
    });
  }

  wczytajUslugi(poleMax.value.trim());
}