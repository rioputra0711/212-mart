@extends('layouts.app')

@section('content')
<style>
    /* TEMA SAGE GREEN UNTUK ADMIN */
    :root {
        --primary-sage: #6E9075;
        --primary-dark: #374A50;
        --bg-light: #F9FBF7;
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
        border-bottom: 2px solid var(--bg-light);
        padding: 20px;
    }

    /* Typography */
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
        background-color: var(--bg-light);
        color: var(--primary-dark);
        border: none;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }

    .badge-sage {
        background-color: var(--primary-sage);
        color: white;
        padding: 5px 10px;
        border-radius: 6px;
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

    .form-control {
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
        <h1 class="page-title">Manajemen Kategori</h1>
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

        <div class="card card-sage">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-weight-bold text-dark">Daftar Kategori</h5>
                <button type="button" class="btn btn-sage ml-auto" data-toggle="modal" data-target="#modalTambah">
                    <i class="fas fa-plus-circle mr-1"></i> Tambah Kategori
                </button>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-custom m-0">
                        <thead>
                            <tr>
                                <th width="8%" class="text-center">No</th>
                                <th width="20%">Kode Kategori</th>
                                <th>Nama Kategori</th>
                                <th width="20%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $key => $category)
                            <tr>
                                <td class="text-center align-middle">{{ $key + 1 }}</td>
                                <td class="align-middle">
                                    <span class="badge badge-sage">{{ $category->category_code }}</span>
                                </td>
                                <td class="align-middle font-weight-bold text-dark">{{ $category->category_name }}</td>
                                
                                <td class="text-center align-middle">
                                    <div class="btn-group">
                                        <a href="{{ route('category.edit', $category->category_code) }}" class="btn btn-sm btn-outline-warning mr-2" style="border-radius: 6px;">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('category.destroy', $category->category_code) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
            @if($categories->isEmpty())
                <div class="card-body text-center py-5">
                    <img src="https://illustrations.popsy.co/emerald/box-empty.svg" alt="Empty" style="width: 150px;" class="mb-3">
                    <p class="text-muted">Belum ada data kategori tersedia.</p>
                </div>
            @endif
        </div>
    </div>
</section>

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="{{ route('category.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-tag mr-2"></i> Tambah Kategori Baru
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark">Kode Kategori (2 Digit)</label>
                        <input type="text" name="category_code" class="form-control" required placeholder="Contoh: 01" maxlength="2">
                        <small class="text-muted">Masukkan 2 digit angka unik untuk identitas kategori.</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Nama Kategori</label>
                        <input type="text" name="category_name" class="form-control" required placeholder="Contoh: Elektronik">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light px-4" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" class="btn btn-sage px-4">Simpan Kategori</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection