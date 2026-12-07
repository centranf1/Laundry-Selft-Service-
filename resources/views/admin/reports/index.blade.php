<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">ANALISIS USAHA</p>
            <h1>Laporan transaksi</h1>
            <p>Rekap pendapatan berdasarkan waktu pembayaran yang telah diverifikasi.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('admin.reports.export', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}">Unduh CSV</a>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="card mb-4">
        <div class="card-body p-lg-4">
            <div class="row g-3 align-items-end">
                <div class="col-sm-5 col-lg-3"><label class="form-label" for="report-from">Dari tanggal</label><input class="form-control" id="report-from" type="date" name="from" value="{{ $from->toDateString() }}"></div>
                <div class="col-sm-5 col-lg-3"><label class="form-label" for="report-to">Sampai tanggal</label><input class="form-control" id="report-to" type="date" name="to" value="{{ $to->toDateString() }}"></div>
                <div class="col-sm-2 col-lg-2"><button class="btn btn-primary w-100" type="submit">Terapkan</button></div>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <section class="card h-100"><div class="card-body p-lg-4">
                <span class="feature-icon mb-3"><x-icon name="chart" /></span>
                <p class="text-secondary mb-1">Pendapatan dibayar</p>
                <p class="h2 tabular-nums mb-0">Rp {{ number_format($report['revenue'], 0, ',', '.') }}</p>
                <small class="text-secondary">{{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</small>
            </div></section>
        </div>
        <div class="col-md-6">
            <section class="card h-100"><div class="card-body p-lg-4">
                <span class="feature-icon mb-3"><x-icon name="receipt" /></span>
                <p class="text-secondary mb-1">Transaksi dibayar</p>
                <p class="h2 tabular-nums mb-0">{{ number_format($report['paid_transactions'], 0, ',', '.') }}</p>
                <small class="text-secondary">Pembayaran terverifikasi pada periode ini</small>
            </div></section>
        </div>
    </div>

    <section class="card">
        <div class="card-header px-3 px-lg-4 py-3">
            <h2 class="h6 mb-1">Rekap harian</h2>
            <p class="small text-secondary mb-0">{{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</p>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Tanggal pembayaran</th><th class="text-end">Transaksi dibayar</th><th class="text-end">Pendapatan</th></tr></thead>
                <tbody>
                    @forelse ($report['daily'] as $row)
                        <tr>
                            <td>{{ \Carbon\CarbonImmutable::parse($row['date'])->format('d/m/Y') }}</td>
                            <td class="text-end tabular-nums">{{ number_format($row['transactions'], 0, ',', '.') }}</td>
                            <td class="text-end tabular-nums">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3"><div class="empty-state"><x-icon name="chart" /><p>Belum ada transaksi dibayar pada periode ini.</p></div></td></tr>
                    @endforelse
                </tbody>
                <tfoot><tr class="fw-semibold"><td>Total</td><td class="text-end tabular-nums">{{ number_format($report['paid_transactions'], 0, ',', '.') }}</td><td class="text-end tabular-nums">Rp {{ number_format($report['revenue'], 0, ',', '.') }}</td></tr></tfoot>
            </table>
        </div>
    </section>
</x-app-layout>
