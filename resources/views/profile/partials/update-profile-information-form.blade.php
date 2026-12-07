<section>
    <header class="mb-4">
        <h2 class="h5 mb-1">Informasi profil</h2>
        <p class="text-secondary small mb-0">Perbarui nama dan alamat email untuk akun Anda.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="d-grid gap-3">
        @csrf
        @method('patch')

        <div>
            <label class="form-label" for="name">Nama</label>
            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label class="form-label" for="email">Alamat email</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="small text-warning mt-2 mb-0">
                    Email belum diverifikasi.
                    <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">Kirim ulang tautan verifikasi</button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="small text-success mt-2 mb-0">Tautan verifikasi baru telah dikirim.</p>
                @endif
            @endif
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3">
            <button class="btn btn-primary" type="submit">Simpan perubahan</button>
            @if (session('status') === 'profile-updated')
                <span class="small text-success" role="status">Perubahan tersimpan.</span>
            @endif
        </div>
    </form>
</section>
