<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SmartConnection;
use Illuminate\Http\Request;

class SmartConnectionController extends Controller
{
    public function index()
    {
        return view('admin.smart-connections.index', [
            'connections' => SmartConnection::withCount('devices')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'base_url' => ['required', 'url', 'max:255'],
            'client_id' => ['required', 'string', 'max:255'],
            'client_secret' => ['required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $connection = SmartConnection::create([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);
        $this->audit($request, 'smart_connection.created', $connection);

        return to_route('admin.smart-connections.index')->with('status', 'Koneksi Tuya tersimpan. Integrasi perangkat masih diblokir menunggu kredensial dan konfigurasi resmi.');
    }

    public function update(Request $request, SmartConnection $smart_connection)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'base_url' => ['required', 'url', 'max:255'],
            'client_id' => ['nullable', 'string', 'max:255'],
            'client_secret' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $smart_connection->name = $validated['name'];
        $smart_connection->base_url = $validated['base_url'];
        $smart_connection->is_active = $request->boolean('is_active');
        if (! empty($validated['client_id'])) {
            $smart_connection->client_id = $validated['client_id'];
        }
        if (! empty($validated['client_secret'])) {
            $smart_connection->client_secret = $validated['client_secret'];
        }
        $smart_connection->save();
        $this->audit($request, 'smart_connection.updated', $smart_connection);

        return to_route('admin.smart-connections.index')->with('status', 'Koneksi Tuya diperbarui.');
    }

    private function audit(Request $request, string $action, SmartConnection $connection): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => SmartConnection::class,
            'subject_id' => $connection->id,
            'ip_address' => $request->ip(),
        ]);
    }
}
