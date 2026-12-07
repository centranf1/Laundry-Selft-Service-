<x-app-layout>
    <div class="container">
        <h1 class="h3 mb-4">Koneksi Tuya</h1>
        @if (session('status'))
            <div class="alert alert-info">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.smart-connections.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-3"><label class="form-label">Nama</label><input class="form-control" name="name" required></div>
                    <div class="col-md-3"><label class="form-label">Base URL resmi</label><input class="form-control" name="base_url" type="url" placeholder="https://..." required></div>
                    <div class="col-md-2"><label class="form-label">Client ID</label><input class="form-control" type="password" name="client_id" required></div>
                    <div class="col-md-2"><label class="form-label">Client Secret</label><input class="form-control" type="password" name="client_secret" required></div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary rounded-pill w-100" type="submit">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Nama</th><th>Base URL</th><th>Perangkat</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($connections as $connection)
                            <tr>
                                <td>{{ $connection->name }}</td>
                                <td class="text-break">{{ $connection->base_url }}</td>
                                <td>{{ $connection->devices_count }}</td>
                                <td>{{ $connection->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
