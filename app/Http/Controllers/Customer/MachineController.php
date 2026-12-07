<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\Setting;
use App\Models\UsageSession;
use App\Services\Pricing\PricingService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class MachineController extends Controller
{
    public function show(string $token)
    {
        $machine = Machine::with('category')
            ->where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        return view('customer.machine', [
            'machine' => $machine,
            'minimumAmount' => (int) (Setting::where('key', 'pricing_minimum_amount')->value('value') ?? 0),
            'maximumAmount' => (int) (Setting::where('key', 'pricing_maximum_amount')->value('value') ?? 0),
            'usageSession' => UsageSession::where('machine_id', $machine->id)
                ->whereIn('status', ['pending_activation', 'active', 'ending', 'activation_failed', 'device_error'])
                ->latest('id')
                ->first(),
        ]);
    }

    public function calculateDuration(Request $request, string $token, PricingService $pricing)
    {
        $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        $machine = Machine::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        try {
            $calculation = $pricing->calculate($machine, (int) $request->integer('amount'));

            return response()->json($calculation);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }
}
