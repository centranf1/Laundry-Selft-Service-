<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Pembayaran QRIS · Laundry Self-Service</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <main class="customer-page">
            <div class="page-shell">
                <a class="brand-lockup customer-brand" href="{{ route('customer.machine.show', ['token' => $token]) }}">
                    <span class="brand-mark"><x-icon name="droplet" /></span>
                    <span class="brand-copy"><strong>Laundry</strong><small>Pembayaran aman</small></span>
                </a>

                <section class="card customer-card text-center">
                    <span class="customer-step mx-auto mb-3">2</span>
                    <p class="page-kicker mb-1">PEMBAYARAN</p>
                    <h1 class="h3 mb-2">Pindai QRIS</h1>
                    <p class="text-secondary mb-4">Selesaikan pembayaran melalui aplikasi mobile banking atau e-wallet Anda.</p>

                    @if ($transaction->qr_url || $qrImageDataUri)
                        <img
                            class="payment-qr"
                            src="{{ $transaction->qr_url ?: $qrImageDataUri }}"
                            alt="Kode QRIS untuk pembayaran Rp {{ number_format($transaction->amount, 0, ',', '.') }}"
                            referrerpolicy="no-referrer"
                        >
                    @elseif ($transaction->qr_string)
                        <p class="alert alert-warning text-start" role="status">Kode QR belum dapat ditampilkan. Salin referensi QRIS berikut dan hubungi petugas untuk bantuan.</p>
                        <div class="payment-reference text-start">{{ $transaction->qr_string }}</div>
                    @else
                        <div class="empty-state">
                            <x-icon name="warning" />
                            <p class="mb-0">Kode QR belum tersedia. Muat ulang halaman beberapa saat lagi.</p>
                        </div>
                    @endif

                    <div class="my-4">
                        <span class="small text-secondary d-block">Total pembayaran</span>
                        <strong class="h2 d-block mt-1 mb-0 tabular-nums">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                        <span class="small text-secondary">{{ $transaction->duration_minutes }} menit waktu mesin</span>
                    </div>

                    <div id="payment-status" class="alert alert-info text-start" role="status" aria-live="polite">
                        <span class="session-indicator" aria-hidden="true"></span>
                        <span>Menunggu konfirmasi pembayaran…</span>
                    </div>
                    <p id="payment-expiry" class="small text-secondary mb-3">
                        @if ($transaction->expires_at)
                            Pembayaran berlaku sampai {{ $transaction->expires_at->format('d/m/Y H:i') }}.
                        @endif
                    </p>

                    <div class="d-grid gap-2">
                        <button id="refresh-payment" class="btn btn-outline-primary" type="button">Periksa status pembayaran</button>
                        <a class="btn btn-outline-secondary" href="{{ route('customer.machine.show', ['token' => $token]) }}">Kembali ke mesin</a>
                    </div>
                    <p class="payment-reference mt-3 mb-0 text-start">
                        Referensi transaksi: <span>{{ $transaction->external_id }}</span>
                    </p>
                </section>

                <p class="small text-secondary text-center mt-3 mb-0">Jangan tutup halaman ini sebelum pembayaran terkonfirmasi.</p>
            </div>
        </main>

        <script>
            const statusUrl = @js(route('customer.payment.status', ['token' => $token, 'transaction' => $transaction]));
            const machineUrl = @js(route('customer.machine.show', ['token' => $token]));
            const statusElement = document.querySelector('#payment-status');
            const refreshButton = document.querySelector('#refresh-payment');
            const finalStatuses = ['paid', 'expired', 'failed', 'cancel'];
            let currentStatus = @js($transaction->status);

            const showStatus = (message, variant) => {
                statusElement.className = `alert alert-${variant} text-start`;
                statusElement.replaceChildren();
                const indicator = document.createElement('span');
                indicator.className = 'session-indicator';
                indicator.setAttribute('aria-hidden', 'true');
                const text = document.createElement('span');
                text.textContent = message;
                statusElement.append(indicator, text);
            };

            const checkPayment = async () => {
                refreshButton.disabled = true;
                refreshButton.textContent = 'Memeriksa…';

                try {
                    const response = await fetch(statusUrl, { headers: { Accept: 'application/json' } });
                    const data = await response.json();
                    if (!response.ok) {
                        showStatus(data.error ?? 'Status belum dapat diperiksa. Coba kembali beberapa saat lagi.', 'warning');
                        return;
                    }

                    currentStatus = data.status;
                    if (currentStatus === 'paid') {
                        showStatus('Pembayaran berhasil. Menyiapkan sesi mesin…', 'success');
                        window.setTimeout(() => { window.location.href = machineUrl; }, 1800);
                    } else if (['expired', 'failed', 'cancel'].includes(currentStatus)) {
                        showStatus('Pembayaran tidak berhasil. Kembali ke halaman mesin untuk mencoba lagi.', 'danger');
                    } else {
                        showStatus('Menunggu konfirmasi pembayaran…', 'info');
                    }
                } catch {
                    showStatus('Koneksi terganggu. Status pembayaran akan diperiksa kembali.', 'warning');
                } finally {
                    refreshButton.disabled = finalStatuses.includes(currentStatus);
                    refreshButton.textContent = refreshButton.disabled ? 'Pembayaran selesai' : 'Periksa status pembayaran';
                }
            };

            refreshButton.addEventListener('click', checkPayment);
            checkPayment();
            window.setInterval(() => {
                if (!finalStatuses.includes(currentStatus)) checkPayment();
            }, 5000);
        </script>
    </body>
</html>
