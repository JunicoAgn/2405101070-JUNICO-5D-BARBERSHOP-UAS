<?php
session_start();
require_once '../../config/db.php';
requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sukses' => false, 'pesan' => 'Method tidak valid']);
    exit;
}

$input = ambilInput();
$id    = (int)($input['id'] ?? 0);
if (!$id) {
    echo json_encode(['sukses' => false, 'pesan' => 'ID tidak valid']);
    exit;
}

$stmt = $pdo->prepare('DELETE FROM bookings WHERE id = ?');
$stmt->execute([$id]);
echo json_encode(['sukses' => $stmt->rowCount() > 0]);
