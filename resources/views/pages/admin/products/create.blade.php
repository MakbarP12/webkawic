@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-8" data-aos="fade-up">
            <div>
                <h1 class="text-3xl font-bold text-white">Tambah Produk Baru</h1>
                <p class="text-gray-400 mt-1">Tambahkan produk akun baru beserta data akun (email & password)</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-gray-400 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-5 py-4 rounded-xl mb-6" data-aos="fade-up">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <strong>Oops! Ada kesalahan:</strong>
                </div>
                <ul class="list-disc list-inside ml-2 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Create Form --}}
        <div class="admin-card" data-aos="fade-up" data-aos-delay="100">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Title --}}
                <div class="mb-5">
                    <label for="title" class="block text-gray-300 font-semibold mb-2">Title <span class="text-red-400">*</span></label>
                    <input type="text" name="title" id="title" required
                        class="admin-input w-full"
                        value="{{ old('title') }}" placeholder="e.g. Akun Mobile Legends Sultan">
                </div>

                {{-- Description --}}
                <div class="mb-5">
                    <label for="description" class="block text-gray-300 font-semibold mb-2">Description <span class="text-red-400">*</span></label>
                    <textarea name="description" id="description" rows="4" required
                        class="admin-input w-full"
                        placeholder="Describe the product in detail...">{{ old('description') }}</textarea>
                </div>

                {{-- Category --}}
                <div class="mb-5">
                    <label for="category_id" class="block text-gray-300 font-semibold mb-2">Category</label>
                    <select name="category_id" id="category_id" class="admin-input w-full">
                        <option value="">— Select Category —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Price & Stock --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label for="price" class="block text-gray-300 font-semibold mb-2">Price (Rp)</label>
                        <input type="number" name="price" id="price" step="0.01"
                            class="admin-input w-full"
                            value="{{ old('price') }}" placeholder="0">
                    </div>
                    <div>
                        <label for="stock" class="block text-gray-300 font-semibold mb-2">Stock</label>
                        <input type="number" name="stock" id="stock"
                            class="admin-input w-full"
                            value="{{ old('stock', 0) }}" placeholder="0">
                    </div>
                </div>

                {{-- Status --}}
                <div class="mb-5">
                    <label for="status" class="block text-gray-300 font-semibold mb-2">Status</label>
                    <select name="status" id="status" class="admin-input w-full">
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Specifications --}}
                <div class="mb-8">
                    <label for="specifications" class="block text-gray-300 font-semibold mb-2">Specifications (JSON)</label>
                    <textarea name="specifications" id="specifications" rows="3"
                        class="admin-input w-full font-mono text-sm"
                        placeholder='{"level": "80", "server": "Asia"}'>{{ old('specifications') }}</textarea>
                    <p class="text-gray-500 text-sm mt-1">Optional — enter valid JSON format</p>
                </div>

                {{-- Account Data Section --}}
                <div class="mb-8 border-t border-white/10 pt-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <label class="block text-gray-300 font-semibold">Data Akun (Email & Password)</label>
                            <p class="text-gray-500 text-sm mt-1">Tambahkan data akun yang akan dijual. Stock akan otomatis dihitung dari jumlah akun.</p>
                        </div>
                    </div>

                    <div id="account-data-list" class="space-y-3">
                        {{-- Dynamic rows will be added here --}}
                    </div>

                    <button type="button" onclick="addAccountRow()" class="mt-3 flex items-center gap-2 text-sm text-indigo-400 hover:text-indigo-300 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Tambah Data Akun
                    </button>
                </div>

                {{-- Product Images --}}
                <div class="mb-8 border-t border-white/10 pt-6">
                    <label class="block text-gray-300 font-semibold mb-2">Gambar Produk</label>
                    <p class="text-gray-500 text-sm mb-3">Upload gambar produk (opsional, bisa ditambahkan nanti)</p>
                    <input type="file" name="images[]" multiple accept="image/*"
                        class="file-input file-input-sm file-input-bordered w-full admin-input">
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-4">
                    <button type="submit" class="btn-primary-glow px-8 py-3 rounded-xl font-semibold">
                        Buat Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="px-6 py-3 rounded-xl border border-gray-600 text-gray-400 hover:text-white hover:border-gray-400 transition font-semibold">
                        Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
let accountRowIndex = 0;

function addAccountRow() {
    const list = document.getElementById('account-data-list');
    const row = document.createElement('div');
    row.className = 'flex flex-col md:flex-row gap-2 items-start md:items-center bg-white/5 rounded-xl p-3 border border-white/10';
    row.innerHTML = `
        <div class="flex-1 w-full md:w-auto">
            <input type="email" name="accounts[${accountRowIndex}][email]" placeholder="Email akun" required
                class="admin-input input input-sm w-full" />
        </div>
        <div class="flex-1 w-full md:w-auto">
            <input type="text" name="accounts[${accountRowIndex}][password]" placeholder="Password akun" required
                class="admin-input input input-sm w-full" />
        </div>
        <div class="flex-1 w-full md:w-auto">
            <input type="text" name="accounts[${accountRowIndex}][additional_info]" placeholder="Info tambahan (opsional)"
                class="admin-input input input-sm w-full" />
        </div>
        <button type="button" onclick="this.parentElement.remove(); updateAccountCount();" class="btn btn-ghost btn-sm text-red-400 hover:text-red-300 flex-shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </button>
    `;
    list.appendChild(row);
    accountRowIndex++;
    updateAccountCount();
}

function updateAccountCount() {
    const count = document.querySelectorAll('#account-data-list > div').length;
    const stockInput = document.getElementById('stock');
    if (stockInput && count > 0) {
        stockInput.value = count;
    }
}
</script>
@endpush
