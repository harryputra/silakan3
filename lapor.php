<?php
// lapor.php - Halaman Buat Laporan.
// Halaman ini mengirim formulir ke DIRINYA SENDIRI (method POST):
//   1) dibuka biasa (GET)  -> tampilkan formulir kosong
//   2) formulir dikirim (POST) -> validasi -> simpan -> pindah ke bukti.php
require_once __DIR__ . '/functions/init.php';

// Nilai awal isian (kosong) dan daftar galat.
$data = ['nama' => '', 'email' => '', 'kategori' => '', 'lokasi' => '', 'deskripsi' => ''];
$galat = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil setiap isian dari $_POST; trim() membuang spasi di tepi.
    foreach ($data as $kunci => $nilai) {
        $data[$kunci] = trim($_POST[$kunci] ?? '');
    }

    $galat = validasiLaporan($data);

    if (count($galat) === 0) {
        $kode = simpanLaporan($data);
        alihkan('bukti.php?kode=' . urlencode($kode));
    }
}

$judulHalaman = 'Buat Laporan';
$menuAktif = 'lapor.php';
$skripTambahan = ['lapor.js'];
require __DIR__ . '/includes/header.php';
?>
  <main class="wadah konten">
    <div class="kartu kartu-sempit">
      <h1>Buat Laporan</h1>
      <p class="teks-redup">Isian bertanda <span class="wajib">*</span> wajib diisi.</p>

      <?php if (count($galat) > 0): ?>
        <div class="notifikasi notifikasi-galat">Periksa kembali isian yang bertanda merah.</div>
      <?php endif; ?>

      <form id="formLapor" action="lapor.php" method="post" novalidate>
        <div class="grup-isian">
          <label for="nama">Nama Pelapor <span class="wajib">*</span></label>
          <input type="text" id="nama" name="nama" value="<?= e($data['nama']) ?>"
                 placeholder="Contoh: Rina Lestari" class="<?= isset($galat['nama']) ? 'salah' : '' ?>">
          <small class="pesan-galat" id="galatNama"><?= e($galat['nama'] ?? '') ?></small>
        </div>

        <div class="grup-isian">
          <label for="email">Email <span class="wajib">*</span></label>
          <input type="email" id="email" name="email" value="<?= e($data['email']) ?>"
                 placeholder="contoh@kampus.ac.id" class="<?= isset($galat['email']) ? 'salah' : '' ?>">
          <small class="pesan-galat" id="galatEmail"><?= e($galat['email'] ?? '') ?></small>
        </div>

        <div class="grup-isian">
          <label for="kategori">Kategori Kerusakan <span class="wajib">*</span></label>
          <select id="kategori" name="kategori" class="<?= isset($galat['kategori']) ? 'salah' : '' ?>">
            <option value="">-- Pilih kategori --</option>
            <?php foreach (DAFTAR_KATEGORI as $kategori): ?>
              <option <?= $kategori === $data['kategori'] ? 'selected' : '' ?>><?= e($kategori) ?></option>
            <?php endforeach; ?>
          </select>
          <small class="pesan-galat" id="galatKategori"><?= e($galat['kategori'] ?? '') ?></small>
        </div>

        <div class="grup-isian">
          <label for="lokasi">Lokasi <span class="wajib">*</span></label>
          <input type="text" id="lokasi" name="lokasi" value="<?= e($data['lokasi']) ?>"
                 placeholder="Contoh: Gedung B, Ruang 204" class="<?= isset($galat['lokasi']) ? 'salah' : '' ?>">
          <small class="pesan-galat" id="galatLokasi"><?= e($galat['lokasi'] ?? '') ?></small>
        </div>

        <div class="grup-isian">
          <label for="deskripsi">Uraian Kerusakan <span class="wajib">*</span></label>
          <textarea id="deskripsi" name="deskripsi" rows="4"
                    placeholder="Jelaskan kerusakan yang Anda lihat (minimal 10 karakter)"
                    class="<?= isset($galat['deskripsi']) ? 'salah' : '' ?>"><?= e($data['deskripsi']) ?></textarea>
          <small class="pesan-galat" id="galatDeskripsi"><?= e($galat['deskripsi'] ?? '') ?></small>
        </div>

        <label class="persetujuan">
          <input type="checkbox" id="setuju">
          <span>Saya menyatakan laporan ini benar dan dapat dipertanggungjawabkan.</span>
        </label>

        <button type="submit" class="tombol" id="tombolKirim" disabled>Kirim Laporan</button>
      </form>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
