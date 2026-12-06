<?php
// dasbor.php - Dasbor Admin.
// Tahap 2 mengisi tabel dari array dummy dengan JavaScript;
// sekarang PHP mengambil data dari database dan menyusun tabelnya.
require_once __DIR__ . '/functions/init.php';
wajibLogin(); // halaman ini hanya untuk admin

// Nilai saringan dari alamat, misalnya dasbor.php?status=Baru&cari=lab
$status = $_GET['status'] ?? '';
$cari = trim($_GET['cari'] ?? '');

$jumlah = hitungPerStatus();
$daftarLaporan = ambilDaftarLaporan($status, $cari);

$judulHalaman = 'Dasbor Admin';
$menuAktif = 'dasbor.php';
$skripTambahan = ['dasbor.js'];
require __DIR__ . '/includes/header.php';
?>
  <main class="wadah konten">
    <div class="judul-dasbor">
      <h1>Dasbor Laporan</h1>
      <a href="ekspor.php" class="tombol tombol-aksen tombol-kecil">Ekspor CSV</a>
    </div>
    <p class="teks-redup">Selamat datang, <?= e($_SESSION['admin_nama']) ?>.</p>

    <!-- Kartu ringkasan: satu kartu untuk setiap status -->
    <div class="grid-3">
      <?php foreach ($jumlah as $namaStatus => $total): ?>
        <div class="kartu">
          <span class="lencana <?= kelasStatus($namaStatus) ?>"><?= $namaStatus ?></span>
          <p class="angka"><?= $total ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Saringan dikirim dengan GET ke halaman ini sendiri -->
    <form action="dasbor.php" method="get" class="alat-dasbor">
      <label for="saringStatus">Tampilkan:</label>
      <select id="saringStatus" name="status">
        <option value="">Semua status</option>
        <?php foreach (DAFTAR_STATUS as $pilihan): ?>
          <option <?= $pilihan === $status ? 'selected' : '' ?>><?= $pilihan ?></option>
        <?php endforeach; ?>
      </select>
      <input type="search" name="cari" value="<?= e($cari) ?>" placeholder="Cari nama atau lokasi...">
      <button type="submit" class="tombol tombol-kecil">Saring</button>
    </form>

    <div class="bungkus-tabel">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Pelapor</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($daftarLaporan) === 0): ?>
            <tr><td colspan="7">Tidak ada laporan yang cocok.</td></tr>
          <?php endif; ?>

          <?php foreach ($daftarLaporan as $nomor => $laporan): ?>
            <tr>
              <td><?= $nomor + 1 ?></td>
              <td class="kode-sel"><?= e($laporan['kode']) ?></td>
              <td><?= e($laporan['nama']) ?></td>
              <td><?= e($laporan['kategori']) ?></td>
              <td><?= e($laporan['lokasi']) ?></td>
              <td>
                <span class="lencana <?= kelasStatus($laporan['status']) ?>"><?= e($laporan['status']) ?></span>
              </td>
              <td class="aksi">
                <!-- Formulir 1: ubah status -->
                <form action="ubah_status.php" method="post">
                  <input type="hidden" name="id" value="<?= $laporan['id'] ?>">
                  <select name="status" aria-label="Ubah status">
                    <?php foreach (DAFTAR_STATUS as $pilihan): ?>
                      <option <?= $pilihan === $laporan['status'] ? 'selected' : '' ?>><?= $pilihan ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="tombol tombol-kecil">Simpan</button>
                </form>
                <!-- Formulir 2: hapus (dikonfirmasi dulu oleh dasbor.js) -->
                <form action="hapus.php" method="post" class="form-hapus">
                  <input type="hidden" name="id" value="<?= $laporan['id'] ?>">
                  <button type="submit" class="tombol tombol-bahaya tombol-kecil">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
