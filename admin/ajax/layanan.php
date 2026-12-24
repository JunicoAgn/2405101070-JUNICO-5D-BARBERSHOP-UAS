<?php
session_start();
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jawabJson(['sukses' => false, 'pesan' => 'Method tidak valid']);
}

$input = ambilInput();
$aksi  = $input['aksi'] ?? '';

// ----- tambah layanan baru -----
if ($aksi === 'tambah') {
    $nama      = trim($input['nama'] ?? '');
    $deskripsi = trim($input['deskripsi'] ?? '');
    $harga     = (int)($input['harga'] ?? 0);
    $durasi    = (int)($input['durasi'] ?? 0);

    if ($nama === '') {
        jawabJson(['sukses' => false, 'pesan' => 'Nama layanan wajib diisi.']);
    }

    $stmt = $pdo->prepare('SELECT id FROM layanan WHERE LOWER(nama) = LOWER(?) AND aktif = 1 LIMIT 1');
    $stmt->execute([$nama]);
    if ($stmt->fetch()) {
        jawabJson(['sukses' => false, 'pesan' => 'Nama layanan sudah ada.']);
    }

    // urutan paling akhir
    $urutan = (int)$pdo->query('SELECT COALESCE(MAX(urutan), 0) + 1 FROM layanan')->fetchColumn();

    $stmt = $pdo->prepare('
        INSERT INTO layanan (nama, harga, durasi, deskripsi, urutan)
        VALUES (?, ?, ?, ?, ?)
    ');
    $stmt->execute([
        $nama,
        max(0, $harga),
        $durasi > 0 ? $durasi : 30,
        $deskripsi,
        $urutan,
    ]);

    jawabJson(['sukses' => true, 'pesan' => 'Layanan ' . $nama . ' ditambahkan.']);
}

// ----- ubah satu kolom layanan (tersimpan otomatis dari dashboard) -----
if ($aksi === 'ubah') {
    $id = (int)($input['id'] ?? 0);

    if (isset($input['nama'])) {
        $nama = trim($input['nama']);
        if ($nama === '') {
            jawabJson(['sukses' => false, 'pesan' => 'Nama layanan tidak boleh kosong.']);
        }
        $stmt = $pdo->prepare('UPDATE layanan SET nama = ? WHERE id = ?');
        $stmt->execute([$nama, $id]);
    }

    if (isset($input['harga'])) {
        $harga = (int)$input['harga'];
        if ($harga < 0) {
            jawabJson(['sukses' => false, 'pesan' => 'Harga tidak valid.']);
        }
        $stmt = $pdo->prepare('UPDATE layanan SET harga = ? WHERE id = ?');
        $stmt->execute([$harga, $id]);
    }

    if (isset($input['durasi'])) {
        $durasi = (int)$input['durasi'];
        if ($durasi < 5) {
            jawabJson(['sukses' => false, 'pesan' => 'Durasi minimal 5 menit.']);
        }
        $stmt = $pdo->prepare('UPDATE layanan SET durasi = ? WHERE id = ?');
        $stmt->execute([$durasi, $id]);
    }

    jawabJson(['sukses' => true, 'pesan' => 'Perubahan tersimpan.']);
}

// ----- hapus layanan (dinonaktifkan, riwayat reservasi tetap aman) -----
if ($aksi === 'hapus') {
    $id = (int)($input['id'] ?? 0);

    $stmt = $pdo->prepare('UPDATE layanan SET aktif = 0 WHERE id = ?');
    $stmt->execute([$id]);

    jawabJson(['sukses' => true]);
}

jawabJson(['sukses' => false, 'pesan' => 'Aksi tidak dikenal']);