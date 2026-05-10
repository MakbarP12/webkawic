@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Tambah Banner</h1>
            <p class="text-gray-400 text-sm mt-1">Upload gambar banner promo baru</p>
        </div>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-sm btn-ghost text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="admin-card p-6">
        <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Image Upload with Preview -->
            <div>
                <label class="text-sm font-medium text-gray-300 mb-2 block">Gambar Banner *</label>
                <div class="border-2 border-dashed border-white/10 rounded-xl p-8 text-center hover:border-indigo-500/30 transition-all cursor-pointer relative" id="dropZone">
                    <input type="file" name="image" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-10"
                           id="imageInput" required onchange="previewImage(this)">
                    <div id="uploadPlaceholder">
                        <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-gray-400 text-sm">Klik atau drag gambar ke sini</p>
                        <p class="text-gray-600 text-xs mt-1">JPG, PNG, WebP, GIF (max 5MB) - Rekomendasi: 1200x400px</p>
                    </div>
                    <img id="imagePreview" class="hidden max-h-48 mx-auto rounded-lg" alt="Preview">
                </div>
                @error('image') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Link URL</label>
                    <input type="url" name="link_url" value="{{ old('link_url') }}" class="admin-input input w-full" placeholder="https://...">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Button Text</label>
                    <input type="text" name="button_text" value="{{ old('button_text') }}" class="admin-input input w-full" placeholder="Lihat Promo">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Urutan</label>
                    <input type="number" name="order" value="{{ old('order', 0) }}" class="admin-input input w-full" min="0">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Status</label>
                    <label class="flex items-center gap-3 cursor-pointer mt-2">
                        <input type="checkbox" name="is_active" value="1" class="toggle toggle-sm toggle-primary" {{ old('is_active', true) ? 'checked' : '' }}>
                        <span class="text-sm text-gray-400">Aktif</span>
                    </label>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Mulai Tampil</label>
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="admin-input input w-full">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Berhenti Tampil</label>
                    <input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" class="admin-input input w-full">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
                <a href="{{ route('admin.banners.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary-glow text-white">Simpan Banner</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
            document.getElementById('uploadPlaceholder').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
