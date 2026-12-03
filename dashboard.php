<?php
session_start();
require_once 'includes/functions.php';
wajibLogin();

$pendaftar = ambilPendaftarByUser($_SESSION['id_user']);
$lengkap = formulirLengkap($pendaftar);

$judul = 'Dashboard';
require 'includes/header.php';
?>
<h1>Dashboard</h1>
<p>Selamat datang, <strong><?= h($_SESSION['nama_lengkap']) ?></strong>.</p>

<section class="kartu">
  <h2>Status Pendaftaran</h2>
  <?php if ($pendaftar): ?>
    <table class="tabel-ringkas">
      <tr>
        <th scope="row">Nomor Pendaftaran</th>
        <td><?= h($pendaftar['no_pendaftaran']) ?></td>
      </tr>
      <tr>
        <th scope="row">Jurusan</th>
        <td><?= h($pendaftar['nama_jurusan']) ?></td>
      </tr>
      <tr>
        <th scope="row">Status</th>
        <td><span class="badge badge-<?= h($pendaftar['status']) ?>"><?= h(ucfirst($pendaftar['status'])) ?></span></td>
      </tr>
    </table>
  <?php else: ?>
    <p>Kamu belum mengisi formulir pendaftaran.</p>
  <?php endif; ?>

  <div class="aksi">
    <?php if (!$pendaftar): ?>
      <a class="tombol" href="formulir.php">Isi Formulir</a>
    <?php elseif ($pendaftar['status'] !== 'dikunci'): ?>
      <a class="tombol" href="formulir.php">Edit Formulir</a>
    <?php endif; ?>

    <?php if ($lengkap): ?>
      <a class="tombol" href="cetak_bukti.php">Cetak Bukti Pendaftaran</a>
    <?php else: ?>
      <button type="button" class="tombol" disabled>Cetak Bukti Pendaftaran</button>
      <p class="keterangan">Lengkapi formulir dulu</p>
    <?php endif; ?>
  </div>
</section>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
