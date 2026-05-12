@extends('layouts.front')

@section('content')
<style>
    /* KONFIGURASI WARNA (Sama dengan Index & History) */
    :root {
        --bg-body: #F9FBF7;
        --primary-sage: #6E9075;
        --primary-dark: #374A50;
        --text-main: #2C3E50;
    }

    body {
        background-color: var(--bg-body);
        font-family: 'Nunito', sans-serif;
    }

    /* TYPOGRAPHY */
    h3.page-title {
        color: var(--primary-dark);
        font-weight: 700;
        letter-spacing: 0.5px;
        position: relative;
        display: inline-block;
        margin-bottom: 0;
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

    /* CARD STYLING */
    .card-profile {
        border: none;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 40px rgba(110, 144, 117, 0.15);
        overflow: hidden;
    }

    .card-header-profile {
        background-color: var(--primary-sage);
        color: white;
        padding: 25px 30px;
        border-bottom: none;
    }

    .card-header-profile h5 {
        font-weight: 700;
        margin: 0;
        letter-spacing: 0.5px;
    }

    /* FORM INPUT STYLING */
    .form-label {
        font-weight: 600;
        color: var(--primary-dark);
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 10px;
        border: 2px solid #f1f3f5;
        padding: 12px 15px;
        font-size: 0.95rem;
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
        color: #6c757d;
        border-color: #dee2e6;
    }

    .text-muted {
        font-size: 0.85rem;
    }

    /* BUTTONS */
    .btn-sage-outline {
        color: var(--primary-sage);
        border: 2px solid var(--primary-sage);
        border-radius: 10px;
        font-weight: 600;
        padding: 8px 20px;
        transition: all 0.3s ease;
    }

    .btn-sage-outline:hover {
        background-color: var(--primary-sage);
        color: white;
    }

    .btn-sage {
        background-color: var(--primary-sage);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
        box-shadow: 0 4px 6px rgba(110, 144, 117, 0.3);
        transition: all 0.3s ease;
    }

    .btn-sage:hover {
        background-color: var(--primary-dark);
        color: white;
        transform: translateY(-2px);
    }

    /* ALERT STYLING */
    .alert-custom-success {
        background-color: #d1e7dd;
        border-color: #badbcc;
        color: #0f5132;
        border-radius: 10px;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h3 class="page-title">Profil Saya</h3>
                    <p class="text-muted mb-0 mt-2 small">Kelola informasi akun dan alamat pengiriman Anda.</p>
                </div>
                <a href="{{ route('home-page') }}" class="btn btn-sage-outline btn-sm">
                    <i class="fas fa-arrow-left me-2"></i> Kembali Belanja
                </a>
            </div>

            <div class="card card-profile">
                <div class="card-header-profile">
                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded-circle p-2 me-3 text-success d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <h5 class="mb-0">Edit Informasi Pengiriman</h5>
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    
                    @if(session('success'))
                        <div class="alert alert-custom-success alert-dismissible fade show mb-4 shadow-sm" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('customer.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" 
                                   value="{{ Auth::user()->name }}" placeholder="Nama sesuai KTP" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Email <small class="text-muted fw-normal">(Tidak dapat diubah)</small></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control border-start-0 ps-0" 
                                       value="{{ Auth::user()->email }}" readonly>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" 
                                   value="{{ Auth::user()->phone }}" 
                                   placeholder="Contoh: 081234567890" required>
                            <div class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle me-1"></i> Nomor ini akan dihubungi oleh kurir saat pengiriman.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat Pengiriman Lengkap <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="4" 
                                      placeholder="Nama Jalan, Nomor Rumah, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos..." required>{{ Auth::user()->address }}</textarea>
                            <div class="form-text text-muted mt-2">
                                <i class="fas fa-map-marked-alt me-1"></i> Pastikan alamat sedetail mungkin agar paket sampai tepat waktu.
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-sage btn-lg">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection