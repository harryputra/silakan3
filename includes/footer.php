<?php
// includes/footer.php
// Bagian bawah halaman yang dipakai SEMUA halaman.
// $skripTambahan (opsional) berisi array nama berkas JS khusus halaman.
$skripTambahan = $skripTambahan ?? [];
?>
  <footer class="footer">
    &copy; <?= date('Y') ?> <?= NAMA_APLIKASI ?> &middot; Sistem Laporan Kerusakan Fasilitas
  </footer>

  <script src="assets/js/app.js"></script>
  <?php foreach ($skripTambahan as $skrip): ?>
    <script src="assets/js/<?= $skrip ?>"></script>
  <?php endforeach; ?>
</body>
</html>
