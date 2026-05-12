@extends('layouts.auth')

@section('content')
<style>
    /* Menggunakan variabel CSS yang sama agar konsisten */
    :root {
        --bg-color: #F1F5E9;
        --accent-light: #A5C4A9;
        --primary-color: #6E9075;
        --text-dark: #374A50;
    }

    body {
        background-color: var(--bg-color);
        font-family: 'Nunito', sans-serif;
    }

    .card-custom {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(110, 144, 117, 0.15);
        overflow: hidden;
    }

    .card-header-custom {
        background-color: var(--primary-color);
        color: white;
        text-align: center;
        padding: 30px 20px;
        border-bottom: none;
    }

    .card-header-custom h2 {
        font-weight: 700;
        margin: 0;
        font-size: 24px;
        letter-spacing: 1px;
    }

    .form-label {
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.9rem;
    }

    .form-control {
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        padding: 12px;
        background-color: #fcfcfc;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(110, 144, 117, 0.25);
    }

    .btn-sage {
        background-color: var(--primary-color);
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-weight: 700;
        color: white;
        transition: all 0.3s ease;
    }

    .btn-sage:hover {
        background-color: var(--text-dark);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(55, 74, 80, 0.3);
    }

    .link-custom {
        color: var(--primary-color);
        font-weight: 600;
        text-decoration: none;
    }

    .link-custom:hover {
        color: var(--text-dark);
        text-decoration: underline;
    }
</style>

<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            <div class="card card-custom">
                <div class="card-header-custom">
                    <h2><i class="fas fa-user-plus me-2"></i> Join Us</h2>
                    <p class="mb-0 text-white-50" style="font-size: 0.9rem;">Buat Akun Baru</p>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- 
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        </div> 
                        --}}

                        <button type="submit" class="btn btn-sage w-100 mb-3">
                            REGISTER
                        </button>

                        <div class="text-center mt-4">
                            <p class="text-muted small">Sudah Punya Akun? 
                                <a href="{{ route('login') }}" class="link-custom">Login Disini</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection