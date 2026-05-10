<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Email - {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
    @if(!empty($siteSettings['app_favicon']))<link rel="icon" href="{{ asset('storage/' . $siteSettings['app_favicon']) }}">@endif
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        {!! $siteCssVars ?? '' !!}

        body { background-color: var(--bg-color, #0b0e14); color: var(--text-color, #f5f5f5); min-height: 100vh; }
        .auth-card { background: var(--card-bg, rgba(255, 255, 255, 0.03)); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.08); }
        .auth-card:hover { border-color: color-mix(in srgb, var(--primary-color, #d4af37) 30%, transparent); }
        .text-dynamic { color: var(--primary-color, #d4af37); }
        .btn-dynamic { background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f)); border: none; color: #fff; }
        .btn-dynamic:hover { filter: brightness(1.15); }
        .glow-orb-1 { background: var(--primary-color, #d4af37); }
        .glow-orb-2 { background: var(--secondary-color, #8c6b1f); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="fixed inset-0 overflow-hidden pointer-events-none opacity-15">
        <div class="absolute w-[500px] h-[500px] glow-orb-1 rounded-full blur-[120px] -top-48 -left-48 animate-pulse"></div>
        <div class="absolute w-[400px] h-[400px] glow-orb-2 rounded-full blur-[100px] -bottom-48 -right-48 animate-pulse" style="animation-delay: 1.5s;"></div>
    </div>

    <div class="w-full max-w-md relative z-10">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block">
                @if(!empty($siteSettings['app_logo']))
                    <img src="{{ asset('storage/' . $siteSettings['app_logo']) }}" alt="{{ $siteSettings['app_name'] ?? 'Store' }}" class="h-10 lg:h-12 mx-auto">
                @else
                    <h1 class="text-3xl lg:text-4xl font-black tracking-tighter italic">
                        <span class="text-dynamic">{{ strtoupper(explode(' ', $siteSettings['app_name'] ?? 'GAMER STORE')[0] ?? 'GAMER') }}</span><span class="text-white">{{ strtoupper(explode(' ', $siteSettings['app_name'] ?? 'GAMER STORE')[1] ?? 'STORE') }}</span>
                    </h1>
                @endif
            </a>
        </div>

        <!-- Verify Email Card -->
        <div class="auth-card rounded-2xl p-6 md:p-8 shadow-2xl transition-all duration-300">
            <div class="mb-6 text-center">
                <div class="w-14 h-14 rounded-xl mx-auto mb-4 flex items-center justify-center" style="background: color-mix(in srgb, var(--primary-color, #d4af37) 15%, transparent);">
                    <svg class="w-7 h-7 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
                    </svg>
                </div>
                <h2 class="text-xl md:text-2xl font-bold text-white mb-1">Verifikasi Email Anda</h2>
                <p class="text-gray-400 text-sm">Silakan verifikasi alamat email Anda dengan mengklik tautan yang baru saja kami kirimkan kepada Anda.</p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 rounded-xl p-3 text-sm" style="background: color-mix(in srgb, var(--primary-color, #d4af37) 10%, transparent); border: 1px solid color-mix(in srgb, var(--primary-color, #d4af37) 25%, transparent);">
                    <div class="flex items-center gap-2 text-dynamic">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Tautan verifikasi baru telah dikirim ke alamat email Anda.</span>
                    </div>
                </div>
            @endif

            <div class="space-y-3">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-dynamic w-full font-bold text-base shadow-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Kirim Ulang Email Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost w-full text-gray-400 hover:text-white border border-white/10 hover:border-white/20 transition-all">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-gray-400 hover:text-dynamic text-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>
