# Rancang Bangun Sistem Informasi Reservasi Dipomelo Pindan

Aplikasi web reservasi unit wisata (Tongkonan, Alang, Camping Ground) Objek Wisata Dipomelo Pindan, Toraja Utara. Dibangun dengan Laravel 13.

## Kebutuhan Sistem
- PHP 8.3+
- Composer
- MySQL/MariaDB (XAMPP)
- Node.js & NPM

## Instalasi
1. `composer install`
2. Salin `.env.example` menjadi `.env`, atur database `dipomelo_pindan`.
3. `php artisan key:generate`
4. Buat database `dipomelo_pindan` di MySQL.
5. `php artisan migrate --seed`
6. `php artisan storage:link`
7. `npm install && npm run build`
8. `php artisan serve`

## Akun Demo
- Admin: `admin@dipomelo.test` / `admin123`
- Pengunjung: `selia@dipomelo.test` / `selia17`

## Fitur
- Beranda dan katalog unit publik (filter tanggal & jenis)
- Autentikasi session (login, register, logout) dan hak akses role
- CRUD unit dengan unggah foto (admin)
- Reservasi unit dengan pengecekan bentrok dan kapasitas
- Riwayat, detail, pembatalan reservasi (pengunjung)
- Persetujuan/penolakan dan penyelesaian reservasi (admin)
- Dashboard admin dan laporan dengan cetak
- Feature test PHPUnit