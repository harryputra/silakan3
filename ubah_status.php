<?php
// ubah_status.php - Memproses formulir "Simpan" status di dasbor.
// Berkas ini tidak menampilkan apa pun; setelah selesai langsung kembali ke dasbor.
require_once __DIR__ . '/functions/init.php';
wajibLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (ubahStatus($id, $status)) {
        setPesan('sukses', 'Status laporan berhasil diubah menjadi ' . $status . '.');
    } else {
        setPesan('galat', 'Status tidak dikenal.');
    }
}

alihkan('dasbor.php');
