<?php

/**
 * Fungsi-fungsi untuk login dan hak akses admin.
 *
 * @package SILAKAN
 * @author  Tim Pelatihan Junior Web Programmer
 * @version 1.0.0
 */

declare(strict_types=1);

/**
 * Memeriksa username dan password admin.
 *
 * Password di basis data tersimpan sebagai hash, sehingga dicocokkan
 * dengan password_verify(), bukan dengan tanda ==.
 *
 * @param string $username Username yang diketik.
 * @param string $password Password yang diketik.
 *
 * @return bool true bila cocok; id dan username disimpan di session.
 */
function loginAdmin(string $username, string $password): bool
{
    $stmt = koneksi()->prepare('SELECT id, username, password FROM admin WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true); // cegah pembajakan session
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nama'] = $admin['username'];
        catatLog('Admin ' . $username . ' masuk');

        return true;
    }

    catatLog('Percobaan masuk GAGAL untuk username ' . $username);

    return false;
}

/**
 * Mengecek apakah admin sudah login.
 *
 * @return bool true bila sudah login.
 */
function sudahLogin(): bool
{
    return isset($_SESSION['admin_id']);
}

/**
 * Melindungi halaman khusus admin: bila belum login, alihkan ke login.php.
 *
 * Panggil fungsi ini di baris paling atas setiap halaman admin.
 *
 * @return void
 */
function wajibLogin(): void
{
    if (!sudahLogin()) {
        setPesan('galat', 'Silakan masuk terlebih dahulu.');
        alihkan('login.php');
    }
}
