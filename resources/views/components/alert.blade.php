@if (session('success'))
    <div class="bg-green-500 text-white p-4 rounded-md mb-4 relative">
        {{ session('success') }}
        <button onclick="this.parentElement.remove()" class="absolute right-2 top-2 text-white">✖</button>
    </div>
@endif

@if (session('error'))
    <div class="bg-red-500 text-white p-4 rounded-md mb-4 relative">
        {{ session('error') }}
        <button onclick="this.parentElement.remove()" class="absolute right-2 top-2 text-white">✖</button>
    </div>
@endif
