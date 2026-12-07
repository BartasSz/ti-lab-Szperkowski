// Obsługa menu mobilnego
const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

przycisk.addEventListener('click', function () {
  const otwarte = menu.classList.toggle('menu--open');
  przycisk.setAttribute('aria-expanded', otwarte);
});

// Zadanie 2 (Lab 4): Pobieranie cennika z API przez fetch
const statusInfo = document.getElementById('status');
const tabelaCialo = document.getElementById('cennik-cialo');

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

async function wczytajUslugi() {
  try {
    const odpowiedz = await fetch('api.php');
    if (!odpowiedz.ok) {
      throw new Error('HTTP ' + odpowiedz.status);
    }
    const uslugi = await odpowiedz.json();
    pokazTabele(uslugi);
    statusInfo.textContent = '';
  } catch (blad) {
    statusInfo.textContent = 'Nie udało się wczytać cennika.';
  }
}

wczytajUslugi();