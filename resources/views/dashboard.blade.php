<x-app-layout>
    <div class="container-fluid">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <p class="text-secondary mb-1">Ringkasan operasional</p>
                <h1 class="h3 mb-0">Dashboard</h1>
            </div>
            <form method="GET" action="{{ route('dashboard') }}" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label mb-1" for="dashboard-from">Dari</label>
                    <input class="form-control" id="dashboard-from" type="date" name="from" value="{{ $from->toDateString() }}">
                </div>
                <div class="col-auto">
                    <label class="form-label mb-1" for="dashboard-to">Sampai</label>
                    <input class="form-control" id="dashboard-to" type="date" name="to" value="{{ $to->toDateString() }}">
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary rounded-pill px-4" type="submit">Terapkan</button>
                </div>
            </form>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary">Pendapatan dibayar</div>
                        <div class="h2 mt-2 mb-0 tabular-nums">Rp {{ number_format($report['revenue'], 0, ',', '.') }}</div>
                        <div class="small text-secondary mt-2">{{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary">Transaksi dibayar</div>
                        <div class="h2 mt-2 mb-0 tabular-nums">{{ number_format($report['paid_transactions'], 0, ',', '.') }}</div>
                        <div class="small text-secondary mt-2">Transaksi berstatus dibayar pada periode ini</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary">Mesin tersedia</div>
                        <div class="h2 mt-2 mb-0 tabular-nums">{{ number_format($machineStatuses['available'], 0, ',', '.') }}</div>
                        <div class="small text-secondary mt-2">Dari {{ number_format(array_sum($machineStatuses), 0, ',', '.') }} mesin</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <h2 class="h5 mb-1">Pendapatan harian</h2>
                                <p class="text-secondary small mb-0">Berdasarkan transaksi yang telah dibayar</p>
                            </div>
                            <a class="btn btn-sm btn-outline-primary rounded-pill" href="{{ route('admin.reports.index', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}">Lihat laporan</a>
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
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Status mesin</h2>
                        @foreach (['available' => 'Tersedia', 'in_use' => 'Digunakan', 'offline' => 'Offline', 'maintenance' => 'Pemeliharaan'] as $status => $label)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span>{{ $label }}</span>
                                <span class="fw-semibold tabular-nums">{{ number_format($machineStatuses[$status], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <a class="btn btn-outline-primary rounded-pill w-100 mt-3" href="{{ route('admin.machines.index') }}">Kelola mesin</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/admin-dashboard.js')
    @endpush
</x-app-layout>
