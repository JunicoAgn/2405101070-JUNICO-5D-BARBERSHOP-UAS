<?php
require_once '../config/db.php';

header('Content-Type: application/json');

$stmt = $pdo->query('
    SELECT id, nama, harga, durasi, deskripsi
    FROM layanan
    WHERE aktif = 1
    ORDER BY urutan ASC, id ASC
');

echo json_encode(array_map(fn($l) => [
    'id'        => (int)$l['id'],
    'nama'      => $l['nama'],
    'harga'     => (int)$l['harga'],
    'durasi'    => (int)$l['durasi'],
    'deskripsi' => $l['deskripsi'],
], $stmt->fetchAll()));