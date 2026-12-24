<?php
session_start();
require_once '../config/db.php';
requireAdmin();

$base_url = '../';
$judul    = 'Dashboard Admin - Heaven Cut';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php include '../includes/head.php'; ?>
</head>
<body>

  <!-- NAVBAR ADMIN -->
  <nav class="scrolled">
    <span class="logo">HEAVEN <span>CUT</span> - ADMIN</span>
    <button class="btn btn-garis" onclick="logoutAdmin()">Keluar</button>
  </nav>

  <div class="header-halaman">
    <p class="label">Panel Admin</p>
    <h1 class="judul">Data Pengunjung</h1>
    <p>Kelola antrian, barber, reservasi, pesan, dan akun dari website.</p>
    <p id="admin-tanggal" class="tanggal-admin"></p>
  </div>

  <section class="section">
    <div class="container">

      <!-- statistik -->
      <div class="statistik">
        <div class="kotak-stat"><strong id="jml-antrian">0</strong><span>Antrian Hari Ini</span></div>
        <div class="kotak-stat"><strong id="jml-barber">0</strong><span>Barber</span></div>
        <div class="kotak-stat"><strong id="jml-booking">0</strong><span>Reservasi</span></div>
        <div class="kotak-stat"><strong id="jml-pesan">0</strong><span>Pesan Masuk</span></div>
        <div class="kotak-stat"><strong id="jml-user">0</strong><span>Akun Terdaftar</span></div>
      </div>

      <!-- tombol tab -->
      <div class="tab">
        <button class="tombol-tab aktif" id="btn-antrian" onclick="bukaTab('antrian')">Antrian</button>
        <button class="tombol-tab" id="btn-barber" onclick="bukaTab('barber')">Barber</button>
        <button class="tombol-tab" id="btn-layanan" onclick="bukaTab('layanan')">Layanan &amp; Harga</button>
        <button class="tombol-tab" id="btn-model" onclick="bukaTab('model')">Model Cukuran</button>
        <button class="tombol-tab" id="btn-booking" onclick="bukaTab('booking')">Reservasi</button>
        <button class="tombol-tab" id="btn-pesan" onclick="bukaTab('pesan')">Pesan Masuk</button>
        <button class="tombol-tab" id="btn-user" onclick="bukaTab('user')">Akun Pengguna</button>
      </div>

      <!-- isi tab -->
      <div class="isi-tab" id="tab-antrian">
        <h2 class="judul-tab">Antrian Hari Ini</h2>

        <form class="form form-walkin" onsubmit="tambahWalkin(event)">
          <input type="text" id="walkin-nama" placeholder="Nama pelanggan (datang langsung)" required />
          <select id="walkin-barber"></select>
          <select id="walkin-layanan"></select>
          <button type="submit" class="btn">Tambah Antrian</button>
        </form>

        <div id="daftar-antrian-admin" class="grid-antrian-admin"></div>
      </div>

      <div class="isi-tab" id="tab-barber" style="display:none">
        <h2 class="judul-tab">Tambah Barber</h2>
        <p id="pesan-barber" class="pesan"></p>
        <form class="form form-barber" id="form-barber" onsubmit="tambahBarber(event)">
          <input type="text" id="barber-nama" placeholder="Nama barber" required />
          <input type="text" id="barber-spesialis" placeholder="Spesialis (contoh: Spesialis Fade)" />
          <label for="barber-foto">Foto (opsional)</label>
          <input type="file" id="barber-foto" accept="image/*" />
          <button type="submit" class="btn">Tambah Barber</button>
        </form>

        <h2 class="judul-tab">Daftar Barber</h2>
        <div id="daftar-barber-admin"></div>
      </div>

      <div class="isi-tab" id="tab-layanan" style="display:none">
        <h2 class="judul-tab">Atur Harga Layanan</h2>
        <p class="catatan-tab">Ubah nama, harga, atau durasi langsung di kolomnya. Perubahan tersimpan otomatis dan langsung tampil di beranda, halaman layanan, dan form booking.</p>
        <p id="pesan-layanan" class="pesan"></p>
        <div id="daftar-layanan-admin"></div>

        <h2 class="judul-tab">Tambah Layanan Baru</h2>
        <form class="form form-barber" id="form-layanan" onsubmit="tambahLayanan(event)">
          <input type="text" id="layanan-nama" placeholder="Nama layanan" required />
          <input type="text" id="layanan-deskripsi" placeholder="Deskripsi singkat" />
          <input type="number" id="layanan-harga" placeholder="Harga (Rp)" min="0" step="1000" required />
          <input type="number" id="layanan-durasi" placeholder="Durasi (menit)" min="5" step="5" required />
          <button type="submit" class="btn">Tambah Layanan</button>
        </form>
      </div>

      <div class="isi-tab" id="tab-model" style="display:none">
        <h2 class="judul-tab">Tambah Model Cukuran</h2>
        <p id="pesan-model" class="pesan"></p>
        <form class="form form-barber" id="form-model" onsubmit="tambahModel(event)">
          <input type="text" id="model-nama" placeholder="Nama model (contoh: Taper Fade)" required />
          <input type="text" id="model-deskripsi" placeholder="Deskripsi singkat" />
          <label for="model-foto">Foto contoh (opsional)</label>
          <input type="file" id="model-foto" accept="image/*" />
          <button type="submit" class="btn">Tambah Model</button>
        </form>

        <h2 class="judul-tab">Daftar Model Cukuran</h2>
        <div id="daftar-model-admin"></div>
      </div>

      <div class="isi-tab" id="tab-booking" style="display:none">
        <div id="tabel-booking"></div>
      </div>

      <div class="isi-tab" id="tab-pesan" style="display:none">
        <div id="tabel-pesan"></div>
      </div>

      <div class="isi-tab" id="tab-user" style="display:none">
        <div id="tabel-user"></div>
      </div>

    </div>
  </section>

  <footer>
    <h3>HEAVEN CUT</h3>
    <p>Panel admin</p>
  </footer>

  <script src="../assets/js/waktu.js"></script>
  <script src="../assets/js/admin.js"></script>
  <script>mulaiDashboard();</script>
</body>
</html>