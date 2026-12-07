<x-app-layout>
    <div class="container">
        <h1 class="h3 mb-4">Aturan Tarif</h1>
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.pricing-rules.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label">Cakupan mesin</label>
                        <select class="form-select" name="machine_id">
                            <option value="">Semua mesin</option>
                            @foreach ($machines as $machine)
                                <option value="{{ $machine->id }}">{{ $machine->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cakupan kategori</label>
                        <select class="form-select" name="category_id">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Nominal minimum</label>
                        <input class="form-control" type="number" name="minimum_amount" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Nominal maksimum</label>
                        <input class="form-control" type="number" name="maximum_amount" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Durasi (menit)</label>
                        <input class="form-control" type="number" name="duration_minutes" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Prioritas</label>
                        <input class="form-control" type="number" name="priority" value="100" min="1" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">Aktif</label>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary rounded-pill w-100" type="submit">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Cakupan</th><th>Nominal</th><th>Durasi</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($rules as $rule)
                            <tr>
                                <td>{{ $rule->machine?->name ?? $rule->category?->name ?? 'Default' }}</td>
                                <td>{{ number_format($rule->minimum_amount, 0, ',', '.') }} - {{ number_format($rule->maximum_amount, 0, ',', '.') }}</td>
                                <td>{{ $rule->duration_minutes }} menit</td>
                                <td>{{ $rule->priority }}</td>
                                <td>{{ $rule->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.pricing-rules.destroy', $rule) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
