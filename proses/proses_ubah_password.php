<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
wajibLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../ubah_password.php');
    exit;
}

$password_lama = $_POST['password_lama'] ?? '';
$password_baru = $_POST['password_baru'] ?? '';
$konfirmasi = $_POST['konfirmasi_password'] ?? '';

function kembaliUbahPassword($pesan)
{
    setFlash('error', $pesan);
    header('Location: ../ubah_password.php');
    exit;
}

if ($password_lama === '' || $password_baru === '' || $konfirmasi === '') {
    kembaliUbahPassword('Semua kolom wajib diisi.');
}

$stmt = $pdo->prepare('SELECT password FROM users WHERE id_user = ?');
$stmt->execute([$_SESSION['id_user']]);
$hash = $stmt->fetchColumn();

if (!$hash || !password_verify($password_lama, $hash)) {
    kembaliUbahPassword('Password lama salah.');
}
if (strlen($password_baru) < 6) {
    kembaliUbahPassword('Password baru minimal 6 karakter.');
}
if ($password_baru !== $konfirmasi) {
    kembaliUbahPassword('Konfirmasi password tidak sama.');
}

$stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id_user = ?');
$stmt->execute([password_hash($password_baru, PASSWORD_DEFAULT), $_SESSION['id_user']]);

setFlash('sukses', 'Password berhasil diubah.');
header('Location: ../dashboard.php');
exit;
