@extends('layouts.user.main')

@section('content')

<!-- Breadcrumb -->
<div class="bg-white py-4 border-b">
    <div class="container mx-auto px-4">
        <div class="breadcrumb flex space-x-2 text-sm text-gray-500">
            <a href="{{ route('user.index') }}" class="hover:text-primary transition">Home</a>
            <span>/</span>
            <span class="text-gray-800">History Pembelian</span>
        </div>
    </div>
</div>

<!-- Purchase History Section -->
<section class="py-8 md:py-12">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-8">
            
            <!-- Main Content -->
            <div class="w-full">
                <div class="bg-white rounded-xl shadow-md overflow-hidden">

                    <!-- Header -->
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-dark">History Pembelian Produk</h2>
                        <p class="text-gray-600 mt-1">Lihat riwayat pembelian produk yang sudah anda lakukan.</p>
                    </div>

                    <!-- Purchase History Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga (Point)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Dibeli</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($data as $item)
                                    <tr class="table-row transition hover:bg-gray-50">
                                        
                                        <!-- Produk -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <img class="h-10 w-10 rounded-md object-cover"
                                                         src="{{ asset('images/' . $item->product->image) }}"
                                                         alt="Gambar Produk">
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ $item->product->name }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Kategori -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $item->product->category }}</div>
                                        </td>

                                        <!-- Harga -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $item->product->price }} Points</div>
                                        </td>

                                        <!-- Total -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $item->total }} Points</div>
                                        </td>

                                        <!-- Tanggal Pembelian -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">
                                                {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}
                                            </div>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('user.detail.history', $item->id) }}"
                                               class="text-primary hover:text-primary/80 font-medium">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                            <div class="flex flex-col items-center justify-center py-6">
                                                <i class="fas fa-box-open text-gray-400 text-4xl mb-3"></i>
                                                <p class="font-medium">Belum ada data riwayat pembelian.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection
