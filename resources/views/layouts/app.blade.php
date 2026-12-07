@php
    $navigationSections = [
        ['route' => 'dashboard', 'active' => 'dashboard', 'label' => 'Dashboard'],
        ['route' => 'admin.machines.index', 'active' => 'admin.machines.*', 'label' => 'Mesin'],
        ['route' => 'admin.machine-categories.index', 'active' => 'admin.machine-categories.*', 'label' => 'Kategori mesin'],
        ['route' => 'admin.usage-sessions.index', 'active' => 'admin.usage-sessions.*', 'label' => 'Sesi penggunaan'],
        ['route' => 'admin.transactions.index', 'active' => 'admin.transactions.*', 'label' => 'Transaksi'],
        ['route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'label' => 'Laporan'],
        ['route' => 'admin.pricing-rules.index', 'active' => 'admin.pricing-rules.*', 'label' => 'Aturan tarif'],
        ['route' => 'admin.payment-gateways.index', 'active' => 'admin.payment-gateways.*', 'label' => 'Gateway pembayaran'],
        ['route' => 'admin.smart-connections.index', 'active' => 'admin.smart-connections.*', 'label' => 'Koneksi Tuya'],
        ['route' => 'admin.smart-devices.index', 'active' => 'admin.smart-devices.*', 'label' => 'Smart Plug'],
        ['route' => 'admin.device-function-maps.index', 'active' => 'admin.device-function-maps.*', 'label' => 'Pemetaan fungsi'],
        ['route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'label' => 'Pengaturan'],
        ['route' => 'admin.audit.index', 'active' => 'admin.audit.*', 'label' => 'Audit log'],
    ];
    $currentTitle = collect($navigationSections)->first(fn ($item) => request()->routeIs($item['active']))['label'] ?? 'Laundry';
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $currentTitle }} · {{ config('app.name', 'Laundry Self-Service') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="admin-body">
        @include('layouts.navigation')

        <div class="admin-main">
            <header class="admin-topbar d-none d-lg-flex">
                <div>
                    <span class="eyebrow">WORKSPACE / {{ $currentTitle }}</span>
                </div>
                <div class="topbar-actions">
                    <a class="topbar-account" href="{{ route('profile.edit') }}">
                        <span class="account-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        <span><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></span>
                    </a>
                </div>
            </header>

            <main class="admin-content">
                @if (session('status'))
                    <div class="alert alert-success app-flash" role="status">
                        <x-icon name="check" />
                        <span>{{ ['profile-updated' => 'Profil berhasil diperbarui.', 'password-updated' => 'Kata sandi berhasil diperbarui.', 'verification-link-sent' => 'Tautan verifikasi telah dikirim.'][session('status')] ?? session('status') }}</span>
                        <button class="icon-button" type="button" data-bs-dismiss="alert" aria-label="Tutup notifikasi"><x-icon name="close" /></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger app-flash" role="alert">
                        <x-icon name="warning" />
                        <div>
                            <strong>Periksa kembali data yang dimasukkan.</strong>
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button class="icon-button" type="button" data-bs-dismiss="alert" aria-label="Tutup notifikasi"><x-icon name="close" /></button>
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
