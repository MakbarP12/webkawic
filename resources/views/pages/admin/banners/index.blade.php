@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Kelola Banner</h1>
            <p class="text-gray-400 text-sm mt-1">Upload dan atur banner promo slider di halaman utama</p>
        </div>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-sm btn-primary-glow text-white">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Banner
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Total Banner</p>
            <p class="text-2xl font-bold text-white mt-1">{{ $banners->count() }}</p>
        </div>
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Aktif</p>
            <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $banners->where('is_active', true)->count() }}</p>
        </div>
        <div class="stat-card rounded-xl p-4">
            <p class="text-xs text-gray-400">Nonaktif</p>
            <p class="text-2xl font-bold text-red-400 mt-1">{{ $banners->where('is_active', false)->count() }}</p>
        </div>
    </div>

    <!-- Banner Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" id="bannerGrid">
        @forelse($banners as $banner)
            <div class="admin-card overflow-hidden group" data-id="{{ $banner->id }}">
                <div class="relative aspect-[16/7] bg-gray-800 overflow-hidden">
                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?? 'Banner' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute top-3 right-3">
                        <span class="badge badge-sm {{ $banner->is_active ? 'badge-success' : 'badge-error' }}">
                            {{ $banner->status_label }}
                        </span>
                    </div>
                    <div class="absolute top-3 left-3">
                        <span class="badge badge-sm badge-ghost bg-black/50">Order: {{ $banner->order }}</span>
                    </div>
                </div>
                <div class="p-4">
                    @if($banner->title)
                        <h3 class="font-bold text-white text-sm mb-1">{{ $banner->title }}</h3>
                    @endif
                    @if($banner->subtitle)
                        <p class="text-xs text-gray-400 mb-2">{{ Str::limit($banner->subtitle, 60) }}</p>
                    @endif
                    @if($banner->link_url)
                        <p class="text-xs text-indigo-400 truncate mb-3">{{ $banner->link_url }}</p>
                    @endif
                    @if($banner->ends_at)
                        <p class="text-xs text-gray-500 mb-3">Sampai: {{ $banner->ends_at->format('d M Y H:i') }}</p>
                    @endif

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-xs btn-ghost text-indigo-400 hover:text-indigo-300">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('Hapus banner ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-ghost text-red-400 hover:text-red-300">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-16 admin-card">
                <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-gray-500">Belum ada banner. Tambahkan banner promo pertama!</p>
                <a href="{{ route('admin.banners.create') }}" class="btn btn-sm btn-primary-glow text-white mt-4">Tambah Banner</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
