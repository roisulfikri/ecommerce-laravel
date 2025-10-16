@extends('layouts.user.main')

@section('content')

<!-- Breadcrumb -->
<div class="bg-white py-4 border-b">
    <div class="container mx-auto px-4">
        <div class="breadcrumb flex space-x-2 text-sm text-gray-500">
            <a href="{{ route('user.index') }}" class="hover:text-primary transition">Home</a>
            <span>/</span>
            <a href="{{ route('user.history', 1) }}" class="hover:text-primary transition">History Pembelian</a>
            <span>/</span>
            <span class="text-gray-800">{{ $data->product->name }}</span>
        </div>
    </div>
</div>

<!-- Detail History Section -->
<section class="py-8 md:py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-8 lg:gap-12">

            <!-- Gambar Produk -->
            <div class="md:w-1/2">
                <div class="bg-white rounded-xl p-4 shadow-md mb-5">
                    <img src="{{ asset('images/' . $data->product->image) }}"
                         alt="{{ $data->product->name }}"
                         class="w-full h-auto rounded-lg">
                </div>
            </div>

            <!-- Detail Produk -->
            <div class="md:w-1/2">
                <div class="bg-white rounded-xl p-6 shadow-md">

                    <!-- Kategori dan Status -->
                    <div class="flex justify-between items-center mb-3">
                        <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full">
                            {{ $data->product->category }}
                        </span>
                        <span class="bg-emerald-100 text-emerald-700 text-xs px-3 py-1 rounded-full">
                            Dibeli
                        </span>
                    </div>

                    <!-- Nama Produk -->
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">{{ $data->product->name }}</h1>
                    <p class="text-lg font-semibold text-primary mb-1">{{ $data->product->price }} Points</p>

                    <!-- Tanggal Dibeli -->
                    <p class="text-sm text-gray-500 mb-6">
                        Dibeli pada {{ \Carbon\Carbon::parse($data->tanggal_pembelian)->format('d-m-Y') }}
                    </p>

                    <!-- Deskripsi Produk -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-2">Deskripsi Produk</h2>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            {{ $data->product->description ?? 'Tidak ada deskripsi produk.' }}
                        </p>
                    </div>

                    <!-- Informasi Pembelian -->
                    <div class="border-t pt-4 mt-4">
                        <h2 class="text-lg font-semibold text-gray-800 mb-3">Informasi Pembelian</h2>
                        <div class="text-sm text-gray-700 space-y-2">
                            <div class="flex justify-between">
                                <span>Tanggal Pembelian:</span>
                                <span>{{ \Carbon\Carbon::parse($data->tanggal_pembelian)->format('d-m-Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Harga:</span>
                                <span>{{ $data->product->price }} Points</span>
                            </div>
                            <div class="flex justify-between font-bold text-primary pt-2 border-t">
                                <span>Total:</span>
                                <span>{{ $data->total_harga }} Points</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
