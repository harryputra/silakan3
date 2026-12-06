<?php
// ekspor.php - Mengunduh seluruh laporan sebagai berkas CSV
// (bisa dibuka di Microsoft Excel atau Google Sheets).
require_once __DIR__ . '/functions/init.php';
wajibLogin();

$daftarLaporan = ambilDaftarLaporan();
$namaBerkas = 'laporan-' . date('Y-m-d') . '.csv';

// Header HTTP: beri tahu peramban bahwa ini berkas unduhan, bukan halaman.
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $namaBerkas . '"');

// php://output = "berkas" khusus yang isinya langsung dikirim ke peramban.
$berkas = fopen('php://output', 'w');
fputcsv($berkas, ['Kode', 'Nama', 'Kategori', 'Lokasi', 'Status', 'Tanggal Lapor'], ';', '"', '');

foreach ($daftarLaporan as $laporan) {
    fputcsv($berkas, [
        $laporan['kode'],
        $laporan['nama'],
        $laporan['kategori'],
        $laporan['lokasi'],
        $laporan['status'],
        formatTanggal($laporan['dibuat_pada']),
    ], ';', '"', '');
}

fclose($berkas);
catatLog('Admin ' . $_SESSION['admin_nama'] . ' mengekspor ' . count($daftarLaporan) . ' laporan');
