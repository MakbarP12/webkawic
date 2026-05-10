@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <h1 class="text-3xl font-bold text-white">Transaction Details</h1>
            <p class="text-gray-400 mt-1 font-mono">{{ $transaction->transaction_code }}</p>
        </div>
        <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center gap-2 text-gray-400 hover:text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Transactions
        </a>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-5 py-4 rounded-xl mb-6" data-aos="fade-up">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-5 py-4 rounded-xl mb-6" data-aos="fade-up">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left Column --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Transaction Info --}}
            <div class="admin-card" data-aos="fade-up" data-aos-delay="50">
                <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Transaction Information
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="stat-card">
                        <p class="text-gray-400 text-xs uppercase tracking-wide">Transaction Code</p>
                        <p class="text-white font-mono mt-1">{{ $transaction->transaction_code }}</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-gray-400 text-xs uppercase tracking-wide">Status</p>
                        <div class="mt-1">
                            @switch($transaction->status)
                                @case('paid')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/20 text-green-400 border border-green-500/30">Paid</span>
                                    @break
                                @case('pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">Pending</span>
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
                        </div>
                    </div>
                    <div class="stat-card">
                        <p class="text-gray-400 text-xs uppercase tracking-wide">Amount</p>
                        <p class="text-white text-lg font-bold mt-1">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-gray-400 text-xs uppercase tracking-wide">Delivery Status</p>
                        <div class="mt-1">
                            @if ($transaction->delivery_status === 'delivered')
                                <span class="text-green-400 font-semibold">Delivered</span>
                            @elseif ($transaction->delivery_status === 'manual_processing')
                                <span class="text-yellow-400 font-semibold">Manual Processing</span>
                            @elseif ($transaction->delivery_status === 'pending')
                                <span class="text-gray-400">Pending</span>
                            @else
                                <span class="text-gray-500">{{ ucfirst($transaction->delivery_status ?? '—') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="stat-card">
                        <p class="text-gray-400 text-xs uppercase tracking-wide">Created At</p>
                        <p class="text-white mt-1">{{ $transaction->created_at->format('d M Y, H:i:s') }}</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-gray-400 text-xs uppercase tracking-wide">Updated At</p>
                        <p class="text-white mt-1">{{ $transaction->updated_at->format('d M Y, H:i:s') }}</p>
                    </div>
                </div>
            </div>

            {{-- Product Info --}}
            <div class="admin-card" data-aos="fade-up" data-aos-delay="100">
                <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Product
                </h2>
                @if ($transaction->product)
                    <div class="flex gap-5">
                        @if ($transaction->product->images && $transaction->product->images->count() > 0)
                            <img src="{{ $transaction->product->images->first()->url }}" alt="{{ $transaction->product->title }}"
                                class="w-24 h-24 object-cover rounded-xl border border-gray-700">
                        @else
                            <div class="w-24 h-24 bg-gray-700 rounded-xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        <div>
                            <h3 class="text-white font-semibold text-lg">{{ $transaction->product->title }}</h3>
                            <p class="text-gray-400 text-sm mt-1">{{ Str::limit($transaction->product->description, 100) }}</p>
                            <a href="{{ route('admin.products.edit', $transaction->product) }}" class="text-dynamic text-sm mt-2 inline-block transition">View Product →</a>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500">Product data not available.</p>
                @endif
            </div>

            {{-- Delivered Account Data --}}
            @if ($transaction->deliveredAccount)
                <div class="admin-card" data-aos="fade-up" data-aos-delay="150">
                    <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Delivered Account Data
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="stat-card">
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Email</p>
                            <p class="text-white font-mono mt-1">{{ $transaction->deliveredAccount->email }}</p>
                        </div>
                        <div class="stat-card">
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Password</p>
                            <p class="text-white font-mono mt-1">{{ $transaction->deliveredAccount->password }}</p>
                        </div>
                    </div>
                    @if ($transaction->deliveredAccount->additional_info)
                        <div class="stat-card mt-4">
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Additional Info</p>
                            <p class="text-white mt-1">{{ $transaction->deliveredAccount->additional_info }}</p>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Retry Delivery (Paid but delivery pending/failed) --}}
            @if ($transaction->status === 'paid' && in_array($transaction->delivery_status, ['pending', null, '']))
                <div class="admin-card border border-blue-500/30" data-aos="fade-up" data-aos-delay="175">
                    <h2 class="text-xl font-bold text-white mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Pengiriman Akun Tertunda
                    </h2>
                    <p class="text-gray-400 text-sm mb-5">Pembayaran sudah dikonfirmasi tapi pengiriman akun belum berhasil. Klik tombol di bawah untuk mencoba kirim ulang otomatis, atau kirim manual.</p>

                    <div class="flex flex-wrap gap-3 mb-6">
                        <form action="{{ route('admin.transactions.retry-delivery', $transaction) }}" method="POST" onsubmit="return confirm('Coba kirim ulang akun secara otomatis?')">
                            @csrf
                            <button type="submit" class="btn-primary-glow px-6 py-2.5 rounded-xl font-semibold flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Kirim Ulang Otomatis
                            </button>
                        </form>
                    </div>

                    <div class="border-t border-white/10 pt-5">
                        <p class="text-gray-400 text-sm mb-4">Atau kirim data akun secara manual:</p>
                        <form action="{{ route('admin.transactions.deliver', $transaction) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="retry_email" class="block text-gray-300 font-semibold mb-2">Email</label>
                                <input type="email" name="email" id="retry_email" required class="admin-input w-full" placeholder="account@example.com">
                            </div>
                            <div class="mb-4">
                                <label for="retry_password" class="block text-gray-300 font-semibold mb-2">Password</label>
                                <input type="text" name="password" id="retry_password" required class="admin-input w-full" placeholder="Account password">
                            </div>
                            <div class="mb-5">
                                <label for="retry_additional" class="block text-gray-300 font-semibold mb-2">Info Tambahan</label>
                                <textarea name="additional_info" id="retry_additional" rows="3" class="admin-input w-full" placeholder="Info tambahan untuk pembeli..."></textarea>
                            </div>
                            <button type="submit" class="px-6 py-2.5 rounded-xl font-semibold bg-green-600 hover:bg-green-500 text-white transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                Kirim Manual
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Manual Delivery Form --}}
            @if ($transaction->delivery_status === 'manual_processing')
                <div class="admin-card border border-yellow-500/30" data-aos="fade-up" data-aos-delay="200">
                    <h2 class="text-xl font-bold text-white mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        Manual Delivery Required
                    </h2>
                    <p class="text-gray-400 text-sm mb-5">This transaction requires manual account delivery. Fill in the account details below.</p>

                    @if ($errors->any())
                        <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-xl mb-4">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.transactions.deliver', $transaction) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="delivery_email" class="block text-gray-300 font-semibold mb-2">Email</label>
                            <input type="email" name="email" id="delivery_email" required
                                class="admin-input w-full" placeholder="account@example.com" value="{{ old('email') }}">
                        </div>

                        <div class="mb-4">
                            <label for="delivery_password" class="block text-gray-300 font-semibold mb-2">Password</label>
                            <input type="text" name="password" id="delivery_password" required
                                class="admin-input w-full" placeholder="Account password" value="{{ old('password') }}">
                        </div>

                        <div class="mb-5">
                            <label for="delivery_additional_info" class="block text-gray-300 font-semibold mb-2">Additional Info</label>
                            <textarea name="additional_info" id="delivery_additional_info" rows="3"
                                class="admin-input w-full" placeholder="Any extra info for the buyer...">{{ old('additional_info') }}</textarea>
                        </div>

                        <button type="submit" class="btn-primary-glow px-8 py-3 rounded-xl font-semibold">
                            Deliver Account
                        </button>
                    </form>
                </div>
            @endif

            {{-- QRIS Payment Proof --}}
            @if($transaction->payment_method === 'QRIS' && $transaction->qris_proof)
                <div class="admin-card border border-orange-500/30" data-aos="fade-up" data-aos-delay="250">
                    <h2 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Bukti Pembayaran QRIS
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div class="stat-card">
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Metode Bayar</p>
                            <p class="text-white font-semibold mt-1">QRIS Static</p>
                        </div>
                        @if($transaction->unique_code)
                        <div class="stat-card">
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Kode Unik</p>
                            <p class="text-orange-400 font-mono font-bold mt-1">+{{ $transaction->unique_code }}</p>
                        </div>
                        @endif
                        <div class="stat-card">
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Harga Produk</p>
                            <p class="text-white mt-1">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="stat-card">
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Total Bayar</p>
                            <p class="text-white font-bold text-lg mt-1">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Proof Image -->
                    <div class="mb-5">
                        <p class="text-gray-400 text-sm mb-2">Bukti Transfer:</p>
                        <a href="{{ asset('storage/' . $transaction->qris_proof) }}" target="_blank">
                            <img src="{{ asset('storage/' . $transaction->qris_proof) }}" alt="Bukti QRIS"
                                class="max-w-xs rounded-xl border border-white/10 hover:border-orange-500/50 transition cursor-pointer">
                        </a>
                    </div>

                    {{-- Confirm / Reject Actions --}}
                    @if($transaction->status === 'pending')
                        <div class="flex flex-wrap gap-3 pt-4 border-t border-white/10">
                            <form action="{{ route('admin.transactions.confirm', $transaction) }}" method="POST"
                                  onsubmit="return confirm('Konfirmasi pembayaran ini? Akun akan otomatis dikirim ke pembeli.')">
                                @csrf
                                <button type="submit" class="btn-primary-glow px-6 py-2.5 rounded-xl font-semibold flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Konfirmasi Pembayaran
                                </button>
                            </form>

                            <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                                class="px-6 py-2.5 rounded-xl font-semibold bg-red-500/20 text-red-400 border border-red-500/30 hover:bg-red-500/30 transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Tolak Pembayaran
                            </button>
                        </div>

                        <!-- Reject Modal -->
                        <div id="rejectModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
                            <div class="bg-gray-800 border border-white/10 rounded-2xl p-6 w-full max-w-md mx-4">
                                <h3 class="text-lg font-bold text-white mb-4">Tolak Pembayaran</h3>
                                <form action="{{ route('admin.transactions.reject', $transaction) }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="block text-gray-300 text-sm font-semibold mb-2">Alasan Penolakan</label>
                                        <textarea name="reason" rows="3" class="admin-input w-full" placeholder="Contoh: Bukti transfer tidak valid, nominal tidak sesuai..." required></textarea>
                                    </div>
                                    <div class="flex gap-3 justify-end">
                                        <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')"
                                            class="px-4 py-2 rounded-xl text-gray-400 hover:text-white transition">Batal</button>
                                        <button type="submit" class="px-6 py-2 rounded-xl font-semibold bg-red-500 text-white hover:bg-red-600 transition">Tolak</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="pt-4 border-t border-white/10">
                            @if($transaction->status === 'paid')
                                <span class="text-green-400 font-semibold flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Pembayaran sudah dikonfirmasi
                                    @if($transaction->confirmed_by)
                                        oleh {{ $transaction->confirmed_by }}
                                    @endif
                                </span>
                            @elseif($transaction->status === 'failed')
                                <span class="text-red-400 font-semibold flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Pembayaran ditolak
                                    @if($transaction->notes)
                                        — {{ $transaction->notes }}
                                    @endif
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            @endif

        </div>

        {{-- Right Column — Buyer Info --}}
        <div class="space-y-6">

            {{-- Buyer Info --}}
            <div class="admin-card" data-aos="fade-up" data-aos-delay="50">
                <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Buyer Information
                </h2>
                @if ($transaction->user)
                    <div class="space-y-4">
                        <div class="stat-card">
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Name</p>
                            <p class="text-white mt-1">{{ $transaction->user->name }}</p>
                        </div>
                        <div class="stat-card">
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Email</p>
                            <p class="text-white font-mono text-sm mt-1">{{ $transaction->user->email }}</p>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500">Buyer data not available.</p>
                @endif
            </div>

            {{-- Messages --}}
            @if ($transaction->messages && $transaction->messages->count() > 0)
                <div class="admin-card" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Messages
                    </h2>
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        @foreach ($transaction->messages as $message)
                            <div class="stat-card">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm font-semibold {{ $message->is_admin ? 'text-dynamic' : 'text-gray-300' }}">
                                        {{ $message->is_admin ? 'Admin' : ($transaction->user->name ?? 'User') }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $message->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <p class="text-gray-300 text-sm">{{ $message->content }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
