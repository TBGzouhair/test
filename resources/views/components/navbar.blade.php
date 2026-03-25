<nav class="bg-white shadow-md">
    <div class="container mx-auto flex justify-between items-center p-4">
        <!-- Logo -->
        <a href="{{ route('home.index') }}" class="text-2xl font-bold text-gray-800">Marketplace Katering</a>

        <!-- Menu -->
        <ul class="hidden md:flex space-x-6">
            <li><a href="{{ route('home.index') }}" class="text-gray-600 hover:text-blue-600">Beranda</a></li>
            <li><a href="{{ route('home.about') }}" class="text-gray-600 hover:text-blue-600">Tentang</a></li>
            <li><a href="{{ route('customer.catering.index') }}" class="text-gray-600 hover:text-blue-600">Cari
                    Katering</a></li>
        </ul>

        <!-- Auth -->
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="ml-2 text-red-600 hover:underline">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600">Login</a>
                <a href="{{ route('register') }}" class="ml-4 bg-green-500 text-white px-4 py-2 rounded">Daftar</a>
            @endauth
        </div>
    </div>
</nav>
