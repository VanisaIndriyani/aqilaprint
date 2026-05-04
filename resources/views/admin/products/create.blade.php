@extends('layouts.admin')

@section('admin-content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-soft">
            <div class="card-body">
                <div class="mb-3">
                    <div class="section-title mb-1">Tambah produk</div>
                    <h1 class="h5 mb-0">Produk baru untuk katalog</h1>
                </div>
                <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama produk</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Tuliskan detail bahan, ukuran, finishing">{{ old('description') }}</textarea>
                        @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Harga</label>
                                <input type="number" name="price" class="form-control" value="{{ old('price') }}" min="0" required>
                                @error('price')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" min="0" required>
                                @error('stock')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar produk</label>
                        <input type="file" name="image" class="form-control">
                        <div class="form-text">Opsional, maksimal 2MB.</div>
                        @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button class="btn btn-primary">Simpan produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
