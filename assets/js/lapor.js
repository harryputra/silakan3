/* =========================================================
   assets/js/lapor.js
   Perilaku halaman Buat Laporan:
   (a) tombol Kirim aktif/nonaktif mengikuti kotak persetujuan,
   (b) validasi isian sebelum formulir dikirim.
   ========================================================= */

const formLapor = document.getElementById('formLapor');
const kotakSetuju = document.getElementById('setuju');
const tombolKirim = document.getElementById('tombolKirim');

// (a) Komponen aktif-nonaktif sesuai alur proses:
//     tombol Kirim hanya aktif jika kotak persetujuan dicentang.
kotakSetuju.addEventListener('change', function () {
  tombolKirim.disabled = !kotakSetuju.checked;
});

/**
 * Menampilkan pesan galat di bawah sebuah isian.
 * @param {string} idIsian  id elemen input, misalnya 'nama'
 * @param {string} idGalat  id elemen pesan, misalnya 'galatNama'
 * @param {string} pesan    teks galat; kosong berarti isian benar
 */
function tandaiIsian(idIsian, idGalat, pesan) {
  const isian = document.getElementById(idIsian);
  document.getElementById(idGalat).textContent = pesan;
  if (pesan === '') {
    isian.classList.remove('salah');
  } else {
    isian.classList.add('salah');
  }
}

// (b) Validasi saat tombol Kirim ditekan.
formLapor.addEventListener('submit', function (kejadian) {
  // Ambil nilai setiap isian dan buang spasi di awal/akhir.
  const nama = document.getElementById('nama').value.trim();
  const email = document.getElementById('email').value.trim();
  const kategori = document.getElementById('kategori').value;
  const lokasi = document.getElementById('lokasi').value.trim();
  const deskripsi = document.getElementById('deskripsi').value.trim();

  let semuaBenar = true;

  if (nama.length < 3) {
    tandaiIsian('nama', 'galatNama', 'Nama minimal 3 huruf.');
    semuaBenar = false;
  } else {
    tandaiIsian('nama', 'galatNama', '');
  }

  // Pola sederhana email: ada teks, @, teks, titik, teks.
  const polaEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!polaEmail.test(email)) {
    tandaiIsian('email', 'galatEmail', 'Format email belum benar.');
    semuaBenar = false;
  } else {
    tandaiIsian('email', 'galatEmail', '');
  }

  if (kategori === '') {
    tandaiIsian('kategori', 'galatKategori', 'Pilih salah satu kategori.');
    semuaBenar = false;
  } else {
    tandaiIsian('kategori', 'galatKategori', '');
  }

  if (lokasi === '') {
    tandaiIsian('lokasi', 'galatLokasi', 'Lokasi wajib diisi.');
    semuaBenar = false;
  } else {
    tandaiIsian('lokasi', 'galatLokasi', '');
  }

  if (deskripsi.length < 10) {
    tandaiIsian('deskripsi', 'galatDeskripsi', 'Uraian minimal 10 karakter.');
    semuaBenar = false;
  } else {
    tandaiIsian('deskripsi', 'galatDeskripsi', '');
  }

  // Jika ada yang salah, batalkan pengiriman formulir.
  if (!semuaBenar) {
    kejadian.preventDefault();
  }
});
