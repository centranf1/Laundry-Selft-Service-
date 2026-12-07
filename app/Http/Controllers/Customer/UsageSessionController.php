<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\UsageSession;
use App\Services\Session\SessionService;

class UsageSessionController extends Controller
{
    public function status(string $token, SessionService $sessions)
    {
        $machine = Machine::where('qr_token', $token)->firstOrFail();
        $session = UsageSession::query()
            ->where('machine_id', $machine->id)
            ->whereIn('status', ['pending_activation', 'active', 'ending', 'activation_failed', 'device_error'])
            ->latest('id')
            ->first();

        return response()->json($session
            ? $sessions->timer($session)
            : ['status' => 'idle', 'remaining_seconds' => 0, 'ends_at' => null, 'version' => null]);
    }
}
