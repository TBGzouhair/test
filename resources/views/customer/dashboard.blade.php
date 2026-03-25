@extends('layouts.customer')

@section('title', 'Dashboard Customer')

@section('customer-content')
    <h2 class="text-2xl font-bold mb-4">Katering Favorit</h2>

    @if (isset($favoriteCaterings) && $favoriteCaterings->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($favoriteCaterings as $catering)
                <div class="bg-white shadow-md p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">{{ $catering->name }}</h3>
                    <p class="text-gray-600">{{ $catering->location }}</p>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">Belum ada katering favorit.</p>
    @endif
@endsection
