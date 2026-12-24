<?php
session_start();
require_once '../config/db.php';

function cekSandi(string $input, string $tersimpan, ?string &$hashBaru = null): bool {
    $hashBaru = null;

    if (preg_match('/^\$(2y|2a|2b|argon2i|argon2id)\$/', $tersimpan)) {
        if (!password_verify($input, $tersimpan)) {
            return false;
        }
        if (password_needs_rehash($tersimpan, PASSWORD_DEFAULT)) {
            $hashBaru = password_hash($input, PASSWORD_DEFAULT);
        }
        return true;
    }

    // sandi lama (belum di-hash)
    if (hash_equals($tersimpan, $input)) {
        $hashBaru = password_hash($input, PASSWORD_DEFAULT);
        return true;
    }
    return false;
}

$base_url = '../';
$halaman  = 'login';
$judul    = 'Masuk - Heaven Cut';
$error    = '';

// satu form untuk pelanggan dan admin; peran dipilih di dalam form
$peran = $_POST['peran'] ?? ($_GET['tipe'] ?? 'user');
$peran = ($peran === 'admin') ? 'admin' : 'user';
$tipe  = 'user';

// datang dari halaman booking? setelah masuk, kembali ke booking
$kembali      = (($_POST['kembali'] ?? $_GET['kembali'] ?? '') === 'booking');
$modelKembali = trim($_POST['model'] ?? $_GET['model'] ?? '');
$infoMasuk    = '';
$resetBerhasil = (($_GET['reset'] ?? '') === '1' && $_SERVER['REQUEST_METHOD'] !== 'POST');
if ($resetBerhasil) {
    $infoMasuk = 'Kata sandi berhasil diubah. Silakan masuk.';
} elseif ($kembali && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $infoMasuk = 'Silakan masuk dulu untuk melakukan booking.';
}
$queryKembali = $kembali
    ? '?kembali=booking' . ($modelKembali !== '' ? '&model=' . urlencode($modelKembali) : '')
    : '';

// admin yang sudah login langsung ke dashboard
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isAdminLoggedIn() && $peran === 'admin') {
    header('Location: ../admin/dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // satu form untuk admin dan pelanggan, sesuai pilihan "Masuk sebagai"
    $akun  = trim($_POST['akun'] ?? '');
    $sandi = $_POST['sandi'] ?? '';

    if ($peran === 'admin') {
        // ----- masuk sebagai admin (username) -----
        $stmt = $pdo->prepare('SELECT * FROM admin WHERE username = ? LIMIT 1');
        $stmt->execute([$akun]);
        $admin = $stmt->fetch();

        if ($admin && cekSandi($sandi, (string)$admin['password'], $hashBaru)) {
            if ($hashBaru) {
                $pdo->prepare('UPDATE admin SET password = ? WHERE id = ?')->execute([$hashBaru, $admin['id']]);
            }
            $_SESSION['admin'] = [
                'id'       => $admin['id'],
                'username' => $admin['username'],
            ];
            header('Location: ../admin/dashboard.php');
            exit;
        }

        $error = 'Username atau password salah';

    } else {
        // ----- masuk sebagai pelanggan (email) -----
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$akun]);
        $user = $stmt->fetch();

        if ($user && cekSandi($sandi, (string)$user['password'], $hashBaru)) {
            if ($hashBaru) {
                $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([$hashBaru, $user['id']]);
            }
            $_SESSION['user'] = [
                'id'    => $user['id'],
                'nama'  => $user['nama'],
                'email' => $user['email'],
                'wa'    => $user['wa'],
            ];
            if ($kembali) {
                header('Location: ../booking/booking.php' . ($modelKembali !== '' ? '?model=' . urlencode($modelKembali) : ''));
            } else {
                header('Location: ../index.php');
            }
            exit;
        }

        $error = 'Email atau kata sandi salah';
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


  <style>
    .pilih-peran { display:grid; grid-template-columns:1fr 1fr; gap:0; border:1px solid #2e2e32; }
    .pilih-peran label { margin:0; cursor:pointer; }
    .pilih-peran input { position:absolute; opacity:0; pointer-events:none; }
    .pilih-peran span { display:block; text-align:center; padding:11px 8px; color:#aaa; font-size:14px; letter-spacing:1px; text-transform:uppercase; transition:.2s; }
    .pilih-peran input:checked + span { background:#c8913b; color:#111; font-weight:600; }
    .pilih-peran input:focus-visible + span { outline:2px solid #c8913b; outline-offset:-2px; }
    .panel-masuk [hidden] { display:none !important; }
  </style>

  <section class="halaman-auth auth-masuk">
    <div class="kotak-masuk" id="kotak-masuk" data-tipe="<?= $tipe ?>">

      <!-- sisi foto -->
      <aside class="masuk-foto">
        <div class="foto-lapis foto-user"  style="background-image:url('../assets/images/interior.avif')"></div>
        <div class="foto-lapis foto-admin" style="background-image:url('../assets/images/alat.avif')"></div>

        <div class="masuk-foto-isi isi-user">
          <span class="label">Heaven Cut Barbershop</span>
          <h2>Tampil rapi,<br />mulai dari <span>sini.</span></h2>
          <ul class="masuk-poin">
            <li>Booking jadwal tanpa antri</li>
            <li>Pantau antrian secara langsung</li>
            <li>Pilih barber favoritmu</li>
          </ul>
        </div>

        <div class="masuk-foto-isi isi-admin">
          <span class="label">Panel Pengelola</span>
          <h2>Kelola semuanya,<br />dalam <span>satu tempat.</span></h2>
          <ul class="masuk-poin">
            <li>Atur booking dan antrian</li>
            <li>Kelola barber, model, dan layanan</li>
            <li>Baca pesan dari pelanggan</li>
          </ul>
        </div>
      </aside>

      <!-- sisi form -->
      <div class="masuk-form">

        <div class="panel-tumpuk">

        <div class="panel-masuk" id="panel-masuk">
          <span class="label">Selamat datang kembali</span>
          <h1>Masuk</h1>
          <p class="sub">Pilih masuk sebagai pelanggan atau admin.</p>
          <p class="pesan <?= $error ? 'error' : ($infoMasuk ? ($resetBerhasil ? 'sukses' : 'info') : '') ?>"><?= e($error ?: $infoMasuk) ?></p>

          <form class="form" method="POST" action="">
            <?php if ($kembali): ?>
            <input type="hidden" name="kembali" value="booking" />
            <input type="hidden" name="model" value="<?= e($modelKembali) ?>" />
            <?php endif; ?>
            <div class="field">
              <label>Masuk sebagai</label>
              <div class="pilih-peran">
                <label><input type="radio" name="peran" value="user" <?= $peran === 'user' ? 'checked' : '' ?> /> <span>Pelanggan</span></label>
                <label><input type="radio" name="peran" value="admin" <?= $peran === 'admin' ? 'checked' : '' ?> /> <span>Admin</span></label>
              </div>
            </div>
            <div class="field">
              <label for="akun" id="label-akun"><?= $peran === 'admin' ? 'Username' : 'Email' ?></label>
              <input type="<?= $peran === 'admin' ? 'text' : 'email' ?>" name="akun" id="akun" placeholder="<?= $peran === 'admin' ? 'Username admin' : 'nama@email.com' ?>" value="<?= e($_POST['akun'] ?? '') ?>" autocomplete="username" required />
            </div>
            <div class="field">
              <label for="sandi">Kata Sandi</label>
              <div class="input-sandi">
                <input type="password" name="sandi" id="sandi" placeholder="Kata sandi" autocomplete="current-password" required />
                <button type="button" class="lihat-sandi" data-target="sandi" aria-label="Tampilkan kata sandi">Lihat</button>
              </div>
              <a href="lupasandi.php" class="lupa-link" id="lupa-user" <?= $peran === 'admin' ? 'hidden' : '' ?>>Lupa kata sandi?</a>
              <span class="lupa-link lupa-info" id="lupa-admin" <?= $peran === 'admin' ? '' : 'hidden' ?>>Lupa password? Hubungi pemilik.</span>
            </div>
            <button type="submit" class="btn">Masuk</button>
          </form>

          <p class="ganti" id="ganti-user" <?= $peran === 'admin' ? 'hidden' : '' ?>>Belum punya akun? <a href="register.php<?= e($queryKembali) ?>">Daftar</a></p>
          <p class="ganti" id="ganti-admin" <?= $peran === 'admin' ? '' : 'hidden' ?>><a href="../index.php">Kembali ke halaman utama</a></p>
        </div>

        </div><!-- /panel-tumpuk -->

      </div>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>

  <script src="../assets/js/script.js?v=2"></script>
  <script src="../assets/js/jam.js"></script>
  <script>
    (function () {
      var teks = {
        user:  { akun: 'Email',    hint: 'nama@email.com', tipeInput: 'email' },
        admin: { akun: 'Username', hint: 'Username admin', tipeInput: 'text'  }
      };
      var akun = document.getElementById('akun');

      function peran(nilai) {
        var t = teks[nilai];
        document.getElementById('label-akun').textContent = t.akun;
        akun.type = t.tipeInput;
        akun.placeholder = t.hint;
        document.getElementById('lupa-user').hidden   = nilai !== 'user';
        document.getElementById('lupa-admin').hidden  = nilai !== 'admin';
        document.getElementById('ganti-user').hidden  = nilai !== 'user';
        document.getElementById('ganti-admin').hidden = nilai !== 'admin';
      }

      document.querySelectorAll('input[name=peran]').forEach(function (r) {
        r.addEventListener('change', function () {
          akun.value = '';
          document.getElementById('sandi').value = '';
          var pesan = document.querySelector('.panel-masuk .pesan');
          if (pesan) { pesan.textContent = ''; pesan.className = 'pesan'; }
          peran(r.value);
        });
      });

      // tombol lihat / sembunyikan kata sandi
      document.querySelectorAll('.lihat-sandi').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
          var input  = document.getElementById(tombol.getAttribute('data-target'));
          var tampil = input.type === 'password';
          input.type = tampil ? 'text' : 'password';
          tombol.textContent = tampil ? 'Sembunyi' : 'Lihat';
          tombol.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
      });
    })();
  </script>
</body>
</html>