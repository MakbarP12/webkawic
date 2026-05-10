<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - {{ $product->title }} | {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        {!! $siteCssVars ?? '' !!}
        body { background-color: var(--bg-color, #0b0e14); }
        .gamer-card {
            background: var(--card-bg, rgba(255, 255, 255, 0.03));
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
        .bg-dynamic-10 { background: color-mix(in srgb, var(--primary-color, #6366f1) 10%, transparent); }
        .border-dynamic-20 { border-color: color-mix(in srgb, var(--primary-color, #6366f1) 20%, transparent); }
    </style>
</head>
<body class="min-h-screen text-gray-200">

    @include('partials.navbar', ['activePage' => 'checkout'])

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-5xl mx-auto">
            <a href="{{ route('home') }}" class="btn btn-ghost mb-6 text-dynamic" data-aos="fade-right">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" /></svg>
                Kembali
            </a>

            @if(session('error'))
                <div class="alert alert-error mb-6"><span>{{ session('error') }}</span></div>
            @endif

            <h1 class="text-4xl font-extrabold mb-8 text-center bg-clip-text text-transparent" style="background-image: linear-gradient(to right, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6))" data-aos="fade-up">Secure Checkout</h1>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Product Summary -->
                <div class="lg:col-span-1" data-aos="fade-right">
                    <div class="gamer-card rounded-2xl sticky top-24 overflow-hidden">
                        <figure class="h-48">
                            @if($product->primaryImage)
                                <img src="{{ $product->primaryImage->url }}" alt="{{ $product->title }}" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6))">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            @endif
                        </figure>
                        <div class="p-6">
                            <h2 class="text-lg font-bold text-dynamic mb-1">{{ $product->title }}</h2>
                            <p class="text-sm text-gray-500 mb-4">{{ Str::limit($product->description, 100) }}</p>
                            <div class="border-t border-white/10 pt-4 space-y-3">
                                <div class="flex justify-between"><span class="text-gray-400">Harga</span><span class="font-bold text-white">{{ $product->formatted_price }}</span></div>
                                <div class="flex justify-between"><span class="text-gray-400">Biaya Payment</span><span class="font-bold text-yellow-400" id="payment-fee">Rp 0</span></div>
                                <div class="border-t border-white/10 pt-3 flex justify-between text-lg">
                                    <span class="font-bold text-dynamic">Total</span>
                                    <span class="font-extrabold text-transparent bg-clip-text" style="background-image: linear-gradient(to right, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6))" id="total-amount">Rp {{ number_format(round($product->price), 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Checkout Form -->
                <div class="lg:col-span-2" data-aos="fade-left">
                    <form method="POST" action="{{ route('checkout.process', $product) }}" class="space-y-6">
                        @csrf

                        <!-- Customer Info -->
                        <div class="gamer-card rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-dynamic mb-5 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                Informasi Pembeli
                            </h3>
                            <div class="space-y-4">
                                <div class="form-control">
                                    <label class="label"><span class="label-text font-semibold">Nama Lengkap</span></label>
                                    <input type="text" name="customer_name" placeholder="Masukkan nama lengkap" class="input input-bordered bg-white/5 border-white/10 @error('customer_name') input-error @enderror" value="{{ old('customer_name', auth()->user()->name) }}" required />
                                    @error('customer_name')<label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>@enderror
                                </div>
                                <div class="form-control">
                                    <label class="label"><span class="label-text font-semibold">Email</span></label>
                                    <input type="email" name="customer_email" placeholder="email@contoh.com" class="input input-bordered bg-white/5 border-white/10 @error('customer_email') input-error @enderror" value="{{ old('customer_email', auth()->user()->email) }}" required />
                                    @error('customer_email')<label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>@enderror
                                </div>
                                <div class="form-control">
                                    <label class="label"><span class="label-text font-semibold">No. Telepon (Opsional)</span></label>
                                    <input type="tel" name="customer_phone" placeholder="+62 812 3456 7890" class="input input-bordered bg-white/5 border-white/10" value="{{ old('customer_phone') }}" />
                                </div>
                            </div>
                        </div>

                        <!-- Voucher -->
                        <div class="gamer-card rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-dynamic mb-5 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                Kode Voucher (Opsional)
                            </h3>
                            <input type="text" name="voucher_code" placeholder="Masukkan kode voucher" class="input input-bordered bg-white/5 border-white/10 w-full" value="{{ old('voucher_code') }}" />
                        </div>

                        <!-- Payment Method -->
                        <div class="gamer-card rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-dynamic mb-5 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                                Metode Pembayaran
                            </h3>

                            @if(isset($useCashify) && $useCashify)
                                {{-- MODE CASHIFY: Tampilkan QRIS tanpa pilihan --}}
                                <div class="rounded-xl bg-white/5 border-2 border-white/10 p-4 flex items-center gap-4">
                                    <div class="shrink-0 w-12 h-12 rounded-lg bg-white/10 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-sm text-white">QRIS (Cashify)</h4>
                                        <p class="text-xs text-gray-400">Scan QRIS untuk pembayaran otomatis</p>
                                    </div>
                                    <input type="hidden" name="payment_method" value="qris_cashify">
                                </div>
                            @elseif(count($paymentChannels) > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach($paymentChannels as $channel)
                                        <label class="cursor-pointer group">
                                            <input type="radio" name="payment_method" value="{{ $channel['code'] }}" class="peer sr-only"
                                                data-fee-type="{{ $channel['fee_customer']['type'] ?? 'flat' }}"
                                                data-fee-flat="{{ $channel['fee_customer']['flat'] ?? 0 }}"
                                                data-fee-percent="{{ $channel['fee_customer']['percent'] ?? 0 }}"
                                                {{ $loop->first ? 'checked' : '' }} required />
                                            <div class="rounded-xl bg-white/5 border-2 border-white/10 peer-checked:border-white/20 peer-checked:bg-dynamic-10 group-hover:border-white/20 transition-all p-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="shrink-0 w-12 h-12 rounded-lg bg-white/10 flex items-center justify-center">
                                                        @if(isset($channel['icon_url']))
                                                            <img src="{{ $channel['icon_url'] }}" alt="{{ $channel['name'] }}" class="w-10 h-10 object-contain" />
                                                        @else
                                                            <svg class="w-6 h-6 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                                                        @endif
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <h4 class="font-bold text-sm text-white">{{ $channel['name'] }}</h4>
                                                        <p class="text-xs text-gray-400">
                                                            Fee: 
                                                            @if(($channel['fee_customer']['type'] ?? 'flat') === 'flat')
                                                                Rp {{ number_format($channel['fee_customer']['flat'] ?? 0, 0, ',', '.') }}
                                                            @else
                                                                {{ $channel['fee_customer']['percent'] ?? 0 }}%
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-warning"><span>Metode pembayaran tidak tersedia.</span></div>
                            @endif
                            @error('payment_method')<label class="label"><span class="label-text-alt text-error">{{ $message }}</span></label>@enderror
                        </div>

                        <!-- Submit -->
                        <div class="gamer-card rounded-2xl p-6">
                            <div class="bg-dynamic-10 border border-dynamic-20 rounded-xl p-4 mb-5 flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="shrink-0 w-6 h-6 mt-0.5 text-dynamic" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="text-sm text-gray-300">
                                    Setelah pembayaran dikonfirmasi, data akun akan dikirimkan otomatis ke email dan dashboard Anda.
                                </span>
                            </div>
                            <button type="submit" class="btn btn-lg w-full btn-dynamic text-white font-bold text-base">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Bayar Sekarang
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="border-t border-white/10 mt-20 py-8 px-4">
        <div class="container mx-auto text-center">
            <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }} - {{ $siteSettings['footer_text'] ?? 'Marketplace Akun Game Terpercaya' }}</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true });

        // Gunakan Math.round agar tidak muncul angka desimal aneh seperti 999,93
        const productPrice = {{ round($product->price) }};

        function formatRupiah(amount) {
            return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
        }

        function updatePaymentFee() {
            let fee = 0;
            const selectedRadio = document.querySelector('input[name="payment_method"]:checked');

            if (selectedRadio && selectedRadio.dataset.feeType) {
                const feeType = selectedRadio.dataset.feeType;
                const feeFlat = parseFloat(selectedRadio.dataset.feeFlat) || 0;
                const feePercent = parseFloat(selectedRadio.dataset.feePercent) || 0;

                if (feeType === 'flat') {
                    fee = feeFlat;
                } else {
                    fee = (productPrice * feePercent) / 100;
                }
            }

            document.getElementById('payment-fee').textContent = formatRupiah(fee);
            document.getElementById('total-amount').textContent = formatRupiah(productPrice + fee);
        }

        document.addEventListener('DOMContentLoaded', function() {
            updatePaymentFee();

            document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
                radio.addEventListener('change', updatePaymentFee);

                const parent = radio.closest('label');
                if (parent) {
                    parent.addEventListener('click', e => {
                        if (e.target !== radio && !radio.checked) {
                            radio.checked = true;
                            radio.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>