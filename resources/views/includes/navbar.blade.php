<style>
    /* CSS Khusus Navbar Admin agar senada dengan Front */
    .navbar-sage-accent {
        background-color: #fff;
        border-bottom: 3px solid #6E9075; /* Garis Hijau Sage di bawah */
    }

    .text-sage {
        color: #6E9075 !important;
    }

    .btn-sage-sm {
        background-color: #6E9075;
        color: white;
        font-size: 0.85rem;
        padding: 5px 15px;
        border-radius: 20px;
        transition: all 0.3s;
    }

    .btn-sage-sm:hover {
        background-color: #374A50;
        color: white;
    }

    .nav-link {
        color: #374A50 !important; /* Warna teks ikon gelap */
        font-weight: 500;
    }

    .nav-link:hover {
        color: #6E9075 !important; /* Berubah hijau saat di-hover */
    }
</style>

<nav class="main-header navbar navbar-expand navbar-white navbar-light navbar-sage-accent shadow-sm">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars fa-lg"></i>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto align-items-center">

        <li class="nav-item d-none d-sm-inline-block mr-3">
            <span class="text-muted font-weight-bold">
                Hi, {{ Auth::user()->name ?? 'Admin' }}
            </span>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-link nav-link text-danger" onclick="return confirm('Yakin ingin keluar?');" title="Logout">
                    <i class="fas fa-sign-out-alt fa-lg"></i>
                </button>
            </form>
        </li>
    
    </ul>
</nav>