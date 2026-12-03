<?php
// Fungsi bantu bersama. File ini memuat koneksi database sendiri.
require_once __DIR__ . '/../config/database.php';

function h($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function setFlash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambilFlash()
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function ambilOld($nama_field)
{
    return $_SESSION['old'][$nama_field] ?? '';
}

function sudahLogin()
{
    return isset($_SESSION['id_user']);
}

function wajibLogin()
{
    if (!sudahLogin()) {
        // File proses ada di subfolder, jadi path-nya perlu naik satu tingkat.
        $awalan = basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'proses' ? '../' : '';
        header('Location: ' . $awalan . 'login.php');
        exit;
    }
}

function ambilSemuaJurusan()
{
    global $pdo;
    $stmt = $pdo->query('SELECT id_jurusan, kode_jurusan, nama_jurusan FROM jurusan ORDER BY nama_jurusan');
    return $stmt->fetchAll();
}

function ambilPendaftarByUser($id_user)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'SELECT pendaftar.*, jurusan.nama_jurusan, users.nama_lengkap, users.nisn, users.email
         FROM pendaftar
         INNER JOIN jurusan ON jurusan.id_jurusan = pendaftar.id_jurusan
         INNER JOIN users ON users.id_user = pendaftar.id_user
         WHERE pendaftar.id_user = ?'
    );
    $stmt->execute([$id_user]);
    return $stmt->fetch();
}

function formulirLengkap($pendaftar)
{
    return $pendaftar && in_array($pendaftar['status'], ['lengkap', 'dikunci'], true);
}

function buatNomorPendaftaran()
{
    global $pdo;
    $stmt = $pdo->query("SELECT no_pendaftaran FROM pendaftar
                         WHERE no_pendaftaran LIKE 'PPDB-2026-%'
                         ORDER BY no_pendaftaran DESC LIMIT 1");
    $terakhir = $stmt->fetchColumn();
    $urut = $terakhir ? (int) substr($terakhir, -3) + 1 : 1;

    // shortcut: nomor diambil dari data terakhir, dua pendaftar yang menyimpan
    // bersamaan bisa bentrok. Ganti ke tabel counter atau transaksi bila perlu.
    return sprintf('PPDB-2026-%03d', $urut);
}
