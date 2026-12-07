<x-app-layout>
    <div class="container">
        <h1 class="h3 mb-4">Sesi Penggunaan</h1>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>Mesin</th><th>Status</th><th>Mulai</th><th>Berakhir</th><th>Durasi</th><th>Versi</th><th>Keterangan</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($sessions as $session)
                            <tr>
                                <td>{{ $session->machine->name }}</td>
                                <td>{{ $session->status }}</td>
                                <td>{{ $session->started_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                                <td>{{ $session->ends_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                                <td>{{ $session->duration_minutes }} menit</td>
                                <td>{{ $session->version }}</td>
                                <td>{{ $session->failure_reason ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $sessions->links() }}</div>
    </div>
</x-app-layout>
