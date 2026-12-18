<?php
session_start();
require_once '../config/db.php';

$base_url = '../';
$halaman  = 'layanan';
$judul    = 'Layanan - Heaven Cut';

$layanan = $pdo->query('SELECT * FROM layanan WHERE aktif = 1 ORDER BY urutan ASC, id ASC')->fetchAll();
$models  = $pdo->query('SELECT * FROM model_cukur ORDER BY urutan ASC, id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php include '../includes/head.php'; ?>
</head>
<body>

  <?php include '../includes/navbar.php'; ?>

  <div class="header-halaman">
    <p class="label">Daftar Harga</p>
    <h1 class="judul">Layanan Kami</h1>
    <p>Semua harga sudah termasuk konsultasi gaya dan finishing.</p>
  </div>

  <section class="section">
    <div class="container">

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


      <div class="tengah" style="margin-top:50px;">
        <p class="label">Katalog Gaya</p>
        <h2 class="judul">Model</h2>
      </div>

      <div class="grid-3" id="daftar-model" style="margin-top:20px;">
        <?php if (count($models) === 0): ?>
          Belum ada model cukuran.
        <?php endif; ?>
        <?php foreach ($models as $m): ?>
        <div class="model-cukur">
          <?php if ($m['foto']): ?>
            <img src="../<?= e($m['foto']) ?>" alt="Model <?= e($m['nama']) ?>" />
          <?php else: ?>
            <div class="model-ikon">💈</div>
          <?php endif; ?>
          <h3><?= e($m['nama']) ?></h3>
          <p><?= e($m['deskripsi']) ?></p>
          <a class="model-pilih" href="../booking/booking.php?model=<?= urlencode($m['nama']) ?>">Pilih model ini</a>
        </div>
        <?php endforeach; ?>
      </div>

      <br /><br />
      <div class="tengah">
        <a href="../booking/booking.php" class="btn">Booking Sekarang</a>
      </div>

    </div>
  </section>

  <?php include '../includes/footer.php'; ?>

  <script src="../assets/js/script.js?v=2"></script>
  <script src="../assets/js/jam.js"></script>
</body>
</html>