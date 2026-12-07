<div>
    <p class="page-kicker">PEMULIHAN AKUN</p>
    <h1 class="h3 mb-2">Atur ulang kata sandi</h1>
    <p class="mb-4">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>

    <x-auth-session-status class="status-message" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Alamat email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@bisnis.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="guest-form-actions">
            <button class="btn btn-primary" type="submit">Kirim tautan pemulihan</button>
            <a class="link-subtle" href="{{ route('login') }}">Kembali ke halaman masuk</a>
        </div>
    </form>
</div>
