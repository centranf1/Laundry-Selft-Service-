<x-app-layout>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Mesin</h1>
        </div>
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.machines.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category_id" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nama</label>
                        <input class="form-control" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kode</label>
                        <input class="form-control" name="code" value="{{ old('code') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="available">available</option>
                            <option value="in_use">in_use</option>
                            <option value="offline">offline</option>
                            <option value="maintenance">maintenance</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary rounded-pill w-100" type="submit">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table id="machines-table" class="table table-striped align-middle w-100">
                    <thead><tr><th>Mesin</th><th>Kode</th><th>Kategori</th><th>Status</th><th>QR</th><th>Aksi</th></tr></thead>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="machineEditModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="machineEditForm" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header"><h2 class="modal-title fs-5">Ubah Mesin</h2></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select id="machineEditCategory" class="form-select" name="category_id" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">Nama</label><input id="machineEditName" class="form-control" name="name" required></div>
                    <div class="mb-3"><label class="form-label">Kode</label><input id="machineEditCode" class="form-control" name="code" required></div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select id="machineEditStatus" class="form-select" name="status">
                            <option value="available">available</option>
                            <option value="in_use">in_use</option>
                            <option value="offline">offline</option>
                            <option value="maintenance">maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary rounded-pill" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary rounded-pill" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <form id="machineDeleteForm" method="POST" class="d-none">@csrf @method('DELETE')</form>
    @push('scripts')
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const table = new window.DataTable('#machines-table', {
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('admin.machines.datatable') }}',
                    columns: [
                        { data: 'name' },
                        { data: 'code' },
                        { data: 'category' },
                        { data: 'status' },
                        { data: 'qr_url', orderable: false, searchable: false,
                          render: value => `<a class="btn btn-sm btn-outline-primary rounded-pill" href="${value}" target="_blank">Lihat</a>` },
                        { data: null, orderable: false, searchable: false,
                          render: row => `<button class="btn btn-sm btn-outline-secondary rounded-pill me-1" data-edit="${row.id}" data-name="${row.name}" data-code="${row.code}" data-status="${row.status}" data-category="${row.category_id}">Ubah</button>
                              <button class="btn btn-sm btn-outline-danger rounded-pill" data-delete="${row.delete_url}">Hapus</button>` }
                    ],
                    language: { url: null }
                });
                table.on('click', '[data-edit]', event => {
                    const button = event.target.closest('[data-edit]');
                    document.querySelector('#machineEditForm').action = '{{ url('/admin/machines') }}/' + button.dataset.edit;
                    document.querySelector('#machineEditName').value = button.dataset.name;
                    document.querySelector('#machineEditCode').value = button.dataset.code;
                    document.querySelector('#machineEditStatus').value = button.dataset.status;
                    document.querySelector('#machineEditCategory').value = button.dataset.category;
                    bootstrap.Modal.getOrCreateInstance(document.querySelector('#machineEditModal')).show();
                });
                table.on('click', '[data-delete]', event => {
                    if (!confirm('Hapus mesin ini?')) return;
                    const form = document.querySelector('#machineDeleteForm');
                    form.action = event.target.closest('[data-delete]').dataset.delete;
                    form.submit();
                });
            });
        </script>
    @endpush
</x-app-layout>
