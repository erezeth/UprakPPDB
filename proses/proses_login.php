<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$_SESSION['old'] = ['email' => $email];

function kembaliLogin($pesan)
{
    setFlash('error', $pesan);
    header('Location: ../login.php');
    exit;
}

if ($email === '' || $password === '') {
    kembaliLogin('Email dan password wajib diisi.');
}

$stmt = $pdo->prepare('SELECT id_user, nama_lengkap, password FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    kembaliLogin('Email tidak terdaftar');
}
if (!password_verify($password, $user['password'])) {
    kembaliLogin('Password salah');
}

session_regenerate_id(true);
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['nama_lengkap'] = $user['nama_lengkap'];
unset($_SESSION['old']);
setFlash('sukses', 'Selamat datang, ' . $user['nama_lengkap'] . '.');

header('Location: ../dashboard.php');
exit;
