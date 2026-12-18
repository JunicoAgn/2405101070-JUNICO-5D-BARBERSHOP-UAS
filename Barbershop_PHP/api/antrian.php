<?php
session_start();
require_once '../config/db.php';

$hari = hariIni();

// semua barber aktif
$barbers = $pdo->query('SELECT id, nama, spesialisasi, foto FROM barbers WHERE aktif = 1 ORDER BY id ASC')->fetchAll();

// semua antrian hari ini yang masih menunggu / sedang dilayani
$stmt = $pdo->prepare('
    SELECT id, barber_id, nama, status, TIME_FORMAT(jam, "%H:%i") AS jam
    FROM bookings
    WHERE tanggal = ?
      AND status IN ("menunggu", "dilayani")
    ORDER BY jam ASC, id ASC
');
$stmt->execute([$hari]);
$antrian = $stmt->fetchAll();

$totalMenunggu = 0;
$totalDilayani = 0;
$hasil         = [];

foreach ($barbers as $b) {
    $dilayani = null;
    $menunggu = [];

    foreach ($antrian as $a) {
        if ((int)$a['barber_id'] !== (int)$b['id']) {
            continue;
        }

        if ($a['status'] === 'dilayani') {
            $dilayani = namaDepan($a['nama']);
        } else {
            // untuk tampilan publik cukup nama depan
            $menunggu[] = [
                'nama' => namaDepan($a['nama']),
                'jam'  => $a['jam'],
            ];
        }
    }

    $totalMenunggu += count($menunggu);
    if ($dilayani !== null) {
        $totalDilayani++;
    }

    $hasil[] = [
        'id'        => (int)$b['id'],
        'nama'      => $b['nama'],
        'spesialis' => $b['spesialisasi'],
        'foto'      => $b['foto'],
        'dilayani'  => $dilayani,
        'menunggu'  => $menunggu,
    ];
}

jawabJson([
    'tanggal'        => $hari,
    'total_menunggu' => $totalMenunggu,
    'total_dilayani' => $totalDilayani,
    'barbers'        => $hasil,
]);
