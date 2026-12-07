<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">INTEGRASI PEMBAYARAN</p>
            <h1>Gateway pembayaran</h1>
            <p>Konfigurasikan kredensial Midtrans untuk pembayaran QRIS.</p>
        </div>
        @if ($gateway)
            <span class="badge rounded-pill text-bg-{{ $gateway->is_active ? 'success' : 'secondary' }}">{{ $gateway->is_active ? 'Gateway aktif' : 'Gateway nonaktif' }}</span>
        @endif
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="card">
                <div class="card-body p-lg-4">
                    <form method="POST" action="{{ route('admin.payment-gateways.update') }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="name" value="Midtrans">

                        <div class="mb-4">
                            <label class="form-label" for="gateway-environment">Lingkungan</label>
                            <select id="gateway-environment" class="form-select" name="environment">
                                <option value="sandbox" @selected(($gateway?->environment ?? 'sandbox') === 'sandbox')>Sandbox — pengujian</option>
                                <option value="production" @selected(($gateway?->environment ?? 'sandbox') === 'production')>Produksi — pembayaran nyata</option>
                            </select>
                            <div class="form-text text-secondary">Gunakan sandbox sampai alur pembayaran dan webhook terverifikasi.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="gateway-server-key">Server Key</label>
                            <input id="gateway-server-key" class="form-control" type="password" name="server_key" autocomplete="new-password" placeholder="{{ $gateway?->server_key ? 'Tersimpan terenkripsi · kosongkan untuk mempertahankan' : 'Masukkan Server Key' }}">
                            <div class="form-text text-secondary">Kredensial dienkripsi saat disimpan dan tidak ditampilkan kembali.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="gateway-client-key">Client Key</label>
                            <input id="gateway-client-key" class="form-control" type="password" name="client_key" autocomplete="new-password" placeholder="{{ $gateway?->client_key ? 'Tersimpan terenkripsi · kosongkan untuk mempertahankan' : 'Masukkan Client Key' }}">
                        </div>

                        <label class="form-check d-flex align-items-center gap-2 mb-4">
                            <input class="form-check-input mt-0" type="checkbox" name="is_active" value="1" @checked($gateway?->is_active)>
                            <span class="form-check-label">Aktifkan gateway pembayaran</span>
                        </label>

                        <button class="btn btn-primary px-4" type="submit">Simpan konfigurasi</button>
                    </form>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <aside class="card h-100">
                <div class="card-body p-lg-4">
                    <span class="feature-icon mb-3"><x-icon name="shield" /></span>
                    <h2 class="h5">Keamanan kredensial</h2>
                    <p class="small text-secondary">Server Key dan Client Key disimpan terenkripsi. Jangan menaruh kunci gateway di source code atau membagikannya melalui tangkapan layar.</p>
                    @if (!$gateway?->server_key)
                        <div class="alert alert-warning mb-0"><x-icon name="warning" /><span>Kredensial gateway belum lengkap.</span></div>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
