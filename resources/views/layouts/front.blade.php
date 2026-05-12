<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Marketplace - Rio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        /* GLOBAL SAGE THEME */
        :root {
            --primary-sage: #6E9075;
            --primary-dark: #374A50;
            --bg-body: #F9FBF7;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--bg-body);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }

        /* NAVBAR STYLING */
        .navbar {
            background-color: #ffffff;
            border-bottom: 3px solid var(--primary-sage); /* Aksen garis bawah */
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-dark) !important;
            letter-spacing: 0.5px;
            font-size: 1.3rem;
        }

        .navbar-brand i {
            color: var(--primary-sage) !important;
        }

        .nav-link {
            color: var(--primary-dark) !important;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-sage) !important;
        }

        /* BUTTONS IN NAVBAR */
        .btn-sage-outline {
            color: var(--primary-sage);
            border: 2px solid var(--primary-sage);
            font-weight: 700;
            border-radius: 50px;
            padding: 6px 20px;
            transition: all 0.3s;
        }

        .btn-sage-outline:hover {
            background-color: var(--primary-sage);
            color: white;
        }

        .btn-sage {
            background-color: var(--primary-sage);
            color: white;
            border: none;
            font-weight: 700;
            border-radius: 50px;
            padding: 8px 25px;
            box-shadow: 0 4px 6px rgba(110, 144, 117, 0.3);
            transition: all 0.3s;
        }

        .btn-sage:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            color: white;
        }

        /* FOOTER */
        footer {
            background-color: #ffffff;
            border-top: 1px solid #e9ecef;
        }
        
        footer strong {
            color: var(--primary-dark);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home-page') }}">
                <i class="fa-solid fa-shop"></i></i> Natriography
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-3">
                    
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home-page') ? 'active' : '' }}" href="{{ route('home-page') }}">
                            Beranda
                        </a>
                    </li>

                    @if (Auth::check())
                        
                        {{-- HANYA TAMPILKAN MENU RIWAYAT JIKA BUKAN ADMIN --}}
                        @if(Auth::user()->roles != 'ADMIN')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('customer.history') ? 'active' : '' }}" href="{{ route('customer.history') }}">
                                    Riwayat
                                </a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle btn btn-light px-3 py-2 rounded-pill" href="#" role="button" data-bs-toggle="dropdown" style="background: #f8f9fa;">
                                <i class="fas fa-user-circle fa-lg me-1 text-secondary"></i> 
                                <span class="d-inline-block text-truncate" style="max-width: 100px; vertical-align: bottom;">
                                    {{ Auth::user()->name }}
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" style="border-radius: 15px; overflow: hidden;">
                                
                                {{-- LOGIKA MENU: Admin -> Dashboard, User -> Profil --}}
                                @if(Auth::user()->roles == 'ADMIN') 
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="fas fa-tachometer-alt me-2 text-primary"></i> Admin Panel
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('customer.profile') }}">
                                            <i class="fas fa-user-cog me-2 text-primary"></i> Profil Saya
                                        </a>
                                    </li>
                                @endif

                                <li><hr class="dropdown-divider my-1"></li>
                                
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger py-2" type="submit">
                                            <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-sage" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> Masuk
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <footer class="text-center py-4 mt-auto">
        <div class="container">
            <p class="mb-0 text-muted small">
                &copy; {{ date('Y') }} <strong>Junior Web Developer - Rio</strong>. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>