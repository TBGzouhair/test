@extends('layouts.customer')

@section('title', 'Detail Katering')

@section('customer-content')
    <div class="bg-white shadow-md p-6 rounded-lg">
        <h2 class="text-2xl font-bold">{{ $catering->name }}</h2>
        <p class="text-gray-600">{{ $catering->location }}</p>
        <p class="mt-2">{{ $catering->description }}</p>

        <h3 class="text-lg font-semibold mt-4">Menu Tersedia</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($catering->menus as $menu)
                <div class="bg-gray-100 p-4 rounded-lg">
                    <h4 class="font-semibold">{{ $menu->name }}</h4>
                    <p class="text-gray-600">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                    <form action="{{ route('customer.orders.add', $menu->id) }}" method="POST" class="mt-2">
                        @csrf
                        <input type="number" name="quantity" min="1" class="border p-2 rounded w-full"
                            placeholder="Jumlah">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded mt-2 w-full">
                            Pesan
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection
