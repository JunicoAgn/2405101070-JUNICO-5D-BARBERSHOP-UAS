var formKontak = document.getElementById('form-kontak');

formKontak.addEventListener('submit', function (e) {
  e.preventDefault();

  var dataKirim = {
    nama: document.getElementById('kontak-nama').value,
    telepon: document.getElementById('kontak-telepon').value,
    pesan: document.getElementById('kontak-pesan').value
  };

  fetch(formKontak.getAttribute('data-api'), {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(dataKirim)
  })
    .then(function (r) { return r.json(); })
    .then(function (hasil) {
      if (hasil.sukses) {
        alert('Terima kasih! Pesan Anda sudah terkirim.');
        formKontak.reset();
      } else {
        alert(hasil.pesan || 'Pesan gagal dikirim.');
      }
    })
    .catch(function () {
      alert('Pesan gagal dikirim. Coba lagi nanti.');
    });
});
