@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Pengaturan Website</h1>
        <p class="text-gray-400 text-sm mt-1">Kustomisasi tampilan, warna, dan konfigurasi website</p>
    </div>

    <!-- Group Tabs -->
    <div class="flex flex-wrap gap-2">
        @php
            $groupLabels = [
                'general' => ['label' => 'Umum', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                'colors' => ['label' => 'Warna', 'icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01'],
                'layout' => ['label' => 'Layout', 'icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z'],
                'payment' => ['label' => 'Pembayaran', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                'social' => ['label' => 'Social Media', 'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'],
                'seo' => ['label' => 'SEO', 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                'footer' => ['label' => 'Footer', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
            ];
        @endphp
        @foreach($groups as $g)
            @php $info = $groupLabels[$g] ?? ['label' => ucfirst($g), 'icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4']; @endphp
            <a href="{{ route('admin.settings.index', ['group' => $g]) }}"
               class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all {{ $group === $g ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-gray-400 hover:text-gray-200 hover:bg-white/5 border border-transparent' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $info['icon'] }}"/></svg>
                {{ $info['label'] }}
            </a>
        @endforeach
    </div>

    <!-- Settings Form -->
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="admin-card p-6">
        @csrf
        <input type="hidden" name="_group" value="{{ $group }}">

        <div class="space-y-6">
            @foreach($settings as $setting)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start py-4 {{ !$loop->last ? 'border-b border-white/5' : '' }}">
                    <div>
                        <label class="text-sm font-medium text-gray-200">{{ $setting->label ?? $setting->key }}</label>
                        @if($setting->description)
                            <p class="text-xs text-gray-500 mt-1">{{ $setting->description }}</p>
                        @endif
                    </div>
                    <div class="md:col-span-2">
                        @switch($setting->type)
                            @case('color')
                                <div class="flex items-center gap-3">
                                    <input type="color" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}"
                                        class="w-12 h-10 rounded-lg cursor-pointer border-0 bg-transparent" id="color_{{ $setting->key }}">
                                    <input type="text" value="{{ $setting->value }}"
                                        class="admin-input input input-sm w-32 font-mono text-sm"
                                        onchange="document.getElementById('color_{{ $setting->key }}').value = this.value"
                                        oninput="document.getElementById('color_{{ $setting->key }}').value = this.value"
                                        id="text_{{ $setting->key }}">
                                    <div class="w-20 h-10 rounded-lg border border-white/10" style="background: {{ $setting->value }}" id="preview_{{ $setting->key }}"></div>
                                </div>
                                <script>
                                    document.getElementById('color_{{ $setting->key }}').addEventListener('input', function(e) {
                                        document.getElementById('text_{{ $setting->key }}').value = e.target.value;
                                        document.getElementById('preview_{{ $setting->key }}').style.background = e.target.value;
                                        // Also set the name attribute for form submit
                                        this.setAttribute('name', 'settings[{{ $setting->key }}]');
                                    });
                                </script>
                                @break

                            @case('boolean')
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="settings[{{ $setting->key }}]" value="1"
                                        class="toggle toggle-sm toggle-primary"
                                        {{ $setting->value === 'true' || $setting->value === '1' ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-400">{{ $setting->value === 'true' || $setting->value === '1' ? 'Aktif' : 'Nonaktif' }}</span>
                                </label>
                                @break

                            @case('image')
                                <div class="space-y-3">
                                    @if($setting->value)
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('storage/' . $setting->value) }}" class="h-16 rounded-lg border border-white/10" alt="Current">
                                            <button type="button" class="btn btn-xs btn-ghost text-red-400" onclick="deleteImage('{{ $setting->key }}')">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                Hapus
                                            </button>
                                        </div>
                                    @endif
                                    <input type="file" name="settings[{{ $setting->key }}]" accept="image/*"
                                        class="file-input file-input-sm file-input-bordered w-full admin-input">
                                </div>
                                @break

                            @case('textarea')
                                <textarea name="settings[{{ $setting->key }}]" rows="3"
                                    class="admin-input textarea w-full text-sm">{{ $setting->value }}</textarea>
                                @break

                            @case('number')
                                <input type="number" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}"
                                    class="admin-input input input-sm w-32">
                                @break

                            @case('select')
                                @php
                                    // Parse options from description or hardcode known selects
                                    $selectOptions = [];
                                    if ($setting->key === 'payment_mode') {
                                        $selectOptions = [
                                            'qris_static' => 'QRIS Static (Manual)',
                                            'tripay' => 'Tripay (Payment Gateway)',
                                        ];
                                    }
                                @endphp
                                <select name="settings[{{ $setting->key }}]" class="admin-input select select-sm w-full max-w-xs">
                                    @foreach($selectOptions as $optVal => $optLabel)
                                        <option value="{{ $optVal }}" {{ strtolower(trim($setting->value)) === $optVal ? 'selected' : '' }}>{{ $optLabel }}</option>
                                    @endforeach
                                </select>
                                @break

                            @default
                                <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}"
                                    class="admin-input input input-sm w-full">
                        @endswitch
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end mt-6 pt-6 border-t border-white/5">
            <button type="submit" class="btn btn-primary-glow text-white px-8">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Simpan Pengaturan
            </button>
        </div>
    </form>

    @if($group === 'colors')
    <!-- Live Preview -->
    <div class="admin-card p-6">
        <h3 class="text-lg font-bold text-white mb-4">Preview Warna</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($settings->where('type', 'color') as $s)
                <div class="rounded-xl p-4 border border-white/10" style="background: {{ $s->value }}20">
                    <div class="w-full h-8 rounded-lg mb-2" style="background: {{ $s->value }}"></div>
                    <p class="text-xs text-gray-400">{{ $s->label }}</p>
                    <p class="text-xs font-mono text-gray-500">{{ $s->value }}</p>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function deleteImage(key) {
    if (!confirm('Hapus gambar?')) return;
    fetch('{{ route('admin.settings.delete-image') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ key: key })
    }).then(response => {
        if (response.ok || response.redirected) {
            window.location.reload();
        } else {
            alert('Gagal menghapus gambar.');
        }
    }).catch(() => alert('Gagal menghapus gambar.'));
}
</script>
@endpush
