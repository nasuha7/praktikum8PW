@extends('layouts.app')

@section('content')

{{-- Component Navbar --}}
@include('components.navbar')

<div class="container mx-auto py-10 px-5">

    <!-- Card -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- Header -->
        <div class="bg-blue-600 px-8 py-6">

            <h1 class="text-4xl font-bold text-white">
                Data Obat Klinik
            </h1>

            <p class="text-blue-100 mt-2">
                Sistem Informasi Klinik Digital
            </p>

        </div>

        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-blue-50 border-b">

                    <tr>

                        <th class="px-6 py-4 text-left text-gray-700 font-bold">
                            No
                        </th>

                        <th class="px-6 py-4 text-left text-gray-700 font-bold">
                            Nama Obat
                        </th>

                        <th class="px-6 py-4 text-left text-gray-700 font-bold">
                            Deskripsi
                        </th>

                        <th class="px-6 py-4 text-left text-gray-700 font-bold">
                            Harga
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($obats as $index => $item)

                    <tr class="border-b hover:bg-blue-50 transition duration-300">

                        <td class="px-6 py-5 font-semibold text-gray-700">
                            {{ $index + 1 }}
                        </td>

                        <td class="px-6 py-5">

                            <div class="font-bold text-lg text-gray-800">
                                {{ $item['nama_obat'] }}
                            </div>

                        </td>

                        <td class="px-6 py-5 text-gray-600">
                            {{ $item['deskripsi'] }}
                        </td>

                        <td class="px-6 py-5">

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold">
                                Rp {{ number_format($item['harga'], 0, ',', '.') }}
                            </span>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection