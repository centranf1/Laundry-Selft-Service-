<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">OPERASIONAL</p>
            <h1>Mesin</h1>
            <p>Kelola mesin, status operasional, dan QR permanen untuk pelanggan.</p>
        </div>
    </div>

    <section class="card mb-4">
        <div class="card-body p-lg-4">
            <div class="d-flex align-items-start gap-3 mb-3">
                <span class="feature-icon"><x-icon name="machine" /></span>
                <div><h2 class="h5 mb-1">Tambah mesin</h2><p class="small text-secondary mb-0">Kode mesin harus unik dan hanya boleh memakai huruf, angka, tanda hubung, atau garis bawah.</p></div>
            </div>
            @if ($categories->isNotEmpty())
                <form method="POST" action="{{ route('admin.machines.store') }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" for="machine-category">Kategori</label>
                        <select id="machine-category" class="form-select" name="category_id" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-3"><label class="form-label" for="machine-name">Nama mesin</label><input id="machine-name" class="form-control" name="name" value="{{ old('name') }}" required></div>
                    <div class="col-md-6 col-xl-2"><label class="form-label" for="machine-code">Kode mesin</label><input id="machine-code" class="form-control" name="code" value="{{ old('code') }}" required></div>
                    <div class="col-md-6 col-xl-2">
                        <label class="form-label" for="machine-status">Status</label>
                        <select id="machine-status" class="form-select" name="status" required>
                            <option value="available" @selected(old('status', 'available') === 'available')>Tersedia</option>
                            <option value="in_use" @selected(old('status') === 'in_use')>Digunakan</option>
                            <option value="offline" @selected(old('status') === 'offline')>Offline</option>
                            <option value="maintenance" @selected(old('status') === 'maintenance')>Pemeliharaan</option>
                        </select>
                    </div>
                    <div class="col-md-6 col-xl-1"><label class="form-check d-flex align-items-center gap-2 mb-2"><input class="form-check-input mt-0" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))><span class="form-check-label">Aktif</span></label></div>
                    <div class="col-md-6 col-xl-1"><button class="btn btn-primary w-100" type="submit">Tambah</button></div>
                </form>
            @else
                <div class="alert alert-info mb-0">
                    <x-icon name="category" />
                    <span>Buat dan aktifkan kategori mesin sebelum menambahkan mesin.</span>
                    <a class="alert-link ms-1" href="{{ route('admin.machine-categories.index') }}">Kelola kategori</a>
                </div>
            @endif
        </div>
    </section>

    <section class="card">
        <div class="card-header px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between">
            <h2 class="h6 mb-0">Daftar mesin</h2>
        </div>
        <div class="table-responsive">
            <table id="machines-table" class="table table-hover align-middle w-100">
                <thead><tr><th>Mesin</th><th>Kode</th><th>Kategori</th><th>Status</th><th>QR</th><th>Tindakan</th></tr></thead>
            </table>
        </div>
    </section>

    <div class="modal fade" id="machineEditModal" tabindex="-1" aria-labelledby="machineEditTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="machineEditForm" method="POST" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="machineEditTitle">Ubah mesin</h2>
                    <button class="icon-button" type="button" data-bs-dismiss="modal" aria-label="Tutup"><x-icon name="close" /></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="machineEditCategory">Kategori</label>
                        <select id="machineEditCategory" class="form-select" name="category_id" required>
                            @foreach ($allCategories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}{{ $category->is_active ? '' : ' (nonaktif)' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label" for="machineEditName">Nama mesin</label><input id="machineEditName" class="form-control" name="name" required></div>
                    <div class="mb-3"><label class="form-label" for="machineEditCode">Kode mesin</label><input id="machineEditCode" class="form-control" name="code" required></div>
                    <div class="mb-3">
                        <label class="form-label" for="machineEditStatus">Status</label>
                        <select id="machineEditStatus" class="form-select" name="status" required>
                            <option value="available">Tersedia</option>
                            <option value="in_use">Digunakan</option>
                            <option value="offline">Offline</option>
                            <option value="maintenance">Pemeliharaan</option>
                        </select>
                    </div>
                    <label class="form-check d-flex align-items-center gap-2">
                        <input id="machineEditActive" class="form-check-input mt-0" type="checkbox" name="is_active" value="1">
                        <span class="form-check-label">Mesin aktif</span>
                    </label>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit">Simpan perubahan</button>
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
                    order: [[0, 'asc']],
                    ajax: '{{ route('admin.machines.datatable') }}',
                    columns: [
                        { data: 'name', render: window.DataTable.render.text() },
                        { data: 'code', render: window.DataTable.render.text() },
                        { data: 'category', render: window.DataTable.render.text() },
                        {
                            data: 'status',
                            render: (value, type) => {
                                if (type !== 'display') return value;
                                const labels = { available: 'Tersedia', in_use: 'Digunakan', offline: 'Offline', maintenance: 'Pemeliharaan' };
                                const tones = { available: 'success', in_use: 'primary', offline: 'secondary', maintenance: 'warning' };
                                const badge = document.createElement('span');
                                badge.className = `badge rounded-pill text-bg-${tones[value] || 'secondary'}`;
                                badge.textContent = labels[value] || value;
                                return badge;
                            }
                        },
                        {
                            data: 'qr_url',
                            orderable: false,
                            searchable: false,
                            render: (value, type) => {
                                if (type !== 'display') return '';
                                const link = document.createElement('a');
                                link.className = 'btn btn-sm btn-outline-primary';
                                link.href = value;
                                link.target = '_blank';
                                link.rel = 'noopener noreferrer';
                                link.textContent = 'Lihat QR';
                                return link;
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: (_value, type) => {
                                if (type !== 'display') return '';
                                const actions = document.createElement('div');
                                actions.className = 'machine-actions';
                                const edit = document.createElement('button');
                                edit.className = 'btn btn-sm btn-outline-secondary';
                                edit.type = 'button';
                                edit.dataset.edit = 'true';
                                edit.textContent = 'Ubah';
                                const remove = document.createElement('button');
                                remove.className = 'btn btn-sm btn-outline-danger';
                                remove.type = 'button';
                                remove.dataset.delete = 'true';
                                remove.textContent = 'Hapus';
                                actions.append(edit, remove);
                                return actions;
                            }
                        }
                    ],
                    language: {
                        emptyTable: 'Belum ada mesin.',
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ mesin',
                        infoEmpty: 'Belum ada mesin',
                        infoFiltered: '(disaring dari _MAX_ mesin)',
                        lengthMenu: 'Tampilkan _MENU_ mesin',
                        loadingRecords: 'Memuat mesin…',
                        processing: 'Memuat…',
                        search: 'Cari:',
                        zeroRecords: 'Mesin tidak ditemukan.',
                        paginate: { first: 'Pertama', last: 'Terakhir', next: 'Berikutnya', previous: 'Sebelumnya' }
                    }
                });

                table.on('click', '[data-edit]', event => {
                    const button = event.target.closest('[data-edit]');
                    const machine = table.row(button.closest('tr')).data();
                    document.querySelector('#machineEditForm').action = machine.edit_url;
                    document.querySelector('#machineEditName').value = machine.name;
                    document.querySelector('#machineEditCode').value = machine.code;
                    document.querySelector('#machineEditStatus').value = machine.status;
                    document.querySelector('#machineEditCategory').value = machine.category_id;
                    document.querySelector('#machineEditActive').checked = machine.is_active;
                    window.bootstrap.Modal.getOrCreateInstance(document.querySelector('#machineEditModal')).show();
                });

                table.on('click', '[data-delete]', event => {
                    if (!window.confirm('Hapus mesin ini?')) return;
                    const machine = table.row(event.target.closest('tr')).data();
                    const form = document.querySelector('#machineDeleteForm');
                    form.action = machine.delete_url;
                    form.submit();
                });
            });
        </script>
    @endpush
</x-app-layout>
