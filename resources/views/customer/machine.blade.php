<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $machine->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="container py-4" style="max-width: 430px;">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <p class="text-secondary mb-1">{{ $machine->category->name }}</p>
                <h1 class="h4 mb-2">{{ $machine->name }}</h1>
                <div class="d-flex justify-content-between align-items-center rounded-3 p-3" style="background: var(--color-bg);">
                    <span>Status mesin</span>
                    <strong>{{ $machine->status === 'available' ? 'Siap' : $machine->status }}</strong>
                </div>
                @if ($usageSession)
                    <div class="mt-3">
                        <div id="session-state" class="alert {{ $usageSession->status === 'active' ? 'alert-success' : ($usageSession->status === 'pending_activation' ? 'alert-info' : 'alert-warning') }}">
                            @if ($usageSession->status === 'active')
                                Sesi aktif · sisa waktu <strong id="remaining-time">...</strong>
                            @elseif ($usageSession->status === 'pending_activation')
                                Pembayaran diterima · menunggu Smart Plug aktif
                            @elseif (in_array($usageSession->status, ['activation_failed', 'device_error']))
                                Aktivasi perangkat gagal: {{ $usageSession->failure_reason }}
                            @else
                                Sesi sedang diproses
                            @endif
                        </div>
                    </div>
                @endif
                <form id="pricing-form" class="mt-4">
                    <label class="form-label" for="amount">Nominal pembayaran</label>
                    <input id="amount" class="form-control" type="number" min="{{ $minimumAmount }}" @if ($maximumAmount > 0) max="{{ $maximumAmount }}" @endif step="1" required>
                    <button class="btn btn-primary rounded-pill w-100 mt-3" type="submit">Hitung durasi</button>
                </form>
                <div id="duration-result" class="alert alert-info mt-3 d-none" role="status"></div>
                <form method="POST" action="{{ route('customer.payment.store', ['token' => $machine->qr_token]) }}" class="mt-3">
                    @csrf
                    <input type="hidden" name="purpose" value="{{ $usageSession?->status === 'active' ? 'extension' : 'initial' }}">
                    <input type="hidden" name="amount" id="payment-amount">
                    <button id="pay-button" class="btn btn-primary rounded-pill w-100" type="submit" disabled>Buat pembayaran QRIS</button>
                </form>
            </div>
        </div>
    </main>
    <script>
        const sessionStatusUrl = @js(route('customer.machine.session', ['token' => $machine->qr_token]));
        let remainingSeconds = null;
        const formatRemaining = (seconds) => {
            const hours = Math.floor(seconds / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const rest = seconds % 60;
            return [hours, minutes, rest].map(value => String(value).padStart(2, '0')).join(':');
        };
        const refreshSession = async () => {
            const response = await fetch(sessionStatusUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;
            const data = await response.json();
            const state = document.querySelector('#session-state');
            if (data.status === 'active') {
                if (!state) window.location.reload();
                document.querySelector('input[name="purpose"]').value = 'extension';
                remainingSeconds = data.remaining_seconds;
                state.className = 'alert alert-success';
                state.innerHTML = 'Sesi aktif · sisa waktu <strong id="remaining-time"></strong>';
                document.querySelector('#remaining-time').textContent = formatRemaining(remainingSeconds);
            } else if (['activation_failed', 'device_error'].includes(data.status) && state) {
                state.className = 'alert alert-danger';
                state.textContent = 'Perangkat mengalami kendala. Silakan hubungi administrator.';
            } else if (data.status === 'pending_activation' && state) {
                state.className = 'alert alert-info';
                state.textContent = 'Pembayaran diterima · menunggu Smart Plug aktif';
            }
        };
        window.setInterval(() => {
            if (remainingSeconds !== null && remainingSeconds > 0) {
                remainingSeconds -= 1;
                const timer = document.querySelector('#remaining-time');
                if (timer) timer.textContent = formatRemaining(remainingSeconds);
            }
        }, 1000);
        window.setInterval(refreshSession, 5000);
        refreshSession();

        document.querySelector('#pricing-form').addEventListener('submit', async (event) => {
            event.preventDefault();
            const amount = document.querySelector('#amount').value;
            const result = document.querySelector('#duration-result');
            result.classList.add('d-none');

            const response = await fetch(@js(route('customer.machine.duration', ['token' => $machine->qr_token])) + '?amount=' + encodeURIComponent(amount), {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            if (!response.ok) {
                result.className = 'alert alert-danger mt-3';
                result.textContent = data.message;
                return;
            }

            result.className = 'alert alert-success mt-3';
            result.textContent = 'Durasi: ' + data.duration_minutes + ' menit';
            document.querySelector('#payment-amount').value = data.amount;
            document.querySelector('#pay-button').disabled = false;
        });
    </script>
</body>
</html>
