<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, viewport-fit=cover">
    <title>{{ $siteSettings['meta_title'] ?? $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }} - {{ $siteSettings['app_tagline'] ?? 'Marketplace Akun Terpercaya' }}</title>
    @if(!empty($siteSettings['meta_description']))<meta name="description" content="{{ $siteSettings['meta_description'] }}">@endif
    @if(!empty($siteSettings['meta_keywords']))<meta name="keywords" content="{{ $siteSettings['meta_keywords'] }}">@endif
    @if(!empty($siteSettings['app_favicon']))<link rel="icon" href="{{ asset('storage/' . $siteSettings['app_favicon']) }}">@endif
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        /* Dynamic CSS Variables from Admin Panel */
        {!! $siteCssVars ?? '' !!}

        body { 
            background-color: var(--bg-color, #0b0e14); 
            color: var(--text-color, #f5f5f5);
        }
        .gamer-card {
            background: var(--card-bg, rgba(28, 28, 28, 0.7));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            color: var(--text-color, #f5f5f5);
        }
        .gamer-card:hover {
            border-color: var(--primary-color, #d4af37);
            box-shadow: 0 0 25px rgba(212, 175, 55, 0.3);
            transform: translateY(-4px);
        }
        .category-chip {
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            transition: all 0.3s ease;
            color: var(--text-color, #f5f5f5);
        }
        .category-chip:hover, .category-chip.active {
            background: rgba(212, 175, 55, 0.3);
            border-color: var(--primary-color, #d4af37);
            color: var(--primary-color, #d4af37);
        }
        .hero-glow {
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .stock-pulse { animation: stockPulse 2s infinite; }
        @keyframes stockPulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        .search-glow:focus {
            box-shadow: 0 0 20px var(--primary-color, #d4af37);
            border-color: var(--primary-color, #d4af37);
        }
        .btn-dynamic { 
            background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f)); 
            border: none;
            color: var(--text-color, #f5f5f5);
        }
        .btn-dynamic:hover { filter: brightness(1.15); }
        .text-dynamic { color: var(--primary-color, #d4af37); }
        .badge-dynamic { background: var(--primary-color, #d4af37); color: var(--text-color, #f5f5f5); }

        /* Swiper Banner Styles */
        .banner-swiper { border-radius: 1.5rem; overflow: hidden; }
        .banner-swiper .swiper-slide img { width: 100%; height: 100%; object-fit: cover; }
        .banner-swiper .swiper-pagination-bullet { background: var(--accent-color, #ffffff); opacity: 0.5; }
        .banner-swiper .swiper-pagination-bullet-active { opacity: 1; background: var(--primary-color, #d4af37); }
        .banner-overlay { background: linear-gradient(to right, rgba(0,0,0,0.7) 0%, transparent 70%); }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="min-h-screen text-gray-200">

    @include('partials.navbar', ['activePage' => 'home', 'showSearch' => true])

    <!-- Banner Slider -->
    @if((($siteSettings['show_banner_slider'] ?? 'true') === 'true' || ($siteSettings['show_banner_slider'] ?? true) === true) && isset($siteBanners) && $siteBanners->count() > 0)
    <div class="container mx-auto px-4 mt-6" data-aos="fade-up">
        <div class="banner-swiper swiper" style="aspect-ratio: 16/5;">
            <div class="swiper-wrapper">
                @foreach($siteBanners as $banner)
                <div class="swiper-slide relative">
                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?? 'Banner' }}" class="w-full h-full object-cover">
                    @if($banner->button_text && $banner->link_url)
                    <div class="banner-overlay absolute inset-0 flex items-end justify-end p-6 md:p-8">
                        <a href="{{ $banner->link_url }}" class="btn btn-sm md:btn-md btn-dynamic text-white rounded-xl">{{ $banner->button_text }}</a>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            @if($siteBanners->count() > 1)
            <div class="swiper-button-next" style="color: var(--primary-color, #d4af37)"></div>
            <div class="swiper-button-prev" style="color: var(--primary-color, #d4af37)"></div>
            @endif
        </div>
    </div>
    @endif

    <!-- Hero Section -->
    @if(($siteSettings['show_hero_section'] ?? 'true') === 'true')
    <div class="relative overflow-hidden">
        <div class="hero-glow top-0 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="container mx-auto mt-16 px-4 text-center relative z-10" id="hero">
            <h1 class="text-6xl font-extrabold mb-4 bg-clip-text text-transparent leading-tight" style="background-image: linear-gradient(to right, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f), var(--accent-color, #ffffff))">
                {!! nl2br(e($siteSettings['hero_title'] ?? "CARI AKUN IMPIANMU\nSEKARANG")) !!}
            </h1>
            <p class="text-gray-400 text-lg mb-8 max-w-xl mx-auto">{{ $siteSettings['hero_subtitle'] ?? 'Pengiriman otomatis, aman, dan bergaransi. Dapatkan akun game premium dengan harga terbaik.' }}</p>

            <!-- Search Bar removed (moved to header) -->
        </div>
    </div>
    @endif

    <!-- Category Filter -->
    @if(($siteSettings['show_category_filter'] ?? 'true') === 'true' && isset($categories) && $categories->count() > 0)
    <div class="container mx-auto px-4 mt-8" data-aos="fade-up" data-aos-delay="200">
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}"
               class="category-chip px-5 py-2.5 rounded-full text-sm font-semibold {{ !request('category') ? 'active text-dynamic' : 'text-gray-400' }}">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('home', ['category' => $cat->slug]) }}"
               class="category-chip px-5 py-2.5 rounded-full text-sm font-semibold {{ request('category') == $cat->slug ? 'active text-dynamic' : 'text-gray-400' }}">
                @if($cat->icon)
                    <img src="{{ asset('storage/' . $cat->icon) }}" alt="{{ $cat->name }} icon" class="inline-block w-4 h-4 mr-1 rounded-full object-cover" />
                @endif
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Products Grid -->
    <div class="container mx-auto my-12 px-4" id="produk">
        @if(request('search'))
        <div class="mb-6">
            <p class="text-gray-400" data-aos="fade-up">Hasil pencarian: <span class="text-dynamic font-semibold">"{{ request('search') }}"</span></p>
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($products as $product)
            <div class="gamer-card rounded-3xl overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <figure class="h-52 bg-gray-800 relative overflow-hidden group">
                    <img src="{{ $product->primaryImage?->url ?? ($product->images->first()?->url ?? 'https://via.placeholder.com/400x200?text=No+Image') }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $product->title }}" />
                    <div class="absolute top-4 right-4 badge-dynamic text-xs font-bold px-3 py-1 rounded-full shadow-lg text-white">
                        {{ $product->category?->name ?? 'GAME' }}
                    </div>
                    @if($product->stock > 0)
                    <div class="absolute bottom-4 left-4 flex items-center gap-1.5 bg-black/60 backdrop-blur-sm px-3 py-1 rounded-full">
                        <div class="w-2 h-2 bg-green-400 rounded-full stock-pulse"></div>
                        <span class="text-green-400 text-xs font-semibold">{{ $product->stock }} tersedia</span>
                    </div>
                    @else
                    <div class="absolute bottom-4 left-4 flex items-center gap-1.5 bg-black/60 backdrop-blur-sm px-3 py-1 rounded-full">
                        <div class="w-2 h-2 bg-red-400 rounded-full"></div>
                        <span class="text-red-400 text-xs font-semibold">Habis</span>
                    </div>
                    @endif
                </figure>
                <div class="p-6">
                    <h2 class="text-xl font-bold mb-2 text-white">{{ $product->title }}</h2>
                    <p class="text-gray-400 text-sm mb-4 line-clamp-2">{{ $product->description }}</p>

                    <div class="flex items-center justify-between mt-4">
                        <div>
                            <span class="text-xs text-gray-500 block uppercase">Harga</span>
                            <span class="text-2xl font-black text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('product.show', $product->slug) }}"
                           class="btn btn-dynamic text-white rounded-xl shadow-lg">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-20 bg-gray-900/50 rounded-3xl border border-dashed border-gray-700" data-aos="fade-up">
                <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <p class="text-gray-500 text-lg">Belum ada akun yang dijual.</p>
                @if(request('search') || request('category'))
                <a href="{{ route('home') }}" class="text-dynamic hover:opacity-80 mt-2 inline-block">Lihat semua produk</a>
                @endif
            </div>
            @endforelse
        </div>

        @if($products->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $products->links() }}
        </div>
        @endif
    </div>

    <!-- Features Section -->
    @if(($siteSettings['show_features_section'] ?? 'true') === 'true')
    <div class="container mx-auto px-4 mb-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="gamer-card rounded-2xl p-8 text-center" data-aos="fade-up" data-aos-delay="0">
                <div class="w-16 h-16 mx-auto mb-4 bg-indigo-600/20 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Pengiriman Instant</h3>
                <p class="text-gray-400 text-sm">Data akun langsung dikirim otomatis setelah pembayaran berhasil.</p>
            </div>
            <div class="gamer-card rounded-2xl p-8 text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 mx-auto mb-4 bg-green-600/20 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">100% Bergaransi</h3>
                <p class="text-gray-400 text-sm">Semua akun yang dijual sudah diverifikasi dan bergaransi penuh.</p>
            </div>
            <div class="gamer-card rounded-2xl p-8 text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 mx-auto mb-4 bg-purple-600/20 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Support 24/7</h3>
                <p class="text-gray-400 text-sm">Tim kami siap membantu kapan saja jika ada kendala.</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Footer -->
    <footer class="bg-gray-900 border-t border-gray-800 pt-12 pb-24 md:pb-12 text-gray-400">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Col 1 - Brand -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">{{ $siteSettings['footer_col1_title'] ?? 'Transaksi Tanpa Biaya Admin?' }}</h3>
                    <div class="mb-4">
                        @if(!empty($siteSettings['app_logo']))
                            <img src="{{ asset('storage/' . $siteSettings['app_logo']) }}" alt="{{ $siteSettings['app_name'] ?? 'Store' }}" class="h-10">
                        @else
                            <span class="text-xl font-black italic text-white flex items-center gap-1">
                                {{ strtoupper(explode(' ', $siteSettings['app_name'] ?? 'PEBLET PAY')[0] ?? 'PEBLET') }}<span class="text-gray-500">{{ strtoupper(explode(' ', $siteSettings['app_name'] ?? 'PEBLET PAY')[1] ?? 'PAY') }}</span>
                            </span>
                        @endif
                    </div>
                    <p class="text-sm mb-4">{{ $siteSettings['footer_tagline'] ?? 'Nikmati pengalaman pembelian Voucher dan Topup Game otomatis kapan pun di manapun kamu mau.' }}</p>
                    <p class="text-xs font-mono text-gray-600">App Version : {{ $siteSettings['app_version'] ?? '1.0.0' }}</p>
                </div>

                <!-- Col 2 - Kategori (dynamic) -->
                @if(($siteSettings['show_footer_categories'] ?? 'true') === 'true')
                <div>
                    <h3 class="text-white font-bold mb-4">Kategori</h3>
                    <ul class="space-y-2 text-sm">
                        @if(isset($categories) && $categories->count() > 0)
                            @foreach($categories->take(6) as $cat)
                            <li><a href="{{ route('home', ['category' => $cat->slug]) }}" class="hover:text-white transition">{{ $cat->name }}</a></li>
                            @endforeach
                        @else
                            <li class="text-gray-600">Belum ada kategori</li>
                        @endif
                    </ul>
                </div>
                @endif

                <!-- Col 3 - Informasi -->
                @if(($siteSettings['show_footer_info'] ?? 'true') === 'true')
                <div>
                    <h3 class="text-white font-bold mb-4">Informasi</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">Ketentuan Layanan</a></li>
                        <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>
                @endif

                <!-- Col 4 - Kontak -->
                <div>
                    <h3 class="text-white font-bold mb-4">Kontak</h3>
                    <ul class="space-y-3 text-sm">
                        @if(!empty($siteSettings['footer_phone']))
                        <li class="flex items-center gap-2">
                            <span class="text-green-500">📞</span> {{ $siteSettings['footer_phone'] }}
                        </li>
                        @endif
                        @if(!empty($siteSettings['footer_email']))
                        <li class="flex items-center gap-2">
                            <span class="text-blue-500">✉️</span> {{ $siteSettings['footer_email'] }}
                        </li>
                        @endif
                        @if(!empty($siteSettings['footer_address']))
                        <li class="flex items-start gap-2">
                            <span class="text-red-500 mt-1">📍</span> 
                            <span>{{ $siteSettings['footer_address'] }}</span>
                        </li>
                        @endif
                        @if(!empty($siteSettings['social_whatsapp']))
                        <li class="flex items-center gap-2">
                            <span class="text-green-400">💬</span> 
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings['social_whatsapp']) }}" target="_blank" class="hover:text-white transition">WhatsApp</a>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-sm">
                <p>Copyright © {{ date('Y') }} {{ $siteSettings['app_name'] ?? 'Peblet Pay' }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- PWA Install Prompt -->
    <div id="pwa-install-prompt" class="fixed bottom-0 left-0 right-0 bg-gray-900 border-t border-gray-800 p-4 transform translate-y-full transition-transform duration-300 z-50 flex items-center justify-between shadow-[0_-5px_20px_rgba(0,0,0,0.5)]">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg" style="background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f))">
                @if(!empty($siteSettings['app_logo']))
                    <img src="{{ asset('storage/' . $siteSettings['app_logo']) }}" class="w-8 h-8 object-contain" alt="">
                @else
                    {{ strtoupper(substr($siteSettings['app_name'] ?? 'P', 0, 1)) }}
                @endif
            </div>
            <div>
                <h4 class="text-white font-bold text-sm">Install {{ $siteSettings['app_name'] ?? 'Peblet Pay' }}</h4>
                <p class="text-gray-400 text-xs">Akses lebih cepat dari home screen!</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="dismissPwa()" class="text-gray-400 text-sm font-medium px-3 py-2 hover:text-white transition">Nanti</button>
            <button onclick="installPwa()" class="btn-dynamic text-white text-sm font-bold px-4 py-2 rounded-lg shadow-lg transition">Install</button>
        </div>
    </div>


    <!-- Swiper JS (for banner slider) -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // PWA Handler
        window.addEventListener('load', function() {
            setTimeout(function() {
                const prompt = document.getElementById('pwa-install-prompt');
                if (!localStorage.getItem('pwa_dismissed')) {
                    prompt.classList.remove('translate-y-full');
                }
            }, 3000);
        });

        function dismissPwa() {
            document.getElementById('pwa-install-prompt').classList.add('translate-y-full');
            localStorage.setItem('pwa_dismissed', 'true');
        }

        function installPwa() {
            // Trigger actual PWA install if available, else show guide
            alert('Fitur install akan segera tersedia!');
            dismissPwa();
        }

        AOS.init({ duration: 800, once: true, offset: 50 });

        // GSAP Hero animation
        if (document.getElementById('hero')) {
            gsap.from("#hero h1", { opacity: 0, y: 40, duration: 1, ease: "power4.out" });
            gsap.from("#hero p", { opacity: 0, y: 20, duration: 0.8, delay: 0.3, ease: "power3.out" });
            gsap.from("#hero form", { opacity: 0, y: 20, duration: 0.8, delay: 0.5, ease: "power3.out" });
        }

        // Banner Swiper
        document.addEventListener('DOMContentLoaded', function() {
            if (document.querySelector('.banner-swiper')) {
                // Check if Swiper is loaded
                if (typeof Swiper !== 'undefined') {
                    new Swiper('.banner-swiper', {
                        loop: true,
                        autoplay: { delay: 5000, disableOnInteraction: false },
                        pagination: { el: '.swiper-pagination', clickable: true },
                        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
                        effect: 'fade',
                        fadeEffect: { crossFade: true },
                        spaceBetween: 0,
                    });
                } else {
                    console.warn('Swiper library not loaded');
                }
            }
        });

        @if(!empty($siteSettings['google_analytics_id']))
        // Google Analytics
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $siteSettings['google_analytics_id'] }}');
        @endif
    </script>
    @if(!empty($siteSettings['google_analytics_id']))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteSettings['google_analytics_id'] }}"></script>
    @endif
    
    <!-- Responsive & Zoom Handler -->
    <script src="{{ asset('js/responsive.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</body>
</html>