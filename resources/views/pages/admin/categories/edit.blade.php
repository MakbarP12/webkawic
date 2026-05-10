@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div data-aos="fade-right">
        <h1 class="text-3xl font-bold text-white">Edit Kategori: {{ $category->name }}</h1>
        <p class="text-gray-500 mt-1">Perbarui informasi kategori</p>
    </div>

    <div class="max-w-2xl">
        <div class="admin-card p-8" data-aos="fade-up">
            @if ($errors->any())
                <div class="mb-6 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">Nama Kategori</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                        class="w-full px-4 py-3 rounded-xl admin-input" placeholder="contoh: Mobile Legends">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl admin-input"
                        placeholder="Deskripsi singkat tentang kategori ini">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Gambar Kategori</label>
                        @if($category->image_url)
                            <div class="mb-3">
                                <img src="{{ $category->image_url }}" class="w-32 h-20 rounded-lg object-cover" alt="">
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*"
                            class="file-input file-input-bordered w-full bg-transparent border-white/10">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah gambar</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Urutan</label>
                        <input type="number" name="order" value="{{ old('order', $category->order) }}" min="0"
                            class="w-full px-4 py-3 rounded-xl admin-input">
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="checkbox checkbox-primary checkbox-sm">
                        <span class="text-sm text-gray-300">Aktif</span>
                    </label>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="btn btn-primary-glow text-white border-none px-8">Perbarui Kategori</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost text-gray-400">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection