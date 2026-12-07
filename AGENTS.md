# AGENTS.md — Laundry Self-Service Management System

Dokumen ini mengatur perilaku agent AI yang mengembangkan produk ini dari nol sampai siap deployment. Baca seluruh dokumen sebelum menulis kode. Jika ada konflik antara dokumen ini dan permintaan sementara, tanyakan dulu sebelum mengubah arah.

---

## 1. Tujuan Produk

Aplikasi web berbasis **Laravel + MySQL** untuk mengelola laundry self-service:

- Pelanggan memindai QR Code mesin, membayar via QRIS, lalu mesin aktif otomatis selama durasi yang dibeli.
- Pelanggan dapat menambah waktu selama sesi aktif.
- Timer berjalan di server dan mematikan mesin melalui Smart Plug (Tuya Cloud API) saat waktu habis.
- Pemilik bisnis mengelola mesin, perangkat, tarif, transaksi, sesi, dan laporan dari dashboard admin.

Sumber kebenaran fitur adalah dokumen *Laundry Self-Service Management System* (README produk). Jika fitur tidak ada di sana, jangan menambahkannya tanpa persetujuan.

---

## 2. Prinsip Wajib

1. **Lengkap, bukan kerangka.** Setiap fitur yang dibuat harus berfungsi end-to-end: UI → validasi → backend → database → integrasi → respons ke pengguna. Dilarang meninggalkan tombol, route, halaman, atau job yang kosong atau `TODO`.
2. **Tanpa hardcode.** Tidak boleh ada:
   - Kredensial, token, API key, atau secret di kode/repo.
   - Jumlah mesin, jumlah koneksi Tuya, atau jumlah perangkat yang dibatasi di kode.
   - Tarif, nominal minimum/maksimum, nama bisnis, URL, atau ID perangkat tertentu di kode.
   - Nilai konfigurasi yang seharusnya bisa diubah admin wajib masuk ke database (dikelola via dashboard) atau `.env` (untuk infrastruktur).
   - Mock data yang masih dipakai di jalur produksi.
3. **Jangan menebak API eksternal.** Endpoint, parameter, dan format webhook Tuya Cloud dan payment gateway QRIS harus diverifikasi dari dokumentasi resmi (gunakan WebSearch/WebFetch). Pisahkan dengan adapter/interface agar penyedia bisa diganti.
4. **Rapi sebelum banyak.** Lebih baik sedikit kode yang bersih dan teruji daripada banyak kode setengah jadi.
5. **Dokumentasi secukupnya.** Tulis dokumentasi hanya untuk hal yang tidak bisa dibaca dari kode. Jangan mengulang isi kode di dokumen. Lihat bagian 9.
6. **Jujur tentang status.** Jika ada bagian yang belum bisa diselesaikan (misalnya kredensial Tuya belum tersedia untuk test), laporkan secara eksplisit dan jangan menandainya selesai.

---

## 3. Stack Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel (versi LTS terbaru yang stabil) |
| Database | MySQL 8+ |
| Frontend | Blade, HTML5, CSS3, Bootstrap 5 (sebagai basis grid & komponen, dengan layer tema Apple-style) |
| JavaScript | Vanilla JS + AJAX (Fetch API). Tidak perlu framework SPA. |
| Grafik | Chart.js |
| Tabel | DataTables (server-side processing untuk tabel besar) |
| QR Code | Library QR generator PHP (paket Composer resmi yang aktif dirawat) |
| Antrian | Laravel Queue (driver `database` atau `redis`, dikonfigurasi via env) |
| Penjadwalan | Laravel Scheduler |
| Testing | PHPUnit / Pest, Laravel Dusk untuk alur UI kritikal |

Tambahkan dependensi baru hanya jika benar-benar diperlukan dan tulis alasannya di commit message.

---

## 4. Desain Visual: Apple-Style Modern

Semua halaman (pelanggan maupun admin) mengikuti gaya ini.

**Prinsip:** bersih, lapang, hierarki jelas, animasi halus, tidak ramai.

**Design tokens** — definisikan sebagai CSS custom properties di satu file (`resources/css/tokens.css`), jangan tulis warna langsung di komponen:

```css
:root {
  --color-bg: #F5F5F7;
  --color-surface: #FFFFFF;
  --color-text: #1D1D1F;
  --color-text-secondary: #6E6E73;
  --color-accent: #0071E3;
  --color-success: #34C759;
  --color-warning: #FF9F0A;
  --color-danger: #FF3B30;
  --color-border: rgba(0, 0, 0, 0.08);

  --radius-sm: 10px;
  --radius-md: 14px;
  --radius-lg: 20px;

  --shadow-card: 0 1px 2px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.06);

  --font-stack: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Inter", "Segoe UI", Roboto, sans-serif;
}

@media (prefers-color-scheme: dark) {
  :root {
    --color-bg: #000000;
    --color-surface: #1C1C1E;
    --color-text: #F5F5F7;
    --color-text-secondary: #98989D;
    --color-border: rgba(255,255,255,.1);
  }
}
```

**Aturan komponen:**
- Kartu: `--color-surface`, `--radius-lg`, `--shadow-card`, tanpa border tebal.
- Tombol utama: pill (`border-radius: 980px`), warna accent, tinggi minimal 44px (target sentuh mobile).
- Input: latar abu terang, radius `--radius-md`, fokus dengan ring accent tipis.
- Tipografi: hierarki jelas dengan ukuran dan berat font, bukan dengan warna mencolok. Angka pada dashboard memakai `font-variant-numeric: tabular-nums`.
- Navigasi admin: sidebar ringan dengan ikon, pada mobile menjadi bottom bar atau drawer.
- Efek kaca (`backdrop-filter: blur`) hanya untuk header atau modal, jangan untuk seluruh halaman.
- Animasi: transisi 200–300ms dengan easing standar. Hormati `prefers-reduced-motion`.
- Halaman pelanggan wajib *mobile-first*; setiap halaman harus diuji pada lebar 375px.
- Jangan memakai emoji sebagai ikon UI. Gunakan set ikon SVG yang konsisten (mis. Lucide atau Heroicons, salin SVG ke repo).

Gunakan skill `frontend-design` jika tersedia untuk menjaga konsistensi.

---

## 5. Arsitektur

### 5.1 Pemisahan lapisan
- **Controller** tipis: validasi (Form Request), panggil service, kembalikan response.
- **Service** berisi logika bisnis (pembayaran, sesi, durasi).
- **Repository** opsional, hanya jika query kompleks dan dipakai di banyak tempat.
- **Adapter** untuk layanan eksternal:
  - `App\Contracts\PaymentGateway` dengan implementasi per provider.
  - `App\Contracts\SmartDeviceController` dengan implementasi `TuyaCloudController`.
- Binding interface dilakukan di Service Provider. Mengganti provider tidak boleh menyentuh service bisnis.

### 5.2 Struktur folder (acuan)
```
app/
  Contracts/            # interface PaymentGateway, SmartDeviceController
  Services/
    Payment/            # implementasi provider + PaymentService
    Device/             # TuyaCloudController, DeviceCommandService
    Session/            # SessionService, TimerService
    Pricing/            # PricingService (hitung durasi dari nominal)
  Http/
    Controllers/Customer/
    Controllers/Admin/
    Requests/
  Jobs/                 # SendDeviceCommand, ExpireSession, ProcessPaymentWebhook
  Models/
  Policies/
  Console/Commands/
resources/
  css/tokens.css
  css/app.css
  js/
  views/customer/
  views/admin/
database/migrations/
database/seeders/       # hanya data awal non-sensitif (mis. role default)
tests/Feature/
tests/Unit/
docs/                   # lihat bagian 9
```

### 5.3 Model data utama
- `users` (admin) dengan role dan permission.
- `machine_categories`, `machines` (QR token unik, `status`, `category_id`).
- `smart_connections` (kredensial Tuya terenkripsi, banyak baris diperbolehkan).
- `smart_devices` (terhubung ke `machines` dengan relasi **satu-ke-satu** dan `unique` pada kolom foreign key; `connectivity_status` dan `power_status` disimpan terpisah).
- `device_function_maps` (pemetaan kode fungsi ON/OFF per model perangkat).
- `pricing_rules` (berdasarkan durasi, kategori, atau mesin tertentu, dengan prioritas).
- `payment_gateways` (konfigurasi provider, kredensial terenkripsi, aktif/tidak).
- `transactions` (`external_id` unik, `status`, `amount`, `purpose`: `initial` atau `extension`).
- `payment_events` (log webhook mentah, `event_id` unik untuk deduplikasi).
- `usage_sessions` (`machine_id`, `started_at`, `ends_at`, `status`, `version` untuk optimistic lock).
- `device_commands` (log perintah dan respons, `attempts`, `status`).
- `audit_logs` (aksi admin).
- `settings` (key-value untuk konfigurasi sistem yang bisa diubah admin).

Semua tabel memakai migration. Jangan mengedit migration yang sudah pernah dijalankan di environment bersama; buat migration baru.

---

## 6. Aturan Bisnis Kritis

### 6.1 Pembayaran
- Setiap pembuatan transaksi QRIS menghasilkan `external_id` unik dan record `transactions` berstatus `pending`.
- Status final hanya diubah oleh **backend setelah verifikasi** (webhook yang ditandatangani atau cek status via API resmi). Frontend tidak pernah menjadi sumber kebenaran pembayaran.
- Webhook wajib: verifikasi signature, simpan ke `payment_events`, deduplikasi berdasarkan `event_id`, lalu proses di job antrian dalam transaksi DB.
- Idempotensi: memproses event yang sama dua kali tidak boleh menambah durasi dua kali. Gunakan `lockForUpdate()` atau unique constraint.
- Nominal yang dibayar harus cocok dengan nominal transaksi di server, bukan dari request klien.

### 6.2 Perhitungan durasi
- `PricingService` menghitung durasi dari nominal berdasarkan aturan aktif untuk mesin tersebut (prioritas: mesin > kategori > default).
- Hasil perhitungan disimpan di transaksi (snapshot tarif), sehingga perubahan tarif tidak mengubah transaksi lama.
- Pembulatan dan batas minimum/maksimum diambil dari konfigurasi, bukan konstanta.

### 6.3 Sesi dan timer
- `ends_at` disimpan di DB dengan waktu server (UTC). Sisa waktu dihitung dari server, bukan dari jam browser.
- Penambahan waktu saat sesi aktif: `ends_at = ends_at + durasi_tambahan`, dilakukan dalam transaksi DB dengan `lockForUpdate()`.
- Jika sesi sudah berakhir saat pembayaran tambahan diverifikasi, buat sesi baru.
- Penjadwal memeriksa sesi yang sudah lewat `ends_at` dan menjadwalkan job `SendDeviceCommand` (OFF). Job ini harus idempoten.
- Satu mesin hanya boleh punya satu sesi aktif. Enforce dengan constraint atau logika terkunci.

### 6.4 Perangkat (Tuya)
- Satu mesin = satu Smart Plug. Satu Smart Plug hanya boleh terhubung ke satu mesin (`unique` di DB dan validasi di service).
- Semua perintah ke Tuya dikirim melalui queue, dicatat di `device_commands`, dan diulang dengan backoff bila gagal. Setelah batas percobaan, status menjadi `failed` dan muncul di dashboard admin.
- Status konektivitas (online/offline) dan status daya (on/off) disimpan terpisah dan tidak saling menimpa.
- Token Tuya di-cache dan diperbarui otomatis saat kedaluwarsa.
- Jika Tuya tidak terjangkau saat sesi dimulai, transaksi tetap tercatat dan admin mendapat peringatan; sesi tidak boleh diam-diam dianggap berjalan.

### 6.5 Sistem bisa dikembangkan tanpa batas
- Jumlah koneksi Tuya, mesin, dan provider pembayaran tidak boleh dibatasi oleh konstanta atau enum tetap. Gunakan tabel dan relasi.

---

## 7. Keamanan

- Autentikasi admin dengan Laravel Breeze/Fortify atau setara; wajib 2FA opsional yang bisa diaktifkan.
- Hak akses dengan Policy/Gate. Setiap route admin dilindungi middleware dan policy.
- Kredensial integrasi (Tuya, QRIS) dienkripsi dengan `Crypt` (APP_KEY) sebelum disimpan.
- QR token minimal 32 karakter acak (`Str::random` atau `random_bytes`), tidak berurutan.
- Rate limiting pada endpoint publik (pembuatan transaksi, cek status).
- CSRF aktif untuk semua form; webhook dikecualikan hanya dengan verifikasi signature.
- Semua input divalidasi di Form Request. Output di-escape di Blade (`{{ }}`).
- Audit log untuk setiap perubahan konfigurasi, tarif, perangkat, dan kredensial.
- Log tidak boleh mencetak kredensial, token, atau data kartu.

---

## 8. Alur Kerja Agent: Dari Awal Sampai Deployment

Kerjakan fase berurutan. Jangan lanjut ke fase berikutnya sebelum fase saat ini lulus **definition of done**-nya.

### Fase 0 — Persiapan
- Verifikasi versi PHP, Composer, MySQL yang tersedia.
- Buat repositori dengan `.gitignore`, `.editorconfig`, `README.md` singkat, `.env.example`.
- Inisialisasi Laravel, konfigurasi database, dan jalankan test kosong yang lolos.

**DoD:** `composer install`, `php artisan migrate`, dan `php artisan test` berjalan tanpa error.

### Fase 1 — Fondasi
- Autentikasi admin, role & permission, layout admin dengan design tokens.
- Modul pengaturan sistem (`settings`) dan audit log.
- Seeder role default saja.

**DoD:** admin bisa login, logout, dan melihat halaman dengan tema Apple-style; aksi tercatat di audit log.

### Fase 2 — Mesin, Kategori, dan QR
- CRUD kategori dan mesin, dengan DataTables server-side.
- Generator QR permanen per mesin, dapat diunduh/dicetak.
- Halaman publik pelanggan dari QR token (status mesin, tarif, form nominal).

**DoD:** membuat mesin → QR tercetak → pindai QR membuka halaman mesin yang benar pada HP.

### Fase 3 — Tarif
- CRUD aturan tarif dengan prioritas (mesin > kategori > default).
- `PricingService` dengan unit test lengkap untuk semua kombinasi aturan dan batas nominal.

**DoD:** input nominal di halaman pelanggan menampilkan durasi yang benar sesuai aturan aktif.

### Fase 4 — Integrasi Pembayaran
- Interface `PaymentGateway` + satu implementasi provider QRIS yang sudah diverifikasi dari dokumentasi resmi.
- Pembuatan transaksi, tampilan QR pembayaran, halaman status yang polling via AJAX.
- Endpoint webhook dengan verifikasi signature, deduplikasi, dan job antrian.
- Test untuk: webhook valid, webhook duplikat, signature salah, pembayaran kedaluwarsa.

**DoD:** pembayaran sandbox berhasil mengubah status transaksi menjadi `paid` hanya lewat webhook/API, dan event duplikat tidak mengubah apa pun.

### Fase 5 — Integrasi Tuya dan Perangkat
- CRUD koneksi Tuya (banyak baris), kredensial terenkripsi, tombol tes koneksi.
- Registrasi Smart Plug, pemetaan fungsi ON/OFF per model, pemetaan 1:1 ke mesin.
- `TuyaCloudController` dengan cache token, retry, dan logging ke `device_commands`.
- Monitoring konektivitas dan status daya di dashboard.

**DoD:** tombol ON/OFF di dashboard benar-benar menggerakkan perangkat sandbox dan respons tercatat. Jika kredensial belum tersedia, fase ini ditandai *blocked* dan dilaporkan, tidak ditandai selesai.

### Fase 6 — Sesi, Timer, dan Tambah Waktu
- `SessionService` dengan aktivasi setelah pembayaran verified.
- Job ekspirasi dan scheduler, dengan lock agar tidak double-run.
- Alur tambah waktu dari QR yang sama saat sesi aktif.
- Halaman pelanggan menampilkan sisa waktu dari server.
- Halaman admin sesi aktif dan riwayat.

**DoD:** test simulasi (dengan waktu yang bisa dikontrol) memastikan mesin ON saat mulai, ditambah saat extend, dan OFF tepat saat habis, termasuk ketika browser pelanggan ditutup.

### Fase 7 — Transaksi, Laporan, Dashboard
- Daftar transaksi dengan filter dan status.
- Dashboard: pendapatan, jumlah transaksi, status mesin, grafik Chart.js dari data nyata.
- Laporan rekap per periode, dengan ekspor CSV.

**DoD:** angka di dashboard sama dengan hasil query laporan untuk periode yang sama (diuji dengan data seed uji, bukan data hardcode di view).

### Fase 8 — Hardening dan QA
- Audit kode: cari sisa `TODO`, `dd(`, `dump(`, kredensial, angka ajaib, dan route tanpa controller.
- Uji alur end-to-end: scan → bayar → aktif → extend → habis → mati.
- Uji responsif 375px dan 1280px, mode terang dan gelap.
- Uji concurrency: dua webhook bersamaan, dua extend bersamaan.
- Pastikan `php artisan route:list` tidak memuat route mati.

**DoD:** semua test hijau, tidak ada temuan kritikal, daftar temuan minor terdokumentasi.

### Fase 9 — Deployment
- Siapkan `.env.production` template (tanpa nilai rahasia), HTTPS wajib.
- Jalankan `php artisan config:cache`, `route:cache`, `view:cache`, `optimize`.
- Pastikan queue worker (supervisor atau service platform) dan scheduler (`schedule:run` tiap menit) aktif.
- Migrasi database, buat admin pertama lewat command, bukan seeder dengan password tetap.
- Checklist deployment (lihat bagian 10) harus dicentang seluruhnya.

**DoD:** checklist deployment lengkap, smoke test di server target lolos.

---

## 9. Dokumentasi

Tujuan: cukup untuk orang baru menjalankan dan memahami sistem, tanpa mengulang kode.

Hanya tiga dokumen yang diperlukan:

1. `README.md` — apa ini, cara install lokal dalam 10 langkah, cara menjalankan test. Maksimal sekitar 150 baris.
2. `docs/ARCHITECTURE.md` — diagram alur dan keputusan desain penting (kenapa adapter, kenapa ends_at di server, aturan satu mesin satu plug). Tanpa daftar file.
3. `docs/DEPLOYMENT.md` — langkah deployment dan checklist bagian 10.

Aturan dokumentasi:
- Jangan membuat dokumen per fitur, per modul, atau laporan progres di repo.
- Jangan menyalin tabel, route, atau daftar field yang sudah jelas di kode.
- Komentar kode hanya untuk *mengapa*, bukan *apa*. Docblock hanya pada kontrak interface publik.
- Setiap istilah harus konsisten: gunakan **mesin**, **Smart Plug**, **sesi**, **transaksi**, **tarif** di seluruh kode, UI, dan dokumen. Jangan campur dengan "device/unit/slot" di satu tempat dan "mesin" di tempat lain. Di kode, gunakan nama Inggris yang konsisten (`Machine`, `SmartDevice`, `UsageSession`, `Transaction`, `PricingRule`).
- Bahasa: UI dan dokumen pengguna dalam Bahasa Indonesia; kode, nama variabel, dan komentar teknis dalam Bahasa Inggris.
- Jika mengubah perilaku, perbarui dokumen yang terdampak di commit yang sama.

---

## 10. Checklist Deployment

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` baru dan tersimpan aman.
- [ ] HTTPS aktif; `APP_URL` benar; cookie `secure` dan `same_site` diatur.
- [ ] Database MySQL terpisah, user dengan hak minimum, backup otomatis terjadwal.
- [ ] Queue worker berjalan dan otomatis restart.
- [ ] Scheduler terpasang (`* * * * * php artisan schedule:run`).
- [ ] Webhook payment gateway terdaftar ke URL produksi dan signature terverifikasi.
- [ ] Kredensial Tuya dan payment gateway dimasukkan via dashboard, bukan di file.
- [ ] Admin pertama dibuat via command; password kuat; 2FA diaktifkan.
- [ ] Log error dan monitoring (mis. Sentry atau log platform) aktif.
- [ ] `config:cache`, `route:cache`, `view:cache` sudah dijalankan.
- [ ] Smoke test: scan QR → bayar sandbox → mesin ON → tunggu habis → mesin OFF.
- [ ] Rencana rollback tersedia.

Lingkungan yang didukung: VPS (Nginx/Apache + PHP-FPM), cloud server, atau Railway. Tidak ada kode yang bergantung pada satu platform.

---

## 11. Repositori dan Git

- Satu branch utama `main` yang selalu bisa di-deploy. Kerja di `feat/<nama>`, `fix/<nama>`, atau `chore/<nama>`.
- Commit kecil, satu tujuan per commit, pesan dalam Bahasa Inggris dengan format `type: deskripsi singkat` (mis. `feat: add usage session extension`).
- Jangan commit: `.env`, `vendor/`, `node_modules/`, `storage/*.key`, file upload, log, file build yang bisa digenerate, dan file IDE pribadi.
- Jangan commit file sementara, skrip debug, atau kode yang dikomentari.
- Setiap perubahan diuji sebelum commit (`php artisan test`, `pint` untuk format).
- Gunakan Laravel Pint untuk gaya kode; jangan menambahkan konfigurasi style baru.

---

## 12. Testing

- Setiap service bisnis (`PricingService`, `PaymentService`, `SessionService`, `DeviceCommandService`) punya unit/feature test.
- Setiap endpoint webhook punya test untuk skenario valid, duplikat, dan signature salah.
- Test tidak boleh bergantung pada jaringan asli. Gunakan `Http::fake()` untuk Tuya dan payment gateway, dengan fixture respons dari dokumentasi resmi.
- Gunakan `Carbon::setTestNow()` untuk test timer.
- Target: seluruh jalur uang dan jalur perangkat tercakup test. Angka persentase coverage bukan tujuan utama.

---

## 13. Larangan Keras

- Menandai fitur selesai padahal tombol, route, atau job belum berfungsi.
- Menggunakan data dummy atau mock di jalur produksi.
- Menyimpan rahasia di kode, `.env` yang dikomit, atau log.
- Menghardcode batas jumlah mesin, koneksi Tuya, provider, tarif, atau URL.
- Mengubah status pembayaran dari frontend atau dari request klien tanpa verifikasi backend.
- Menjalankan kontrol perangkat langsung dari controller tanpa lewat queue dan log.
- Membuat dokumen laporan, catatan, atau ringkasan progres di repo di luar `docs/` dan `README.md`.
- Mengganti stack (mis. ke framework frontend lain atau database lain) tanpa persetujuan.
- Menghapus data pelanggan atau transaksi melalui migration tanpa rencana eksplisit.

---

## 14. Cara Melapor ke Pengguna

Setiap akhir tahap, agent melaporkan dengan singkat:
- Apa yang selesai dan sudah diuji (sebutkan perintah test yang dijalankan).
- Apa yang diblokir dan oleh apa (mis. menunggu kredensial sandbox Tuya).
- Keputusan desain yang diambil dan alasannya, satu–dua kalimat.
- Langkah berikutnya.

Jangan mengulang seluruh isi dokumen atau kode dalam laporan.

Jika ada ambiguitas bisnis (mis. aturan pembulatan durasi, perilaku saat listrik mati di tengah sesi), tanyakan sebelum mengimplementasikan. Jika ambiguitas teknis kecil, pilih opsi paling sederhana, catat di commit message, dan lanjutkan.
