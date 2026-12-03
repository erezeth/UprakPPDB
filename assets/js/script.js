document.addEventListener('DOMContentLoaded', function () {
  if (document.body.id === 'halaman-cetak') {
    window.print();

    var tombolCetak = document.getElementById('tombol-cetak-ulang');
    if (tombolCetak) {
      tombolCetak.addEventListener('click', function () {
        window.print();
      });
    }
  }

  var formRegister = document.getElementById('form-register');
  if (formRegister) {
    formRegister.addEventListener('submit', function (peristiwa) {
      var password = document.getElementById('password');
      var konfirmasi = document.getElementById('konfirmasi_password');
      var pesan = document.getElementById('pesan-password');

      if (password.value !== konfirmasi.value) {
        peristiwa.preventDefault();
        pesan.textContent = 'Konfirmasi password tidak sama.';
        konfirmasi.focus();
        return;
      }

      pesan.textContent = '';
    });
  }
});
