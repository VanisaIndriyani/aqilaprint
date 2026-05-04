@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->id)

@section('content')
<div class="container py-4">
    <!-- Breadcrumb / Back Button -->
    <div class="mb-4">
        <a href="{{ route('orders.index') }}" class="text-decoration-none text-muted hover-primary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Pesanan
        </a>
    </div>

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Pesanan #{{ $order->id }}</h1>
            <p class="text-muted mb-0">
                Dibuat pada {{ $order->created_at->format('d F Y, H:i') }}
            </p>
        </div>
        <div class="mt-3 mt-md-0 text-md-end">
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
            <div class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }} px-3 py-2 rounded-pill fs-6">
                {{ $statusLabel }}
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Order Items -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold">Detail Produk</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Produk</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end pe-4">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded p-2 me-3 text-center d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="bi bi-box-seam text-secondary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $item->product->name }}</div>
                                                @if($item->design_path)
                                                    <a href="{{ route('orders.view_design', $item) }}" class="small text-primary text-decoration-none" target="_blank">
                                                        <i class="bi bi-paperclip me-1"></i>Lihat Desain
                                                    </a>
                                                @else
                                                    <small class="text-muted">Tidak ada desain</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end text-muted">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end fw-semibold pe-4">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Customer & Shipping Info -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold">Informasi Pengiriman</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Penerima</label>
                                <div class="fw-medium">
                                    {{ $order->customer_name ?: $order->user->name }}
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Kontak</label>
                                <div class="fw-medium">
                                    {{ $order->phone ?: $order->user->email }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Alamat</label>
                                <div class="fw-medium text-break">
                                    {{ $order->address ?: '-' }}
                                </div>
                            </div>
                            @if($order->design_link)
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Link Desain Luar</label>
                                <div>
                                    <a href="{{ $order->design_link }}" target="_blank" class="text-break">{{ $order->design_link }}</a>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Summary -->
        <div class="col-lg-4">
            <!-- Payment Summary -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold">Rincian Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal Produk</span>
                        <span class="fw-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Biaya Pengiriman</span>
                        <span class="fw-medium text-success">Gratis</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-dark">Total Tagihan</span>
                        <span class="fw-bold text-primary fs-4">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>

                    <!-- Payment Status -->
                    <div class="alert alert-light border d-flex align-items-center" role="alert">
                        @php
                            $payColor = $order->payment_status === 'paid' ? 'success' :
                                     ($order->payment_status === 'rejected' ? 'danger' :
                                     ($order->payment_status === 'awaiting_verification' ? 'warning' : 'warning'));
                            $payIcon = $order->payment_status === 'paid' ? 'check-circle-fill' :
                                     ($order->payment_status === 'rejected' ? 'x-circle-fill' :
                                     ($order->payment_status === 'awaiting_verification' ? 'hourglass-split' : 'exclamation-circle-fill'));
                             $payLabel = $order->payment_status === 'paid' ? 'Lunas' :
                                     ($order->payment_status === 'rejected' ? 'Ditolak' :
                                     ($order->payment_status === 'awaiting_verification' ? 'Menunggu Verifikasi' : 'Belum Dibayar'));
                        @endphp
                        <i class="bi bi-{{ $payIcon }} text-{{ $payColor }} fs-4 me-3"></i>
                        <div>
                            <div class="small text-muted">Status Pembayaran</div>
                            <div class="fw-bold text-{{ $payColor }}">{{ $payLabel }}</div>
                        </div>
                    </div>
                    
                     @if($order->payment_method_data)
                        @php $pm = $order->payment_method_data; @endphp
                        <div class="mt-3">
                            <div class="small text-muted mb-2">Metode Pembayaran</div>
                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi {{ $pm['icon'] }} me-2 text-primary"></i>
                                    <span class="fw-bold">{{ $pm['title'] }}</span>
                                </div>
                                @if(!empty($pm['primary_html']))
                                    <div class="mb-2 small">{!! $pm['primary_html'] !!}</div>
                                @endif
                                @foreach($pm['lines'] as $line)
                                    <div class="small text-muted">{{ $line }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Upload Proof Section -->
             @if(auth()->check() && auth()->id() == $order->user_id)
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold">Bukti Pembayaran</h5>
                </div>
                <div class="card-body">
                    @if($order->payment_proof_path)
                        <div class="mb-3">
                            <div class="d-flex align-items-center p-2 border rounded bg-light mb-2">
                                <i class="bi bi-file-earmark-image text-success fs-3 me-3"></i>
                                <div class="overflow-hidden">
                                    <div class="fw-medium text-truncate">Bukti Terkirim</div>
                                    <a href="{{ route('orders.view_proof', $order) }}" target="_blank" class="small text-decoration-none">Lihat Gambar</a>
                                </div>
                            </div>
                            <div class="alert alert-info py-2 small">
                                <i class="bi bi-info-circle me-1"></i> Admin sedang memverifikasi bukti Anda.
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('orders.upload_proof', $order) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-muted">Unggah Bukti Transfer</label>
                            <input type="file" name="proof" class="form-control" required accept="image/*">
                            @error('proof')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <button class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-upload me-2"></i> {{ $order->payment_proof_path ? 'Ganti Bukti' : 'Kirim Bukti Pembayaran' }}
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .hover-primary:hover {
        color: var(--bs-primary) !important;
    }
</style>
@endsection
