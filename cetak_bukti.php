<?php
session_start();
require_once 'includes/functions.php';
wajibLogin();

$pendaftar = ambilPendaftarByUser($_SESSION['id_user']);

if (!formulirLengkap($pendaftar)) {
    header('Location: dashboard.php');
    exit;
}

$nama_sekolah = 'SMK LETRIS INDONESIA 2';

function tanggal($teks)
{
    return $teks ? date('d-m-Y', strtotime($teks)) : '-';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bukti Pendaftaran <?= h($pendaftar['no_pendaftaran']) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="halaman-cetak" id="halaman-cetak">
<div class="kartu-cetak">
  <div class="kop">
    <h1>PANITIA PPDB <?= h($nama_sekolah) ?></h1>
    <p>Tahun Ajaran 2026/2027</p>
    <p class="kop-garis">Bukti Pendaftaran Peserta Didik Baru</p>
  </div>

  <p class="nomor-cetak">Nomor Registrasi: <strong><?= h($pendaftar['no_pendaftaran']) ?></strong></p>

  <table class="tabel-biodata">
    <tr>
      <th scope="row">Nama Lengkap</th>
      <td><?= h($pendaftar['nama_lengkap']) ?></td>
    </tr>
    <tr>
      <th scope="row">NISN</th>
      <td><?= h($pendaftar['nisn']) ?></td>
    </tr>
    <tr>
      <th scope="row">Email</th>
      <td><?= h($pendaftar['email']) ?></td>
    </tr>
    <tr>
      <th scope="row">Tempat, Tanggal Lahir</th>
      <td><?= h($pendaftar['tempat_lahir']) ?>, <?= h(tanggal($pendaftar['tanggal_lahir'])) ?></td>
    </tr>
    <tr>
      <th scope="row">Jenis Kelamin</th>
      <td><?= $pendaftar['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
    </tr>
    <tr>
      <th scope="row">Alamat</th>
      <td><?= h($pendaftar['alamat']) ?></td>
    </tr>
    <tr>
      <th scope="row">Asal Sekolah</th>
      <td><?= h($pendaftar['asal_sekolah']) ?></td>
    </tr>
    <tr>
      <th scope="row">Nilai Rata-rata</th>
      <td><?= h($pendaftar['nilai_rata']) ?></td>
    </tr>
    <tr>
      <th scope="row">Nama Orang Tua</th>
      <td><?= h($pendaftar['nama_ortu']) ?></td>
    </tr>
    <tr>
      <th scope="row">No. HP</th>
      <td><?= h($pendaftar['no_hp']) ?></td>
    </tr>
    <tr>
      <th scope="row">Jurusan Pilihan</th>
      <td><?= h($pendaftar['nama_jurusan']) ?></td>
    </tr>
    <tr>
      <th scope="row">Tanggal Daftar</th>
      <td><?= h(tanggal($pendaftar['tanggal_daftar'])) ?></td>
    </tr>
  </table>

  <div class="tanda-tangan">
    <div>
      Pendaftar
      <br><br><br>
      <span class="garis-ttd"><?= h($pendaftar['nama_lengkap']) ?></span>
    </div>
    <div>
      Panitia PPDB
      <br><br><br>
      <span class="garis-ttd">(....................)</span>
    </div>
  </div>

  <div class="aksi-cetak">
    <button type="button" class="tombol" id="tombol-cetak-ulang">Cetak Ulang</button>
    <a class="tombol tombol-kedua" href="dashboard.php">Kembali</a>
  </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
