<div>
    <p class="page-kicker">KONFIRMASI KEAMANAN</p>
    <h1 class="h3 mb-2">Konfirmasi kata sandi</h1>
    <p class="mb-4">Untuk melindungi akun, konfirmasi kata sandi Anda sebelum melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label" for="password">Kata sandi</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" autofocus>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <button class="btn btn-primary w-100" type="submit">Konfirmasi</button>
    </form>
</div>
