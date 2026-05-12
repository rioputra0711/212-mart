@extends('layouts.app')

@section('content')
<style>
    /* TEMA SAGE GREEN - EDIT KATEGORI */
    :root {
        --primary-sage: #6E9075;
        --primary-dark: #374A50;
        --bg-soft: #F9FBF7;
    }

    .content-wrapper {
        background-color: var(--bg-soft);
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

    /* Tipografi Judul Halaman */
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

    /* Form Styling */
    .form-label {
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 12px;
        border: 2px solid #f1f3f5;
        padding: 12px 15px;
        transition: all 0.3s ease;
        background-color: #fcfcfc;
    }

    .form-control:focus {
        border-color: var(--primary-sage);
        box-shadow: 0 0 0 4px rgba(110, 144, 117, 0.1);
        background-color: #fff;
    }

    .form-control[readonly] {
        background-color: #e9ecef;
        cursor: not-allowed;
        color: #6c757d;
    }

    /* Button Custom */
    .btn-sage {
        background-color: var(--primary-sage);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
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
        <h1 class="page-title">Edit Kategori</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card card-sage-edit">
                    <div class="card-header-sage">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-edit mr-3"></i>
                            <h5>Ubah Informasi Kategori</h5>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('category.update', $category->category_code) }}" method="POST">
                            @csrf
                            @method('PUT') 

                            <div class="form-group mb-4">
                                <label class="form-label">Kode Kategori</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0" style="border-radius: 12px 0 0 12px;">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control border-left-0" value="{{ $category->category_code }}" readonly style="border-radius: 0 12px 12px 0;">
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fas fa-info-circle mr-1"></i> Kode kategori bersifat permanen dan tidak dapat diubah.
                                </small>
                            </div>

                            <div class="form-group mb-5">
                                <label class="form-label">Nama Kategori</label>
                                <input type="text" name="category_name" class="form-control @error('category_name') is-invalid @enderror" 
                                       value="{{ old('category_name', $category->category_name) }}" 
                                       placeholder="Masukkan nama kategori baru" required>
                                @error('category_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('category.index') }}" class="btn btn-cancel">
                                    <i class="fas fa-times mr-1"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-sage">
                                    <i class="fas fa-save mr-1"></i> Perbarui Kategori
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted small">
                        Pastikan nama kategori belum pernah digunakan sebelumnya untuk menghindari duplikasi.
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection