@extends('layouts.app')

@section('content')
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md h-screen p-4">
            <h2 class="text-lg font-bold mb-4">Dashboard Merchant</h2>
            <ul>
                <li><a href="{{ route('merchant.dashboard') }}" class="block py-2 px-4 hover:bg-gray-200">Dashboard</a></li>
                <li><a href="{{ route('merchant.profile') }}" class="block py-2 px-4 hover:bg-gray-200">Profil</a></li>
                <li><a href="{{ route('merchant.menu.index') }}" class="block py-2 px-4 hover:bg-gray-200">Menu</a></li>
                <li><a href="{{ route('merchant.orders.index') }}" class="block py-2 px-4 hover:bg-gray-200">Pesanan</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <section class="flex-1 p-6">
            @yield('merchant-content')
        </section>
    </div>
@endsection
