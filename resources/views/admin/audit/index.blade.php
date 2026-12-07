<x-app-layout>
    <div class="container">
        <h1 class="h3 mb-4">Audit Log</h1>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>Waktu</th><th>Administrator</th><th>Aksi</th><th>IP</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                <td>{{ $log->user?->name ?? '-' }}</td>
                                <td>{{ $log->action }}</td>
                                <td>{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $logs->links() }}</div>
    </div>
</x-app-layout>
