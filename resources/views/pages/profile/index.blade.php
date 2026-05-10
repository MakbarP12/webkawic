<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Saya - {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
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
            box-shadow: 0 0 20px color-mix(in srgb, var(--primary-color, #d4af37) 20%, transparent);
        }
        .text-dynamic { color: var(--primary-color, #d4af37); }
        .btn-dynamic {
            background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f));
            border: none;
            color: #fff;
        }
        .btn-dynamic:hover { filter: brightness(1.15); }
        .nav-active { color: var(--primary-color, #d4af37) !important; font-weight: 600; }
        .profile-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 0.75rem;
            padding: 0.65rem 1rem;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        .profile-input:focus {
            outline: none;
            border-color: var(--primary-color, #d4af37);
            box-shadow: 0 0 0 2px color-mix(in srgb, var(--primary-color, #d4af37) 20%, transparent);
        }
        .profile-input::placeholder { color: rgba(255,255,255,0.3); }
        .btn-save {
            background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f));
            color: #fff;
            font-weight: 700;
            border: none;
            border-radius: 0.75rem;
            padding: 0.65rem 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-save:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px color-mix(in srgb, var(--primary-color, #d4af37) 40%, transparent);
        }
    </style>
</head>
<body class="min-h-screen">

    @include('partials.navbar', ['activePage' => 'profile'])

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-6 md:py-12 max-w-5xl">

        <!-- Header -->
        <div class="mb-8" data-aos="fade-up">
            <h1 class="text-2xl md:text-4xl font-extrabold mb-2 bg-clip-text text-transparent" style="background-image: linear-gradient(to right, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f)); -webkit-background-clip: text;">
                Profil Saya
            </h1>
            <p class="text-gray-400 text-sm md:text-base">Kelola informasi akun dan lihat riwayat pembelian Anda.</p>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-5 py-4 rounded-xl mb-6" data-aos="fade-up">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-5 py-4 rounded-xl mb-6" data-aos="fade-up">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Profile Card -->
        <div class="gamer-card rounded-2xl p-5 md:p-8 mb-6" data-aos="fade-up" data-aos-delay="50">
            <div class="flex flex-col md:flex-row md:items-center gap-4 md:gap-6">
                <!-- Avatar -->
                <div class="w-16 h-16 md:w-20 md:h-20 rounded-full flex items-center justify-center text-white font-black text-xl md:text-2xl flex-shrink-0" style="background: linear-gradient(135deg, var(--primary-color, #d4af37), var(--secondary-color, #8c6b1f));">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="flex-1">
                    <h2 class="text-xl md:text-2xl font-bold text-white">{{ $user->name }}</h2>
                    <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                    @if($user->phone)
                        <p class="text-gray-500 text-xs mt-1">{{ $user->phone }}</p>
                    @endif
                </div>
                <!-- Stats Mini -->
                <div class="flex gap-4 md:gap-6">
                    <div class="text-center">
                        <p class="text-lg md:text-2xl font-black text-white">{{ $stats['total_orders'] ?? 0 }}</p>
                        <p class="text-gray-500 text-[10px] md:text-xs uppercase">Pesanan</p>
                    </div>
                    <div class="text-center">
                        <p class="text-lg md:text-2xl font-black text-green-400">{{ $stats['completed_orders'] ?? 0 }}</p>
                        <p class="text-gray-500 text-[10px] md:text-xs uppercase">Selesai</p>
                    </div>
                    <div class="text-center">
                        <p class="text-lg md:text-2xl font-black text-dynamic">Rp {{ number_format(($stats['total_spent'] ?? 0) / 1000, 0) }}K</p>
                        <p class="text-gray-500 text-[10px] md:text-xs uppercase">Belanja</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

            <!-- Edit Profile Form -->
            <div class="gamer-card rounded-2xl p-5 md:p-8" data-aos="fade-up" data-aos-delay="100">
                <h2 class="text-lg md:text-xl font-bold text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Informasi Profil
                </h2>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Username / Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required 
                            class="profile-input" placeholder="Masukkan nama Anda">
                        <p class="text-gray-600 text-xs mt-1">Nama ini akan ditampilkan di profil Anda</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required 
                            class="profile-input" placeholder="email@contoh.com">
                        <p class="text-gray-600 text-xs mt-1">Email digunakan untuk login dan notifikasi</p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-300 text-sm font-semibold mb-2">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
                            class="profile-input" placeholder="08xxxxxxxxxx">
                    </div>

                    <button type="submit" class="btn-save w-full md:w-auto">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- Change Password Form -->
            <div class="gamer-card rounded-2xl p-5 md:p-8" data-aos="fade-up" data-aos-delay="150">
                <h2 class="text-lg md:text-xl font-bold text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Ubah Password
                </h2>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Password Saat Ini</label>
                        <div class="relative">
                            <input type="password" name="current_password" required class="profile-input pr-10" 
                                placeholder="Masukkan password saat ini" id="current_password">
                            <button type="button" onclick="togglePassword('current_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Password Baru</label>
                        <div class="relative">
                            <input type="password" name="password" required class="profile-input pr-10" 
                                placeholder="Minimal 8 karakter" id="new_password">
                            <button type="button" onclick="togglePassword('new_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Konfirmasi Password Baru</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" required class="profile-input pr-10" 
                                placeholder="Ulangi password baru" id="confirm_password">
                            <button type="button" onclick="togglePassword('confirm_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-save w-full md:w-auto">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Ubah Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Purchase History -->
        <div class="gamer-card rounded-2xl p-4 md:p-8" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg md:text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-dynamic" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Riwayat Pembelian
                </h2>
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
                        <span class="text-white font-bold">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</span>
                        <span class="text-gray-500">{{ $trx->created_at->format('d M Y') }}</span>
                    </div>
                </a>
                @empty
                <div class="text-center py-12">
                    <svg class="w-10 h-10 mx-auto text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <p class="text-gray-500">Belum ada pesanan.</p>
                </div>
                @endforelse
            </div>

            <!-- Desktop: Table Layout -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="text-left py-3 px-3 text-gray-400 font-semibold text-xs uppercase">Kode</th>
                            <th class="text-left py-3 px-3 text-gray-400 font-semibold text-xs uppercase">Produk</th>
                            <th class="text-left py-3 px-3 text-gray-400 font-semibold text-xs uppercase">Total</th>
                            <th class="text-left py-3 px-3 text-gray-400 font-semibold text-xs uppercase">Status</th>
                            <th class="text-left py-3 px-3 text-gray-400 font-semibold text-xs uppercase">Pengiriman</th>
                            <th class="text-left py-3 px-3 text-gray-400 font-semibold text-xs uppercase">Tanggal</th>
                            <th class="text-center py-3 px-3 text-gray-400 font-semibold text-xs uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                        <tr class="border-b border-white/5 hover:bg-white/5 transition">
                            <td class="py-3 px-3 font-mono text-dynamic text-xs">{{ $trx->transaction_code }}</td>
                            <td class="py-3 px-3 text-white text-sm">{{ Str::limit($trx->product?->title ?? '-', 30) }}</td>
                            <td class="py-3 px-3 text-white font-semibold">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                            <td class="py-3 px-3">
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
                            <td class="py-3 px-3">
                                @if(in_array($trx->delivery_status, ['delivered', 'auto_delivered', 'completed', 'manual_delivered']))
                                    <span class="text-green-400 text-xs font-semibold">Terkirim</span>
                                @elseif(in_array($trx->delivery_status, ['processing', 'manual_processing']))
                                    <span class="text-yellow-400 text-xs font-semibold">Proses</span>
                                @else
                                    <span class="text-gray-500 text-xs">{{ ucfirst($trx->delivery_status ?? '-') }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-gray-400 text-xs">{{ $trx->created_at->format('d M Y') }}</td>
                            <td class="py-3 px-3 text-center">
                                <a href="{{ route('transaction.show', $trx) }}" class="text-dynamic hover:opacity-80 text-xs font-semibold">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-500">
                                <svg class="w-10 h-10 mx-auto text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                Belum ada pesanan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="mt-6 flex justify-center">
                    {{ $transactions->links() }}
                </div>
            @endif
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

        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
