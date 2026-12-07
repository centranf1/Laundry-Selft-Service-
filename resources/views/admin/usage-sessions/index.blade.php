<x-app-layout>
    <div class="page-header">
        <div>
            <p class="page-kicker">OPERASIONAL</p>
            <h1>Sesi penggunaan</h1>
            <p>Pantau status sesi, durasi, dan kendala aktivasi mesin.</p>
        </div>
        <span class="badge rounded-pill text-bg-secondary">{{ number_format($sessions->total()) }} sesi</span>
    </div>

    <section class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Mesin</th><th>Status sesi</th><th>Mulai</th><th>Berakhir</th><th>Durasi</th><th>Pembayaran</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @forelse ($sessions as $session)
                        @php
                            $sessionStatus = [
                                'pending_activation' => ['Menunggu aktivasi', 'warning'],
                                'active' => ['Aktif', 'success'],
                                'ending' => ['Mematikan mesin', 'primary'],
                                'expired' => ['Selesai', 'secondary'],
                                'activation_failed' => ['Aktivasi gagal', 'danger'],
                                'device_error' => ['Gangguan Smart Plug', 'danger'],
                            ][$session->status] ?? [$session->status, 'secondary'];
                        @endphp
                        <tr>
                            <td><span class="fw-semibold">{{ $session->machine->name }}</span><small class="d-block text-secondary">{{ $session->machine->code }}</small></td>
                            <td><span class="badge rounded-pill text-bg-{{ $sessionStatus[1] }}">{{ $sessionStatus[0] }}</span></td>
                            <td class="text-nowrap">{{ $session->started_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="text-nowrap">{{ $session->ends_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="text-nowrap tabular-nums">{{ number_format($session->duration_minutes) }} menit</td>
                            <td class="text-nowrap tabular-nums">{{ $session->initialTransaction ? 'Rp '.number_format($session->initialTransaction->amount, 0, ',', '.') : '—' }}</td>
                            <td class="text-secondary">{{ $session->failure_reason ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state"><x-icon name="session" /><p>Belum ada sesi penggunaan.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-3">{{ $sessions->links() }}</div>
</x-app-layout>
