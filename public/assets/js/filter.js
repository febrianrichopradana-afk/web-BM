// Ambil elemen input filter
const filterKode = document.getElementById('filterKode');
const filterNama = document.getElementById('filterNama');
const filterIsi = document.getElementById('filterIsi');
const filterKategori = document.getElementById('filterKategori');
const table = document.getElementById('dokumenTable');
const tbody = table.querySelector('tbody');

// Tambahkan event listener
[filterKode, filterNama, filterIsi, filterKategori].forEach(input => {
  input.addEventListener('input', filterTable);
});

function filterTable() {
  const kodeVal = filterKode.value.toLowerCase();
  const namaVal = filterNama.value.toLowerCase();
  const isiVal = filterIsi.value.toLowerCase();
  const kategoriVal = filterKategori.value.toLowerCase();

  const rows = tbody.querySelectorAll('tr');

  rows.forEach(row => {
    const cols = row.querySelectorAll('td');
    const kode = cols[0].textContent.toLowerCase();
    const nama = cols[1].textContent.toLowerCase();
    const isi = cols[2].textContent.toLowerCase();
    const kategori = cols[3].textContent.toLowerCase();

    const cocok =
      kode.includes(kodeVal) &&
      nama.includes(namaVal) &&
      isi.includes(isiVal) &&
      (kategoriVal === '' || kategori === kategoriVal);

    row.style.display = cocok ? '' : 'none';
  });
}