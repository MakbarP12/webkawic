@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Kelola Pengiriman Akun</h1>
        <p class="text-gray-600 mt-2">Monitor status pengiriman akun ke customer</p>
    </div>

    @livewire('admin.manage-account-delivery')
</div>
@endsection
