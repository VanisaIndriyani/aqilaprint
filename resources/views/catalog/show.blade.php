@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        @if($product->image_path)
            <img src="{{ route('products.image', $product) }}" class="img-fluid rounded" alt="{{ $product->name }}">
        @endif
    </div>
    <div class="col-md-6">
        <h1 class="h3">{{ $product->name }}</h1>
        <div class="mb-2 fw-bold">Rp {{ number_format($product->price,0,',','.') }}</div>
        <p class="text-muted">{{ $product->description }}</p>
        <form method="POST" action="{{ route('cart.add', $product) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-2">
                <input type="number" name="quantity" class="form-control" value="1" min="1">
            </div>
            <div class="mb-2">
                <label class="form-label">Unggah Desain (opsional)</label>
                <input type="file" name="design" class="form-control">
            </div>
            <button class="btn btn-primary">Tambah ke Keranjang</button>
        </form>
    </div>
@endsection
