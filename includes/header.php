<?php
// includes/header.php
// Bagian atas halaman (kepala dokumen + navbar) yang dipakai SEMUA halaman.
// Sebelum memanggil berkas ini, halaman mengisi:
//   $judulHalaman : teks pada tab peramban, misalnya 'Buat Laporan'
//   $menuAktif    : nama berkas menu yang disorot, misalnya 'lapor.php'
$judulHalaman = $judulHalaman ?? 'Beranda';
$menuAktif = $menuAktif ?? '';

// Daftar menu berbentuk array asosiatif: nama berkas => teks menu.
// Menu berbeda antara pengunjung biasa dan admin yang sudah login
// (komponen aktif-nonaktif sesuai alur proses).
if (sudahLogin()) {
    $daftarMenu = [
        'dasbor.php' => 'Dasbor',
        'logout.php' => 'Keluar',
    ];
} else {
    $daftarMenu = [
        'index.php' => 'Beranda',
        'lapor.php' => 'Buat Laporan',
        'cek.php'   => 'Cek Status',
        'login.php' => 'Masuk Admin',
    ];
}
$pesan = ambilPesan();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judulHalaman) ?> | <?= NAMA_APLIKASI ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <nav class="navbar">
    <div class="wadah">
      <a href="index.php" class="logo"><?= NAMA_APLIKASI ?></a>
      <button class="tombol-menu" id="tombolMenu" aria-label="Buka menu">&#9776;</button>
      <ul class="menu" id="menu">
        <?php foreach ($daftarMenu as $berkas => $teks): ?>
          <li>
            <a href="<?= $berkas ?>" class="<?= $berkas === $menuAktif ? 'aktif' : '' ?>">
              <?= $teks ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </nav>
  <?php if ($pesan !== null): ?>
    <div class="wadah">
      <div class="notifikasi notifikasi-<?= e($pesan['jenis']) ?> notifikasi-atas">
        <?= e($pesan['isi']) ?>
      </div>
    </div>
  <?php endif; ?>
