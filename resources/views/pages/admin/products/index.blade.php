@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between" data-aos="fade-right">
        <div>
            <h1 class="text-3xl font-bold text-white">Produk</h1>
            <p class="text-gray-500 mt-1">Kelola semua produk akun game Anda</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary-glow text-white border-none gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Produk
        </a>
    </div>

    <div class="admin-card overflow-hidden" data-aos="fade-up">
        @if ($products->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full admin-table">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-left">Produk</th>
                        <th class="px-6 py-4 text-left">Kategori</th>
                        <th class="px-6 py-4 text-right">Harga</th>
                        <th class="px-6 py-4 text-center">Stok</th>
                        <th class="px-6 py-4 text-center">Gambar</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                    <tr>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-white">{{ $product->title }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-400">{{ $product->category?->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-right font-semibold text-emerald-400">{{ $product->formatted_price }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge badge-sm {{ $product->available_accounts_count > 0 ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20' }}">
                                {{ $product->available_accounts_count }} tersedia
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge badge-sm bg-dynamic-10 text-dynamic border-dynamic-20">{{ $product->images_count }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($product->status === 'active')
                                <span class="badge badge-sm badge-success">Aktif</span>
                            @else
                                <span class="badge badge-sm badge-ghost">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-ghost text-dynamic hover:bg-dynamic-10">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-ghost text-red-400 hover:bg-red-500/10">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-white/5">{{ $products->links() }}</div>
        @else
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <p class="text-gray-500 mb-4">Belum ada produk</p>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary-glow text-white border-none">Buat Produk Pertama</a>
        </div>
        @endif
    </div>
</div>
@endsection
