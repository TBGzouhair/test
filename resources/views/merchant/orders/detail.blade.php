@extends('layouts.merchant')

@section('title', 'Detail Pesanan')

@section('merchant-content')
    <div class="bg-white shadow-md p-6 rounded-lg">
        <h2 class="text-2xl font-bold mb-4">Detail Pesanan #{{ $order->id }}</h2>

        <p><strong>Pelanggan:</strong> {{ optional($order->user)->name ?? 'Tidak Diketahui' }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
        <p><strong>Status:</strong>
            <span
                class="px-2 py-1 rounded 
                @if ($order->status == 'pending') bg-yellow-500 text-white 
                @elseif($order->status == 'completed') bg-green-500 text-white 
                @elseif($order->status == 'canceled') bg-red-500 text-white @endif">
                {{ ucfirst($order->status) }}
            </span>
        </p>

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

        <!-- Tombol Selesaikan & Batalkan -->
        @if ($order->status === 'pending')
            <form action="{{ route('merchant.orders.complete', $order->id) }}" method="POST" class="inline-block">
                @csrf
                @method('PUT')
                <button type="submit" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Selesaikan Pesanan
                </button>
            </form>

            <form action="{{ route('merchant.orders.cancel', $order->id) }}" method="POST" class="inline-block ml-2">
                @csrf
                @method('PUT')
                <button type="submit" class="mt-4 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Batalkan Pesanan
                </button>
            </form>
        @endif

        <a href="{{ route('merchant.orders.index') }}"
            class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Kembali ke Daftar Pesanan
        </a>
    </div>
@endsection
