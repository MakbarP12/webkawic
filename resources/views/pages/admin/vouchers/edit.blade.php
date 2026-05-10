@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Edit Voucher</h1>
            <p class="text-gray-400 text-sm mt-1">{{ $voucher->code }}</p>
        </div>
        <a href="{{ route('admin.vouchers.index') }}" class="btn btn-sm btn-ghost text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="admin-card p-6">
        <form method="POST" action="{{ route('admin.vouchers.update', $voucher) }}" class="space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Kode Voucher</label>
                    <input type="text" name="code" value="{{ old('code', $voucher->code) }}" class="admin-input input w-full" required>
                    @error('code') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Tipe Voucher</label>
                    <select name="type" class="admin-input select w-full" required>
                        <option value="discount_fixed" {{ $voucher->type === 'discount_fixed' ? 'selected' : '' }}>Diskon Nominal (Rp)</option>
                        <option value="discount_percent" {{ $voucher->type === 'discount_percent' ? 'selected' : '' }}>Diskon Persen (%)</option>
                        <option value="balance" {{ $voucher->type === 'balance' ? 'selected' : '' }}>Saldo / Balance</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Nominal / Persen</label>
                    <input type="number" name="amount" value="{{ old('amount', $voucher->amount) }}" class="admin-input input w-full" required step="any">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Minimum Pembelian</label>
                    <input type="number" name="min_purchase" value="{{ old('min_purchase', $voucher->min_purchase) }}" class="admin-input input w-full" step="any">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Max Diskon</label>
                    <input type="number" name="max_discount" value="{{ old('max_discount', $voucher->max_discount) }}" class="admin-input input w-full" step="any">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Max Penggunaan</label>
                    <input type="number" name="max_usage" value="{{ old('max_usage', $voucher->max_usage) }}" class="admin-input input w-full" min="1" required>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Limit Per User</label>
                    <input type="number" name="per_user_limit" value="{{ old('per_user_limit', $voucher->per_user_limit) }}" class="admin-input input w-full" min="1" required>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Berlaku Dari</label>
                    <input type="datetime-local" name="valid_from" value="{{ old('valid_from', $voucher->valid_from?->format('Y-m-d\TH:i')) }}" class="admin-input input w-full">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Berlaku Sampai</label>
                    <input type="datetime-local" name="valid_until" value="{{ old('valid_until', $voucher->valid_until?->format('Y-m-d\TH:i')) }}" class="admin-input input w-full">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Deskripsi</label>
                    <input type="text" name="description" value="{{ old('description', $voucher->description) }}" class="admin-input input w-full">
                </div>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" value="1" class="checkbox checkbox-sm checkbox-primary" {{ $voucher->is_active ? 'checked' : '' }}>
                <label class="text-sm text-gray-300">Aktif</label>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.vouchers.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary-glow text-white">Update Voucher</button>
            </div>
        </form>
    </div>

    @if($voucher->usages->count())
    <div class="admin-card p-6">
        <h3 class="text-lg font-bold text-white mb-4">Riwayat Penggunaan ({{ $voucher->usages->count() }})</h3>
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left">User</th>
                        <th class="px-4 py-3 text-right">Diskon</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($voucher->usages as $usage)
                        <tr>
                            <td class="px-4 py-3">{{ $usage->user?->name ?? 'Unknown' }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($usage->discount_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-400">{{ $usage->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
