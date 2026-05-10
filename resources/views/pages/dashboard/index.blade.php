<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
    @if(!empty($siteSettings['app_favicon']))<link rel="icon" href="{{ asset('storage/' . $siteSettings['app_favicon']) }}">@endif
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <style>
        {!! $siteCssVars ?? '' !!}

        body { background-color: var(--bg-color, #0b0e14); color: var(--text-color, #f5f5f5); }
        .gamer-card {
            background: var(--card-bg, rgba(255, 255, 255, 0.03));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .gamer-card:hover {
            border-color: var(--primary-color, #d4af37);
            box-shadow: 0 0 20px color-mix(in srgb, var(--primary-color, #d4af37) 30%, transparent);
        }
        .text-dynamic { color: var(--primary-color, #d4af37); }
        .btn-dynamic {
            background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f));
            border: none;
            color: #fff;
        }
        .btn-dynamic:hover { filter: brightness(1.15); }
        .nav-active { color: var(--primary-color, #d4af37) !important; font-weight: 600; }
    </style>
</head>
<body class="min-h-screen">

    @include('partials.navbar', ['activePage' => 'dashboard'])

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-6 md:py-12">
        <!-- Welcome Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8" data-aos="fade-up">
            <div>
                <h1 class="text-2xl md:text-4xl font-extrabold mb-2 bg-clip-text text-transparent" style="background-image: linear-gradient(to right, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f)); -webkit-background-clip: text;">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h1>
                <p class="text-gray-400 text-sm md:text-base">Kelola akun dan pesanan Anda di sini.</p>
            </div>
            <!-- Quick Actions -->
            <div class="flex gap-3 mt-4 md:mt-0">
                <a href="{{ route('profile') }}" class="btn btn-sm md:btn-md border border-white/10 bg-white/5 text-gray-200 hover:bg-white/10 hover:border-white/20">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Profil
                </a>
                <a href="{{ route('chat.index') }}" class="btn btn-sm md:btn-md btn-dynamic text-white relative">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Live Chat
                    @if(($unreadChats ?? 0) > 0)
                        <span class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center animate-pulse">{{ $unreadChats }}</span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-8" data-aos="fade-up" data-aos-delay="50">
            <div class="gamer-card rounded-2xl p-4 md:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-[10px] md:text-sm uppercase tracking-wide mb-1 md:mb-2">Total Pesanan</p>
                        <p class="text-xl md:text-3xl font-black text-white">{{ $stats['total_orders'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 md:w-14 md:h-14 rounded-xl flex items-center justify-center" style="background: color-mix(in srgb, var(--primary-color, #d4af37) 15%, transparent);">
                        <svg class="w-5 h-5 md:w-7 md:h-7 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="gamer-card rounded-2xl p-4 md:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-[10px] md:text-sm uppercase tracking-wide mb-1 md:mb-2">Selesai</p>
                        <p class="text-xl md:text-3xl font-black text-green-400">{{ $stats['completed_orders'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 md:w-14 md:h-14 bg-green-600/15 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 md:w-7 md:h-7 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="gamer-card rounded-2xl p-4 md:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-[10px] md:text-sm uppercase tracking-wide mb-1 md:mb-2">Pending</p>
                        <p class="text-xl md:text-3xl font-black text-yellow-400">{{ $stats['pending_orders'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 md:w-14 md:h-14 bg-yellow-600/15 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 md:w-7 md:h-7 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="gamer-card rounded-2xl p-4 md:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-[10px] md:text-sm uppercase tracking-wide mb-1 md:mb-2">Pengeluaran</p>
                        <p class="text-base md:text-2xl font-black text-dynamic">Rp {{ number_format($stats['total_spent'] ?? 0, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-10 h-10 md:w-14 md:h-14 rounded-xl flex items-center justify-center" style="background: color-mix(in srgb, var(--secondary-color, #8c6b1f) 15%, transparent);">
                        <svg class="w-5 h-5 md:w-7 md:h-7" style="color: var(--secondary-color, #8c6b1f);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8" data-aos="fade-up" data-aos-delay="100">
            <a href="{{ route('home') }}" class="gamer-card rounded-xl p-4 flex items-center gap-3 group cursor-pointer">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-blue-500/15">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                </div>
                <span class="text-sm font-semibold text-gray-300 group-hover:text-white">Belanja</span>
            </a>
            <a href="{{ route('orders') }}" class="gamer-card rounded-xl p-4 flex items-center gap-3 group cursor-pointer">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-purple-500/15">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <span class="text-sm font-semibold text-gray-300 group-hover:text-white">Pesanan</span>
            </a>
            <a href="{{ route('profile') }}" class="gamer-card rounded-xl p-4 flex items-center gap-3 group cursor-pointer">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-green-500/15">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <span class="text-sm font-semibold text-gray-300 group-hover:text-white">Pengaturan</span>
            </a>
            <a href="{{ route('chat.index') }}" class="gamer-card rounded-xl p-4 flex items-center gap-3 group cursor-pointer relative">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background: color-mix(in srgb, var(--primary-color, #d4af37) 15%, transparent);">
                    <svg class="w-5 h-5 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <span class="text-sm font-semibold text-gray-300 group-hover:text-white">Live Chat</span>
                @if(($unreadChats ?? 0) > 0)
                    <span class="absolute top-2 right-2 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center animate-pulse">{{ $unreadChats }}</span>
                @endif
            </a>
        </div>

        <!-- Recent Orders Section -->
        <div class="gamer-card rounded-2xl p-4 md:p-8" data-aos="fade-up" data-aos-delay="150">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg md:text-2xl font-bold text-white">Pesanan Terbaru</h2>
                <a href="{{ route('home') }}" class="text-dynamic hover:opacity-80 text-sm font-semibold">Belanja Lagi &rarr;</a>
            </div>

            <!-- Mobile: Card Layout -->
            <div class="md:hidden space-y-3">
                @forelse($transactions as $trx)
                <a href="{{ route('transaction.show', $trx) }}" class="block gamer-card rounded-xl p-4 hover:border-white/20">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-mono text-dynamic text-xs">{{ $trx->transaction_code }}</span>
                        @switch($trx->status)
                            @case('paid')
                                <span class="badge badge-sm bg-green-600/20 text-green-400 border-green-600/30">Dibayar</span>
                                @break
                            @case('pending')
                                <span class="badge badge-sm bg-yellow-600/20 text-yellow-400 border-yellow-600/30">Menunggu</span>
                                @break
                            @case('failed')
                            @case('expired')
                                <span class="badge badge-sm bg-red-600/20 text-red-400 border-red-600/30">{{ ucfirst($trx->status) }}</span>
                                @break
                            @default
                                <span class="badge badge-sm bg-gray-600/20 text-gray-400 border-gray-600/30">{{ ucfirst($trx->status) }}</span>
                        @endswitch
                    </div>
                    <p class="text-white font-semibold text-sm truncate">{{ $trx->product?->title ?? '-' }}</p>
                    <div class="flex items-center justify-between mt-2 text-xs">
                        <span class="text-white font-bold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                        <span class="text-gray-500">{{ $trx->created_at->format('d M Y') }}</span>
                    </div>
                    @if(in_array($trx->delivery_status, ['delivered', 'auto_delivered', 'completed', 'manual_delivered']))
                        <div class="mt-2"><span class="text-green-400 text-xs font-semibold">Terkirim</span></div>
                    @elseif(in_array($trx->delivery_status, ['processing', 'manual_processing']))
                        <div class="mt-2"><span class="text-yellow-400 text-xs font-semibold">Proses</span></div>
                    @endif
                </a>
                @empty
                <div class="text-center py-12">
                    <svg class="w-12 h-12 mx-auto text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <p class="text-gray-500">Belum ada pesanan.</p>
                    <a href="{{ route('home') }}" class="text-dynamic hover:opacity-80 text-sm mt-1 inline-block">Mulai belanja</a>
                </div>
                @endforelse
            </div>

            <!-- Desktop: Table Layout -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="text-left py-4 px-4 text-gray-400 font-semibold">Kode Pesanan</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-semibold">Produk</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-semibold">Total</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-semibold">Status</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-semibold">Pengiriman</th>
                            <th class="text-left py-4 px-4 text-gray-400 font-semibold">Tanggal</th>
                            <th class="text-center py-4 px-4 text-gray-400 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                        <tr class="border-b border-white/5 hover:bg-white/5 transition">
                            <td class="py-4 px-4 font-mono text-dynamic text-xs">{{ $trx->transaction_code }}</td>
                            <td class="py-4 px-4 text-white">{{ $trx->product?->title ?? '-' }}</td>
                            <td class="py-4 px-4 text-white font-semibold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                            <td class="py-4 px-4">
                                @switch($trx->status)
                                    @case('paid')
                                        <span class="badge badge-sm bg-green-600/20 text-green-400 border-green-600/30">Dibayar</span>
                                        @break
                                    @case('pending')
                                        <span class="badge badge-sm bg-yellow-600/20 text-yellow-400 border-yellow-600/30">Menunggu</span>
                                        @break
                                    @case('failed')
                                    @case('expired')
                                        <span class="badge badge-sm bg-red-600/20 text-red-400 border-red-600/30">{{ ucfirst($trx->status) }}</span>
                                        @break
                                    @default
                                        <span class="badge badge-sm bg-gray-600/20 text-gray-400 border-gray-600/30">{{ ucfirst($trx->status) }}</span>
                                @endswitch
                            </td>
                            <td class="py-4 px-4">
                                @if(in_array($trx->delivery_status, ['delivered', 'auto_delivered', 'completed', 'manual_delivered']))
                                    <span class="text-green-400 text-xs font-semibold">Terkirim</span>
                                @elseif(in_array($trx->delivery_status, ['processing', 'manual_processing']))
                                    <span class="text-yellow-400 text-xs font-semibold">Proses</span>
                                @else
                                    <span class="text-gray-500 text-xs">{{ ucfirst($trx->delivery_status ?? '-') }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-gray-400">{{ $trx->created_at->format('d M Y H:i') }}</td>
                            <td class="py-4 px-4 text-center">
                                <a href="{{ route('transaction.show', $trx) }}" class="text-dynamic hover:opacity-80 text-xs font-semibold">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr class="border-b border-white/5">
                            <td colspan="7" class="py-12 text-center text-gray-400">
                                <svg class="w-12 h-12 mx-auto text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                Belum ada pesanan. <a href="{{ route('home') }}" class="text-dynamic hover:opacity-80 underline">Mulai belanja</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-white/10 mt-12 py-6 px-4">
        <div class="container mx-auto text-center">
            <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }} - {{ $siteSettings['footer_text'] ?? 'Marketplace Akun Terpercaya' }}</p>
        </div>
    </footer>

    <script>
        AOS.init({ duration: 800, once: true, offset: 30 });
    </script>
</body>
</html>
