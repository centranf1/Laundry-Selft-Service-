<x-app-layout>
    <div class="container">
        <h1 class="h3 mb-4">Gateway Pembayaran</h1>
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.payment-gateways.update') }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="name" value="Midtrans">
                    <div class="mb-3">
                        <label class="form-label">Lingkungan</label>
                        <select class="form-select" name="environment">
                            <option value="sandbox" @selected(($gateway?->environment ?? 'sandbox') === 'sandbox')>Sandbox</option>
                            <option value="production" @selected(($gateway?->environment ?? 'sandbox') === 'production')>Produksi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Server Key</label>
                        <input class="form-control" type="password" name="server_key" autocomplete="off" placeholder="{{ $gateway?->server_key ? 'Sudah tersimpan' : '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Client Key</label>
                        <input class="form-control" type="password" name="client_key" autocomplete="off" placeholder="{{ $gateway?->client_key ? 'Sudah tersimpan' : '' }}">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($gateway?->is_active)>
                        <label class="form-check-label">Gateway aktif</label>
                    </div>
                    <button class="btn btn-primary rounded-pill px-4" type="submit">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
