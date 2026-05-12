@extends('layouts.app')

@section('content')
<style>
    /* TEMA SAGE GREEN - MANAJEMEN STOK */
    :root {
        --primary-sage: #6E9075;
        --primary-dark: #374A50;
        --bg-soft: #F9FBF7;
        --danger-soft: #f8d7da;
        --danger-text: #842029;
    }

    .content-wrapper {
        background-color: var(--bg-soft);
    }

    /* Judul Halaman */
    .page-title {
        color: var(--primary-dark);
        font-weight: 700;
        position: relative;
        display: inline-block;
        margin-bottom: 25px;
    }

    .page-title::after {
        content: '';
        display: block;
        width: 50px;
        height: 3px;
        background-color: var(--primary-sage);
        margin-top: 5px;
        border-radius: 2px;
    }

    /* Card Styling */
    .card-sage-stock {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(110, 144, 117, 0.1);
        overflow: hidden;
    }

    .card-header-sage {
        background-color: #fff;
        border-bottom: 2px solid var(--bg-soft);
        padding: 20px 30px;
    }

    .card-header-sage h5 {
        font-weight: 700;
        color: var(--primary-dark);
        margin: 0;
    }

    /* Table Styling */
    .table-custom thead th {
        background-color: var(--bg-soft);
        color: var(--primary-dark);
        border: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        padding: 15px 20px;
    }

    .table-custom tbody td {
        vertical-align: middle;
        padding: 20px;
        color: var(--primary-dark);
        border-bottom: 1px solid #f1f3f5;
    }

    /* Badges */
    .badge-sage {
        background-color: var(--primary-sage);
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
    }

    .badge-low-stock {
        background-color: var(--danger-soft);
        color: var(--danger-text);
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    /* Form Elements */
    .form-control-stock {
        border-radius: 10px;
        border: 2px solid #e1e5e1;
        padding: 8px 12px;
        transition: all 0.3s;
        text-align: center;
        font-weight: 700;
        color: var(--primary-dark);
    }

    .form-control-stock:focus {
        border-color: var(--primary-sage);
        box-shadow: 0 0 0 4px rgba(110, 144, 117, 0.1);
        outline: none;
    }

    /* Button Custom */
    .btn-sage-update {
        background-color: var(--primary-sage);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 8px 15px;
        font-weight: 700;
        transition: all 0.3s;
    }

    .btn-sage-update:hover {
        background-color: var(--primary-dark);
        color: white;
        transform: translateY(-2px);
    }

    .stock-number {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--primary-dark);
    }
</style>

<div class="content-header">
    <div class="container-fluid">
        <h1 class="page-title">Manajemen Stok</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle mr-2 fa-lg"></i>
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card card-sage-stock shadow-sm">
            <div class="card-header-sage">
                <div class="d-flex align-items-center">
                    <i class="fas fa-warehouse mr-2 text-sage"></i>
                    <h5>Update Stok Produk</h5>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-custom m-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="70">No</th>
                                <th width="150">Kode Produk</th> 
                                <th>Nama Produk</th>
                                <th width="200">Stok Saat Ini</th>
                                <th width="350">Update Jumlah Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $key => $product)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                
                                <td>
                                    <span class="badge badge-sage">{{ $product->product_code }}</span>
                                </td>
                                
                                <td class="font-weight-bold">{{ $product->product_name }}</td>
                                
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="stock-number mr-3">{{ $product->stock }}</span>
                                        @if($product->stock <= 5)
                                            <span class="badge-low-stock">
                                                <i class="fas fa-exclamation-triangle mr-1"></i> Menipis
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <form action="{{ route('admin.stock.update', $product->product_code) }}" method="POST">
                                        @csrf
                                        <div class="d-flex align-items-start">
                                            <div class="mr-2">
                                                <input type="number" name="penambahan" class="form-control-stock" 
                                                       placeholder="+ / -" style="width: 100px;" required>
                                            </div>
                                            <button type="submit" class="btn btn-sage-update">
                                                <i class="fas fa-sync-alt mr-1"></i> Update
                                            </button>
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-muted" style="font-size: 0.75rem; line-height: 1.2; display: block;">
                                                <i class="fas fa-info-circle mr-1"></i> Gunakan <strong>- (minus)</strong> untuk mengurangi stok.
                                            </small>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($products->isEmpty())
                <div class="card-body text-center py-5">
                    <i class="fas fa-boxes fa-4x text-light mb-3"></i>
                    <p class="text-muted">Tidak ada data produk untuk dikelola.</p>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection