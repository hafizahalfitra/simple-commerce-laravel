@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-5">
    <div class="col-md-6">
        <h2 class="fw-bold mb-1">Koleksi Produk</h2>
        <p class="text-muted">Temukan barang impian Anda dengan kualitas terbaik.</p>
    </div>
    <div class="col-md-6 text-md-end">
        <button class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-filter me-2"></i>Filter
        </button>
    </div>
</div>

<div class="row g-4">
    @foreach($products as $product)
    <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 product-card">
            <div class="position-relative overflow-hidden rounded-t-4">
                <img src="{{ asset('images/' . $product->image) }}" 
                     class="card-img-top product-img" 
                     alt="{{ $product->name }}"
                     style="height: 250px; object-fit: cover;">
                
                <div class="product-overlay">
                    <a href="/product/{{ $product->id }}" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm">
                        <i class="bi bi-eye me-1"></i> Quick View
                    </a>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="mb-2">
                    <h6 class="card-title fw-bold mb-1 text-truncate">{{ $product->name }}</h6>
                    <small class="text-muted d-block text-truncate" style="max-width: 100%;">
                        {{ $product->description }}
                    </small>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <span class="text-primary fw-bold fs-5">
                            Rp {{ number_format($product->price,0,',','.') }}
                        </span>
                    </div>
                    <a href="/product/{{ $product->id }}" class="btn btn-primary rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-arrow-right-short fs-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<style>
    /* Efek Angkat Kartu */
    .product-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid transparent !important;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        border-color: rgba(37, 99, 235, 0.1) !important;
    }

    /* Zoom Gambar */
    .product-img {
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-img {
        transform: scale(1.1);
    }

    /* Overlay Tombol */
    .product-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .product-card:hover .product-overlay {
        opacity: 1;
    }

    /* Menghaluskan sudut gambar atas */
    .rounded-t-4 {
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }
</style>
@endsection