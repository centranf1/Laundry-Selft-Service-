<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">MESIN & PERANGKAT</p>
            <h1>Smart Plug</h1>
            <p>Pasangkan paling banyak satu Smart Plug pada setiap mesin dan pantau konektivitas serta status daya secara terpisah.</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('admin.device-function-maps.index') }}">Pemetaan fungsi</a>
    </div>

    <div class="alert alert-warning mb-4" role="status">
        <x-icon name="warning" />
        <span>Kontrol ON/OFF dinonaktifkan sampai endpoint resmi dan kredensial sandbox Tuya diverifikasi.</span>
    </div>

    <section class="card mb-4">
        <div class="card-body p-lg-4">
            <div class="d-flex align-items-start gap-3 mb-3">
                <span class="feature-icon"><x-icon name="bolt" /></span>
                <div><h2 class="h5 mb-1">Daftarkan Smart Plug</h2><p class="small text-secondary mb-0">Mesin yang sudah terhubung tidak tersedia untuk dipasangkan ulang.</p></div>
            </div>
            @if ($connections->isNotEmpty() && $machines->isNotEmpty())
                <form method="POST" action="{{ route('admin.smart-devices.store') }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" for="smart-connection">Koneksi Tuya</label>
                        <select id="smart-connection" class="form-select" name="smart_connection_id" required>
                            @foreach ($connections as $connection)
                                <option value="{{ $connection->id }}" @selected(old('smart_connection_id') == $connection->id)>{{ $connection->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" for="smart-machine">Mesin</label>
                        <select id="smart-machine" class="form-select" name="machine_id" required>
                            @foreach ($machines as $machine)
                                <option value="{{ $machine->id }}" @selected(old('machine_id') == $machine->id)>{{ $machine->name }} · {{ $machine->code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-3"><label class="form-label" for="smart-device-id">ID Smart Plug</label><input id="smart-device-id" class="form-control" name="device_id" value="{{ old('device_id') }}" required></div>
                    <div class="col-md-6 col-xl-2"><label class="form-label" for="smart-model">Model</label><input id="smart-model" class="form-control" name="model" value="{{ old('model') }}"></div>
                    <div class="col-md-6 col-xl-1"><button class="btn btn-primary w-100" type="submit">Simpan</button></div>
                </form>
            @else
                <div class="alert alert-info mb-0">
                    <x-icon name="settings" />
                    <span>
                        @if ($connections->isEmpty() && $machines->isEmpty())
                            Tambahkan koneksi Tuya dan mesin aktif yang belum dipasangkan sebelum mendaftarkan Smart Plug.
                        @elseif ($connections->isEmpty())
                            Tambahkan koneksi Tuya aktif terlebih dahulu.
                        @else
                            Tidak ada mesin aktif yang belum dipasangkan.
                        @endif
                    </span>
                </div>
            @endif
        </div>
    </section>

    <section class="card">
        <div class="card-header px-3 px-lg-4 py-3"><h2 class="h6 mb-0">Smart Plug terdaftar <span class="text-secondary fw-normal">({{ $devices->count() }})</span></h2></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Mesin</th><th>Smart Plug</th><th>Koneksi</th><th>Konektivitas</th><th>Status daya</th><th class="text-end">Kontrol</th></tr></thead>
                <tbody>
                    @forelse ($devices as $device)
                        <tr>
                            <td><span class="fw-semibold">{{ $device->machine->name }}</span><small class="d-block text-secondary">{{ $device->machine->code }}</small></td>
                            <td><span class="fw-medium">{{ $device->model ?: 'Model tidak dicatat' }}</span><small class="d-block text-secondary text-break">{{ $device->device_id }}</small></td>
                            <td>{{ $device->connection->name }}</td>
                            <td><span class="badge rounded-pill text-bg-{{ $device->connectivity_status === 'online' ? 'success' : 'secondary' }}">{{ $device->connectivity_status === 'online' ? 'Online' : 'Offline' }}</span></td>
                            <td><span class="badge rounded-pill text-bg-{{ $device->power_status === 'on' ? 'success' : 'secondary' }}">{{ $device->power_status === 'on' ? 'Menyala' : 'Mati' }}</span></td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-sm btn-outline-success" type="button" disabled aria-disabled="true" title="Integrasi Tuya belum diverifikasi">ON</button>
                                <button class="btn btn-sm btn-outline-danger" type="button" disabled aria-disabled="true" title="Integrasi Tuya belum diverifikasi">OFF</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><x-icon name="bolt" /><p>Belum ada Smart Plug yang dipasangkan.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
