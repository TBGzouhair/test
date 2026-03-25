@extends('layouts.merchant')

@section('title', 'Edit Profil')

@section('merchant-content')
    <div class="bg-white shadow-md p-6 rounded-lg">
        <h2 class="text-2xl font-bold mb-4">Edit Profil Katering</h2>

        <form action="{{ route('merchant.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700">Nama Katering</label>
                <input type="text" name="name" value="{{ $merchant->name }}" class="w-full p-2 border rounded">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Alamat</label>
                <input type="text" name="address" value="{{ $merchant->address }}" class="w-full p-2 border rounded">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Deskripsi</label>
                <textarea name="description" class="w-full p-2 border rounded">{{ $merchant->description }}</textarea>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </form>
    </div>
@endsection
