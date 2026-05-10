<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Premium Account Marketplace</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS + DaisyUI -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --neon-cyan: #00f3ff;
            --neon-purple: #bf00ff;
            --neon-pink: #ff00e5;
            --dark-bg: #0a0e27;
            --darker-bg: #050816;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            background: var(--darker-bg);
            color: #e0e0e0;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .title-font {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: 
                radial-gradient(ellipse at top, rgba(191, 0, 255, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at bottom, rgba(0, 243, 255, 0.1) 0%, transparent 50%),
                linear-gradient(180deg, #050816 0%, #0a0e27 100%);
        }

        .grid-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-image: 
                linear-gradient(rgba(0, 243, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 243, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translateY(0); }
            100% { transform: translateY(50px); }
        }

        /* Neon Glow Effects */
        .neon-border {
            border: 2px solid transparent;
            background: linear-gradient(var(--dark-bg), var(--dark-bg)) padding-box,
                        linear-gradient(135deg, var(--neon-cyan), var(--neon-purple)) border-box;
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.3);
        }

        .neon-glow {
            box-shadow: 
                0 0 10px rgba(0, 243, 255, 0.4),
                0 0 20px rgba(0, 243, 255, 0.2),
                0 0 30px rgba(191, 0, 255, 0.1);
        }

        .neon-text {
            text-shadow: 
                0 0 10px rgba(0, 243, 255, 0.8),
                0 0 20px rgba(0, 243, 255, 0.4),
                0 0 30px rgba(191, 0, 255, 0.3);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--darker-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--neon-cyan), var(--neon-purple));
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, var(--neon-purple), var(--neon-pink));
        }

        /* Card Hover Effects */
        .card-glow {
            transition: all 0.3s ease;
            position: relative;
        }

        .card-glow::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: inherit;
            background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple), var(--neon-pink));
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .card-glow:hover::before {
            opacity: 0.3;
        }

        .card-glow:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 
                0 10px 40px rgba(0, 243, 255, 0.3),
                0 0 80px rgba(191, 0, 255, 0.2);
        }

        /* Button Styles */
        .btn-neon {
            background: linear-gradient(135deg, var(--neon-cyan), var(--neon-purple));
            border: none;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-neon::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-neon:hover::before {
            left: 100%;
        }

        .btn-neon:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(0, 243, 255, 0.6);
        }

        /* Pulse Animation */
        @keyframes pulse-neon {
            0%, 100% {
                box-shadow: 0 0 10px rgba(0, 243, 255, 0.4);
            }
            50% {
                box-shadow: 0 0 20px rgba(0, 243, 255, 0.8);
            }
        }

        .pulse-animation {
            animation: pulse-neon 2s ease-in-out infinite;
        }

        /* Loading Animation */
        .loading-cyber {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(0, 243, 255, 0.3);
            border-top-color: var(--neon-cyan);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    @stack('styles')
    @livewireStyles
</head>
<body>
    <div class="animated-bg"></div>
    <div class="grid-overlay"></div>

    <!-- Navigation -->
    <nav class="navbar bg-base-100/30 backdrop-blur-xl sticky top-0 z-50 border-b border-cyan-500/20">
        <div class="container mx-auto">
            <div class="flex-1">
                <a href="/" class="btn btn-ghost normal-case text-2xl title-font neon-text">
                    <span class="text-cyan-400">CYBER</span><span class="text-purple-400">MARKET</span>
                </a>
            </div>
            <div class="flex-none gap-2">
                @auth
                    <div class="dropdown dropdown-end">
                        <label tabindex="0" class="btn btn-ghost btn-circle avatar">
                            <div class="w-10 rounded-full ring ring-cyan-400 ring-offset-base-100 ring-offset-2">
                                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" alt="{{ auth()->user()->name }}" />
                            </div>
                        </label>
                        <ul tabindex="0" class="mt-3 p-2 shadow menu menu-compact dropdown-content bg-base-100 rounded-box w-52 neon-border">
                            <li><a href="{{ route('dashboard') }}" class="font-medium">Dashboard</a></li>
                            <li><a href="{{ route('orders') }}" class="font-medium">My Orders</a></li>
                            @if(auth()->user()->role === 'admin')
                                <li><a href="{{ route('admin.dashboard') }}" class="font-medium text-cyan-400">Admin Panel</a></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="font-medium text-red-400">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost font-semibold">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-neon">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer footer-center p-10 bg-base-100/30 backdrop-blur-xl text-base-content border-t border-cyan-500/20">
        <div>
            <div class="grid grid-flow-col gap-4">
                <a class="link link-hover text-cyan-400">About</a> 
                <a class="link link-hover text-cyan-400">Contact</a> 
                <a class="link link-hover text-cyan-400">Terms</a> 
                <a class="link link-hover text-cyan-400">Privacy</a>
            </div> 
            <div>
                <p class="font-semibold title-font">Copyright © 2024 - CyberMarket</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 100
        });
    </script>

    @stack('scripts')
    @livewireScripts
    
    <!-- Responsive & Zoom Handler -->
    <script src="{{ asset('js/responsive.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</body>
</html>