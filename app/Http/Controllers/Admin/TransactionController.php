<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionFilterRequest;
use App\Models\Machine;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index(TransactionFilterRequest $request)
    {
        [$from, $to] = $request->period();
        $filters = $request->validated();

        $transactions = Transaction::query()
            ->with('machine')
            ->whereBetween('created_at', [$from, $to])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['purpose'] ?? null, fn ($query, $purpose) => $query->where('purpose', $purpose))
            ->when($filters['machine_id'] ?? null, fn ($query, $machineId) => $query->where('machine_id', $machineId))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.transactions.index', [
            'transactions' => $transactions,
            'machines' => Machine::query()->orderBy('name')->get(['id', 'name', 'code']),
            'filters' => [
                ...$filters,
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
            ],
            'statuses' => TransactionFilterRequest::STATUSES,
            'purposes' => TransactionFilterRequest::PURPOSES,
        ]);
    }
}
