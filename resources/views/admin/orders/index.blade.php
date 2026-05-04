@extends('layouts.admin')

@section('admin-content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="section-title mb-1">Pesanan</div>
        <h1 class="h4 mb-0">Daftar pesanan pelanggan</h1>
    </div>
    <div class="text-end small text-muted">
        Kelola status produksi dan pembayaran
    </div>
</div>
<div class="card card-soft mb-3">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-9">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Status pesanan</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            @foreach(['pending','processing','completed','cancelled'] as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status pembayaran</label>
                        <select name="payment_status" class="form-select">
                            <option value="">Semua</option>
                            @foreach(['pending','awaiting_verification','paid','rejected'] as $pstatus)
                                <option value="{{ $pstatus }}" @selected(request('payment_status') === $pstatus)>{{ ucfirst(str_replace('_',' ', $pstatus)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-primary">Filter</button>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
            <div class="col-md-3 text-md-end mt-2 mt-md-0">
                <a href="{{ route('admin.orders.export_pdf', request()->query()) }}" class="btn btn-outline-primary">
                    <i class="bi bi-filetype-pdf me-1"></i> Export PDF
                </a>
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
                        <th style="width: 70px;">No</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Desain</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    @php
                        $rowNumber = ($orders->currentPage() - 1) * $orders->perPage() + $loop->iteration;
                        $hasDesign = $order->items->whereNotNull('design_path')->isNotEmpty();
                    @endphp
                    <tr>
                        <td class="text-muted small">
                            {{ $rowNumber }}
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>Rp {{ number_format($order->total,0,',','.') }}</td>
                        <td>
                            <span class="badge bg-info">{{ $order->status }}</span>
                        </td>
                        <td>
                            @php
                                $color = $order->payment_status === 'paid' ? 'success' :
                                          ($order->payment_status === 'rejected' ? 'danger' :
                                          ($order->payment_status === 'awaiting_verification' ? 'warning' : 'secondary'));
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ $order->payment_status }}</span>
                        </td>
                        <td>
                            @if($hasDesign)
                                <span class="badge bg-success">Ada desain</span>
                            @else
                                <span class="badge bg-secondary">Tidak ada</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary me-1" title="Lihat detail pesanan">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.orders.update_status', $order) }}" class="d-inline">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm d-inline-block w-auto me-1">
                                    @foreach(['pending','processing','completed','cancelled'] as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-primary" title="Update status pesanan">
                                    <i class="bi bi-arrow-repeat"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada pesanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $orders->links() }}
    </div>
</div>
@endsection
