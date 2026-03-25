<div class="bg-white shadow-md p-4 rounded-lg">
    <img src="{{ $image }}" class="w-full h-40 object-cover rounded-md">
    <h3 class="text-lg font-semibold mt-2">{{ $title }}</h3>
    <p class="text-gray-600">{{ $description }}</p>
    <p class="text-gray-900 font-bold mt-2">Rp {{ number_format($price, 0, ',', '.') }}</p>
    <a href="{{ $link }}" class="block mt-3 text-blue-600 hover:underline">Lihat Detail</a>
</div>
