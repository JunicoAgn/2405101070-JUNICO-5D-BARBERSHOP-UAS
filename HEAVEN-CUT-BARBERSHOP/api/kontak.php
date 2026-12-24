<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sukses' => false, 'pesan' => 'Method tidak valid']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_POST;

$nama    = trim($input['nama'] ?? '');
$telepon = trim($input['telepon'] ?? '');
$pesan   = trim($input['pesan'] ?? '');

if (empty($nama) || empty($pesan)) {
    echo json_encode(['sukses' => false, 'pesan' => 'Nama dan pesan wajib diisi']);
    exit;
}

$stmt = $pdo->prepare('INSERT INTO pesan_kontak (nama, telepon, pesan) VALUES (?, ?, ?)');
$stmt->execute([$nama, $telepon, $pesan]);

echo json_encode(['sukses' => true, 'pesan' => 'Pesan berhasil dikirim! Kami akan segera menghubungi Anda.']);
