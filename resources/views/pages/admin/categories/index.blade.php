@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between" data-aos="fade-right">
        <div>
            <h1 class="text-3xl font-bold text-white">Kategori</h1>
            <p class="text-gray-500 mt-1">Kelola kategori produk Anda</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary-glow text-white border-none gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kategori
        </a>
    </div>

    <div class="admin-card overflow-hidden" data-aos="fade-up">
        @if($categories->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full admin-table">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-left">Nama</th>
                        <th class="px-6 py-4 text-left">Slug</th>
                        <th class="px-6 py-4 text-center">Produk</th>
                        <th class="px-6 py-4 text-center">Urutan</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($category->image_url)
                                    <img src="{{ $category->image_url }}" class="w-10 h-10 rounded-lg object-cover" alt="">
                                @elseif($category->icon)
                                    <img src="{{ asset('storage/' . $category->icon) }}" class="w-10 h-10 rounded-lg object-contain bg-indigo-500/10 p-1" alt="Icon">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-400 text-lg">
                                        📁
                                    </div>
                                @endif

                                <span class="font-semibold text-white">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-mono text-gray-400">{{ $category->slug }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge badge-sm bg-indigo-500/10 text-indigo-400 border-indigo-500/20">{{ $category->products_count }}</span>
                        </td>
                        <td class="px-6 py-4 text-center text-gray-400">{{ $category->order }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($category->is_active)
                                <span class="badge badge-sm badge-success">Aktif</span>
                            @else
                                <span class="badge badge-sm badge-ghost">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-ghost text-indigo-400 hover:bg-indigo-500/10">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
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
        <div class="p-4 border-t border-white/5">{{ $categories->links() }}</div>
        @else
        <div class="p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            <p class="text-gray-500 mb-4">Belum ada kategori</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary-glow text-white border-none">Buat Kategori Pertama</a>
        </div>
        @endif
    </div>
</div>
@endsection