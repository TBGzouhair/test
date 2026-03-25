@extends('layouts.merchant')

@section('title', 'Edit Menu')

@section('merchant-content')
    <div class="bg-gray-900 text-white shadow-md p-6 rounded-lg">
        <h2 class="text-2xl font-bold mb-4">Edit Menu</h2>

        <form action="{{ route('merchant.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-300">Nama Menu</label>
                <input type="text" name="name" value="{{ $menu->name }}"
                    class="w-full p-2 border rounded bg-gray-800 text-white">
            </div>

            <div class="mb-4">
                <label class="block text-gray-300">Deskripsi</label>
                <textarea name="description" class="w-full p-2 border rounded bg-gray-800 text-white">{{ $menu->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-300">Harga</label>
                <input type="number" name="price" value="{{ $menu->price }}"
                    class="w-full p-2 border rounded bg-gray-800 text-white">
            </div>

            <div class="mb-4">
                <label class="block text-gray-300">Gambar Saat Ini</label>
                @if ($menu->image)
                    <img src="{{ asset('storage/' . $menu->image) }}" class="w-40 h-40 object-cover rounded">
                @else
                    <p class="text-gray-400">Belum ada gambar</p>
                @endif
            </div>

            <div class="mb-4">
                <label class="block text-gray-300">Ganti Gambar (Opsional)</label>
                <input type="file" name="image" class="w-full p-2 border rounded bg-gray-800 text-white">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan
                Perubahan</button>
        </form>
    </div>
@endsection
