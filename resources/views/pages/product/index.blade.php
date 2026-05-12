@extends('layouts.app')

@section('content')
<style>
    /* TEMA SAGE GREEN - MANAJEMEN PRODUK */
    :root {
        --primary-sage: #6E9075;
        --primary-dark: #374A50;
        --bg-soft: #F9FBF7;
    }

    /* Card Styling */
    .card-sage {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(110, 144, 117, 0.1);
        overflow: hidden;
    }

    .card-sage .card-header {
        background-color: #fff;
        border-bottom: 2px solid var(--bg-soft);
        padding: 20px;
    }

    /* Judul Halaman */
    .page-title {
        color: var(--primary-dark);
        font-weight: 700;
        position: relative;
        display: inline-block;
        margin-bottom: 20px;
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

    /* Button Custom */
    .btn-sage {
        background-color: var(--primary-sage);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-sage:hover {
        background-color: var(--primary-dark);
        color: white;
        transform: translateY(-2px);
    }

    /* Table Styling */
    .table-custom thead th {
        background-color: var(--bg-soft);
        color: var(--primary-dark);
        border: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        padding: 15px;
    }

    .table-custom tbody td {
        vertical-align: middle;
        padding: 15px;
        color: var(--primary-dark);
    }

    .badge-sage {
        background-color: var(--primary-sage);
        color: white;
        padding: 5px 10px;
        border-radius: 6px;
        font-weight: 600;
    }

    .img-product-preview {
        border-radius: 10px;
        object-fit: cover;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    /* Modal Styling */
    .modal-content {
        border-radius: 15px;
        border: none;
    }

    .modal-header {
        background-color: var(--primary-sage);
        color: white;
        border-radius: 15px 15px 0 0;
    }

    .modal-header .close {
        color: white;
        text-shadow: none;
        opacity: 0.8;
    }

    .form-control, .form-control-file {
        border-radius: 8px;
        border: 1px solid #e1e5e1;
    }

    .form-control:focus {
        border-color: var(--primary-sage);
        box-shadow: 0 0 0 0.2rem rgba(110, 144, 117, 0.15);
    }
</style>

<div class="content-header">
    <div class="container-fluid">
        <h1 class="page-title">Manajemen Produk</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 10px;">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card card-sage shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-weight-bold text-dark">Daftar Produk</h5>
                <button type="button" class="btn btn-sage ml-auto" data-toggle="modal" data-target="#modalTambah">
                    <i class="fas fa-plus-circle mr-1"></i> Tambah Produk
                </button>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-custom m-0">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Kode</th> 
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th class="text-center">Stok</th>
                                <th>Gambar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $key => $product)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td><span class="badge badge-sage">{{ $product->product_code }}</span></td>
                                <td class="font-weight-bold">{{ $product->product_name }}</td>
                                <td>
                                    <span class="text-muted small">
                                        <i class="fas fa-tag mr-1"></i> {{ $product->category->category_name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="text-success font-weight-bold">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $product->stock < 5 ? 'badge-danger' : 'badge-light' }} border">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td>
                                    <img src="{{ asset('storage/' . $product->product_image) }}" width="60" height="60" class="img-product-preview" alt="Produk">
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('product.edit', $product->product_code) }}" class="btn btn-sm btn-outline-warning mr-2" style="border-radius: 6px;">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('product.destroy', $product->product_code) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->product_name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 6px;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @if($products->isEmpty())
                <div class="card-body text-center py-5">
                    <i class="fas fa-box-open fa-4x text-light mb-3"></i>
                    <p class="text-muted">Belum ada produk yang terdaftar.</p>
                </div>
            @endif
        </div>
    </div>
</section>

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-plus-circle mr-2"></i> Tambah Produk Baru
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-dark">Nama Produk</label>
                                <input type="text" name="product_name" class="form-control" placeholder="Contoh: iPhone 15 Pro" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-dark">Kategori Produk</label>
                                <select name="category_code" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->category_code }}">
                                            {{ $cat->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Kode produk dibuat otomatis berdasarkan kategori.</small>
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-dark">Harga (Rp)</label>
                                <input type="number" name="price" class="form-control" placeholder="15000000" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-dark">Stok Awal</label>
                                <input type="number" name="stock" class="form-control" placeholder="10" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-dark">Gambar Produk</label>
                                <input type="file" name="product_image" class="form-control-file p-1 border w-100" required style="border-radius: 8px;">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark">Deskripsi Produk</label>
                                <textarea name="product_description" class="form-control" rows="4" placeholder="Jelaskan detail spesifikasi produk..." required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light px-4" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" class="btn btn-sage px-4">Simpan Produk</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection