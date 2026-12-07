<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'settings' => Setting::orderBy('key')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*.key' => ['required', 'string', 'max:100'],
            'settings.*.value' => ['nullable', 'string', 'max:65535'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            foreach ($validated['settings'] as $item) {
                Setting::updateOrCreate(['key' => $item['key']], ['value' => $item['value']]);
            }

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'settings.updated',
                'metadata' => ['keys' => array_column($validated['settings'], 'key')],
                'ip_address' => $request->ip(),
            ]);
        });

        return to_route('admin.settings.index')->with('status', 'Pengaturan berhasil disimpan.');
    }
}
