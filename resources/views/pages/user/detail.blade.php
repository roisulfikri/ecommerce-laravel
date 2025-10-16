@extends('layouts.user.main')

@section('content')
<!-- Breadcrumb -->
<div class="bg-white py-4 border-b">
    <div class="container mx-auto px-4">
        <div class="breadcrumb flex space-x-2 text-sm text-gray-500">
            <a href="{{ route('user.index') }}" class="hover:text-primary transition">Home</a>
            <span>/</span>
            <a href="#" class="hover:text-primary transition">Detail Produk</a>
            <span>/</span>
            <span class="text-gray-800">{{ $product->name }}</span>
        </div>
    </div>
</div>

<!-- Product Detail Section -->
<section class="py-8 md:py-12">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-8 lg:gap-12">

            <!-- Product Image -->
            <div class="md:w-1/2">
                <div class="sticky top-24">
                    <div class="bg-white rounded-xl p-4 shadow-md mb-5">
                        <img id="mainImage"
                             src="{{ $product->image ? asset('images/' . $product->image) : asset('assets/templates/user/img/placeholder.png') }}"
                             alt="{{ $product->name }}"
                             class="w-full h-auto rounded-lg">
                    </div>
                </div>
            </div>

            <!-- Product Information -->
            <div class="md:w-1/2">
                <div class="bg-white rounded-xl p-6 shadow-md">

                    <!-- Product Header -->
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <span class="bg-secondary/10 text-secondary text-xs font-medium px-2.5 py-0.5 rounded">
                                {{ $product->category }}
                            </span>
                            <h1 class="text-3xl font-bold text-dark mt-2">
                                {{ $product->name }}
                            </h1>
                        </div>
                    </div>

                    <!-- Stock Info -->
                    <div class="flex items-center mb-5">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-1"></i>
                            <span>In stock</span>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="mb-6">
                        <span class="text-3xl font-bold text-dark">
                            {{ $product->price }} Points
                        </span>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-dark mb-2">Deskripsi Produk</h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $product->description }}
                        </p>
                    </div>

                    <!-- Buy Button -->
                    <div class="flex space-x-4 mb-6">
                        <button 
                            onclick="confirmPurchase('{{ $product->id }}', '{{ auth()->user()->id ?? 1 }}')"
                            class="flex-1 bg-primary hover:bg-primary/90 text-white font-medium py-3 px-6 rounded-lg transition shadow-md flex items-center justify-center">
                            <i class="fas fa-shopping-bag mr-2"></i>
                            Beli Sekarang - {{ $product->price }} Points
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- SweetAlert Confirmation -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmPurchase(productId, userId) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Anda akan membeli produk ini!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Beli!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // ✅ Route sesuai dengan web.php kamu
                window.location.href = '/user/purchase/' + productId + '/' + userId;
            }
        });
    }
</script>

@endsection
