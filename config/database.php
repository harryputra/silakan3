<?php

/**
 * Konfigurasi dan koneksi basis data SILAKAN.
 *
 * @package SILAKAN
 * @author  Tim Pelatihan Junior Web Programmer
 * @version 1.0.0
 */

declare(strict_types=1);

/** Alamat server basis data (XAMPP: localhost). */
const DB_HOST = 'localhost';
/** Nama pengguna basis data (bawaan XAMPP: root). */
const DB_USER = 'root';
/** Kata sandi basis data (bawaan XAMPP: kosong). */
const DB_PASS = '';
/** Nama basis data aplikasi. */
const DB_NAME = 'db_silakan';

/**
 * Membuat koneksi PDO ke basis data dan mengembalikannya.
 *
 * Koneksi disimpan di variabel static sehingga hanya dibuat SEKALI
 * per permintaan halaman, walaupun fungsi ini dipanggil berkali-kali.
 *
 * @return PDO Objek koneksi yang siap dipakai.
 */
function koneksi(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            catatLog('GALAT koneksi: ' . $e->getMessage());
            exit('Maaf, basis data belum bisa dihubungi. Pastikan MySQL di XAMPP sudah menyala.');
        }
    }

    return $pdo;
}
