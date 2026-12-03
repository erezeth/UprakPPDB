<?php
// Koneksi PDO ke MySQL XAMPP. Semua file memakai variabel $pdo dari sini.
$host = 'localhost';
$nama_database = 'db_ppdb_rezaaldiansyah';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$nama_database;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Detail error tidak ditampilkan agar tidak membocorkan isi server.
    die('Koneksi database gagal. Pastikan MySQL XAMPP sudah menyala dan database sudah diimport.');
}
