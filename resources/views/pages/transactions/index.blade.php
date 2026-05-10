<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya | {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        /* Dynamic CSS Variables from Admin Panel */
        {!! $siteCssVars ?? '' !!}
        
        body { background-color: var(--bg-color, #0b0e14); }
        .gamer-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .gamer-card:hover {
            border-color: color-mix(in srgb, var(--primary-color, #6366f1) 50%, transparent);
            box-shadow: 0 0 20px color-mix(in srgb, var(--primary-color, #6366f1) 15%, transparent);
        }
        .text-dynamic { color: var(--primary-color, #6366f1); }
        a.text-dynamic:hover { color: var(--secondary-color, #8b5cf6); }
        .hover-row:hover { background: color-mix(in srgb, var(--primary-color, #6366f1) 5%, transparent); }
    </style>
</head>
<body class="min-h-screen text-gray-200">

    @include('partials.navbar', ['activePage' => 'orders'])

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <!-- Header -->
        <div class="mb-12" data-aos="fade-up">
            <h1 class="text-5xl font-extrabold mb-2 bg-clip-text text-transparent" style="background-image: linear-gradient(to right, var(--primary-color, #6366f1), var(--secondary-color, #8b5cf6));">
                Pesanan Saya
            </h1>
            <p class="text-gray-400">Kelola semua pesanan Anda di sini.</p>
        </div>

        <!-- Orders List -->
        <div class="gamer-card rounded-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="100">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-white/10 bg-white/5">
                            <th class="px-6 py-4 text-left text-gray-400 font-semibold text-sm">Kode</th>
                            <th class="px-6 py-4 text-left text-gray-400 font-semibold text-sm">Produk</th>
                            <th class="px-6 py-4 text-left text-gray-400 font-semibold text-sm">Total</th>
                            <th class="px-6 py-4 text-left text-gray-400 font-semibold text-sm">Status</th>
                            <th class="px-6 py-4 text-left text-gray-400 font-semibold text-sm">Tanggal</th>
                            <th class="px-6 py-4 text-left text-gray-400 font-semibold text-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr class="border-b border-white/5 hover-row transition">
                            <td class="px-6 py-4 font-mono text-sm text-dynamic">{{ $transaction->transaction_code ?? '#'.$transaction->id }}</td>
                            <td class="px-6 py-4">{{ $transaction->product?->title ?? 'N/A' }}</td>
                            <td class="px-6 py-4 font-semibold text-white">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="badge {{ $transaction->status_badge ?? '' }} font-semibold">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-sm">{{ $transaction->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('transaction.show', $transaction->id) }}" class="btn btn-sm btn-ghost text-dynamic">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                Belum ada pesanan. <a href="{{ route('home') }}" class="text-dynamic underline">Berbelanja sekarang</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($transactions->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="border-t border-white/10 mt-20 py-8 px-4">
        <div class="container mx-auto text-center">
            <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} {{ $siteSettings['app_name'] ?? config('app.name', 'GamerStore') }} - {{ $siteSettings['footer_text'] ?? 'Marketplace Akun Terpercaya' }}</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 600, once: true });</script>
</body>
</html>
