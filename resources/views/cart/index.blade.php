@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="h3 fw-bold mb-1">Keranjang Belanja</h1>
            <p class="text-muted mb-0">Periksa kembali item cetakan Anda sebelum checkout.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>Tambah Produk Lain
            </a>
        </div>
    </div>

    @php
        $isCartEmpty = $items->isEmpty();
    @endphp

    @if($isCartEmpty)
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-cart-x display-1 text-muted opacity-25"></i>
            </div>
            <h3 class="fw-bold text-dark">Keranjang Masih Kosong</h3>
            <p class="text-muted mb-4">Sepertinya Anda belum menambahkan produk cetakan apapun.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="row g-4">
            <!-- Daftar Produk (Kiri) -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-semibold">Daftar Item ({{ $items->count() }})</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($items as $item)
                        <div class="list-group-item p-4 border-bottom">
                            <div class="row align-items-center">
                                <!-- Gambar Produk -->
                                <div class="col-sm-2 col-4 mb-3 mb-sm-0">
                                    <div class="ratio ratio-1x1 rounded-3 overflow-hidden bg-light border">
                                        @if($item->product->image_path)
                                            <img src="{{ route('products.image', $item->product) }}" 
                                                 class="object-fit-cover" 
                                                 alt="{{ $item->product->name }}">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center text-muted">
                                                <i class="bi bi-image fs-4"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Detail Produk -->
                                <div class="col-sm-5 col-8 mb-3 mb-sm-0">
                                    <h5 class="fw-bold text-dark mb-1">
                                        <a href="#" class="text-decoration-none text-dark">{{ $item->product->name }}</a>
                                    </h5>
                                    <p class="text-muted small mb-2 text-truncate">{{ $item->product->description }}</p>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill">
                                        Rp {{ number_format($item->product->price,0,',','.') }} / pcs
                                    </span>
                                </div>

                                <!-- Qty & Subtotal -->
                                <div class="col-sm-3 col-6 text-sm-end">
                                    <div class="small text-muted mb-1">Jumlah: {{ $item->quantity }}</div>
                                    <div class="fw-bold text-dark fs-5">
                                        Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                    </div>
                                </div>

                                <!-- Tombol Hapus -->
                                <div class="col-sm-2 col-6 text-end">
                                    <form method="POST" action="{{ route('cart.remove', $item) }}" 
                                          onsubmit="return confirm('Hapus produk ini dari keranjang?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-2" 
                                                title="Hapus Item">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Ringkasan Belanja (Kanan) -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 2rem; z-index: 10;">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-semibold">Ringkasan Belanja</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Harga ({{ $items->count() }} barang)</span>
                            <span class="fw-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-muted">Biaya Layanan</span>
                            <span class="fw-semibold text-success">Gratis</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold fs-5 text-dark">Total Tagihan</span>
                            <span class="fw-bold fs-4 text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg w-100 py-3 fw-bold shadow-sm">
                            <i class="bi bi-shield-lock-fill me-2"></i>Lanjut ke Checkout
                        </a>
                        
                        <div class="text-center mt-3 small text-muted">
                            <i class="bi bi-info-circle me-1"></i> Upload file desain dilakukan di halaman checkout.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
