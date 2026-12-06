<?php

/**
 * Fungsi-fungsi bantu umum yang dipakai banyak halaman.
 *
 * @package SILAKAN
 * @author  Tim Pelatihan Junior Web Programmer
 * @version 1.0.0
 */

declare(strict_types=1);

/**
 * Mengamankan teks sebelum ditampilkan di HTML (mencegah serangan XSS).
 *
 * @param string|null $teks Teks yang akan ditampilkan.
 *
 * @return string Teks yang karakter khususnya sudah diubah, misalnya < menjadi &lt;.
 */
function e(?string $teks): string
{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Mengalihkan pengguna ke halaman lain lalu menghentikan skrip.
 *
 * @param string $alamat Alamat tujuan, misalnya 'dasbor.php'.
 *
 * @return never
 */
function alihkan(string $alamat): never
{
    header('Location: ' . $alamat);
    exit;
}

/**
 * Menambahkan satu baris catatan ke berkas log aktivitas.
 *
 * Contoh hasil: [2026-12-06 09:15:02] Laporan baru LPR-261206-482
 *
 * @param string $pesan Isi catatan.
 *
 * @return void
 */
function catatLog(string $pesan): void
{
    $baris = '[' . date('Y-m-d H:i:s') . '] ' . $pesan . PHP_EOL;
    file_put_contents(BERKAS_LOG, $baris, FILE_APPEND);
}

/**
 * Mengubah format tanggal basis data menjadi format Indonesia.
 *
 * @param string $tanggal Tanggal dari basis data, misalnya '2026-12-06 09:15:00'.
 *
 * @return string Tanggal berformat '06-12-2026 09:15'.
 */
function formatTanggal(string $tanggal): string
{
    return date('d-m-Y H:i', strtotime($tanggal));
}

/**
 * Menghasilkan nama kelas CSS lencana untuk sebuah status.
 *
 * @param string $status Status laporan: Baru, Diproses, atau Selesai.
 *
 * @return string Nama kelas, misalnya 'status-diproses'.
 */
function kelasStatus(string $status): string
{
    return 'status-' . strtolower($status);
}

/**
 * Menyimpan pesan singkat di session untuk ditampilkan pada halaman berikutnya.
 *
 * @param string $jenis Jenis pesan: 'sukses' atau 'galat'.
 * @param string $isi   Isi pesan.
 *
 * @return void
 */
function setPesan(string $jenis, string $isi): void
{
    $_SESSION['pesan'] = ['jenis' => $jenis, 'isi' => $isi];
}

/**
 * Mengambil pesan dari session lalu menghapusnya (hanya tampil sekali).
 *
 * @return array|null Array berkunci 'jenis' dan 'isi', atau null bila tidak ada pesan.
 */
function ambilPesan(): ?array
{
    $pesan = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);

    return $pesan;
}
