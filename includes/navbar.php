<?php
if (!isset($base_url)) $base_url = '';
if (!isset($halaman))  $halaman  = '';

$kelasNav = ($halaman === 'beranda') ? '' : 'scrolled';
$awalan   = ($halaman === 'beranda') ? '' : $base_url . 'index.php';
?>
<nav id="navbar" class="<?= $kelasNav ?>">
  <?php if ($halaman === 'beranda'): ?>
  <a href="index.php" class="logo">Heaven <span>Cut</span></a>
  <?php else: ?>
  <a href="<?= $base_url ?>index.php" class="logo">HEAVEN <span>CUT</span></a>
  <?php endif; ?>
  <button
    class="hamburger"
    id="hamburger"
    type="button"
    aria-label="Buka menu"
    aria-expanded="false"
    aria-controls="menu-utama"
  >
    <span class="garis"></span>
    <span class="garis"></span>
    <span class="garis"></span>
  </button>
  <ul class="menu" id="menu-utama">
    <li><a href="<?= $awalan ?>#tentang">Tentang</a></li>
    <li><a href="<?= $base_url ?>layanan/layanan.php">Layanan</a></li>
    <?php if ($halaman === 'beranda'): ?>
    <li><a href="#model">Model</a></li>
    <?php endif; ?>
    <li><a href="<?= $awalan ?>#barber">Barber</a></li>
    <li><a href="<?= $awalan ?>#galeri">Galeri</a></li>
    <li><a href="<?= $awalan ?>#kontak">Kontak</a></li>
    <li><a href="<?= $awalan ?>#antrian">Antrian</a></li>
    <?php if (isLoggedIn()): ?>
    <li><a href="<?= $base_url ?>auth/logout.php" id="link-masuk">Keluar (<?= e($_SESSION['user']['nama']) ?>)</a></li>
    <?php else: ?>
    <li><a href="<?= $base_url ?>auth/login.php" id="link-masuk">Masuk</a></li>
    <?php endif; ?>
    <li><a href="<?= $base_url ?>booking/booking.php" class="tombol-booking">Booking</a></li>
  </ul>
</nav>
