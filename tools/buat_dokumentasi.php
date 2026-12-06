<?php

/**
 * Pembuat dokumentasi fungsi otomatis (generate dokumentasi).
 *
 * Membaca komentar DocBlock (/** ... * /) semua fungsi SILAKAN dengan
 * fitur Reflection bawaan PHP, lalu menulis hasilnya ke
 * docs/DOKUMENTASI-FUNGSI.md dalam bentuk tabel Markdown.
 *
 * Cara pakai (dari folder silakan): php tools/buat_dokumentasi.php
 *
 * @package SILAKAN
 * @author  Tim Pelatihan Junior Web Programmer
 * @version 1.0.0
 */

declare(strict_types=1);

$akar = dirname(__DIR__);
require_once $akar . '/functions/init.php';

/**
 * Mengambil kalimat ringkasan (baris teks pertama) dari sebuah DocBlock.
 *
 * @param string $docBlock Teks DocBlock lengkap dengan tanda komentar.
 *
 * @return string Kalimat ringkasan.
 */
function ambilRingkasan(string $docBlock): string
{
    foreach (preg_split('/\R/', $docBlock) as $baris) {
        $baris = trim($baris, " \t/*");
        if ($baris !== '' && $baris[0] !== '@') {
            return $baris;
        }
    }

    return '-';
}

// Ambil semua fungsi buatan sendiri (bukan fungsi bawaan PHP).
$daftarFungsi = get_defined_functions()['user'];
sort($daftarFungsi);

$isi = "# Dokumentasi Fungsi SILAKAN\n\n";
$isi .= 'Dibuat otomatis oleh `tools/buat_dokumentasi.php` pada ' . date('d-m-Y H:i') . ".\n\n";
$isi .= "| Berkas | Fungsi | Parameter | Hasil | Keterangan |\n";
$isi .= "|---|---|---|---|---|\n";
$jumlahDitulis = 0;

foreach ($daftarFungsi as $namaFungsi) {
    $fungsi = new ReflectionFunction($namaFungsi);
    $berkas = str_replace($akar . DIRECTORY_SEPARATOR, '', $fungsi->getFileName());
    $berkas = str_replace('\\', '/', $berkas);
    if (str_starts_with($berkas, 'tools/')) {
        continue; // lewati fungsi milik alat ini sendiri
    }

    $parameter = [];
    foreach ($fungsi->getParameters() as $p) {
        $parameter[] = ($p->getType() ?? 'mixed') . ' $' . $p->getName();
    }

    $isi .= '| ' . $berkas
        . ' | `' . $fungsi->getName() . '()`'
        . ' | ' . (count($parameter) > 0 ? implode(', ', $parameter) : '-')
        . ' | ' . ($fungsi->getReturnType() ?? '-')
        . ' | ' . ambilRingkasan((string) $fungsi->getDocComment()) . " |\n";
    $jumlahDitulis++;
}

file_put_contents($akar . '/docs/DOKUMENTASI-FUNGSI.md', $isi);
echo 'Selesai: ' . $jumlahDitulis . " fungsi ditulis ke docs/DOKUMENTASI-FUNGSI.md\n";
