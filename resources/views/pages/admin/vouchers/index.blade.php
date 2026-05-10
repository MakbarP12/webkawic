@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Kelola Voucher</h1>
            <p class="text-gray-400 text-sm mt-1">Buat dan kelola voucher diskon & saldo</p>
        </div>
        <div class="flex gap-3">
            <button onclick="document.getElementById('batchModal').showModal()" class="btn btn-sm bg-purple-600/20 border-purple-500/30 text-purple-300 hover:bg-purple-600/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Generate Batch
            </button>
            <a href="{{ route('admin.vouchers.create') }}" class="btn btn-sm btn-primary-glow text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Voucher
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Total Voucher</p>
            <p class="text-2xl font-bold text-white mt-1">{{ $vouchers->total() }}</p>
        </div>
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Aktif</p>
            <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $vouchers->where('is_active', true)->count() }}</p>
        </div>
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Kadaluarsa</p>
            <p class="text-2xl font-bold text-red-400 mt-1">{{ $vouchers->filter(fn($v) => $v->valid_until && $v->valid_until < now())->count() }}</p>
        </div>
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Total Penggunaan</p>
            <p class="text-2xl font-bold text-indigo-400 mt-1">{{ $vouchers->sum('usage_count') }}</p>
        </div>
    </div>

    <!-- Table -->
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Tipe</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                        <th class="px-4 py-3 text-center">Penggunaan</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-left">Berlaku</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $voucher)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="font-mono font-bold text-indigo-300">{{ $voucher->code }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="badge badge-sm {{ $voucher->type === 'balance' ? 'badge-info' : ($voucher->type === 'discount_percent' ? 'badge-warning' : 'badge-accent') }}">
                                    {{ $voucher->type_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-medium">
                                @if($voucher->type === 'discount_percent')
                                    {{ $voucher->amount }}%
                                @else
                                    Rp {{ number_format($voucher->amount, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="text-sm">{{ $voucher->usages_count ?? $voucher->usage_count }} / {{ $voucher->max_usage }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($voucher->isValid())
                                    <span class="badge badge-sm badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-sm badge-error">{{ $voucher->status_label }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-400">
                                @if($voucher->valid_until)
                                    s/d {{ $voucher->valid_until->format('d M Y') }}
                                @else
                                    Selamanya
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="btn btn-xs btn-ghost text-indigo-400 hover:text-indigo-300">Edit</a>
                                    <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}" onsubmit="return confirm('Hapus voucher ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-ghost text-red-400 hover:text-red-300">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada voucher.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">
            {{ $vouchers->links() }}
        </div>
    </div>
</div>

<!-- Batch Generate Modal -->
<dialog id="batchModal" class="modal">
    <div class="modal-box bg-[#151823] border border-white/10">
        <h3 class="font-bold text-lg text-white mb-4">Generate Batch Voucher</h3>
        <form method="POST" action="{{ route('admin.vouchers.generate-batch') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-400 mb-1 block">Prefix</label>
                    <input type="text" name="prefix" class="admin-input input input-sm w-full" placeholder="PROMO" required>
                </div>
                <div>
                    <label class="text-sm text-gray-400 mb-1 block">Jumlah</label>
                    <input type="number" name="quantity" class="admin-input input input-sm w-full" value="10" min="1" max="100" required>
                </div>
            </div>
            <div>
                <label class="text-sm text-gray-400 mb-1 block">Tipe</label>
                <select name="type" class="admin-input select select-sm w-full">
                    <option value="discount_fixed">Diskon Nominal</option>
                    <option value="discount_percent">Diskon Persen</option>
                    <option value="balance">Saldo</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-400 mb-1 block">Nominal/Persen</label>
                    <input type="number" name="amount" class="admin-input input input-sm w-full" required>
                </div>
                <div>
                    <label class="text-sm text-gray-400 mb-1 block">Max Usage (per code)</label>
                    <input type="number" name="max_usage" class="admin-input input input-sm w-full" value="1" min="1" required>
                </div>
            </div>
            <div>
                <label class="text-sm text-gray-400 mb-1 block">Berlaku Sampai</label>
                <input type="date" name="valid_until" class="admin-input input input-sm w-full">
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <form method="dialog"><button class="btn btn-sm btn-ghost">Batal</button></form>
                <button type="submit" class="btn btn-sm btn-primary-glow text-white">Generate</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>close</button></form>
</dialog>
@endsection
