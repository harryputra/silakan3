<?php
// logout.php - Mengakhiri sesi admin lalu kembali ke halaman login.
require_once __DIR__ . '/functions/init.php';

catatLog('Admin ' . ($_SESSION['admin_nama'] ?? '-') . ' keluar');
session_destroy();   // hapus seluruh data session
session_start();     // mulai session baru yang kosong untuk menyimpan pesan
setPesan('sukses', 'Anda sudah keluar.');
alihkan('login.php');
