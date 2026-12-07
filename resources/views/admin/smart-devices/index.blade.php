<x-app-layout>
    <div class="container">
        <h1 class="h3 mb-4">Smart Plug</h1>
        @if (session('status'))
            <div class="alert alert-info">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.smart-devices.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label">Koneksi Tuya</label>
                        <select class="form-select" name="smart_connection_id" required>
                            @foreach ($connections as $connection)
                                <option value="{{ $connection->id }}">{{ $connection->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Mesin</label>
                        <select class="form-select" name="machine_id" required>
                            @foreach ($machines as $machine)
                                <option value="{{ $machine->id }}">{{ $machine->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label">Device ID Tuya</label><input class="form-control" name="device_id" required></div>
                    <div class="col-md-2"><label class="form-label">Model</label><input class="form-control" name="model"></div>
                    <div class="col-md-1 d-flex align-items-end"><button class="btn btn-primary rounded-pill w-100" type="submit">Tambah</button></div>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Mesin</th><th>Device ID</th><th>Koneksi</th><th>Konektivitas</th><th>Daya</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($devices as $device)
                            <tr>
                                <td>{{ $device->machine->name }}</td>
                                <td>{{ $device->device_id }}</td>
                                <td>{{ $device->connection->name }}</td>
                                <td>{{ $device->connectivity_status }}</td>
                                <td>{{ $device->power_status }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.smart-devices.command', $device) }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="action" value="on">
                                        <button class="btn btn-sm btn-outline-success rounded-pill" type="submit">ON</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.smart-devices.command', $device) }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="action" value="off">
                                        <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit">OFF</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <a class="btn btn-outline-secondary rounded-pill mt-3" href="{{ route('admin.device-function-maps.index') }}">Pemetaan Fungsi</a>
    </div>
</x-app-layout>
