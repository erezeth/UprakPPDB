<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$nisn = trim($_POST['nisn'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi_password'] ?? '';

// Isi ulang form saat error, password sengaja tidak disimpan.
$_SESSION['old'] = ['nama_lengkap' => $nama_lengkap, 'nisn' => $nisn, 'email' => $email];

function kembaliError($pesan)
{
    setFlash('error', $pesan);
    header('Location: ../register.php');
    exit;
}

if ($nama_lengkap === '' || $nisn === '' || $email === '' || $password === '' || $konfirmasi === '') {
    kembaliError('Semua kolom wajib diisi.');
}
if (!preg_match('/^\d{10}$/', $nisn)) {
    kembaliError('NISN harus 10 digit angka.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    kembaliError('Format email tidak valid.');
}
if (strlen($password) < 6) {
    kembaliError('Password minimal 6 karakter.');
}
if ($password !== $konfirmasi) {
    kembaliError('Konfirmasi password tidak sama.');
}

// Cek dulu supaya pesan error bisa menyebut NISN atau email yang bentrok.
$stmt = $pdo->prepare('SELECT nisn, email FROM users WHERE nisn = ? OR email = ?');
$stmt->execute([$nisn, $email]);
foreach ($stmt->fetchAll() as $user) {
    if ($user['nisn'] === $nisn) {
        kembaliError('NISN sudah terdaftar.');
    }
    if ($user['email'] === $email) {
        kembaliError('Email sudah terdaftar.');
    }
}

$stmt = $pdo->prepare('INSERT INTO users (nama_lengkap, nisn, email, password) VALUES (?, ?, ?, ?)');
try {
    $stmt->execute([$nama_lengkap, $nisn, $email, password_hash($password, PASSWORD_DEFAULT)]);
} catch (PDOException $e) {
    // Kunci UNIQUE menangkap kasus kirim form dua kali.
    kembaliError('NISN atau email sudah terdaftar.');
}

unset($_SESSION['old']);
setFlash('sukses', 'Registrasi berhasil, silakan login.');
header('Location: ../login.php');
exit;
