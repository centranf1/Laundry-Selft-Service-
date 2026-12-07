<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laundry Self-Service') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="welcome-body">
        <header class="welcome-nav">
            <a class="brand-lockup" href="{{ url('/') }}">
                <span class="brand-mark"><x-icon name="droplet" /></span>
                <span class="brand-copy"><strong>Laundry</strong><small>Self-service</small></span>
            </a>
            <a class="btn btn-outline-primary" href="{{ route('login') }}">Masuk admin <x-icon name="arrow" /></a>
        </header>

        <main class="welcome-main">
            <section class="welcome-hero">
                <div class="welcome-copy">
                    <span class="welcome-pill"><span class="welcome-pill-dot"></span> Pengelolaan laundry mandiri</span>
                    <h1>Operasional laundry, <span>lebih sederhana.</span></h1>
                    <p>Kelola mesin, sesi, pembayaran, dan laporan dari satu dashboard. Pelanggan cukup memindai QR pada mesin untuk memulai.</p>
                    <div class="welcome-actions">
                        <a class="btn btn-primary" href="{{ route('login') }}">Masuk ke dashboard <x-icon name="arrow" /></a>
                        <span class="welcome-note">Untuk administrator bisnis laundry</span>
                    </div>
                </div>

                <div class="welcome-preview" aria-label="Ringkasan kemampuan sistem">
                    <div class="preview-topline">
                        <div>
                            <span class="eyebrow">OVERVIEW</span>
                            <h2>Operasional harian</h2>
                        </div>
                        <span class="preview-live"><span></span> Sistem</span>
                    </div>
                    <div class="preview-metrics">
                        <div class="preview-metric"><span>Mesin</span><strong><x-icon name="machine" /> Terpantau</strong></div>
                        <div class="preview-metric"><span>Pembayaran</span><strong><x-icon name="receipt" /> QRIS</strong></div>
                        <div class="preview-metric"><span>Sesi</span><strong><x-icon name="session" /> Terjadwal</strong></div>
                    </div>
                    <div class="preview-timeline">
                        <span class="timeline-line"></span>
                        <div class="timeline-step"><span class="timeline-icon"><x-icon name="check" /></span><div><strong>Pindai QR mesin</strong><small>Pilih nominal dan durasi</small></div><span class="timeline-time">01</span></div>
                        <div class="timeline-step"><span class="timeline-icon"><x-icon name="receipt" /></span><div><strong>Bayar dengan QRIS</strong><small>Status pembayaran diverifikasi</small></div><span class="timeline-time">02</span></div>
                        <div class="timeline-step"><span class="timeline-icon"><x-icon name="bolt" /></span><div><strong>Mesin mulai otomatis</strong><small>Waktu sesi dihitung server</small></div><span class="timeline-time">03</span></div>
                    </div>
                </div>
            </section>

            <section class="welcome-features" aria-label="Fitur utama">
                <article class="welcome-feature">
                    <span class="feature-icon"><x-icon name="machine" /></span>
                    <div><h2>Mesin terorganisir</h2><p>Kelola kategori, QR permanen, status, dan koneksi Smart Plug.</p></div>
                </article>
                <article class="welcome-feature">
                    <span class="feature-icon"><x-icon name="receipt" /></span>
                    <div><h2>Pembayaran tercatat</h2><p>Pantau transaksi, sesi pelanggan, dan rekap pendapatan.</p></div>
                </article>
                <article class="welcome-feature">
                    <span class="feature-icon"><x-icon name="shield" /></span>
                    <div><h2>Kontrol dari server</h2><p>Timer sesi dan verifikasi status tidak bergantung pada browser pelanggan.</p></div>
                </article>
            </section>
        </main>

        <footer class="welcome-footer">
            <span>© {{ now()->year }} Laundry Self-Service</span>
            <span>Pengelolaan mandiri, terpantau dalam satu tempat.</span>
        </footer>
    </body>
</html>
