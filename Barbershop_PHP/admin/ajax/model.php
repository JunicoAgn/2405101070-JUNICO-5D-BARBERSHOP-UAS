<?php
session_start();
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jawabJson(['sukses' => false, 'pesan' => 'Method tidak valid']);
}

$input = ambilInput();
$aksi  = $input['aksi'] ?? '';

// ----- tambah model cukuran -----
if ($aksi === 'tambah') {
    $nama      = trim($input['nama'] ?? '');
    $deskripsi = trim($input['deskripsi'] ?? '');

    if ($nama === '') {
        jawabJson(['sukses' => false, 'pesan' => 'Nama model wajib diisi.']);
    }

    $stmt = $pdo->prepare('SELECT id FROM model_cukur WHERE LOWER(nama) = LOWER(?) LIMIT 1');
    $stmt->execute([$nama]);
    if ($stmt->fetch()) {
        jawabJson(['sukses' => false, 'pesan' => 'Nama model sudah ada.']);
    }

    $foto   = simpanFoto('foto', 'model');
    $urutan = (int)$pdo->query('SELECT COALESCE(MAX(urutan), 0) + 1 FROM model_cukur')->fetchColumn();

    $stmt = $pdo->prepare('INSERT INTO model_cukur (nama, deskripsi, foto, urutan) VALUES (?, ?, ?, ?)');
    $stmt->execute([$nama, $deskripsi, $foto !== '' ? $foto : null, $urutan]);

    jawabJson(['sukses' => true, 'pesan' => 'Model ' . $nama . ' ditambahkan.']);
}

// ----- hapus model cukuran -----
if ($aksi === 'hapus') {
    $id = (int)($input['id'] ?? 0);

    $stmt = $pdo->prepare('DELETE FROM model_cukur WHERE id = ?');
    $stmt->execute([$id]);

    jawabJson(['sukses' => true]);
}

jawabJson(['sukses' => false, 'pesan' => 'Aksi tidak dikenal']);
