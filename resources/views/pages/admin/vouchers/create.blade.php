@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Tambah Voucher</h1>
            <p class="text-gray-400 text-sm mt-1">Buat voucher baru</p>
        </div>
        <a href="{{ route('admin.vouchers.index') }}" class="btn btn-sm btn-ghost text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="admin-card p-6">
        <form method="POST" action="{{ route('admin.vouchers.store') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Kode Voucher</label>
                    <input type="text" name="code" value="{{ old('code') }}" class="admin-input input w-full" placeholder="Kosongkan untuk auto-generate">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan untuk generate otomatis</p>
                    @error('code') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Tipe Voucher</label>
                    <select name="type" class="admin-input select w-full" required>
                        <option value="discount_fixed" {{ old('type') === 'discount_fixed' ? 'selected' : '' }}>Diskon Nominal (Rp)</option>
                        <option value="discount_percent" {{ old('type') === 'discount_percent' ? 'selected' : '' }}>Diskon Persen (%)</option>
                        <option value="balance" {{ old('type') === 'balance' ? 'selected' : '' }}>Saldo / Balance</option>
                    </select>
                    @error('type') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Nominal / Persen</label>
                    <input type="number" name="amount" value="{{ old('amount') }}" class="admin-input input w-full" required step="any">
                    @error('amount') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Minimum Pembelian</label>
                    <input type="number" name="min_purchase" value="{{ old('min_purchase', 0) }}" class="admin-input input w-full" step="any">
                    @error('min_purchase') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Max Diskon (untuk % type)</label>
                    <input type="number" name="max_discount" value="{{ old('max_discount') }}" class="admin-input input w-full" step="any" placeholder="0 = tidak ada batas">
                    @error('max_discount') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Max Penggunaan (total)</label>
                    <input type="number" name="max_usage" value="{{ old('max_usage', 100) }}" class="admin-input input w-full" min="1" required>
                    @error('max_usage') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Limit Per User</label>
                    <input type="number" name="per_user_limit" value="{{ old('per_user_limit', 1) }}" class="admin-input input w-full" min="1" required>
                    @error('per_user_limit') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Berlaku Dari</label>
                    <input type="datetime-local" name="valid_from" value="{{ old('valid_from') }}" class="admin-input input w-full">
                    @error('valid_from') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Berlaku Sampai</label>
                    <input type="datetime-local" name="valid_until" value="{{ old('valid_until') }}" class="admin-input input w-full">
                    @error('valid_until') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Deskripsi</label>
                    <input type="text" name="description" value="{{ old('description') }}" class="admin-input input w-full" placeholder="Deskripsi opsional">
                </div>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" value="1" class="checkbox checkbox-sm checkbox-primary" {{ old('is_active', true) ? 'checked' : '' }}>
                <label class="text-sm text-gray-300">Aktif</label>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.vouchers.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary-glow text-white">Simpan Voucher</button>
            </div>
        </form>
    </div>
</div>
@endsection
