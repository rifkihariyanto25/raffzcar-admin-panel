# Panel Admin RAFFZ CAR 2.0

Panel admin dan REST API untuk layanan penyewaan mobil RAFFZ CAR 2.0. Admin mengelola data melalui Filament, sedangkan aplikasi klien memakai API.

## Fitur

- Pengelolaan pengguna, mobil, dan pemesanan melalui panel admin
- Registrasi dan autentikasi API dengan Laravel Sanctum
- Pemesanan dengan pilihan sopir serta unggahan KTP dan SIM
- Status pemesanan: `pending`, `confirmed`, `paid`, dan `cancelled`

## Endpoint API

| Metode | Endpoint | Keterangan | Token |
|---|---|---|---|
| POST | `/api/register` | Registrasi | Tidak |
| POST | `/api/login` | Masuk | Tidak |
| POST | `/api/logout` | Keluar | Ya |
| GET | `/api/profile` | Profil pengguna | Ya |
| POST | `/api/bookings` | Membuat pemesanan | Ya |
| GET | `/api/bookings/user` | Pemesanan milik pengguna | Ya |

## Teknologi

- Laravel 11
- PHP 8.2
- Filament 3.3
- Laravel Sanctum

## Cara Menjalankan

Prasyarat: PHP 8.2 atau lebih baru, Composer, dan Node.js.

```bash
git clone https://github.com/rifkihariyanto25/AdminPanel-RAFFZCAR.git
cd AdminPanel-RAFFZCAR
composer install
npm install
```

Repositori ini tidak menyertakan `.env.example`. Buat berkas `.env` dengan konfigurasi Laravel standar, isi koneksi basis data, lalu lanjutkan dengan perintah berikut.

```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Buat akun admin dengan `php artisan make:filament-user`, lalu buka `http://localhost:8000/admin`.
