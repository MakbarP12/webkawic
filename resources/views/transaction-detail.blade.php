<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi {{ $transaction->transaction_code }} | {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        {!! $siteCssVars ?? '' !!}
        body { background-color: var(--bg-color, #0b0e14); }
        .gamer-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .gamer-card:hover {
            border-color: color-mix(in srgb, var(--primary-color, #6366f1) 50%, transparent);
            box-shadow: 0 0 20px color-mix(in srgb, var(--primary-color, #6366f1) 15%, transparent);
        }
        .text-dynamic { color: var(--primary-color, #6366f1); }
        .btn-dynamic { background: linear-gradient(135deg, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6)); border: none; }
        .btn-dynamic:hover { filter: brightness(1.15); }
        .pulse-glow { animation: pulseGlow 2s ease-in-out infinite; }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 5px color-mix(in srgb, var(--primary-color, #6366f1) 30%, transparent); }
            50% { box-shadow: 0 0 20px color-mix(in srgb, var(--primary-color, #6366f1) 60%, transparent); }
        }
    </style>
</head>
<body class="min-h-screen text-gray-200">

    @include('partials.navbar', ['activePage' => 'orders'])

    <div class="container mx-auto px-4 py-12 max-w-5xl">
        <!-- Back & Header -->
        <div class="mb-8" data-aos="fade-right">
            <a href="{{ route('orders') }}" class="text-dynamic hover:opacity-80 mb-4 inline-flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" /></svg>
                Kembali ke Pesanan
            </a>
            <h1 class="text-4xl font-extrabold mt-3 bg-clip-text text-transparent" style="background-image: linear-gradient(to right, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6))">Detail Transaksi</h1>
        </div>

        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-5 py-4 rounded-xl mb-6" data-aos="fade-up">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-5 py-4 rounded-xl mb-6" data-aos="fade-up">{{ session('error') }}</div>
        @endif

        <!-- Status & Transaction Code -->
        <div class="gamer-card rounded-2xl p-6 mb-6" data-aos="fade-up">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Kode Transaksi</p>
                    <p class="text-xl font-mono font-bold text-white">{{ $transaction->transaction_code }}</p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="badge badge-lg {{ $transaction->status_badge }} font-bold">{{ ucfirst($transaction->status) }}</span>
                    @if(in_array($transaction->delivery_status, ['delivered', 'auto_delivered', 'completed', 'manual_delivered']))
                        <span class="badge badge-lg badge-success font-bold">Akun Terkirim</span>
                    @elseif($transaction->delivery_status === 'pending' && $transaction->status === 'paid')
                        <span class="badge badge-lg badge-warning font-bold">Menunggu Kirim</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="lg:col-span-2 space-y-6">

                {{-- Tripay QRIS Payment Section --}}
                @if(str_contains(strtoupper($transaction->payment_channel), 'QRIS') && $transaction->status === 'pending')
                <div class="gamer-card rounded-2xl p-6 border border-blue-500/30" data-aos="fade-right">
                    <h2 class="text-lg font-bold text-blue-400 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        Scan QRIS untuk Membayar
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- QRIS Code Display -->
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-white rounded-2xl p-6 mb-4 shadow-lg pulse-glow">
                                @if($transaction->metadata && isset($transaction->metadata['qr_url']))
                                    <img src="{{ $transaction->metadata['qr_url'] }}" alt="QRIS Code" class="w-64 h-64 object-contain" />
                                @else
                                    <div class="w-64 h-64 flex items-center justify-center bg-gray-200 rounded">
                                        <span class="text-gray-600 text-center">
                                            <svg class="w-16 h-16 mx-auto mb-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                            Loading QRIS
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <p class="text-sm text-gray-400 text-center">Scan kode QR dengan aplikasi pembayaran Anda</p>
                        </div>

                        <!-- Payment Details -->
                        <div class="space-y-4">
                            <div class="bg-blue-500/10 border border-blue-500/20 rounded-xl p-4">
                                <p class="text-xs text-blue-400 uppercase tracking-wider mb-2">Total Pembayaran</p>
                                <p class="text-3xl font-black text-white">{{ $transaction->formatted_total }}</p>
                                <p class="text-sm text-gray-400 mt-2">Pastikan jumlah pembayaran sesuai</p>
                            </div>

                            <div class="bg-white/5 rounded-xl p-4 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Harga Produk</span>
                                    <span class="text-white font-semibold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                                </div>
                                @if($transaction->fee_customer > 0)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Biaya Payment</span>
                                    <span class="text-orange-400 font-semibold">+Rp {{ number_format($transaction->fee_customer, 0, ',', '.') }}</span>
                                </div>
                                @endif
                                @if($transaction->discount_amount > 0)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-400">Diskon</span>
                                    <span class="text-green-400 font-semibold">-Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                                </div>
                                @endif
                            </div>

                            <div class="bg-linear-to-r from-blue-500/20 to-purple-500/20 border border-blue-500/30 rounded-xl p-4 space-y-3">
                                <div class="flex items-start gap-2">
                                    <svg class="w-5 h-5 text-blue-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <div>
                                        <p class="text-sm font-semibold text-blue-300">Cara Membayar:</p>
                                        <ol class="text-xs text-gray-300 mt-1 space-y-1 ml-2">
                                            <li>1. Buka aplikasi e-wallet/perbankan Anda</li>
                                            <li>2. Pilih fitur "Scan QRIS" atau "Bayar dengan QRIS"</li>
                                            <li>3. Arahkan kamera ke kode QR di samping</li>
                                            <li>4. Verifikasi jumlah pembayaran</li>
                                            <li>5. Selesaikan transaksi</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>

                            @if($transaction->expired_at)
                            <div class="text-center text-sm text-gray-400 bg-white/5 rounded-xl p-3">
                                ⏱️ Batas pembayaran: <span class="text-white font-semibold">{{ $transaction->expired_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Amount Card -->
                <div class="gamer-card rounded-2xl p-6" data-aos="fade-right" data-aos-delay="100">
                    <h2 class="text-lg font-bold text-dynamic mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Rincian Pembayaran
                    </h2>
                    <div class="space-y-3">
                        <div class="flex justify-between border-b border-white/5 pb-3">
                            <span class="text-gray-400">Harga Produk</span>
                            <span class="text-white font-semibold">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</span>
                        </div>
                        @if($transaction->fee_customer > 0)
                        <div class="flex justify-between border-b border-white/5 pb-3">
                            <span class="text-gray-400">Biaya Payment</span>
                            <span class="text-yellow-400 font-semibold">Rp {{ number_format((float) $transaction->fee_customer, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        @if($transaction->unique_code > 0)
                        <div class="flex justify-between border-b border-white/5 pb-3">
                            <span class="text-gray-400">Kode Unik</span>
                            <span class="text-yellow-400 font-semibold">+Rp {{ number_format($transaction->unique_code, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        @if($transaction->discount_amount > 0)
                        <div class="flex justify-between border-b border-white/5 pb-3">
                            <span class="text-gray-400">Diskon</span>
                            <span class="text-green-400 font-semibold">-Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between pt-1">
                            <span class="text-dynamic font-bold text-lg">Total</span>
                            <span class="text-white font-extrabold text-lg">{{ $transaction->formatted_total }}</span>
                        </div>
                    </div>
                </div>

                <!-- Dates Card -->
                <div class="gamer-card rounded-2xl p-6" data-aos="fade-right" data-aos-delay="200">
                    <h2 class="text-lg font-bold text-dynamic mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        Waktu
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-white/5 rounded-xl p-4 text-center">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Dibuat</p>
                            <p class="text-white font-semibold text-sm">{{ $transaction->created_at->format('d M Y') }}</p>
                            <p class="text-gray-400 text-xs">{{ $transaction->created_at->format('H:i') }} WIB</p>
                        </div>
                        @if($transaction->paid_at)
                        <div class="bg-green-500/10 rounded-xl p-4 text-center border border-green-500/20">
                            <p class="text-xs text-green-400 uppercase tracking-wider mb-1">Dibayar</p>
                            <p class="text-white font-semibold text-sm">{{ $transaction->paid_at->format('d M Y') }}</p>
                            <p class="text-gray-400 text-xs">{{ $transaction->paid_at->format('H:i') }} WIB</p>
                        </div>
                        @endif
                        @if($transaction->expired_at)
                        <div class="bg-white/5 rounded-xl p-4 text-center {{ $transaction->status === 'expired' ? 'border border-red-500/20 bg-red-500/10' : '' }}">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Kedaluwarsa</p>
                            <p class="text-white font-semibold text-sm">{{ $transaction->expired_at->format('d M Y') }}</p>
                            <p class="text-gray-400 text-xs">{{ $transaction->expired_at->format('H:i') }} WIB</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="gamer-card rounded-2xl p-6" data-aos="fade-right" data-aos-delay="300">
                    <h2 class="text-lg font-bold text-dynamic mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                        Metode Pembayaran
                    </h2>
                    <div class="space-y-3">
                        <div class="flex justify-between border-b border-white/5 pb-3">
                            <span class="text-gray-400">Metode</span>
                            <span class="text-white font-semibold">{{ $transaction->payment_method ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-white/5 pb-3">
                            <span class="text-gray-400">Channel</span>
                            <span class="text-white font-semibold">{{ $transaction->payment_channel ?? '-' }}</span>
                        </div>
                        @if($transaction->confirmed_by)
                        <div class="flex justify-between border-b border-white/5 pb-3">
                            <span class="text-gray-400">Dikonfirmasi oleh</span>
                            <span class="text-green-400 font-semibold">{{ $transaction->confirmed_by }}</span>
                        </div>
                        @endif
                        @if($transaction->tripay_reference)
                        <div class="flex justify-between">
                            <span class="text-gray-400">Referensi</span>
                            <span class="text-white font-mono text-xs">{{ $transaction->tripay_reference }}</span>
                        </div>
                        @endif
                    </div>


                </div>
            </div>

            <!-- Product Card -->
            <div class="lg:col-span-1" data-aos="fade-left" data-aos-delay="100">
                <div class="gamer-card rounded-2xl overflow-hidden sticky top-24">
                    @if($transaction->product?->primaryImage)
                        <img src="{{ $transaction->product->primaryImage->url }}" alt="{{ $transaction->product->title }}" class="w-full h-48 object-cover" />
                    @else
                        <div class="w-full h-48 flex items-center justify-center" style="background: linear-gradient(135deg, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6))">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        </div>
                    @endif
                    <div class="p-5">
                        <h3 class="font-bold text-dynamic text-lg mb-1">{{ $transaction->product?->title ?? 'Produk Dihapus' }}</h3>
                        @if($transaction->product?->category)
                            <span class="badge badge-sm badge-ghost">{{ $transaction->product->category->name ?? '' }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Delivered Account Data -->
        @if(in_array($transaction->delivery_status, ['delivered', 'auto_delivered', 'completed', 'manual_delivered']) && $transaction->accountData->count() > 0)
        <div class="gamer-card rounded-2xl p-6 mb-6 border border-green-500/30" data-aos="fade-up" data-aos-delay="400">
            <h2 class="text-lg font-bold text-green-400 mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                Data Akun
            </h2>
            <div class="bg-green-500/5 border border-green-500/20 rounded-xl p-5">
                @foreach($transaction->accountData as $account)
                <div class="space-y-3 {{ !$loop->last ? 'mb-4 pb-4 border-b border-white/10' : '' }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Email / Username</p>
                            <p class="text-white font-mono bg-white/5 rounded-lg px-3 py-2 text-sm break-all">{{ $account->email }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Password</p>
                            <p class="text-white font-mono bg-white/5 rounded-lg px-3 py-2 text-sm break-all">{{ $account->password }}</p>
                        </div>
                    </div>
                    @if($account->additional_info)
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Info Tambahan</p>
                        <p class="text-gray-300 bg-white/5 rounded-lg px-3 py-2 text-sm whitespace-pre-line">{{ $account->additional_info }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-500 mt-3">* Simpan data ini dengan aman. Segera ganti password setelah login.</p>
        </div>
        @endif

        <!-- Messages -->
        @if($transaction->messages->count() > 0)
        <div class="gamer-card rounded-2xl p-6 mb-6" data-aos="fade-up" data-aos-delay="500">
            <h2 class="text-lg font-bold text-dynamic mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                Pesan
            </h2>
            <div class="space-y-3 max-h-72 overflow-y-auto pr-2">
                @foreach($transaction->messages as $message)
                <div class="bg-white/5 rounded-xl p-4">
                    <p class="text-xs text-gray-500 mb-2">{{ $message->created_at->format('d M Y H:i') }}</p>
                    <p class="text-gray-200 text-sm">{{ $message->message }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <footer class="border-t border-white/10 mt-20 py-8 px-4">
        <div class="container mx-auto text-center">
            <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }} - {{ $siteSettings['footer_text'] ?? 'Marketplace Akun Terpercaya' }}</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 600, once: true });</script>
</body>
</html>
