@extends('layouts.admin')

@section('title', 'Pengaturan Google Drive')

@section('admin-content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pengaturan Google Drive</h1>
    </div>

    <div class="row">
        <!-- Status Koneksi -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status Koneksi</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if($isConnected)
                            <div class="btn btn-success btn-circle btn-lg mb-2">
                                <i class="fas fa-check"></i>
                            </div>
                            <h4 class="h5 text-success font-weight-bold">Terhubung</h4>
                            <p class="mb-0">Aplikasi terhubung dengan akun Google Admin.</p>
                        @else
                            <div class="btn btn-danger btn-circle btn-lg mb-2">
                                <i class="fas fa-times"></i>
                            </div>
                            <h4 class="h5 text-danger font-weight-bold">Belum Terhubung</h4>
                            <p class="mb-0">Silakan login untuk mengaktifkan upload otomatis.</p>
                        @endif
                    </div>

                    <hr>

                    <div class="d-flex justify-content-center">
                        @if($isConnected)
                            <form action="{{ route('admin.google.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-icon-split">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </span>
                                    <span class="text">Putuskan Koneksi</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('admin.google.auth') }}" class="btn btn-primary btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="fab fa-google"></i>
                                </span>
                                <span class="text">Hubungkan Akun Google</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengaturan Folder -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Konfigurasi Folder</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.google.update') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="folder_id">Google Drive Folder ID</label>
                            <input type="text" class="form-control" id="folder_id" name="folder_id" value="{{ $currentFolderId }}" required>
                            <small class="form-text text-muted">
                                Masukkan ID Folder tempat file desain akan disimpan otomatis.
                                <br>ID adalah bagian acak di akhir URL folder Drive.
                            </small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save fa-sm text-white-50 mr-1"></i> Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
