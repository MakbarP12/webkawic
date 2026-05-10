@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div data-aos="fade-right">
        <h1 class="text-3xl font-bold text-white">Dashboard</h1>
        <p class="text-gray-500 mt-1">Selamat datang kembali, {{ auth()->user()->name }}!</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="stat-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="0">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Total Produk</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_products'] }}</p>
                    <p class="text-xs text-emerald-400 mt-1">{{ $stats['active_products'] }} aktif</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-dynamic-10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
        </div>
        <div class="stat-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Kategori</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_categories'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-dynamic-secondary-10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-dynamic-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
            </div>
        </div>
        <div class="stat-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Transaksi</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_transactions'] }}</p>
                    <p class="text-xs text-yellow-400 mt-1">{{ $stats['pending_transactions'] }} menunggu</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-cyan-500/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
        </div>
        <div class="stat-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Total Revenue</p>
                    <p class="text-2xl font-bold text-emerald-400">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $stats['paid_transactions'] }} terbayar</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    @if($stats['manual_delivery_pending'] > 0)
    <div class="px-4 py-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center gap-3" data-aos="fade-up">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
        <span><strong>{{ $stats['manual_delivery_pending'] }}</strong> transaksi membutuhkan pengiriman manual!</span>
        <a href="{{ route('admin.transactions.index') }}" class="ml-auto text-sm font-semibold text-amber-300 hover:text-amber-200 transition">Lihat &rarr;</a>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Transactions -->
        <div class="lg:col-span-2 admin-card p-6" data-aos="fade-up">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-white">Transaksi Terbaru</h2>
                <a href="{{ route('admin.transactions.index') }}" class="text-sm text-dynamic transition">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full admin-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left rounded-tl-lg">Kode</th>
                            <th class="px-4 py-3 text-left">User</th>
                            <th class="px-4 py-3 text-left">Produk</th>
                            <th class="px-4 py-3 text-right">Jumlah</th>
                            <th class="px-4 py-3 text-center rounded-tr-lg">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $trx)
                        <tr>
                            <td class="px-4 py-3 text-sm font-mono text-dynamic">{{ $trx->transaction_code }}</td>
                            <td class="px-4 py-3 text-sm">{{ $trx->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ Str::limit($trx->product?->title ?? '-', 25) }}</td>
                            <td class="px-4 py-3 text-sm text-right font-semibold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="badge badge-sm {{ $trx->status_badge }}">{{ ucfirst($trx->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada transaksi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Products -->
        <div class="admin-card p-6" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-white">Produk Terbaru</h2>
                <a href="{{ route('admin.products.index') }}" class="text-sm text-dynamic transition">Lihat Semua &rarr;</a>
            </div>
            <div class="space-y-4">
                @forelse($recentProducts as $product)
                <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 transition group">
                    <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-800 flex-shrink-0">
                        @if($product->primaryImage)
                            <img src="{{ $product->primaryImage->url }}" alt="" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate group-hover:text-dynamic transition">{{ $product->title }}</p>
                        <p class="text-xs text-gray-500">{{ $product->category_name }} &middot; {{ $product->formatted_price }}</p>
                    </div>
                </a>
                @empty
                <p class="text-gray-500 text-sm text-center py-4">Belum ada produk</p>
                @endforelse
            </div>

            <div class="mt-6 pt-4 border-t border-white/5">
                <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary-glow w-full text-white border-none">+ Tambah Produk</a>
            </div>
        </div>
    </div>
</div>
@endsection
