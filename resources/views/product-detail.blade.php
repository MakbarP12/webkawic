<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $product->description }}">
    <title>{{ $product->title }} - {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        /* Dynamic CSS Variables from Admin Panel */
        {!! $siteCssVars ?? '' !!}
        
        body { background-color: var(--bg-color, #0e0e0e); color: var(--text-color, #f5f5f5); }
        .gamer-card {
            background: var(--card-bg, rgba(28, 28, 28, 0.7));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .spec-badge {
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        .image-gallery img {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .image-gallery img:hover {
            transform: scale(1.05);
            border-color: var(--primary-color, #d4af37);
        }
    </style>
</head>
<body class="min-h-screen text-gray-200">

    @include('partials.navbar', ['activePage' => 'product'])

    <!-- Breadcrumb -->
    <div class="container mx-auto px-4 mt-6">
        <div class="text-sm breadcrumbs">
            <ul>
                <li><a href="{{ route('home') }}" style="color: var(--primary-color, #d4af37)">Home</a></li>
                <li>{{ $product->category?->name ?? 'Products' }}</li>
                <li class="text-gray-400">{{ $product->title }}</li>
            </ul>
        </div>
    </div>

    <!-- Product Detail Section -->
    <div class="container mx-auto px-4 mt-8 mb-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- Left Column - Images -->
            <div>
                <!-- Main Image -->
                <div class="gamer-card rounded-3xl overflow-hidden mb-4">
                    <img 
                        id="mainImage"
                        src="{{ $product->primaryImage?->url ?? ($product->images->first()?->url ?? 'https://via.placeholder.com/600x400?text=No+Image') }}" 
                        alt="{{ $product->title }}"
                        class="w-full h-96 object-cover"
                    />
                </div>

                <!-- Thumbnail Gallery -->
                @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-3 image-gallery">
                    @foreach($product->images as $image)
                    <div class="gamer-card rounded-xl overflow-hidden">
                        <img 
                            src="{{ $image->url }}" 
                            alt="{{ $product->title }}"
                            class="w-full h-24 object-cover border-2 border-transparent"
                            onclick="document.getElementById('mainImage').src = this.src"
                        />
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Right Column - Product Info -->
            <div>
                <!-- Category Badge -->
                @if($product->category)
                <div class="mb-4">
                    <span class="badge badge-lg text-white font-bold px-4 py-3 rounded-full" style="background: var(--primary-color, #d4af37)">
                        {{ strtoupper($product->category?->name ?? 'GAME') }}
                    </span>
                </div>
                @endif

                <!-- Product Title -->
                <h1 class="text-4xl font-black mb-4 text-white">{{ $product->title }}</h1>

                <!-- Stock Status -->
                <div class="mb-6">
                    @if($product->hasAvailableStock())
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-green-400 font-semibold">
                                Stok Tersedia ({{ $product->availableAccounts->count() }} akun)
                            </span>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                            <span class="text-red-400 font-semibold">Stok Habis</span>
                        </div>
                    @endif
                </div>

                <!-- Price -->
                <div class="gamer-card rounded-2xl p-6 mb-6">
                    <div class="text-sm text-gray-400 mb-2">Harga</div>
                    <div class="text-5xl font-black text-white mb-2">{{ $product->formatted_price }}</div>
                    <div class="text-sm text-gray-400">Pengiriman otomatis instant</div>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <h3 class="text-xl font-bold mb-3 text-white">Deskripsi</h3>
                    <p class="text-gray-300 leading-relaxed">{{ $product->description }}</p>
                </div>

                <!-- Specifications -->
                @if($product->specifications && count($product->specifications) > 0)
                <div class="mb-8">
                    <h3 class="text-xl font-bold mb-4 text-white">Spesifikasi</h3>
                    <div class="grid grid-cols-1 gap-3">
                        @foreach($product->specifications as $key => $value)
                        <div class="spec-badge rounded-xl p-4 flex justify-between items-center">
                            <span class="text-gray-300 font-medium">{{ ucfirst($key) }}</span>
                            <span class="text-white font-bold">{{ $value }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    @if($product->hasAvailableStock())
                        @auth
                            <a 
                                href="{{ route('checkout.show', $product->slug) }}" 
                                class="btn btn-primary border-none flex-1 rounded-xl btn-lg text-lg font-bold text-white"
                                style="background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f))"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Beli Sekarang
                            </a>
                        @else
                            <a 
                                href="{{ route('login') }}" 
                                class="btn btn-primary border-none flex-1 rounded-xl btn-lg text-lg font-bold text-white"
                                style="background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f))"
                            >
                                Login untuk Membeli
                            </a>
                        @endauth
                    @else
                        <button class="btn btn-disabled flex-1 rounded-xl btn-lg" disabled>
                            Stok Habis
                        </button>
                    @endif
                </div>

                <!-- Features -->
                <div class="mt-8 grid grid-cols-2 gap-4">
                    <div class="text-center p-4 rounded-xl bg-base-100/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: var(--primary-color, #d4af37)">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <div class="text-sm font-semibold">Instant Delivery</div>
                    </div>
                    <div class="text-center p-4 rounded-xl bg-base-100/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: var(--accent-color, #ffffff)">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <div class="text-sm font-semibold">Bergaransi</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-20">
            <h2 class="text-3xl font-bold mb-8 text-white">Produk Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedProducts as $related)
                <div class="gamer-card rounded-2xl overflow-hidden transition-all" style="border-color: transparent" onmouseover="this.style.borderColor='var(--primary-color, #d4af37)'" onmouseout="this.style.borderColor='transparent'">
                    <figure class="h-48 bg-gray-800 relative">
                        <img 
                            src="{{ $related->primaryImage?->url ?? 'https://via.placeholder.com/400x200?text=No+Image' }}" 
                            class="w-full h-full object-cover" 
                            alt="{{ $related->title }}"
                        />
                        @if($related->category)
                        <div class="absolute top-4 right-4 text-xs font-bold px-3 py-1 rounded-full text-white" style="background: var(--primary-color, #d4af37)">
                            {{ $related->category?->name }}
                        </div>
                        @endif
                    </figure>
                    <div class="p-6">
                        <h3 class="text-lg font-bold mb-2">{{ Str::limit($related->title, 40) }}</h3>
                        <p class="text-gray-400 text-sm mb-4">{{ Str::limit($related->description, 60) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xl font-black text-white">{{ $related->formatted_price }}</span>
                            <a href="{{ route('product.show', $related->slug) }}" class="btn btn-sm btn-primary border-none rounded-lg text-white" style="background: var(--primary-color, #d4af37)">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="footer footer-center p-10 bg-base-200 text-base-content rounded-t-3xl">
        <div>
            <p class="font-bold text-lg" style="color: var(--primary-color, #d4af37)">{{ strtoupper(explode(' ', $siteSettings['app_name'] ?? 'GAMER STORE')[0] ?? 'GAMER') }}<span class="text-white">{{ strtoupper(explode(' ', $siteSettings['app_name'] ?? 'GAMER STORE')[1] ?? 'STORE') }}</span></p>
            <p class="text-gray-400">{{ $siteSettings['footer_text'] ?? 'Marketplace Akun Premium Terpercaya' }}</p>
            <p class="text-sm text-gray-500">Copyright © {{ date('Y') }} - All rights reserved</p>
        </div>
    </footer>

    <script>
        // Smooth entrance animation
        gsap.from(".gamer-card", { 
            opacity: 0, 
            y: 30, 
            duration: 0.8, 
            stagger: 0.1,
            ease: "power3.out"
        });
    </script>
</body>
</html>
