<?php
// cetak_pdf.php - Mencetak bukti laporan menjadi berkas PDF.
// Memakai library pihak ketiga Dompdf yang dipasang lewat Composer:
//   composer require dompdf/dompdf
// Cara kerja Dompdf: kita susun HTML biasa -> Dompdf mengubahnya menjadi PDF.
require_once __DIR__ . '/functions/init.php';
require_once __DIR__ . '/vendor/autoload.php'; // memuat semua library Composer

use Dompdf\Dompdf;

$laporan = cariLaporan($_GET['kode'] ?? '');
if ($laporan === null) {
    exit('Laporan tidak ditemukan.');
}

// 1. Susun isi PDF dalam bentuk HTML (heredoc <<<HTML ... HTML).
$kode = e($laporan['kode']);
$nama = e($laporan['nama']);
$kategori = e($laporan['kategori']);
$lokasi = e($laporan['lokasi']);
$deskripsi = e($laporan['deskripsi']);
$status = e($laporan['status']);
$tanggal = formatTanggal($laporan['dibuat_pada']);
$dicetak = date('d-m-Y H:i');

$html = <<<HTML
<style>
  body { font-family: sans-serif; font-size: 12pt; color: #1f2937; }
  h1 { color: #1d4e89; margin-bottom: 0; }
  .kode { font-size: 20pt; font-weight: bold; border: 2px dashed #1d4e89; padding: 6px 14px; }
  table { width: 100%; border-collapse: collapse; margin-top: 16px; }
  th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
  th { background: #f4f6fa; width: 35%; }
</style>
<h1>Bukti Laporan Kerusakan Fasilitas</h1>
<p>SILAKAN - Sistem Laporan Kerusakan Fasilitas</p>
<p>Kode laporan: <span class="kode">{$kode}</span></p>
<table>
  <tr><th>Nama Pelapor</th><td>{$nama}</td></tr>
  <tr><th>Kategori</th><td>{$kategori}</td></tr>
  <tr><th>Lokasi</th><td>{$lokasi}</td></tr>
  <tr><th>Uraian</th><td>{$deskripsi}</td></tr>
  <tr><th>Status</th><td>{$status}</td></tr>
  <tr><th>Tanggal Lapor</th><td>{$tanggal}</td></tr>
</table>
<p style="font-size:10pt;color:#6b7280;">Dicetak pada {$dicetak}. Gunakan kode di atas untuk mengecek status.</p>
HTML;

// 2. Serahkan HTML ke Dompdf, atur kertas, lalu ubah menjadi PDF.
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A5', 'portrait');
$dompdf->render();

// 3. Kirim PDF ke peramban. Attachment false = dibuka di tab, bukan langsung diunduh.
$dompdf->stream('bukti-' . $laporan['kode'] . '.pdf', ['Attachment' => false]);
