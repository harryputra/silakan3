<?php
// index.php - Halaman Beranda.
// Isinya sama dengan index.html Tahap 2; bedanya navbar dan footer
// diambil dari includes/ agar tidak ditulis ulang di setiap halaman.
require_once __DIR__ . '/functions/init.php';

$judulHalaman = 'Beranda';
$menuAktif = 'index.php';
require __DIR__ . '/includes/header.php';
?>
  <header class="hero">
    <div class="wadah">
      <h1>Ada fasilitas kampus yang rusak?</h1>
      <p>Laporkan lewat <?= NAMA_APLIKASI ?>. Cukup isi formulir singkat, simpan kode laporan,
         lalu pantau perbaikannya kapan saja.</p>
      <a href="lapor.php" class="tombol tombol-aksen">Buat Laporan</a>
      <a href="cek.php" class="tombol tombol-garis">Cek Status</a>
    </div>
  </header>

  <main class="wadah konten">
    <h2>Cara Melapor dalam 3 Langkah</h2>
    <div class="grid-3">
      <div class="kartu">
        <span class="nomor-langkah">1</span>
        <h3>Isi Formulir</h3>
        <p>Tulis nama, kategori kerusakan, lokasi, dan uraian singkat.</p>
      </div>
      <div class="kartu">
        <span class="nomor-langkah">2</span>
        <h3>Simpan Kode</h3>
        <p>Anda akan menerima kode laporan. Simpan atau cetak buktinya.</p>
      </div>
      <div class="kartu">
        <span class="nomor-langkah">3</span>
        <h3>Pantau Status</h3>
        <p>Masukkan kode di halaman Cek Status: Baru, Diproses, atau Selesai.</p>
      </div>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
