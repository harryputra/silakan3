<?php
// bukti.php - Halaman Bukti Laporan.
// Dibuka dengan alamat bukti.php?kode=LPR-...; data diambil dari database.
require_once __DIR__ . '/functions/init.php';

$kode = $_GET['kode'] ?? '';
$laporan = cariLaporan($kode);

// Bila kode tidak ada, kembalikan pengguna ke beranda dengan pesan.
if ($laporan === null) {
    setPesan('galat', 'Laporan tidak ditemukan.');
    alihkan('index.php');
}

$judulHalaman = 'Bukti Laporan';
$menuAktif = 'lapor.php';
require __DIR__ . '/includes/header.php';
?>
  <main class="wadah konten">
    <div class="kartu kartu-sempit">
      <div class="notifikasi notifikasi-sukses">Laporan Anda berhasil dikirim. Terima kasih!</div>
      <h1>Bukti Laporan</h1>
      <p>Simpan kode berikut untuk mengecek status laporan:</p>
      <div class="kode-laporan"><?= e($laporan['kode']) ?></div>

      <table class="tabel-ringkas">
        <tr><th>Nama Pelapor</th><td><?= e($laporan['nama']) ?></td></tr>
        <tr><th>Kategori</th><td><?= e($laporan['kategori']) ?></td></tr>
        <tr><th>Lokasi</th><td><?= e($laporan['lokasi']) ?></td></tr>
        <tr><th>Uraian</th><td><?= e($laporan['deskripsi']) ?></td></tr>
        <tr>
          <th>Status</th>
          <td><span class="lencana <?= kelasStatus($laporan['status']) ?>"><?= e($laporan['status']) ?></span></td>
        </tr>
        <tr><th>Tanggal Lapor</th><td><?= formatTanggal($laporan['dibuat_pada']) ?></td></tr>
      </table>

      <div class="baris-tombol">
        <a href="cetak_pdf.php?kode=<?= urlencode($laporan['kode']) ?>" class="tombol tombol-aksen"
           target="_blank">Cetak PDF</a>
        <a href="cek.php?kode=<?= urlencode($laporan['kode']) ?>" class="tombol tombol-garis">Cek Status</a>
        <a href="index.php" class="tombol tombol-garis">Beranda</a>
      </div>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
