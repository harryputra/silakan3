/* =========================================================
   assets/js/dasbor.js (Tahap 3)
   Menampilkan kotak konfirmasi sebelum laporan dihapus.
   Penyaringan tabel kini dikerjakan PHP + database, jadi kode
   penyaring dari Tahap 2 tidak diperlukan lagi.
   ========================================================= */

const semuaFormHapus = document.querySelectorAll('.form-hapus');

semuaFormHapus.forEach(function (formHapus) {
  formHapus.addEventListener('submit', function (kejadian) {
    const yakin = confirm('Yakin ingin menghapus laporan ini? Data tidak bisa dikembalikan.');
    if (!yakin) {
      kejadian.preventDefault(); // batalkan penghapusan
    }
  });
});
