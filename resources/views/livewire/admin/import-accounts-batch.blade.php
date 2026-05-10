<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6">Import Batch Akun</h2>

    @if ($importResults)
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <h3 class="font-bold text-blue-900 mb-2">Hasil Import</h3>
            <div class="text-sm text-blue-800">
                <p>Total: <strong>{{ $importResults['total'] }}</strong></p>
                <p>Berhasil Diimport: <strong class="text-green-600">{{ $importResults['imported'] }}</strong></p>
                <p>Dilewati: <strong>{{ $importResults['skipped'] }}</strong></p>
                @if (count($importResults['errors']) > 0)
                    <p class="text-red-600">Error: <strong>{{ count($importResults['errors']) }}</strong></p>
                    <div class="mt-2 max-h-40 overflow-y-auto">
                        @foreach ($importResults['errors'] as $error)
                            <p class="text-xs text-red-600">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif
            </div>
            <button wire:click="resetForm" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Import Lagi
            </button>
        </div>
    @endif

    <form wire:submit.prevent="import" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-2">Produk</label>
            <select wire:model="product_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Pilih Produk</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}">{{ $product->title }}</option>
                @endforeach
            </select>
            @error('product_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Batch Code</label>
            <div class="flex gap-2">
                <input type="text" wire:model="batchCode" placeholder="batch_epep_20260205" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <button type="button" wire:click="generateBatchCode" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700" :disabled="!product_id">
                    Auto Generate
                </button>
            </div>
            @error('batchCode')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">File TXT (Format: email|password|info)</label>
            <input type="file" wire:model="file" accept=".txt" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            @error('file')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
            <p class="text-xs text-gray-500 mt-1">Format file: satu akun per baris, pisahkan dengan | (pipe)</p>
            <p class="text-xs text-gray-500">Contoh:</p>
            <code class="text-xs text-gray-600">akun1@email.com|password123|info akun</code>
        </div>

        <div class="flex gap-2">
            <button type="submit" wire:loading.attr="disabled" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:bg-blue-400">
                <span wire:loading.remove>Import Akun</span>
                <span wire:loading>Processing...</span>
            </button>
        </div>

        @if ($message)
            <div class="p-3 bg-yellow-50 border border-yellow-200 rounded text-sm text-yellow-800">
                {{ $message }}
            </div>
        @endif
    </form>
</div>
