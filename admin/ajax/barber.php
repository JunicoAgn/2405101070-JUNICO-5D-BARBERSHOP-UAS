<?php
session_start();
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jawabJson(['sukses' => false, 'pesan' => 'Method tidak valid']);
}

$input = ambilInput();
$aksi  = $input['aksi'] ?? '';

// ----- tambah barber -----
if ($aksi === 'tambah') {
    $nama      = trim($input['nama'] ?? '');
    $spesialis = trim($input['spesialis'] ?? '');

    if ($nama === '') {
        jawabJson(['sukses' => false, 'pesan' => 'Nama barber wajib diisi.']);
    }

    // nama tidak boleh kembar (di antara barber yang aktif)
    $stmt = $pdo->prepare('SELECT id FROM barbers WHERE LOWER(nama) = LOWER(?) AND aktif = 1 LIMIT 1');
    $stmt->execute([$nama]);
    if ($stmt->fetch()) {
        jawabJson(['sukses' => false, 'pesan' => 'Nama barber sudah ada.']);
    }

    $foto = simpanFoto('foto', 'barber');

    $stmt = $pdo->prepare('INSERT INTO barbers (nama, spesialisasi, foto) VALUES (?, ?, ?)');
    $stmt->execute([
        $nama,
        $spesialis !== '' ? $spesialis : 'Barber',
        $foto !== '' ? $foto : null,
    ]);

    jawabJson(['sukses' => true, 'pesan' => 'Barber ' . $nama . ' ditambahkan.']);
}

// ----- hapus barber permanen (dihapus dari database) -----
// reservasi lama tetap ada, hanya kolom barbernya jadi kosong
if ($aksi === 'hapus_permanen') {
    $id = (int)($input['id'] ?? 0);

    $stmt = $pdo->prepare('SELECT nama, foto FROM barbers WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $barber = $stmt->fetch();
    if (!$barber) {
        jawabJson(['sukses' => false, 'pesan' => 'Barber tidak ditemukan.']);
    }

    // lepaskan dulu dari reservasi supaya aman di semua pengaturan database
    $pdo->prepare('UPDATE bookings SET barber_id = NULL WHERE barber_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM barbers WHERE id = ?')->execute([$id]);

    // hapus foto yang pernah diupload (foto bawaan di assets/ tidak disentuh)
    if (!empty($barber['foto']) && strpos($barber['foto'], 'uploads/barber/') === 0) {
        $berkas = __DIR__ . '/../../' . $barber['foto'];
        if (is_file($berkas)) {
            @unlink($berkas);
        }
    }

    jawabJson(['sukses' => true, 'pesan' => 'Barber ' . $barber['nama'] . ' dihapus.']);
}

// ----- hapus barber (hanya dinonaktifkan) -----
// hanya dinonaktifkan, supaya riwayat reservasi lama tetap punya nama barber
if ($aksi === 'hapus') {
    $id = (int)($input['id'] ?? 0);

    $stmt = $pdo->prepare('UPDATE barbers SET aktif = 0 WHERE id = ?');
    $stmt->execute([$id]);

    jawabJson(['sukses' => true]);
}

// ----- ubah status barber: aktif / tidak aktif -----
if ($aksi === 'status') {
    $id    = (int)($input['id'] ?? 0);
    $aktif = (int)($input['aktif'] ?? 0) === 1 ? 1 : 0;

    $stmt = $pdo->prepare('SELECT nama FROM barbers WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $barber = $stmt->fetch();
    if (!$barber) {
        jawabJson(['sukses' => false, 'pesan' => 'Barber tidak ditemukan.']);
    }

    // jangan sampai ada dua barber aktif dengan nama sama
    if ($aktif === 1) {
        $stmt = $pdo->prepare('SELECT id FROM barbers WHERE LOWER(nama) = LOWER(?) AND aktif = 1 AND id <> ? LIMIT 1');
        $stmt->execute([$barber['nama'], $id]);
        if ($stmt->fetch()) {
            jawabJson(['sukses' => false, 'pesan' => 'Sudah ada barber aktif dengan nama ' . $barber['nama'] . '.']);
        }
    }

    $stmt = $pdo->prepare('UPDATE barbers SET aktif = ? WHERE id = ?');
    $stmt->execute([$aktif, $id]);

    jawabJson(['sukses' => true, 'pesan' => 'Status ' . $barber['nama'] . ' diubah menjadi ' . ($aktif ? 'aktif' : 'tidak aktif') . '.']);
}

jawabJson(['sukses' => false, 'pesan' => 'Aksi tidak dikenal']);