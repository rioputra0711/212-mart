@extends('layouts.app')

@section('content')
<style>
    /* TEMA DASHBOARD SAGE GREEN */
    :root {
        --sage-primary: #6E9075;
        --sage-dark: #374A50;
        --sage-light: #A5C4A9;
        --bg-soft: #F9FBF7;
    }

    .content-wrapper {
        background-color: var(--bg-soft);
    }

    /* Judul Halaman */
    .page-title {
        color: var(--sage-dark);
        font-weight: 700;
        position: relative;
        display: inline-block;
    }

    .page-title::after {
        content: '';
        display: block;
        width: 50px;
        height: 3px;
        background-color: var(--sage-primary);
        margin-top: 5px;
        border-radius: 2px;
    }

    /* Custom Small Box */
    .small-box-custom {
        border-radius: 15px;
        overflow: hidden;
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        color: #fff !important;
    }

    .small-box-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }

    .small-box-custom .inner h3 {
        font-weight: 800;
        font-size: 2.2rem;
    }

    .small-box-custom .inner p {
        font-weight: 600;
        font-size: 1rem;
        opacity: 0.9;
    }

    /* Warna Gradasi Kotak */
    .bg-sage-gradient { background: linear-gradient(135deg, #6E9075 0%, #4E6A54 100%); }
    .bg-slate-gradient { background: linear-gradient(135deg, #374A50 0%, #243135 100%); }
    .bg-moss-gradient { background: linear-gradient(135deg, #8DA47E 0%, #6B7D5F 100%); }
    .bg-earth-gradient { background: linear-gradient(135deg, #A5C4A9 0%, #7B967E 100%); }

    .small-box-footer-custom {
        background-color: rgba(0,0,0,0.1);
        color: rgba(255,255,255,0.8) !important;
        padding: 8px 0;
        text-align: center;
        display: block;
        text-decoration: none !important;
        transition: background 0.3s;
    }

    .small-box-footer-custom:hover {
        background-color: rgba(0,0,0,0.2);
        color: #fff !important;
    }

    .breadcrumb-item a {
        color: var(--sage-primary);
    }
</style>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="page-title m-0">Statistik Toko</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Admin</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-lg-3 col-6">
                <div class="small-box small-box-custom bg-sage-gradient shadow-sm">
                    <div class="inner">
                        <h3>{{ $totalOrder ?? 0 }}</h3>
                        <p>Pesanan Masuk</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart" style="opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('admin.orders') }}" class="small-box-footer-custom">
                        Detail Pesanan <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box small-box-custom bg-slate-gradient shadow-sm">
                    <div class="inner">
                        <h3>{{ $totalProduct ?? 0 }}</h3>
                        <p>Daftar Produk</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-box-open" style="opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('product.index') }}" class="small-box-footer-custom">
                        Kelola Produk <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box small-box-custom bg-moss-gradient shadow-sm">
                    <div class="inner">
                        <h3>{{ $totalUser ?? 0 }}</h3>
                        <p>Akun Terdaftar</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users" style="opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('users.index') }}" class="small-box-footer-custom">
                        Daftar Akun <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box small-box-custom bg-earth-gradient shadow-sm">
                    <div class="inner">
                        <h3>{{ $totalCategory ?? 0 }}</h3>
                        <p>Kategori Produk</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-tags" style="opacity: 0.3;"></i>
                    </div>
                    <a href="{{ route('category.index') }}" class="small-box-footer-custom">
                        Lihat Kategori <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body text-center py-5">
                        <h5 class="text-muted">Selamat Datang di Panel Kendali {{ Auth::user()->name }}!</h5>
                        <p class="mb-0">Gunakan menu di sebelah kiri untuk mengelola toko online Anda.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection