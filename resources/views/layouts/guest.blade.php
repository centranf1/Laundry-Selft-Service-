<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laundry Self-Service') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="guest-body">
        <main class="guest-shell">
            <a class="brand-lockup guest-brand" href="{{ url('/') }}">
                <span class="brand-mark"><x-icon name="droplet" /></span>
                <span class="brand-copy"><strong>Laundry</strong><small>Self-service management</small></span>
            </a>
            <section class="guest-card">
                {{ $slot }}
            </section>
            <p class="guest-footer">Sistem pengelolaan laundry mandiri</p>
        </main>
    </body>
</html>
