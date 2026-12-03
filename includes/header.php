<?php
$judul_halaman = $judul ?? 'PPDB Letris';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($judul_halaman) ?> - PPDB Letris</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="navbar">
  <div class="container navbar-isi">
    <a class="merek" href="<?= sudahLogin() ? 'dashboard.php' : 'login.php' ?>">SMK Letris Indonesia 2</a>
    <nav aria-label="Menu utama">
      <?php if (sudahLogin()): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="formulir.php">Formulir</a>
        <a href="ubah_password.php">Ubah Password</a>
        <a href="proses/logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
<?php $flash = ambilFlash(); ?>
<?php if ($flash): ?>
  <div class="alert alert-<?= h($flash['tipe']) ?>" role="alert"><?= h($flash['pesan']) ?></div>
<?php endif; ?>
