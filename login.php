<?php
session_start();
require_once 'includes/functions.php';

if (sudahLogin()) {
    header('Location: dashboard.php');
    exit;
}

$judul = 'Login';
require 'includes/header.php';
?>
<section class="kartu kartu-sempit">
  <h1>Login</h1>
  <p class="petunjuk">Masuk dengan akun yang sudah didaftarkan.</p>
  <form method="post" action="proses/proses_login.php">
    <div class="kolom">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= h(ambilOld('email')) ?>" required>
    </div>
    <div class="kolom">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" class="tombol">Masuk</button>
  </form>
  <p class="tautan">Belum punya akun? <a href="register.php">Daftar di sini</a>.</p>
</section>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
