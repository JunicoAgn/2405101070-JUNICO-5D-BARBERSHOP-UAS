var kotakAntrian = document.getElementById('antrian-barber');
var elTotal = document.getElementById('totalAntrian');
var elDilayani = document.getElementById('totalDilayani');
var elTanggal = document.getElementById('antrian-tanggal');
var elJam = document.getElementById('antrian-jam');

var tandaTerakhir = '';

function buatFoto(barber) {
  if (barber.foto) {
    var img = document.createElement('img');
    img.src = barber.foto;
    img.alt = 'Barber ' + barber.nama;
    return img;
  }

  var avatar = document.createElement('div');
  avatar.className = 'avatar-barber';
  avatar.textContent = barber.nama.charAt(0).toUpperCase();
  return avatar;
}

// ===== gambar kartu antrian per barber =====
function gambarAntrian(data) {
  kotakAntrian.innerHTML = '';

  if (data.barbers.length === 0) {
    kotakAntrian.textContent = 'Belum ada barber.';
  }

  data.barbers.forEach(function (b) {
    var kartu = document.createElement('div');
    kartu.className = 'antrian-card';

    var h3 = document.createElement('h3');
    h3.textContent = b.nama.toUpperCase();

    var p = document.createElement('p');
    p.textContent = (b.spesialis || '').toUpperCase();

    var angka = document.createElement('div');
    angka.className = 'jumlah-antrian';
    angka.textContent = b.menunggu.length;

    var ket = document.createElement('span');
    ket.textContent = 'Orang dalam antrian';

    // status kursi
    var kursi = document.createElement('div');
    kursi.className = 'status-kursi ' + (b.dilayani ? 'sibuk' : 'kosong');
    kursi.textContent = b.dilayani
      ? 'Sedang dilayani: ' + b.dilayani
      : 'Kursi kosong';

    kartu.appendChild(h3);
    kartu.appendChild(p);
    kartu.appendChild(angka);
    kartu.appendChild(ket);
    kartu.appendChild(kursi);

    // daftar nomor antrian
    var daftar = document.createElement('div');
    daftar.className = 'daftar-nomor';

    if (b.menunggu.length === 0) {
      var kosong = document.createElement('small');
      kosong.textContent = 'Tidak ada antrian';
      daftar.appendChild(kosong);
    }

    b.menunggu.forEach(function (x, i) {
      var chip = document.createElement('div');
      chip.className = 'nomor';

      var no = document.createElement('b');
      no.textContent = i + 1;

      var teks = document.createElement('span');
      teks.textContent = x.nama + ' · ' + x.jam;

      chip.appendChild(no);
      chip.appendChild(teks);
      daftar.appendChild(chip);
    });

    kartu.appendChild(daftar);
    kotakAntrian.appendChild(kartu);
  });

  if (elTotal) elTotal.textContent = data.total_menunggu;
  if (elDilayani) elDilayani.textContent = data.total_dilayani;
}

// ===== ambil data antrian dari server =====
function muatAntrian() {
  if (!kotakAntrian) return;

  fetch(kotakAntrian.getAttribute('data-api'))
    .then(function (r) { return r.json(); })
    .then(function (data) {
      var tanda = JSON.stringify(data);
      if (tanda === tandaTerakhir) return;
      tandaTerakhir = tanda;
      gambarAntrian(data);
    })
    .catch(function () {
    });
}

// ===== tanggal & jam realtime di bagian antrian =====
function tampilWaktu() {
  if (elTanggal) elTanggal.textContent = tanggalPanjang();
  if (elJam) elJam.textContent = jamLengkap() + ' WIB';
}

tampilWaktu();
muatAntrian();

// jam & tanggal berjalan tiap detik
setInterval(tampilWaktu, 1000);

// data antrian diperbarui tiap 5 detik
setInterval(muatAntrian, 5000);
