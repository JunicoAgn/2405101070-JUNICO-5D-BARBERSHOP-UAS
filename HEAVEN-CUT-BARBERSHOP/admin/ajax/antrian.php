<?php
session_start();
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jawabJson(['sukses' => false, 'pesan' => 'Method tidak valid']);
}

$input = ambilInput();
$aksi  = $input['aksi'] ?? '';
$hari  = hariIni();

// ----- ambil antrian berikutnya milik satu barber -----
if ($aksi === 'ambil') {
    $barberId = (int)($input['barber_id'] ?? 0);

    $stmt = $pdo->prepare('
        SELECT id FROM bookings
        WHERE barber_id = ? AND tanggal = ? AND status = "dilayani"
        LIMIT 1
    ');
    $stmt->execute([$barberId, $hari]);

    if ($stmt->fetch()) {
        jawabJson(['sukses' => false, 'pesan' => 'Selesaikan dulu pelanggan yang sedang dilayani.']);
    }

    $stmt = $pdo->prepare('
        SELECT id FROM bookings
        WHERE barber_id = ? AND tanggal = ? AND status = "menunggu"
        ORDER BY jam ASC, id ASC
        LIMIT 1
    ');
    $stmt->execute([$barberId, $hari]);
    $berikut = $stmt->fetch();

    if (!$berikut) {
        jawabJson(['sukses' => false, 'pesan' => 'Tidak ada antrian untuk barber ini hari ini.']);
    }

    $stmt = $pdo->prepare('UPDATE bookings SET status = "dilayani" WHERE id = ?');
    $stmt->execute([$berikut['id']]);

    jawabJson(['sukses' => true]);
}

// ----- selesaikan pelanggan yang sedang dilayani -----
if ($aksi === 'selesai') {
    $id = (int)($input['id'] ?? 0);

    $stmt = $pdo->prepare('UPDATE bookings SET status = "selesai" WHERE id = ?');
    $stmt->execute([$id]);

    jawabJson(['sukses' => true]);
}

// ----- pelanggan datang langsung (tanpa booking) -----
if ($aksi === 'walkin') {
    $nama      = trim($input['nama'] ?? '');
    $barberId  = (int)($input['barber_id'] ?? 0);
    $layananId = (int)($input['layanan_id'] ?? 0);

    if ($nama === '' || !$barberId) {
        jawabJson(['sukses' => false, 'pesan' => 'Isi nama pelanggan dan pilih barber dulu.']);
    }

    $stmt = $pdo->prepare('SELECT harga FROM layanan WHERE id = ? LIMIT 1');
    $stmt->execute([$layananId]);
    $layanan = $stmt->fetch();

    $stmt = $pdo->prepare('
        INSERT INTO bookings (nama, telepon, layanan_id, barber_id, harga, walkin, tanggal, jam, status)
        VALUES (?, "-", ?, ?, ?, 1, ?, ?, "menunggu")
    ');
    $stmt->execute([
        $nama,
        $layananId ?: null,
        $barberId,
        $layanan ? (int)$layanan['harga'] : 0,
        $hari,
        date('H:i:s'),
    ]);

    jawabJson(['sukses' => true]);
}

jawabJson(['sukses' => false, 'pesan' => 'Aksi tidak dikenal']);
