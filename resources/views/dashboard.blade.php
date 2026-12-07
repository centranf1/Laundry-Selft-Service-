<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">RINGKASAN OPERASIONAL</p>
            <h1>Dashboard</h1>
            <p>Pantau pendapatan dan ketersediaan mesin untuk periode yang dipilih.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('admin.reports.index', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}">Buka laporan</a>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="card mb-4">
        <div class="card-body py-3">
            <div class="row g-3 align-items-end">
                <div class="col-sm-5 col-lg-3"><label class="form-label" for="dashboard-from">Dari tanggal</label><input class="form-control" id="dashboard-from" type="date" name="from" value="{{ $from->toDateString() }}"></div>
                <div class="col-sm-5 col-lg-3"><label class="form-label" for="dashboard-to">Sampai tanggal</label><input class="form-control" id="dashboard-to" type="date" name="to" value="{{ $to->toDateString() }}"></div>
                <div class="col-sm-2 col-lg-2"><button class="btn btn-primary w-100" type="submit">Terapkan</button></div>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <section class="card h-100"><div class="card-body p-lg-4">
                <span class="feature-icon mb-3"><x-icon name="chart" /></span>
                <p class="text-secondary mb-1">Pendapatan dibayar</p>
                <p class="h2 tabular-nums mb-0">Rp {{ number_format($report['revenue'], 0, ',', '.') }}</p>
                <small class="text-secondary">{{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</small>
            </div></section>
        </div>
        <div class="col-sm-6 col-xl-4">
            <section class="card h-100"><div class="card-body p-lg-4">
                <span class="feature-icon mb-3"><x-icon name="receipt" /></span>
                <p class="text-secondary mb-1">Transaksi dibayar</p>
                <p class="h2 tabular-nums mb-0">{{ number_format($report['paid_transactions'], 0, ',', '.') }}</p>
                <small class="text-secondary">Pembayaran terverifikasi pada periode ini</small>
            </div></section>
        </div>
        <div class="col-sm-6 col-xl-4">
            <section class="card h-100"><div class="card-body p-lg-4">
                <span class="feature-icon mb-3"><x-icon name="machine" /></span>
                <p class="text-secondary mb-1">Mesin tersedia</p>
                <p class="h2 tabular-nums mb-0">{{ number_format($machineStatuses['available'], 0, ',', '.') }}</p>
                <small class="text-secondary">Dari {{ number_format(array_sum($machineStatuses), 0, ',', '.') }} mesin</small>
            </div></section>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="card h-100">
                <div class="card-body p-lg-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div><h2 class="h5 mb-1">Pendapatan harian</h2><p class="text-secondary small mb-0">Berdasarkan transaksi yang telah dibayar</p></div>
                        <span class="small text-secondary">{{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</span>
                    </div>
                    <div class="report-chart position-relative">
                        <canvas
                            id="revenue-chart"
                            role="img"
                            aria-label="Grafik pendapatan harian"
                            data-labels="@js($report['daily']->pluck('date')->values())"
                            data-values="@js($report['daily']->pluck('revenue')->values())"
                        ></canvas>
                    </div>
                    @if ($report['daily']->isEmpty())
                        <p class="text-secondary text-center mb-0">Belum ada transaksi dibayar pada periode ini.</p>
                    @endif
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="card h-100">
                <div class="card-body p-lg-4">
                    <h2 class="h5 mb-3">Status mesin</h2>
                    @foreach (['available' => ['Tersedia', 'success'], 'in_use' => ['Digunakan', 'primary'], 'offline' => ['Offline', 'secondary'], 'maintenance' => ['Pemeliharaan', 'warning']] as $status => $display)
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <span>{{ $display[0] }}</span>
                            <span class="badge rounded-pill text-bg-{{ $display[1] }} tabular-nums">{{ number_format($machineStatuses[$status], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <a class="btn btn-outline-primary w-100 mt-3" href="{{ route('admin.machines.index') }}">Kelola mesin</a>
                </div>
            </section>
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/admin-dashboard.js')
    @endpush
</x-app-layout>
