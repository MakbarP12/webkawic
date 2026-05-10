@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Import Batch Akun</h1>
        <p class="text-gray-600 mt-2">Kelola impor akun dari file batch TXT</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            @livewire('admin.import-accounts-batch')
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold mb-4">Panduan</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <h4 class="font-bold text-blue-600 mb-1">Format File</h4>
                    <p class="text-gray-600">Satu akun per baris, pisahkan dengan |</p>
                    <code class="block bg-gray-100 p-2 mt-1 rounded text-xs">email@example.com|password|info</code>
                </div>

                <div>
                    <h4 class="font-bold text-blue-600 mb-1">Contoh</h4>
                    <code class="block bg-gray-100 p-2 rounded text-xs">
akun1@email.com|pass123|Server 1<br>
akun2@email.com|pass456|Server 2
                    </code>
                </div>

                <div>
                    <h4 class="font-bold text-blue-600 mb-1">Batch Code</h4>
                    <p class="text-gray-600">Format: batch_[nama produk]_[tanggal]</p>
                    <code class="block bg-gray-100 p-2 mt-1 rounded text-xs">batch_epep_20260207</code>
                </div>

                <div>
                    <h4 class="font-bold text-blue-600 mb-1">Ukuran File</h4>
                    <p class="text-gray-600">Maksimal 10MB (bisa ribuan akun)</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
