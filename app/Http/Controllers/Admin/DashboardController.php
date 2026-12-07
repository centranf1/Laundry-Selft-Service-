<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PeriodFilterRequest;
use App\Models\Machine;
use App\Services\Reporting\TransactionReportService;

class DashboardController extends Controller
{
    public function __invoke(PeriodFilterRequest $request, TransactionReportService $reports)
    {
        [$from, $to] = $request->period();
        $machineStatuses = Machine::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(static fn ($total): int => (int) $total);

        return view('dashboard', [
            'from' => $from,
            'to' => $to,
            'report' => $reports->summarize($from, $to),
            'machineStatuses' => [
                'available' => $machineStatuses->get('available', 0),
                'in_use' => $machineStatuses->get('in_use', 0),
                'offline' => $machineStatuses->get('offline', 0),
                'maintenance' => $machineStatuses->get('maintenance', 0),
            ],
        ]);
    }
}
