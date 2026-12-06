<?php
// cek.php - Halaman Cek Status.
// Tahap 2 mencari kode di array JavaScript; sekarang PHP mencarinya di database.
// Formulir memakai method GET sehingga kode tampil di alamat: cek.php?kode=...
require_once __DIR__ . '/functions/init.php';

$kode = strtoupper(trim($_GET['kode'] ?? ''));
$laporan = null;
$sudahDicari = isset($_GET['kode']);

if ($kode !== '') {
    $laporan = cariLaporan($kode);
}

$judulHalaman = 'Cek Status';
$menuAktif = 'cek.php';
require __DIR__ . '/includes/header.php';
?>
  <main class="wadah konten">
    <div class="kartu kartu-sempit">
      <h1>Cek Status Laporan</h1>
      <p class="teks-redup">Masukkan kode laporan yang tertera pada bukti laporan.</p>

      <form action="cek.php" method="get" class="baris-cari">
        <input type="text" name="kode" value="<?= e($kode) ?>" placeholder="Contoh: LPR-261206-482">
        <button type="submit" class="tombol">Cek</button>
      </form>

      <div class="hasil-cek">
        <?php if ($sudahDicari && $kode === ''): ?>
          <div class="notifikasi notifikasi-galat">Kode laporan wajib diisi.</div>
        <?php elseif ($sudahDicari && $laporan === null): ?>
          <div class="notifikasi notifikasi-galat">Kode <strong><?= e($kode) ?></strong> tidak ditemukan.</div>
        <?php elseif ($laporan !== null): ?>
          <table class="tabel-ringkas">
            <tr><th>Kode</th><td><?= e($laporan['kode']) ?></td></tr>
            <tr><th>Kategori</th><td><?= e($laporan['kategori']) ?></td></tr>
            <tr><th>Lokasi</th><td><?= e($laporan['lokasi']) ?></td></tr>
            <tr><th>Tanggal Lapor</th><td><?= formatTanggal($laporan['dibuat_pada']) ?></td></tr>
            <tr>
              <th>Status</th>
              <td><span class="lencana <?= kelasStatus($laporan['status']) ?>"><?= e($laporan['status']) ?></span></td>
            </tr>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
