<?php

/**
 * Fungsi-fungsi pengolah data laporan (tabel `laporan`).
 *
 * Semua kueri memakai prepared statement (tanda ?) agar aman dari
 * SQL injection.
 *
 * @package SILAKAN
 * @author  Tim Pelatihan Junior Web Programmer
 * @version 1.0.0
 */

declare(strict_types=1);

/**
 * Memeriksa isian formulir laporan.
 *
 * @param array $data Data formulir berkunci nama, email, kategori, lokasi, deskripsi.
 *
 * @return array Daftar pesan galat berkunci nama isian; array kosong berarti semua benar.
 */
function validasiLaporan(array $data): array
{
    $galat = [];

    if (strlen($data['nama']) < 3) {
        $galat['nama'] = 'Nama minimal 3 huruf.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $galat['email'] = 'Format email belum benar.';
    }
    if (!in_array($data['kategori'], DAFTAR_KATEGORI, true)) {
        $galat['kategori'] = 'Pilih salah satu kategori.';
    }
    if ($data['lokasi'] === '') {
        $galat['lokasi'] = 'Lokasi wajib diisi.';
    }
    if (strlen($data['deskripsi']) < 10) {
        $galat['deskripsi'] = 'Uraian minimal 10 karakter.';
    }

    return $galat;
}

/**
 * Membuat kode laporan unik, misalnya LPR-261206-482.
 *
 * Bagian tengah adalah tanggal (tahun-bulan-hari), bagian akhir angka acak.
 * Perulangan do-while mengulang pembuatan kode bila kode sudah dipakai.
 *
 * @return string Kode laporan yang belum ada di basis data.
 */
function buatKodeLaporan(): string
{
    do {
        $kode = 'LPR-' . date('ymd') . '-' . random_int(100, 999);
    } while (cariLaporan($kode) !== null);

    return $kode;
}

/**
 * Menyimpan laporan baru ke basis data.
 *
 * @param array $data Data laporan yang sudah lolos validasi.
 *
 * @return string Kode laporan yang baru dibuat.
 */
function simpanLaporan(array $data): string
{
    $kode = buatKodeLaporan();

    $sql = 'INSERT INTO laporan (kode, nama, email, kategori, lokasi, deskripsi, dibuat_pada)
            VALUES (?, ?, ?, ?, ?, ?, ?)';
    $stmt = koneksi()->prepare($sql);
    $stmt->execute([
        $kode,
        $data['nama'],
        $data['email'],
        $data['kategori'],
        $data['lokasi'],
        $data['deskripsi'],
        date('Y-m-d H:i:s'), // waktu dari PHP (zona Asia/Jakarta)
    ]);

    catatLog('Laporan baru ' . $kode . ' oleh ' . $data['nama']);

    return $kode;
}

/**
 * Mencari satu laporan berdasarkan kodenya.
 *
 * @param string $kode Kode laporan, misalnya 'LPR-261206-482'.
 *
 * @return array|null Data laporan (array asosiatif) atau null bila tidak ditemukan.
 */
function cariLaporan(string $kode): ?array
{
    $stmt = koneksi()->prepare('SELECT * FROM laporan WHERE kode = ?');
    $stmt->execute([$kode]);
    $laporan = $stmt->fetch();

    return $laporan === false ? null : $laporan;
}

/**
 * Mengambil daftar laporan, bisa disaring berdasarkan status dan kata kunci.
 *
 * @param string $status    Status yang ditampilkan; '' berarti semua status.
 * @param string $kataKunci Kata yang dicari pada nama atau lokasi; '' berarti tanpa pencarian.
 *
 * @return array Array berisi banyak laporan, terbaru di atas.
 */
function ambilDaftarLaporan(string $status = '', string $kataKunci = ''): array
{
    $sql = 'SELECT id, kode, nama, kategori, lokasi, status, dibuat_pada
            FROM laporan WHERE 1 = 1';
    $nilai = [];

    if ($status !== '') {
        $sql .= ' AND status = ?';
        $nilai[] = $status;
    }
    if ($kataKunci !== '') {
        $sql .= ' AND (nama LIKE ? OR lokasi LIKE ?)';
        $nilai[] = '%' . $kataKunci . '%';
        $nilai[] = '%' . $kataKunci . '%';
    }
    $sql .= ' ORDER BY dibuat_pada DESC';

    $stmt = koneksi()->prepare($sql);
    $stmt->execute($nilai);

    return $stmt->fetchAll();
}

/**
 * Menghitung jumlah laporan untuk setiap status.
 *
 * @return array Array asosiatif, misalnya ['Baru' => 2, 'Diproses' => 2, 'Selesai' => 1].
 */
function hitungPerStatus(): array
{
    // Mulai dari nol untuk setiap status agar status tanpa data tetap muncul.
    $jumlah = array_fill_keys(DAFTAR_STATUS, 0);

    $hasil = koneksi()->query('SELECT status, COUNT(*) AS total FROM laporan GROUP BY status');
    foreach ($hasil as $baris) {
        $jumlah[$baris['status']] = (int) $baris['total'];
    }

    return $jumlah;
}

/**
 * Mengubah status sebuah laporan.
 *
 * @param int    $id     id laporan.
 * @param string $status Status baru (harus salah satu dari DAFTAR_STATUS).
 *
 * @return bool true bila berhasil, false bila status tidak sah.
 */
function ubahStatus(int $id, string $status): bool
{
    if (!in_array($status, DAFTAR_STATUS, true)) {
        return false;
    }

    $stmt = koneksi()->prepare('UPDATE laporan SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
    catatLog('Status laporan id ' . $id . ' diubah menjadi ' . $status);

    return true;
}

/**
 * Menghapus sebuah laporan.
 *
 * @param int $id id laporan yang dihapus.
 *
 * @return void
 */
function hapusLaporan(int $id): void
{
    $stmt = koneksi()->prepare('DELETE FROM laporan WHERE id = ?');
    $stmt->execute([$id]);
    catatLog('Laporan id ' . $id . ' dihapus');
}
