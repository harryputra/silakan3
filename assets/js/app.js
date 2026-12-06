/* =========================================================
   assets/js/app.js
   Perilaku umum yang dipakai SEMUA halaman:
   membuka dan menutup menu pada layar ponsel.
   ========================================================= */

// 1. Ambil elemen tombol menu dan daftar menu berdasarkan id.
const tombolMenu = document.getElementById('tombolMenu');
const menu = document.getElementById('menu');

// 2. Saat tombol diklik, tambahkan atau hapus kelas "terbuka".
//    CSS akan menampilkan menu bila kelas itu ada.
if (tombolMenu && menu) {
  tombolMenu.addEventListener('click', function () {
    menu.classList.toggle('terbuka');
  });
}
