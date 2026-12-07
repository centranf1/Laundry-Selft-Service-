<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        return view('admin.payment-gateways.index', [
            'gateway' => PaymentGateway::where('provider', 'midtrans')->first(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'environment' => ['required', 'in:sandbox,production'],
            'server_key' => ['nullable', 'string', 'max:255'],
            'client_key' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $gateway = PaymentGateway::firstOrNew(['provider' => 'midtrans']);
        $gateway->name = $validated['name'];
        $gateway->environment = $validated['environment'];
        $gateway->is_active = $request->boolean('is_active');
        if (! empty($validated['server_key'])) {
            $gateway->server_key = $validated['server_key'];
        }
        if (! empty($validated['client_key'])) {
            $gateway->client_key = $validated['client_key'];
        }
        $gateway->save();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'payment_gateway.updated',
            'subject_type' => PaymentGateway::class,
            'subject_id' => $gateway->id,
            'ip_address' => $request->ip(),
        ]);

        return to_route('admin.payment-gateways.index')->with('status', 'Konfigurasi gateway berhasil disimpan.');
    }
}
