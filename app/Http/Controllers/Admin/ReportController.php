<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private SalesReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $period = $request->get('period', 'month');
        $from = $request->filled('from') ? Carbon::parse($request->from) : null;
        $to = $request->filled('to') ? Carbon::parse($request->to) : null;

        $summary = $this->reportService->summary($period, $from, $to);
        $chartData = $this->reportService->chartData($period, $from, $to);
        $topProducts = $this->reportService->topProducts(10, $from, $to);
        $paymentMethods = $this->reportService->paymentMethodBreakdown($from, $to);

        return view('pages.admin.reports.index', compact(
            'summary', 'chartData', 'topProducts', 'paymentMethods', 'period'
        ));
    }

    /**
     * Export CSV
     */
    public function export(Request $request)
    {
        $period = $request->get('period', 'month');
        $from = $request->filled('from') ? Carbon::parse($request->from) : null;
        $to = $request->filled('to') ? Carbon::parse($request->to) : null;

        $summary = $this->reportService->summary($period, $from, $to);
        $topProducts = $this->reportService->topProducts(50, $from, $to);

        $filename = "laporan-penjualan-{$summary['start_date']}-to-{$summary['end_date']}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($summary, $topProducts) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['=== LAPORAN PENJUALAN ===']);
            fputcsv($file, ['Periode', $summary['start_date'] . ' s/d ' . $summary['end_date']]);
            fputcsv($file, ['Total Transaksi', $summary['total_transactions']]);
            fputcsv($file, ['Total Omset', $summary['total_omset']]);
            fputcsv($file, ['Total Fee', $summary['total_fee']]);
            fputcsv($file, ['Total Diskon', $summary['total_discount']]);
            fputcsv($file, ['Profit', $summary['profit']]);
            fputcsv($file, ['']);
            fputcsv($file, ['=== TOP PRODUK ===']);
            fputcsv($file, ['Produk', 'Terjual', 'Revenue']);

            foreach ($topProducts as $p) {
                fputcsv($file, [$p['product_name'], $p['total_sold'], $p['total_revenue']]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
