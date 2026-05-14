@extends('layouts.front')

@section('content')
<style>
    /* TEMA 212 MART - MERAH & BIRU */
    :root {
        --mart-blue: #001A9E; /* Biru Logo 212 */
        --mart-red: #E60000;  /* Merah Logo 212 */
        --bg-body: #F4F6F9;
        --text-dark: #333333;
        --text-muted: #777777;
    }

    body {
        background-color: var(--bg-body);
        font-family: 'Nunito', sans-serif; 
    }

    /* TYPOGRAPHY */
    .section-title {
        color: var(--mart-blue);
        font-weight: 800;
        font-size: 1.5rem;
        position: relative;
        display: inline-block;
        margin-bottom: 30px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .section-title::after {
        content: '';
        display: block;
        width: 50%;
        height: 4px;
        background-color: var(--mart-red); /* Garis bawah merah */
        margin-top: 8px;
        border-radius: 2px;
    }

    /* PRODUCT CARD STYLING */
    .card-product {
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        background: #fff;
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
        position: relative;
    }

    .card-product:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 26, 158, 0.12); /* Bayangan biru halus */
        border-color: var(--mart-blue);
    }

    .card-img-wrapper {
        position: relative;
        padding: 15px;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #ffffff;
    }

    .card-img-top {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        transition: transform 0.4s ease;
    }

    .card-product:hover .card-img-top {
        transform: scale(1.08);
    }

    /* Kategori Tag di atas gambar */
    .product-category-tag {
        position: absolute;
        top: 12px;
        left: 12px;
        background-color: var(--mart-red);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
        z-index: 2;
        box-shadow: 0 2px 4px rgba(230, 0, 0, 0.3);
    }

    .card-body {
        padding: 15px 20px 20px;
        display: flex;
        flex-direction: column;
    }

    .product-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 8px;
        line-height: 1.4;
        height: 42px; /* Batas 2 baris */
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .card-product:hover .product-title {
        color: var(--mart-blue);
    }

    .product-price {
        color: var(--mart-red);
        font-weight: 800;
        font-size: 1.25rem;
        margin-bottom: 15px;
    }

    /* TOMBOL KARTU (BIRU) */
    .btn-mart-blue {
        background-color: var(--mart-blue);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px;
        font-weight: 700;
        transition: all 0.3s ease;
        width: 100%;
    }

    .btn-mart-blue:hover {
        background-color: var(--mart-red); /* Hover berubah jadi merah */
        color: white;
    }

    /* TOMBOL AKSI UTAMA MODAL (MERAH) */
    .btn-mart-red {
        background-color: var(--mart-red);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px;
        font-weight: 800;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        width: 100%;
        box-shadow: 0 4px 10px rgba(230, 0, 0, 0.2);
    }

    .btn-mart-red:hover {
        background-color: var(--mart-blue);
        color: white;
        transform: translateY(-2px);
    }
    
    .btn-mart-red:disabled {
        background-color: #cccccc;
        box-shadow: none;
        transform: none;
    }

    /* MODAL STYLING */
    .modal-content {
        border: none;
        border-radius: 16px;
        overflow: hidden;
    }

    .modal-header {
        background-color: var(--mart-blue); /* Header Modal Biru */
        color: white;
        border-bottom: none;
        padding: 15px 25px;
    }

    .modal-title { font-weight: 700; }
    .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }

    .modal-body h3 {
        color: var(--text-dark);
        font-weight: 800;
        font-size: 1.4rem;
    }

    .modal-price {
        color: var(--mart-red);
        font-weight: 900;
        font-size: 2rem;
    }

    .alert-custom-info {
        background-color: #e8f0fe;
        border-left: 4px solid var(--mart-blue);
        color: var(--mart-blue);
        border-radius: 8px;
    }
</style>

<div class="container mt-4 mb-5">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" style="border-radius: 10px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="filter: none;"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert" style="border-radius: 10px;">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="filter: none;"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
        <h3 class="section-title">Produk Rekomendasi</h3>
    </div>
    
    <div class="row g-4">
        @foreach($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-product">
                    
                    <span class="product-category-tag">
                        {{ $product->category->category_name }}
                    </span>

                    <div class="card-img-wrapper">
                        <img src="{{ asset('storage/'.$product->product_image) }}" class="card-img-top" alt="{{ $product->product_name }}">
                    </div>
                    
                    <div class="card-body">
                        <div class="product-title">{{ $product->product_name }}</div>
                        
                        <div class="product-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>

                        <button class="btn-mart-blue mt-auto" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $product->product_code }}">
                            <i class="fas fa-shopping-basket me-2"></i> Beli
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
                                
                                <div class="col-md-6 text-center text-md-start">
                                    <div class="bg-white p-3 rounded-3 border shadow-sm mb-4 text-center">
                                        <img src="{{ asset('storage/'.$product->product_image) }}" class="img-fluid" style="max-height: 350px; object-fit: contain;">
                                    </div>
                                    
                                    <h3>{{ $product->product_name }}</h3>
                                    <div class="modal-price mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                    
                                    <div class="mb-4">
                                        <span class="badge rounded-pill px-3 py-2" style="background-color: var(--mart-blue); font-size: 0.85rem;">
                                            <i class="fas fa-check-circle me-1"></i> Sisa Stok: {{ $product->stock }}
                                        </span>
                                    </div>
                                    
                                    <h6 class="fw-bold text-uppercase mb-2" style="color: var(--mart-blue); font-size: 0.85rem;">Deskripsi Produk</h6>
                                    <p class="text-muted" style="white-space: pre-line; line-height: 1.6; font-size: 0.95rem;">{{ $product->product_description }}</p>
                                </div>

                                <div class="col-md-6">
                                    <div class="card border border-light bg-light rounded-4 h-100 shadow-sm">
                                        <div class="card-body p-4">
                                            <h5 class="card-title mb-4 fw-bold pb-3" style="color: var(--mart-blue); border-bottom: 2px dashed #dee2e6;">
                                                <i class="fas fa-clipboard-check me-2"></i> Konfirmasi Pesanan
                                            </h5>
                                            
                                            @auth
                                                @if(Auth::user()->address && Auth::user()->phone)
                                                    
                                                    <div class="alert alert-custom-info py-3 mb-4">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-map-marker-alt fa-2x me-3"></i>
                                                            <div>
                                                                <small class="fw-bold text-uppercase d-block mb-1">Alamat Pengiriman:</small>
                                                                <span class="d-block fw-bold text-dark">{{ Auth::user()->name }} ({{ Auth::user()->phone }})</span>
                                                                <small class="text-muted">{{ Auth::user()->address }}</small>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div>

    <div class="mt-5">
        <button type="button" class="btn-mart-red" 
            onclick="addToWebCart(
                '{{ $product->product_code }}', 
                '{{ addslashes($product->product_name) }}', 
                {{ $product->price }}, 
                {{ $product->stock }}, 
                '{{ asset('storage/'.$product->product_image) }}'
            )" 
            {{ $product->stock < 1 ? 'disabled' : '' }}>
            <i class="fas fa-cart-plus me-2"></i> {{ $product->stock < 1 ? 'MAAF, STOK HABIS' : 'TAMBAH KE KERANJANG' }}
        </button>
    </div>
</div>

                                                @else
                                                    <div class="text-center py-5">
                                                        <i class="fas fa-map-marked-alt fa-3x text-warning mb-3"></i>
                                                        <h5 class="fw-bold text-dark">Data Pengiriman Belum Lengkap</h5>
                                                        <p class="text-muted mb-4">Mohon lengkapi alamat dan nomor telepon Anda terlebih dahulu agar kami dapat memproses pesanan.</p>
                                                        <a href="{{ route('customer.profile') }}" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm">
                                                            Lengkapi Profil Sekarang
                                                        </a>
                                                    </div>
                                                @endif

                                            @else
                                                <div class="text-center py-5">
                                                    <i class="fas fa-user-lock fa-3x text-secondary opacity-50 mb-3"></i>
                                                    <h5 class="fw-bold text-dark">Anda Belum Masuk</h5>
                                                    <p class="text-muted mb-4">Silakan masuk (login) ke akun Anda untuk dapat melakukan pembelian produk ini.</p>
                                                    <a href="{{ route('login') }}" class="btn-mart-blue text-decoration-none d-inline-block px-5">
                                                        Masuk ke Akun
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