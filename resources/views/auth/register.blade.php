@extends('layouts.app')

@section('content')
<div class="auth-card row g-0 overflow-hidden bg-white">
    <div class="col-lg-5 auth-card-left d-flex flex-column justify-content-between p-4 p-lg-5 position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background-image: url('https://source.unsplash.com/random/800x600/?office,creative'); background-size: cover; background-position: center; mix-blend-mode: overlay;"></div>
        <div class="position-relative z-2">
            <div class="auth-logo mb-4 bg-white rounded-pill shadow-sm d-inline-flex p-2">
                <img src="{{ asset('img/lo.png') }}" alt="AqilaPrint" style="height: 40px;">
            </div>
            <h1 class="h2 fw-bold mb-3 text-dark">Buat Akun Baru</h1>
            <p class="mb-4 text-muted fs-5">
                Bergabunglah dengan ribuan pelanggan yang mempercayakan kebutuhan cetak mereka kepada kami.
            </p>
        </div>
        <div class="position-relative z-2 d-none d-lg-block">
            <ul class="list-unstyled text-muted mb-0 d-grid gap-3">
                <li class="d-flex align-items-center gap-3">
                    <span class="bg-white rounded-circle p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                        <i class="bi bi-clock-history text-warning"></i>
                    </span>
                    <span>Riwayat pesanan tersimpan rapi</span>
                </li>
                <li class="d-flex align-items-center gap-3">
                    <span class="bg-white rounded-circle p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                        <i class="bi bi-file-earmark-arrow-up text-warning"></i>
                    </span>
                    <span>Upload ulang desain lebih cepat</span>
                </li>
                <li class="d-flex align-items-center gap-3">
                    <span class="bg-white rounded-circle p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                        <i class="bi bi-headset text-warning"></i>
                    </span>
                    <span>Prioritas layanan pelanggan</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="col-lg-7 bg-white d-flex align-items-center">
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
            <div class="bg-soft-blue rounded-4 p-4 p-lg-4 shadow-sm">
                <div class="mb-3">
                    <h2 class="h3 fw-bold mb-1 text-dark">Daftar</h2>
                    <p class="text-muted mb-0">Isi data di bawah ini dengan benar.</p>
                </div>
                
                <form method="POST" action="{{ route('register.post') }}">
                    @csrf
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                        <label for="name">Nama Lengkap</label>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        <label for="email">Alamat Email</label>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-floating position-relative">
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Password" required>
                                <label for="password">Password</label>
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary position-absolute top-50 end-0 translate-middle-y me-2 password-toggle"
                                        data-target="#password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="form-floating position-relative">
                                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Konfirmasi Password" required>
                                <label for="password_confirmation">Ulangi Password</label>
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary position-absolute top-50 end-0 translate-middle-y me-2 password-toggle"
                                        data-target="#password_confirmation">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        <button class="btn btn-warning btn-lg py-3 fw-semibold shadow-sm">
                            <i class="bi bi-person-plus-fill me-2"></i> Daftar Sekarang
                        </button>
                    </div>

                    <div class="text-center text-muted">
                        Sudah punya akun? <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold">Masuk disini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
