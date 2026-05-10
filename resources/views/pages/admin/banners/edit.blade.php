@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Edit Banner</h1>
            <p class="text-gray-400 text-sm mt-1">Banner #{{ $banner->id }}</p>
        </div>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-sm btn-ghost text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="admin-card p-6">
        <form method="POST" action="{{ route('admin.banners.update', $banner) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')

            <!-- Current Image + Upload -->
            <div>
                <label class="text-sm font-medium text-gray-300 mb-2 block">Gambar Banner</label>
                <div class="mb-4">
                    <img src="{{ $banner->image_url }}" class="max-h-48 rounded-xl border border-white/10" alt="Current banner">
                </div>
                <input type="file" name="image" accept="image/*" class="file-input file-input-sm file-input-bordered w-full admin-input"
                       onchange="previewImage(this)">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar</p>
                <img id="imagePreview" class="hidden max-h-32 mt-3 rounded-lg" alt="Preview">
                @error('image') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Link URL</label>
                    <input type="url" name="link_url" value="{{ old('link_url', $banner->link_url) }}" class="admin-input input w-full">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Button Text</label>
                    <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}" class="admin-input input w-full">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Urutan</label>
                    <input type="number" name="order" value="{{ old('order', $banner->order) }}" class="admin-input input w-full" min="0">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Status</label>
                    <label class="flex items-center gap-3 cursor-pointer mt-2">
                        <input type="checkbox" name="is_active" value="1" class="toggle toggle-sm toggle-primary" {{ $banner->is_active ? 'checked' : '' }}>
                        <span class="text-sm text-gray-400">Aktif</span>
                    </label>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Mulai Tampil</label>
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $banner->starts_at?->format('Y-m-d\TH:i')) }}" class="admin-input input w-full">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-300 mb-2 block">Berhenti Tampil</label>
                    <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $banner->ends_at?->format('Y-m-d\TH:i')) }}" class="admin-input input w-full">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
                <a href="{{ route('admin.banners.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary-glow text-white">Update Banner</button>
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
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
