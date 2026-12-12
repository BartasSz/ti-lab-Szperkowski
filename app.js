// Obsługa menu mobilnego
const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

przycisk.addEventListener('click', function () {
  const otwarte = menu.classList.toggle('menu--open');
  przycisk.setAttribute('aria-expanded', otwarte);
});

// Elementy cennika, filtra i wykresu
const statusInfo = document.getElementById('status');
const tabelaCialo = document.getElementById('cennik-cialo');
const poleMax = document.getElementById('max');
const wykres = document.getElementById('wykres');
const SVG_NS = 'http://www.w3.org/2000/svg';

function pokazTabele(uslugi) {
  tabelaCialo.innerHTML = '';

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
  wykres.setAttribute('height', Math.max(40, uslugi.length * 40));

  const najwieksza = Math.max(1, ...uslugi.map(u => Number(u.popularnosc) || 0));

  uslugi.forEach(function (usluga, i) {
    const y = i * 40;
    const pop = Number(usluga.popularnosc) || 0;
    const dlugosc = (pop / najwieksza) * 260;

    const etykieta = document.createElementNS(SVG_NS, 'text');
    etykieta.setAttribute('x', 0);
    etykieta.setAttribute('y', y + 19);
    etykieta.setAttribute('font-size', '14');
    etykieta.setAttribute('fill', '#111');
    etykieta.textContent = usluga.nazwa;

    const pasek = document.createElementNS(SVG_NS, 'rect');
    pasek.setAttribute('x', 180);
    pasek.setAttribute('y', y);
    pasek.setAttribute('width', dlugosc);
    pasek.setAttribute('height', 28);
    pasek.setAttribute('rx', '6')
    pasek.setAttribute('fill', '#4426FF');

    const wartosc = document.createElementNS(SVG_NS, 'text');
    wartosc.setAttribute('x', 180 + dlugosc + 8);
    wartosc.setAttribute('y', y + 19);
    wartosc.setAttribute('font-size', '14');
    wartosc.setAttribute('fill', '#111');
    wartosc.textContent = pop;

    wykres.append(etykieta, pasek, wartosc);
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

// Debounce: czeka 300 ms od ostatniego naciśnięcia klawisza przed wysłaniem zapytania
// Uruchamiaj logikę API tylko na stronach, które mają dynamiczny cennik (index.php)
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

wczytajUslugi();