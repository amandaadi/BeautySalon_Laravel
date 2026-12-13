# BeautySalon — Laravel + Bootstrap + MySQL

Project Sistem Informasi Pengelolaan Booking Salon. Implementasi memakai Laravel 13, PHP 8.3+, Bootstrap 5, dan MySQL.

## Struktur
- `app/` model, controller, middleware
- `bootstrap/` bootstrap aplikasi Laravel
- `config/` konfigurasi
- `database/` migration dan seeder
- `public/` entry point dan aset CSS
- `resources/` Blade views, CSS/JS sumber
- `routes/` web dan console routes
- `storage/` cache, session, log, upload
- `tests/` feature dan unit test
- `vendor/` dibuat oleh Composer saat setup (tidak dipalsukan di arsip)
- `.env.example` template environment; `setup.bat` membuat `.env`

## Menjalankan dengan Laragon (Windows)
1. Ekstrak folder `BeautySalon_Laravel` ke `C:\\laragon\\www\\`.
2. Jalankan Laragon > Start All.
3. Buka phpMyAdmin, buat database bernama `booking_salon` (collation `utf8mb4_unicode_ci`).
4. Pastikan Composer dan PHP 8.3+ tersedia di Terminal Laragon.
5. Klik dua kali `setup.bat`, atau jalankan perintah:
   ```bash
   copy .env.example .env
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000`.

Atur `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env` jika berbeda.

## Akun awal (setelah migrate --seed)
- Admin: `admin@beautysalon.test` / `password123`
- Pemilik: `pemilik@beautysalon.test` / `password123`
- Pelanggan: daftar melalui halaman Registrasi.

## Fitur
- Pelanggan: registrasi/login, melihat layanan, booking, validasi jam operasional, validasi bentrok stylist, riwayat, pembatalan booking menunggu, profil.
- Admin/Kasir: dashboard, mengelola booking, CRUD layanan, CRUD stylist, jadwal operasional, aktivasi akun pelanggan.
- Pemilik: dashboard dan laporan statistik booking berdasarkan periode.
- Role middleware, password hashing, session regeneration, CSRF protection Laravel, validasi server-side, prepared queries via Eloquent.

## Batasan sesuai DPPL
Tidak ada pembayaran, payment gateway, laporan pendapatan, notifikasi WhatsApp/email, stok produk, atau penggajian. Tabel domain tetap lima: `pengguna`, `layanan`, `stylist`, `jadwal_operasional`, `booking`.

## Catatan vendor
Folder `vendor/` tidak berisi library palsu. Laravel dependencies harus dipasang melalui `composer install` agar cocok dengan versi PHP/OS dan ekstensi pada komputer yang menjalankan aplikasi. Koneksi internet diperlukan pada instalasi pertama.
