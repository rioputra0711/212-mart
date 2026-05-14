@extends('layouts.front')

@section('content')
<style>
    :root {
        --mart-blue: #001A9E;
        --mart-red:  #E60000;
        --bg-body:   #F0F4FF;
        --text-dark: #1a1a2e;
        --text-muted: #777777;
    }

    body {
        background: linear-gradient(135deg, #F0F4FF 0%, #EEF2FF 50%, #FFF0F0 100%);
        background-attachment: fixed;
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
        background-color: var(--mart-red);
        margin-top: 8px;
        border-radius: 2px;
    }

    /* =============================================
       CARD PRODUK 3D GLASSMORPHISM
    ============================================= */
    .card-product {
        position: relative;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.85);
        box-shadow:
            0 2px 4px rgba(0, 26, 158, 0.04),
            0 8px 20px rgba(0, 26, 158, 0.08),
            0 20px 40px rgba(0, 26, 158, 0.06),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
        transition: transform 0.35s cubic-bezier(.22,.68,0,1.2),
                    box-shadow 0.35s ease;
        overflow: hidden;
        height: 100%;
        cursor: pointer;
    }

    /* Lapisan kilap di atas card */
    .card-product::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 20px;
        background: linear-gradient(
            135deg,
            rgba(255, 255, 255, 0.55) 0%,
            rgba(255, 255, 255, 0) 60%
        );
        pointer-events: none;
        z-index: 1;
    }

    /* Efek border bawah (bayangan 3D) */
    .card-product::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 8px;
        right: 8px;
        height: 20px;
        background: rgba(0, 26, 158, 0.08);
        filter: blur(12px);
        border-radius: 50%;
        z-index: -1;
        transition: all 0.35s ease;
    }

    .card-product:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow:
            0 4px 8px rgba(0, 26, 158, 0.06),
            0 20px 40px rgba(0, 26, 158, 0.16),
            0 40px 80px rgba(0, 26, 158, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }

    .card-product:hover::after {
        bottom: -14px;
        left: 16px;
        right: 16px;
        background: rgba(0, 26, 158, 0.14);
        filter: blur(18px);
    }

    /* AREA GAMBAR */
    .card-img-wrapper {
        position: relative;
        height: 190px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(255, 255, 255, 0.45);
        overflow: hidden;
    }

    /* Gradasi bawah gambar */
    .card-img-wrapper::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 50px;
        background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.35));
        pointer-events: none;
    }

    .card-img-top {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        transition: transform 0.4s cubic-bezier(.22,.68,0,1.2);
        position: relative;
        z-index: 1;
        filter: drop-shadow(0 8px 16px rgba(0,0,0,0.12));
    }

    .card-product:hover .card-img-top {
        transform: scale(1.12) translateY(-4px);
    }

    /* TAG KATEGORI */
    .product-category-tag {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(230, 0, 0, 0.88);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 4px 11px;
        border-radius: 20px;
        z-index: 3;
        letter-spacing: 0.4px;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 2px 8px rgba(230,0,0,0.3);
    }

    /* BADGE STOK */
    .product-stock-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(255, 255, 255, 0.8);
        color: var(--mart-blue);
        font-size: 0.68rem;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 20px;
        z-index: 3;
        border: 1px solid rgba(0, 26, 158, 0.15);
        backdrop-filter: blur(6px);
    }

    /* INFO CARD */
    .card-body {
        padding: 14px 16px 18px;
        display: flex;
        flex-direction: column;
        position: relative;
        z-index: 2;
    }

    .product-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 6px;
        line-height: 1.4;
        height: 40px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        transition: color 0.2s ease;
    }

    .card-product:hover .product-title {
        color: var(--mart-blue);
    }

    .product-price {
        color: var(--mart-red);
        font-weight: 800;
        font-size: 1.15rem;
        margin-bottom: 12px;
    }

    /* TOMBOL BELI */
    .btn-mart-blue {
        background: var(--mart-blue);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 10px;
        font-weight: 800;
        font-size: 0.83rem;
        transition: background 0.25s ease, letter-spacing 0.25s ease, transform 0.2s ease;
        width: 100%;
        position: relative;
        overflow: hidden;
        letter-spacing: 0.3px;
    }

    /* Efek shine pada tombol */
    .btn-mart-blue::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 60%;
        height: 100%;
        background: rgba(255, 255, 255, 0.18);
        transform: skewX(-20deg);
        transition: left 0.45s ease;
    }

    .card-product:hover .btn-mart-blue {
        background: var(--mart-red);
        letter-spacing: 0.8px;
    }

    .card-product:hover .btn-mart-blue::after {
        left: 160%;
    }

    .btn-mart-blue:active {
        transform: scale(0.97);
    }

    /* MODAL */
    .modal-content {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        box-shadow: 0 25px 80px rgba(0, 26, 158, 0.2);
    }

    .modal-header {
        background: var(--mart-blue);
        color: white;
        border-bottom: none;
        padding: 16px 26px;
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
        background: rgba(232, 240, 254, 0.8);
        border-left: 4px solid var(--mart-blue);
        color: var(--mart-blue);
        border-radius: 0 8px 8px 0;
        backdrop-filter: blur(4px);
    }

    .btn-mart-red {
        background: var(--mart-red);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 13px;
        font-weight: 800;
        font-size: 1.05rem;
        transition: all 0.3s ease;
        width: 100%;
        box-shadow: 0 6px 20px rgba(230, 0, 0, 0.25);
        position: relative;
        overflow: hidden;
    }

    .btn-mart-red::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 60%;
        height: 100%;
        background: rgba(255, 255, 255, 0.15);
        transform: skewX(-20deg);
        transition: left 0.4s ease;
    }

    .btn-mart-red:hover {
        background: var(--mart-blue);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0, 26, 158, 0.3);
    }

    .btn-mart-red:hover::after { left: 160%; }

    .btn-mart-red:disabled {
        background: #cccccc;
        box-shadow: none;
        transform: none;
    }

    /* SEARCH RESULT INFO */
    .search-result-info {
        background: rgba(232, 240, 254, 0.75);
        backdrop-filter: blur(8px);
        border-left: 4px solid var(--mart-blue);
        border-radius: 0 12px 12px 0;
        padding: 12px 18px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        border: 1px solid rgba(0, 26, 158, 0.1);
        border-left: 4px solid var(--mart-blue);
    }

    .search-result-info span {
        color: var(--mart-blue);
        font-weight: 700;
        font-size: 0.92rem;
    }

    .btn-clear-search {
        color: var(--mart-red);
        border: 2px solid var(--mart-red);
        border-radius: 8px;
        font-weight: 700;
        padding: 5px 14px;
        font-size: 0.82rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-clear-search:hover {
        background: var(--mart-red);
        color: white;
    }

    /* EMPTY STATE */
    .empty-search-state {
        text-align: center;
        padding: 70px 20px;
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(16px);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 8px 32px rgba(0, 26, 158, 0.08);
    }

    .empty-search-state i {
        color: #dde2f5;
        margin-bottom: 20px;
        display: block;
    }

    .empty-search-state h4 {
        color: var(--mart-blue);
        font-weight: 800;
        margin-bottom: 10px;
    }

    .btn-back-all {
        background: var(--mart-red);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 32px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(230,0,0,0.25);
    }

    .btn-back-all:hover {
        background: var(--mart-blue);
        color: white;
        transform: translateY(-2px);
    }
</style>

<div class="container mt-4 mb-5">

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 mb-4"
             role="alert"
             style="border-radius: 14px; background: rgba(209,231,221,0.85); backdrop-filter: blur(8px);">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="filter: none;"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 mb-4"
             role="alert"
             style="border-radius: 14px; background: rgba(248,215,218,0.85); backdrop-filter: blur(8px);">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="filter: none;"></button>
        </div>
    @endif

    {{-- HEADER SECTION --}}
    <div class="d-flex justify-content-between align-items-center mb-2 mt-2">
        <h3 class="section-title">
            @if(isset($searchKeyword) && $searchKeyword)
                Hasil Pencarian
            @else
                Produk Rekomendasi
            @endif
        </h3>
    </div>

    {{-- INFO HASIL PENCARIAN --}}
    @if(isset($searchKeyword) && $searchKeyword)
        <div class="search-result-info mb-4">
            <span>
                <i class="fas fa-search me-2"></i>
                Menampilkan <strong>{{ $products->count() }} produk</strong>
                untuk: "<strong>{{ $searchKeyword }}</strong>"
            </span>
            <a href="{{ route('home-page') }}" class="btn-clear-search">
                <i class="fas fa-times"></i> Hapus Filter
            </a>
        </div>
    @endif

    {{-- EMPTY STATE --}}
    @if($products->isEmpty())
        <div class="empty-search-state">
            <i class="fas fa-search fa-4x"></i>
            <h4>Produk tidak ditemukan</h4>
            <p class="text-muted mb-4">
                Tidak ada produk yang cocok dengan
                "<strong>{{ $searchKeyword ?? '' }}</strong>".<br>
                Coba gunakan kata kunci yang berbeda.
            </p>
            <a href="{{ route('home-page') }}" class="btn-back-all">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Semua Produk
            </a>
        </div>

    @else
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-product"
                         data-bs-toggle="modal"
                         data-bs-target="#modalDetail{{ $product->product_code }}">

                        {{-- TAG KATEGORI --}}
                        <span class="product-category-tag">
                            {{ $product->category->category_name }}
                        </span>

                        {{-- BADGE STOK --}}
                        <span class="product-stock-badge">
                            Stok: {{ $product->stock }}
                        </span>

                        {{-- GAMBAR --}}
                        <div class="card-img-wrapper">
                            <img src="{{ asset('storage/'.$product->product_image) }}"
                                 class="card-img-top"
                                 alt="{{ $product->product_name }}">
                        </div>

                        {{-- INFO --}}
                        <div class="card-body">
                            <div class="product-title">{{ $product->product_name }}</div>
                            <div class="product-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>
                            <button class="btn-mart-blue mt-auto">
                                <i class="fas fa-shopping-basket me-2"></i> Beli
                            </button>
                        </div>
                    </div>
                </div>

                {{-- MODAL DETAIL PRODUK --}}
                <div class="modal fade" id="modalDetail{{ $product->product_code }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content shadow-lg">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-box-open me-2"></i> Detail Produk
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 p-lg-5">
                                <div class="row g-4">

                                    {{-- KOLOM KIRI --}}
                                    <div class="col-md-6 text-center text-md-start">
                                        <div class="bg-white p-3 rounded-4 border shadow-sm mb-4 text-center"
                                             style="border-color: rgba(0,26,158,0.1) !important;">
                                            <img src="{{ asset('storage/'.$product->product_image) }}"
                                                 class="img-fluid"
                                                 style="max-height: 320px; object-fit: contain; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.1));">
                                        </div>

                                        <h3>{{ $product->product_name }}</h3>
                                        <div class="modal-price mb-3">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </div>

                                        <div class="mb-4 d-flex gap-2 flex-wrap">
                                            <span class="badge rounded-pill px-3 py-2"
                                                  style="background: var(--mart-blue); font-size: 0.82rem;">
                                                <i class="fas fa-check-circle me-1"></i>
                                                Sisa Stok: {{ $product->stock }}
                                            </span>
                                            <span class="badge rounded-pill px-3 py-2"
                                                  style="background: var(--mart-red); font-size: 0.82rem;">
                                                {{ $product->category->category_name }}
                                            </span>
                                        </div>

                                        <h6 class="fw-bold text-uppercase mb-2"
                                            style="color: var(--mart-blue); font-size: 0.82rem; letter-spacing: 0.5px;">
                                            Deskripsi Produk
                                        </h6>
                                        <p class="text-muted"
                                           style="white-space: pre-line; line-height: 1.7; font-size: 0.93rem;">
                                            {{ $product->product_description }}
                                        </p>
                                    </div>

                                    {{-- KOLOM KANAN --}}
                                    <div class="col-md-6">
                                        <div class="rounded-4 h-100 p-4"
                                             style="background: rgba(240,244,255,0.7); backdrop-filter: blur(10px); border: 1px solid rgba(0,26,158,0.1);">

                                            <h5 class="fw-bold mb-4 pb-3"
                                                style="color: var(--mart-blue); border-bottom: 2px dashed rgba(0,26,158,0.15);">
                                                <i class="fas fa-clipboard-check me-2"></i>
                                                Konfirmasi Pesanan
                                            </h5>

                                            @auth
                                                @if(Auth::user()->address && Auth::user()->phone)

                                                    <div class="alert-custom-info p-3 mb-4 rounded-3">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-map-marker-alt fa-2x me-3"
                                                               style="color: var(--mart-blue);"></i>
                                                            <div>
                                                                <small class="fw-bold text-uppercase d-block mb-1"
                                                                       style="font-size: 0.72rem; letter-spacing: 0.5px;">
                                                                    Alamat Pengiriman:
                                                                </small>
                                                                <span class="d-block fw-bold text-dark">
                                                                    {{ Auth::user()->name }}
                                                                    ({{ Auth::user()->phone }})
                                                                </span>
                                                                <small class="text-muted">
                                                                    {{ Auth::user()->address }}
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="mt-4">
                                                        <button type="button"
                                                            class="btn-mart-red"
                                                            onclick="addToWebCart(
                                                                '{{ $product->product_code }}',
                                                                '{{ addslashes($product->product_name) }}',
                                                                {{ $product->price }},
                                                                {{ $product->stock }},
                                                                '{{ asset('storage/'.$product->product_image) }}'
                                                            )"
                                                            {{ $product->stock < 1 ? 'disabled' : '' }}>
                                                            <i class="fas fa-cart-plus me-2"></i>
                                                            {{ $product->stock < 1 ? 'MAAF, STOK HABIS' : 'TAMBAH KE KERANJANG' }}
                                                        </button>
                                                    </div>

                                                @else
                                                    <div class="text-center py-5">
                                                        <i class="fas fa-map-marked-alt fa-3x text-warning mb-3"></i>
                                                        <h5 class="fw-bold text-dark">Data Pengiriman Belum Lengkap</h5>
                                                        <p class="text-muted mb-4">
                                                            Mohon lengkapi alamat dan nomor telepon Anda terlebih dahulu.
                                                        </p>
                                                        <a href="{{ route('customer.profile') }}"
                                                           class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm">
                                                            Lengkapi Profil Sekarang
                                                        </a>
                                                    </div>
                                                @endif

                                            @else
                                                <div class="text-center py-5">
                                                    <i class="fas fa-user-lock fa-3x text-secondary opacity-50 mb-3"></i>
                                                    <h5 class="fw-bold text-dark">Anda Belum Masuk</h5>
                                                    <p class="text-muted mb-4">
                                                        Silakan masuk ke akun Anda untuk melakukan pembelian.
                                                    </p>
                                                    <a href="{{ route('login') }}"
                                                       class="btn-mart-blue text-decoration-none d-inline-block px-5 py-2"
                                                       style="border-radius: 12px;">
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
            @endforeach
        </div>
    @endif

</div>
@endsection