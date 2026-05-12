@extends('layouts.app')

@section('content')
<style>
    /* TEMA SAGE GREEN - MANAJEMEN USER */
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
        width: 50px;
        height: 3px;
        background-color: var(--primary-sage);
        margin-top: 5px;
        border-radius: 2px;
    }

    /* Card Styling */
    .card-sage-users {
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
        padding: 15px 20px;
        color: var(--primary-dark);
        border-bottom: 1px solid #f1f3f5;
    }

    /* Badges */
    .badge-role-admin {
        background-color: #f8d7da;
        color: #842029;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.75rem;
    }

    .badge-role-customer {
        background-color: #d1e7dd;
        color: #0f5132;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.75rem;
    }

    /* Action Buttons */
    .btn-delete-user {
        color: #dc3545;
        background-color: transparent;
        border: 1px solid #f5c2c7;
        border-radius: 8px;
        padding: 5px 10px;
        transition: all 0.3s;
    }

    .btn-delete-user:hover {
        background-color: #dc3545;
        color: #fff;
    }

    .user-name {
        font-weight: 700;
        color: var(--primary-dark);
    }
</style>

<div class="content-header">
    <div class="container-fluid">
        <h1 class="page-title">Manajemen Pengguna</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 15px;">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 15px;">
                <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card card-sage-users shadow-sm">
            <div class="card-header-sage">
                <div class="d-flex align-items-center">
                    <i class="fas fa-users-cog mr-2 text-sage"></i>
                    <h5>Daftar Akun Terdaftar</h5>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-custom m-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="60">No</th>
                                <th>Informasi Pengguna</th>
                                <th>Kontak</th>
                                <th class="text-center">Hak Akses</th>
                                <th>Tanggal Bergabung</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $key => $user)
                            <tr>
                                <td class="text-center text-muted small">{{ $key + 1 }}</td>
                                
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                            <i class="fas fa-user text-muted"></i>
                                        </div>
                                        <div>
                                            <div class="user-name">{{ $user->name }}</div>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                
                                <td>
                                    @if($user->phone)
                                        <span class="small"><i class="fab fa-whatsapp text-success mr-1"></i> {{ $user->phone }}</span>
                                    @else
                                        <span class="text-muted small">- Tidak ada nomor -</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($user->roles == 'ADMIN')
                                        <span class="badge-role-admin">ADMIN</span>
                                    @else
                                        <span class="badge-role-customer">CUSTOMER</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="small text-muted">
                                        <i class="far fa-calendar-alt mr-1"></i> {{ $user->created_at->format('d M Y') }}
                                    </span>
                                </td>
                                
                                <td class="text-center">
                                    @if($user->id != auth()->id()) 
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete-user" title="Hapus User">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge badge-light border text-muted px-3 py-1" style="border-radius: 10px; font-size: 0.7rem;">
                                            <i class="fas fa-user-shield mr-1"></i> LOGIN SAAT INI
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($users->isEmpty())
                <div class="card-body text-center py-5">
                    <i class="fas fa-user-slash fa-4x text-light mb-3"></i>
                    <p class="text-muted">Tidak ada pengguna yang ditemukan.</p>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection