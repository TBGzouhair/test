@extends('layouts.merchant')

@section('title', 'Kelola Menu')

@section('merchant-content')
    <div class="bg-gray-900 text-white shadow-md p-6 rounded-lg">
        <h2 class="text-2xl font-bold mb-4">Daftar Menu</h2>

        <!-- Tombol Tambah Menu -->
        <a href="{{ route('merchant.menu.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Menu
        </a>

        <!-- Jika Tidak Ada Menu -->
        @if ($menus->isEmpty())
            <p class="text-gray-400 mt-4">Belum ada menu yang ditambahkan.</p>
        @else
            <!-- Tabel Daftar Menu -->
            <div class="overflow-x-auto mt-4">
                <table class="w-full border-collapse border border-gray-700">
                    <thead class="bg-gray-800 text-gray-300">
                        <tr>
                            <th class="border border-gray-700 p-2">No</th>
                            <th class="border border-gray-700 p-2">Gambar</th>
                            <th class="border border-gray-700 p-2">Nama Menu</th>
                            <th class="border border-gray-700 p-2">Harga</th>
                            <th class="border border-gray-700 p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menus as $key => $menu)
                            <tr class="hover:bg-gray-800">
                                <td class="border border-gray-700 p-2 text-center">{{ $key + 1 }}</td>
                                <td class="border border-gray-700 p-2 text-center">
                                    <img src="{{ asset('storage/' . $menu->image) }}"
                                        class="w-16 h-16 object-cover rounded">
                                </td>
                                <td class="border border-gray-700 p-2">{{ $menu->name }}</td>
                                <td class="border border-gray-700 p-2">Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </td>
                                <td class="border border-gray-700 p-2 flex space-x-2">
                                    <a href="{{ route('merchant.menu.edit', $menu->id) }}"
                                        class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</a>
                                    <form action="{{ route('merchant.menu.delete', $menu->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
