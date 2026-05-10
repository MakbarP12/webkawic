{{-- Unified Navbar Partial --}}
{{-- Usage: @include('partials.navbar', ['showSearch' => true, 'activePage' => 'home']) --}}

@php
    $activePage = $activePage ?? '';
    $showSearch = $showSearch ?? false;
@endphp

<div class="navbar bg-base-100/80 backdrop-blur-md sticky top-0 z-50 border-b border-white/10 px-4 lg:px-8">
    {{-- Logo --}}
    <div class="flex-1 min-w-0">
        @if(!empty($siteSettings['app_logo']))
            <a href="{{ route('home') }}" class="flex items-center shrink-0">
                <img src="{{ asset('storage/' . $siteSettings['app_logo']) }}" alt="{{ $siteSettings['app_name'] ?? 'Store' }}" class="h-8 lg:h-10">
            </a>
        @else
            <a href="{{ route('home') }}" class="text-xl lg:text-2xl font-black tracking-tighter italic shrink-0" style="color: var(--primary-color, #d4af37)">
                {{ strtoupper(explode(' ', $siteSettings['app_name'] ?? 'PEBLET PAY')[0] ?? 'PEBLET') }}<span style="color: var(--text-color, #f5f5f5)">{{ strtoupper(explode(' ', $siteSettings['app_name'] ?? 'PEBLET PAY')[1] ?? 'PAY') }}</span>
            </a>
        @endif
    </div>

    {{-- Desktop Search (only on homepage) --}}
    @if($showSearch)
    <div class="flex-1 max-w-xl mx-4 hidden md:block">
        <form action="{{ route('home') }}" method="GET" class="relative">
            <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}"
                class="w-full bg-gray-800/50 border border-gray-700 hover:border-gray-500 transition-colors rounded-full py-2 px-4 text-sm focus:outline-none focus:border-(--primary-color)">
            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </form>
    </div>
    @endif

    {{-- Desktop Menu --}}
    <div class="hidden md:flex items-center gap-1">
        @auth
            <a href="{{ route('home') }}" class="btn btn-ghost btn-sm {{ $activePage === 'home' ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white' }}">Beranda</a>
            <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm {{ $activePage === 'dashboard' ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white' }}">Dashboard</a>
            <a href="{{ route('orders') }}" class="btn btn-ghost btn-sm {{ $activePage === 'orders' ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white' }}">Pesanan</a>
            <a href="{{ route('profile') }}" class="btn btn-ghost btn-sm {{ $activePage === 'profile' ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white' }}">Profil</a>
            <a href="{{ route('chat.index') }}" class="btn btn-ghost btn-sm {{ $activePage === 'chat' ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white' }} relative">
                Chat
                @if(($unreadChats ?? 0) > 0)
                    <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">{{ $unreadChats }}</span>
                @endif
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm text-gray-300 hover:text-white">Logout</button>
            </form>
        @else
            <a href="{{ route('home') }}" class="btn btn-ghost btn-sm {{ $activePage === 'home' ? 'text-white bg-white/10' : 'text-gray-300 hover:text-white' }}">Home</a>
            @if($showSearch)
                <a href="#produk" class="btn btn-ghost btn-sm text-gray-300 hover:text-white">Produk</a>
            @endif
            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm text-gray-300 hover:text-white">Login</a>
            <a href="{{ route('register') }}" class="btn btn-sm border-none text-white px-6 rounded-full" style="background: var(--primary-color, #d4af37)">Daftar</a>
        @endauth
    </div>

    {{-- Mobile Hamburger --}}
    <div class="dropdown dropdown-end md:hidden">
        <label tabindex="0" class="btn btn-ghost btn-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </label>
        <ul tabindex="0" class="dropdown-content z-50 menu p-3 shadow-xl bg-gray-900 border border-white/10 rounded-xl w-52 mt-2 space-y-1">
            @auth
                <li><a href="{{ route('home') }}" class="{{ $activePage === 'home' ? 'font-semibold' : 'text-gray-300' }}" @if($activePage === 'home') style="color: var(--primary-color)" @endif>Beranda</a></li>
                <li><a href="{{ route('dashboard') }}" class="{{ $activePage === 'dashboard' ? 'font-semibold' : 'text-gray-300' }}" @if($activePage === 'dashboard') style="color: var(--primary-color)" @endif>Dashboard</a></li>
                <li><a href="{{ route('orders') }}" class="{{ $activePage === 'orders' ? 'font-semibold' : 'text-gray-300' }}" @if($activePage === 'orders') style="color: var(--primary-color)" @endif>Pesanan</a></li>
                <li><a href="{{ route('profile') }}" class="{{ $activePage === 'profile' ? 'font-semibold' : 'text-gray-300' }}" @if($activePage === 'profile') style="color: var(--primary-color)" @endif>Profil</a></li>
                <li>
                    <a href="{{ route('chat.index') }}" class="{{ $activePage === 'chat' ? 'font-semibold' : 'text-gray-300' }} flex justify-between" @if($activePage === 'chat') style="color: var(--primary-color)" @endif>
                        Chat
                        @if(($unreadChats ?? 0) > 0)
                            <span class="badge badge-sm badge-error">{{ $unreadChats }}</span>
                        @endif
                    </a>
                </li>
                <li class="border-t border-white/10 mt-1 pt-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-300 w-full text-left">Logout</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('home') }}" class="{{ $activePage === 'home' ? 'font-semibold' : 'text-gray-300' }}" @if($activePage === 'home') style="color: var(--primary-color)" @endif>Home</a></li>
                @if($showSearch)
                    <li><a href="#produk" class="text-gray-300">Produk</a></li>
                @endif
                <li><a href="{{ route('login') }}" class="text-gray-300">Login</a></li>
                <li><a href="{{ route('register') }}" class="font-semibold" style="color: var(--primary-color)">Daftar</a></li>
            @endauth
        </ul>
    </div>
</div>

{{-- Mobile Search Bar (only on homepage) --}}
@if($showSearch)
<div class="md:hidden px-4 py-3 bg-base-100/80 border-b border-white/5">
    <form action="{{ route('home') }}" method="GET" class="relative">
        <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}"
            class="w-full bg-gray-800/50 border border-gray-700 rounded-full py-2.5 px-4 text-sm focus:outline-none focus:border-(--primary-color)">
        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </button>
    </form>
</div>
@endif
