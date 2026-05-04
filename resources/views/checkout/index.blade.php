@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 fw-bold mb-1">Checkout Pesanan</h1>
            <p class="text-muted">Lengkapi data diri dan pembayaran untuk menyelesaikan pesanan Anda.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('checkout.place') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <!-- Kolom Kiri: Form Data & Pembayaran -->
            <div class="col-lg-7">
                <!-- Card Data Pengiriman -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-semibold"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="customer_name" class="form-control"
                                       value="{{ old('customer_name', auth()->user()->name) }}" required placeholder="Nama penerima">
                                @error('customer_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. WhatsApp</label>
                                <input type="text" name="phone" class="form-control"
                                       value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx">
                                @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="address" rows="3" class="form-control"
                                          required placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos">{{ old('address') }}</textarea>
                                @error('address')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Catatan Pesanan (Opsional)</label>
                                <textarea name="notes" rows="2" class="form-control"
                                          placeholder="Contoh: Tolong dipacking kayu, atau request khusus lainnya">{{ old('notes') }}</textarea>
                                @error('notes')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Metode Pembayaran -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-semibold"><i class="bi bi-credit-card me-2 text-primary"></i>Metode Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Pilih Pembayaran</label>
                            <select name="payment_method" id="payment_method" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Metode --</option>
                                @foreach($paymentMethods as $code => $method)
                                    <option value="{{ $code }}" @selected(old('payment_method') === $code)>{{ $method['label'] }}</option>
                                @endforeach
                            </select>
                            @error('payment_method')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div id="payment-method-detail" class="alert alert-light border d-none">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-info-circle me-2 text-primary fs-5" id="payment-method-icon"></i>
                                <span class="fw-bold text-dark" id="payment-method-title">Judul Pembayaran</span>
                            </div>
                            <div id="payment-method-description" class="text-muted small">
                                Keterangan pembayaran akan muncul di sini.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan & Upload -->
            <div class="col-lg-5">
                <!-- Card Ringkasan Produk -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0 fw-semibold"><i class="bi bi-cart3 me-2 text-primary"></i>Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @foreach($items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                                <div>
                                    <div class="fw-semibold text-dark">{{ $item->product->name }}</div>
                                    <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->product->price,0,',','.') }}</small>
                                </div>
                                <span class="fw-bold">Rp {{ number_format($item->product->price * $item->quantity,0,',','.') }}</span>
                            </li>
                            @endforeach
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3 bg-light">
                                <span class="fw-bold text-uppercase">Total Pembayaran</span>
                                <span class="fw-bold fs-5 text-primary">Rp {{ number_format($total,0,',','.') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Card Upload File -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 bg-primary text-white">
                        <h5 class="card-title mb-0 fw-semibold text-primary">
                            <i class="bi bi-cloud-upload me-2"></i>Upload File Desain
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info small mb-3">
                            <i class="bi bi-info-circle-fill me-1"></i> File Anda akan otomatis tersimpan ke <strong>Google Drive Admin</strong>.
                        </div>
                        <div class="mb-3">
                            <div class="form-text mb-2">
                                Jika Anda memesan lebih dari satu produk, silakan upload desain untuk masing-masing produk di bawah ini.
                                Maksimal ukuran file 100MB per produk. Jika file banyak, mohon jadikan satu folder <strong>.ZIP</strong>.
                            </div>
                        </div>
                        @foreach($items as $item)
                            @php $inputId = 'design-item-' . $item->id; @endphp
                            <div class="mb-3">
                                <label for="{{ $inputId }}" class="form-label fw-semibold">
                                    Desain untuk: {{ $item->product->name }}
                                </label>
                                <input
                                    type="file"
                                    name="designs[{{ $item->id }}]"
                                    id="{{ $inputId }}"
                                    class="form-control form-control-sm"
                                    accept=".png,.jpg,.jpeg,.tif,.tiff,.pdf,.cdr,.ai,.zip"
                                >
                                @error('designs.' . $item->id)
                                    <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <button type="submit" class="btn btn-primary btn-lg w-100 py-3 shadow-sm fw-bold">
                    <i class="bi bi-lock-fill me-2"></i> Buat Pesanan Sekarang
                </button>
                <div class="text-center mt-3">
                    <small class="text-muted">
                        <i class="bi bi-shield-check me-1"></i> Data Anda aman & terenkripsi
                    </small>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    (function () {
        var select = document.getElementById('payment_method');
        var detailBox = document.getElementById('payment-method-detail');
        if (!select) return;

        var methods = @json($paymentMethods);
        var iconEl = document.getElementById('payment-method-icon');
        var titleEl = document.getElementById('payment-method-title');
        var descEl = document.getElementById('payment-method-description');

        function updateDetail() {
            var code = select.value;
            if (!code || !methods[code]) {
                detailBox.classList.add('d-none');
                return;
            }
            
            detailBox.classList.remove('d-none');
            var method = methods[code];
            
            // Update Icon
            iconEl.className = 'bi ' + method.icon + ' me-2 text-primary fs-5';
            
            // Update Title
            titleEl.textContent = method.title;

            // Update Description
            var parts = [];
            if (method.primary_html) {
                parts.push('<div class="mb-2 fw-semibold text-dark">' + method.primary_html + '</div>');
            }
            if (Array.isArray(method.lines)) {
                parts = parts.concat(method.lines.map(function (line) {
                    return '<div class="d-flex align-items-start mb-1"><i class="bi bi-caret-right-fill text-muted small me-2 mt-1"></i><span>' + line + '</span></div>';
                }));
            }
            descEl.innerHTML = parts.join('');
        }

        select.addEventListener('change', updateDetail);
        updateDetail();
    })();
</script>
@endsection
