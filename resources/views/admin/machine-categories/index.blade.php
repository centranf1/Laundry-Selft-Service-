<x-app-layout>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Kategori Mesin</h1>
        </div>
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.machine-categories.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-4">
                        <label class="form-label">Nama</label>
                        <input class="form-control" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Slug</label>
                        <input class="form-control" name="slug" value="{{ old('slug') }}" required>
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
                    <thead><tr><th>Nama</th><th>Slug</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->slug }}</td>
                                <td>{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                <td class="text-end">
                                    <details class="d-inline-block text-start">
                                        <summary class="btn btn-sm btn-outline-secondary rounded-pill">Ubah</summary>
                                        <form method="POST" action="{{ route('admin.machine-categories.update', $category) }}" class="card card-body position-absolute end-0 mt-2 shadow-sm" style="z-index:10;width:320px;">
                                            @csrf @method('PUT')
                                            <label class="form-label">Nama</label>
                                            <input class="form-control mb-2" name="name" value="{{ $category->name }}" required>
                                            <label class="form-label">Slug</label>
                                            <input class="form-control mb-2" name="slug" value="{{ $category->slug }}" required>
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                                                <label class="form-check-label">Aktif</label>
                                            </div>
                                            <button class="btn btn-primary rounded-pill" type="submit">Simpan</button>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route('admin.machine-categories.destroy', $category) }}" class="d-inline">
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
        <div class="mt-3">{{ $categories->links() }}</div>
    </div>
</x-app-layout>
