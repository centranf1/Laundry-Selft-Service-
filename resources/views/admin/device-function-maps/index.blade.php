<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">KONFIGURASI SMART PLUG</p>
            <h1>Pemetaan fungsi</h1>
            <p>Atur kode fungsi dan nilai perintah ON/OFF untuk model Smart Plug.</p>
        </div>
    </div>

    <section class="card mb-4">
        <div class="card-body p-lg-4">
            <div class="d-flex align-items-start gap-3 mb-3">
                <span class="feature-icon"><x-icon name="settings" /></span>
                <div><h2 class="h5 mb-1">Tambah atau perbarui pemetaan</h2><p class="small text-secondary mb-0">Model dan kode fungsi yang sama akan diperbarui saat disimpan kembali.</p></div>
            </div>
            <form method="POST" action="{{ route('admin.device-function-maps.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6 col-xl-3"><label class="form-label" for="map-model">Model Smart Plug</label><input id="map-model" class="form-control" name="model" value="{{ old('model') }}" placeholder="Contoh: model perangkat" required></div>
                <div class="col-md-6 col-xl-3"><label class="form-label" for="map-function">Kode fungsi</label><input id="map-function" class="form-control" name="function_code" value="{{ old('function_code') }}" required></div>
                <div class="col-md-6 col-xl-2"><label class="form-label" for="map-on">Nilai ON</label><input id="map-on" class="form-control" name="on_value" value="{{ old('on_value') }}" required></div>
                <div class="col-md-6 col-xl-2"><label class="form-label" for="map-off">Nilai OFF</label><input id="map-off" class="form-control" name="off_value" value="{{ old('off_value') }}" required></div>
                <div class="col-md-6 col-xl-2 d-flex align-items-end"><button class="btn btn-primary w-100" type="submit">Simpan pemetaan</button></div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header px-3 px-lg-4 py-3"><h2 class="h6 mb-0">Pemetaan terdaftar</h2></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Model Smart Plug</th><th>Kode fungsi</th><th>Nilai ON</th><th>Nilai OFF</th></tr></thead>
                <tbody>
                    @forelse ($maps as $map)
                        <tr><td class="fw-semibold">{{ $map->model }}</td><td><code>{{ $map->function_code }}</code></td><td><code>{{ $map->on_value }}</code></td><td><code>{{ $map->off_value }}</code></td></tr>
                    @empty
                        <tr><td colspan="4"><div class="empty-state"><x-icon name="settings" /><p>Belum ada pemetaan fungsi. Tambahkan model Smart Plug di atas.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
