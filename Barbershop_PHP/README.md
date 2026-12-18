# Pengumpulan UAS Pemrograman Web Dasar

# Identitas Mahasiswa
- Nama: Junico Agnesia Perdana Kusuma
- NIM: 2405101070
- Kelas: 5D
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026

# Deskripsi
Repository ini berisi source code, dokumentasi hasil pengerjaan Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web Dasar.

# Heaven Cut Barbershop

Website barbershop berbasis **PHP + MySQL** untuk pemesanan layanan secara online. Pelanggan bisa melihat layanan, memilih model cukuran, membuat reservasi, dan memantau antrian secara langsung. Admin mengelola semuanya lewat dashboard.

Proyek ini dibuat untuk tugas mata kuliah Pemrograman Web (PWB).

## Fitur

### Pelanggan
- Beranda berisi tentang kami, layanan, model cukuran, barber, galeri, kontak, dan antrian.
- Daftar layanan beserta harga dan durasi (`layanan/layanan.php`).
- Registrasi dan login akun pelanggan.
- Booking online: pilih layanan, barber, model cukuran, tanggal, dan jam.
  - Jam booking 08:00 - 22:00, setiap 15 menit.
  - Jam yang bentrok dengan booking lain milik barber yang sama otomatis tidak bisa dipilih (dihitung dari durasi layanan).
  - Booking hanya untuk pelanggan yang sudah login.
  - Reservasi berstatus `menunggu` masih bisa dibatalkan oleh pemiliknya.
- Antrian hari ini yang diperbarui otomatis setiap 5 detik. Tampilan publik hanya menampilkan nama depan.
- Formulir kontak (pesan masuk ke dashboard admin).
- Lupa kata sandi: pelanggan diarahkan ke WhatsApp admin dengan pesan yang sudah terisi.

### Admin
Dashboard admin memiliki tab berikut:

| Tab | Fungsi |
|-----|--------|
| Antrian | Panggil antrian berikutnya, selesaikan pelanggan, tambah pelanggan walk-in |
| Barber | Tambah barber (dengan foto), nonaktifkan/aktifkan, dan hapus |
| Layanan & Harga | Ubah harga dan durasi, tambah layanan baru, dan hapus layanan |
| Model Cukuran | Tambah (dengan foto) dan hapus model cukuran |
| Reservasi | Lihat dan hapus data reservasi |
| Pesan Masuk | Baca dan hapus pesan dari formulir kontak |
| Akun Pengguna | Lihat dan hapus akun pelanggan |

Alur status booking: `menunggu` -> `dilayani` -> `selesai` (atau `batal`).

## Teknologi
- PHP (disarankan 8.0 ke atas, karena memakai `str_contains`)
- MySQL / MariaDB (lewat PDO dengan prepared statements)
- HTML, CSS, dan JavaScript (fetch ke endpoint PHP berformat JSON)
- XAMPP sebagai server lokal

## Struktur Folder

```
Barbershop_PHP/
|-- index.php                 Halaman beranda
|-- database.sql              Skema + data awal (instalasi baru)
|-- database_update.sql       Pembaruan untuk database lama
|-- config/
|   `-- db.php                Koneksi database + fungsi bantu
|-- includes/                 head, navbar, footer (dipakai semua halaman)
|-- auth/                     login, register, logout, lupa sandi
|-- booking/booking.php       Halaman booking
|-- layanan/layanan.php       Halaman daftar layanan
|-- admin/
|   |-- login.php             Mengarah ke form login (peran admin)
|   |-- dashboard.php         Dashboard admin
|   |-- logout.php
|   `-- ajax/                 Endpoint JSON khusus admin
|-- api/                      Endpoint JSON publik (antrian, booking, harga, kontak)
|-- assets/
|   |-- css/                  style.css, login-admin.css
|   |-- js/                   booking, antrian, admin, kontak, dll.
|   `-- images/               Gambar bawaan website
`-- uploads/                  Foto barber dan model hasil upload admin
```

## Cara Pasang (XAMPP)

1. Salin folder `Barbershop_PHP` ke `C:\xampp\htdocs\`.
2. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), masuk ke tab **SQL**, lalu:
   - **Instalasi baru:** jalankan isi `database.sql` (database `heavencut_db` dibuat otomatis).
   - **Sudah punya database lama (`heavencut_db`):** jalankan isi `database_update.sql`. Cukup sekali, data lama tetap aman.
4. Buka `http://localhost/Barbershop_PHP/`.

## Akun Admin

- Halaman: `http://localhost/Barbershop_PHP/admin/login.php`
- Username: `admin`
- Password: `admin123`

## Pengaturan

| Yang diubah | Lokasi |
|-------------|--------|
| Host, user, password, dan nama database | `config/db.php` |
| Nomor WhatsApp admin untuk fitur lupa sandi | `auth/lupasandi.php` (variabel `$waAdmin`, format `62...`) |
| Jam operasional booking | `assets/js/booking.js` dan `api/booking.php` |

## Catatan Keamanan
- Password pelanggan disimpan dengan `password_hash()`.
- Semua query memakai prepared statements dan output di-escape dengan `htmlspecialchars`.
- Upload foto dibatasi gambar (JPG, PNG, WEBP, GIF, AVIF) maksimal 5 MB, dan tipe file dicek dari isinya.
- Folder `uploads/` memiliki `.htaccess` yang menonaktifkan eksekusi PHP.
- Foto barber dan model cukuran yang diupload admin tersimpan di folder `uploads/`.
