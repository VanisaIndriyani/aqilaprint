@extends('layouts.admin')

@section('admin-content')
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="section-title mb-1">Dashboard admin</div>
                <h1 class="h4 mb-0">Ringkasan pesanan dan penjualan</h1>
            </div>
            <div class="text-end">
                <div class="fw-semibold small text-muted">Menunggu verifikasi</div>
                <div class="fw-bold text-primary">{{ $summary['awaiting_verification_count'] ?? 0 }}</div>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="section-title mb-0">Total pendapatan</span>
                            <span class="badge bg-success-subtle text-success">Semua waktu</span>
                        </div>
                        <div class="fw-bold fs-5 text-success">Rp {{ number_format($summary['revenue'] ?? 0,0,',','.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="section-title mb-0">Pendapatan bulan ini</span>
                            <i class="bi bi-graph-up-arrow text-primary"></i>
                        </div>
                        <div class="fw-bold fs-5 text-primary">Rp {{ number_format($summary['month_revenue'] ?? 0,0,',','.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="section-title mb-0">Total pesanan</span>
                            <i class="bi bi-bag-check text-primary"></i>
                        </div>
                        <div class="fw-bold fs-5 text-primary">{{ $summary['orders_count'] ?? 0 }}</div>
                        <div class="text-muted small">Semua pesanan yang tercatat</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="section-title mb-0">Pesanan selesai</span>
                            <i class="bi bi-check2-circle text-success"></i>
                        </div>
                        <div class="fw-bold fs-5 text-success">{{ $summary['completed_count'] ?? 0 }}</div>
                        <div class="text-muted small">Hari ini: {{ $summary['today_orders'] ?? 0 }} pesanan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-lg-8">
                <div class="card card-soft h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <div class="section-title mb-1">Grafik penjualan</div>
                            <div class="fw-semibold">6 bulan terakhir</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart" height="120"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card card-soft h-100">
                    <div class="card-header">
                        <div class="section-title mb-1">Ringkasan cepat</div>
                        <div class="fw-semibold">Angka penjualan utama</div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Pendapatan total</span>
                            <span class="fw-semibold">Rp {{ number_format($summary['revenue'] ?? 0,0,',','.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Pendapatan bulan ini</span>
                            <span class="fw-semibold text-primary">Rp {{ number_format($summary['month_revenue'] ?? 0,0,',','.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Total pesanan</span>
                            <span class="fw-semibold">{{ $summary['orders_count'] ?? 0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Pesanan selesai</span>
                            <span class="fw-semibold text-success">{{ $summary['completed_count'] ?? 0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Menunggu verifikasi</span>
                            <span class="fw-semibold text-warning">{{ $summary['awaiting_verification_count'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card card-soft mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <div class="section-title mb-1">Verifikasi pembayaran</div>
                    <div class="fw-semibold">Pembayaran menunggu konfirmasi</div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Desain</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            @php
                                $rowNumber = ($orders->currentPage() - 1) * $orders->perPage() + $loop->iteration;
                                $hasDesign = $order->items->whereNotNull('design_path')->isNotEmpty();
                            @endphp
                            <tr>
                                <td>{{ $rowNumber }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td>Rp {{ number_format($order->total,0,',','.') }}</td>
                                <td><span class="badge bg-info">{{ $order->status }}</span></td>
                                <td><span class="badge bg-warning text-dark">{{ $order->payment_status }}</span></td>
                                <td>
                                    @if($hasDesign)
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-success">Ada desain</span>
                                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-file-earmark-image me-1"></i> Lihat
                                            </a>
                                        </div>
                                    @else
                                        <span class="badge bg-secondary">Tidak ada</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->payment_proof_path)
                                        <a href="{{ route('orders.view_proof', $order) }}" class="btn btn-sm btn-success" target="_blank" rel="noopener">Lihat</a>
                                    @else
                                        <span class="text-muted">Belum ada</span>
                                    @endif
                                </td>
                                <td class="d-flex gap-1">
                                    <form method="POST" action="{{ route('admin.orders.verify', $order) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-success">Terima</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.orders.reject', $order) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-danger">Tolak</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Tidak ada pembayaran yang menunggu verifikasi.</td>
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
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const salesCtx = document.getElementById('salesChart');
            if (salesCtx) {
                const salesChart = new Chart(salesCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($chartLabels ?? []) !!},
                        datasets: [{
                            label: 'Pendapatan',
                            data: {!! json_encode($chartData ?? []) !!},
                            borderColor: 'rgba(37, 99, 235, 1)',
                            backgroundColor: 'rgba(37, 99, 235, 0.15)',
                            borderWidth: 2,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 3,
                            pointBackgroundColor: 'rgba(37, 99, 235, 1)',
                            pointBorderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const value = context.parsed.y || 0;
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            }
        </script>
@endsection
