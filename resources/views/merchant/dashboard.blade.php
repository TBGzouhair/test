@extends('layouts.merchant')

@section('title', 'Dashboard Merchant')

@section('merchant-content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-lg font-semibold">Total Menu</h3>
            <p>Jumlah Menu: {{ $menuCount ?? 0 }}</p>

        </div>

        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-lg font-semibold">Pesanan Masuk</h3>
            <p>Jumlah Pesanan: {{ $ordersCount ?? 0 }}</p>
        </div>

        <div class="bg-white shadow-md p-4 rounded-lg">
            <h3 class="text-lg font-semibold">Total Pendapatan</h3>
            <p>Total Pendapatan: Rp {{ number_format($revenue ?? 0, 0, ',', '.') }}</p>
        </div>

    </div>
@endsection

@if (session('success'))
    <div id="success-alert"
        class="mb-4 flex items-center justify-between p-3 text-sm text-green-800 bg-green-100 rounded-lg" role="alert">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="document.getElementById('success-alert').remove();"
            class="text-green-800 hover:text-green-900">
            ❌
        </button>
    </div>
@endif
