<nav class="navbar navbar-expand-lg border-bottom" style="background: var(--color-surface);">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">
            <i class="bi bi-droplet-half me-2"></i>Laundry
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavigation">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                @can('admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.settings.index') }}">Pengaturan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.audit.index') }}">Audit Log</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.machine-categories.index') }}">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.machines.index') }}">Mesin</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.pricing-rules.index') }}">Tarif</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.payment-gateways.index') }}">Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.smart-connections.index') }}">Koneksi Tuya</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.smart-devices.index') }}">Smart Plug</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.usage-sessions.index') }}">Sesi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.transactions.index') }}">Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.reports.index') }}">Laporan</a></li>
                @endcan
            </ul>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-secondary rounded-pill" type="submit">Keluar</button>
            </form>
        </div>
    </div>
</nav>
