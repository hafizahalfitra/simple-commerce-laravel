@extends('layouts.app')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-6">
            <div class="product-image-container p-2 bg-white rounded-4 shadow-sm">
                <img src="{{ asset('images/' . $product->image) }}" 
                     class="img-fluid rounded-4 w-100 main-product-img" 
                     alt="{{ $product->name }}">
            </div>
        </div>

        <div class="col-md-6">
            <div class="ps-md-4">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3">Produk Unggulan</span>
                <h1 class="fw-bold display-5 mb-2">{{ $product->name }}</h1>
                
                <div class="d-flex align-items-center mb-4 text-warning">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                    <span class="text-muted ms-2 small">(4.5/5 dari 120 ulasan)</span>
                </div>

                <h2 class="text-primary fw-bold mb-4">Rp {{ number_format($product->price,0,',','.') }}</h2>
                
                <hr class="my-4 opacity-25">

                <h5 class="fw-semibold">Deskripsi Produk</h5>
                <p class="text-muted leading-relaxed mb-5">
                    {{ $product->description }}
                </p>

                <form action="/cart/add/{{ $product->id }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <label class="form-label small fw-bold text-muted">Jumlah</label>
                            <input type="number" name="quantity" class="form-control form-control-lg rounded-3 shadow-sm text-center" value="1" min="1">
                        </div>
                        <div class="col-sm-8 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm btn-add-cart">
                                <i class="bi bi-cart-plus me-2"></i> Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-5 p-3 bg-light rounded-4 d-flex justify-content-around text-center">
                    <div>
                        <i class="bi bi-truck fs-4 text-primary"></i>
                        <p class="small mb-0 mt-1 text-muted">Free Ongkir</p>
                    </div>
                    <div>
                        <i class="bi bi-shield-check fs-4 text-primary"></i>
                        <p class="small mb-0 mt-1 text-muted">Garansi Resmi</p>
                    </div>
                    <div>
                        <i class="bi bi-arrow-repeat fs-4 text-primary"></i>
                        <p class="small mb-0 mt-1 text-muted">7 Hari Retur</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling Tambahan */
    .product-image-container {
        border: 1px solid rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }

    .main-product-img {
        object-fit: contain;
        max-height: 500px;
    }

    .leading-relaxed {
        line-height: 1.8;
    }

    .btn-add-cart {
        transition: all 0.3s ease;
    }

    .btn-add-cart:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(37, 99, 235, 0.3) !important;
    }

    .breadcrumb {
        font-size: 0.9rem;
    }

    /* Input Quantity Styling */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button {  
       opacity: 1;
    }
</style>
@endsection