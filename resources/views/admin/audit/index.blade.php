<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">KEAMANAN & JEJAK PERUBAHAN</p>
            <h1>Audit log</h1>
            <p>Riwayat perubahan konfigurasi dan tindakan administrator.</p>
        </div>
    </div>

    <section class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Waktu</th><th>Administrator</th><th>Aksi</th><th>Alamat IP</th></tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $log->user?->name ?? 'Akun dihapus' }}</td>
                            <td><span class="badge rounded-pill text-bg-secondary">{{ str_replace(['.', '_'], ' ', $log->action) }}</span></td>
                            <td class="tabular-nums">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty-state"><x-icon name="shield" /><p>Belum ada aktivitas yang tercatat.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-3">{{ $logs->links() }}</div>
</x-app-layout>
