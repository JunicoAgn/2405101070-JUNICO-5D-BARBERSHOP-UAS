# Pengumpulan UAS Pemrograman Web Dasar — Heaven Cut Barbershop

## Identitas Mahasiswa

- Nama: Junico Agnesia Perdana Kusuma
- NIM: 2405101070
- Kelas: 5D
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027

## Deskripsi Aplikasi

**Heaven Cut** adalah aplikasi web barbershop yang mendigitalkan pemesanan layanan cukur dan pengelolaan antrian. Pelanggan dapat melihat layanan, memilih model cukuran dan barber, melakukan booking, serta memantau antrian. Admin mengelola antrian, barber, layanan, reservasi, pesan, dan akun pelanggan melalui satu dashboard.

## Teknologi yang Digunakan

- Frontend: HTML5, CSS3, JavaScript (Vanilla)
- Backend: PHP Native (PDO dengan Prepared Statements), minimal PHP 8.0
- Database: MySQL / MariaDB
- Tools: Visual Studio Code, XAMPP, phpMyAdmin, Git & GitHub

## Fitur yang Diimplementasikan

1. **Autentikasi & Hak Akses**: Daftar, login, dan logout pelanggan serta admin, dengan kata sandi yang di-hash (`auth/`).
2. **Lupa Kata Sandi**: Permintaan reset diteruskan ke WhatsApp admin (`lupasandi.php`).
3. **Layanan & Model Cukuran**: Daftar harga, durasi, dan katalog gaya (`index.php`, `layanan.php`).
4. **Booking Online**: Pilih layanan, barber, model, tanggal, dan jam, dengan pengecekan jadwal bentrok serta pembatalan reservasi (`booking.php`).
5. **Antrian Real-time**: Antrian tiap barber diperbarui otomatis (`api/antrian.php`).
6. **Form Kontak**: Pesan pengunjung masuk ke dashboard admin.
7. **Kelola Antrian**: Admin memanggil, menyelesaikan, dan menambah pelanggan datang langsung (`dashboard.php`).
8. **Kelola Data Master**: Barber (tambah, ubah status, hapus), layanan (tambah, ubah, hapus), dan model cukuran (tambah, hapus).
9. **Kelola Reservasi, Pesan & Akun**: Admin melihat dan menghapus data.

## Struktur Folder

```text
heaven-cut-barbershop/
├── admin/
│   ├── ajax/ (antrian, barber, get_data, hapus_booking,
│   │          hapus_pesan, hapus_user, layanan, model).php
│   ├── dashboard.php
│   ├── login.php
│   └── logout.php
├── api/ (antrian, booking, harga, kontak).php
├── assets/
│   ├── css/ (style.css, login-admin.css)
│   ├── images/
│   └── js/ (admin, antrian, booking, jam, kontak, script, waktu).js
├── auth/ (login, register, logout, lupasandi).php
├── booking/booking.php
├── config/db.php
├── database/
│   ├── README.md
│   └── database.sql
├── includes/ (head, navbar, footer).php
├── layanan/layanan.php
├── screenshots/
├── uploads/ (barber/, model/)
├── .gitignore
├── index.php
└── README.md
```

## Cara Instalasi dan Menjalankan Aplikasi

1. Clone atau ekstrak repository ke `C:\xampp\htdocs\heaven-cut-barbershop\`.
2. Buka XAMPP Control Panel, lalu klik **Start** pada Apache dan MySQL.
3. Buka phpMyAdmin melalui `http://localhost/phpmyadmin/`.
4. Pilih tab **Import**, pilih `database/database.sql`, lalu klik **Go**. Database `heavencut_db` dibuat otomatis.
5. Sesuaikan konfigurasi pada `config/db.php` bila perlu:
   - DB_HOST: `localhost`
   - DB_USER: `root`
   - DB_PASS: kosong (bawaan XAMPP)
   - DB_NAME: `heavencut_db`
6. Buka `http://localhost/heaven-cut-barbershop/`.

### Akun Admin Demo

- Halaman: `http://localhost/heaven-cut-barbershop/admin/login.php`
- Username: `admin`
- Password: `admin123`

## Database

- DBMS: MySQL / MariaDB
- Versi Database: MariaDB (bawaan XAMPP), diuji juga pada MariaDB 10.11
- Nama Database: `heavencut_db`
- File Database: `database/database.sql`
- Daftar Tabel: admin, barbers, bookings, layanan, model_cukur, pesan_kontak, users

## Screenshot Hasil Implementasi

Seluruh screenshot tersedia di folder `screenshots/`:

- `1. Landing Page.png` — Halaman utama
- `2. Tentang.png` — Bagian tentang kami
- `3. Layanan.png` — Daftar layanan
- `4. Model Pada Layanan(1).png` — Model pada halaman layanan
- `5. Model Pada Layanan(2).png` — Model pada halaman layanan
- `6. Katalog Model(1).png` — Katalog model cukuran
- `7. Katalog Model(2).png` — Katalog model cukuran
- `8. Katalog Model(3).png` — Katalog model cukuran
- `9. Barber(1).png` — Daftar barber
- `10. Barber(2).png` — Daftar barber
- `11. Kontak Hubungi Kami.png` — Kontak dan form pesan
- `12. Antrian(1).png` — Antrian saat ini
- `13. Antrian(2).png` — Antrian saat ini
- `14. Antrian Saat Ada Yang Mengantri(1).png` — Antrian terisi
- `15. Antrian Saat Ada Yang Mengantri(2).png` — Antrian terisi
- `16. NAMA FILE.png` — Keterangan
- `17. Masuk Sebagai Admin.png` — Login admin
- `18. Form Booking(2).png` — Form booking
- `19. Form Booking Berhasil(1).png` — Booking berhasil
- `20. Form Booking Berhasil(2).png` — Booking berhasil
- `21. Panel Admin(1).png` — Dashboard admin
- `22. Panel Admin(20.png` — Dashboard admin

## Referensi

- Dokumentasi PHP (PDO): https://www.php.net/manual/en/book.pdo.php
- Dokumentasi MySQL: https://dev.mysql.com/doc/
- MDN Web Docs (HTML, CSS, JavaScript): https://developer.mozilla.org/
- Google Fonts (Bebas Neue dan Inter): https://fonts.google.com/
- Unsplash (foto latar beranda): https://unsplash.com/