<?php

/**
 * Pengaturan umum aplikasi SILAKAN.
 *
 * Semua nilai yang mungkin berubah dikumpulkan di sini agar tidak
 * tersebar di banyak berkas (prinsip "pisahkan konfigurasi dari logika").
 *
 * @package SILAKAN
 * @author  Tim Pelatihan Junior Web Programmer
 * @version 1.0.0
 */

declare(strict_types=1);

/** Nama aplikasi yang tampil di judul dan footer. */
const NAMA_APLIKASI = 'SILAKAN';

/**
 * Mode debug. true = pesan galat PHP ditampilkan di layar (saat
 * mengembangkan). false = galat disembunyikan (saat aplikasi dipakai).
 */
const MODE_DEBUG = true;

/** Daftar kategori kerusakan (array berindeks). */
const DAFTAR_KATEGORI = [
    'Listrik',
    'Air dan Sanitasi',
    'Furnitur',
    'Komputer dan Jaringan',
    'Kebersihan',
    'Lainnya',
];

/** Daftar status laporan, urut sesuai alur pengerjaan. */
const DAFTAR_STATUS = ['Baru', 'Diproses', 'Selesai'];

/** Lokasi berkas catatan aktivitas (log). */
const BERKAS_LOG = __DIR__ . '/../logs/aktivitas.log';

// Terapkan mode debug.
if (MODE_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// Zona waktu Indonesia bagian barat.
date_default_timezone_set('Asia/Jakarta');
