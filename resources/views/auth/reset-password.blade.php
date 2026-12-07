<div>
    <p class="page-kicker">PEMULIHAN AKUN</p>
    <h1 class="h3 mb-2">Buat kata sandi baru</h1>
    <p class="mb-4">Pilih kata sandi kuat yang belum pernah digunakan sebelumnya.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label class="form-label" for="email">Alamat email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Kata sandi baru</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button class="btn btn-primary w-100" type="submit">Simpan kata sandi baru</button>
    </form>
</div>
