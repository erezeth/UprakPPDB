<?php
session_start();
require_once 'includes/functions.php';
wajibLogin();

$judul = 'Ubah Password';
require 'includes/header.php';
?>
<h1>Ubah Password</h1>

<section class="kartu kartu-sempit">
  <form method="post" action="proses/proses_ubah_password.php">
    <div class="kolom">
      <label for="password_lama">Password Lama</label>
      <input type="password" id="password_lama" name="password_lama" required>
    </div>
    <div class="kolom">
      <label for="password_baru">Password Baru</label>
      <input type="password" id="password_baru" name="password_baru" minlength="6" required>
    </div>
    <div class="kolom">
      <label for="konfirmasi_password">Konfirmasi Password Baru</label>
      <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>
    </div>
    <button type="submit" class="tombol">Simpan Password</button>
  </form>
</section>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
