<?php
session_start();
require_once '../config/db.php';

$base_url = '../';
$halaman  = 'lupa';
$judul    = 'Lupa Kata Sandi - Heaven Cut';
$error    = '';

// Nomor WhatsApp admin (format 62 tanpa + atau 0 di depan)
$waAdmin = '6285807235263';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email   = trim($_POST['email'] ?? '');
    $telepon = rapikanTelepon($_POST['telepon'] ?? '');

    if ($email === '' || $telepon === '') {
        $error = 'Email dan nomor WhatsApp wajib diisi (contoh: 08123456789)';
    } else {
        $pesanWa = "Halo Admin Heaven Cut, saya lupa kata sandi akun saya.\n"
                 . "Email: " . $email . "\n"
                 . "No. WhatsApp: " . $telepon . "\n"
                 . "Mohon bantuannya untuk reset kata sandi.";

        header('Location: https://wa.me/' . $waAdmin . '?text=' . urlencode($pesanWa));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?php include '../includes/head.php'; ?>
</head>
<body>

  <?php include '../includes/navbar.php'; ?>

  <section class="halaman-auth">
    <div class="kotak-auth">
      <h1>Lupa Sandi</h1>
      <p class="sub">Masukkan email dan nomor WhatsApp akunmu untuk menghubungi Admin.</p>

      <?php if ($error): ?>
        <p id="pesan" class="pesan error"><?= e($error) ?></p>
      <?php endif; ?>

      <form class="form" method="POST" action="">
        <input type="email" name="email" id="email" placeholder="Alamat Email Akun" value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email" required />
        <input type="tel" name="telepon" id="telepon" placeholder="Nomor WhatsApp (contoh: 08123456789)" inputmode="numeric" value="<?= e($_POST['telepon'] ?? '') ?>" required />
        <button type="submit" class="btn">Lanjut ke WhatsApp</button>
      </form>

      <p class="ganti"><a href="login.php">&larr; Kembali ke Masuk</a></p>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>

  <script src="../assets/js/script.js?v=2"></script>
  <script src="../assets/js/jam.js"></script>
</body>
</html>