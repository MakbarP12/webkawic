<?php

namespace App\Services;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Service laporan penjualan
 *
 * Menghitung otomatis: jumlah transaksi, omset, profit, fee, dll
 */
class SalesReportService
{
    /**
     * Laporan ringkasan berdasarkan periode
     */
    public function summary(string $period = 'today', ?Carbon $from = null, ?Carbon $to = null): array
    {
        [$startDate, $endDate] = $this->resolveDateRange($period, $from, $to);

        $baseQuery = Transaction::where('status', 'paid')
            ->whereBetween('paid_at', [$startDate, $endDate]);

        $totalTransactions = (clone $baseQuery)->count();
        $totalOmset = (float) (clone $baseQuery)->sum('amount');
        $totalFee = (float) (clone $baseQuery)->sum('total_fee');
        $totalDiscount = (float) (clone $baseQuery)->sum('discount_amount');
        $totalReceived = (float) (clone $baseQuery)->sum('amount_received');

        // Profit = omset - fee - discount (simplified)
        $profit = $totalOmset - $totalFee - $totalDiscount;

        // Statistik pengiriman
        $delivered = (clone $baseQuery)->whereIn('delivery_status', ['auto_delivered', 'completed'])->count();
        $pendingDelivery = (clone $baseQuery)->whereNotIn('delivery_status', ['auto_delivered', 'completed'])->count();

        return [
            'period' => $period,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_transactions' => $totalTransactions,
            'total_omset' => $totalOmset,
            'total_fee' => $totalFee,
            'total_discount' => $totalDiscount,
            'total_received' => $totalReceived,
            'profit' => $profit,
            'delivered' => $delivered,
            'pending_delivery' => $pendingDelivery,
            'avg_transaction' => $totalTransactions > 0 ? $totalOmset / $totalTransactions : 0,
        ];
    }

    /**
     * Chart data per hari/bulan
     */
    public function chartData(string $period = 'month', ?Carbon $from = null, ?Carbon $to = null): array
    {
        [$startDate, $endDate] = $this->resolveDateRange($period, $from, $to);

        $groupBy = $period === 'year' ? 'MONTH' : 'DATE';
        $format = $period === 'year' ? '%Y-%m' : '%Y-%m-%d';

        $data = Transaction::where('status', 'paid')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->select(
                DB::raw("DATE_FORMAT(paid_at, '{$format}') as date_label"),
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(amount) as total_omset'),
                DB::raw('SUM(amount - COALESCE(total_fee, 0) - COALESCE(discount_amount, 0)) as profit'),
            )
            ->groupBy('date_label')
            ->orderBy('date_label')
            ->get();

        return [
            'labels' => $data->pluck('date_label')->toArray(),
            'transactions' => $data->pluck('total_transactions')->toArray(),
            'omset' => $data->pluck('total_omset')->map(fn ($v) => (float) $v)->toArray(),
            'profit' => $data->pluck('profit')->map(fn ($v) => (float) $v)->toArray(),
        ];
    }

    /**
     * Top produk terlaris
     */
    public function topProducts(int $limit = 10, ?Carbon $from = null, ?Carbon $to = null): array
    {
        $query = Transaction::where('status', 'paid')
            ->select(
                'product_id',
                DB::raw('COUNT(*) as total_sold'),
                DB::raw('SUM(amount) as total_revenue'),
            )
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit($limit)
            ->with('product:id,title,price');

        if ($from && $to) {
            $query->whereBetween('paid_at', [$from, $to]);
        }

        return $query->get()->map(fn ($item) => [
            'product_id' => $item->product_id,
            'product_name' => $item->product?->title ?? 'Deleted',
            'total_sold' => $item->total_sold,
            'total_revenue' => (float) $item->total_revenue,
        ])->toArray();
    }

    /**
     * Konversi pembayaran berdasarkan metode
     */
    public function paymentMethodBreakdown(?Carbon $from = null, ?Carbon $to = null): array
    {
        $query = Transaction::where('status', 'paid')
            ->select(
                'payment_method',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(amount) as total'),
            )
            ->groupBy('payment_method')
            ->orderByDesc('count');

        if ($from && $to) {
            $query->whereBetween('paid_at', [$from, $to]);
        }

        return $query->get()->map(fn ($item) => [
            'method' => $item->payment_method ?? 'Unknown',
            'count' => $item->count,
            'total' => (float) $item->total,
        ])->toArray();
    }

    // ========================= HELPERS =========================

    private function resolveDateRange(string $period, ?Carbon $from, ?Carbon $to): array
    {
        if ($from && $to) return [$from->startOfDay(), $to->endOfDay()];

        return match ($period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'yesterday' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            'all' => [Carbon::parse('2020-01-01'), now()->endOfDay()],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };
    }
}
