<x-app-layout>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-secondary mb-1">Riwayat pembayaran</p>
                <h1 class="h3 mb-0">Transaksi</h1>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.transactions.index') }}" class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label" for="transaction-from">Dibuat dari</label>
                        <input class="form-control" id="transaction-from" type="date" name="from" value="{{ $filters['from'] }}">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label" for="transaction-to">Dibuat sampai</label>
                        <input class="form-control" id="transaction-to" type="date" name="to" value="{{ $filters['to'] }}">
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label" for="transaction-status">Status</label>
                        <select class="form-select" id="transaction-status" name="status">
                            <option value="">Semua status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>
                                    {{ ['pending' => 'Menunggu pembayaran', 'paid' => 'Dibayar', 'expired' => 'Kedaluwarsa', 'failed' => 'Gagal'][$status] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label" for="transaction-purpose">Tujuan</label>
                        <select class="form-select" id="transaction-purpose" name="purpose">
                            <option value="">Semua tujuan</option>
                            @foreach ($purposes as $purpose)
                                <option value="{{ $purpose }}" @selected(($filters['purpose'] ?? '') === $purpose)>
                                    {{ $purpose === 'initial' ? 'Sesi baru' : 'Tambah waktu' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="form-label" for="transaction-machine">Mesin</label>
                        <select class="form-select" id="transaction-machine" name="machine_id">
                            <option value="">Semua mesin</option>
                            @foreach ($machines as $machine)
                                <option value="{{ $machine->id }}" @selected((string) ($filters['machine_id'] ?? '') === (string) $machine->id)>
                                    {{ $machine->name }} ({{ $machine->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <button class="btn btn-primary rounded-pill w-100" type="submit">Terapkan filter</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Dibuat pada</th>
                            <th>ID eksternal</th>
                            <th>Mesin</th>
                            <th>Tujuan</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Dibayar pada</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-break">{{ $transaction->external_id }}</td>
                                <td>{{ $transaction->machine->name }} <span class="text-secondary">({{ $transaction->machine->code }})</span></td>
                                <td>{{ $transaction->purpose === 'initial' ? 'Sesi baru' : 'Tambah waktu' }}</td>
                                <td class="text-nowrap tabular-nums">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge rounded-pill text-bg-{{ ['paid' => 'success', 'pending' => 'warning', 'expired' => 'secondary', 'failed' => 'danger'][$transaction->status] ?? 'secondary' }}">
                                        {{ ['pending' => 'Menunggu pembayaran', 'paid' => 'Dibayar', 'expired' => 'Kedaluwarsa', 'failed' => 'Gagal'][$transaction->status] ?? $transaction->status }}
                                    </span>
                                </td>
                                <td>{{ $transaction->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td class="text-center text-secondary py-4" colspan="7">Tidak ada transaksi yang cocok dengan filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $transactions->links() }}</div>
    </div>
</x-app-layout>
