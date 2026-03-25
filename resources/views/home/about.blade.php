@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <div class="container mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold text-center mb-6">Tentang Marketplace Katering</h1>
        <p class="text-lg text-gray-700 text-center">
            Marketplace Katering adalah platform yang menghubungkan katering dengan kantor yang membutuhkan layanan makan
            siang untuk karyawan.
        </p>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 bg-white shadow-md rounded-lg">
                <h2 class="text-xl font-semibold">Visi</h2>
                <p class="mt-2 text-gray-600">Menjadi platform terbaik dalam menyediakan layanan katering bagi perusahaan dan
                    instansi.</p>
            </div>

            <div class="p-6 bg-white shadow-md rounded-lg">
                <h2 class="text-xl font-semibold">Misi</h2>
                <ul class="mt-2 text-gray-600 list-disc pl-5">
                    <li>Menghubungkan perusahaan dengan katering berkualitas.</li>
                    <li>Menyediakan sistem pemesanan yang cepat dan mudah.</li>
                    <li>Menjamin kualitas makanan dengan katering terpercaya.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
