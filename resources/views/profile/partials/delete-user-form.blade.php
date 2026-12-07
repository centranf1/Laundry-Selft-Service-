<section class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <h2 class="h5 mb-1">Hapus akun</h2>
        <p class="text-secondary small mb-0">Akun dan data profil akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>
    </div>

    <button class="btn btn-outline-danger flex-shrink-0" type="button" data-bs-toggle="modal" data-bs-target="#confirm-user-deletion">
        Hapus akun
    </button>

    <div class="modal fade" id="confirm-user-deletion" tabindex="-1" aria-labelledby="confirm-user-deletion-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="{{ route('profile.destroy') }}" class="modal-content">
                @csrf
                @method('delete')
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="confirm-user-deletion-title">Hapus akun ini?</h2>
                    <button class="icon-button" type="button" data-bs-dismiss="modal" aria-label="Tutup"><x-icon name="close" /></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary">Masukkan kata sandi untuk mengonfirmasi penghapusan akun secara permanen.</p>
                    <label class="form-label" for="delete-account-password">Kata sandi</label>
                    <input id="delete-account-password" name="password" type="password" class="form-control" autocomplete="current-password" required>
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger rounded-pill" type="submit">Hapus akun permanen</button>
                </div>
            </form>
        </div>
    </div>
</section>
