@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h1 class="h3 fw-bold mb-1">Riwayat Pesanan</h1>
            <p class="text-muted mb-0">Pantau status pesanan cetakan Anda di sini.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                <i class="bi bi-plus-lg me-1"></i> Buat Pesanan Baru
            </a>
        </div>
    </div>

    @if($orders->isEmpty())
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-clipboard-x display-1 text-muted opacity-25"></i>
            </div>
            <h3 class="fw-bold text-dark">Belum Ada Pesanan</h3>
            <p class="text-muted mb-4">Anda belum pernah melakukan pemesanan apapun.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                Mulai Belanja
            </a>
        </div>
    @else
        <!-- Order List -->
        <div class="row g-4">
            @foreach($orders as $order)
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100 hover-shadow transition-all">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-light text-dark border me-2">#{{ $order->id }}</span>
                                <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                            </div>
                            <!-- Status Badge -->
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'completed' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                $statusLabels = [
                                    'pending' => 'Menunggu Pembayaran',
                                    'processing' => 'Sedang Diproses',
                                    'completed' => 'Selesai',
                                    'cancelled' => 'Dibatalkan'
                                ];
                                $statusColor = $statusColors[$order->status] ?? 'secondary';
                                $statusLabel = $statusLabels[$order->status] ?? ucfirst($order->status);
                            @endphp
                            <span class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }} rounded-pill px-3">
                                {{ $statusLabel }}
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light rounded p-2 me-3 text-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-bag-check fs-4 text-secondary"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">
                                        {{ $order->items->first()->product->name ?? 'Produk' }}
                                    </h6>
                                    @if($order->items->count() > 1)
                                        <small class="text-muted">+ {{ $order->items->count() - 1 }} produk lainnya</small>
                                    @else
                                        <small class="text-muted">{{ $order->items->first()->quantity ?? 0 }} pcs</small>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-end border-top pt-3">
                                <div>
                                    <small class="text-muted d-block">Total Tagihan</small>
                                    <span class="fw-bold text-primary fs-5">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                    Detail Pesanan <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                        <!-- Payment Status Bar -->
                        @if($order->payment_status !== 'paid')
                            <div class="card-footer bg-warning-subtle text-warning-emphasis border-top-0 py-2 small text-center">
                                <i class="bi bi-exclamation-circle me-1"></i> 
                                @if($order->payment_status == 'pending')
                                    Segera lakukan pembayaran
                                @elseif($order->payment_status == 'awaiting_verification')
                                    Menunggu verifikasi pembayaran
                                @else
                                    Pembayaran ditolak/bermasalah
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @endif
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>
@endsection
