@extends('layouts.app')

@section('title', 'Marketplace Katering')

@section('content')
    <!-- Hero Section -->
    <div class="bg-yellow-300 py-20 text-center">
        <h1 class="text-4xl font-bold">Marketplace Katering</h1>
        <p class="text-lg mt-2">Temukan katering terbaik untuk kantor Anda dengan mudah!</p>
        <a href="{{ route('customer.catering.index') }}"
            class="mt-4 inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
            Cari Katering
        </a>
    </div>

    <!-- Daftar Katering -->
    <div class="container mx-auto mt-10">
        <h2 class="text-2xl font-bold mb-4">Katering Populer</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($caterings as $catering)
                <div class="bg-white shadow-md p-4 rounded-lg">
                    <img src="{{ $catering->image }}" class="w-full h-40 object-cover rounded-md"
                        alt="{{ $catering->name }}">
                    <h3 class="text-lg font-semibold mt-2">{{ $catering->name }}</h3>
                    <p class="text-gray-600">{{ $catering->location }}</p>
                    <a href="{{ route('customer.catering.detail', $catering->id) }}"
                        class="block mt-3 text-blue-600 hover:underline">
                        Lihat Detail
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
