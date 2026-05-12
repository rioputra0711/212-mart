@extends('layouts.front')

@section('content')
<style>
    /* TEMA SAGE GREEN - KONFIGURASI WARNA */
    :root {
        --bg-body: #F9FBF7;         /* Latar belakang halaman yang sangat muda */
        --primary-sage: #6E9075;    /* Hijau Sage Utama */
        --primary-dark: #374A50;    /* Aksen Gelap */
        --accent-gold: #D4AF37;     /* Aksen Emas untuk Harga (opsional) */
        --text-main: #2C3E50;       /* Warna teks utama */
    }

    body {
        background-color: var(--bg-body);
        font-family: 'Nunito', sans-serif; /* Pastikan font ini ada, atau fallback ke sans-serif */
    }

    /* TYPOGRAPHY */
    h3.page-title {
        color: var(--primary-dark);
        font-weight: 700;
        letter-spacing: 0.5px;
        position: relative;
        display: inline-block;
        margin-bottom: 30px;
    }
    
    h3.page-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background-color: var(--primary-sage);
        margin-top: 8px;
        border-radius: 2px;
    }

    /* PRODUCT CARD STYLING */
    .card-product {
        border: none;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
    }

    .card-product:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(110, 144, 117, 0.2);
    }

    .card-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 220px;
    }

    .card-img-top {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .card-product:hover .card-img-top {
        transform: scale(1.05);
    }

    .card-body {
        padding: 20px;
    }

    .product-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 5px;
        text-transform: capitalize;
    }

    .product-category {
        font-size: 0.85rem;
        color: #8898aa;
        display: inline-block;
        background: #f1f3f5;
        padding: 4px 10px;
        border-radius: 20px;
        margin-bottom: 10px;
    }

    .product-price {
        color: var(--primary-sage);
        font-weight: 800;
        font-size: 1.2rem;
        margin-bottom: 15px;
    }

    /* TOMBOL CUSTOM */
    .btn-sage {
        background-color: var(--primary-sage);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-sage:hover {
        background-color: var(--primary-dark);
        color: white;
        transform: translateY(-2px);
    }
    
    .btn-sage:disabled {
        background-color: #bdc3c7;
        transform: none;
    }

    /* MODAL STYLING */
    .modal-content {
        border: none;
        border-radius: 20px;
        overflow: hidden;
    }

    .modal-header {
        background-color: var(--primary-sage);
        color: white;
        border-bottom: none;
        padding: 20px 30px;
    }

    .modal-title {
        font-weight: 700;
    }

    .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    .modal-body h3 {
        color: var(--primary-dark);
        font-weight: 700;
    }

    .alert-custom-info {
        background-color: #e8f0fe;
        border-left: 4px solid var(--primary-sage);
        color: var(--primary-dark);
    }
</style>

<div class="container mt-5 mb-5">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" style="border-radius: 10px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert" style="border-radius: 10px;">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-5">
        <h3 class="page-title">Daftar Produk</h3>
    </div>
    
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card card-product h-100">
                    <div class="card-img-wrapper">
                        <img src="{{ asset('storage/'.$product->product_image) }}" class="card-img-top" alt="{{ $product->product_name }}">
                    </div>
                    
                    <div class="card-body d-flex flex-column">
                        <div>
                            <span class="product-category">
                                <i class="fas fa-tag me-1"></i> {{ $product->category->category_name }}
                            </span>
                        </div>

                        <h5 class="product-title">{{ $product->product_name }}</h5>
                        
                        <div class="product-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>

                        <button class="btn btn-sage w-100 mt-auto shadow-sm" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalDetail{{ $product->product_code }}">
                            <i class="fas fa-shopping-bag me-2"></i> Detail & Pesan
                        </button>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalDetail{{ $product->product_code }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered"> 
                    <div class="modal-content shadow-lg">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-box-open me-2"></i> Detail Produk</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4 p-lg-5">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <img src="{{ asset('storage/'.$product->product_image) }}" class="img-fluid rounded-3 w-100 shadow-sm mb-4" style="max-height: 400px; object-fit: cover;">
                                    
                                    <h3>{{ $product->product_name }}</h3>
                                    <h2 class="text-success fw-bold mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-success rounded-pill px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i> Stok: {{ $product->stock }}
                                        </span>
                                    </div>
                                    
                                    <hr class="my-4">
                                    
                                    <h6 class="fw-bold text-uppercase text-muted mb-2" style="font-size: 0.8rem; letter-spacing: 1px;">Deskripsi</h6>
                                    <p class="text-muted" style="white-space: pre-line; line-height: 1.6;">{{ $product->product_description }}</p>
                                </div>

                                <div class="col-md-6">
                                    <div class="card border-0 bg-light rounded-3 h-100">
                                        <div class="card-body p-4">
                                            <h5 class="card-title mb-4 fw-bold text-dark border-bottom pb-3">
                                                <i class="fas fa-clipboard-list me-2"></i> Konfirmasi Pesanan
                                            </h5>
                                            
                                            @auth
                                                @if(Auth::user()->address && Auth::user()->phone)
                                                    
                                                    <div class="alert alert-custom-info py-3 mb-4 rounded-3">
                                                        <div class="d-flex">
                                                            <div class="me-3">
                                                                <i class="fas fa-map-marker-alt fa-lg mt-1"></i>
                                                            </div>
                                                            <div>
                                                                <small class="fw-bold text-uppercase d-block mb-1">Dikirim ke:</small>
                                                                <span class="d-block fw-bold text-dark">{{ Auth::user()->name }} ({{ Auth::user()->phone }})</span>
                                                                <small class="text-muted">{{ Auth::user()->address }}</small>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <form action="{{ route('order.store') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="product_code" value="{{ $product->product_code }}">
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold small text-muted text-uppercase">Jumlah</label>
                                                            <input type="number" name="total_item" class="form-control form-control-lg border-0 shadow-sm" min="1" max="{{ $product->stock }}" required value="1">
                                                        </div>
                                                        
                                                        <div class="mb-4">
                                                            <label class="form-label fw-bold small text-muted text-uppercase">Catatan (Opsional)</label>
                                                            <textarea name="notes" class="form-control border-0 shadow-sm" rows="3" placeholder="Warna, Ukuran, dll..."></textarea>
                                                        </div>

                                                        <div class="d-grid gap-2">
                                                            <button type="submit" class="btn btn-sage btn-lg py-3" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                                                {{ $product->stock < 1 ? 'Stok Habis' : 'BELI SEKARANG' }} <i class="fas fa-arrow-right ms-2"></i>
                                                            </button>
                                                        </div>
                                                        <small class="text-muted text-center d-block mt-3" style="font-size: 0.8rem;">
                                                            *Pastikan alamat profil Anda sudah benar.
                                                        </small>
                                                    </form>

                                                @else
                                                    <div class="text-center py-5">
                                                        <div class="mb-3">
                                                            <span class="fa-stack fa-2x">
                                                                <i class="fas fa-circle fa-stack-2x text-warning opacity-25"></i>
                                                                <i class="fas fa-map-marker-alt fa-stack-1x text-warning"></i>
                                                            </span>
                                                        </div>
                                                        <h5 class="fw-bold text-dark">Alamat Belum Lengkap!</h5>
                                                        <p class="text-muted mb-4 px-3">Untuk memproses pesanan, kami memerlukan alamat pengiriman dan nomor telepon Anda.</p>
                                                        <a href="{{ route('customer.profile') }}" class="btn btn-warning w-75 rounded-pill fw-bold shadow-sm">
                                                            Lengkapi Profil <i class="fas fa-user-edit ms-2"></i>
                                                        </a>
                                                    </div>
                                                @endif

                                            @else
                                                <div class="text-center py-5">
                                                    <div class="mb-3">
                                                        <span class="fa-stack fa-2x">
                                                            <i class="fas fa-circle fa-stack-2x text-secondary opacity-25"></i>
                                                            <i class="fas fa-lock fa-stack-1x text-secondary"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="fw-bold text-dark">Harap Login</h5>
                                                    <p class="text-muted mb-4 px-3">Anda harus masuk untuk membeli item ini.</p>
                                                    <a href="{{ route('login') }}" class="btn btn-sage w-75 rounded-pill fw-bold shadow-sm">
                                                        Masuk / Daftar
                                                    </a>
                                                </div>
                                            @endauth

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection