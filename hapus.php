<?php
// hapus.php - Memproses tombol "Hapus" di dasbor.
require_once __DIR__ . '/functions/init.php';
wajibLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    hapusLaporan($id);
    setPesan('sukses', 'Laporan berhasil dihapus.');
}

alihkan('dasbor.php');
