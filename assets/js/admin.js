// data terbaru dari server (diisi oleh muatData)
var data = {
  hari_ini: '',
  barber: [],
  layanan: [],
  model: [],
  booking: [],
  pesan: [],
  user: []
};

function logoutAdmin() {
  location.href = 'logout.php';
}

// ===== KOMUNIKASI DENGAN SERVER =====

// kirim perintah ke file ajax (JSON atau FormData untuk upload foto)
function kirim(alamat, isi, setelah) {
  var opsi = { method: 'POST' };

  if (isi instanceof FormData) {
    opsi.body = isi;
  } else {
    opsi.headers = { 'Content-Type': 'application/json' };
    opsi.body = JSON.stringify(isi);
  }

  fetch('ajax/' + alamat, opsi)
    .then(function (r) {
      if (r.status == 401) {
        location.href = 'login.php';
        return null;
      }
      return r.json();
    })
    .then(function (hasil) {
      if (hasil && setelah) {
        setelah(hasil);
      }
    })
    .catch(function () {
      alert('Koneksi ke server bermasalah.');
    });
}

// ambil semua data lalu gambar ulang tampilan
function muatData() {
  fetch('ajax/get_data.php')
    .then(function (r) {
      if (r.status == 401) {
        location.href = 'login.php';
        return null;
      }
      return r.json();
    })
    .then(function (hasil) {
      if (!hasil) return;
      data = hasil;
      tampilSemua();
    });
}

// ===== BUAT TABEL =====
// idTabel : id elemen tempat tabel
// kolom   : daftar kolom [{judul:'Nama', key:'nama'}, ...]
// isi     : array data
// fileHapus: nama file ajax untuk menghapus baris
function buatTabel(idTabel, kolom, isi, fileHapus) {
  var tempat = document.getElementById(idTabel);
  tempat.innerHTML = '';

  if (isi.length == 0) {
    tempat.textContent = 'Belum ada data.';
    return;
  }

  var tabel = document.createElement('table');
  tabel.className = 'tabel';

  // baris judul
  var thead = document.createElement('tr');
  for (var i = 0; i < kolom.length; i++) {
    var th = document.createElement('th');
    th.textContent = kolom[i].judul;
    thead.appendChild(th);
  }
  var thAksi = document.createElement('th');
  thAksi.textContent = 'Aksi';
  thead.appendChild(thAksi);
  tabel.appendChild(thead);

  // baris data
  isi.forEach(function (baris) {
    var tr = document.createElement('tr');

    for (var k = 0; k < kolom.length; k++) {
      var td = document.createElement('td');
      var nilai = baris[kolom[k].key];

      if (kolom[k].format) {
        nilai = kolom[k].format(nilai, baris);
      }

      td.textContent = (nilai === undefined || nilai === null || nilai === '') ? '-' : nilai;
      tr.appendChild(td);
    }

    // tombol hapus
    var tdAksi = document.createElement('td');
    tdAksi.appendChild(buatTombol('Hapus', 'btn-batal', function () {
      hapusData(fileHapus, baris.id);
    }));
    tr.appendChild(tdAksi);

    tabel.appendChild(tr);
  });

  tempat.appendChild(tabel);
}

// ===== HAPUS DATA (reservasi / pesan / akun) =====
function hapusData(fileHapus, id) {
  if (!confirm('Yakin ingin menghapus data ini?')) {
    return;
  }

  kirim(fileHapus, { id: id }, function (hasil) {
    if (!hasil.sukses) {
      alert(hasil.pesan || 'Gagal menghapus.');
    }
    muatData();
  });
}

// ===== TAMPILKAN SEMUA DATA =====
function tampilSemua() {
  // angka statistik
  document.getElementById('jml-booking').textContent = data.booking.length;
  document.getElementById('jml-pesan').textContent = data.pesan.length;
  document.getElementById('jml-user').textContent = data.user.length;
  document.getElementById('jml-barber').textContent = data.barber.length;
  document.getElementById('jml-antrian').textContent = hitungMenunggu();

  buatTabel('tabel-booking', [
    { judul: 'Nama', key: 'nama' },
    { judul: 'Telepon', key: 'telepon' },
    { judul: 'Layanan', key: 'layanan' },
    { judul: 'Harga', key: 'harga', format: function (h) { return Number(h) ? rupiah(h) : ''; } },
    { judul: 'Model', key: 'model' },
    { judul: 'Barber', key: 'barber' },
    { judul: 'Tanggal', key: 'tanggal' },
    { judul: 'Jam', key: 'jam' },
    { judul: 'Status', key: 'status' }
  ], data.booking, 'hapus_booking.php');

  buatTabel('tabel-pesan', [
    { judul: 'Nama', key: 'nama' },
    { judul: 'Telepon', key: 'telepon' },
    { judul: 'Pesan', key: 'pesan' },
    { judul: 'Waktu', key: 'waktu' }
  ], data.pesan, 'hapus_pesan.php');

  // password sengaja tidak ditampilkan
  buatTabel('tabel-user', [
    { judul: 'Nama', key: 'nama' },
    { judul: 'Email', key: 'email' },
    { judul: 'No. WhatsApp', key: 'wa' }
  ], data.user, 'hapus_user.php');

  tampilAntrianAdmin();
  tampilBarberAdmin();
  tampilLayananAdmin();
  tampilModelAdmin();
}

// ===== GANTI TAB =====
function bukaTab(namaTab) {
  var semuaTab = document.querySelectorAll('.isi-tab');
  var semuaTombol = document.querySelectorAll('.tombol-tab');

  for (var i = 0; i < semuaTab.length; i++) {
    semuaTab[i].style.display = 'none';
    semuaTombol[i].classList.remove('aktif');
  }

  document.getElementById('tab-' + namaTab).style.display = 'block';
  document.getElementById('btn-' + namaTab).classList.add('aktif');
}


// =====================================================
// ANTRIAN (admin mengambil / memanggil antrian)
// =====================================================

// reservasi hari ini yang masih menunggu
function hitungMenunggu() {
  return data.booking.filter(function (b) {
    return b.tanggal == data.hari_ini && b.status == 'menunggu';
  }).length;
}

// antrian hari ini milik satu barber, urut berdasarkan jam
function antrianBarber(idBarber) {
  var hasil = data.booking.filter(function (b) {
    return b.barber_id == idBarber && b.tanggal == data.hari_ini &&
      (b.status == 'menunggu' || b.status == 'dilayani');
  });

  hasil.sort(function (a, b) {
    return String(a.jam).localeCompare(String(b.jam)) || (a.id - b.id);
  });

  return hasil;
}

// foto disimpan relatif dari beranda, dashboard ada di folder admin/
function srcFoto(foto) {
  return '../' + foto;
}

function buatTombol(teks, kelas, aksi) {
  var t = document.createElement('button');
  t.type = 'button';
  t.textContent = teks;
  t.className = kelas;
  t.addEventListener('click', aksi);
  return t;
}

// ambil antrian berikutnya milik satu barber
function ambilAntrian(idBarber) {
  kirim('antrian.php', { aksi: 'ambil', barber_id: idBarber }, function (hasil) {
    if (!hasil.sukses) {
      alert(hasil.pesan);
    }
    muatData();
  });
}

function selesaiAntrian(id) {
  kirim('antrian.php', { aksi: 'selesai', id: id }, function () {
    muatData();
  });
}

// pelanggan datang langsung (tanpa booking)
function tambahWalkin(e) {
  e.preventDefault();

  var nama = document.getElementById('walkin-nama').value.trim();
  var barber = document.getElementById('walkin-barber').value;
  var layanan = document.getElementById('walkin-layanan').value;

  if (!nama || !barber) {
    alert('Isi nama pelanggan dan pilih barber dulu.');
    return;
  }

  kirim('antrian.php', { aksi: 'walkin', nama: nama, barber_id: barber, layanan_id: layanan }, function (hasil) {
    if (!hasil.sukses) {
      alert(hasil.pesan);
      return;
    }
    document.getElementById('walkin-nama').value = '';
    muatData();
  });
}

function isiFormWalkin() {
  var pilih = document.getElementById('walkin-barber');
  var dipilih = pilih.value;
  pilih.innerHTML = '';

  data.barber.forEach(function (b) {
    var o = document.createElement('option');
    o.value = b.id;
    o.textContent = b.nama;
    pilih.appendChild(o);
  });
  if (dipilih) pilih.value = dipilih;

  var pl = document.getElementById('walkin-layanan');
  var layananDipilih = pl.value;
  pl.innerHTML = '';

  data.layanan.forEach(function (l) {
    var o = document.createElement('option');
    o.value = l.id;
    o.textContent = l.nama + ' - ' + rupiah(l.harga);
    pl.appendChild(o);
  });
  if (layananDipilih) pl.value = layananDipilih;
}

function tampilAntrianAdmin() {
  var tempat = document.getElementById('daftar-antrian-admin');
  var judulTanggal = document.getElementById('admin-tanggal');

  if (judulTanggal) {
    judulTanggal.textContent = tanggalPanjang() + ' - ' + jamLengkap() + ' WIB';
  }

  isiFormWalkin();
  tempat.innerHTML = '';

  if (data.barber.length == 0) {
    tempat.textContent = 'Belum ada barber. Tambahkan dulu di tab Barber.';
    return;
  }

  // antrian hari ini yang barbernya kosong / sudah dihapus tetap harus terlihat
  var daftarBarber = data.barber.slice();
  var idBarberAda = data.barber.map(function (x) { return String(x.id); });
  var tanpaBarber = data.booking.filter(function (x) {
    return x.tanggal == data.hari_ini &&
      (x.status == 'menunggu' || x.status == 'dilayani') &&
      idBarberAda.indexOf(String(x.barber_id)) === -1;
  });
  if (tanpaBarber.length > 0) {
    daftarBarber.push({ id: 0, nama: 'Tanpa Barber', tanpa: true });
  }

  daftarBarber.forEach(function (b) {
    var antrian = b.tanpa ? tanpaBarber.slice().sort(function (p, q) {
      return String(p.jam).localeCompare(String(q.jam)) || (p.id - q.id);
    }) : antrianBarber(b.id);
    var dilayani = antrian.filter(function (x) { return x.status == 'dilayani'; })[0];
    var menunggu = antrian.filter(function (x) { return x.status == 'menunggu'; });

    var kartu = document.createElement('div');
    kartu.className = 'kartu-antrian-admin';

    var kepala = document.createElement('div');
    kepala.className = 'kepala-antrian';
    var judul = document.createElement('h3');
    judul.textContent = b.nama;
    var jumlah = document.createElement('span');
    jumlah.textContent = menunggu.length + ' menunggu';
    kepala.appendChild(judul);
    kepala.appendChild(jumlah);
    kartu.appendChild(kepala);

    // sedang dilayani
    var layani = document.createElement('div');
    layani.className = 'sedang-dilayani';

    if (dilayani) {
      var t = document.createElement('span');
      t.textContent = 'Sedang dilayani: ' + dilayani.nama + ' (' + dilayani.layanan + ')';
      layani.appendChild(t);
      layani.appendChild(buatTombol('Selesai', 'btn-kecil', function () {
        selesaiAntrian(dilayani.id);
      }));
    } else {
      layani.textContent = 'Kursi kosong';
    }
    kartu.appendChild(layani);

    // daftar menunggu
    if (menunggu.length == 0) {
      var kosong = document.createElement('p');
      kosong.className = 'kosong';
      kosong.textContent = 'Tidak ada antrian hari ini.';
      kartu.appendChild(kosong);
    } else {
      var ul = document.createElement('ol');
      ul.className = 'urutan';

      menunggu.forEach(function (x) {
        var li = document.createElement('li');
        li.textContent = x.nama + ' - ' + x.layanan + ' (' + x.jam + (Number(x.walkin) ? ', langsung datang' : '') + ')';
        ul.appendChild(li);
      });

      kartu.appendChild(ul);
    }

    var ambil = buatTombol('Ambil Antrian Berikutnya', 'btn btn-kecil-lebar', function () {
      ambilAntrian(b.id);
    });
    if (dilayani || menunggu.length == 0 || b.tanpa) {
      ambil.disabled = true;
    }
    kartu.appendChild(ambil);

    tempat.appendChild(kartu);
  });
}

// =====================================================
// BARBER (admin menambah / menghapus barber)
// =====================================================

// kecilkan foto sebelum diupload supaya ringan (maks. lebar 800px)
function kecilkanFoto(file, selesai) {
  var reader = new FileReader();

  reader.onload = function () {
    var img = new Image();

    img.onload = function () {
      var lebar = 800;
      var skala = Math.min(1, lebar / img.width);
      var canvas = document.createElement('canvas');
      canvas.width = Math.round(img.width * skala);
      canvas.height = Math.round(img.height * skala);
      canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
      canvas.toBlob(function (blob) {
        selesai(blob);
      }, 'image/jpeg', 0.85);
    };

    img.onerror = function () { selesai(null); };
    img.src = reader.result;
  };

  reader.onerror = function () { selesai(null); };
  reader.readAsDataURL(file);
}

function tampilPesan(idPesan, teks, sukses) {
  var pesan = document.getElementById(idPesan);
  pesan.textContent = teks;
  pesan.className = sukses ? 'pesan sukses' : 'pesan error';
}

function tambahBarber(e) {
  e.preventDefault();

  var nama = document.getElementById('barber-nama').value.trim();
  var spesialis = document.getElementById('barber-spesialis').value.trim();
  var berkas = document.getElementById('barber-foto').files[0];

  function simpan(foto) {
    var isi = new FormData();
    isi.append('aksi', 'tambah');
    isi.append('nama', nama);
    isi.append('spesialis', spesialis);
    if (foto) {
      isi.append('foto', foto, 'foto.jpg');
    }

    kirim('barber.php', isi, function (hasil) {
      tampilPesan('pesan-barber', hasil.pesan, hasil.sukses);
      if (hasil.sukses) {
        document.getElementById('form-barber').reset();
        muatData();
      }
    });
  }

  if (berkas) {
    kecilkanFoto(berkas, simpan);
  } else {
    simpan(null);
  }
}

function hapusBarber(id) {
  var semua = data.barber_semua || data.barber;
  var target = semua.filter(function (b) { return b.id == id; })[0];
  if (!target) return;

  var aktif = data.booking.filter(function (b) {
    return b.barber_id == id && (b.status == 'menunggu' || b.status == 'dilayani') &&
      b.tanggal >= data.hari_ini;
  }).length;

  var tanya = 'Hapus barber ' + target.nama + ' secara permanen? Tindakan ini tidak bisa dibatalkan.';
  if (aktif > 0) {
    tanya += ' Masih ada ' + aktif + ' reservasi aktif atas nama barber ini, reservasinya akan jadi tanpa barber.';
  }
  if (!confirm(tanya)) return;

  kirim('barber.php', { aksi: 'hapus_permanen', id: id }, function (hasil) {
    if (!hasil.sukses) {
      alert(hasil.pesan);
    }
    muatData();
  });
}

function tampilBarberAdmin() {
  var tempat = document.getElementById('daftar-barber-admin');
  tempat.innerHTML = '';

  // semua barber, termasuk yang tidak aktif
  var semua = data.barber_semua || data.barber;

  if (semua.length == 0) {
    tempat.textContent = 'Belum ada barber.';
    return;
  }

  semua.forEach(function (b) {
    var aktif = b.aktif === undefined ? true : Number(b.aktif) === 1;

    var baris = document.createElement('div');
    baris.className = 'baris-barber';
    if (!aktif) baris.style.opacity = '0.6';

    var foto;
    if (b.foto) {
      foto = document.createElement('img');
      foto.src = srcFoto(b.foto);
      foto.alt = b.nama;
    } else {
      foto = document.createElement('div');
      foto.className = 'avatar-kecil';
      foto.textContent = b.nama.charAt(0).toUpperCase();
    }

    var info = document.createElement('div');
    var n = document.createElement('strong');
    n.textContent = b.nama;
    var sp = document.createElement('small');
    sp.textContent = b.spesialisasi;
    info.appendChild(n);
    info.appendChild(sp);

    // keterangan status yang bisa diubah (tersimpan di kolom aktif)
    var pilih = document.createElement('select');
    pilih.setAttribute('aria-label', 'Status ' + b.nama);
    pilih.style.cssText = 'padding:8px 10px;background:#0f0f10;color:' + (aktif ? '#7ed08a' : '#e07a6a') +
      ';border:1px solid ' + (aktif ? '#7ed08a' : '#e07a6a') + ';font-family:inherit;font-size:14px;';
    [['1', 'Aktif'], ['0', 'Tidak aktif']].forEach(function (o) {
      var opsi = document.createElement('option');
      opsi.value = o[0];
      opsi.textContent = o[1];
      pilih.appendChild(opsi);
    });
    pilih.value = aktif ? '1' : '0';
    pilih.addEventListener('change', function () {
      ubahStatusBarber(b.id, pilih.value);
    });

    baris.appendChild(foto);
    baris.appendChild(info);
    baris.appendChild(pilih);
    baris.appendChild(buatTombol('Hapus', 'btn-batal', function () { hapusBarber(b.id); }));
    tempat.appendChild(baris);
  });
}

function ubahStatusBarber(id, aktif) {
  kirim('barber.php', { aksi: 'status', id: id, aktif: aktif }, function (hasil) {
    if (!hasil.sukses) {
      alert(hasil.pesan);
    }
    muatData();
  });
}

// =====================================================
// LAYANAN & HARGA (admin mengatur harga)
// =====================================================

function tambahLayanan(e) {
  e.preventDefault();

  var isi = {
    aksi: 'tambah',
    nama: document.getElementById('layanan-nama').value.trim(),
    deskripsi: document.getElementById('layanan-deskripsi').value.trim(),
    harga: document.getElementById('layanan-harga').value,
    durasi: document.getElementById('layanan-durasi').value
  };

  kirim('layanan.php', isi, function (hasil) {
    tampilPesan('pesan-layanan', hasil.pesan, hasil.sukses);
    if (hasil.sukses) {
      document.getElementById('form-layanan').reset();
      muatData();
    }
  });
}

function hapusLayanan(id) {
  var target = data.layanan.filter(function (l) { return l.id == id; })[0];
  if (!target) return;

  if (!confirm('Hapus layanan ' + target.nama + '? Reservasi yang sudah ada tetap tersimpan.')) return;

  kirim('layanan.php', { aksi: 'hapus', id: id }, function () {
    muatData();
  });
}

// satu kolom isian yang tersimpan otomatis begitu diubah
function buatIsian(label, jenis, nilai, simpanNilai) {
  var kotak = document.createElement('label');
  kotak.className = 'isian-layanan';

  var teks = document.createElement('span');
  teks.textContent = label;

  var input = document.createElement('input');
  input.type = jenis;
  input.value = nilai;

  if (jenis == 'number') {
    input.min = 0;
    input.step = label.indexOf('Harga') == 0 ? 1000 : 5;
  }

  input.addEventListener('change', function () {
    simpanNilai(input);
  });

  kotak.appendChild(teks);
  kotak.appendChild(input);
  return kotak;
}

function ubahLayanan(id, perubahan) {
  perubahan.aksi = 'ubah';
  perubahan.id = id;

  kirim('layanan.php', perubahan, function (hasil) {
    tampilPesan('pesan-layanan', hasil.pesan, hasil.sukses);
    if (!hasil.sukses) {
      muatData(); // kembalikan tampilan ke nilai di database
    }
  });
}

function tampilLayananAdmin() {
  var tempat = document.getElementById('daftar-layanan-admin');
  tempat.innerHTML = '';

  if (data.layanan.length == 0) {
    tempat.textContent = 'Belum ada layanan.';
    return;
  }

  data.layanan.forEach(function (l) {
    var baris = document.createElement('div');
    baris.className = 'baris-layanan';

    baris.appendChild(buatIsian('Nama layanan', 'text', l.nama, function (input) {
      var nama = input.value.trim();
      if (!nama) { input.value = l.nama; return; }
      l.nama = nama;
      ubahLayanan(l.id, { nama: nama });
    }));

    baris.appendChild(buatIsian('Harga (Rp)', 'number', l.harga, function (input) {
      var harga = parseInt(input.value, 10);
      if (isNaN(harga) || harga < 0) { input.value = l.harga; return; }
      l.harga = harga;
      ubahLayanan(l.id, { harga: harga });
    }));

    baris.appendChild(buatIsian('Durasi (menit)', 'number', l.durasi, function (input) {
      var durasi = parseInt(input.value, 10);
      if (isNaN(durasi) || durasi < 5) { input.value = l.durasi; return; }
      l.durasi = durasi;
      ubahLayanan(l.id, { durasi: durasi });
    }));

    baris.appendChild(buatTombol('Hapus', 'btn-batal', function () { hapusLayanan(l.id); }));
    tempat.appendChild(baris);
  });
}

// =====================================================
// MODEL CUKURAN
// =====================================================

function tambahModel(e) {
  e.preventDefault();

  var nama = document.getElementById('model-nama').value.trim();
  var deskripsi = document.getElementById('model-deskripsi').value.trim();
  var berkas = document.getElementById('model-foto').files[0];

  function simpan(foto) {
    var isi = new FormData();
    isi.append('aksi', 'tambah');
    isi.append('nama', nama);
    isi.append('deskripsi', deskripsi);
    if (foto) {
      isi.append('foto', foto, 'foto.jpg');
    }

    kirim('model.php', isi, function (hasil) {
      tampilPesan('pesan-model', hasil.pesan, hasil.sukses);
      if (hasil.sukses) {
        document.getElementById('form-model').reset();
        muatData();
      }
    });
  }

  if (berkas) {
    kecilkanFoto(berkas, simpan);
  } else {
    simpan(null);
  }
}

function hapusModel(id) {
  var target = data.model.filter(function (m) { return m.id == id; })[0];
  if (!target) return;

  if (!confirm('Hapus model ' + target.nama + '?')) return;

  kirim('model.php', { aksi: 'hapus', id: id }, function () {
    muatData();
  });
}

function tampilModelAdmin() {
  var tempat = document.getElementById('daftar-model-admin');
  tempat.innerHTML = '';

  if (data.model.length == 0) {
    tempat.textContent = 'Belum ada model cukuran.';
    return;
  }

  data.model.forEach(function (m) {
    var baris = document.createElement('div');
    baris.className = 'baris-barber';

    var foto;
    if (m.foto) {
      foto = document.createElement('img');
      foto.src = srcFoto(m.foto);
      foto.alt = m.nama;
    } else {
      foto = document.createElement('div');
      foto.className = 'avatar-kecil';
      foto.textContent = '💈';
    }

    var info = document.createElement('div');
    var n = document.createElement('strong');
    n.textContent = m.nama;
    var sp = document.createElement('small');
    sp.textContent = m.deskripsi;
    info.appendChild(n);
    info.appendChild(sp);

    baris.appendChild(foto);
    baris.appendChild(info);
    baris.appendChild(buatTombol('Hapus', 'btn-batal', function () { hapusModel(m.id); }));
    tempat.appendChild(baris);
  });
}

// dipanggil dari dashboard.php: tampilkan data lalu jaga tetap realtime
function mulaiDashboard() {
  muatData();

  // tanggal & jam berjalan tiap detik
  setInterval(function () {
    document.getElementById('admin-tanggal').textContent = tanggalPanjang() + ' - ' + jamLengkap() + ' WIB';
  }, 1000);

  // data disegarkan tiap 5 detik (ditunda kalau admin sedang mengetik)
  setInterval(function () {
    var el = document.activeElement;
    if (!el || (el.tagName != 'INPUT' && el.tagName != 'SELECT')) {
      muatData();
    }
  }, 5000);
}