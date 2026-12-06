# SILAKAN - Sistem Laporan Kerusakan Fasilitas

Aplikasi web sederhana untuk melaporkan kerusakan fasilitas kampus dan
memantau perbaikannya. Dibuat sebagai studi kasus berjenjang pelatihan
sertifikasi **Junior Web Programmer** (SKKNI Kepmenaker No. 282 Tahun 2016).

## Fitur
**Pelapor (tanpa login)**
- Membuat laporan kerusakan melalui formulir (dengan validasi).
- Menerima kode laporan dan mencetak bukti laporan dalam bentuk PDF.
- Mengecek status laporan dengan kode.

**Admin (wajib login)**
- Melihat ringkasan jumlah laporan per status (Baru, Diproses, Selesai).
- Menyaring dan mencari laporan.
- Mengubah status dan menghapus laporan.
- Mengekspor laporan ke berkas CSV.
- Setiap aktivitas penting tercatat di `logs/aktivitas.log`.

## Kebutuhan
- XAMPP (PHP 8.1 atau lebih baru, MySQL/MariaDB, Apache)
- Peramban modern (Chrome, Edge, atau Firefox)
- Composer (hanya bila folder `vendor/` belum ada)

## Cara Memasang
1. Salin folder `silakan` ke `C:\xampp\htdocs\silakan`.
2. Buka XAMPP Control Panel, lalu klik **Start** pada Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih berkas
   `database/db_silakan.sql`, lalu klik **Import**.
4. Bila folder `vendor/` belum ada, buka terminal di folder proyek lalu jalankan
   `composer install`.
5. Buka `http://localhost/silakan`.

Akun admin uji: username `admin`, password `admin123`.

## Struktur Folder
```
silakan/
|-- index.php, lapor.php, bukti.php, cek.php, cetak_pdf.php   halaman pelapor
|-- login.php, dasbor.php, ubah_status.php, hapus.php,
|   ekspor.php, logout.php                                    halaman admin
|-- assets/      css dan javascript
|-- config/      app.php (pengaturan), database.php (koneksi)
|-- functions/   init.php (pemuat), umum.php, laporan.php, admin.php
|-- includes/    header.php dan footer.php
|-- database/    db_silakan.sql
|-- logs/        aktivitas.log (dibuat otomatis)
|-- tools/       buat_dokumentasi.php
|-- docs/        DOKUMENTASI-FUNGSI.md (hasil generate)
`-- vendor/      library Composer (Dompdf)
```

## Dokumentasi Fungsi
Seluruh fungsi diberi komentar DocBlock. Untuk membuat ulang dokumentasi:
```
php tools/buat_dokumentasi.php
```
Hasilnya ada di `docs/DOKUMENTASI-FUNGSI.md`.

## Library yang Dipakai
| Library | Versi | Kegunaan |
|---|---|---|
| dompdf/dompdf | ^3.1 | Mengubah HTML bukti laporan menjadi PDF (`cetak_pdf.php`) |

Memperbarui library: `composer update dompdf/dompdf`.

## Mode Debug
Atur `MODE_DEBUG` di `config/app.php`: `true` saat mengembangkan (galat
tampil di layar), `false` saat aplikasi dipakai pengguna.
