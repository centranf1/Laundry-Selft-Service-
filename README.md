Laundry Self-Service Management System

Your Business. Your Machines. Your Payments. Your System.

Sistem manajemen laundry self-service berbasis web yang memberikan kendali penuh kepada pemilik bisnis atas operasional mesin, pembayaran digital, integrasi perangkat, dan pengelolaan usaha.

Dibangun menggunakan Laravel dan MySQL, sistem ini mengotomatiskan proses penggunaan mesin mulai dari pemindaian QR Code, pembayaran QRIS, aktivasi mesin, pemantauan durasi penggunaan, hingga penonaktifan mesin secara otomatis.

Sistem dirancang modular, fleksibel, dan tidak bergantung pada satu vendor hardware, penyedia payment gateway, maupun platform hosting tertentu.

---

Tentang Sistem

Laundry Self-Service Management System merupakan aplikasi terpusat untuk mengelola operasional bisnis laundry mandiri.

Pelanggan dapat menggunakan mesin secara mandiri tanpa perlu registrasi, login, ataupun menginstal aplikasi tambahan. Sementara itu, pemilik bisnis dapat mengelola seluruh operasional melalui dashboard administrator.

Seluruh proses pembayaran, pengendalian perangkat, pengaturan tarif, pemantauan sesi, dan pencatatan transaksi terintegrasi dalam satu sistem.

Fitur Utama

- Identifikasi mesin melalui QR Code.
- Penggunaan mesin tanpa akun pelanggan.
- Integrasi pembayaran digital QRIS.
- Verifikasi pembayaran otomatis.
- Pengendalian Smart Plug melalui Tuya Cloud API.
- Pengelolaan timer penggunaan berbasis server.
- Penonaktifan mesin secara otomatis ketika waktu habis.
- Pembelian tambahan waktu penggunaan.
- Manajemen mesin dan perangkat terpusat.
- Pengaturan tarif secara dinamis.
- Dukungan beberapa koneksi integrasi perangkat.
- Monitoring transaksi dan laporan operasional.

---

Fitur Sistem

1. Antarmuka Pelanggan

Antarmuka pelanggan dirancang sederhana, responsif, dan mudah digunakan melalui smartphone.

- Memindai QR Code pada mesin.
- Melihat informasi dan status mesin.
- Melihat tarif penggunaan.
- Memasukkan nominal pembayaran.
- Mendapatkan perhitungan durasi otomatis.
- Melakukan pembayaran melalui QRIS.
- Mendapatkan verifikasi pembayaran.
- Melihat status sesi penggunaan.
- Memantau sisa waktu penggunaan.
- Membeli tambahan waktu selama sesi aktif.
- Menggunakan layanan tanpa registrasi dan login.

2. Dashboard Administrator

Dashboard administrator merupakan pusat pengelolaan seluruh operasional bisnis.

Modul| Fungsi
Dashboard| Ringkasan operasional, pendapatan, transaksi, dan status mesin
Manajemen Mesin & Perangkat| Pengelolaan mesin, Smart Plug, QR Code, dan status perangkat
Integrasi Tuya| Pengelolaan koneksi, kredensial API, dan konfigurasi perangkat
Payment Gateway| Pengaturan penyedia pembayaran dan integrasi transaksi
Pengaturan Tarif| Pengelolaan harga dan durasi penggunaan mesin
Transaksi| Pemantauan pembayaran dan riwayat transaksi
Sesi Penggunaan| Monitoring sesi aktif, sisa waktu, dan riwayat penggunaan
Laporan| Rekapitulasi pendapatan, transaksi, dan penggunaan mesin
Pengaturan Sistem| Manajemen administrator, hak akses, dan konfigurasi sistem

3. Manajemen Mesin & Perangkat

Pengelolaan mesin dan perangkat dilakukan melalui satu modul terintegrasi.

- Menambahkan, mengubah, dan menghapus data mesin.
- Mengelompokkan mesin berdasarkan kategori.
- Menghubungkan mesin dengan Smart Plug.
- Menghasilkan QR Code permanen untuk setiap mesin.
- Mengatur identitas dan model perangkat.
- Mengelola pemetaan fungsi ON/OFF.
- Memantau konektivitas perangkat.
- Memantau status daya perangkat.
- Melihat riwayat perintah perangkat.

Setiap mesin memiliki satu Smart Plug yang terhubung secara eksklusif. Satu perangkat Smart Plug tidak dapat digunakan oleh beberapa mesin sekaligus.

4. Integrasi Payment Gateway

Sistem menyediakan pengelolaan pembayaran digital melalui integrasi payment gateway.

- Konfigurasi penyedia pembayaran.
- Pengelolaan kredensial integrasi.
- Pembuatan permintaan pembayaran QRIS.
- Verifikasi pembayaran melalui webhook atau API resmi.
- Pemantauan status pembayaran.
- Pencatatan notifikasi pembayaran.
- Pencegahan pemrosesan pembayaran ganda.

Integrasi pembayaran dipisahkan dari logika bisnis utama sehingga penyedia pembayaran dapat diganti tanpa harus mengubah keseluruhan sistem.

5. Integrasi Tuya Smart Device

Pengendalian perangkat menggunakan Tuya Cloud API.

- Pengelolaan beberapa koneksi Tuya.
- Penyimpanan konfigurasi dan kredensial API.
- Registrasi dan pemetaan Smart Plug.
- Pengaturan fungsi perangkat.
- Pengiriman perintah ON/OFF.
- Pemantauan konektivitas perangkat.
- Pencatatan respons perintah.
- Penanganan kegagalan dan pengulangan perintah.

Satu koneksi Tuya dapat mengelola banyak perangkat. Sistem juga mendukung penggunaan beberapa koneksi Tuya tanpa batas integrasi yang ditentukan secara hardcoded.

6. Pengelolaan Tarif

Administrator dapat mengatur tarif penggunaan mesin melalui dashboard.

- Pengaturan harga berdasarkan durasi.
- Tarif berdasarkan kategori mesin.
- Tarif khusus untuk mesin tertentu.
- Pengaturan nominal minimum dan maksimum.
- Perhitungan durasi secara otomatis.

7. Pengelolaan Sesi Penggunaan

Sistem mengelola sesi penggunaan mesin secara otomatis berdasarkan waktu server.

- Pencatatan waktu mulai dan berakhir.
- Pemantauan sesi aktif.
- Perhitungan sisa waktu.
- Penambahan durasi melalui transaksi tambahan.
- Penonaktifan perangkat ketika sesi berakhir.
- Penyimpanan riwayat penggunaan.

Timer berjalan di sisi server sehingga sesi tetap berlangsung meskipun pelanggan menutup browser atau meninggalkan halaman.

8. Transaksi dan Laporan

Seluruh aktivitas pembayaran dan penggunaan mesin tercatat dalam sistem.

- Riwayat transaksi.
- Status pembayaran.
- Detail nominal pembayaran.
- Durasi penggunaan.
- Riwayat sesi mesin.
- Data perpanjangan sesi.
- Rekapitulasi pendapatan.
- Statistik penggunaan mesin.

---

Alur Penggunaan Sistem

PELANGGAN MEMINDAI QR CODE
           |
           v
     IDENTIFIKASI MESIN
           |
           v
    INPUT NOMINAL BAYAR
           |
           v
    HITUNG DURASI OTOMATIS
           |
           v
       PEMBAYARAN QRIS
           |
           v
    VERIFIKASI PEMBAYARAN
           |
           v
     AKTIVASI SMART PLUG
           |
           v
      SESI PENGGUNAAN
           |
           v
     MONITORING TIMER
           |
           v
       WAKTU HABIS
           |
           v
     PERINTAH MATIKAN
           |
           v
       SESI SELESAI

Pembelian Tambahan Waktu

Pelanggan dapat memindai kembali QR Code mesin yang sama ketika sesi masih aktif.

1. Sistem mendeteksi sesi yang sedang berjalan.
2. Pelanggan memasukkan nominal tambahan.
3. Sistem menghitung durasi tambahan.
4. Pelanggan menyelesaikan pembayaran.
5. Sistem memverifikasi pembayaran.
6. Durasi tambahan dimasukkan ke sesi aktif.
7. Waktu berakhir sesi diperbarui.

Jika sesi sebelumnya sudah berakhir, pembayaran berikutnya akan memulai sesi baru.

---

Teknologi yang Digunakan

Komponen| Teknologi
Backend| Laravel
Database| MySQL
Frontend| HTML5, CSS3, Bootstrap 5
JavaScript| JavaScript, AJAX
Arsitektur API| REST API
Integrasi Perangkat| Tuya Cloud API
Pembayaran| QRIS Payment Gateway API
Background Processing| Laravel Queue
Penjadwalan Tugas| Laravel Scheduler
QR Code| QR Code Generator Library
Grafik| Chart.js
Tabel Data| DataTables
Web Server| Nginx / Apache

---

Arsitektur Sistem

Sistem menggunakan arsitektur modular dengan pemisahan antara antarmuka pengguna, logika bisnis, database, dan layanan eksternal.

             PELANGGAN
                 |
                 v
          ANTARMUKA WEB
                 |
                 v
          LARAVEL BACKEND
                 |
        +--------+--------+
        |                 |
        v                 v
   MYSQL DATABASE    PAYMENT GATEWAY
        |                 |
        |             WEBHOOK/API
        |                 |
        +--------+--------+
                 |
                 v
          SESSION ENGINE
                 |
                 v
           LARAVEL QUEUE
                 |
                 v
          TUYA INTEGRATION
                 |
                 v
            TUYA CLOUD
                 |
                 v
             SMART PLUG
                 |
                 v
           MESIN LAUNDRY

---

Keamanan dan Keandalan

Sistem menerapkan mekanisme keamanan dan pengelolaan proses untuk menjaga integritas transaksi serta operasional perangkat.

- Autentikasi administrator.
- Pengaturan hak akses pengguna.
- QR token unik dan tidak mudah ditebak.
- Enkripsi kredensial integrasi.
- Verifikasi pembayaran melalui backend.
- Pencegahan pemrosesan callback berulang.
- Transaksi database untuk proses penting.
- Pengelolaan konflik perubahan sesi.
- Pencatatan perintah dan respons perangkat.
- Mekanisme pengulangan perintah yang gagal.
- Audit log aktivitas administrator.
- Pemisahan status sesi, konektivitas, dan kondisi daya perangkat.

---

Persyaratan Sistem

Aplikasi dapat dijalankan pada lingkungan server yang kompatibel dengan Laravel.

Persyaratan utama:

- PHP sesuai versi Laravel yang digunakan.
- Composer.
- MySQL.
- Nginx atau Apache.
- Laravel Queue Worker.
- Laravel Scheduler.
- URL aplikasi dengan HTTPS.
- Kredensial Tuya Cloud API untuk integrasi perangkat.
- Kredensial payment gateway untuk layanan pembayaran.

---

Instalasi dan Konfigurasi

Instalasi aplikasi dilakukan melalui alur deployment Laravel.

1. Siapkan source code aplikasi.
2. Instal dependensi menggunakan Composer.
3. Atur konfigurasi environment.
4. Hubungkan aplikasi dengan database MySQL.
5. Jalankan database migration.
6. Konfigurasikan web server dan HTTPS.
7. Aktifkan Laravel Queue Worker.
8. Aktifkan Laravel Scheduler.
9. Buat akun administrator.
10. Atur integrasi Tuya dan payment gateway melalui dashboard.

---

Fleksibilitas dan Independensi

Sistem dirancang agar pemilik bisnis memiliki kendali terhadap layanan yang digunakan.

Your Business. Kendalikan operasional dan data bisnis.

Your Machines. Kelola dan hubungkan perangkat sesuai kebutuhan.

Your Payments. Pilih dan atur penyedia pembayaran sendiri.

Your System. Kelola aplikasi dan infrastruktur secara mandiri.

Sistem tidak mengunci jumlah mesin, perangkat, maupun koneksi integrasi melalui batasan permanen di dalam kode aplikasi.

Aplikasi juga tidak terikat pada satu penyedia hosting. Deployment dapat dilakukan pada VPS, cloud server, Railway, maupun infrastruktur lain yang kompatibel.

---

Lisensi

Hak penggunaan, distribusi, dan modifikasi perangkat lunak mengikuti ketentuan lisensi yang ditetapkan oleh pemilik proyek.

---

Identitas Produk

Your Business. Your Machines. Your Payments. Your System.

Satu sistem untuk mengelola operasional laundry self-service dengan kendali penuh di tangan pemilik bisnis.
