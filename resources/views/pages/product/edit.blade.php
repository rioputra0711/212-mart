@extends('layouts.app')

@section('content')
<style>
    /* TEMA SAGE GREEN - EDIT PRODUK */
    :root {
        --primary-sage: #6E9075;
        --primary-dark: #374A50;
        --bg-soft: #F9FBF7;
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
        width: 40px;
        height: 3px;
        background-color: var(--primary-sage);
        margin-top: 5px;
        border-radius: 2px;
    }

    /* Card Styling */
    .card-sage-edit {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(110, 144, 117, 0.1);
        overflow: hidden;
    }

    .card-header-sage {
        background-color: var(--primary-sage);
        color: white;
        padding: 20px 30px;
        border: none;
    }

    .card-header-sage h5 {
        font-weight: 700;
        margin: 0;
        letter-spacing: 0.5px;
    }

    /* Form Styling */
    .form-label {
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 2px solid #f1f3f5;
        padding: 12px 15px;
        transition: all 0.3s ease;
        background-color: #fcfcfc;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-sage);
        box-shadow: 0 0 0 4px rgba(110, 144, 117, 0.1);
        background-color: #fff;
    }

    .form-control[readonly] {
        background-color: #e9ecef;
        cursor: not-allowed;
        color: #6c757d;
    }

    /* Image Preview */
    .current-image-preview {
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        border: 3px solid #fff;
    }

    /* Button Custom */
    .btn-sage {
        background-color: var(--primary-sage);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 700;
        transition: all 0.3s;
        box-shadow: 0 4px 6px rgba(110, 144, 117, 0.2);
    }

    .btn-sage:hover {
        background-color: var(--primary-dark);
        color: white;
        transform: translateY(-2px);
    }

    .btn-cancel {
        background-color: #f8f9fa;
        color: #6c757d;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 10px 25px;
        font-weight: 700;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background-color: #e9ecef;
        color: var(--primary-dark);
    }
</style>

<div class="content-header">
    <div class="container-fluid">
        <h1 class="page-title">Edit Produk</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="card card-sage-edit">
                    <div class="card-header-sage">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-box-open mr-3 fa-lg"></i>
                            <h5>Informasi Detail Produk</h5>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('product.update', $product->product_code) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group mb-4">
                                        <label class="form-label">Kode Produk</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0" style="border-radius: 12px 0 0 12px;">
                                                    <i class="fas fa-lock text-muted"></i>
                                                </span>
                                            </div>
                                            <input type="text" class="form-control border-left-0" value="{{ $product->product_code }}" readonly style="border-radius: 0 12px 12px 0;">
                                        </div>
                                        <small class="text-muted mt-2 d-block">Identitas unik produk tidak dapat diubah.</small>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label class="form-label">Nama Produk</label>
                                        <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror" 
                                               value="{{ old('product_name', $product->product_name) }}" placeholder="Masukkan nama produk">
                                        @error('product_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <label class="form-label">Kategori Produk</label>
                                        <select name="category_code" class="form-control @error('category_code') is-invalid @enderror">
                                            <option value="">Pilih Kategori</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->category_code }}" 
                                                    {{ old('category_code', $product->category_code) == $cat->category_code ? 'selected' : '' }}>
                                                    {{ $cat->category_name }} ({{ $cat->category_code }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <label class="form-label">Deskripsi Produk</label>
                                        <textarea name="product_description" class="form-control @error('product_description') is-invalid @enderror" 
                                                  rows="5" placeholder="Jelaskan spesifikasi detail produk...">{{ old('product_description', $product->product_description) }}</textarea>
                                        @error('product_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group mb-4">
                                                <label class="form-label">Harga (Rp)</label>
                                                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" 
                                                       value="{{ old('price', $product->price) }}">
                                                @error('price')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-4">
                                                <label class="form-label">Stok</label>
                                                <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" 
                                                       value="{{ old('stock', $product->stock) }}">
                                                @error('stock')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label class="form-label">Gambar Produk</label>
                                        @if($product->product_image)
                                            <div class="mb-3 text-center p-3 bg-light rounded-3">
                                                <p class="small text-muted mb-2">Gambar Saat Ini:</p>
                                                <img src="{{ asset('storage/' . $product->product_image) }}" width="200" class="current-image-preview img-fluid">
                                            </div>
                                        @endif
                                        <div class="custom-file">
                                            <input type="file" name="product_image" class="form-control @error('product_image') is-invalid @enderror">
                                        </div>
                                        <small class="text-muted mt-2 d-block">
                                            <i class="fas fa-info-circle mr-1"></i> Kosongkan jika tidak ingin mengubah gambar.
                                        </small>
                                        @error('product_image')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-end align-items-center">
                                <a href="{{ route('product.index') }}" class="btn btn-cancel mr-3">
                                    <i class="fas fa-times mr-1"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-sage">
                                    <i class="fas fa-save mr-1"></i> Simpan Perubahan Produk
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection