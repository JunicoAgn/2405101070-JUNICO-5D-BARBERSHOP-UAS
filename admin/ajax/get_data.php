<?php
session_start();
require_once '../../config/db.php';
requireAdmin();

$hari = hariIni();

// barber aktif
$barber = $pdo->query('SELECT id, nama, spesialisasi, foto FROM barbers WHERE aktif = 1 ORDER BY id ASC')->fetchAll();

// semua barber (aktif dan tidak aktif) untuk daftar di tab Barber
$barberSemua = $pdo->query('SELECT id, nama, spesialisasi, foto, aktif FROM barbers ORDER BY id ASC')->fetchAll();

// layanan aktif
$layanan = $pdo->query('
    SELECT id, nama, harga, durasi, deskripsi
    FROM layanan
    WHERE aktif = 1
    ORDER BY urutan ASC, id ASC
')->fetchAll();

// model cukuran
$model = $pdo->query('SELECT id, nama, deskripsi, foto FROM model_cukur ORDER BY urutan ASC, id ASC')->fetchAll();

// semua reservasi (terbaru di atas)
$booking = $pdo->query('
    SELECT b.id, b.nama, b.telepon, b.model, b.harga, b.walkin, b.status, b.barber_id,
           b.tanggal, TIME_FORMAT(b.jam, "%H:%i") AS jam,
           l.nama AS layanan, br.nama AS barber
    FROM bookings b
    LEFT JOIN layanan l ON b.layanan_id = l.id
    LEFT JOIN barbers br ON b.barber_id = br.id
    ORDER BY b.tanggal DESC, b.jam DESC, b.id DESC
')->fetchAll();

// pesan dari form kontak
$pesan = $pdo->query('
    SELECT id, nama, telepon, pesan, DATE_FORMAT(created_at, "%d/%m/%Y %H:%i") AS waktu
    FROM pesan_kontak
    ORDER BY created_at DESC, id DESC
')->fetchAll();

// akun pelanggan (password tidak ikut dikirim)
$user = $pdo->query('SELECT id, nama, email, wa FROM users ORDER BY created_at DESC, id DESC')->fetchAll();

jawabJson([
    'hari_ini' => $hari,
    'barber'   => $barber,
    'barber_semua' => $barberSemua,
    'layanan'  => $layanan,
    'model'    => $model,
    'booking'  => $booking,
    'pesan'    => $pesan,
    'user'     => $user,
]);