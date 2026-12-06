# Dokumentasi Fungsi SILAKAN

Dibuat otomatis oleh `tools/buat_dokumentasi.php` pada 06-12-2026 07:07.

| Berkas | Fungsi | Parameter | Hasil | Keterangan |
|---|---|---|---|---|
| functions/umum.php | `alihkan()` | string $alamat | never | Mengalihkan pengguna ke halaman lain lalu menghentikan skrip. |
| functions/laporan.php | `ambilDaftarLaporan()` | string $status, string $kataKunci | array | Mengambil daftar laporan, bisa disaring berdasarkan status dan kata kunci. |
| functions/umum.php | `ambilPesan()` | - | ?array | Mengambil pesan dari session lalu menghapusnya (hanya tampil sekali). |
| functions/laporan.php | `buatKodeLaporan()` | - | string | Membuat kode laporan unik, misalnya LPR-261206-482. |
| functions/laporan.php | `cariLaporan()` | string $kode | ?array | Mencari satu laporan berdasarkan kodenya. |
| functions/umum.php | `catatLog()` | string $pesan | void | Menambahkan satu baris catatan ke berkas log aktivitas. |
| functions/umum.php | `e()` | ?string $teks | string | Mengamankan teks sebelum ditampilkan di HTML (mencegah serangan XSS). |
| functions/umum.php | `formatTanggal()` | string $tanggal | string | Mengubah format tanggal basis data menjadi format Indonesia. |
| functions/laporan.php | `hapusLaporan()` | int $id | void | Menghapus sebuah laporan. |
| functions/laporan.php | `hitungPerStatus()` | - | array | Menghitung jumlah laporan untuk setiap status. |
| functions/umum.php | `kelasStatus()` | string $status | string | Menghasilkan nama kelas CSS lencana untuk sebuah status. |
| config/database.php | `koneksi()` | - | PDO | Membuat koneksi PDO ke basis data dan mengembalikannya. |
| functions/admin.php | `loginAdmin()` | string $username, string $password | bool | Memeriksa username dan password admin. |
| functions/umum.php | `setPesan()` | string $jenis, string $isi | void | Menyimpan pesan singkat di session untuk ditampilkan pada halaman berikutnya. |
| functions/laporan.php | `simpanLaporan()` | array $data | string | Menyimpan laporan baru ke basis data. |
| functions/admin.php | `sudahLogin()` | - | bool | Mengecek apakah admin sudah login. |
| functions/laporan.php | `ubahStatus()` | int $id, string $status | bool | Mengubah status sebuah laporan. |
| functions/laporan.php | `validasiLaporan()` | array $data | array | Memeriksa isian formulir laporan. |
| functions/admin.php | `wajibLogin()` | - | void | Melindungi halaman khusus admin: bila belum login, alihkan ke login.php. |
