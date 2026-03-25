@extends('layouts.merchant')

@section('title', 'Daftar Pesanan')

@section('merchant-content')
    <div class="bg-white shadow-md p-6 rounded-lg">
        <h2 class="text-2xl font-bold mb-4">Daftar Pesanan</h2>

        @if ($orders->isEmpty())
            <p class="text-gray-600">Belum ada pesanan masuk.</p>
        @else
            <div class="overflow-x-auto mt-4">
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 p-2">ID Pesanan</th>
                            <th class="border border-gray-300 p-2">Pelanggan</th>
                            <th class="border border-gray-300 p-2">Total</th>
                            <th class="border border-gray-300 p-2">Status</th>
                            <th class="border border-gray-300 p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 p-2 text-center">{{ $order->id }}</td>
                                <td class="border border-gray-300 p-2">
                                    {{ optional($order->user)->name ?? 'Tidak Diketahui' }}</td>
                                <td class="border border-gray-300 p-2">Rp
                                    {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="border border-gray-300 p-2">{{ ucfirst($order->status) }}</td>
                                <td class="border border-gray-300 p-2">
                                    <a href="{{ route('merchant.orders.detail', $order->id) }}"
                                        class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
