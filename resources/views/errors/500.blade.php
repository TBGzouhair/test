@extends('layouts.app')

@section('title', 'Error Server')

@section('content')
    <div class="flex flex-col items-center justify-center h-screen">
        <h1 class="text-6xl font-bold text-red-600">500</h1>
        <p class="text-lg text-gray-600 mt-2">Terjadi kesalahan di server. Silakan coba lagi nanti.</p>
        <a href="{{ route('home.index') }}" class="mt-4 bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700">
            Kembali ke Beranda
        </a>
    </div>
@endsection
