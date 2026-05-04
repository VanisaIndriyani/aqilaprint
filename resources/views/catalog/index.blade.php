@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
    .object-fit-cover {
        object-fit: cover;
    }
</style>

<div class="container py-4">
    <!-- HERO SECTION -->
    <div class="card border-0 shadow-sm bg-primary text-white overflow-hidden mb-5 position-relative">
        <div class="position-absolute top-0 end-0 p-5 opacity-10 d-none d-lg-block">
            <i class="bi bi-grid-3x3-gap-fill" style="font-size: 10rem; color: #ffc107;"></i>
        </div>
        <!-- Decorative Yellow Shapes -->
        <div class="position-absolute bottom-0 start-0 p-5 opacity-25" style="transform: translate(-30%, 30%);">
            <div style="width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, #ffc107 0%, transparent 70%);"></div>
        </div>

        <div class="card-body p-4 p-lg-5 position-relative">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-star-fill me-1"></i> Official Store
                    </span>
                    <h1 class="display-5 fw-bold mb-3">
                        Media Cetak <span class="text-warning">Berkualitas</span>
                    </h1>
                    <p class="lead mb-4 opacity-90">
                        Temukan berbagai produk cetak untuk kebutuhan bisnis dan promosi Anda. 
                        Kualitas terbaik dengan harga kompetitif.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-2 text-warning"></i> Kualitas Premium
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-2 text-warning"></i> Proses Cepat
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-2 text-warning"></i> Harga Bersaing
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- LIST PRODUK -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 fw-bold mb-0 text-dark">Daftar Produk</h2>
        <span class="text-muted">{{ $products->total() }} Produk Tersedia</span>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
    @foreach($products as $product)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition-all">
                <!-- Product Image -->
                <div class="ratio ratio-4x3 bg-light">
                    @if($product->image_path)
                        <img src="{{ route('products.image', $product) }}"
                             class="card-img-top object-fit-cover"
                             alt="{{ $product->name }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center text-muted">
                            <i class="bi bi-image fs-1 opacity-25"></i>
                        </div>
                    @endif
                </div>

                <div class="card-body d-flex flex-column p-3">
                    <h5 class="card-title fw-bold text-dark mb-2">{{ $product->name }}</h5>
                    
                    <p class="card-text text-muted small flex-grow-1 mb-3">
                        {{ \Illuminate\Support\Str::limit($product->description, 60) }}
                    </p>

                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-muted text-uppercase">Mulai dari</span>
                            <span class="fw-bold text-primary fs-5">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('cart.add', $product) }}">
                            @csrf
                            <div class="d-flex gap-2">
                                <input type="number" 
                                       name="quantity" 
                                       class="form-control form-control-sm text-center" 
                                       value="1" 
                                       min="1" 
                                       style="width: 60px;">
                                <button class="btn btn-primary btn-sm w-100 fw-semibold">
                                    <i class="bi bi-cart-plus me-1"></i> Tambah
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    </div>

    <!-- PAGINATION -->
    <div class="mt-5 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>
@endsection
