@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<style>
    .home-hero {
        background: linear-gradient(135deg, #12439c, #0a2f6d);
        border-radius: 1.5rem;
        padding: 4rem 2.75rem;
        box-shadow: 0 20px 40px rgba(15,23,42,.2);
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .hero-shape {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 193, 7, 0.4) 0%, transparent 70%);
        z-index: 1;
    }

    .home-hero .content {
        position: relative;
        z-index: 2;
    }

    .home-hero h1 span {
        color: #ffc107;
    }

    .feature-icon-lg {
        width: 64px;
        height: 64px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1rem;
        transition: transform 0.3s ease;
    }

    .feature-card {
        border: none;
        border-radius: 1rem;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .feature-card:hover .feature-icon-lg {
        transform: scale(1.1);
    }

    .cta-section {
        background: linear-gradient(to right, #f8f9fa, #e9ecef);
        border-radius: 1.5rem;
    }
</style>

<!-- HERO SECTION -->
<div class="home-hero mb-5">
    <!-- Decorative Shapes -->
    <div class="hero-shape" style="width: 400px; height: 400px; top: -100px; right: -100px;"></div>
    <div class="hero-shape" style="width: 200px; height: 200px; bottom: -50px; left: 10%;"></div>

    <div class="content row align-items-center">
        <div class="col-lg-7">
            <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                <i class="bi bi-stars me-1"></i> Percetakan Online #1
            </span>
            <h1 class="display-4 fw-bold mb-4">
                Cetak Ide Kreatif Anda<br>
                <span>Tanpa Batas</span>
            </h1>
            <p class="lead mb-4 text-white-50" style="max-width: 600px;">
                Solusi percetakan modern untuk kebutuhan bisnis dan personal. 
                Mulai dari kartu nama, brosur, hingga spanduk dengan kualitas terbaik.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('catalog.index') }}" class="btn btn-warning btn-lg px-4 fw-bold shadow-sm">
                    <i class="bi bi-grid-fill me-2"></i>Lihat Katalog
                </a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4 fw-bold">
                        <i class="bi bi-person-plus-fill me-2"></i>Daftar Akun
                    </a>
                @else
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-light btn-lg px-4 fw-bold">
                        <i class="bi bi-receipt-cutoff me-2"></i>Pesanan Saya
                    </a>
                @endguest
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block text-center">
            <img src="{{ asset('img/hero-illustration.png') }}" onerror="this.style.display='none'" alt="" class="img-fluid" style="max-height: 350px;">
            <!-- Placeholder if image missing -->
            <div class="d-flex justify-content-center">
                <i class="bi bi-printer-fill text-white opacity-25" style="font-size: 12rem;"></i>
            </div>
        </div>
    </div>
</div>

<!-- FEATURES SECTION -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="feature-card p-4 shadow-sm text-center">
            <div class="feature-icon-lg bg-primary-subtle text-primary mx-auto">
                <i class="bi bi-lightning-charge-fill"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Proses Kilat</h3>
            <p class="text-muted mb-0">
                Pengerjaan cepat dengan estimasi waktu yang akurat. Tidak perlu menunggu lama untuk hasil terbaik.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card p-4 shadow-sm text-center">
            <div class="feature-icon-lg bg-warning-subtle text-warning mx-auto">
                <i class="bi bi-award-fill"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Kualitas Premium</h3>
            <p class="text-muted mb-0">
                Menggunakan mesin cetak terbaru dan bahan berkualitas tinggi untuk hasil yang tajam dan awet.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card p-4 shadow-sm text-center">
            <div class="feature-icon-lg bg-success-subtle text-success mx-auto">
                <i class="bi bi-shield-check-fill"></i>
            </div>
            <h3 class="h5 fw-bold mb-2">Garansi Kepuasan</h3>
            <p class="text-muted mb-0">
                Jaminan hasil cetak sesuai desain. Ada kendala? Tim support kami siap membantu Anda 24/7.
            </p>
        </div>
    </div>
</div>

<!-- HOW IT WORKS -->
<div class="mb-5">
    <div class="text-center mb-5">
        <span class="text-primary fw-bold text-uppercase small ls-2">Langkah Mudah</span>
        <h2 class="fw-bold mt-2">Cara Memesan di AqilaPrint</h2>
    </div>

    <div class="row g-4 position-relative">
        <!-- Connecting Line (Desktop) -->
        <div class="d-none d-md-block position-absolute top-50 start-0 w-100 translate-middle-y" style="z-index: -1;">
            <div class="border-top border-2 border-dashed border-secondary opacity-25"></div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 bg-white shadow-sm h-100 text-center p-4">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow" style="width: 50px; height: 50px; font-weight: bold; font-size: 1.25rem;">1</div>
                <h4 class="h6 fw-bold">Pilih Produk</h4>
                <p class="small text-muted mb-0">Cari produk yang Anda butuhkan di katalog kami.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-white shadow-sm h-100 text-center p-4">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow" style="width: 50px; height: 50px; font-weight: bold; font-size: 1.25rem;">2</div>
                <h4 class="h6 fw-bold">Upload Desain</h4>
                <p class="small text-muted mb-0">Unggah file desain siap cetak Anda.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-white shadow-sm h-100 text-center p-4">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow" style="width: 50px; height: 50px; font-weight: bold; font-size: 1.25rem;">3</div>
                <h4 class="h6 fw-bold">Terima Pesanan</h4>
                <p class="small text-muted mb-0">Duduk manis, kami kirim pesanan ke alamat Anda.</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA SECTION -->
<div class="cta-section p-5 text-center position-relative overflow-hidden">
    <div class="position-relative z-2">
        <h2 class="fw-bold mb-3">Siap untuk Mencetak?</h2>
        <p class="text-muted mb-4 lead">Jangan ragu untuk berkonsultasi atau langsung pesan sekarang.</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow">
            Mulai Pesan Sekarang <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</div>

@endsection
