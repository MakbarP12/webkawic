<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* Dynamic CSS Variables from Admin Settings */
        {!! $siteCssVars ?? '' !!}

        body { font-family: 'Inter', sans-serif; background: var(--bg-color, #0f1117); color: var(--text-color, #e0e0e0); }
        .sidebar { background: linear-gradient(180deg, #151823 0%, var(--bg-color, #0f1117) 100%); border-right: 1px solid color-mix(in srgb, var(--primary-color, #6366f1) 15%, transparent); }
        .sidebar-link { transition: all 0.2s ease; border-left: 3px solid transparent; }
        .sidebar-link:hover, .sidebar-link.active { background: color-mix(in srgb, var(--primary-color, #6366f1) 10%, transparent); border-left-color: var(--primary-color, #6366f1); color: var(--primary-color, #a5b4fc); }
        .stat-card { background: linear-gradient(135deg, color-mix(in srgb, var(--primary-color, #6366f1) 8%, transparent) 0%, color-mix(in srgb, var(--secondary-color, #8b5cf6) 5%, transparent) 100%); border: 1px solid color-mix(in srgb, var(--primary-color, #6366f1) 15%, transparent); transition: all 0.3s ease; }
        .stat-card:hover { border-color: color-mix(in srgb, var(--primary-color, #6366f1) 40%, transparent); transform: translateY(-2px); box-shadow: 0 8px 25px color-mix(in srgb, var(--primary-color, #6366f1) 15%, transparent); }
        .admin-card { background: rgba(21, 24, 35, 0.8); border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 1rem; }
        .admin-table th { background: color-mix(in srgb, var(--primary-color, #6366f1) 8%, transparent); color: var(--primary-color, #a5b4fc); font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; }
        .admin-table td { border-bottom: 1px solid rgba(255, 255, 255, 0.04); }
        .admin-table tr:hover td { background: color-mix(in srgb, var(--primary-color, #6366f1) 4%, transparent); }
        .btn-primary-glow { background: linear-gradient(135deg, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6)); box-shadow: 0 4px 15px color-mix(in srgb, var(--primary-color, #6366f1) 30%, transparent); transition: all 0.3s ease; }
        .btn-primary-glow:hover { transform: translateY(-1px); box-shadow: 0 6px 20px color-mix(in srgb, var(--primary-color, #6366f1) 50%, transparent); }
        .admin-input { background: rgba(255, 255, 255, 0.04) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; color: var(--text-color, #e0e0e0) !important; transition: all 0.3s ease; }
        .admin-input:focus { border-color: var(--primary-color, #6366f1) !important; box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary-color, #6366f1) 10%, transparent) !important; outline: none !important; }
        .admin-input::placeholder { color: #6b7280 !important; }

        /* Dynamic utility classes for child views */
        .text-dynamic { color: var(--primary-color, #6366f1); }
        .text-dynamic-secondary { color: var(--secondary-color, #8b5cf6); }
        a.text-dynamic:hover, .hover\:text-dynamic:hover { color: var(--secondary-color, #8b5cf6); }
        .bg-dynamic-5 { background: color-mix(in srgb, var(--primary-color, #6366f1) 5%, transparent); }
        .bg-dynamic-10 { background: color-mix(in srgb, var(--primary-color, #6366f1) 10%, transparent); }
        .bg-dynamic-15 { background: color-mix(in srgb, var(--primary-color, #6366f1) 15%, transparent); }
        .bg-dynamic-20 { background: color-mix(in srgb, var(--primary-color, #6366f1) 20%, transparent); }
        .bg-dynamic-secondary-10 { background: color-mix(in srgb, var(--secondary-color, #8b5cf6) 10%, transparent); }
        .bg-dynamic-secondary-20 { background: color-mix(in srgb, var(--secondary-color, #8b5cf6) 20%, transparent); }
        .border-dynamic-20 { border-color: color-mix(in srgb, var(--primary-color, #6366f1) 20%, transparent); }
        .border-dynamic-25 { border-color: color-mix(in srgb, var(--primary-color, #6366f1) 25%, transparent); }
        .border-dynamic-30 { border-color: color-mix(in srgb, var(--primary-color, #6366f1) 30%, transparent); }
        .hover\:bg-dynamic-10:hover { background: color-mix(in srgb, var(--primary-color, #6366f1) 10%, transparent); }
        .hover\:bg-dynamic-30:hover { background: color-mix(in srgb, var(--secondary-color, #8b5cf6) 30%, transparent); }
        .hover\:border-dynamic-30:hover { border-color: color-mix(in srgb, var(--primary-color, #6366f1) 30%, transparent); }
        .hover\:border-dynamic-50:hover { border-color: color-mix(in srgb, var(--primary-color, #6366f1) 50%, transparent); }
        .group:hover .group-hover\:text-dynamic { color: var(--primary-color, #6366f1); }
        .gradient-dynamic { background: linear-gradient(to right, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6)); }
        .gradient-dynamic-br { background: linear-gradient(to bottom right, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6)); }

        /* Mobile sidebar */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 39; }
        .sidebar-overlay.active { display: block; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; z-index: 40; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0 !important; }
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <!-- Mobile Header -->
        <div class="md:hidden fixed top-0 left-0 right-0 z-30 bg-[#151823] border-b border-white/5 flex items-center px-4 py-3">
            <button onclick="toggleSidebar()" class="text-gray-400 hover:text-white mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <span class="text-lg font-bold text-white">Admin Panel</span>
        </div>

        <!-- Sidebar -->
        <aside class="sidebar w-64 fixed h-full z-40 flex flex-col" id="adminSidebar">
            <div class="p-6 border-b border-white/5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl gradient-dynamic-br flex items-center justify-center font-black text-white text-sm">GS</div>
                    <div>
                        <span class="text-lg font-bold text-white">Admin</span>
                        <span class="text-xs text-gray-500 block">Panel</span>
                    </div>
                </a>
            </div>
            <nav class="flex-1 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.categories.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.categories.*') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    Kategori
                </a>
                <a href="{{ route('admin.products.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.products.*') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Produk
                </a>
                <a href="{{ route('admin.transactions.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.transactions.*') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Transaksi
                </a>

                <div class="px-6 pt-4 pb-2"><span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Fitur</span></div>

                <a href="{{ route('admin.vouchers.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.vouchers.*') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    Voucher
                </a>
                <a href="{{ route('admin.reports.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.reports.*') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Laporan
                </a>
                <a href="{{ route('admin.whatsapp.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.whatsapp.*') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    WhatsApp
                </a>
                <a href="{{ route('admin.chats.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.chats.*') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                    Live Chat
                </a>

                <div class="px-6 pt-4 pb-2"><span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Tampilan</span></div>

                <a href="{{ route('admin.banners.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.banners.*') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Banner
                </a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.settings.*') ? 'active' : 'text-gray-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pengaturan
                </a>

                <div class="border-t border-white/5 mt-4 pt-4">
                    <a href="{{ route('home') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm text-gray-400" target="_blank">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Lihat Website
                    </a>
                </div>
            </nav>
            <div class="p-4 border-t border-white/5">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full gradient-dynamic-br flex items-center justify-center text-white text-xs font-bold">
                        {{ auth()->user()->initials() }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">Admin</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-400 transition" title="Logout">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-0 md:ml-64 main-content">
            <div class="p-4 md:p-8 pt-16 md:pt-8">
                @if (session('success'))
                    <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center gap-3" data-aos="fade-down">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 flex items-center gap-3" data-aos="fade-down">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 600, easing: 'ease-out-cubic', once: true, offset: 50 });

        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        // Close sidebar on nav link click (mobile)
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    toggleSidebar();
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
