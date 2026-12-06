-- =====================================================================
-- database/db_silakan.sql
-- Skrip basis data SILAKAN (Sistem Laporan Kerusakan Fasilitas)
-- Cara pakai: buka phpMyAdmin > tab SQL > tempel seluruh isi berkas ini
-- > klik Go (Kirim). Atau tab Import > pilih berkas ini > Import.
-- Catatan: skrip menghapus basis data lama agar bisa dijalankan ulang.
-- =====================================================================

DROP DATABASE IF EXISTS db_silakan;
CREATE DATABASE db_silakan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_silakan;

-- Tabel 1: laporan kerusakan yang dikirim pelapor
CREATE TABLE laporan (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode         VARCHAR(20)  NOT NULL UNIQUE,
  nama         VARCHAR(100) NOT NULL,
  email        VARCHAR(100) NOT NULL,
  kategori     VARCHAR(30)  NOT NULL,
  lokasi       VARCHAR(100) NOT NULL,
  deskripsi    TEXT         NOT NULL,
  status       ENUM('Baru', 'Diproses', 'Selesai') NOT NULL DEFAULT 'Baru',
  dibuat_pada  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status)
);

-- Tabel 2: akun admin (petugas sarana prasarana)
CREATE TABLE admin (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username  VARCHAR(50)  NOT NULL UNIQUE,
  password  VARCHAR(255) NOT NULL
);

-- Data awal: sama dengan data dummy Tahap 2 (assets/js/data-dummy.js)
INSERT INTO laporan (kode, nama, email, kategori, lokasi, deskripsi, status, dibuat_pada) VALUES
('LPR-261206-482', 'Rina Lestari', 'rina@contoh.ac.id', 'Listrik',
 'Gedung B, Ruang 204', 'Lampu di atas papan tulis mati sejak Senin.', 'Baru', '2026-12-06 09:15:00'),
('LPR-261205-117', 'Budi Santoso', 'budi@contoh.ac.id', 'Komputer dan Jaringan',
 'Laboratorium Komputer 2', 'Wi-Fi sering terputus pada jam praktikum.', 'Diproses', '2026-12-05 13:40:00'),
('LPR-261204-905', 'Sari Wulandari', 'sari@contoh.ac.id', 'Air dan Sanitasi',
 'Toilet Gedung A Lantai 1', 'Keran wastafel bocor dan air menggenang.', 'Selesai', '2026-12-04 08:05:00'),
('LPR-261204-330', 'Andi Pratama', 'andi@contoh.ac.id', 'Furnitur',
 'Perpustakaan, meja baca 5', 'Kaki meja patah sehingga meja miring.', 'Baru', '2026-12-04 10:22:00'),
('LPR-261203-761', 'Dewi Anggraini', 'dewi@contoh.ac.id', 'Kebersihan',
 'Kantin Utama', 'Tempat sampah penuh dan tidak diangkut dua hari.', 'Diproses', '2026-12-03 15:10:00');

-- Akun admin uji. username: admin | password: admin123
-- Password TIDAK disimpan apa adanya, melainkan hash hasil:
--   php -r "echo password_hash('admin123', PASSWORD_DEFAULT);"
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$StKN22yC4XY9Tfz30/HKtu5vJ21M4vx3WDETiC.NWHC./GweJHemO');
