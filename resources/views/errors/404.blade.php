@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <div class="flex flex-col items-center justify-center h-screen">
        <h1 class="text-6xl font-bold text-gray-800">404</h1>
        <p class="text-lg text-gray-600 mt-2">Oops! Halaman yang Anda cari tidak ditemukan.</p>
        <a href="{{ route('home.index') }}" class="mt-4 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
            Kembali ke Beranda
        </a>
    </div>
@endsection
