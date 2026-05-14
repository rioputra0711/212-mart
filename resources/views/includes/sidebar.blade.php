<style>
    /* CUSTOM STYLE SIDEBAR SAGE GREEN */
    
    /* Ganti warna sidebar default AdminLTE */
    .main-sidebar.sidebar-sage-custom {
        background-color: #2C3E50; /* Warna dasar gelap */
    }

    /* Logo Brand */
    .brand-link.sage-brand {
        background-color: #6E9075 !important; /* Sage Green */
        color: #fff !important;
        border-bottom: 1px solid #5A7860;
    }

    /* Warna Font Menu dan Ikon Secara Umum (Menjadi Putih) */
    .sidebar-sage-custom .nav-sidebar .nav-link {
        color: #ffffff !important;
    }

    .sidebar-sage-custom .nav-sidebar .nav-link i {
        color: #ffffff !important;
    }

    /* Menu Sidebar Aktif */
    .sidebar-sage-custom .nav-pills .nav-link.active, 
    .sidebar-sage-custom .nav-pills .show > .nav-link {
        background-color: #6E9075 !important; /* Sage Green */
        color: #fff !important;
        box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    }

    /* Hover Menu - Sedikit transparan agar tetap ada efek feedback */
    .sidebar-sage-custom .nav-pills .nav-link:not(.active):hover {
        background-color: rgba(110, 144, 117, 0.3); /* Sage transparan */
        color: #ffffff !important;
    }

    /* Garis Pemisah Custom */
    .sage-divider {
        border-top: 1px solid #455a64;
        margin: 10px 0;
    }
    
    .nav-header {
        color: #A5C4A9 !important; /* Judul section tetap hijau muda agar ada hierarki */
        font-weight: bold;
    }

    .sidebar-sage-custom .user-panel .info .text-muted {
    color: #ffffff !important;
}
</style>

<aside class="main-sidebar sidebar-dark-primary sidebar-sage-custom elevation-4">
    
    <a href="{{ route('admin.dashboard') }}" class="brand-link sage-brand text-center">
        <span class="brand-text font-weight-bold">
            <i class="fas fa-leaf mr-2"></i> Admin Panel
        </span>
    </a>

    <div class="sidebar">
        
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center border-bottom-0">
            <div class="image">
                <img src="{{ asset('dist/img/nyonut.jpeg') }}" class="img-circle elevation-2" alt="User Image" style="width: 40px; height: 40px; object-fit: cover;">
            </div>
            <div class="info">
                <a href="#" class="d-block font-weight-bold text-white">{{ Auth::user()->name }}</a>
                <small class="text-white"><i class="fas fa-circle text-success text-xs mr-1"></i> Online</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <li class="nav-header">UTAMA</li>

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">DATA MASTER</li>

                <li class="nav-item">
                    <a href="{{ route('category.index') }}" class="nav-link {{ request()->routeIs('category.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tags"></i> <p>Kategori</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('product.index') }}" class="nav-link {{ request()->routeIs('product.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-box-open"></i>
                        <p>Produk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.stock') }}" class="nav-link {{ request()->routeIs('admin.stock') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cubes"></i> <p>Stok Barang</p>
                    </a>
                </li>

                <li class="nav-header">TRANSAKSI</li>

                <li class="nav-item">
                    <a href="{{ route('admin.orders') }}" class="nav-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-shopping-bag"></i>
                        <p>Pesanan Masuk</p>
                    </a>
                </li>

                <li class="nav-item">
    <a href="{{ route('admin.pos') }}" class="nav-link">
        <i class="fas fa-cash-register nav-icon"></i>
        <p>Kasir (POS)</p>
    </a>
</li>

                <li class="nav-header">PENGGUNA</li>

                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>User Terdaftar</p>
                    </a>
                </li>

                <div class="sage-divider"></div>

                <li class="nav-item">
                    <a href="{{ route('home-page') }}" target="_blank" class="nav-link bg-gradient-success">
                        <i class="nav-icon fas fa-store"></i>
                        <p>Lihat Toko</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>