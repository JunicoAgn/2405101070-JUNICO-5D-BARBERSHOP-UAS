<?php
session_start();
require_once '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

// ===== GET: jam yang sudah dipesan untuk satu barber di satu tanggal =====
if ($method === 'GET' && ($_GET['aksi'] ?? '') === 'jam') {
    $barberId = (int)($_GET['barber_id'] ?? 0);
    $tanggal  = $_GET['tanggal'] ?? '';

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        jawabJson(['jam' => []]);
    }

    // durasi layanan yang sedang dipilih (kalau tidak dikirim, anggap 15 menit)
    $durasiBaru = 15;
    $layananId  = (int)($_GET['layanan_id'] ?? 0);
    if ($layananId) {
        $stmt = $pdo->prepare('SELECT durasi FROM layanan WHERE id = ? LIMIT 1');
        $stmt->execute([$layananId]);
        $durasiBaru = max(15, (int)$stmt->fetchColumn());
    }

    // booking lain milik barber ini beserta durasi layanannya
    $stmt = $pdo->prepare('
        SELECT TIME_FORMAT(b.jam, "%H:%i") AS jam, COALESCE(l.durasi, 30) AS durasi
        FROM bookings b
        LEFT JOIN layanan l ON l.id = b.layanan_id
        WHERE b.barber_id = ?
          AND b.tanggal = ?
          AND b.status IN ("menunggu", "dilayani")
    ');
    $stmt->execute([$barberId, $tanggal]);
    $ada = $stmt->fetchAll();

    // jam mulai yang bentrok: [mulai, mulai + durasiBaru) menimpa booking lain
    $penuh = [];
    for ($m = 8 * 60; $m <= 22 * 60; $m += 15) {
        foreach ($ada as $b) {
            [$h, $mn] = array_map('intval', explode(':', $b['jam']));
            $mulai   = $h * 60 + $mn;
            $selesai = $mulai + max(15, (int)$b['durasi']);
            if ($m < $selesai && $m + $durasiBaru > $mulai) {
                $penuh[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
                break;
            }
        }
    }

    jawabJson(['jam' => $penuh]);
}

// ===== GET: daftar reservasi milik pengunjung ini =====
// yang login: berdasarkan akun. Tamu: berdasarkan booking yang dibuat di sesi ini.
if ($method === 'GET') {
    $userId   = isLoggedIn() ? (int)$_SESSION['user']['id'] : 0;
    $idSesi   = array_map('intval', $_SESSION['booking_ids'] ?? []);
    $idSesi[] = 0; // supaya IN (...) tidak pernah kosong

    $penanda = implode(',', array_fill(0, count($idSesi), '?'));

    $sql = '
        SELECT b.id, b.nama, b.telepon, b.model, b.harga, b.status,
               b.tanggal, TIME_FORMAT(b.jam, "%H:%i") AS jam,
               l.nama AS layanan, br.nama AS barber
        FROM bookings b
        LEFT JOIN layanan l ON b.layanan_id = l.id
        LEFT JOIN barbers br ON b.barber_id = br.id
        WHERE b.status IN ("menunggu", "dilayani")
          AND b.tanggal >= ?
          AND (b.user_id = ? OR b.id IN (' . $penanda . '))
        ORDER BY b.tanggal ASC, b.jam ASC
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_merge([hariIni(), $userId], $idSesi));

    jawabJson(['data' => $stmt->fetchAll()]);
}

// ===== POST =====
if ($method === 'POST') {
    $input = ambilInput();
    $aksi  = $input['aksi'] ?? 'buat';

    // ----- batalkan reservasi -----
    if ($aksi === 'batal') {
        $id     = (int)($input['id'] ?? 0);
        $userId = isLoggedIn() ? (int)$_SESSION['user']['id'] : 0;
        $idSesi = array_map('intval', $_SESSION['booking_ids'] ?? []);

        $stmt = $pdo->prepare('SELECT id, user_id, status FROM bookings WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $b = $stmt->fetch();

        $milikSendiri = $b && (
            ($userId && (int)$b['user_id'] === $userId) ||
            in_array((int)$b['id'], $idSesi, true)
        );

        if (!$milikSendiri) {
            jawabJson(['sukses' => false, 'pesan' => 'Reservasi tidak ditemukan.']);
        }

        // yang sedang dilayani tidak bisa dibatalkan
        if ($b['status'] !== 'menunggu') {
            jawabJson(['sukses' => false, 'pesan' => 'Reservasi ini sudah tidak bisa dibatalkan.']);
        }

        $stmt = $pdo->prepare('UPDATE bookings SET status = "batal" WHERE id = ?');
        $stmt->execute([$id]);

        jawabJson(['sukses' => true]);
    }

    // ----- buat reservasi baru (wajib login) -----
    if (!isLoggedIn()) {
        jawabJson(['sukses' => false, 'pesan' => 'Silakan masuk dulu untuk melakukan booking.']);
    }

    $nama      = trim($input['nama'] ?? '');
    $telepon   = trim($input['telepon'] ?? '');
    $layananId = (int)($input['layanan_id'] ?? 0);
    $barberId  = (int)($input['barber_id'] ?? 0);
    $model     = trim($input['model'] ?? '');
    $tanggal   = trim($input['tanggal'] ?? '');
    $jam       = trim($input['jam'] ?? '');

    if ($nama === '' || $telepon === '') {
        jawabJson(['sukses' => false, 'pesan' => 'Nama dan nomor WhatsApp wajib diisi.']);
    }

    if (!$barberId || $jam === '' || !preg_match('/^\d{2}:\d{2}$/', $jam)) {
        jawabJson(['sukses' => false, 'pesan' => 'Pilih barber dan jam yang tersedia.']);
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || $tanggal < hariIni()) {
        jawabJson(['sukses' => false, 'pesan' => 'Tanggal sudah lewat, pilih tanggal lain.']);
    }

    // jam booking hanya 08:00 - 22:00
    if ($jam < '08:00' || $jam > '22:00' || ((int)substr($jam, 3, 2)) % 15 !== 0) {
        jawabJson(['sukses' => false, 'pesan' => 'Booking hanya bisa jam 08:00 sampai 22:00 (setiap 15 menit).']);
    }

    // jam yang sudah lewat hari ini tidak boleh dipesan
    if ($tanggal === hariIni() && $jam <= date('H:i')) {
        jawabJson(['sukses' => false, 'pesan' => 'Jam itu sudah lewat, pilih jam lain.']);
    }

    // layanan harus ada (harganya disimpan saat booking dibuat)
    $stmt = $pdo->prepare('SELECT id, harga, durasi FROM layanan WHERE id = ? AND aktif = 1 LIMIT 1');
    $stmt->execute([$layananId]);
    $layanan = $stmt->fetch();

    if (!$layanan) {
        jawabJson(['sukses' => false, 'pesan' => 'Layanan tidak ditemukan.']);
    }

    // barber harus aktif
    $stmt = $pdo->prepare('SELECT id FROM barbers WHERE id = ? AND aktif = 1 LIMIT 1');
    $stmt->execute([$barberId]);
    if (!$stmt->fetch()) {
        jawabJson(['sukses' => false, 'pesan' => 'Barber tidak ditemukan.']);
    }

    // cek bentrok: waktu booking ini (jam + durasi layanan) tidak boleh menimpa booking lain
    [$jh, $jm] = array_map('intval', explode(':', $jam));
    $mulaiBaru   = $jh * 60 + $jm;
    $selesaiBaru = $mulaiBaru + max(15, (int)$layanan['durasi']);

    $stmt = $pdo->prepare('
        SELECT TIME_FORMAT(b.jam, "%H:%i") AS jam, COALESCE(l.durasi, 30) AS durasi
        FROM bookings b
        LEFT JOIN layanan l ON l.id = b.layanan_id
        WHERE b.barber_id = ?
          AND b.tanggal = ?
          AND b.status IN ("menunggu", "dilayani")
    ');
    $stmt->execute([$barberId, $tanggal]);

    $bentrok = false;
    foreach ($stmt->fetchAll() as $b) {
        [$h, $mn] = array_map('intval', explode(':', $b['jam']));
        $mulai   = $h * 60 + $mn;
        $selesai = $mulai + max(15, (int)$b['durasi']);
        if ($mulaiBaru < $selesai && $selesaiBaru > $mulai) {
            $bentrok = true;
            break;
        }
    }

    if ($bentrok) {
        jawabJson(['sukses' => false, 'pesan' => 'Jam itu sudah dipesan, pilih jam atau barber lain.']);
    }

    $userId = isLoggedIn() ? (int)$_SESSION['user']['id'] : null;

    $stmt = $pdo->prepare('
        INSERT INTO bookings (user_id, nama, telepon, layanan_id, barber_id, model, harga, tanggal, jam)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $stmt->execute([
        $userId,
        $nama,
        $telepon,
        $layananId,
        $barberId,
        $model !== '' ? $model : null,
        (int)$layanan['harga'],
        $tanggal,
        $jam . ':00',
    ]);

    // ingat booking ini di sesi supaya tamu (belum login) bisa melihat dan membatalkannya
    $_SESSION['booking_ids'][] = (int)$pdo->lastInsertId();

    jawabJson([
        'sukses' => true,
        'pesan'  => 'Booking berhasil! Sampai jumpa, ' . $nama,
    ]);
}

jawabJson(['sukses' => false, 'pesan' => 'Method tidak valid']);