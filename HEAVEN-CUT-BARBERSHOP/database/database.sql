
-- Heaven Cut Barbershop - Database Schema

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS heavencut_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE heavencut_db;

-- ===== TABEL USERS (Pelanggan) =====
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  wa VARCHAR(20),
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL BARBERS =====
-- foto: path relatif dari root proyek (contoh: assets/images/Mupet.jpeg)
-- aktif = 0 artinya barber sudah "dihapus" dari admin (riwayat booking tetap aman)
CREATE TABLE IF NOT EXISTS barbers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  spesialisasi VARCHAR(100),
  foto VARCHAR(255),
  aktif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL LAYANAN =====
CREATE TABLE IF NOT EXISTS layanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  durasi INT,
  deskripsi TEXT,
  ikon VARCHAR(16) DEFAULT NULL,
  urutan INT DEFAULT 0,
  aktif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL MODEL CUKURAN =====
CREATE TABLE IF NOT EXISTS model_cukur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255),
  foto VARCHAR(255),
  urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL BOOKINGS =====
-- status: menunggu -> dilayani -> selesai   (atau batal)
-- harga : harga layanan saat booking dibuat (tidak ikut berubah kalau admin ganti harga)
-- walkin: 1 = pelanggan datang langsung (ditambah admin)
CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  nama VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  layanan_id INT,
  barber_id INT,
  model VARCHAR(100) DEFAULT NULL,
  harga INT DEFAULT 0,
  walkin TINYINT(1) DEFAULT 0,
  tanggal DATE NOT NULL,
  jam TIME NOT NULL,
  status ENUM('menunggu','dilayani','selesai','batal') DEFAULT 'menunggu',
  catatan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (layanan_id) REFERENCES layanan(id) ON DELETE SET NULL,
  FOREIGN KEY (barber_id) REFERENCES barbers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL PESAN KONTAK =====
CREATE TABLE IF NOT EXISTS pesan_kontak (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  telepon VARCHAR(20),
  pesan TEXT NOT NULL,
  dibaca TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== TABEL ADMIN =====
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== DATA AWAL =====

INSERT INTO barbers (nama, spesialisasi, foto) VALUES
  ('Mupet', 'Master Barber', 'assets/images/Mupet.jpeg'),
  ('Wibi', 'Spesialis Fade', 'assets/images/Wibi.jpeg'),
  ('Pito', 'Spesialis Mullet', 'assets/images/Pito.jpeg');

INSERT INTO layanan (nama, harga, durasi, deskripsi, ikon, urutan) VALUES
  ('Potong Rambut', 20000, 45, 'Konsultasi gaya, potong, dan styling.', '✂️', 1),
  ('Cukur Jenggot', 15000, 30, 'Cukur klasik dengan handuk hangat.', '🪒', 2),
  ('Cuci dan Styling', 35000, 30, 'Keramas dan styling rambut.', '💧', 3),
  ('Paket Komplit', 100000, 90, 'Potong, cukur, cuci, dan pijat kepala.', '👑', 4),
  ('Pewarnaan Rambut', 150000, 120, 'Warnai rambut dengan produk pilihan.', '🎨', 5),
  ('Potong Anak', 15000, 30, 'Potong rambut khusus anak-anak.', '👦', 6);

INSERT INTO model_cukur (nama, deskripsi, foto, urutan) VALUES
  ('Low Fade', 'Sisi dan belakang menipis halus mulai dari bawah telinga.', 'uploads/model/low fade.jpg', 1),
  ('Mid Fade', 'Gradasi setinggi pelipis, rapi dan paling banyak dipilih.', 'uploads/model/mid fade.jpg', 2),
  ('Mullet', 'Pendek di depan dan samping, panjang di belakang.', 'uploads/model/mullet.jpg', 3),
  ('Crew Cut', 'Pendek, simpel, dan mudah dirawat setiap hari.', 'uploads/model/buzz cut.jpg', 4),
  ('Undercut', 'Sisi dicukur pendek, bagian atas dibiarkan lebih panjang.', 'uploads/model/undercut.jpg', 5),
  ('Pompadour', 'Rambut atas disisir naik ke belakang dengan pomade.', 'uploads/model/pompadour.jpg', 6);

-- Admin default: username=admin, password=admin123 (disimpan dalam bentuk hash)
INSERT INTO admin (username, password) VALUES
  ('admin', '$2y$10$xKq7wnD.MXJTVwrW.7xbYeORkq7qQ0psQJLtfiAnQRy6OXFcP/VYK');