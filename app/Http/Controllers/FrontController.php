<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontController extends Controller
{
    /**
     * Menampilkan halaman utama marketplace.
     */
    public function index(Request $request)
{ 
    $query = Product::with('category');

    // Jika ada input search
    if ($request->filled('search')) {
        $keyword = $request->search;
        $query->where(function($q) use ($keyword) {
            $q->where('product_name', 'like', '%' . $keyword . '%')
              ->orWhere('product_description', 'like', '%' . $keyword . '%')
              ->orWhereHas('category', function($q2) use ($keyword) {
                  $q2->where('category_name', 'like', '%' . $keyword . '%');
              });
        });
    }

    $products = $query->get();
    $searchKeyword = $request->search ?? '';

    return view('pages.front.index', compact('products', 'searchKeyword')); 
}

    /**
     * Memproses transaksi pesanan dari pembeli.
     */
    public function store(Request $request)
    { 
        // 1. Pastikan User Login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $user = Auth::user();

        // --- PROTEKSI: ADMIN DILARANG BELANJA ---
        if ($user->roles == 'ADMIN') {
            return redirect()->back()->with('error', 'Admin tidak diperbolehkan melakukan pemesanan!');
        }

        // 2. Validasi Input
        $request->validate([ 
            'product_code' => 'required|exists:products,product_code', 
            'total_item'   => 'required|numeric|min:1', 
        ]); 

        // 3. Cek apakah Profil Customer sudah lengkap
        if (empty($user->address) || empty($user->phone)) {
            return redirect()->route('customer.profile')->with('error', 'Mohon lengkapi alamat dan nomor telepon di profil Anda sebelum memesan!');
        }

        // 4. Ambil Data Produk
        $product = Product::where('product_code', $request->product_code)->firstOrFail(); 

        // Cek Stok Realtime
        if ($product->stock < $request->total_item) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi!');
        }

        // 5. LOGIKA KODE PESANAN 8 DIGIT
        // Tambahkan withTrashed() agar pesanan yang sudah dihapus admin tetap dihitung antreannya
        $jumlahTerbeli = Order::withTrashed()->where('product_code', $product->product_code)->count();
        $urutanBeli = $jumlahTerbeli + 1;
        $suffixUrutan = str_pad($urutanBeli, 3, '0', STR_PAD_LEFT);
        
        // Tambahkan fungsi time() agar kodenya 100% unik setiap detik (Sangat disukai Midtrans)
        $finalOrderCode = $product->product_code . $suffixUrutan . '-' . time();

        // 6. Simpan ke tabel order
        Order::create([ 
            'order_code'   => $finalOrderCode,
            'user_id'      => $user->id,
            'product_code' => $product->product_code, 
            'name'         => $user->name,
            'email'        => $user->email,
            'address'      => $user->address,
            'notes'        => $request->notes, 
            'total_item'   => $request->total_item, 
            'total_price'  => $product->price * $request->total_item, 
            'status'       => 'pending', 
        ]); 

        // 7. Kurangi stok produk
        $product->decrement('stock', $request->total_item); 

        // 8. REDIRECT KE HALAMAN PEMBAYARAN MIDTRANS
        // Membawa serta pesan sukses agar muncul di halaman pembayaran
        return redirect()->route('customer.order.pay', $finalOrderCode)
                         ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran Anda.'); 
    } 

    /**
     * Menampilkan halaman profil customer.
     */
    public function profile()
    {
        // --- PROTEKSI: ADMIN DILARANG MASUK SINI ---
        if (Auth::user()->roles == 'ADMIN') {
            return redirect()->route('admin.dashboard');
        }

        return view('pages.front.profile');
    }

    /**
     * Memproses update data profil.
     */
    public function updateProfile(Request $request)
    {
        // --- PROTEKSI: ADMIN DILARANG UPDATE PROFIL LE ঐতি SINI ---
        if (Auth::user()->roles == 'ADMIN') {
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $user = Auth::user();

        $user->update([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui! Sekarang Anda bisa memesan produk.');
    }

    /**
     * Menampilkan riwayat pesanan.
     */
    public function history()
    {
        // --- PROTEKSI: ADMIN DILARANG MASUK SINI ---
        if (Auth::user()->roles == 'ADMIN') {
            return redirect()->route('admin.dashboard');
        }

        $orders = Order::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('pages.front.history', compact('orders'));
    }

    // Method Bawaan Resource (Tidak Dipakai)
    public function create() {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}