<div>
    <p class="page-kicker">AREA ADMIN</p>
    <h1 class="h3 mb-2">Selamat datang kembali</h1>
    <p class="mb-4">Masuk untuk mengelola operasional laundry Anda.</p>

    <x-auth-session-status class="status-message" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Alamat email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@bisnis.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Kata sandi</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <label class="form-check d-flex align-items-center gap-2 mb-0">
                <input id="remember_me" class="form-check-input mt-0" type="checkbox" name="remember">
                <span class="form-check-label small" for="remember_me">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a class="link-subtle" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            @endif
        </div>

        <button class="btn btn-primary w-100" type="submit">Masuk ke dashboard <x-icon name="arrow" /></button>
    </form>
</div>
