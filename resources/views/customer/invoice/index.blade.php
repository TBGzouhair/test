@extends('layouts.customer')

@section('title', 'Invoice')

@section('customer-content')
    <h2 class="text-2xl font-bold mb-4">Daftar Invoice</h2>

    <div class="bg-white shadow-md p-4 rounded-lg">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 text-left">ID</th>
                    <th class="p-2 text-left">Pesanan</th>
                    <th class="p-2 text-left">Total</th>
                    <th class="p-2 text-left">Status</th>
                    <th class="p-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoices as $invoice)
                    <tr class="border-b">
                        <td class="p-2">{{ $invoice->id }}</td>
                        <td class="p-2">{{ optional($invoice->order)->id ?? 'Pesanan tidak ditemukan' }}</td>
                        <td class="p-2">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
                        <td class="p-2">
                            <span
                                class="px-2 py-1 rounded 
                                @if ($invoice->status == 'pending') bg-yellow-500 text-white 
                                @elseif($invoice->status == 'completed') bg-green-500 text-white 
                                @elseif($invoice->status == 'canceled') bg-red-500 text-white @endif">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>
                        <td class="p-2 flex items-center space-x-2">
                            <a href="{{ route('customer.invoice.detail', $invoice->id) }}"
                                class="text-blue-600 hover:underline">
                                Detail
                            </a>

                            <!-- Tombol "Selesai" hanya muncul jika status masih pending -->
                            @if ($invoice->status === 'pending')
                                <form action="{{ route('customer.invoice.complete', $invoice->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menyelesaikan invoice ini?');">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                        Selesai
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
