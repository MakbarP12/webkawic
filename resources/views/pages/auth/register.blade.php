<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
    @if(!empty($siteSettings['app_favicon']))<link rel="icon" href="{{ asset('storage/' . $siteSettings['app_favicon']) }}">@endif
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        {!! $siteCssVars ?? '' !!}

        body {
            background-color: var(--bg-color, #0b0e14);
            color: var(--text-color, #f5f5f5);
            min-height: 100vh;
        }
        .auth-card {
            background: var(--card-bg, rgba(255, 255, 255, 0.03));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .auth-card:hover {
            border-color: color-mix(in srgb, var(--primary-color, #d4af37) 30%, transparent);
        }
        .text-dynamic { color: var(--primary-color, #d4af37); }
        .bg-dynamic { background: var(--primary-color, #d4af37); }
        .btn-dynamic {
            background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f));
            border: none;
            color: #fff;
        }
        .btn-dynamic:hover { filter: brightness(1.15); }
        .input-glow:focus {
            box-shadow: 0 0 20px color-mix(in srgb, var(--primary-color, #d4af37) 25%, transparent);
            border-color: var(--primary-color, #d4af37) !important;
        }
        .divider-dynamic::before, .divider-dynamic::after {
            background: color-mix(in srgb, var(--primary-color, #d4af37) 20%, transparent);
        }
        .glow-orb-1 { background: var(--primary-color, #d4af37); }
        .glow-orb-2 { background: var(--secondary-color, #8c6b1f); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <!-- Background Glow Orbs -->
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

        <!-- Register Card -->
        <div class="auth-card rounded-2xl p-6 md:p-8 shadow-2xl transition-all duration-300">
            <!-- Header -->
            <div class="mb-6 text-center">
                <div class="w-14 h-14 rounded-xl mx-auto mb-4 flex items-center justify-center" style="background: color-mix(in srgb, var(--primary-color, #d4af37) 15%, transparent);">
                    <svg class="w-7 h-7 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <h2 class="text-xl md:text-2xl font-bold text-white mb-1">Buat Akun Baru</h2>
                <p class="text-gray-400 text-sm">Bergabung dan mulai belanja akun game favorit Anda.</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 rounded-xl p-3 text-sm" style="background: color-mix(in srgb, var(--primary-color, #d4af37) 10%, transparent); border: 1px solid color-mix(in srgb, var(--primary-color, #d4af37) 25%, transparent);">
                    <div class="flex items-center gap-2 text-dynamic">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                </div>
            @endif

            <!-- Errors -->
            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-500/10 border border-red-500/25 p-3 text-sm">
                    <div class="flex items-center gap-2 text-red-400">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div class="form-control">
                    <label class="label pb-1">
                        <span class="label-text text-gray-300 font-medium text-sm">Nama Lengkap</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkap Anda"
                            class="input input-bordered w-full bg-white/5 border-white/10 text-white placeholder-gray-500 input-glow focus:outline-none transition-all pl-10"
                            required
                            autofocus
                            autocomplete="name"
                        />
                    </div>
                    @error('name')
                        <label class="label py-1"><span class="label-text-alt text-error text-xs">{{ $message }}</span></label>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="form-control">
                    <label class="label pb-1">
                        <span class="label-text text-gray-300 font-medium text-sm">Alamat Email</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="email@example.com"
                            class="input input-bordered w-full bg-white/5 border-white/10 text-white placeholder-gray-500 input-glow focus:outline-none transition-all pl-10"
                            required
                            autocomplete="email"
                        />
                    </div>
                    @error('email')
                        <label class="label py-1"><span class="label-text-alt text-error text-xs">{{ $message }}</span></label>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-control">
                    <label class="label pb-1">
                        <span class="label-text text-gray-300 font-medium text-sm">Kata Sandi</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input
                            type="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            class="input input-bordered w-full bg-white/5 border-white/10 text-white placeholder-gray-500 input-glow focus:outline-none transition-all pl-10"
                            required
                            autocomplete="new-password"
                        />
                    </div>
                    @error('password')
                        <label class="label py-1"><span class="label-text-alt text-error text-xs">{{ $message }}</span></label>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-control">
                    <label class="label pb-1">
                        <span class="label-text text-gray-300 font-medium text-sm">Konfirmasi Kata Sandi</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                        <input
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi Anda"
                            class="input input-bordered w-full bg-white/5 border-white/10 text-white placeholder-gray-500 input-glow focus:outline-none transition-all pl-10"
                            required
                            autocomplete="new-password"
                        />
                    </div>
                    @error('password_confirmation')
                        <label class="label py-1"><span class="label-text-alt text-error text-xs">{{ $message }}</span></label>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-dynamic w-full font-bold text-base shadow-lg transition-all mt-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Buat Akun
                </button>
            </form>

            <!-- Login Link -->
            <div class="divider divider-dynamic text-gray-500 text-xs my-5">ATAU</div>
            <div class="text-center">
                <p class="text-gray-400 text-sm">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-dynamic font-semibold hover:brightness-125 transition">
                        Masuk sekarang
                    </a>
                </p>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-gray-400 hover:text-dynamic text-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>
