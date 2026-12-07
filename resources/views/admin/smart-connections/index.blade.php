<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">INTEGRASI PERANGKAT</p>
            <h1>Koneksi Tuya</h1>
            <p>Kelola koneksi Cloud yang dipakai oleh Smart Plug. Kredensial disimpan terenkripsi.</p>
        </div>
        <span class="badge rounded-pill text-bg-warning">Integrasi Cloud diblokir</span>
    </div>

    <div class="alert alert-warning mb-4" role="status">
        <x-icon name="warning" />
        <span>Perintah ke Smart Plug belum aktif sampai endpoint resmi dan kredensial sandbox Tuya diverifikasi.</span>
    </div>

    <section class="card mb-4">
        <div class="card-body p-lg-4">
            <div class="d-flex align-items-start gap-3 mb-3">
                <span class="feature-icon"><x-icon name="plug" /></span>
                <div><h2 class="h5 mb-1">Tambahkan koneksi</h2><p class="small text-secondary mb-0">Masukkan endpoint sesuai dokumentasi resmi untuk region akun Tuya Anda.</p></div>
            </div>
            <form method="POST" action="{{ route('admin.smart-connections.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6 col-xl-3"><label class="form-label" for="connection-name">Nama koneksi</label><input id="connection-name" class="form-control" name="name" value="{{ old('name') }}" required></div>
                <div class="col-md-6 col-xl-3"><label class="form-label" for="connection-url">Base URL resmi</label><input id="connection-url" class="form-control" name="base_url" type="url" value="{{ old('base_url') }}" placeholder="https://" required></div>
                <div class="col-md-6 col-xl-2"><label class="form-label" for="connection-client-id">Client ID</label><input id="connection-client-id" class="form-control" type="password" name="client_id" autocomplete="new-password" required></div>
                <div class="col-md-6 col-xl-2"><label class="form-label" for="connection-client-secret">Client Secret</label><input id="connection-client-secret" class="form-control" type="password" name="client_secret" autocomplete="new-password" required></div>
                <div class="col-md-6 col-xl-1 d-flex align-items-center"><label class="form-check d-flex align-items-center gap-2 mb-0"><input class="form-check-input mt-0" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))><span class="form-check-label">Aktif</span></label></div>
                <div class="col-md-6 col-xl-1 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Tambah</button></div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header px-3 px-lg-4 py-3"><h2 class="h6 mb-0">Koneksi terdaftar <span class="text-secondary fw-normal">({{ $connections->count() }})</span></h2></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Nama</th><th>Base URL</th><th>Smart Plug</th><th>Status</th><th class="text-end">Tindakan</th></tr></thead>
                <tbody>
                    @forelse ($connections as $connection)
                        <tr>
                            <td class="fw-semibold">{{ $connection->name }}</td>
                            <td class="text-break"><code>{{ $connection->base_url }}</code></td>
                            <td>{{ number_format($connection->devices_count) }}</td>
                            <td><span class="badge rounded-pill text-bg-{{ $connection->is_active ? 'success' : 'secondary' }}">{{ $connection->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-end"><button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#edit-connection-{{ $connection->id }}" aria-expanded="false" aria-controls="edit-connection-{{ $connection->id }}">Ubah</button></td>
                        </tr>
                        <tr>
                            <td colspan="5" class="p-0 border-0">
                                <div class="collapse" id="edit-connection-{{ $connection->id }}">
                                    <form method="POST" action="{{ route('admin.smart-connections.update', $connection) }}" class="p-3 p-lg-4 border-top">
                                        @csrf @method('PUT')
                                        <div class="row g-3 align-items-end">
                                            <div class="col-md-6 col-xl-3"><label class="form-label" for="edit-connection-name-{{ $connection->id }}">Nama koneksi</label><input id="edit-connection-name-{{ $connection->id }}" class="form-control" name="name" value="{{ $connection->name }}" required></div>
                                            <div class="col-md-6 col-xl-3"><label class="form-label" for="edit-connection-url-{{ $connection->id }}">Base URL resmi</label><input id="edit-connection-url-{{ $connection->id }}" class="form-control" type="url" name="base_url" value="{{ $connection->base_url }}" required></div>
                                            <div class="col-md-6 col-xl-2"><label class="form-label" for="edit-connection-client-{{ $connection->id }}">Client ID</label><input id="edit-connection-client-{{ $connection->id }}" class="form-control" type="password" name="client_id" autocomplete="new-password" placeholder="Kosongkan untuk mempertahankan"></div>
                                            <div class="col-md-6 col-xl-2"><label class="form-label" for="edit-connection-secret-{{ $connection->id }}">Client Secret</label><input id="edit-connection-secret-{{ $connection->id }}" class="form-control" type="password" name="client_secret" autocomplete="new-password" placeholder="Kosongkan untuk mempertahankan"></div>
                                            <div class="col-md-6 col-xl-1"><label class="form-check d-flex align-items-center gap-2 mb-2"><input class="form-check-input mt-0" type="checkbox" name="is_active" value="1" @checked($connection->is_active)><span class="form-check-label">Aktif</span></label></div>
                                            <div class="col-md-6 col-xl-1"><button class="btn btn-primary w-100" type="submit">Simpan</button></div>
                                        </div>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-state"><x-icon name="plug" /><p>Belum ada koneksi. Tambahkan koneksi Tuya di atas.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
