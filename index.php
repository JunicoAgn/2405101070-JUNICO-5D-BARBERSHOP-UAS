<?php
session_start();
require_once 'config/db.php';

$base_url = '';
$halaman  = 'beranda';
$judul    = 'Heaven Cut - Barbershop';

// tiga layanan pertama untuk bagian "Pilih Gayamu"
$layanan = $pdo->query('SELECT * FROM layanan WHERE aktif = 1 ORDER BY urutan ASC, id ASC LIMIT 3')->fetchAll();

// semua model cukuran
$models = $pdo->query('SELECT * FROM model_cukur ORDER BY urutan ASC, id ASC')->fetchAll();

// barber yang masih aktif
$barbers = $pdo->query('SELECT * FROM barbers WHERE aktif = 1 ORDER BY id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body>

  <!-- NAVBAR -->
  <?php include 'includes/navbar.php'; ?>

  <!-- HERO -->
  <section id="hero">
    <div class="hero-isi">
      <p class="label">Barbershop Sejak 2026</p>
      <h1>Your Style<br /><span>Our Signature.</span></h1>
      <p>Potongan rapi, cukur klasik, dan perawatan jenggot oleh barber berpengalaman.</p>
      <a href="booking/booking.php" class="btn">Booking Sekarang</a>
      <a href="layanan/layanan.php" class="btn btn-garis">Lihat Layanan</a>
    </div>
  </section>

  <!-- TENTANG -->
  <section id="tentang" class="section">
    <div class="container dua-kolom">
      <div>
        <p class="label">Tentang Kami</p>
        <h2 class="judul">Lebih dari Sekadar Potong Rambut</h2>
        <br />
        <p>Heaven Cut adalah tempat para pria merawat diri. Kami memadukan teknik barbershop klasik dengan gaya modern di ruangan yang nyaman.</p>
        <p>Setiap pelanggan dilayani tanpa terburu-buru, mulai dari konsultasi gaya sampai finishing dengan handuk hangat.</p>
        <br />
        <a href="booking/booking.php" class="btn">Pesan Kursi</a>
      </div>
      <div>
        <img src="assets/images/potong jenggot.avif" alt="Barber sedang memotong rambut" />
      </div>
    </div>
  </section>

  <!-- LAYANAN -->
  <section id="layanan" class="section gelap">
    <div class="container">
      <div class="tengah">
        <p class="label">Layanan Kami</p>
        <h2 class="judul">Pilih Gayamu</h2>
      </div>
      <div class="grid-3" id="daftar-layanan">
        <?php if (count($layanan) === 0): ?>
          Belum ada layanan.
        <?php endif; ?>
        <?php foreach ($layanan as $l): ?>
        <div class="kartu">
          <h3><?= e($l['nama']) ?></h3>
          <p><?= e($l['deskripsi']) ?></p>
          <span class="harga"><?= formatRupiah($l['harga']) ?></span><span class="durasi"><?= (int)$l['durasi'] ?> menit</span>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="tengah" style="margin-top:30px;">
        <a href="layanan/layanan.php" class="btn btn-garis">Lihat Semua Layanan</a>
      </div>
    </div>
  </section>

  <!-- MODEL CUKURAN -->
  <section id="model" class="section">
    <div class="container">
      <div class="tengah">
        <p class="label">Katalog Gaya</p>
        <h2 class="judul">Model</h2>
      </div>
      <div class="grid-3" id="daftar-model">
        <?php if (count($models) === 0): ?>
          Belum ada model cukuran.
        <?php endif; ?>
        <?php foreach ($models as $m): ?>
        <div class="model-cukur">
          <?php if ($m['foto']): ?>
            <img src="<?= e($m['foto']) ?>" alt="Model <?= e($m['nama']) ?>" />
          <?php else: ?>
            <div class="model-ikon">💈</div>
          <?php endif; ?>
          <h3><?= e($m['nama']) ?></h3>
          <p><?= e($m['deskripsi']) ?></p>
          <a class="model-pilih" href="booking/booking.php?model=<?= urlencode($m['nama']) ?>">Pilih model ini</a>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- DERETAN 6 FOTO MODEL -->
      <style>
        .deret-foto { display:grid; grid-template-columns:repeat(6,1fr); gap:10px; margin-top:30px; }
        .deret-foto a { position:relative; display:block; overflow:hidden; aspect-ratio:1/1; border-bottom:3px solid #c8913b; background:#242427; }
        .deret-foto img { width:100%; height:100%; object-fit:cover; display:block; transition:transform .4s; }
        .deret-foto a:hover img { transform:scale(1.08); }
        .deret-foto span { position:absolute; left:0; right:0; bottom:0; padding:18px 6px 8px; text-align:center; color:#fff; font-family:'Bebas Neue',sans-serif; font-size:18px; letter-spacing:1px; background:linear-gradient(transparent,rgba(0,0,0,.85)); }
        @media (max-width:900px) { .deret-foto { grid-template-columns:repeat(3,1fr); } }
        @media (max-width:520px) { .deret-foto { grid-template-columns:repeat(2,1fr); } }
      </style>
      <div class="deret-foto">
        <?php $n = 0; foreach ($models as $m): if (!$m['foto'] || $n >= 6) continue; $n++; ?>
        <a href="booking/booking.php?model=<?= urlencode($m['nama']) ?>" title="Pilih model <?= e($m['nama']) ?>">
          <img src="<?= e($m['foto']) ?>" alt="Model <?= e($m['nama']) ?>" />
          <span><?= e($m['nama']) ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- BARBER -->
  <section id="barber" class="section">
    <div class="container">
      <div class="tengah">
        <p class="label">Tim Kami</p>
        <h2 class="judul">Barber Profesional</h2>
      </div>
      <div class="grid-3" id="daftar-barber">
        <?php if (count($barbers) === 0): ?>
          Belum ada barber.
        <?php endif; ?>
        <?php foreach ($barbers as $b): ?>
        <div class="barber">
          <?php if ($b['foto']): ?>
            <img src="<?= e($b['foto']) ?>" alt="Barber <?= e($b['nama']) ?>" />
          <?php else: ?>
            <div class="avatar-barber"><?= e(strtoupper(substr($b['nama'], 0, 1))) ?></div>
          <?php endif; ?>
          <h3><?= e($b['nama']) ?></h3>
          <p><?= e($b['spesialisasi']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ANTRIAN -->
  <section id="antrian" class="section gelap">
    <div class="container">

      <div class="tengah">
        <p class="label"><span class="titik-live"></span>LIVE QUEUE</p>
        <h2 class="judul">Antrian Saat Ini</h2>
        <p class="waktu-antrian">
          <span id="antrian-tanggal">Memuat tanggal...</span>
          &middot;
          <span id="antrian-jam">--:--:--</span>
        </p>
        <p style="color:#999;">
          Lihat berapa pelanggan yang sedang menunggu di setiap barber.
        </p>
      </div>

      <!-- TOTAL ANTRIAN -->
      <div class="antrian-total">
        <p>TOTAL ANTRIAN</p>
        <h2 id="totalAntrian">0</h2>
        <span>Pelanggan sedang menunggu</span>
        <div class="total-dilayani"><b id="totalDilayani">0</b> kursi sedang dilayani</div>
      </div>

      <!-- ANTRIAN PER BARBER (diisi otomatis oleh antrian.js dari api/antrian.php) -->
      <div class="grid-3" id="antrian-barber" data-api="api/antrian.php"></div>

    </div>
  </section>

  <!-- GALERI -->
  <section id="galeri" class="section gelap">
    <div class="container">
      <div class="tengah">
        <p class="label">Galeri</p>
        <h2 class="judul">BARBERSHOP</h2>
      </div>
      <div class="galeri">
        <img class="lebar" src="assets/images/abc3.jpg" alt="Interior barbershop" />
        <img src="assets/images/interior barber.jpg" alt="Potongan fade" />
        <img src="assets/images/barber3.jpg" alt="Perawatan jenggot" />
        <img src="assets/images/barbershop tampilan.jpg" alt="Cukur klasik" />
        <img src="assets/images/abc1.jpg" alt="Barber bekerja" />
        <img class="lebar" src="assets/images/barber interior.jpg" alt="Suasana barbershop" />
      </div>
    </div>
  </section>

  <!-- KONTAK -->
  <section id="kontak" class="section">
    <div class="container">
      <div class="tengah">
        <p class="label">Hubungi Kami</p>
        <h2 class="judul">Lokasi dan Jam Buka</h2>
      </div>
      <div class="dua-kolom">
        <div class="kontak-info">
          <p><strong>Alamat</strong>Jl. Paron No. 1, Ngawi, Jawa Timur</p>
          <p><strong>Telepon / WhatsApp</strong>+62 85807235263</p>
          <p><strong>Jam Buka</strong>Setiap hari: 08.00 - 22.00</p>
        </div>
        <form class="form" id="form-kontak" data-api="api/kontak.php">
          <input type="text" id="kontak-nama" placeholder="Nama Anda" required />
          <input type="tel" id="kontak-telepon" placeholder="Nomor Telepon" />
          <textarea id="kontak-pesan" rows="4" placeholder="Pesan Anda..." required></textarea>
          <button type="submit" class="btn">Kirim Pesan</button>
        </form>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <?php include 'includes/footer.php'; ?>

  <script src="assets/js/script.js?v=2"></script>
  <script src="assets/js/waktu.js"></script>
  <script src="assets/js/antrian.js"></script>
  <script src="assets/js/kontak.js"></script>
  <script src="assets/js/jam.js"></script>
</body>
</html>