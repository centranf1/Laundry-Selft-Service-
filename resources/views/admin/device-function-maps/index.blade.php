<x-app-layout>
    <div class="container">
        <h1 class="h3 mb-4">Pemetaan Fungsi Perangkat</h1>
        @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.device-function-maps.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-3"><label class="form-label">Model</label><input class="form-control" name="model" required></div>
                    <div class="col-md-3"><label class="form-label">Kode fungsi</label><input class="form-control" name="function_code" required></div>
                    <div class="col-md-3"><label class="form-label">Nilai ON</label><input class="form-control" name="on_value" required></div>
                    <div class="col-md-3"><label class="form-label">Nilai OFF</label><input class="form-control" name="off_value" required></div>
                    <div class="col-12"><button class="btn btn-primary rounded-pill px-4" type="submit">Simpan</button></div>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <table class="table table-hover mb-0">
                <thead><tr><th>Model</th><th>Fungsi</th><th>ON</th><th>OFF</th></tr></thead>
                <tbody>
                    @foreach ($maps as $map)
                        <tr><td>{{ $map->model }}</td><td>{{ $map->function_code }}</td><td>{{ $map->on_value }}</td><td>{{ $map->off_value }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
