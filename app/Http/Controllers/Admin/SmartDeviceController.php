<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendDeviceCommand;
use App\Models\AuditLog;
use App\Models\Machine;
use App\Models\SmartConnection;
use App\Models\SmartDevice;
use App\Services\Device\DeviceCommandService;
use Illuminate\Http\Request;

class SmartDeviceController extends Controller
{
    public function index()
    {
        return view('admin.smart-devices.index', [
            'devices' => SmartDevice::with(['machine', 'connection'])->latest()->get(),
            'connections' => SmartConnection::where('is_active', true)->get(),
            'machines' => Machine::whereDoesntHave('smartDevice')->where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'smart_connection_id' => ['required', 'exists:smart_connections,id'],
            'machine_id' => ['required', 'exists:machines,id', 'unique:smart_devices,machine_id'],
            'device_id' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
        ]);

        $device = SmartDevice::create($validated);
        $this->audit($request, 'smart_device.created', $device);

        return to_route('admin.smart-devices.index')->with('status', 'Smart Plug berhasil dipetakan.');
    }

    public function command(Request $request, SmartDevice $smart_device, DeviceCommandService $service)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:on,off'],
        ]);

        $command = $service->enqueue($smart_device, $validated['action']);
        SendDeviceCommand::dispatch($command->id);

        return back()->with('status', 'Perintah dikirim ke antrian. Status perangkat dicatat terpisah.');
    }

    private function audit(Request $request, string $action, SmartDevice $device): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => SmartDevice::class,
            'subject_id' => $device->id,
            'ip_address' => $request->ip(),
        ]);
    }
}
