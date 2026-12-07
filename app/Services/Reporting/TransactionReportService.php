<?php

namespace App\Services\Reporting;

use App\Models\Transaction;
use Carbon\CarbonImmutable;

class TransactionReportService
{
    public function summarize(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $daily = Transaction::query()
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$from, $to])
            ->selectRaw('DATE(paid_at) as paid_date, COUNT(*) as transactions, COALESCE(SUM(amount), 0) as revenue')
            ->groupByRaw('DATE(paid_at)')
            ->orderBy('paid_date')
            ->get()
            ->map(static fn (object $row): array => [
                'date' => (string) $row->paid_date,
                'revenue' => (int) $row->revenue,
                'transactions' => (int) $row->transactions,
            ]);

        return [
            'revenue' => (int) $daily->sum('revenue'),
            'paid_transactions' => (int) $daily->sum('transactions'),
            'daily' => $daily,
        ];
    }
}
