<?php
session_start();
require_once '../config/db.php';

$base_url = '../';
$halaman  = 'booking';
$judul    = 'Booking - Heaven Cut';

// model yang dipilih dari beranda: booking.php?model=Mullet
$modelDipilih = $_GET['model'] ?? '';

// booking hanya untuk yang sudah login; setelah masuk kembali ke sini
if (!isLoggedIn()) {
    $tujuan = '../auth/login.php?kembali=booking';
    if ($modelDipilih !== '') {
        $tujuan .= '&model=' . urlencode($modelDipilih);
    }
    header('Location: ' . $tujuan);
    exit;
}

$layanan = $pdo->query('SELECT id, nama, harga, durasi FROM layanan WHERE aktif = 1 ORDER BY urutan ASC, id ASC')->fetchAll();
$models  = $pdo->query('SELECT nama FROM model_cukur ORDER BY urutan ASC, id ASC')->fetchAll();
$barbers = $pdo->query('SELECT id, nama, spesialisasi FROM barbers WHERE aktif = 1 ORDER BY id ASC')->fetchAll();

// nama dan telepon terisi otomatis dari akun
$namaUser    = $_SESSION['user']['nama'];
$teleponUser = $_SESSION['user']['wa'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php include '../includes/head.php'; ?>
</head>
<body>

  <?php include '../includes/navbar.php'; ?>

  <div class="header-halaman">
    <p class="label">Reservasi</p>
    <h1 class="judul">Booking Kursi</h1>
    <p>Pilih layanan, barber, dan jam yang cocok untuk Anda.</p>
  </div>

  <section class="section">
    <div class="container grid-2">

      <!-- form -->
      <div class="panel">
        <h2>Form Booking</h2>
        <p id="pesan" class="pesan"></p>

        <form class="form" id="form-booking" data-api="../api/booking.php">
          <input type="text" id="nama" placeholder="Nama Anda" value="<?= e($namaUser) ?>" required />
          <input type="tel" id="telepon" placeholder="Nomor WhatsApp" value="<?= e($teleponUser) ?>" required />

          <label for="layanan">Layanan</label>
          <select id="layanan" required>
            <?php foreach ($layanan as $l): ?>
            <option value="<?= (int)$l['id'] ?>" data-durasi="<?= (int)$l['durasi'] ?>"><?= e($l['nama']) ?> - <?= formatRupiah($l['harga']) ?> (<?= (int)$l['durasi'] ?> menit)</option>
            <?php endforeach; ?>
          </select>

          <label for="model">Model Cukuran</label>
          <select id="model">
            <option value="">Belum tahu / konsultasi dulu</option>
            <?php foreach ($models as $m): ?>
            <option value="<?= e($m['nama']) ?>" <?= $m['nama'] === $modelDipilih ? 'selected' : '' ?>><?= e($m['nama']) ?></option>
            <?php endforeach; ?>
          </select>

          <label for="barber">Barber</label>
          <select id="barber" required>
            <?php foreach ($barbers as $b): ?>
            <option value="<?= (int)$b['id'] ?>"><?= e($b['nama']) ?> - <?= e($b['spesialisasi']) ?></option>
            <?php endforeach; ?>
          </select>

          <div class="baris">
            <div>
              <label for="tanggal">Tanggal</label>
              <input type="date" id="tanggal" required />
            </div>
            <div>
              <label for="jam">Jam</label>
              <select id="jam" required></select>
            </div>
          </div>

          <button type="submit" class="btn">Pesan Sekarang</button>
        </form>
      </div>

      <!-- daftar -->
      <div class="panel">
        <h2>Reservasi Anda</h2>
        <div id="daftar-booking"></div>
      </div>

    </div>
  </section>

  <?php include '../includes/footer.php'; ?>

  <script src="../assets/js/script.js?v=2"></script>
  <script src="../assets/js/waktu.js"></script>
  <script src="../assets/js/booking.js?v=5"></script>
  <script src="../assets/js/jam.js"></script>
</body>
</html>