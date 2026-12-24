var form = document.getElementById('form-booking');
var daftar = document.getElementById('daftar-booking');
var pesan = document.getElementById('pesan');
var pilihBarber = document.getElementById('barber');
var pilihJam = document.getElementById('jam');
var inputTanggal = document.getElementById('tanggal');
var pilihLayanan = document.getElementById('layanan');
var pilihModel = document.getElementById('model');

var urlApi = form.getAttribute('data-api');

// ===== tanggal realtime =====
var tanggalSudahDiatur = false;

function aturTanggal() {
  var hari = tanggalHariIni();
  inputTanggal.min = hari;

  if (!inputTanggal.value || inputTanggal.value < hari) {
    inputTanggal.value = hari;
  }

  // saat halaman pertama dibuka dan jam operasional hari ini sudah habis (22:00),
  if (!tanggalSudahDiatur) {
    tanggalSudahDiatur = true;
    if (inputTanggal.value === hari && jamSekarang() >= '22:00') {
      inputTanggal.value = new Date(Date.now() + 86400000)
        .toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
    }
  }
}

// ===== pilihan jam: 08:00 - 22:00, setiap 15 menit =====
function isiJam() {
  var dipilih = pilihJam.value;

  // tanpa barber (belum ada barber aktif) tidak ada jam yang bisa dipilih
  if (!pilihBarber.value) {
    pilihJam.innerHTML = '';
    return;
  }

  var alamat = urlApi + '?aksi=jam&barber_id=' + encodeURIComponent(pilihBarber.value) +
    '&tanggal=' + encodeURIComponent(inputTanggal.value) +
    '&layanan_id=' + encodeURIComponent(pilihLayanan.value);

  fetch(alamat)
    .then(function (r) { return r.json(); })
    .then(function (hasil) {
      gambarJam(hasil.jam || [], dipilih);
    })
    .catch(function () {
      gambarJam([], dipilih);
    });
}

function gambarJam(sudahDipesan, dipilih) {
  var hariIni = inputTanggal.value == tanggalHariIni();
  var sekarang = jamSekarang();
  var pertama = '';

  pilihJam.innerHTML = '';

  // durasi layanan yang dipilih (menit), dipakai untuk menampilkan jam selesai
  var opsiLayanan = pilihLayanan.options[pilihLayanan.selectedIndex];
  var durasi = opsiLayanan ? parseInt(opsiLayanan.getAttribute('data-durasi'), 10) : 0;
  if (!durasi || durasi < 5) durasi = 30;

  // dari 08:00 sampai 22:00, naik 15 menit (480 s/d 1320 menit)
  for (var m = 480; m <= 1320; m += 15) {
    var jj = Math.floor(m / 60);
    var mm = m % 60;
    var teksJam = (jj < 10 ? '0' : '') + jj + ':' + (mm < 10 ? '0' : '') + mm;
    var opsi = document.createElement('option');
    opsi.value = teksJam;

    // contoh: 10:00 - 10:45 (sesuai durasi layanan)
    var akhir = m + durasi;
    var teksAkhir = (Math.floor(akhir / 60) < 10 ? '0' : '') + Math.floor(akhir / 60) + ':' +
      (akhir % 60 < 10 ? '0' : '') + (akhir % 60);
    var teksRentang = teksJam + ' - ' + teksAkhir;
    opsi.textContent = teksRentang;

    if (sudahDipesan.indexOf(teksJam) != -1) {
      opsi.disabled = true;
      opsi.textContent = teksRentang + ' (penuh)';
    } else if (hariIni && teksJam <= sekarang) {
      opsi.disabled = true;
      opsi.textContent = teksRentang + ' (lewat)';
    } else if (!pertama) {
      pertama = teksJam;
    }

    pilihJam.appendChild(opsi);
  }

  var opsiLama = pilihJam.querySelector('option[value="' + dipilih + '"]');
  if (opsiLama && !opsiLama.disabled) {
    pilihJam.value = dipilih;
  } else {
    pilihJam.value = pertama;
  }
}

// ===== tampilkan daftar reservasi milik pengunjung =====
function tampilBooking() {
  fetch(urlApi + '?aksi=daftar')
    .then(function (r) { return r.json(); })
    .then(function (hasil) {
      gambarBooking(hasil.data || []);
    })
    .catch(function () {
      // gagal sementara, coba lagi di putaran berikutnya
    });
}

function gambarBooking(tampil) {
  daftar.innerHTML = '';

  if (tampil.length == 0) {
    daftar.textContent = 'Belum ada reservasi.';
    return;
  }

  tampil.forEach(function (b) {
    var item = document.createElement('div');
    item.className = 'item-booking';

    var info = document.createElement('div');

    var judul = document.createElement('strong');
    judul.textContent = b.layanan + (Number(b.harga) ? ' - ' + rupiah(b.harga) : '');

    var detail = document.createElement('small');
    detail.textContent = b.tanggal + ' - ' + b.jam + ' - Barber ' + b.barber +
      (b.model ? ' - Model ' + b.model : '') +
      (b.status == 'dilayani' ? ' (sedang dilayani)' : '');

    var pemesan = document.createElement('small');
    pemesan.textContent = 'a.n. ' + b.nama + ' (' + b.telepon + ')';

    info.appendChild(judul);
    info.appendChild(detail);
    info.appendChild(pemesan);
    item.appendChild(info);

    // yang sedang dilayani tidak bisa dibatalkan
    if (b.status != 'dilayani') {
      var tombol = document.createElement('button');
      tombol.textContent = 'Batal';
      tombol.className = 'btn-batal';
      tombol.addEventListener('click', function () {
        batalkan(b.id);
      });
      item.appendChild(tombol);
    }

    daftar.appendChild(item);
  });
}

function batalkan(id) {
  fetch(urlApi, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ aksi: 'batal', id: id })
  })
    .then(function (r) { return r.json(); })
    .then(function (hasil) {
      if (!hasil.sukses) {
        tampilPesan(hasil.pesan || 'Gagal membatalkan.', false);
      }
      isiJam();
      tampilBooking();
    });
}

function tampilPesan(teks, sukses) {
  pesan.textContent = teks;
  pesan.className = sukses ? 'pesan sukses' : 'pesan error';
}

// ===== saat form dikirim =====
form.addEventListener('submit', function (e) {
  e.preventDefault();

  var baru = {
    nama: document.getElementById('nama').value.trim(),
    telepon: document.getElementById('telepon').value.trim(),
    layanan_id: pilihLayanan.value,
    model: pilihModel.value,
    barber_id: pilihBarber.value,
    tanggal: inputTanggal.value,
    jam: pilihJam.value
  };

  if (!baru.barber_id || !baru.jam) {
    tampilPesan('Pilih barber dan jam yang tersedia.', false);
    return;
  }

  if (baru.tanggal < tanggalHariIni()) {
    tampilPesan('Tanggal sudah lewat, pilih tanggal lain.', false);
    aturTanggal();
    isiJam();
    return;
  }

  fetch(urlApi, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(baru)
  })
    .then(function (r) { return r.json(); })
    .then(function (hasil) {
      if (!hasil.sukses) {
        tampilPesan(hasil.pesan || 'Booking gagal.', false);
        isiJam();
        return;
      }

      tampilPesan(hasil.pesan, true);

      // kosongkan form, tapi nama & telepon tetap terisi kalau sudah login
      var namaLama = document.getElementById('nama').defaultValue;
      var teleponLama = document.getElementById('telepon').defaultValue;
      form.reset();
      document.getElementById('nama').value = namaLama;
      document.getElementById('telepon').value = teleponLama;

      aturTanggal();
      isiJam();
      tampilBooking();
    })
    .catch(function () {
      tampilPesan('Koneksi bermasalah, coba lagi.', false);
    });
});

pilihBarber.addEventListener('change', isiJam);
pilihLayanan.addEventListener('change', isiJam);

inputTanggal.addEventListener('change', function () {
  aturTanggal();
  isiJam();
});

aturTanggal();
isiJam();
tampilBooking();

// tiap 30 detik: tanggal minimal, jam yang sudah lewat, dan daftar ikut diperbarui
setInterval(function () {
  aturTanggal();
  isiJam();
  tampilBooking();
}, 30000);