<?php
session_start();
require_once 'includes/functions.php';

if (sudahLogin()) {
    header('Location: dashboard.php');
    exit;
}

$judul = 'Daftar Akun';
require 'includes/header.php';
?>
<section class="kartu kartu-sempit">
  <h1>Daftar Akun</h1>
  <p class="petunjuk">Buat akun dulu, lalu isi formulir pendaftaran.</p>
  <form id="form-register" method="post" action="proses/proses_register.php">
    <div class="kolom">
      <label for="nama_lengkap">Nama Lengkap</label>
      <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= h(ambilOld('nama_lengkap')) ?>" required>
    </div>
    <div class="kolom">
      <label for="nisn">NISN</label>
      <input type="text" id="nisn" name="nisn" inputmode="numeric" maxlength="10" value="<?= h(ambilOld('nisn')) ?>" required>
    </div>
    <div class="kolom">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= h(ambilOld('email')) ?>" required>
    </div>
    <div class="kolom">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" minlength="6" required>
    </div>
    <div class="kolom">
      <label for="konfirmasi_password">Konfirmasi Password</label>
      <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>
      <p class="pesan-js" id="pesan-password" aria-live="polite"></p>
    </div>
    <button type="submit" class="tombol">Daftar</button>
  </form>
  <p class="tautan">Sudah punya akun? <a href="login.php">Login</a>.</p>
</section>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
