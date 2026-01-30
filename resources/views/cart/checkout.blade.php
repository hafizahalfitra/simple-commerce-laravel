@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5 text-center">
            <div class="mb-4">
                <div class="success-icon-wrapper">
                    <i class="bi bi-check-all text-white"></i>
                </div>
            </div>

            <h2 class="fw-bold mb-3">Pesanan Berhasil!</h2>
            <p class="text-muted mb-4 px-lg-5">
                Terima kasih telah berbelanja. Pesanan Anda sedang kami proses dan akan segera dikirimkan ke alamat Anda.
            </p>

            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted small text-uppercase fw-bold tracking-wider">Status Pembayaran</span>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">Terverifikasi</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Pembayaran</span>
                        <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($total,0,',','.') }}</h4>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a href="/" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm py-3">
                    <i class="bi bi-house-door me-2"></i>Kembali ke Beranda
                </a>
                <button onclick="window.print()" class="btn btn-link text-decoration-none text-muted mt-2">
                    <i class="bi bi-printer me-2"></i>Cetak Struk Pembayaran
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling khusus untuk ikon sukses agar terlihat premium */
    .success-icon-wrapper {
        width: 100px;
        height: 100px;
        background: linear-gradient(45deg, #2563eb, #3b82f6);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border-radius: 50%;
        font-size: 3.5rem;
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
        animation: scaleIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .tracking-wider {
        letter-spacing: 0.05em;
    }

    @keyframes scaleIn {
        0% { transform: scale(0); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>
@endsection