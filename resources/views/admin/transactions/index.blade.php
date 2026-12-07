<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">PEMBAYARAN</p>
            <h1>Transaksi</h1>
            <p>Telusuri pembayaran berdasarkan tanggal, status, tujuan, atau mesin.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.transactions.index') }}" class="card mb-4">
        <div class="card-body p-lg-4">
            <div class="row g-3 align-items-end">
                <div class="col-sm-6 col-lg-2"><label class="form-label" for="transaction-from">Dibuat dari</label><input class="form-control" id="transaction-from" type="date" name="from" value="{{ $filters['from'] }}"></div>
                <div class="col-sm-6 col-lg-2"><label class="form-label" for="transaction-to">Dibuat sampai</label><input class="form-control" id="transaction-to" type="date" name="to" value="{{ $filters['to'] }}"></div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="transaction-status">Status</label>
                    <select class="form-select" id="transaction-status" name="status">
                        <option value="">Semua status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ['pending' => 'Menunggu pembayaran', 'paid' => 'Dibayar', 'expired' => 'Kedaluwarsa', 'failed' => 'Gagal'][$status] ?? $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="transaction-purpose">Tujuan</label>
                    <select class="form-select" id="transaction-purpose" name="purpose">
                        <option value="">Semua tujuan</option>
                        @foreach ($purposes as $purpose)
                            <option value="{{ $purpose }}" @selected(($filters['purpose'] ?? '') === $purpose)>{{ $purpose === 'initial' ? 'Sesi baru' : 'Tambah waktu' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="transaction-machine">Mesin</label>
                    <select class="form-select" id="transaction-machine" name="machine_id">
                        <option value="">Semua mesin</option>
                        @foreach ($machines as $machine)
                            <option value="{{ $machine->id }}" @selected((string) ($filters['machine_id'] ?? '') === (string) $machine->id)>{{ $machine->name }} · {{ $machine->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2"><button class="btn btn-primary w-100" type="submit">Terapkan filter</button></div>
            </div>
        </div>
    </form>

    <section class="card">
        <div class="card-header px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between">
            <h2 class="h6 mb-0">Riwayat transaksi</h2>
            <span class="small text-secondary">{{ number_format($transactions->total()) }} transaksi</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Dibuat</th><th>ID eksternal</th><th>Mesin</th><th>Tujuan</th><th>Nominal</th><th>Status</th><th>Dibayar</th></tr></thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        @php
                            $transactionStatus = [
                                'pending' => ['Menunggu pembayaran', 'warning'],
                                'paid' => ['Dibayar', 'success'],
                                'expired' => ['Kedaluwarsa', 'secondary'],
                                'failed' => ['Gagal', 'danger'],
                            ][$transaction->status] ?? [$transaction->status, 'secondary'];
                        @endphp
                        <tr>
                            <td class="text-nowrap">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-break"><code>{{ $transaction->external_id }}</code></td>
                            <td><span class="fw-semibold">{{ $transaction->machine->name }}</span><small class="d-block text-secondary">{{ $transaction->machine->code }}</small></td>
                            <td>{{ $transaction->purpose === 'initial' ? 'Sesi baru' : 'Tambah waktu' }}</td>
                            <td class="text-nowrap tabular-nums">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                            <td><span class="badge rounded-pill text-bg-{{ $transactionStatus[1] }}">{{ $transactionStatus[0] }}</span></td>
                            <td class="text-nowrap">{{ $transaction->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><x-icon name="receipt" /><p>Tidak ada transaksi yang cocok dengan filter.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-3">{{ $transactions->links() }}</div>
</x-app-layout>
