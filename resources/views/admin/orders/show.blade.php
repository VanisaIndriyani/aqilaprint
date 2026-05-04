@extends('layouts.admin')

@section('admin-content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="section-title mb-1">Detail pesanan</div>
        <h1 class="h4 mb-0">Pesanan #{{ $order->id }}</h1>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left-circle me-1"></i>
        Kembali ke daftar
    </a>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="fw-semibold mb-2">Informasi pelanggan</div>
                <div class="mb-1">
                    <div class="text-muted small">Nama</div>
                    <div>{{ $order->user->name }}</div>
                </div>
                <div class="mb-1">
                    <div class="text-muted small">Email</div>
                    <div>{{ $order->user->email }}</div>
                </div>
                <div class="mb-1">
                    <div class="text-muted small">Tanggal pesanan</div>
                    <div>{{ $order->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="mb-1">
                    <div class="text-muted small">Nama penerima</div>
                    <div>{{ $order->customer_name ?? '-' }}</div>
                </div>
                <div class="mb-1">
                    <div class="text-muted small">No. HP / WhatsApp</div>
                    <div>{{ $order->phone ?? '-' }}</div>
                </div>
                <div class="mb-1">
                    <div class="text-muted small">Alamat</div>
                    <div>{{ $order->address ?? '-' }}</div>
                </div>
                <div class="mb-1">
                    <div class="text-muted small">Catatan pelanggan</div>
                    <div>{{ $order->notes ?? '-' }}</div>
                </div>
                <div class="mb-1">
                    <div class="text-muted small">Link desain (Google Drive / lainnya)</div>
                    @if($order->design_link)
                        <div>
                            <a href="{{ $order->design_link }}" target="_blank" rel="noopener">
                                {{ $order->design_link }}
                            </a>
                        </div>
                    @else
                        <div>-</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="fw-semibold mb-2">Status pesanan</div>
                <div class="mb-2">
                    <div class="text-muted small">Status</div>
                    <span class="badge bg-info">{{ $order->status }}</span>
                </div>
                <div class="mb-2">
                    <div class="text-muted small">Status pembayaran</div>
                    @php
                        $color = $order->payment_status === 'paid' ? 'success' :
                                 ($order->payment_status === 'rejected' ? 'danger' :
                                 ($order->payment_status === 'awaiting_verification' ? 'warning' : 'secondary'));
                    @endphp
                    <span class="badge bg-{{ $color }}">{{ $order->payment_status }}</span>
                </div>
                <div class="mb-2">
                    <div class="text-muted small">Total</div>
                    <div class="fw-semibold">Rp {{ number_format($order->total,0,',','.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="fw-semibold mb-2">Aksi cepat</div>
                <form method="POST" action="{{ route('admin.orders.update_status', $order) }}" class="mb-2">
                    @csrf
                    @method('PUT')
                    <label class="form-label small mb-1">Ubah status pesanan</label>
                    <div class="d-flex gap-2">
                        <select name="status" class="form-select form-select-sm">
                            @foreach(['pending','processing','completed','cancelled'] as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-sm btn-primary" title="Simpan status">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                    </div>
                </form>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('admin.orders.verify', $order) }}">
                        @csrf
                        <button class="btn btn-sm btn-success" @disabled($order->payment_status === 'paid')>
                            <i class="bi bi-check-circle me-1"></i> Verifikasi bayar
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.orders.reject', $order) }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger" @disabled($order->payment_status === 'rejected')>
                            <i class="bi bi-x-circle me-1"></i> Tolak bayar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card card-soft">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-center">Desain</th>
                        <th class="text-center">Google Drive</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? '-' }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($item->price,0,',','.') }}</td>
                        <td class="text-end">Rp {{ number_format($item->price * $item->quantity,0,',','.') }}</td>
                        <td class="text-center">
                            @if($item->design_path)
                                <a href="{{ route('orders.view_design', $item) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">
                                    <i class="bi bi-file-earmark-image me-1"></i> Lihat desain
                                </a>
                            @else
                                <span class="text-muted small">Tidak ada</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($item->drive_file_id)
                                <a href="https://drive.google.com/file/d/{{ $item->drive_file_id }}/view" class="btn btn-sm btn-outline-success" target="_blank" rel="noopener">
                                    <i class="bi bi-cloud-arrow-up me-1"></i> Buka di Drive
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada item pada pesanan ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
