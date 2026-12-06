<?php

/**
 * Berkas pemuat: cukup panggil berkas ini di awal setiap halaman.
 *
 * Urutan: pengaturan, fungsi umum, koneksi, fungsi laporan dan admin,
 * lalu memulai session.
 *
 * @package SILAKAN
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/umum.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/laporan.php';
require_once __DIR__ . '/admin.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
