<?php
session_start();
require_once 'includes/functions.php';
wajibLogin();

$pendaftar = ambilPendaftarByUser($_SESSION['id_user']);
$dikunci = $pendaftar && $pendaftar['status'] === 'dikunci';
$data = $pendaftar ?: [];
$old = $_SESSION['old'] ?? [];

function isi($nama, $nilai)
{
    global $old;
    return array_key_exists($nama, $old) ? $old[$nama] : $nilai;
}

$stmt = $pdo->prepare('SELECT nisn FROM users WHERE id_user = ?');
$stmt->execute([$_SESSION['id_user']]);
$nisn = (string) $stmt->fetchColumn();

$judul = 'Formulir Pendaftaran';
require 'includes/header.php';
?>
<h1>Formulir Pendaftaran</h1>

<?php if ($dikunci): ?>
  <div class="alert alert-error" role="alert">Formulir sudah dikunci dan tidak bisa diubah.</div>
<?php endif; ?>

<form method="post" action="proses/proses_formulir.php" class="kartu">
  <fieldset class="grid-form"<?= $dikunci ? ' disabled' : '' ?>>
    <?php if ($pendaftar): ?>
      <div class="kolom penuh">
        <label for="no_pendaftaran">Nomor Pendaftaran</label>
        <input type="text" id="no_pendaftaran" value="<?= h($pendaftar['no_pendaftaran']) ?>" readonly>
      </div>
    <?php endif; ?>

    <div class="kolom">
      <label for="nisn">NISN</label>
      <input type="text" id="nisn" value="<?= h($nisn) ?>" readonly>
    </div>
    <div class="kolom">
      <label for="nama_lengkap">Nama Lengkap</label>
      <input type="text" id="nama_lengkap" value="<?= h($_SESSION['nama_lengkap']) ?>" readonly>
    </div>

    <div class="kolom">
      <label for="tempat_lahir">Tempat Lahir</label>
      <input type="text" id="tempat_lahir" name="tempat_lahir" value="<?= h(isi('tempat_lahir', $data['tempat_lahir'] ?? '')) ?>">
    </div>
    <div class="kolom">
      <label for="tanggal_lahir">Tanggal Lahir</label>
      <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= h(isi('tanggal_lahir', $data['tanggal_lahir'] ?? '')) ?>">
    </div>

    <div class="kolom">
      <span>Jenis Kelamin</span>
      <div class="pilihan">
        <label for="jenis_L">
          <input type="radio" id="jenis_L" name="jenis_kelamin" value="L"<?= isi('jenis_kelamin', $data['jenis_kelamin'] ?? '') === 'L' ? ' checked' : '' ?>>
          Laki-laki
        </label>
        <label for="jenis_P">
          <input type="radio" id="jenis_P" name="jenis_kelamin" value="P"<?= isi('jenis_kelamin', $data['jenis_kelamin'] ?? '') === 'P' ? ' checked' : '' ?>>
          Perempuan
        </label>
      </div>
    </div>
    <div class="kolom">
      <label for="id_jurusan">Jurusan Pilihan</label>
      <select id="id_jurusan" name="id_jurusan">
        <option value="">-- Pilih Jurusan --</option>
        <?php foreach (ambilSemuaJurusan() as $jurusan): ?>
          <option value="<?= h($jurusan['id_jurusan']) ?>"<?= (string) isi('id_jurusan', $data['id_jurusan'] ?? '') === (string) $jurusan['id_jurusan'] ? ' selected' : '' ?>>
            <?= h($jurusan['kode_jurusan'] . ' - ' . $jurusan['nama_jurusan']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="kolom penuh">
      <label for="alamat">Alamat</label>
      <textarea id="alamat" name="alamat" rows="3"><?= h(isi('alamat', $data['alamat'] ?? '')) ?></textarea>
    </div>

    <div class="kolom">
      <label for="asal_sekolah">Asal Sekolah</label>
      <input type="text" id="asal_sekolah" name="asal_sekolah" value="<?= h(isi('asal_sekolah', $data['asal_sekolah'] ?? '')) ?>">
    </div>
    <div class="kolom">
      <label for="nilai_rata">Nilai Rata-rata</label>
      <input type="number" id="nilai_rata" name="nilai_rata" min="0" max="100" step="0.01" value="<?= h(isi('nilai_rata', $data['nilai_rata'] ?? '')) ?>">
    </div>

    <div class="kolom">
      <label for="nama_ortu">Nama Orang Tua</label>
      <input type="text" id="nama_ortu" name="nama_ortu" value="<?= h(isi('nama_ortu', $data['nama_ortu'] ?? '')) ?>">
    </div>
    <div class="kolom">
      <label for="no_hp">No. HP</label>
      <input type="tel" id="no_hp" name="no_hp" value="<?= h(isi('no_hp', $data['no_hp'] ?? '')) ?>">
    </div>
  </fieldset>

  <?php if (!$dikunci): ?>
    <div class="aksi">
      <button type="submit" class="tombol">Simpan Formulir</button>
      <a class="tombol tombol-kedua" href="dashboard.php">Kembali</a>
    </div>
  <?php endif; ?>
</form>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
