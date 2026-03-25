@extends('layouts.customer')

@section('title', 'Detail Pesanan')

@section('customer-content')
    <div class="bg-white shadow-md p-6 rounded-lg">
        <h2 class="text-2xl font-bold mb-4">Detail Pesanan #{{ $order->id }}</h2>

        <p><strong>Katering:</strong> {{ optional($order->catering)->name ?? 'Tidak Diketahui' }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

        <h3 class="text-lg font-semibold mt-4">Menu yang Dipesan:</h3>
        <ul class="list-disc pl-6">
            @if ($order->items->isNotEmpty())
                @foreach ($order->items as $item)
                    <li>{{ optional($item->menu)->name ?? 'Menu tidak ditemukan' }} - {{ $item->quantity }} porsi</li>
                @endforeach
            @else
                <li class="text-gray-600">Belum ada menu yang dipesan.</li>
            @endif
        </ul>
    </div>
@endsection
