<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>212 Mart - Belanja Groceries Hemat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        :root {
            --alfa-red: #DA251D;
            --alfa-yellow: #F4A51C;
            --alfa-dark: #333333;
            --bg-body: #F4F6F9;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--bg-body);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main { flex: 1; }

        /* 1. TOP BAR */
        .top-bar {
            background-color: #ffffff;
            font-size: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #eeeeee;
        }
        .top-bar a {
            color: #6c757d;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 600;
        }
        .top-bar a:hover { color: var(--alfa-red); }

        /* 2. MIDDLE BAR */
        .middle-bar {
            background-color: var(--alfa-red);
            padding: 12px 0;
        }

        .navbar-brand {
            display: block;
            text-decoration: none;
        }

        .logo-wrapper {
            background-color: #ffffff;
            padding: 5px 12px;
            border-radius: 8px;
            display: inline-block;
        }
        .logo-wrapper img {
            max-height: 35px;
            width: auto;
            object-fit: contain;
        }

        .search-form .form-control {
            border: none;
            border-radius: 8px 0 0 8px;
            padding: 12px 15px;
            font-size: 14px;
        }
        .search-form .form-control:focus { box-shadow: none; }
        .search-form .btn-search {
            background-color: #ffffff;
            color: var(--alfa-red);
            border: none;
            border-radius: 0 8px 8px 0;
            padding: 0 20px;
            font-size: 16px;
        }
        .search-form .btn-search:hover { background-color: #f1f1f1; }

        .btn-outline-theme {
            color: #ffffff;
            border: 1px solid #ffffff;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
        }
        .btn-outline-theme:hover {
            background-color: #ffffff;
            color: var(--alfa-red);
        }
        .btn-theme {
            background-color: var(--alfa-yellow);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
        }
        .btn-theme:hover {
            background-color: #e09612;
            color: #ffffff;
        }

        .btn-user {
            background: transparent;
            border: none;
            color: #ffffff;
            font-weight: 700;
        }
        .btn-user:hover { color: #f8f9fa; }

        /* 3. BOTTOM BAR */
        .bottom-bar {
            background-color: #ffffff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.03);
            border-bottom: 1px solid #e0e0e0;
        }
        .category-btn {
            background-color: transparent;
            color: var(--alfa-red);
            font-weight: 800;
            padding: 15px 25px;
            border-radius: 0;
            border: none;
            border-right: 1px solid #eeeeee;
            display: flex;
            align-items: center;
            gap: 10px;
            height: 100%;
        }
        .category-btn:hover { color: #b91d17; }

        .bottom-bar .nav-link {
            color: var(--alfa-dark) !important;
            font-weight: 600;
            padding: 15px 20px !important;
            font-size: 14px;
        }
        .bottom-bar .nav-link:hover { color: var(--alfa-red) !important; }

        footer {
            background-color: #ffffff;
            border-top: 1px solid #eeeeee;
        }
    </style>
</head>
<body>

    <div class="top-bar d-none d-lg-block">
        <div class="container d-flex justify-content-between">
            <div class="text-dark fw-bold">
                <i class="fas fa-motorcycle" style="color: var(--alfa-red);"></i> Koperasi Syariah 212
            </div>
            <div>
                <a href="#"><i class="fas fa-mobile-alt me-1"></i> Download App</a>
                <a href="#"><i class="fas fa-question-circle me-1"></i> Bantuan</a>
                <a href="#"><i class="fas fa-map-marker-alt me-1"></i> Lacak Pesanan</a>
            </div>
        </div>
    </div>

    <div class="middle-bar sticky-top shadow-sm" style="z-index: 1030;">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-6 col-lg-2 d-flex align-items-center">
                    <a class="navbar-brand" href="{{ route('home-page') }}">
                        <div class="logo-wrapper shadow-sm">
                            <img src="{{ asset('images/212.png') }}" alt="212 Mart Logo">
                        </div>
                    </a>
                </div>

                {{-- FORM SEARCH YANG SUDAH BERFUNGSI --}}
                <div class="col-12 col-lg-5 mt-3 mt-lg-0 order-3 order-lg-2">
                    <form action="{{ route('home-page') }}" method="GET" class="search-form d-flex shadow-sm">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari produk, merk, atau kategori..."
                               value="{{ request('search') }}">
                        <button class="btn btn-search" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <div class="col-6 col-lg-5 text-end d-flex justify-content-end align-items-center gap-3 order-2 order-lg-3">
                    @if (Auth::check())

                        @if(Auth::user()->roles != 'ADMIN')
                            <!-- TOMBOL KERANJANG -->
                            <a href="#" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" class="text-white text-decoration-none fw-bold px-2 position-relative" style="font-size: 14px;">
                                <i class="fas fa-shopping-cart fa-lg me-1"></i> Keranjang
                                <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size: 0.7rem;">
                                    0
                                </span>
                            </a>

                            <a href="{{ route('customer.history') }}" class="text-white text-decoration-none fw-bold px-2 d-none d-sm-block" style="font-size: 14px;">
                                <i class="fas fa-shopping-bag fa-lg me-1"></i> Pesanan
                            </a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-user dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle fa-lg"></i>
                                <span class="d-none d-md-inline">{{ explode(' ', Auth::user()->name)[0] }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                                @if(Auth::user()->roles == 'ADMIN')
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt me-2 text-primary"></i> Admin Panel</a></li>
                                @else
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.profile') }}"><i class="fas fa-user-cog me-2 text-primary"></i> Pengaturan Akun</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger py-2" type="submit">
                                            <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>

                    @else
                        <a class="btn btn-outline-theme px-4 py-2" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-theme px-4 py-2 d-none d-sm-block shadow-sm" href="{{ route('register') }}">Daftar</a>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <div class="bottom-bar d-none d-lg-block">
        <div class="container d-flex p-0 align-items-center">
            <button class="category-btn">
                <i class="fas fa-th-large"></i> KATEGORI
            </button>
            <ul class="nav ms-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home-page') && !request('search') ? 'text-danger fw-bold' : '' }}"
                       href="{{ route('home-page') }}">Beranda</a>
                </li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-tags text-danger me-1"></i> Promo</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Kebutuhan Dapur</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Snack & Minuman</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Kesehatan & Kecantikan</a></li>
            </ul>
        </div>
    </div>

    <!-- OFFCANVAS KERANJANG BELANJA -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header" style="background-color: var(--alfa-red); color: white;">
            <h5 class="offcanvas-title fw-bold" id="cartOffcanvasLabel">
                <i class="fas fa-shopping-cart me-2"></i> Keranjang Belanja
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div id="front-cart-items" class="flex-grow-1 overflow-auto pe-2">
                <!-- Item Keranjang Akan Muncul Disini via JS -->
            </div>
            <div class="border-top pt-3 mt-auto">
                <div class="d-flex justify-content-between mb-3">
                    <h5 class="fw-bold m-0">Total:</h5>
                    <h5 class="fw-bold m-0 text-danger" id="front-cart-total">Rp 0</h5>
                </div>
                <button class="btn btn-theme w-100 py-3 fw-bold shadow-sm"
                        id="btn-front-checkout"
                        onclick="checkoutWebCart()"
                        style="font-size: 1.1rem; background-color: var(--alfa-red);">
                    Lanjut ke Pembayaran <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>

    <main class="py-4">
        @yield('content')
    </main>

    <footer class="text-center py-4 mt-auto">
        <div class="container">
            <p class="mb-0 text-muted small">
                &copy; {{ date('Y') }} <strong>212 Mart</strong>. Belanja Groceries Hemat & Nyaman.
            </p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPT KERANJANG BELANJA WEB -->
    <script>
        let webCart = JSON.parse(localStorage.getItem('web_cart')) || [];

        function saveCart() {
            localStorage.setItem('web_cart', JSON.stringify(webCart));
            renderWebCart();
        }

        function addToWebCart(code, name, price, maxStock, image) {
            let existing = webCart.find(item => item.product_code === code);

            if (existing) {
                if (existing.qty < maxStock) {
                    existing.qty += 1;
                    alert(name + ' ditambahkan ke keranjang!');
                } else {
                    alert('Maaf, stok tidak mencukupi!');
                }
            } else {
                webCart.push({
                    product_code: code,
                    name: name,
                    price: price,
                    qty: 1,
                    maxStock: maxStock,
                    image: image
                });
                alert(name + ' ditambahkan ke keranjang!');
            }
            saveCart();

            $('.modal').modal('hide');
            var cartOffcanvas = new bootstrap.Offcanvas(document.getElementById('cartOffcanvas'));
            cartOffcanvas.show();
        }

        function changeWebQty(index, amount) {
            let item = webCart[index];
            let newQty = item.qty + amount;

            if (newQty > 0 && newQty <= item.maxStock) {
                item.qty = newQty;
                saveCart();
            } else if (newQty > item.maxStock) {
                alert('Stok maksimum adalah ' + item.maxStock);
            }
        }

        function removeWebItem(index) {
            if (confirm('Hapus item ini dari keranjang?')) {
                webCart.splice(index, 1);
                saveCart();
            }
        }

        function renderWebCart() {
            let html = '';
            let total = 0;
            let totalItems = 0;

            if (webCart.length === 0) {
                html = `
                    <div class="text-center text-muted mt-5">
                        <i class="fas fa-shopping-basket fa-4x mb-3 opacity-25"></i>
                        <p>Keranjang Anda masih kosong.</p>
                    </div>`;
                document.getElementById('btn-front-checkout').disabled = true;
            } else {
                webCart.forEach((item, index) => {
                    let subtotal = item.price * item.qty;
                    total += subtotal;
                    totalItems += item.qty;

                    html += `
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <img src="${item.image}" alt="${item.name}" class="rounded border"
                             style="width: 60px; height: 60px; object-fit: contain; padding: 2px;">
                        <div class="ms-3 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.9rem;">${item.name}</h6>
                                <button class="btn btn-link text-danger p-0 ms-2" onclick="removeWebItem(${index})">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                            <div class="text-muted small mb-2">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="input-group input-group-sm" style="width: 90px;">
                                    <button class="btn btn-outline-secondary" type="button" onclick="changeWebQty(${index}, -1)">-</button>
                                    <input type="text" class="form-control text-center fw-bold px-0" value="${item.qty}" readonly>
                                    <button class="btn btn-outline-secondary" type="button" onclick="changeWebQty(${index}, 1)">+</button>
                                </div>
                                <div class="fw-bold text-dark">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</div>
                            </div>
                        </div>
                    </div>`;
                });
                document.getElementById('btn-front-checkout').disabled = false;
            }

            document.getElementById('front-cart-items').innerHTML = html;
            document.getElementById('front-cart-total').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);

            let badge = document.getElementById('cart-badge');
            if (badge) {
                badge.innerText = totalItems;
                badge.style.display = totalItems > 0 ? 'inline-block' : 'none';
            }
        }

        function checkoutWebCart() {
            if (webCart.length === 0) return;

            @if(!Auth::check())
                alert('Silakan login terlebih dahulu untuk checkout.');
                window.location.href = "{{ route('login') }}";
                return;
            @endif

            let btn = document.getElementById('btn-front-checkout');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Memproses...';
            btn.disabled = true;

            let notes = prompt("Tambahkan catatan pesanan (opsional):", "");

            fetch('{{ route("order.store.cart") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ cart: webCart, notes: notes })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    localStorage.removeItem('web_cart');
                    window.location.href = data.redirect_url;
                } else {
                    alert('Gagal: ' + data.message);
                    btn.innerHTML = 'Lanjut ke Pembayaran <i class="fas fa-arrow-right ms-2"></i>';
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan sistem.');
                btn.innerHTML = 'Lanjut ke Pembayaran <i class="fas fa-arrow-right ms-2"></i>';
                btn.disabled = false;
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            renderWebCart();
        });
    </script>

    @yield('scripts')
</body>
</html>