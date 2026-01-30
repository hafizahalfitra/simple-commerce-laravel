@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-12 mb-2">
        <h2 class="fw-bold"><i class="bi bi-cart2 me-2"></i>Keranjang Belanja</h2>
        <p class="text-muted">Kelola item pilihan Anda sebelum melakukan pembayaran.</p>
    </div>

    @if(count($cart) > 0)
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 p-3 ps-4">Produk</th>
                                <th class="border-0 p-3">Harga</th>
                                <th class="border-0 p-3">Jumlah</th>
                                <th class="border-0 p-3">Subtotal</th>
                                <th class="border-0 p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                            <tr>
                                <td class="p-3 ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-box-seam text-secondary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-semibold">{{ $item['name'] }}</h6>
                                            <small class="text-muted">ID: #{{ $id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-3">Rp {{ number_format($item['price'],0,',','.') }}</td>
                                <td class="p-3">
                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                        {{ $item['quantity'] }}
                                    </span>
                                </td>
                                <td class="p-3 fw-bold text-primary">
                                    Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}
                                </td>
                                <td class="p-3 text-center">
                                    <a href="/cart/remove/{{ $id }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="mt-4 d-flex gap-2">
            <a href="/cart/clear" class="btn btn-light rounded-pill px-4 text-danger border-danger-subtle">
                <i class="bi bi-trash3 me-2"></i>Kosongkan Keranjang
            </a>
            <a href="/" class="btn btn-light rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>Lanjut Belanja
            </a>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Ringkasan Belanja</h5>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Harga ({{ count($cart) }} produk)</span>
                    <span>Rp {{ number_format($total,0,',','.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                    <span class="text-muted">Biaya Pengiriman</span>
                    <span class="text-success fw-semibold">Gratis</span>
                </div>
                
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5">Total Bayar</span>
                    <span class="fw-bold fs-5 text-primary">Rp {{ number_format($total,0,',','.') }}</span>
                </div>

                <a href="/cart/checkout" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm mb-3">
                    Lanjut ke Pembayaran <i class="bi bi-arrow-right ms-2"></i>
                </a>
                
                <div class="text-center">
                    <small class="text-muted"><i class="bi bi-shield-check me-1"></i> Pembayaran Aman & Terenkripsi</small>
                </div>
            </div>
        </div>
    </div>

    @else
    <div class="col-12 text-center py-5">
        <div class="mb-4">
            <i class="bi bi-cart-x text-muted" style="font-size: 5rem;"></i>
        </div>
        <h3 class="fw-bold">Wah, keranjangmu kosong!</h3>
        <p class="text-muted">Yuk, cari produk impianmu dan masukkan ke sini.</p>
        <a href="/" class="btn btn-primary px-5 py-3 rounded-pill fw-bold mt-3">Mulai Belanja</a>
    </div>
    @endif
</div>
@endsection