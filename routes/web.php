<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. GUEST ROUTES (Bisa diakses tanpa login)
// ==========================================

// Halaman utama marketplace (sisi pembeli)
Route::get('/', [FrontController::class, 'index'])->name('home-page');

// Route Login
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('login');
    Route::post('/login', 'login');
});

// Route Register
Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'index')->name('register');
    Route::post('/register', 'register');
});


// ==========================================
// 2. AUTH ROUTES (Harus login terlebih dahulu)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Proses Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // --- CUSTOMER AREA (Halaman Customer / Pembeli) ---
    // --------------------------------------------------
    
    // 1. Halaman Profil (Untuk isi Alamat & No HP)
    Route::get('/profile', [FrontController::class, 'profile'])->name('customer.profile');
    
    // 2. Proses Simpan Profil
    Route::put('/profile', [FrontController::class, 'updateProfile'])->name('customer.profile.update');

    // 3. Proses Pesan Barang (Checkout)
    Route::post('/order', [FrontController::class, 'store'])->name('order.store');
    
    // 4. Riwayat Pesanan Customer
    Route::get('/history', [FrontController::class, 'history'])->name('customer.history');

    // 5. Halaman Pembayaran Midtrans Customer
    Route::get('/order/{order_code}/pay', [OrderController::class, 'pay'])->name('customer.order.pay');

    // 6. Redirect Sukses Pembayaran (BARU - Dipindah ke sini)
    Route::get('/customer/payment-success/{order_code}', [OrderController::class, 'paymentSuccess'])->name('customer.payment.success');

    Route::put('/order/{order_code}/cancel', [OrderController::class, 'cancel'])->name('customer.order.cancel');


    // --- ADMIN AREA (Grup dengan prefix '/admin') ---
    // ------------------------------------------------
    Route::prefix('admin')->group(function () {
        
        // Dashboard Admin
        Route::get('/', function () {
            $totalProduct = \App\Models\Product::count();
            $totalOrder = \App\Models\Order::count();
            $totalUser = \App\Models\User::where('roles', 'USER')->count();
            $totalCategory = \App\Models\Category::count();

            return view('pages.dashboard', compact('totalProduct', 'totalOrder', 'totalUser', 'totalCategory')); 
        })->name('admin.dashboard');

        // CRUD Produk
        Route::resource('product', ProductController::class);

        // CRUD Kategori
        Route::resource('category', CategoryController::class);

        // --- MANAJEMEN USER ---
        // Ini untuk menampilkan daftar user & hapus user
        Route::resource('users', UserController::class)->only(['index', 'destroy']);

        // --- MANAJEMEN PESANAN (ADMIN) ---
        Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
        Route::put('/orders/{order_code}/status', [OrderController::class, 'updateStatus'])->name('order.status');
        Route::delete('/orders/{order_code}', [OrderController::class, 'destroy'])->name('order.destroy');
        Route::post('/order/cart/checkout', [\App\Http\Controllers\OrderController::class, 'storeCart'])->name('order.store.cart');

        // --- MANAJEMEN STOK ---
        Route::get('/stock', [ProductController::class, 'stockIndex'])->name('admin.stock');
        Route::post('/stock/update/{id}', [ProductController::class, 'updateStock'])->name('admin.stock.update');

        // --- FITUR KASIR (POS) ---
        Route::get('/pos', [\App\Http\Controllers\PosController::class, 'index'])->name('admin.pos');
        Route::post('/pos/checkout', [\App\Http\Controllers\PosController::class, 'checkout'])->name('admin.pos.checkout');
        
        // RUTE BARU UNTUK UPDATE STATUS MIDTRANS
        Route::post('/pos/payment-success', [\App\Http\Controllers\PosController::class, 'paymentSuccess'])->name('admin.pos.success');
        
    });
});