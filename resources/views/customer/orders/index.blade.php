@extends('layouts.customer')

@section('title', 'Riwayat Pesanan')

@section('customer-content')
    <h2 class="text-2xl font-bold mb-4">Riwayat Pesanan</h2>

    <div class="bg-white shadow-md p-4 rounded-lg">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 text-left">ID</th>
                    <th class="p-2 text-left">Katering</th>
                    <th class="p-2 text-left">Total</th>
                    <th class="p-2 text-left">Status</th>
                    <th class="p-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-b">
                        <td class="p-2">{{ $order->id }}</td>
                        <td class="p-2">{{ optional($order->catering)->name ?? 'Tidak Diketahui' }}</td>
                        <td class="p-2">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="p-2">
                            <span
                                class="px-2 py-1 rounded 
                                @if ($order->status == 'pending') bg-yellow-500 text-white 
                                @elseif($order->status == 'completed') bg-green-500 text-white 
                                @elseif($order->status == 'canceled') bg-red-500 text-white @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="p-2 flex items-center space-x-2">
                            <a href="{{ route('customer.orders.detail', $order->id) }}"
                                class="text-blue-600 hover:underline">
                                Detail
                            </a>

                            <!-- Tombol Hapus hanya muncul jika status "canceled" atau "completed" -->
                            @if ($order->status === 'canceled' || $order->status === 'completed')
                                <form action="{{ route('customer.orders.delete', $order->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
