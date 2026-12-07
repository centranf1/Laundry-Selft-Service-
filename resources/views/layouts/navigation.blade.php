@php
    $sections = [
        'Ikhtisar' => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'dashboard', 'active' => 'dashboard'],
        ],
        'Operasional' => [
            ['label' => 'Mesin', 'route' => 'admin.machines.index', 'icon' => 'machine', 'active' => 'admin.machines.*'],
            ['label' => 'Kategori mesin', 'route' => 'admin.machine-categories.index', 'icon' => 'category', 'active' => 'admin.machine-categories.*'],
            ['label' => 'Sesi penggunaan', 'route' => 'admin.usage-sessions.index', 'icon' => 'session', 'active' => 'admin.usage-sessions.*'],
            ['label' => 'Transaksi', 'route' => 'admin.transactions.index', 'icon' => 'receipt', 'active' => 'admin.transactions.*'],
            ['label' => 'Laporan', 'route' => 'admin.reports.index', 'icon' => 'chart', 'active' => 'admin.reports.*'],
        ],
        'Integrasi & tarif' => [
            ['label' => 'Aturan tarif', 'route' => 'admin.pricing-rules.index', 'icon' => 'category', 'active' => 'admin.pricing-rules.*'],
            ['label' => 'Gateway pembayaran', 'route' => 'admin.payment-gateways.index', 'icon' => 'receipt', 'active' => 'admin.payment-gateways.*'],
            ['label' => 'Koneksi Tuya', 'route' => 'admin.smart-connections.index', 'icon' => 'plug', 'active' => 'admin.smart-connections.*'],
            ['label' => 'Smart Plug', 'route' => 'admin.smart-devices.index', 'icon' => 'bolt', 'active' => 'admin.smart-devices.*'],
            ['label' => 'Pemetaan fungsi', 'route' => 'admin.device-function-maps.index', 'icon' => 'settings', 'active' => 'admin.device-function-maps.*'],
        ],
        'Sistem' => [
            ['label' => 'Pengaturan', 'route' => 'admin.settings.index', 'icon' => 'settings', 'active' => 'admin.settings.*'],
            ['label' => 'Audit log', 'route' => 'admin.audit.index', 'icon' => 'shield', 'active' => 'admin.audit.*'],
        ],
    ];

    $titles = collect($sections)->flatten(1)->keyBy('route');
    $currentTitle = $titles->first(fn ($item) => request()->routeIs($item['active']))['label'] ?? 'Laundry';
    $primaryMobileItems = collect($sections)->flatten(1)->filter(fn ($item) => in_array($item['route'], ['dashboard', 'admin.machines.index', 'admin.transactions.index', 'admin.usage-sessions.index'], true));
@endphp

<div class="admin-sidebar d-none d-lg-flex">
    <a class="brand-lockup" href="{{ route('dashboard') }}">
        <span class="brand-mark"><x-icon name="droplet" /></span>
        <span class="brand-copy"><strong>Laundry</strong><small>Self-service</small></span>
    </a>

    <div class="sidebar-caption">WORKSPACE</div>
    <nav class="sidebar-nav" aria-label="Navigasi utama">
        @foreach ($sections as $section => $items)
            <div class="nav-section">
                <div class="nav-section-label">{{ $section }}</div>
                @foreach ($items as $item)
                    <a class="sidebar-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}" href="{{ route($item['route']) }}" @if(request()->routeIs($item['active'])) aria-current="page" @endif>
                        <x-icon :name="$item['icon']" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="sidebar-footer">
        <div class="account-card">
            <span class="account-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
            <span class="account-details"><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></span>
            <a class="icon-button" href="{{ route('profile.edit') }}" aria-label="Profil akun" title="Profil akun"><x-icon name="user" /></a>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="sidebar-logout" type="submit"><x-icon name="logout" /><span>Keluar</span></button>
        </form>
    </div>
</div>

<header class="mobile-topbar d-lg-none">
    <a class="brand-lockup" href="{{ route('dashboard') }}">
        <span class="brand-mark"><x-icon name="droplet" /></span>
        <span class="brand-copy"><strong>Laundry</strong><small>{{ $currentTitle }}</small></span>
    </a>
    <button class="icon-button mobile-menu-trigger" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavigation" aria-controls="mobileNavigation" aria-label="Buka navigasi">
        <x-icon name="menu" />
    </button>
</header>

<div class="offcanvas offcanvas-start mobile-navigation" tabindex="-1" id="mobileNavigation" aria-labelledby="mobileNavigationTitle">
    <div class="offcanvas-header">
        <a class="brand-lockup" href="{{ route('dashboard') }}">
            <span class="brand-mark"><x-icon name="droplet" /></span>
            <span class="brand-copy"><strong>Laundry</strong><small>Self-service</small></span>
        </a>
        <button class="icon-button" type="button" data-bs-dismiss="offcanvas" aria-label="Tutup navigasi"><x-icon name="close" /></button>
    </div>
    <div class="offcanvas-body">
        <span id="mobileNavigationTitle" class="sidebar-caption">MENU</span>
        <nav class="sidebar-nav" aria-label="Navigasi seluler">
            @foreach ($sections as $section => $items)
                <div class="nav-section">
                    <div class="nav-section-label">{{ $section }}</div>
                    @foreach ($items as $item)
                        <a class="sidebar-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}" href="{{ route($item['route']) }}" @if(request()->routeIs($item['active'])) aria-current="page" @endif>
                            <x-icon :name="$item['icon']" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="mobile-account">
            <a class="sidebar-link" href="{{ route('profile.edit') }}"><x-icon name="user" /><span>Profil akun</span></a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sidebar-link w-100" type="submit"><x-icon name="logout" /><span>Keluar</span></button>
            </form>
        </div>
    </div>
</div>

<nav class="mobile-tabbar d-lg-none" aria-label="Navigasi cepat">
    @foreach ($primaryMobileItems as $item)
        <a class="mobile-tab {{ request()->routeIs($item['active']) ? 'is-active' : '' }}" href="{{ route($item['route']) }}" @if(request()->routeIs($item['active'])) aria-current="page" @endif>
            <x-icon :name="$item['icon']" />
            <span>{{ $item['label'] === 'Sesi penggunaan' ? 'Sesi' : $item['label'] }}</span>
        </a>
    @endforeach
    <button class="mobile-tab" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavigation" aria-controls="mobileNavigation">
        <x-icon name="menu" />
        <span>Lainnya</span>
    </button>
</nav>
