@extends('layouts.user.main')

@section('content')

<!-- Hero Section -->
<section class="hero-bg py-12 md:py-20">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row items-center justify-between">
            <!-- Hero Text -->
            <div class="md:w-1/2 mb-10 md:mb-0">
                <h1 class="text-4xl md:text-5xl font-bold text-dark mb-4">
                    Koleksi <br class="hidden md:block">Produk Terbaru!
                </h1>
                <p class="text-gray-600 text-lg mb-6 max-w-md">
                    Jelajahi gaya terbaru dan inovasi dari Nike.
                    Tingkatkan penampilan dan gaya Anda dengan koleksi terbaru kami.
                </p>
                <a href="#products"
                   class="inline-flex items-center px-6 py-3 bg-primary text-white font-medium rounded-lg hover:bg-primary/90 transition shadow-md">
                    Belanja Sekarang
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <!-- Hero Image -->
            <div class="md:w-1/2 flex justify-center">
                <img src="{{ asset('assets/templates/user/img/banner/banner-img.png') }}" 
                     alt="Nike Collection"
                     class="w-full max-w-md md:max-w-lg">
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section id="products" class="py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-dark mb-4">Produk Terbaru</h2>
            <p class="text-gray-600">
                Jelajahi produk baru kami yang sudah tiba dan temukan barang yang sempurna 
                untuk menghiasi lemari pakaian Anda dengan tren terkini!
            </p>
        </div>

        <!-- Product List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse ($products as $item)
                <div class="product-card bg-white rounded-xl overflow-hidden border border-gray-100 shadow-sm">
                    <!-- Product Image -->
                    <div class="h-56 overflow-hidden">
                        <img class="w-full h-full object-cover" 
                             src="{{ asset('images/' . $item->image) }}" 
                             alt="{{ $item->name }}">
                    </div>

                    <!-- Product Details -->
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-dark mb-2">{{ $item->name }}</h3>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-primary font-bold">{{ $item->price }} Points</span>
                        </div>

                        <div class="flex space-x-3">
                            <!-- Tombol Beli Sekarang -->
                            <button 
                                onclick="confirmPurchase('{{ $item->id }}', '{{ Auth::check() ? Auth::user()->id : 0 }}')"
                                class="flex-1 bg-primary hover:bg-primary/90 text-white py-2 px-4 rounded-lg transition flex items-center justify-center">
                                <i class="fas fa-shopping-bag mr-2"></i>
                                Beli Sekarang
                            </button>

                            <!-- Tombol Detail -->
                            <a href="{{ route('user.detail', $item->id) }}"
                               class="w-12 h-12 flex items-center justify-center 
                                      border border-gray-300 text-gray-600 
                                      hover:text-primary hover:border-primary 
                                      rounded-lg transition">
                                <i class="fas fa-info"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Jika Tidak Ada Produk -->
                <div class="col-span-full text-center py-12">
                    <div class="bg-gray-100 rounded-2xl p-8 max-w-md mx-auto">
                        <i class="fas fa-box-open text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-xl font-medium text-gray-600 mb-2">Produk Belum Tersedia</h3>
                        <p class="text-gray-500">Mohon periksa kembali ketika sudah ada produk.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- SweetAlert Confirmation -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmPurchase(productId, userId) {
        if (userId == 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Login Diperlukan',
                text: 'Silakan login terlebih dahulu sebelum membeli produk.',
                confirmButtonText: 'OK'
            });
            return;
        }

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
                const url = "{{ route('user.purchase', [':productId', ':userId']) }}"
                    .replace(':productId', productId)
                    .replace(':userId', userId);
                window.location.href = url;
            }
        });
    }
</script>

@endsection
