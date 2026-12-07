<div>
    <p class="page-kicker">VERIFIKASI EMAIL</p>
    <h1 class="h3 mb-2">Periksa email Anda</h1>
    <p class="mb-4">Buka tautan verifikasi yang dikirim ke alamat email akun untuk melanjutkan.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success status-message" role="status">
            <x-icon name="check" />
            <span>Tautan verifikasi baru telah dikirim ke email Anda.</span>
        </div>
    @endif

    <div class="d-grid gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-primary w-100" type="submit">Kirim ulang tautan verifikasi</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-secondary w-100" type="submit">Keluar</button>
        </form>
    </div>
</div>
