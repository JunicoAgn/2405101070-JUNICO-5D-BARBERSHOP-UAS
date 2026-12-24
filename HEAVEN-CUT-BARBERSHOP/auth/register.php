<?php
session_start();
require_once '../config/db.php';

$base_url = '../';
$halaman  = 'daftar';
$judul    = 'Daftar - Heaven Cut';
$error    = '';
$sukses   = '';

// datang dari halaman booking? tetap diteruskan setelah daftar
$queryKembali = '';
if (($_GET['kembali'] ?? '') === 'booking') {
    $queryKembali = '?kembali=booking';
    if (trim($_GET['model'] ?? '') !== '') {
        $queryKembali .= '&model=' . urlencode(trim($_GET['model']));
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $telepon = rapikanTelepon($_POST['telepon'] ?? '');
    $sandi   = $_POST['sandi'] ?? '';
    $ulangi  = $_POST['ulangi'] ?? '';

    if ($nama === '' || $email === '') {
        $error = 'Nama dan email wajib diisi';
    } elseif ($telepon === '') {
        $error = 'Nomor WhatsApp tidak valid (contoh: 08123456789)';
    } elseif (strlen($sandi) < 6) {
        $error = 'Kata sandi minimal 6 karakter';
    } elseif ($sandi !== $ulangi) {
        $error = 'Kata sandi tidak sama';
    } else {
        // cek email sudah dipakai atau belum
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar';
        } else {
            // sandi disimpan dalam bentuk hash (terenkripsi satu arah)
            $stmt = $pdo->prepare('INSERT INTO users (nama, email, wa, password) VALUES (?, ?, ?, ?)');
            $stmt->execute([$nama, $email, $telepon, password_hash($sandi, PASSWORD_DEFAULT)]);
            $sukses = 'Berhasil daftar! Silakan masuk...';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php include '../includes/head.php'; ?>
  <?php if ($sukses): ?>
  <meta http-equiv="refresh" content="1;url=login.php<?= e($queryKembali) ?>" />
  <?php endif; ?>
</head>
<body>

  <?php include '../includes/navbar.php'; ?>

  <section class="halaman-auth">
    <div class="kotak-auth">
      <h1>Buat Akun</h1>
      <p class="sub">Daftar supaya booking lebih cepat.</p>
      <p id="pesan" class="pesan <?= $error ? 'error' : ($sukses ? 'sukses' : '') ?>"><?= e($error ?: $sukses) ?></p>

      <form class="form" method="POST" action="">
        <input type="text" name="nama" id="nama" placeholder="Nama Lengkap" value="<?= e($_POST['nama'] ?? '') ?>" required />
        <input type="email" name="email" id="email" placeholder="Alamat Email" value="<?= e($_POST['email'] ?? '') ?>" required />
        <input type="tel" name="telepon" id="telepon" placeholder="Nomor WhatsApp (contoh: 08123456789)" inputmode="numeric" value="<?= e($_POST['telepon'] ?? '') ?>" required />
        <input type="password" name="sandi" id="sandi" placeholder="Kata Sandi (min. 6 karakter)" required />
        <input type="password" name="ulangi" id="ulangi" placeholder="Ulangi Kata Sandi" required />
        <button type="submit" class="btn">Daftar</button>
      </form>

      <p class="ganti">Sudah punya akun? <a href="login.php<?= e($queryKembali) ?>">Masuk</a></p>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>

  <script src="../assets/js/script.js?v=2"></script>
  <script src="../assets/js/jam.js"></script>
</body>
</html>