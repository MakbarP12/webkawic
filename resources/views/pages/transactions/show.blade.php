<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #{{ $transaction->id }} | {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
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
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.15);
        }
    </style>
</head>
<body class="min-h-screen text-gray-200">

    @include('partials.navbar', ['activePage' => 'orders'])

    <div class="container mx-auto px-4 py-12 max-w-5xl">
        <!-- Header -->
        <div class="mb-8" data-aos="fade-right">
            <a href="{{ route('orders') }}" class="text-indigo-400 hover:text-indigo-300 mb-4 inline-flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" /></svg>
                Kembali ke Pesanan
            </a>
            <h1 class="text-4xl font-extrabold mt-3 bg-clip-text text-transparent bg-linear-to-r from-indigo-400 to-purple-500">
                Pesanan #{{ $transaction->id }}
            </h1>
            <p class="text-gray-400 mt-1">{{ $transaction->created_at->format('d F Y H:i') }}</p>
        </div>

        @php
            $displayTotal = $transaction->metadata['total_amount'] ?? $transaction->amount;
            $hasQr = !empty($transaction->metadata['qr_string']) && $transaction->status === 'pending';
            $accounts = $transaction->accountData ?? collect();
            $deliveryDone = in_array($transaction->delivery_status, ['delivered', 'auto_delivered', 'completed', 'manual_delivered']);
        @endphp

        <!-- Status & Total -->
        <div class="mb-8 gamer-card rounded-2xl p-6" data-aos="fade-up">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-gray-500 text-xs uppercase tracking-wider mb-2">Status Pesanan</p>
                    <span class="badge badge-lg {{ $transaction->status_badge ?? '' }} font-bold">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </div>
                <div class="md:text-right">
                    <p class="text-gray-500 text-xs uppercase tracking-wider mb-2">Total Pembayaran</p>
                    <p class="text-3xl font-extrabold text-white">Rp {{ number_format((float) $displayTotal, 0, ',', '.') }}</p>
                    @if(isset($transaction->metadata['unique_nominal']) && $transaction->metadata['unique_nominal'] > 0)
                        <p class="text-xs text-yellow-400 mt-1">
                            Harga Rp {{ number_format($transaction->amount, 0, ',', '.') }} + Kode Unik Rp {{ $transaction->metadata['unique_nominal'] }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="md:col-span-2 gamer-card rounded-2xl p-6" data-aos="fade-right" data-aos-delay="100">
                <h2 class="text-lg font-bold mb-5 text-indigo-400 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    Detail Produk
                </h2>
                <div class="space-y-4">
                    <div class="flex justify-between border-b border-white/5 pb-3">
                        <span class="text-gray-400">Nama Produk</span>
                        <span class="text-white font-semibold">{{ $transaction->product?->title ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-white/5 pb-3">
                        <span class="text-gray-400">Kategori</span>
                        <span class="text-white font-semibold">{{ $transaction->product?->category?->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-white/5 pb-3">
                        <span class="text-gray-400">Metode Pembayaran</span>
                        <span class="text-white font-semibold">{{ $transaction->payment_channel ?? ucfirst($transaction->payment_method ?? '-') }}</span>
                    </div>
                    <div class="flex justify-between border-b border-white/5 pb-3">
                        <span class="text-gray-400">Harga</span>
                        <span class="text-white font-semibold">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-b border-white/5 pb-3">
                        <span class="text-gray-400">Biaya Payment</span>
                        <span class="text-yellow-400 font-semibold">Rp {{ number_format((float) $transaction->fee_customer, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between pt-1">
                        <span class="text-indigo-400 font-bold">Total</span>
                        <span class="text-white font-extrabold">Rp {{ number_format((float) $displayTotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Info Pembayaran -->
            <div class="gamer-card rounded-2xl p-6" data-aos="fade-left" data-aos-delay="100">
                <h2 class="text-lg font-bold mb-5 text-indigo-400">Info Pembayaran</h2>
                <div class="space-y-4 text-sm">

                    @if($hasQr)
                        <div class="text-center">
                            <p class="text-gray-400 text-xs mb-3">Scan kode QR menggunakan DANA, GoPay, OVO, atau aplikasi bank</p>
                            
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&data={{ urlencode($transaction->metadata['qr_string']) }}" 
                                 alt="QRIS Code" 
                                 class="mx-auto rounded-lg border-2 border-white/20" />
                            
                            <div class="mt-4 bg-yellow-500/10 border border-yellow-500/30 rounded-xl p-4">
                                <p class="text-yellow-400 text-xs uppercase tracking-wider mb-1">Total Transfer</p>
                                <p class="text-white text-2xl font-bold">
                                    Rp {{ number_format((int) ($transaction->metadata['total_amount'] ?? $transaction->amount), 0, ',', '.') }}
                                </p>
                                @if(isset($transaction->metadata['unique_nominal']) && $transaction->metadata['unique_nominal'] > 0)
                                    <p class="text-xs text-gray-400 mt-1">
                                        (Kode unik Rp {{ $transaction->metadata['unique_nominal'] }} untuk verifikasi otomatis)
                                    </p>
                                @endif
                            </div>

                            {{-- POLLING STATUS INDICATOR --}}
                            <div id="poll-indicator" class="mt-3">
                                <span class="loading loading-spinner loading-xs text-indigo-400"></span>
                                <span class="text-xs text-gray-400 ml-1">Menunggu pembayaran (auto-refresh)...</span>
                            </div>
                            <p class="text-xs text-gray-500">⏳ Berlaku hingga: {{ $transaction->expired_at ? $transaction->expired_at->format('d M Y H:i') : '24 jam' }}</p>
                            <p class="text-xs text-red-400 mt-1">⚠️ Transfer tepat sesuai nominal di atas</p>
                        </div>
                    @elseif($transaction->status === 'paid')
                        <div class="text-center p-4 bg-green-500/10 border border-green-500/20 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <p class="text-green-400 font-bold">Pembayaran Berhasil</p>
                            <p class="text-gray-400 text-xs mt-1">Data akun sudah dikirim ke bawah ini</p>
                        </div>
                    @elseif(in_array($transaction->status, ['failed', 'expired', 'cancelled']))
                        <div class="text-center p-4 bg-red-500/10 border border-red-500/20 rounded-xl">
                            <p class="text-red-400 font-bold">Pembayaran Gagal</p>
                            <p class="text-gray-400 text-xs mt-1">Silakan buat pesanan baru</p>
                        </div>
                    @elseif($transaction->checkout_url && $transaction->status === 'pending')
                        <div>
                            <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Referensi</p>
                            <p class="text-white font-mono text-xs break-all bg-white/5 rounded-lg px-3 py-2">{{ $transaction->tripay_reference ?? 'N/A' }}</p>
                        </div>
                        <a href="{{ $transaction->checkout_url }}" target="_blank"
                           class="btn btn-sm w-full bg-linear-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 border-0 text-white font-bold mt-2">
                            Lanjutkan Bayar
                        </a>
                    @else
                        <div class="text-center p-4 bg-gray-500/10 rounded-xl">
                            <p class="text-gray-400 text-xs">QRIS sedang diproses...</p>
                        </div>
                    @endif

                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Status Pengiriman</p>
                        <span class="badge {{ $deliveryDone ? 'badge-success' : 'badge-ghost' }} font-semibold">
                            {{ ucfirst(str_replace('_', ' ', $transaction->delivery_status ?? 'pending')) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- DATA AKUN --}}
        @if($deliveryDone)
            <div class="gamer-card rounded-2xl p-6 mb-8 border-green-500/30" data-aos="fade-up" data-aos-delay="200">
                <h2 class="text-lg font-bold text-green-400 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    Data Akun
                </h2>

                @if($accounts->count() > 0)
                    @foreach($accounts as $account)
                    <div class="bg-green-500/5 border border-green-500/20 rounded-xl p-5 {{ !$loop->last ? 'mb-4' : '' }}">
                        <div class="space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Email / Username</p>
                                    <p class="text-white font-mono bg-white/5 rounded-lg px-3 py-2 text-sm break-all">
                                        {{ $account->email ?? '— Belum tersedia —' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Password</p>
                                    <p class="text-white font-mono bg-white/5 rounded-lg px-3 py-2 text-sm break-all">
                                        {{ $account->password ?? '— Belum tersedia —' }}
                                    </p>
                                </div>
                            </div>
                            @if($account->additional_info)
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Info Tambahan</p>
                                <p class="text-gray-300 bg-white/5 rounded-lg px-3 py-2 text-sm whitespace-pre-line">{{ $account->additional_info }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- DEBUG / FALLBACK kalau tidak ada accountData --}}
                    <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-xl p-5 text-center">
                        <p class="text-yellow-400 font-bold">Data akun belum tersedia di sistem</p>
                        <p class="text-gray-400 text-sm mt-2">
                            Delivery status: <strong>{{ $transaction->delivery_status }}</strong><br>
                            Mohon hubungi admin untuk pengiriman manual.
                        </p>
                    </div>
                @endif

                <p class="text-xs text-gray-500 mt-3">* Simpan data ini dengan aman. Segera ganti password setelah login.</p>
            </div>
        @endif

        <!-- Messages Section -->
        @if($transaction->messages && $transaction->messages->count() > 0)
        <div class="gamer-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="300">
            <h2 class="text-lg font-bold mb-4 text-indigo-400 flex items-center gap-2">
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

    {{-- POLLING SCRIPT --}}
    @if($transaction->status === 'pending' && isset($transaction->metadata['transactionId']))
    <script>
        (function() {
            const checkUrl = "{{ route('transaction.check-status', $transaction->id) }}";
            const indicator = document.getElementById('poll-indicator');
            let attempts = 0;
            const maxAttempts = 360; // 30 menit

            function updateIndicator(msg, color = 'gray') {
                if (indicator) {
                    indicator.innerHTML = '<span class="text-xs text-' + color + '-400 ml-1">' + msg + '</span>';
                }
            }

            function checkStatus() {
                attempts++;
                if (attempts > maxAttempts) {
                    updateIndicator('Waktu habis. Refresh manual.', 'yellow');
                    return;
                }

                fetch(checkUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                })
                .then(res => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(data => {
                    console.log('[Poll #' + attempts + ']', data);

                    if (data.status === 'paid') {
                        updateIndicator('Pembayaran berhasil! Memuat ulang...', 'green');
                        setTimeout(() => window.location.reload(), 1500);
                    } else if (data.status === 'expired' || data.status === 'cancel') {
                        updateIndicator('Transaksi ' + data.status.toUpperCase() + '. Refresh...', 'red');
                        setTimeout(() => window.location.reload(), 2000);
                    } else if (data.status === 'error') {
                        updateIndicator('Error cek status. Retry...', 'red');
                    } else {
                        updateIndicator('Menunggu pembayaran... (' + attempts + ')', 'gray');
                    }
                })
                .catch(err => {
                    console.error('[Poll Error]', err);
                    updateIndicator('Gagal cek status. Retry...', 'red');
                });
            }

            // Mulai polling setiap 5 detik
            const intervalId = setInterval(checkStatus, 5000);
            checkStatus(); // cek langsung sekarang
        })();
    </script>
    @endif

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 600, once: true });</script>
</body>
</html>