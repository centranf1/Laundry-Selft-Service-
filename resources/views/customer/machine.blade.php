<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $machine->name }} · Laundry Self-Service</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @php
            $statusLabels = [
                'available' => 'Siap digunakan',
                'in_use' => 'Sedang digunakan',
                'offline' => 'Tidak terhubung',
                'maintenance' => 'Dalam pemeliharaan',
            ];
            $sessionStatusLabels = [
                'active' => 'Sesi sedang berjalan',
                'pending_activation' => 'Menunggu mesin aktif',
                'ending' => 'Sesi sedang diakhiri',
                'activation_failed' => 'Mesin belum dapat diaktifkan',
                'device_error' => 'Mesin membutuhkan bantuan',
            ];
            $canPay = $usageSession?->status === 'active'
                || (! $usageSession && $machine->status === 'available');
        @endphp

        <main class="customer-page">
            <div class="page-shell">
                <a class="brand-lockup customer-brand" href="{{ url('/') }}">
                    <span class="brand-mark"><x-icon name="droplet" /></span>
                    <span class="brand-copy"><strong>Laundry</strong><small>Self-service</small></span>
                </a>

                <section class="card customer-card">
                    <div class="d-flex align-items-center gap-2 text-secondary small mb-2">
                        <x-icon name="machine" />
                        <span>{{ $machine->category->name }}</span>
                        <span aria-hidden="true">·</span>
                        <span>{{ $machine->code }}</span>
                    </div>
                    <h1 class="customer-machine-name">{{ $machine->name }}</h1>

                    <div class="customer-status mb-3">
                        <span class="small text-secondary">Status mesin</span>
                        <strong>{{ $statusLabels[$machine->status] ?? 'Status belum diketahui' }}</strong>
                    </div>

                    @if ($usageSession)
                        <div
                            id="session-state"
                            class="alert {{ $usageSession->status === 'active' ? 'alert-success' : (in_array($usageSession->status, ['activation_failed', 'device_error']) ? 'alert-danger' : 'alert-info') }}"
                            role="status"
                            aria-live="polite"
                            data-status="{{ $usageSession->status }}"
                        >
                            @if ($usageSession->status === 'active')
                                <x-icon name="session" />
                                <span>Sesi sedang berjalan · sisa waktu <strong id="remaining-time" class="tabular-nums">--:--:--</strong></span>
                            @elseif ($usageSession->status === 'pending_activation')
                                <x-icon name="session" />
                                <span>Pembayaran diterima · {{ $sessionStatusLabels[$usageSession->status] }}</span>
                            @elseif (in_array($usageSession->status, ['activation_failed', 'device_error']))
                                <x-icon name="warning" />
                                <span>{{ $sessionStatusLabels[$usageSession->status] }}. Silakan hubungi petugas.</span>
                            @else
                                <x-icon name="session" />
                                <span>{{ $sessionStatusLabels[$usageSession->status] ?? 'Sesi sedang diproses' }}</span>
                            @endif
                        </div>
                    @endif

                    <div id="session-network" class="small text-warning mb-3 d-none" role="status" aria-live="polite">
                        Koneksi terputus. Status sesi akan diperiksa kembali.
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <x-icon name="warning" />
                            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="d-flex align-items-center gap-3 mt-4 mb-3">
                        <span class="customer-step">1</span>
                        <div>
                            <strong class="d-block">Pilih nominal</strong>
                            <span class="small text-secondary">Durasi dihitung dari tarif mesin.</span>
                        </div>
                    </div>

                    <form id="pricing-form">
                        <label class="form-label" for="amount">Nominal pembayaran (Rp)</label>
                        <input
                            id="amount"
                            class="form-control form-control-lg tabular-nums"
                            type="number"
                            inputmode="numeric"
                            min="{{ $minimumAmount }}"
                            @if ($maximumAmount > 0) max="{{ $maximumAmount }}" @endif
                            step="1"
                            placeholder="Contoh: 10.000"
                            aria-describedby="amount-help"
                            required
                        >
                        <div id="amount-help" class="form-text text-secondary mt-2">
                            Minimum Rp {{ number_format($minimumAmount, 0, ',', '.') }}
                            @if ($maximumAmount > 0)
                                · Maksimum Rp {{ number_format($maximumAmount, 0, ',', '.') }}
                            @endif
                        </div>
                        <button id="calculate-button" class="btn btn-outline-primary w-100 mt-3" type="submit">
                            Hitung durasi
                        </button>
                    </form>

                    <div id="duration-result" class="alert alert-success mt-3 d-none" role="status" aria-live="polite"></div>
                    <div id="duration-error" class="alert alert-danger mt-3 d-none" role="alert" aria-live="polite"></div>

                    <div class="d-flex align-items-center gap-3 mt-4 mb-3">
                        <span class="customer-step">2</span>
                        <div>
                            <strong class="d-block">Bayar dengan QRIS</strong>
                            <span class="small text-secondary">Mesin mulai setelah pembayaran terverifikasi.</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('customer.payment.store', ['token' => $machine->qr_token]) }}">
                        @csrf
                        <input type="hidden" name="purpose" value="{{ $usageSession?->status === 'active' ? 'extension' : 'initial' }}">
                        <input type="hidden" name="amount" id="payment-amount">
                        <button id="pay-button" class="btn btn-primary w-100" type="submit" disabled>
                            {{ $usageSession?->status === 'active' ? 'Lanjutkan sesi dengan QRIS' : 'Buat pembayaran QRIS' }}
                        </button>
                    </form>
                    @unless ($canPay)
                        <p id="payment-availability-note" class="small text-secondary text-center mt-3 mb-0">Pembayaran tersedia saat mesin siap atau sesi sedang berjalan.</p>
                    @endunless
                </section>

                <p class="small text-secondary text-center mt-3 mb-0">Pembayaran diproses dengan aman melalui QRIS.</p>
            </div>
        </main>

        <script>
            const sessionStatusUrl = @js(route('customer.machine.session', ['token' => $machine->qr_token]));
            const sessionState = document.querySelector('#session-state');
            const sessionNetwork = document.querySelector('#session-network');
            const amountInput = document.querySelector('#amount');
            const paymentAmount = document.querySelector('#payment-amount');
            const payButton = document.querySelector('#pay-button');
            const calculateButton = document.querySelector('#calculate-button');
            const durationResult = document.querySelector('#duration-result');
            const durationError = document.querySelector('#duration-error');
            let paymentsEnabled = @js($canPay);
            let remainingSeconds = null;

            const formatRemaining = (seconds) => {
                const hours = Math.floor(seconds / 3600);
                const minutes = Math.floor((seconds % 3600) / 60);
                const rest = seconds % 60;
                return [hours, minutes, rest].map(value => String(value).padStart(2, '0')).join(':');
            };

            const setSessionMessage = (status, message, variant) => {
                if (!sessionState) return;
                sessionState.className = `alert alert-${variant}`;
                sessionState.replaceChildren();
                const indicator = document.createElement('span');
                indicator.className = 'session-indicator';
                indicator.setAttribute('aria-hidden', 'true');
                const text = document.createElement('span');
                text.textContent = message;
                sessionState.append(indicator, text);
                sessionState.dataset.status = status;
            };

            const refreshSession = async () => {
                try {
                    const response = await fetch(sessionStatusUrl, { headers: { Accept: 'application/json' } });
                    if (!response.ok) throw new Error('Status sesi tidak tersedia.');
                    const data = await response.json();
                    sessionNetwork?.classList.add('d-none');

                    if (data.status === 'active') {
                        if (!sessionState) {
                            window.location.reload();
                            return;
                        }
                        document.querySelector('input[name="purpose"]').value = 'extension';
                        paymentsEnabled = true;
                        document.querySelector('#payment-availability-note')?.classList.add('d-none');
                        remainingSeconds = data.remaining_seconds;
                        setSessionMessage('active', 'Sesi sedang berjalan · sisa waktu', 'success');
                        const message = sessionState.querySelector('span:last-child');
                        const timer = document.createElement('strong');
                        timer.id = 'remaining-time';
                        timer.className = 'tabular-nums';
                        timer.textContent = formatRemaining(remainingSeconds);
                        message.append(' ', timer);
                    } else if (data.status === 'pending_activation') {
                        setSessionMessage('pending_activation', 'Pembayaran diterima · menunggu mesin aktif.', 'info');
                    } else if (['activation_failed', 'device_error'].includes(data.status)) {
                        paymentsEnabled = false;
                        payButton.disabled = true;
                        setSessionMessage(data.status, 'Mesin membutuhkan bantuan petugas.', 'danger');
                    } else if (data.status === 'ending') {
                        paymentsEnabled = false;
                        payButton.disabled = true;
                        setSessionMessage('ending', 'Sesi sedang diakhiri. Mohon tunggu.', 'warning');
                    } else if (data.status === 'idle' && sessionState && ['active', 'ending'].includes(sessionState.dataset.status)) {
                        window.location.reload();
                    }
                } catch {
                    sessionNetwork?.classList.remove('d-none');
                }
            };

            if (sessionState?.dataset.status === 'active') {
                refreshSession();
            }

            window.setInterval(() => {
                if (remainingSeconds !== null && remainingSeconds > 0) {
                    remainingSeconds -= 1;
                    const timer = document.querySelector('#remaining-time');
                    if (timer) timer.textContent = formatRemaining(remainingSeconds);
                } else if (remainingSeconds === 0) {
                    refreshSession();
                }
            }, 1000);
            window.setInterval(refreshSession, 5000);
            refreshSession();

            amountInput.addEventListener('input', () => {
                paymentAmount.value = '';
                payButton.disabled = true;
                durationResult.classList.add('d-none');
                durationError.classList.add('d-none');
            });

            document.querySelector('#pricing-form').addEventListener('submit', async (event) => {
                event.preventDefault();
                if (!paymentsEnabled) return;

                durationError.classList.add('d-none');
                durationResult.classList.add('d-none');
                calculateButton.disabled = true;
                calculateButton.textContent = 'Menghitung…';

                try {
                    const url = @js(route('customer.machine.duration', ['token' => $machine->qr_token]));
                    const response = await fetch(`${url}?amount=${encodeURIComponent(amountInput.value)}`, {
                        headers: { Accept: 'application/json' },
                    });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message ?? 'Nominal belum dapat dihitung.');

                    paymentAmount.value = data.amount;
                    payButton.disabled = false;
                    durationResult.textContent = `Nominal Rp ${new Intl.NumberFormat('id-ID').format(data.amount)} memberikan durasi ${data.duration_minutes} menit.`;
                    durationResult.classList.remove('d-none');
                } catch (error) {
                    durationError.textContent = error instanceof Error ? error.message : 'Koneksi terganggu. Coba kembali.';
                    durationError.classList.remove('d-none');
                } finally {
                    calculateButton.disabled = false;
                    calculateButton.textContent = 'Hitung durasi';
                }
            });
        </script>
    </body>
</html>
