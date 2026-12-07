# Deployment

## Persiapan

1. Sediakan PHP 8.3+, Composer, MySQL 8+, Node.js, dan HTTPS.
2. Salin `.env.example` ke `.env`, atur database, URL, dan environment.
3. Jalankan `composer install --no-dev --optimize-autoloader` dan `npm ci`.
4. Jalankan `php artisan key:generate` untuk instalasi baru.
5. Jalankan `npm run build` dan `php artisan migrate --force`.
6. Konfigurasikan kredensial Midtrans melalui dashboard aplikasi; jangan masukkan rahasia ke repositori.
7. Jalankan queue worker yang selalu hidup, misalnya `php artisan queue:work`.
8. Jalankan scheduler tiap menit: `php artisan schedule:run`.
9. Jalankan `php artisan config:cache`, `php artisan route:cache`, dan `php artisan view:cache`.
10. Verifikasi callback payment gateway dapat menjangkau `/webhooks/midtrans`.

## Checklist operasional

- `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, dan APP_KEY unik.
- Database memiliki backup terjadwal; akun DB memakai hak minimum.
- Queue worker restart otomatis dan scheduler aktif.
- Kredensial provider dikelola dari dashboard dan dienkripsi di database.
- Tinjau role akun yang sudah ada setelah migrasi; hanya operator tepercaya yang boleh memiliki role admin.
- Uji pembayaran dan webhook di sandbox sebelum menerima transaksi nyata.
- Integrasi Tuya belum siap untuk kendali nyata sampai endpoint wilayah dan kredensial Cloud resmi diverifikasi.
- Uji alur QR → pembayaran → aktivasi → tambah waktu → ekspirasi pada perangkat sandbox sebelum go-live.
- Siapkan monitoring log, rencana rollback, serta prosedur penanganan perintah perangkat gagal.
