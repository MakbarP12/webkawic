@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">WhatsApp Notifikasi</h1>
            <p class="text-gray-400 text-sm mt-1">Log & kirim pesan WhatsApp</p>
        </div>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('admin.whatsapp.test') }}">
                @csrf
                <button class="btn btn-sm bg-emerald-600/20 border-emerald-500/30 text-emerald-300 hover:bg-emerald-600/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Test Koneksi
                </button>
            </form>
            <button onclick="document.getElementById('sendModal').showModal()" class="btn btn-sm btn-primary-glow text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                Kirim Pesan
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Total Pesan</p>
            <p class="text-2xl font-bold text-white">{{ number_format($stats['total']) }}</p>
        </div>
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Terkirim</p>
            <p class="text-2xl font-bold text-emerald-400">{{ number_format($stats['sent']) }}</p>
        </div>
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Gagal</p>
            <p class="text-2xl font-bold text-red-400">{{ number_format($stats['failed']) }}</p>
        </div>
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Hari Ini</p>
            <p class="text-2xl font-bold text-indigo-400">{{ number_format($stats['today']) }}</p>
        </div>
    </div>

    <!-- Config Info -->
    <div class="admin-card p-4 flex items-center gap-4">
        <div class="flex-1 flex gap-6 text-sm">
            <span class="text-gray-400">Provider: <strong class="text-white">{{ config('services.whatsapp.provider', 'fonnte') }}</strong></span>
            <span class="text-gray-400">Status:
                @if(config('services.whatsapp.enabled'))
                    <strong class="text-emerald-400">Aktif</strong>
                @else
                    <strong class="text-red-400">Nonaktif</strong>
                @endif
            </span>
            <span class="text-gray-400">Admin Phone: <strong class="text-white">{{ config('services.whatsapp.admin_phone') ?: '-' }}</strong></span>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left">No. HP</th>
                        <th class="px-4 py-3 text-left">Pesan</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-left">Provider</th>
                        <th class="px-4 py-3 text-left">Referensi</th>
                        <th class="px-4 py-3 text-left">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="px-4 py-3 font-mono text-sm">{{ $log->phone }}</td>
                            <td class="px-4 py-3 text-sm text-gray-300 max-w-xs truncate">{{ \Illuminate\Support\Str::limit($log->message, 80) }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="badge badge-sm {{ $log->status === 'sent' ? 'badge-success' : ($log->status === 'pending' ? 'badge-warning' : 'badge-error') }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-400">{{ $log->provider }}</td>
                            <td class="px-4 py-3 text-sm text-gray-400">{{ $log->reference_type ?: '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-400">{{ $log->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada log WhatsApp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $logs->links() }}
        </div>
    </div>
</div>

<!-- Send Message Modal -->
<dialog id="sendModal" class="modal">
    <div class="modal-box bg-[#151823] border border-white/10">
        <h3 class="font-bold text-lg text-white mb-4">Kirim Pesan WhatsApp</h3>
        <form method="POST" action="{{ route('admin.whatsapp.send') }}" class="space-y-4">
            @csrf
            <div>
                <label class="text-sm text-gray-400 mb-1 block">No. HP (format: 628xxx)</label>
                <input type="text" name="phone" class="admin-input input w-full" placeholder="628123456789" required>
            </div>
            <div>
                <label class="text-sm text-gray-400 mb-1 block">Pesan</label>
                <textarea name="message" rows="4" class="admin-input textarea w-full" required placeholder="Tulis pesan..."></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <form method="dialog"><button class="btn btn-sm btn-ghost">Batal</button></form>
                <button type="submit" class="btn btn-sm btn-primary-glow text-white">Kirim</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog>
@endsection
