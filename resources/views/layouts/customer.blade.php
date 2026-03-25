@extends('layouts.app')

@section('content')
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md h-screen p-4">
            <h2 class="text-lg font-bold mb-4">Dashboard Customer</h2>
            <ul>
                <li><a href="{{ route('customer.dashboard') }}" class="block py-2 px-4 hover:bg-gray-200">Dashboard</a></li>
                <li><a href="{{ route('customer.catering.index') }}" class="block py-2 px-4 hover:bg-gray-200">Cari
                        Katering</a></li>
                <li><a href="{{ route('customer.orders.index') }}" class="block py-2 px-4 hover:bg-gray-200">Pesanan Saya</a>
                </li>
                <li><a href="{{ route('customer.invoice.index') }}" class="block py-2 px-4 hover:bg-gray-200">Invoice</a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <section class="flex-1 p-6">
            @yield('customer-content')
        </section>
    </div>
@endsection
