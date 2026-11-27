# Sistem Bengkel

Aplikasi manajemen bengkel mobil berbasis Laravel untuk mencatat pelanggan, kendaraan, pekerjaan servis, sparepart, dan pembayaran.

## Stack

- PHP 8.3 + Laravel 13
- MySQL (`bengkel_db`)
- Tailwind CSS 4 + Vite + Alpine.js

## Kebutuhan

- PHP >= 8.3, Composer
- Node.js + npm
- MySQL

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

## Pengembangan

```bash
composer run dev   # jalankan server + vite + queue sekaligus
php artisan test   # jalankan test
```

## Struktur fitur

- `/` Dashboard
- `/service` Layanan
- `/status` Cek status servis
- `/tentang` Tentang
- `/contact` Kontak
