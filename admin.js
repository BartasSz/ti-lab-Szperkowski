const formularz = document.getElementById('formularz-dodaj');
const listaUslug = document.getElementById('lista-uslug');
const komunikat = document.getElementById('komunikat');
const spinnerPanel = document.getElementById('spinner-panel');
const spinnerDodaj = document.getElementById('spinner-dodaj');
const btnDodaj = document.getElementById('btn-dodaj');

function pokazKomunikat(tekst, typ = 'success') {
  komunikat.innerHTML = '';
  const alertDiv = document.createElement('div');
  alertDiv.className = 'alert alert-' + typ;
  alertDiv.textContent = tekst;
  komunikat.append(alertDiv);
}

function dopiszWiersz(usluga) {
  const tr = document.createElement('tr');

  const tdNazwa = document.createElement('td');
  tdNazwa.textContent = usluga.nazwa;

  const tdCena = document.createElement('td');
  tdCena.textContent = usluga.cena + ' zł';

  const tdAkcja = document.createElement('td');
  tdAkcja.className = 'd-flex gap-1';

  const linkEdytuj = document.createElement('a');
  linkEdytuj.href = 'edytuj.php?id=' + encodeURIComponent(usluga.id);
  linkEdytuj.className = 'btn btn-sm btn-outline-secondary';
  linkEdytuj.textContent = 'Edytuj';

  const formUsun = document.createElement('form');
  formUsun.method = 'post';
  formUsun.className = 'd-inline';

  const inputCsrf = document.createElement('input');
  inputCsrf.type = 'hidden';
  inputCsrf.name = 'csrf';
  inputCsrf.value = listaUslug.dataset.csrf || '';

  const inputAkcja = document.createElement('input');
  inputAkcja.type = 'hidden';
  inputAkcja.name = 'akcja';
  inputAkcja.value = 'usun';

  const inputId = document.createElement('input');
  inputId.type = 'hidden';
  inputId.name = 'id';
  inputId.value = usluga.id;

  const btnUsun = document.createElement('button');
  btnUsun.className = 'btn btn-sm btn-outline-danger';
  btnUsun.textContent = 'Usuń';

  formUsun.append(inputCsrf, inputAkcja, inputId, btnUsun);
  tdAkcja.append(linkEdytuj, formUsun);

  tr.append(tdNazwa, tdCena, tdAkcja);
  listaUslug.append(tr);
}

// Dodawanie usługi przez API (POST -> 201) ze spinnerem
formularz.addEventListener('submit', async function (event) {
  event.preventDefault();

  const poleNazwa = document.getElementById('nazwa');
  const poleCena = document.getElementById('cena');
  const nazwa = poleNazwa.value.trim();
  const cena = Number(poleCena.value);

  btnDodaj.disabled = true;
  spinnerDodaj.classList.remove('d-none');

  try {
    const odpowiedz = await fetch('api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ nazwa, cena })
    });

    const wynik = await odpowiedz.json();

    if (odpowiedz.status === 201) {
      dopiszWiersz(wynik);
      formularz.reset();
      pokazKomunikat('Usługa została dodana.', 'success');
    } else {
      pokazKomunikat(wynik.blad || 'Błąd dodawania usługi.', 'danger');
    }
  } catch (blad) {
    pokazKomunikat('Błąd połączenia z serwerem.', 'danger');
  } finally {
    btnDodaj.disabled = false;
    spinnerDodaj.classList.add('d-none');
  }
});

// Usuwanie usługi przez API (DELETE -> 204) z delegacją zdarzeń i spinnerem
listaUslug.addEventListener('submit', async function (event) {
  const formUsun = event.target.closest('form');
  if (!formUsun) return;

  const poleAkcja = formUsun.querySelector('input[name="akcja"]');
  const poleId = formUsun.querySelector('input[name="id"]');
  if (!poleAkcja || poleAkcja.value !== 'usun' || !poleId) return;

  event.preventDefault();

  const id = poleId.value;
  const wiersz = formUsun.closest('tr');
  const przycisk = formUsun.querySelector('button');

  if (przycisk) przycisk.disabled = true;
  spinnerPanel.classList.remove('d-none');

  try {
    const odpowiedz = await fetch('api.php?id=' + encodeURIComponent(id), {
      method: 'DELETE'
    });

    if (odpowiedz.status === 204) {
      if (wiersz) wiersz.remove();
      pokazKomunikat('Usługa została usunięta.', 'warning');
    } else {
      const wynik = await odpowiedz.json();
      pokazKomunikat(wynik.blad || 'Nie udało się usunąć usługi.', 'danger');
      if (przycisk) przycisk.disabled = false;
    }
  } catch (blad) {
    pokazKomunikat('Błąd połączenia z serwerem.', 'danger');
    if (przycisk) przycisk.disabled = false;
  } finally {
    spinnerPanel.classList.add('d-none');
  }
});