# Sistem Informasi Reservasi Guest House

Aplikasi berbasis web untuk membantu proses reservasi kamar dan pengelolaan operasional guest house.

## Teknologi
- PHP 7.4
- CodeIgniter 3.1.13
- MySQL
- Bootstrap 5
- Argon Dashboard

## Fitur
- Login dan Logout
- Role-Based Access Control (Administrator, Owner, Staff)
- Manajemen User dan Role
- Manajemen Tipe Kamar dan Kamar
- Manajemen Data Tamu
- Reservasi Kamar
- Pembayaran dan Upload Bukti Pembayaran
- Verifikasi Pembayaran
- Pengecekan Status Reservasi
- Laporan Reservasi dan Pembayaran

## Instalasi
1. Clone atau download repository ini.
2. Letakkan folder project di dalam folder `www` Laragon.
3. Buat database MySQL dengan nama `db_guest_house`.
4. Import file `db_guest_house_demo.sql` melalui phpMyAdmin atau HeidiSQL.
5. Salin file `application/config/database.php.example` menjadi `database.php`.
6. Sesuaikan konfigurasi database pada file `database.php`.
7. Jalankan Laragon.
8. Buka aplikasi melalui browser.

## URL Aplikasi
- Website Publik: `http://localhost/guest_house/index.php/home`
- Dashboard: `http://localhost/guest_house/index.php`

## Akun Demo

Akun berikut dapat digunakan untuk mencoba fitur dashboard:

| Role | Email | Password |
|---|---|---|
| Administrator | admin@guesthouse.com | Admin12345|
| Owner | owner@guesthouse.com | Owner12345 |
| Staff | staff@guesthouse.com | Staff12345 |

**Catatan:** Akun di atas merupakan akun demonstrasi untuk pengujian aplikasi.

## Catatan
Database yang disediakan menggunakan data demonstrasi.

Sesuaikan konfigurasi database dengan lingkungan lokal masing-masing.
