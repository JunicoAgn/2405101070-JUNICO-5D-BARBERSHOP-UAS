<?php
// memakai zona Jakarta
date_default_timezone_set('Asia/Jakarta');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'heavencut_db');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode(['error' => 'Koneksi database gagal: ' . $e->getMessage()]));
}


/**
 * Cek apakah user sudah login
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

/**
 * Cek apakah admin sudah login
 */
function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin']) && !empty($_SESSION['admin']['id']);
}

/**
 * Redirect jika bukan admin
 * (untuk file di admin/ajax/ jawabannya JSON, bukan redirect)
 */
function requireAdmin(): void {
    if (isAdminLoggedIn()) {
        return;
    }

    if (str_contains($_SERVER['PHP_SELF'], '/ajax/')) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['sukses' => false, 'pesan' => 'Sesi admin habis, silakan login lagi.']);
        exit;
    }

    header('Location: login.php');
    exit;
}

/**
 * Format harga ke Rupiah: 50000 -> "Rp 50.000"
 */
function formatRupiah($harga): string {
    return 'Rp ' . number_format((int)$harga, 0, ',', '.');
}

/**
 * Escape HTML output
 */
function e($str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/**
 * Tanggal hari ini (zona Jakarta) format YYYY-MM-DD
 */
function hariIni(): string {
    return date('Y-m-d');
}

/**
 * Nama depan saja untuk tampilan publik
 */
function namaDepan($nama): string {
    $bagian = explode(' ', trim((string)$nama));
    return $bagian[0] !== '' ? $bagian[0] : '-';
}

/**
 * Ambil data kiriman: bisa JSON (fetch) atau form biasa
 */
function ambilInput(): array {
    $json = json_decode(file_get_contents('php://input'), true);
    if (is_array($json)) {
        return $json;
    }
    return $_POST;
}

/**
 * Kirim jawaban JSON lalu berhenti
 */
function jawabJson(array $data): void {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Rapikan nomor WhatsApp: hanya angka, awalan 62 / +62 jadi 0.
 * Hasilnya kosong kalau nomor tidak valid. (sama seperti auth.js versi HTML)
 */
function rapikanTelepon($teks): string {
    $angka = preg_replace('/[\s\-().+]/', '', (string)$teks);

    if (!ctype_digit($angka)) {
        return '';
    }

    if (strpos($angka, '62') === 0) {
        $angka = '0' . substr($angka, 2);
    }

    if (!preg_match('/^08\d{8,12}$/', $angka)) {
        return '';
    }

    return $angka;
}

/**
 * Simpan foto yang diupload ke folder uploads/<folder>/
 * Mengembalikan path relatif dari root proyek (contoh: uploads/barber/abc.jpg)
 * atau string kosong kalau tidak ada file / file tidak valid.
 */
function simpanFoto(string $namaField, string $folder): string {
    if (empty($_FILES[$namaField]) || $_FILES[$namaField]['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $berkas = $_FILES[$namaField];

    // maksimal 5 MB
    if ($berkas['size'] > 5 * 1024 * 1024) {
        return '';
    }

    // cek tipe file dari isinya, bukan dari nama
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipe  = $finfo->file($berkas['tmp_name']);

    $ekstensi = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
        'image/avif' => 'avif',
    ];

    if (!isset($ekstensi[$tipe])) {
        return '';
    }

    $folderTujuan = __DIR__ . '/../uploads/' . $folder;
    if (!is_dir($folderTujuan)) {
        mkdir($folderTujuan, 0755, true);
    }

    $namaBaru = bin2hex(random_bytes(8)) . '.' . $ekstensi[$tipe];

    if (!move_uploaded_file($berkas['tmp_name'], $folderTujuan . '/' . $namaBaru)) {
        return '';
    }

    return 'uploads/' . $folder . '/' . $namaBaru;
}
