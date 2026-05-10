@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Laporan Penjualan</h1>
            <p class="text-gray-400 text-sm mt-1">Analisa transaksi, omset, dan profit - realtime</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.reports.export', ['period' => $period]) }}" class="btn btn-sm bg-emerald-600/20 border-emerald-500/30 text-emerald-300 hover:bg-emerald-600/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export CSV
            </a>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="admin-card p-4">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <div class="flex gap-2">
                @foreach(['today' => 'Hari Ini', 'week' => 'Minggu', 'month' => 'Bulan', 'year' => 'Tahun', 'all' => 'Semua'] as $key => $label)
                    <a href="{{ route('admin.reports.index', ['period' => $key]) }}"
                       class="btn btn-sm {{ $period === $key ? 'btn-primary-glow text-white' : 'btn-ghost text-gray-400' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <div class="flex items-center gap-2 ml-auto">
                <input type="date" name="from" class="admin-input input input-sm" placeholder="Dari">
                <span class="text-gray-500">-</span>
                <input type="date" name="to" class="admin-input input input-sm" placeholder="Sampai">
                <input type="hidden" name="period" value="custom">
                <button type="submit" class="btn btn-sm btn-primary-glow text-white">Filter</button>
            </div>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="stat-card rounded-xl p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-indigo-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Transaksi</p>
                    <p class="text-xl font-bold text-white">{{ number_format($summary['total_transactions']) }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card rounded-xl p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Total Omset</p>
                    <p class="text-xl font-bold text-emerald-400">Rp {{ number_format($summary['total_omset'], 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card rounded-xl p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-purple-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Profit</p>
                    <p class="text-xl font-bold text-purple-400">Rp {{ number_format($summary['profit'], 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card rounded-xl p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Delivered</p>
                    <p class="text-xl font-bold text-amber-400">{{ number_format($summary['delivered']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Extra stats row -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="stat-card rounded-xl p-4 text-center">
            <p class="text-xs text-gray-400">Fee Payment</p>
            <p class="text-lg font-bold text-red-400">Rp {{ number_format($summary['total_fee'], 0, ',', '.') }}</p>
        </div>
        <div class="stat-card rounded-xl p-4 text-center">
            <p class="text-xs text-gray-400">Total Diskon</p>
            <p class="text-lg font-bold text-orange-400">Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</p>
        </div>
        <div class="stat-card rounded-xl p-4 text-center">
            <p class="text-xs text-gray-400">Pending Delivery</p>
            <p class="text-lg font-bold text-yellow-400">{{ $summary['pending_delivery'] }}</p>
        </div>
        <div class="stat-card rounded-xl p-4 text-center">
            <p class="text-xs text-gray-400">Rata-rata Transaksi</p>
            <p class="text-lg font-bold text-cyan-400">Rp {{ number_format($summary['avg_transaction'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Chart -->
        <div class="admin-card p-6">
            <h3 class="text-lg font-bold text-white mb-4">Grafik Penjualan</h3>
            <canvas id="salesChart" height="200"></canvas>
        </div>

        <!-- Payment Methods -->
        <div class="admin-card p-6">
            <h3 class="text-lg font-bold text-white mb-4">Metode Pembayaran</h3>
            @if(count($paymentMethods))
                <div class="space-y-3">
                    @foreach($paymentMethods as $pm)
                        @php $pct = $summary['total_transactions'] > 0 ? round(($pm['count'] / $summary['total_transactions']) * 100) : 0; @endphp
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-300">{{ $pm['method'] ?: 'Direct' }}</span>
                                <span class="text-gray-400">{{ $pm['count'] }}x (Rp {{ number_format($pm['total'], 0, ',', '.') }})</span>
                            </div>
                            <div class="w-full bg-white/5 rounded-full h-2">
                                <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Belum ada data.</p>
            @endif
        </div>
    </div>

    <!-- Top Products -->
    <div class="admin-card p-6">
        <h3 class="text-lg font-bold text-white mb-4">Top Produk Terlaris</h3>
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Produk</th>
                        <th class="px-4 py-3 text-center">Terjual</th>
                        <th class="px-4 py-3 text-right">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topProducts as $i => $tp)
                        <tr>
                            <td class="px-4 py-3 font-bold text-indigo-400">{{ $i + 1 }}</td>
                            <td class="px-4 py-3 text-white">{{ $tp['product_name'] }}</td>
                            <td class="px-4 py-3 text-center">{{ $tp['total_sold'] }}</td>
                            <td class="px-4 py-3 text-right font-medium text-emerald-400">Rp {{ number_format($tp['total_revenue'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const chartData = @json($chartData);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(d => d.date),
            datasets: [{
                label: 'Omset',
                data: chartData.map(d => d.total),
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                fill: true,
                tension: 0.4,
            }, {
                label: 'Transaksi',
                data: chartData.map(d => d.count),
                borderColor: '#8b5cf6',
                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                fill: true,
                tension: 0.4,
                yAxisID: 'y1',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: '#9ca3af' } } },
            scales: {
                x: { ticks: { color: '#6b7280' }, grid: { color: 'rgba(255,255,255,0.03)' } },
                y: { ticks: { color: '#6b7280', callback: v => 'Rp ' + v.toLocaleString() }, grid: { color: 'rgba(255,255,255,0.03)' } },
                y1: { position: 'right', ticks: { color: '#8b5cf6' }, grid: { display: false } },
            }
        }
    });
</script>
@endpush
