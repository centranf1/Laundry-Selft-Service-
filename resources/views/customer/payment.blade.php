<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran QRIS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="container py-4" style="max-width:430px;">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 text-center">
                <h1 class="h4">Pembayaran QRIS</h1>
                <p class="text-secondary">Nominal {{ number_format($transaction->amount, 0, ',', '.') }} IDR</p>
                @if ($transaction->qr_url)
                    <img class="img-fluid rounded-3" src="{{ $transaction->qr_url }}" alt="QRIS">
                @elseif ($transaction->qr_string)
                    <p class="small text-secondary">QRIS telah dibuat. Pindai kode dari aplikasi pembayaran.</p>
                @endif
                <div id="payment-status" class="alert alert-info mt-3">Menunggu pembayaran</div>
            </div>
        </div>
    </main>
    <script>
        const statusUrl = @js(route('customer.payment.status', ['token' => $token, 'transaction' => $transaction]));
        const statusElement = document.querySelector('#payment-status');
        const checkPayment = async () => {
            try {
                const response = await fetch(statusUrl, { headers: { Accept: 'application/json' } });
                if (!response.ok) {
                    statusElement.className = 'alert alert-warning mt-3';
                    statusElement.textContent = 'Status pembayaran belum dapat diperiksa. Akan dicoba kembali.';
                    return;
                }

                const data = await response.json();
                if (data.status === 'paid') {
                    statusElement.className = 'alert alert-success mt-3';
                    statusElement.textContent = 'Pembayaran berhasil · menyiapkan sesi';
                    window.clearInterval(timer);
                    window.setTimeout(() => {
                        window.location.href = @js(route('customer.machine.show', ['token' => $token]));
                    }, 1500);
                } else if (['expired', 'failed', 'cancel'].includes(data.status)) {
                    statusElement.className = 'alert alert-danger mt-3';
                    statusElement.textContent = 'Pembayaran tidak berhasil';
                    window.clearInterval(timer);
                }
            } catch {
                statusElement.className = 'alert alert-warning mt-3';
                statusElement.textContent = 'Koneksi status pembayaran terganggu. Akan dicoba kembali.';
            }
        };
        const timer = window.setInterval(checkPayment, 5000);
        checkPayment();
    </script>
</body>
</html>
