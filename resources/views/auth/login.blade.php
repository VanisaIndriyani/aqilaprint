@extends('layouts.app')

@section('content')
<div class="auth-card row g-0 overflow-hidden bg-white">
    <div class="col-lg-6 auth-card-left d-flex flex-column justify-content-between p-4 p-lg-5 position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background-image: url('https://source.unsplash.com/random/800x600/?printing,paper'); background-size: cover; background-position: center; mix-blend-mode: overlay;"></div>
        <div class="position-relative z-2">
            <div class="auth-logo mb-4 bg-white rounded-pill shadow-sm d-inline-flex p-2">
                <img src="{{ asset('img/lo.png') }}" alt="AqilaPrint" style="height: 40px;">
            </div>
            <h1 class="h2 fw-bold mb-3 text-dark">Selamat Datang Kembali!</h1>
            <p class="mb-4 text-muted fs-5">
                Login untuk melanjutkan pesanan cetak Anda dan pantau status produksi secara real-time.
            </p>
        </div>
        <div class="position-relative z-2 d-none d-lg-block">
            <div class="d-flex gap-3 text-muted">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-shield-check fs-4 text-warning"></i>
                    <span>Aman</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-lightning-charge fs-4 text-warning"></i>
                    <span>Cepat</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-star fs-4 text-warning"></i>
                    <span>Berkualitas</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 bg-white d-flex align-items-center">
        <div class="w-100 p-4 p-lg-5">
            <div class="d-flex justify-content-end align-items-center mb-3">
                <a href="{{ route('home') }}" class="text-decoration-none me-3 {{ request()->routeIs('home') ? 'text-warning fw-semibold' : 'text-muted' }}">
                    Home
                </a>
                <a href="{{ route('login') }}" class="text-decoration-none me-3 {{ request()->routeIs('login') ? 'text-warning fw-semibold' : 'text-muted' }}">
                    Login
                </a>
                <a href="{{ route('register') }}" class="text-decoration-none {{ request()->routeIs('register') ? 'text-warning fw-semibold' : 'text-muted' }}">
                    Register
                </a>
            </div>
            <div class="mb-4">
                <h2 class="h3 fw-bold mb-1 text-dark">Masuk</h2>
                <p class="text-muted mb-0">Gunakan email dan password yang sudah terdaftar.</p>
            </div>
            
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="nama@email.com" value="{{ old('email') }}" required>
                    <label for="email">Alamat Email</label>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-floating mb-4 position-relative">
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Password" required>
                    <label for="password">Password</label>
                    <button type="button"
                            class="btn btn-sm btn-outline-secondary position-absolute top-50 end-0 translate-middle-y me-2 password-toggle"
                            data-target="#password">
                        <i class="bi bi-eye"></i>
                    </button>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-grid gap-2 mb-4">
                    <button class="btn btn-warning btn-lg py-3 fw-semibold shadow-sm">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                    </button>
                </div>

                <div class="text-center text-muted">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold">Daftar disini</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
