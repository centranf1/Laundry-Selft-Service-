<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">INVENTARIS</p>
            <h1>Kategori mesin</h1>
            <p>Kelompokkan mesin untuk memudahkan pengelolaan dan penerapan tarif.</p>
        </div>
    </div>

    <section class="card mb-4">
        <div class="card-body p-lg-4">
            <div class="d-flex align-items-start gap-3 mb-3">
                <span class="feature-icon"><x-icon name="category" /></span>
                <div><h2 class="h5 mb-1">Tambah kategori</h2><p class="small text-secondary mb-0">Nama slug digunakan sebagai identitas unik kategori.</p></div>
            </div>
            <form method="POST" action="{{ route('admin.machine-categories.store') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-5">
                    <label class="form-label" for="category-name">Nama kategori</label>
                    <input id="category-name" class="form-control" name="name" value="{{ old('name') }}" placeholder="Contoh: Mesin cuci" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="category-slug">Slug</label>
                    <input id="category-slug" class="form-control" name="slug" value="{{ old('slug') }}" placeholder="mesin-cuci" required>
                </div>
                <div class="col-md-1">
                    <div class="form-check mb-2">
                        <input id="category-active" class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                        <label class="form-check-label small" for="category-active">Aktif</label>
                    </div>
                </div>
                <div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Tambah kategori</button></div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header d-flex justify-content-between align-items-center px-3 px-lg-4 py-3">
            <div><h2 class="h6 mb-0">Daftar kategori</h2><span class="small text-secondary">{{ $categories->total() }} kategori</span></div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Nama</th><th>Slug</th><th>Status</th><th class="text-end">Tindakan</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td><span class="badge rounded-pill text-bg-{{ $category->is_active ? 'success' : 'secondary' }}">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#edit-category-{{ $category->id }}">Ubah</button>
                                <form method="POST" action="{{ route('admin.machine-categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Hapus kategori {{ $category->name }}?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty-state"><x-icon name="category" /><p>Belum ada kategori. Tambahkan kategori pertama di atas.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @foreach ($categories as $category)
            <div class="modal fade" id="edit-category-{{ $category->id }}" tabindex="-1" aria-labelledby="edit-category-title-{{ $category->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form method="POST" action="{{ route('admin.machine-categories.update', $category) }}" class="modal-content">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h2 class="modal-title fs-5" id="edit-category-title-{{ $category->id }}">Ubah kategori</h2>
                            <button class="icon-button" type="button" data-bs-dismiss="modal" aria-label="Tutup"><x-icon name="close" /></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3"><label class="form-label" for="category-name-{{ $category->id }}">Nama kategori</label><input id="category-name-{{ $category->id }}" class="form-control" name="name" value="{{ $category->name }}" required></div>
                            <div class="mb-3"><label class="form-label" for="category-slug-{{ $category->id }}">Slug</label><input id="category-slug-{{ $category->id }}" class="form-control" name="slug" value="{{ $category->slug }}" required></div>
                            <div class="form-check"><input id="category-active-{{ $category->id }}" class="form-check-input" type="checkbox" name="is_active" value="1" @checked($category->is_active)><label class="form-check-label" for="category-active-{{ $category->id }}">Kategori aktif</label></div>
                        </div>
                        <div class="modal-footer"><button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
                    </form>
                </div>
            </div>
        @endforeach
    </section>
    <div class="mt-3">{{ $categories->links() }}</div>
</x-app-layout>
