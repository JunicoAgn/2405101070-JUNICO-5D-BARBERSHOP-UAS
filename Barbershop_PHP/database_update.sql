
-- Data lama (user, booking, pesan, harga) tidak dihapus.

SET NAMES utf8mb4;

USE heavencut_db;

-- ===== barber: foto bawaan =====
UPDATE barbers SET foto = 'assets/images/Mupet.jpeg' WHERE nama = 'Mupet' AND (foto IS NULL OR foto = '');
UPDATE barbers SET foto = 'assets/images/Wibi.jpeg'  WHERE nama = 'Wibi'  AND (foto IS NULL OR foto = '');
UPDATE barbers SET foto = 'assets/images/Pito.jpeg'  WHERE nama = 'Pito'  AND (foto IS NULL OR foto = '');

-- ===== layanan: ikon dan penanda aktif =====
ALTER TABLE layanan ADD COLUMN IF NOT EXISTS ikon VARCHAR(16) DEFAULT NULL AFTER deskripsi;
ALTER TABLE layanan ADD COLUMN IF NOT EXISTS aktif TINYINT(1) DEFAULT 1;

UPDATE layanan SET ikon = '✂️' WHERE nama = 'Potong Rambut'    AND ikon IS NULL;
UPDATE layanan SET ikon = '🪒' WHERE nama = 'Cukur Jenggot'    AND ikon IS NULL;
UPDATE layanan SET ikon = '💧' WHERE nama = 'Cuci dan Styling' AND ikon IS NULL;
UPDATE layanan SET ikon = '👑' WHERE nama = 'Paket Komplit'    AND ikon IS NULL;
UPDATE layanan SET ikon = '🎨' WHERE nama = 'Pewarnaan Rambut' AND ikon IS NULL;
UPDATE layanan SET ikon = '👦' WHERE nama = 'Potong Anak'      AND ikon IS NULL;

-- layanan lama yang aktif-nya kosong dianggap aktif
UPDATE layanan SET aktif = 1 WHERE aktif IS NULL;

-- ===== bookings: status "dilayani", model, harga saat booking, penanda walk-in =====
ALTER TABLE bookings MODIFY COLUMN status ENUM('menunggu','dilayani','selesai','batal') DEFAULT 'menunggu';
ALTER TABLE bookings ADD COLUMN IF NOT EXISTS model VARCHAR(100) DEFAULT NULL AFTER barber_id;
ALTER TABLE bookings ADD COLUMN IF NOT EXISTS harga INT DEFAULT 0 AFTER model;
ALTER TABLE bookings ADD COLUMN IF NOT EXISTS walkin TINYINT(1) DEFAULT 0 AFTER harga;

-- isi harga booking lama dari harga layanan sekarang
UPDATE bookings b JOIN layanan l ON b.layanan_id = l.id SET b.harga = l.harga WHERE b.harga = 0;

-- ===== tabel baru: model cukuran =====
CREATE TABLE IF NOT EXISTS model_cukur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255),
  foto VARCHAR(255),
  urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- isi model bawaan hanya kalau tabelnya masih kosong
INSERT INTO model_cukur (nama, deskripsi, urutan)
SELECT * FROM (
  SELECT 'Low Fade' AS nama, 'Sisi dan belakang menipis halus mulai dari bawah telinga.' AS deskripsi, 1 AS urutan
  UNION ALL SELECT 'Mid Fade', 'Gradasi setinggi pelipis, rapi dan paling banyak dipilih.', 2
  UNION ALL SELECT 'Mullet', 'Pendek di depan dan samping, panjang di belakang.', 3
  UNION ALL SELECT 'Crew Cut', 'Pendek, simpel, dan mudah dirawat setiap hari.', 4
  UNION ALL SELECT 'Undercut', 'Sisi dicukur pendek, bagian atas dibiarkan lebih panjang.', 5
  UNION ALL SELECT 'Pompadour', 'Rambut atas disisir naik ke belakang dengan pomade.', 6
) AS bawaan
WHERE NOT EXISTS (SELECT 1 FROM model_cukur);

-- ===== perbaikan password admin =====
UPDATE admin SET password = '$2y$10$XfFip4K9g/K68g4f4KpNOeTJd/967T5d7xdKz7dsCyp6rV.tDlUHC' WHERE username = 'admin';
