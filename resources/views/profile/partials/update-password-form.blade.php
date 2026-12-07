<section>
    <header class="mb-4">
        <h2 class="h5 mb-1">Keamanan akun</h2>
        <p class="text-secondary small mb-0">Gunakan kata sandi panjang yang tidak dipakai di layanan lain.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="d-grid gap-3">
        @csrf
        @method('put')

        <div>
            <label class="form-label" for="update_password_current_password">Kata sandi saat ini</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label class="form-label" for="update_password_password">Kata sandi baru</label>
            <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label class="form-label" for="update_password_password_confirmation">Ulangi kata sandi baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3">
            <button class="btn btn-primary" type="submit">Perbarui kata sandi</button>
            @if (session('status') === 'password-updated')
                <span class="small text-success" role="status">Kata sandi diperbarui.</span>
            @endif
        </div>
    </form>
</section>
