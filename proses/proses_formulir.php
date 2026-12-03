<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
wajibLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../formulir.php');
    exit;
}

$id_user = $_SESSION['id_user'];
$pendaftar = ambilPendaftarByUser($id_user);

if ($pendaftar && $pendaftar['status'] === 'dikunci') {
    setFlash('error', 'Formulir sudah dikunci dan tidak bisa diubah.');
    header('Location: ../dashboard.php');
    exit;
}

// Urutan kunci mengikuti urutan kolom saat simpan.
$data = [
    'id_jurusan' => trim($_POST['id_jurusan'] ?? ''),
    'tempat_lahir' => trim($_POST['tempat_lahir'] ?? ''),
    'tanggal_lahir' => trim($_POST['tanggal_lahir'] ?? ''),
    'jenis_kelamin' => $_POST['jenis_kelamin'] ?? '',
    'alamat' => trim($_POST['alamat'] ?? ''),
    'asal_sekolah' => trim($_POST['asal_sekolah'] ?? ''),
    'nilai_rata' => trim($_POST['nilai_rata'] ?? ''),
    'nama_ortu' => trim($_POST['nama_ortu'] ?? ''),
    'no_hp' => trim($_POST['no_hp'] ?? ''),
];
$_SESSION['old'] = $data;

function kembaliFormulir($pesan)
{
    setFlash('error', $pesan);
    header('Location: ../formulir.php');
    exit;
}

if ($data['id_jurusan'] === '') {
    kembaliFormulir('Jurusan wajib dipilih.');
}

$stmt = $pdo->prepare('SELECT COUNT(*) FROM jurusan WHERE id_jurusan = ?');
$stmt->execute([$data['id_jurusan']]);
if (!$stmt->fetchColumn()) {
    kembaliFormulir('Jurusan yang dipilih tidak ada.');
}

if ($data['jenis_kelamin'] !== '' && !in_array($data['jenis_kelamin'], ['L', 'P'], true)) {
    kembaliFormulir('Jenis kelamin harus L atau P.');
}

if ($data['tanggal_lahir'] !== '') {
    $tanggal = DateTime::createFromFormat('Y-m-d', $data['tanggal_lahir']);
    if (!$tanggal || $tanggal->format('Y-m-d') !== $data['tanggal_lahir']) {
        kembaliFormulir('Format tanggal lahir harus YYYY-MM-DD.');
    }
}

// Nilai kosong disimpan NULL, nilai berisi harus angka 0 sampai 100.
if ($data['nilai_rata'] === '') {
    $data['nilai_rata'] = null;
} else {
    $nilai = str_replace(',', '.', $data['nilai_rata']);
    if (!is_numeric($nilai) || $nilai < 0 || $nilai > 100) {
        kembaliFormulir('Nilai rata-rata harus angka 0 sampai 100.');
    }
    $data['nilai_rata'] = (float) $nilai;
}
$data['tanggal_lahir'] = $data['tanggal_lahir'] === '' ? null : $data['tanggal_lahir'];

$status = 'lengkap';
foreach ($data as $nilai_field) {
    if ($nilai_field === '' || $nilai_field === null) {
        $status = 'draft';
        break;
    }
}

if ($pendaftar) {
    $stmt = $pdo->prepare(
        'UPDATE pendaftar SET id_jurusan = ?, tempat_lahir = ?, tanggal_lahir = ?, jenis_kelamin = ?,
         alamat = ?, asal_sekolah = ?, nilai_rata = ?, nama_ortu = ?, no_hp = ?, status = ?
         WHERE id_user = ?'
    );
    $stmt->execute(array_merge(array_values($data), [$status, $id_user]));
} else {
    $stmt = $pdo->prepare(
        'INSERT INTO pendaftar (id_user, no_pendaftaran, id_jurusan, tempat_lahir, tanggal_lahir, jenis_kelamin,
         alamat, asal_sekolah, nilai_rata, nama_ortu, no_hp, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute(array_merge([$id_user, buatNomorPendaftaran()], array_values($data), [$status]));
}

unset($_SESSION['old']);
setFlash('sukses', 'Formulir berhasil disimpan.');
header('Location: ../dashboard.php');
exit;
