# Laundry Self-Service Management System

Aplikasi manajemen laundry self-service berbasis Laravel dan MySQL. Pelanggan dapat memindai QR mesin, membayar QRIS, menjalankan sesi, dan menambah waktu. Pemilik mengelola mesin, Smart Plug, tarif, transaksi, sesi, dan laporan melalui dashboard.

## Persyaratan

- PHP 8.4.1+
- Composer
- MySQL 8+
- Node.js dan npm

## Instalasi lokal

1. Kloning repositori dan masuk ke folder proyek.
2. Jalankan `composer install`.
3. Jalankan `npm install`.
4. Salin `.env.example` menjadi `.env`.
5. Buat database MySQL.
6. Isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.
7. Jalankan `php artisan key:generate`.
8. Jalankan `php artisan migrate`.
9. Jalankan `npm run build`.
10. Jalankan `php artisan serve`.

Untuk development lokal, jalankan `php artisan queue:work` dan `php artisan schedule:work` pada proses terpisah.
Proses queue diperlukan untuk webhook pembayaran dan perintah perangkat; scheduler memeriksa sesi yang waktunya habis.

## Pengujian

```bash
php artisan test
./vendor/bin/pint
npm run build
```

## Status pengembangan

Tahap fondasi diperlakukan sebagai infrastruktur awal. Pembayaran dan kontrol perangkat tidak boleh dianggap selesai sebelum integrasi sandbox resmi tersedia dan diuji.

## Dokumentasi

- [Arsitektur](docs/ARCHITECTURE.md)
- [Deployment](docs/DEPLOYMENT.md)
