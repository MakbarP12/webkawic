<div class="max-w-6xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-6">Kelola Pengiriman Akun</h2>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded text-green-700">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-blue-50 p-4 rounded border border-blue-200">
            <p class="text-xs text-gray-600">Total</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['total'] ?? 0 }}</p>
        </div>
        <div class="bg-yellow-50 p-4 rounded border border-yellow-200">
            <p class="text-xs text-gray-600">Pending</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] ?? 0 }}</p>
        </div>
        <div class="bg-green-50 p-4 rounded border border-green-200">
            <p class="text-xs text-gray-600">Sent</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['sent'] ?? 0 }}</p>
        </div>
        <div class="bg-red-50 p-4 rounded border border-red-200">
            <p class="text-xs text-gray-600">Failed</p>
            <p class="text-2xl font-bold text-red-600">{{ $stats['failed'] ?? 0 }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6 space-y-4">
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Produk</label>
                <select wire:model="product_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select wire:model="delivery_status" class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="sent">Sent</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Cari</label>
                <input type="text" wire:model="search" placeholder="Batch code, file name..." class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-2 text-left">ID</th>
                    <th class="px-4 py-2 text-left">Batch Code</th>
                    <th class="px-4 py-2 text-left">Line</th>
                    <th class="px-4 py-2 text-left">File Pengiriman</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Pengiriman</th>
                    <th class="px-4 py-2 text-left">Terjual</th>
                    <th class="px-4 py-2 text-left">Transaksi</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($accounts as $account)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $account->id }}</td>
                        <td class="px-4 py-2 text-xs">
                            <span class="bg-blue-100 px-2 py-1 rounded">{{ $account->source_batch_code }}</span>
                        </td>
                        <td class="px-4 py-2">{{ $account->source_line_number }}</td>
                        <td class="px-4 py-2 text-xs">{{ $account->delivery_file_name ?? '-' }}</td>
                        <td class="px-4 py-2">
                            @if ($account->delivery_status === 'pending')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Pending</span>
                            @elseif ($account->delivery_status === 'sent')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Sent</span>
                            @elseif ($account->delivery_status === 'failed')
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Failed</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-xs">
                            {{ $account->delivered_at ? $account->delivered_at->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td class="px-4 py-2">
                            @if ($account->is_sold)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Terjual</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">Tersedia</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            @if ($account->transaction)
                                <a href="#" class="text-blue-600 hover:underline">TRX-{{ $account->transaction->id }}</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            @if ($account->delivery_status === 'pending')
                                <button wire:click="markAsFailed({{ $account->id }})" class="text-red-600 hover:underline text-xs">Mark Failed</button>
                            @elseif ($account->delivery_status === 'failed')
                                <button wire:click="retryDelivery({{ $account->id }})" class="text-blue-600 hover:underline text-xs">Retry</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                            Tidak ada data akun
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $accounts->links() }}
    </div>
</div>
