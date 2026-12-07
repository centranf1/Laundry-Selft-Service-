<x-app-layout>
    <div class="container-fluid">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <p class="text-secondary mb-1">Rekap pendapatan</p>
                <h1 class="h3 mb-0">Laporan transaksi</h1>
            </div>
            <a class="btn btn-outline-primary rounded-pill px-4"
               href="{{ route('admin.reports.export', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}">
                Unduh CSV
            </a>
        </div>

        <form method="GET" action="{{ route('admin.reports.index') }}" class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-5 col-lg-3">
                        <label class="form-label" for="report-from">Dari tanggal</label>
                        <input class="form-control" id="report-from" type="date" name="from" value="{{ $from->toDateString() }}">
                    </div>
                    <div class="col-sm-5 col-lg-3">
                        <label class="form-label" for="report-to">Sampai tanggal</label>
                        <input class="form-control" id="report-to" type="date" name="to" value="{{ $to->toDateString() }}">
                    </div>
                    <div class="col-sm-2 col-lg-2">
                        <button class="btn btn-primary rounded-pill w-100" type="submit">Terapkan</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary">Pendapatan dibayar</div>
                        <div class="h2 mt-2 mb-0 tabular-nums">Rp {{ number_format($report['revenue'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary">Transaksi dibayar</div>
                        <div class="h2 mt-2 mb-0 tabular-nums">{{ number_format($report['paid_transactions'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-3">
                <h2 class="h5 mb-0">Rekap harian</h2>
                <p class="small text-secondary mb-0">{{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</p>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>Tanggal pembayaran</th><th class="text-end">Transaksi dibayar</th><th class="text-end">Pendapatan</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($report['daily'] as $row)
                            <tr>
                                <td>{{ \Carbon\CarbonImmutable::parse($row['date'])->format('d/m/Y') }}</td>
                                <td class="text-end tabular-nums">{{ number_format($row['transactions'], 0, ',', '.') }}</td>
                                <td class="text-end tabular-nums">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada transaksi dibayar pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-semibold">
                            <td>Total</td>
                            <td class="text-end tabular-nums">{{ number_format($report['paid_transactions'], 0, ',', '.') }}</td>
                            <td class="text-end tabular-nums">Rp {{ number_format($report['revenue'], 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
