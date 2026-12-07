<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PeriodFilterRequest;
use App\Services\Reporting\TransactionReportService;

class ReportController extends Controller
{
    public function index(PeriodFilterRequest $request, TransactionReportService $reports)
    {
        [$from, $to] = $request->period();

        return view('admin.reports.index', [
            'from' => $from,
            'to' => $to,
            'report' => $reports->summarize($from, $to),
        ]);
    }

    public function export(PeriodFilterRequest $request, TransactionReportService $reports)
    {
        [$from, $to] = $request->period();
        $report = $reports->summarize($from, $to);
        $filename = sprintf('laporan-transaksi-%s-%s.csv', $from->toDateString(), $to->toDateString());

        return response()->streamDownload(static function () use ($report): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Tanggal', 'Pendapatan (Rp)', 'Transaksi dibayar'], ',', '"', '');

            foreach ($report['daily'] as $row) {
                fputcsv($stream, [$row['date'], $row['revenue'], $row['transactions']], ',', '"', '');
            }

            fputcsv($stream, ['TOTAL', $report['revenue'], $report['paid_transactions']], ',', '"', '');
            fclose($stream);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
