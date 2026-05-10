@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <h1 class="text-3xl font-bold text-white">Transaction Management</h1>
            <p class="text-gray-400 mt-1">Monitor and manage all marketplace transactions</p>
        </div>
        @if(($pendingConfirmation ?? 0) > 0)
            <div class="flex items-center gap-2 bg-orange-500/10 border border-orange-500/30 text-orange-400 px-4 py-2.5 rounded-xl animate-pulse">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                <span class="font-semibold text-sm">{{ $pendingConfirmation }} QRIS menunggu konfirmasi</span>
            </div>
        @endif
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-8" data-aos="fade-up" data-aos-delay="50">
        <div class="stat-card">
            <p class="text-gray-400 text-sm">Total Transactions</p>
            <p class="text-2xl font-bold text-white mt-1">{{ $transactions->total() }}</p>
        </div>
        <div class="stat-card">
            <p class="text-gray-400 text-sm">Paid</p>
            <p class="text-2xl font-bold text-green-400 mt-1">{{ $transactions->where('status', 'paid')->count() }}</p>
        </div>
        <div class="stat-card">
            <p class="text-gray-400 text-sm">Pending</p>
            <p class="text-2xl font-bold text-yellow-400 mt-1">{{ $transactions->where('status', 'pending')->count() }}</p>
        </div>
        <div class="stat-card {{ ($pendingConfirmation ?? 0) > 0 ? 'border border-orange-500/30' : '' }}">
            <p class="text-gray-400 text-sm">QRIS Pending Confirm</p>
            <p class="text-2xl font-bold text-orange-400 mt-1">{{ $pendingConfirmation ?? 0 }}</p>
        </div>
        <div class="stat-card">
            <p class="text-gray-400 text-sm">Failed / Expired</p>
            <p class="text-2xl font-bold text-red-400 mt-1">{{ $transactions->whereIn('status', ['failed', 'expired'])->count() }}</p>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="admin-card overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead>
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Transaction Code</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Buyer</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Product</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Amount</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Delivery</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Date</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/50">
                    @forelse ($transactions as $transaction)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-5 py-4 text-sm font-mono text-dynamic">{{ $transaction->transaction_code }}</td>
                            <td class="px-5 py-4 text-sm text-gray-300">{{ $transaction->user->name ?? '—' }}</td>
                            <td class="px-5 py-4 text-sm text-gray-300">{{ Str::limit($transaction->product->title ?? '—', 30) }}</td>
                            <td class="px-5 py-4 text-sm text-white font-semibold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-sm">
                                @switch($transaction->status)
                                    @case('paid')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/20 text-green-400 border border-green-500/30">Paid</span>
                                        @break
                                    @case('pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">Pending</span>
                                        @if($transaction->payment_method === 'QRIS' && $transaction->qris_proof)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-orange-500/20 text-orange-400 border border-orange-500/30 ml-1" title="Bukti QRIS sudah diupload">
                                                <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                QRIS
                                            </span>
                                        @endif
                                        @break
                                    @case('failed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/20 text-red-400 border border-red-500/30">Failed</span>
                                        @break
                                    @case('expired')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-500/20 text-gray-400 border border-gray-500/30">Expired</span>
                                        @break
                                    @default
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-dynamic-20 text-dynamic border border-dynamic-30">{{ ucfirst($transaction->status) }}</span>
                                @endswitch
                            </td>
                            <td class="px-5 py-4 text-sm">
                                @if ($transaction->delivery_status === 'delivered')
                                    <span class="text-green-400">Delivered</span>
                                @elseif ($transaction->delivery_status === 'manual_processing')
                                    <span class="text-yellow-400">Manual Processing</span>
                                @elseif ($transaction->delivery_status === 'pending')
                                    <span class="text-gray-400">Pending</span>
                                @else
                                    <span class="text-gray-500">{{ ucfirst($transaction->delivery_status ?? '—') }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-400">{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-4 text-sm text-center">
                                <a href="{{ route('admin.transactions.show', $transaction) }}"
                                    class="inline-flex items-center gap-1 text-dynamic transition font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                No transactions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($transactions->hasPages())
            <div class="px-5 py-4 border-t border-gray-700/50">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
