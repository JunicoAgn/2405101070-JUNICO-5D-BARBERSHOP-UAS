# Informasi Database

- DBMS: MySQL / MariaDB (XAMPP)
- Nama database: `heavencut_db`
- File: `database.sql` (membuat database, tabel, relasi, dan data awal)

## Tabel
| Tabel | Isi |
|---|---|
| users | Akun pelanggan |
| admin | Akun admin |
| barbers | Data barber |
| layanan | Layanan, harga, dan durasi |
| model_cukur | Katalog model cukuran |
| bookings | Reservasi dan antrian |
| pesan_kontak | Pesan dari form kontak |

## Relasi
- `bookings.user_id` → `users.id`
- `bookings.layanan_id` → `layanan.id`
- `bookings.barber_id` → `barbers.id`

Ketiganya memakai `ON DELETE SET NULL`.
