@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="flex justify-center items-center h-screen">
        <div class="w-full max-w-md bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold text-center mb-4">Daftar</h2>

            @include('components.alert') <!-- Menampilkan pesan error jika ada -->

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700">Nama</label>
                    <input type="text" name="name" class="w-full p-2 border rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Email</label>
                    <input type="email" name="email" class="w-full p-2 border rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Password</label>
                    <input type="password" name="password" class="w-full p-2 border rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="w-full p-2 border rounded" required>
                </div>

                <!-- Pilihan peran (Customer atau Merchant) -->
                <div class="mb-4">
                    <label class="block text-gray-700">Daftar Sebagai</label>
                    <select name="role" class="w-full p-2 border rounded" required>
                        <option value="customer">Customer (Kantor)</option>
                        <option value="merchant">Merchant (Katering)</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Daftar
                </button>
            </form>

            <p class="text-center mt-4">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
            </p>
        </div>
    </div>
@endsection
