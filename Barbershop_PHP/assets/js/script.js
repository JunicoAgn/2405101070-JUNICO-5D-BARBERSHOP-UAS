// tahun otomatis di footer
var tahun = document.getElementById('tahun');
if (tahun) {
  tahun.textContent = new Date().getFullYear();
}

// navbar berubah saat di-scroll (hanya di beranda yang ada hero)
var navbar = document.getElementById('navbar');
var hero = document.getElementById('hero');

if (hero && navbar) {
  window.addEventListener('scroll', function () {
    if (window.scrollY > 60) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });
}

// ===== TOMBOL HAMBURGER (HP & TABLET) =====
var hamburger = document.getElementById('hamburger');

if (hamburger && navbar) {

  // lapisan gelap di belakang menu (dibuat otomatis, tidak perlu ditulis di HTML)
  var overlay = document.createElement('div');
  overlay.className = 'menu-overlay';
  document.body.appendChild(overlay);

  // membuka menu
  var bukaMenu = function () {
    navbar.classList.add('buka');
    overlay.classList.add('tampil');
    document.body.classList.add('menu-terbuka');
    hamburger.setAttribute('aria-expanded', 'true');
    hamburger.setAttribute('aria-label', 'Tutup menu');
  };

  // menutup menu
  var tutupMenu = function () {
    navbar.classList.remove('buka');
    overlay.classList.remove('tampil');
    document.body.classList.remove('menu-terbuka');
    hamburger.setAttribute('aria-expanded', 'false');
    hamburger.setAttribute('aria-label', 'Buka menu');
  };

  // klik hamburger: buka kalau tertutup, tutup kalau terbuka
  hamburger.addEventListener('click', function () {
    if (navbar.classList.contains('buka')) {
      tutupMenu();
    } else {
      bukaMenu();
    }
  });

  // klik area gelap di luar menu: menu menutup
  overlay.addEventListener('click', tutupMenu);

  // tekan tombol Esc: menu menutup
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      tutupMenu();
    }
  });

  // layar dilebarkan melewati batas hamburger (sama dengan CSS: 1100px):
  window.addEventListener('resize', function () {
    if (window.innerWidth > 1100) {
      tutupMenu();
    }
  });

  // menu menutup otomatis setelah salah satu link diklik
  var linkMenu = navbar.querySelectorAll('.menu a');
  for (var k = 0; k < linkMenu.length; k++) {
    linkMenu[k].addEventListener('click', tutupMenu);
  }
}

// efek gelembung saat kartu dipencet
var semuaKartu = document.querySelectorAll('.kartu');

for (var i = 0; i < semuaKartu.length; i++) {
  semuaKartu[i].addEventListener('click', buatGelembung);
}

function buatGelembung(e) {
  var kartu = this;
  var kotak = kartu.getBoundingClientRect();

  // posisi klik di dalam kartu
  var x = e.clientX - kotak.left;
  var y = e.clientY - kotak.top;

  // 1. kartu membal
  kartu.classList.remove('pop');
  void kartu.offsetWidth; // supaya animasi bisa diulang
  kartu.classList.add('pop');

  // 2. lingkaran besar
  var besar = document.createElement('span');
  besar.className = 'bubble';
  besar.style.left = x + 'px';
  besar.style.top = y + 'px';
  kartu.appendChild(besar);

  // 3. gelembung kecil naik (5 buah)
  for (var j = 0; j < 5; j++) {
    var kecil = document.createElement('span');
    var ukuran = 6 + Math.random() * 10;
    kecil.className = 'bubble-kecil';
    kecil.style.width = ukuran + 'px';
    kecil.style.height = ukuran + 'px';
    kecil.style.left = (x - 30 + Math.random() * 60) + 'px';
    kecil.style.top = y + 'px';
    kecil.style.animationDelay = (j * 0.05) + 's';
    kartu.appendChild(kecil);

    setTimeout(function (el) {
      el.remove();
    }, 1100, kecil);
  }

  // hapus lingkaran besar setelah selesai
  setTimeout(function () {
    besar.remove();
    kartu.classList.remove('pop');
  }, 700);
}

// =====================================================
// EFEK MENU: riak saat diklik, link aktif, transisi halaman
// =====================================================
var linkNavbar = document.querySelectorAll('#navbar .menu a');
var kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// ----- 1. riak emas dari titik yang diklik / disentuh -----
function buatRiak(e) {
  var link = this;
  var kotak = link.getBoundingClientRect();
  var ukuran = Math.max(kotak.width, kotak.height) * 2;

  // klik dari keyboard (Enter) tidak punya posisi mouse: riak dari tengah
  var x = e.detail === 0 ? kotak.width / 2 : e.clientX - kotak.left;
  var y = e.detail === 0 ? kotak.height / 2 : e.clientY - kotak.top;

  var riak = document.createElement('span');
  riak.className = 'riak';
  riak.style.width = ukuran + 'px';
  riak.style.height = ukuran + 'px';
  riak.style.left = (x - ukuran / 2) + 'px';
  riak.style.top = (y - ukuran / 2) + 'px';
  link.appendChild(riak);

  setTimeout(function () {
    riak.remove();
  }, 600);
}

// ----- 2. tandai link yang aktif -----
function tandaiAktif(linkAktif) {
  for (var i = 0; i < linkNavbar.length; i++) {
    if (linkNavbar[i] === linkAktif) {
      linkNavbar[i].classList.add('aktif');
      linkNavbar[i].setAttribute('aria-current', 'true');
    } else {
      linkNavbar[i].classList.remove('aktif');
      linkNavbar[i].removeAttribute('aria-current');
    }
  }
}

// link ke halaman ini (tanpa #): Layanan di halaman layanan, Masuk di halaman masuk, dst.
var linkHalamanIni = null;
for (var a = 0; a < linkNavbar.length; a++) {
  if (linkNavbar[a].hash === '' && linkNavbar[a].pathname === location.pathname) {
    linkHalamanIni = linkNavbar[a];
  }
}
if (linkHalamanIni) {
  tandaiAktif(linkHalamanIni);
}

// link ke bagian di halaman ini (#tentang, #barber, ...): ikut menyala saat di-scroll
var bagianLink = {};
var urutanBagian = [];
for (var b = 0; b < linkNavbar.length; b++) {
  var l = linkNavbar[b];
  if (l.hash !== '' && l.pathname === location.pathname) {
    var bagian = document.getElementById(l.hash.substring(1));
    if (bagian) {
      bagianLink[bagian.id] = l;
      urutanBagian.push(bagian);
    }
  }
}

if (urutanBagian.length > 0 && 'IntersectionObserver' in window) {
  var sedangTerlihat = {};

  // garis pengamat tipis di sekitar tengah layar
  var pengamat = new IntersectionObserver(function (daftar) {
    for (var d = 0; d < daftar.length; d++) {
      sedangTerlihat[daftar[d].target.id] = daftar[d].isIntersecting;
    }

    var aktifSekarang = null;
    for (var u = 0; u < urutanBagian.length; u++) {
      if (sedangTerlihat[urutanBagian[u].id]) {
        aktifSekarang = bagianLink[urutanBagian[u].id];
      }
    }
    tandaiAktif(aktifSekarang); // null di bagian paling atas (hero): tidak ada yang menyala
  }, { rootMargin: '-45% 0px -50% 0px' });

  for (var p = 0; p < urutanBagian.length; p++) {
    pengamat.observe(urutanBagian[p]);
  }
}

// ----- 3. klik link menu -----
for (var k = 0; k < linkNavbar.length; k++) {
  linkNavbar[k].addEventListener('click', buatRiak);

  linkNavbar[k].addEventListener('click', function (e) {
    var tujuan = this.href;

    // buka di tab baru / pakai tombol Ctrl, Shift, dll: biarkan browser bekerja
    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0 || this.target === '_blank') {
      return;
    }

    // link ke bagian di halaman yang sama: scroll halus (diatur CSS), link langsung menyala
    if (this.hash !== '' && this.pathname === location.pathname) {
      tandaiAktif(this);
      return;
    }

    // link ke halaman ini sendiri: tidak perlu memuat ulang
    if (this === linkHalamanIni) {
      e.preventDefault();
      return;
    }

    // pindah halaman: halaman memudar dulu sebentar
    if (kurangiGerak) {
      return;
    }
    e.preventDefault();
    document.body.classList.add('keluar');
    setTimeout(function () {
      location.href = tujuan;
    }, 220);
  });
}

// tombol Back / Forward: halaman yang dipulihkan dari cache tidak boleh tetap pudar
window.addEventListener('pageshow', function () {
  document.body.classList.remove('keluar');
});