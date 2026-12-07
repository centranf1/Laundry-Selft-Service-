<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">HARGA & DURASI</p>
            <h1>Aturan tarif</h1>
            <p>Atur durasi berdasarkan nominal. Prioritas mesin mengalahkan kategori, lalu tarif umum.</p>
        </div>
    </div>

    <section class="card mb-4">
        <div class="card-body p-lg-4">
            <div class="d-flex align-items-start gap-3 mb-3">
                <span class="feature-icon"><x-icon name="category" /></span>
                <div><h2 class="h5 mb-1">Tambah aturan tarif</h2><p class="small text-secondary mb-0">Pilih satu cakupan saja. Kosongkan keduanya untuk tarif umum.</p></div>
            </div>
            <form method="POST" action="{{ route('admin.pricing-rules.store') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-6 col-xl-3">
                    <label class="form-label" for="pricing-machine">Mesin tertentu</label>
                    <select id="pricing-machine" class="form-select" name="machine_id">
                        <option value="">Semua mesin</option>
                        @foreach ($machines as $machine)
                            <option value="{{ $machine->id }}" @selected(old('machine_id') == $machine->id)>{{ $machine->name }} · {{ $machine->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-3">
                    <label class="form-label" for="pricing-category">Atau kategori</label>
                    <select id="pricing-category" class="form-select" name="category_id">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <label class="form-label" for="pricing-minimum">Nominal minimum (Rp)</label>
                    <input id="pricing-minimum" class="form-control" type="number" name="minimum_amount" value="{{ old('minimum_amount') }}" min="1" step="1" required>
                </div>
                <div class="col-sm-6 col-xl-2">
                    <label class="form-label" for="pricing-maximum">Nominal maksimum (Rp)</label>
                    <input id="pricing-maximum" class="form-control" type="number" name="maximum_amount" value="{{ old('maximum_amount') }}" min="1" step="1" required>
                </div>
                <div class="col-sm-6 col-xl-1">
                    <label class="form-label" for="pricing-duration">Menit</label>
                    <input id="pricing-duration" class="form-control" type="number" name="duration_minutes" value="{{ old('duration_minutes') }}" min="1" step="1" required>
                </div>
                <div class="col-sm-6 col-xl-1">
                    <label class="form-label" for="pricing-priority">Prioritas</label>
                    <input id="pricing-priority" class="form-control" type="number" name="priority" value="{{ old('priority', 100) }}" min="1" step="1" required>
                </div>
                <div class="col-md-6 d-flex align-items-center gap-3">
                    <label class="form-check d-flex align-items-center gap-2 mb-0">
                        <input class="form-check-input mt-0" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                        <span class="form-check-label">Aktif</span>
                    </label>
                </div>
                <div class="col-md-6 d-flex justify-content-md-end">
                    <button class="btn btn-primary px-4" type="submit">Simpan aturan tarif</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header px-3 px-lg-4 py-3">
            <h2 class="h6 mb-0">Aturan yang berlaku</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Cakupan</th><th>Rentang nominal</th><th>Durasi</th><th>Prioritas</th><th>Status</th><th class="text-end">Tindakan</th></tr></thead>
                <tbody>
                    @forelse ($rules as $rule)
                        <tr>
                            <td class="fw-semibold">{{ $rule->machine?->name ?? $rule->category?->name ?? 'Semua mesin' }}</td>
                            <td class="text-nowrap tabular-nums">Rp {{ number_format($rule->minimum_amount, 0, ',', '.') }} – {{ number_format($rule->maximum_amount, 0, ',', '.') }}</td>
                            <td>{{ number_format($rule->duration_minutes) }} menit</td>
                            <td class="tabular-nums">{{ $rule->priority }}</td>
                            <td><span class="badge rounded-pill text-bg-{{ $rule->is_active ? 'success' : 'secondary' }}">{{ $rule->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#edit-pricing-{{ $rule->id }}">Ubah</button>
                                <form method="POST" action="{{ route('admin.pricing-rules.destroy', $rule) }}" class="d-inline" onsubmit="return confirm('Hapus aturan tarif ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state"><x-icon name="category" /><p>Belum ada aturan tarif. Tambahkan aturan tarif pertama di atas.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @foreach ($rules as $rule)
        <div class="modal fade" id="edit-pricing-{{ $rule->id }}" tabindex="-1" aria-labelledby="edit-pricing-title-{{ $rule->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <form method="POST" action="{{ route('admin.pricing-rules.update', $rule) }}" class="modal-content">
                    @csrf @method('PUT')
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="edit-pricing-title-{{ $rule->id }}">Ubah aturan tarif</h2>
                        <button class="icon-button" type="button" data-bs-dismiss="modal" aria-label="Tutup"><x-icon name="close" /></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-secondary">Pilih satu cakupan saja. Kosongkan kedua pilihan untuk tarif umum.</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="edit-pricing-machine-{{ $rule->id }}">Mesin tertentu</label>
                                <select id="edit-pricing-machine-{{ $rule->id }}" class="form-select" name="machine_id">
                                    <option value="">Semua mesin</option>
                                    @foreach ($machines as $machine)
                                        <option value="{{ $machine->id }}" @selected($rule->machine_id === $machine->id)>{{ $machine->name }} · {{ $machine->code }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="edit-pricing-category-{{ $rule->id }}">Atau kategori</label>
                                <select id="edit-pricing-category-{{ $rule->id }}" class="form-select" name="category_id">
                                    <option value="">Semua kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected($rule->category_id === $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6"><label class="form-label" for="edit-pricing-min-{{ $rule->id }}">Nominal minimum (Rp)</label><input id="edit-pricing-min-{{ $rule->id }}" class="form-control" type="number" name="minimum_amount" value="{{ $rule->minimum_amount }}" min="1" step="1" required></div>
                            <div class="col-sm-6"><label class="form-label" for="edit-pricing-max-{{ $rule->id }}">Nominal maksimum (Rp)</label><input id="edit-pricing-max-{{ $rule->id }}" class="form-control" type="number" name="maximum_amount" value="{{ $rule->maximum_amount }}" min="1" step="1" required></div>
                            <div class="col-sm-6"><label class="form-label" for="edit-pricing-duration-{{ $rule->id }}">Durasi (menit)</label><input id="edit-pricing-duration-{{ $rule->id }}" class="form-control" type="number" name="duration_minutes" value="{{ $rule->duration_minutes }}" min="1" step="1" required></div>
                            <div class="col-sm-6"><label class="form-label" for="edit-pricing-priority-{{ $rule->id }}">Prioritas</label><input id="edit-pricing-priority-{{ $rule->id }}" class="form-control" type="number" name="priority" value="{{ $rule->priority }}" min="1" step="1" required></div>
                            <div class="col-12"><label class="form-check d-flex align-items-center gap-2"><input class="form-check-input mt-0" type="checkbox" name="is_active" value="1" @checked($rule->is_active)><span class="form-check-label">Aturan aktif</span></label></div>
                        </div>
                    </div>
                    <div class="modal-footer"><button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Simpan perubahan</button></div>
                </form>
            </div>
        </div>
    @endforeach
</x-app-layout>
