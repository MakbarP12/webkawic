@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-5xl mx-auto">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-8" data-aos="fade-up">
            <div>
                <h1 class="text-3xl font-bold text-white">Edit Product</h1>
                <p class="text-gray-400 mt-1">{{ $product->title }}</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-gray-400 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Products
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

        {{-- Success / Error Flash --}}
        @if (session('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-5 py-4 rounded-xl mb-6" data-aos="fade-up">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-5 py-4 rounded-xl mb-6" data-aos="fade-up">
                {{ session('error') }}
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- SECTION 1: Product Details --}}
        {{-- ============================================================ --}}
        <div class="admin-card mb-6" data-aos="fade-up" data-aos-delay="50">
            <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Product Details
            </h2>

            <form action="{{ route('admin.products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Title --}}
                <div class="mb-5">
                    <label for="title" class="block text-gray-300 font-semibold mb-2">Title <span class="text-red-400">*</span></label>
                    <input type="text" name="title" id="title" required
                        class="admin-input w-full"
                        value="{{ old('title', $product->title) }}">
                </div>

                {{-- Description --}}
                <div class="mb-5">
                    <label for="description" class="block text-gray-300 font-semibold mb-2">Description <span class="text-red-400">*</span></label>
                    <textarea name="description" id="description" rows="4" required
                        class="admin-input w-full">{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- Category --}}
                <div class="mb-5">
                    <label for="category_id" class="block text-gray-300 font-semibold mb-2">Category</label>
                    <select name="category_id" id="category_id" class="admin-input w-full">
                        <option value="">— Select Category —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                            value="{{ old('price', $product->price) }}">
                    </div>
                    <div>
                        <label for="stock" class="block text-gray-300 font-semibold mb-2">Stock</label>
                        <input type="number" name="stock" id="stock"
                            class="admin-input w-full"
                            value="{{ old('stock', $product->stock) }}">
                    </div>
                </div>

                {{-- Status --}}
                <div class="mb-5">
                    <label for="status" class="block text-gray-300 font-semibold mb-2">Status</label>
                    <select name="status" id="status" class="admin-input w-full">
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Specifications --}}
                <div class="mb-6">
                    <label for="specifications" class="block text-gray-300 font-semibold mb-2">Specifications (JSON)</label>
                    <textarea name="specifications" id="specifications" rows="3"
                        class="admin-input w-full font-mono text-sm">{{ old('specifications', is_array($product->specifications) || is_object($product->specifications) ? json_encode($product->specifications, JSON_PRETTY_PRINT) : $product->specifications) }}</textarea>
                    <p class="text-gray-500 text-sm mt-1">Optional — enter valid JSON format</p>
                </div>

                <button type="submit" class="btn-primary-glow px-8 py-3 rounded-xl font-semibold">
                    Update Product
                </button>
            </form>
        </div>

        {{-- ============================================================ --}}
        {{-- SECTION 2: Product Images --}}
        {{-- ============================================================ --}}
        <div class="admin-card mb-6" data-aos="fade-up" data-aos-delay="100">
            <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Product Images
            </h2>

            {{-- Existing Images Grid --}}
            @if ($product->images->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
                    @foreach ($product->images as $image)
                        <div class="relative group rounded-xl overflow-hidden border border-gray-700 bg-gray-800">
                            <img src="{{ $image->url }}" alt="Product image" class="w-full h-40 object-cover">
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <form action="{{ route('admin.products.images.delete', $image) }}" method="POST"
                                    onsubmit="return confirm('Delete this image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500/80 hover:bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                            @if ($image->is_primary)
                                <div class="absolute top-2 left-2 bg-cyan-500/90 text-white px-2 py-0.5 rounded-md text-xs font-semibold">
                                    Primary
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500 mb-6">
                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    No images yet. Upload some to get started!
                </div>
            @endif

            {{-- Upload Form --}}
            <div class="border-2 border-dashed border-gray-600 rounded-xl p-6 hover:border-cyan-500/50 transition">
                <form action="{{ route('admin.products.images.upload', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label for="images" class="block text-gray-300 font-semibold mb-2">Upload Images</label>
                        <input type="file" name="images[]" id="images" multiple accept="image/*" required
                            class="admin-input w-full">
                        <p class="text-gray-500 text-sm mt-1">Max 5MB per file. Accepted: JPEG, PNG, GIF, WebP</p>
                    </div>
                    <button type="submit" class="btn-primary-glow px-6 py-2.5 rounded-xl font-semibold text-sm">
                        Upload Images
                    </button>
                </form>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- SECTION 3: Account Data --}}
        {{-- ============================================================ --}}
        <div class="admin-card" data-aos="fade-up" data-aos-delay="150">
            <h2 class="text-xl font-bold text-white mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                Account Data
            </h2>

            {{-- Existing Accounts Table --}}
            @if ($product->accountData->count() > 0)
                <div class="overflow-x-auto mb-6">
                    <table class="admin-table w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Additional Info</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/50">
                            @foreach ($product->accountData as $account)
                                <tr class="hover:bg-white/5 transition">
                                    <td class="px-4 py-3 text-sm text-gray-300 font-mono">{{ $account->email }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @if ($account->is_sold)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/20 text-red-400 border border-red-500/30">Sold</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/20 text-green-400 border border-green-500/30">Available</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-400">{{ Str::limit($account->additional_info, 40) }}</td>
                                    <td class="px-4 py-3 text-sm text-center">
                                        <form action="{{ route('admin.products.accounts.delete', $account) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Delete this account data?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition font-medium text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8 text-gray-500 mb-6">
                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    No account data yet.
                </div>
            @endif

            {{-- Add Account Form --}}
            <div class="border-2 border-dashed border-gray-600 rounded-xl p-6 hover:border-cyan-500/50 transition">
                <h3 class="text-lg font-bold text-white mb-4">Add Account Data</h3>
                <form action="{{ route('admin.products.accounts.add', $product) }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="account_email" class="block text-gray-300 font-semibold mb-2">Email</label>
                        <input type="email" name="email" id="account_email" required
                            class="admin-input w-full"
                            placeholder="account@example.com">
                    </div>

                    <div class="mb-4">
                        <label for="account_password" class="block text-gray-300 font-semibold mb-2">Password</label>
                        <input type="text" name="password" id="account_password" required
                            class="admin-input w-full"
                            placeholder="Account password (visible)">
                    </div>

                    <div class="mb-5">
                        <label for="account_additional_info" class="block text-gray-300 font-semibold mb-2">Additional Info</label>
                        <textarea name="additional_info" id="account_additional_info" rows="2"
                            class="admin-input w-full"
                            placeholder="Any additional information about this account"></textarea>
                    </div>

                    <button type="submit" class="btn-primary-glow px-6 py-2.5 rounded-xl font-semibold text-sm">
                        Add Account Data
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
