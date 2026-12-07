<?php

use App\Models\Machine;
use App\Models\MachineCategory;
use App\Models\Transaction;
use App\Models\User;
use Carbon\CarbonImmutable;

function createAdminReportMachine(string $code = 'REPORT-01'): Machine
{
    $category = MachineCategory::create([
        'name' => 'Laporan '.$code,
        'slug' => strtolower($code),
        'is_active' => true,
    ]);

    return Machine::create([
        'category_id' => $category->id,
        'name' => 'Mesin '.$code,
        'code' => $code,
        'status' => 'available',
        'is_active' => true,
    ]);
}

function createReportEntry(
    Machine $machine,
    string $externalId,
    string $status,
    int $amount,
    string $purpose,
    string $createdAt,
    ?string $paidAt = null,
): Transaction {
    $transaction = Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => $externalId,
        'provider' => 'midtrans',
        'amount' => $amount,
        'duration_minutes' => 30,
        'purpose' => $purpose,
        'status' => $status,
        'paid_at' => $paidAt,
    ]);

    $transaction->forceFill(['created_at' => CarbonImmutable::parse($createdAt)])->saveQuietly();

    return $transaction;
}

test('dashboard and report use the same paid transaction totals for the selected period', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $machine = createAdminReportMachine();
    createReportEntry($machine, 'paid-dec-02', 'paid', 8000, 'initial', '2026-12-02 10:00:00', '2026-12-02 10:05:00');
    createReportEntry($machine, 'paid-dec-07', 'paid', 7000, 'extension', '2026-12-07 10:00:00', '2026-12-07 10:05:00');
    createReportEntry($machine, 'pending-dec-03', 'pending', 12000, 'initial', '2026-12-03 10:00:00');
    createReportEntry($machine, 'paid-nov-30', 'paid', 9000, 'initial', '2026-11-30 10:00:00', '2026-11-30 10:05:00');

    $period = ['from' => '2026-12-01', 'to' => '2026-12-07'];
    $dashboard = $this->actingAs($admin)->get(route('dashboard', $period))->assertOk();
    $report = $this->get(route('admin.reports.index', $period))->assertOk();
    $historicalReport = $this->get(route('admin.reports.index', ['to' => '2026-11-30']))->assertOk();

    expect($dashboard->viewData('report')['revenue'])->toBe(15000)
        ->and($dashboard->viewData('report')['paid_transactions'])->toBe(2)
        ->and($report->viewData('report')['revenue'])->toBe($dashboard->viewData('report')['revenue'])
        ->and($report->viewData('report')['paid_transactions'])->toBe($dashboard->viewData('report')['paid_transactions'])
        ->and($historicalReport->viewData('report')['revenue'])->toBe(9000)
        ->and($dashboard->viewData('machineStatuses')['available'])->toBe(1);
});

test('report export contains daily paid totals and the period total', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $machine = createAdminReportMachine();
    createReportEntry($machine, 'paid-export-01', 'paid', 5000, 'initial', '2026-12-06 09:00:00', '2026-12-06 09:05:00');

    $response = $this->actingAs($admin)->get(route('admin.reports.export', [
        'from' => '2026-12-01',
        'to' => '2026-12-07',
    ]))->assertOk();
    $rows = array_map('str_getcsv', array_filter(explode("\n", $response->streamedContent())));

    expect($response->headers->get('content-type'))->toContain('text/csv')
        ->and($rows[0])->toBe(['Tanggal', 'Pendapatan (Rp)', 'Transaksi dibayar'])
        ->and($rows[1])->toBe(['2026-12-06', '5000', '1'])
        ->and($rows[2])->toBe(['TOTAL', '5000', '1']);
});

test('transaction filters combine period, status, purpose, and machine', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $machine = createAdminReportMachine('REPORT-02');
    $otherMachine = createAdminReportMachine('REPORT-03');
    $match = createReportEntry($machine, 'filter-match', 'paid', 5000, 'extension', '2026-12-04 10:00:00', '2026-12-04 10:05:00');
    createReportEntry($machine, 'filter-pending', 'pending', 5000, 'extension', '2026-12-04 11:00:00');
    createReportEntry($otherMachine, 'filter-other-machine', 'paid', 5000, 'extension', '2026-12-04 12:00:00', '2026-12-04 12:05:00');
    createReportEntry($machine, 'filter-outside-period', 'paid', 5000, 'extension', '2026-11-30 12:00:00', '2026-11-30 12:05:00');

    $response = $this->actingAs($admin)->get(route('admin.transactions.index', [
        'from' => '2026-12-01',
        'to' => '2026-12-07',
        'status' => 'paid',
        'purpose' => 'extension',
        'machine_id' => $machine->id,
    ]))->assertOk();

    expect($response->viewData('transactions')->total())->toBe(1)
        ->and($response->viewData('transactions')->first()->id)->toBe($match->id);
});

test('non-admin users cannot view the business dashboard', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    $this->actingAs($staff)->get(route('dashboard'))->assertForbidden();
});

test('report period rejects an end date before its start date', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->getJson(route('admin.reports.index', ['from' => '2026-12-07', 'to' => '2026-12-01']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('to');
});

test('report period rejects malformed dates with a validation response', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->getJson(route('admin.reports.index', ['from' => 'not-a-date']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('from');
});
