<?php
// login.php - Halaman Masuk Admin.
// Formulir dikirim ke dirinya sendiri; username dan password dicocokkan
// dengan tabel admin melalui fungsi loginAdmin().
require_once __DIR__ . '/functions/init.php';

// Admin yang sudah login tidak perlu login lagi.
if (sudahLogin()) {
    alihkan('dasbor.php');
}

$galatLogin = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $galatLogin = 'Username dan password wajib diisi.';
    } elseif (loginAdmin($username, $password)) {
        alihkan('dasbor.php');
    } else {
        $galatLogin = 'Username atau password salah.';
    }
}

$judulHalaman = 'Masuk Admin';
$menuAktif = 'login.php';
require __DIR__ . '/includes/header.php';
?>
  <main class="wadah konten">
    <div class="kartu kartu-sempit kartu-login">
      <h1>Masuk Admin</h1>
      <p class="teks-redup">Halaman ini khusus petugas sarana prasarana.</p>

      <?php if ($galatLogin !== ''): ?>
        <div class="notifikasi notifikasi-galat"><?= e($galatLogin) ?></div>
      <?php endif; ?>

      <form action="login.php" method="post">
        <div class="grup-isian">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= e($username) ?>" placeholder="admin">
        </div>
        <div class="grup-isian">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="********">
        </div>
        <button type="submit" class="tombol tombol-penuh">Masuk</button>
      </form>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
