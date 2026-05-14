<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;
 
class OrderController extends Controller 
{ 
    // ==========================================
    // AREA ADMIN (MANAJEMEN PESANAN)
    // ==========================================

    /**
     * Menampilkan Halaman Pesanan Online Saja
     */
    public function index() 
    { 
        // Mengambil pesanan yang BUKAN dari Kasir
        $orders = Order::with('product')
            ->where(function($query) {
                $query->whereNull('notes')
                      ->orWhere('notes', 'not like', '%Kasir%');
            })
            ->latest()
            ->get(); 

        return view('pages.order.index', compact('orders')); 
    } 

    /**
     * Menampilkan Halaman Riwayat Transaksi Kasir Offline
     */
    public function indexOffline() 
    { 
        // Mengambil HANYA pesanan dari Kasir
        $orders = Order::with('product')
            ->where('notes', 'like', '%Kasir%')
            ->latest()
            ->get(); 

        return view('pages.order.index-offline', compact('orders')); 
    }

    /**
     * Update status pesanan oleh Admin
     */
    public function updateStatus(Request $request, $order_code)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);

        $order = Order::findOrFail($order_code);
        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan ' . $order_code . ' diperbarui!');
    }
 
    public function destroy(string $id) 
    { 
        Order::where('order_code', $id)->delete(); 
        return redirect()->back()->with('success', 'Data pesanan dihapus!');
    } 

    // ==========================================
    // AREA CUSTOMER (MIDTRANS & CART)
    // ==========================================

    /**
     * Proses Checkout dari Keranjang Belanja Web
     */
    public function storeCart(Request $request)
    {
        $cart = $request->cart;
        $notes = $request->notes;

        if (!$cart || count($cart) == 0) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong!']);
        }

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $orderCodeBase = 'WEB-' . time(); // KODE INDUK UNTUK SATU KERANJANG
            
            foreach ($cart as $index => $item) {
                $product = \App\Models\Product::where('product_code', $item['product_code'])->firstOrFail();

                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok {$product->product_name} tidak mencukupi!");
                }

                // Potong stok
                $product->decrement('stock', $item['qty']);

                // Simpan Pesanan (Diberi akhiran -0, -1, dst)
                Order::create([
                    'order_code'   => $orderCodeBase . '-' . $index,
                    'user_id'      => \Illuminate\Support\Facades\Auth::id(),
                    'product_code' => $product->product_code,
                    'name'         => \Illuminate\Support\Facades\Auth::user()->name,
                    'email'        => \Illuminate\Support\Facades\Auth::user()->email ?? '-',
                    'address'      => \Illuminate\Support\Facades\Auth::user()->address,
                    'notes'        => $notes ?? 'Pesanan dari Website',
                    'total_item'   => $item['qty'],
                    'total_price'  => $item['price'] * $item['qty'],
                    'status'       => 'pending', 
                ]);
            }

            \Illuminate\Support\Facades\DB::commit();

            // REDIRECT MENGGUNAKAN KODE INDUK (Tanpa akhiran -0) AGAR SEMUA BARANG DITAGIH!
            return response()->json([
                'success' => true,
                'redirect_url' => route('customer.order.pay', $orderCodeBase) 
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Menampilkan halaman pembayaran untuk Customer (Menjumlahkan semua keranjang)
     */
    public function pay($order_code)
    {
        // 1. CARA AMAN MENGAMBIL KODE INDUK (Memastikan timestamp tidak ikut terpotong)
        $parts = explode('-', $order_code);
        $baseCode = $parts[0] . '-' . $parts[1]; // Hasil: WEB-1778749747
        
        // 2. Tarik SEMUA barang yang dibeli bersamaan di keranjang tersebut
        $orders = Order::where('order_code', 'like', $baseCode . '%')->get();

        if ($orders->isEmpty()) {
            abort(404, 'Pesanan tidak ditemukan');
        }

        $firstOrder = $orders->first();

        // 3. Jika sudah punya token untuk grup ini, pakai yang lama
        if ($firstOrder->snap_token) {
            $snapToken = $firstOrder->snap_token;
        } 
        // 4. Jika belum, minta ke Midtrans dengan TOTAL HARGA SELURUH KERANJANG
        else {
            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            Config::$isSanitized = true;
            Config::$is3ds = true;

            // JUMLAHKAN SEMUA HARGA BARANG DI KERANJANG
            $totalGross = $orders->sum('total_price');

            $params = array(
                'transaction_details' => array(
                    'order_id' => $baseCode, // Gunakan Kode Induk ke Midtrans secara aman
                    'gross_amount' => $totalGross, 
                ),
                'customer_details' => array(
                    'first_name' => $firstOrder->name,
                    'email' => $firstOrder->user->email ?? 'customer@example.com',
                    'phone' => $firstOrder->user->phone ?? '-',
                ),
            );

            $snapToken = Snap::getSnapToken($params);
            
            // Simpan token ke semua barang di keranjang ini
            Order::where('order_code', 'like', $baseCode . '%')->update(['snap_token' => $snapToken]);
        }

        // Trik agar tampilan pay.blade.php tidak error: Kita buat objek $order gabungan
        $order = $firstOrder;
        $order->total_price = $orders->sum('total_price'); // Total gabungan
        $order->order_code = $baseCode; // Kode induk
        $order->total_item = $orders->sum('total_item'); // Total kuantitas gabungan

        return view('pages.order.pay', compact('order', 'snapToken'));
    }

    public function paymentSuccess($order_code)
    {
        // CARA AMAN MENGAMBIL KODE INDUK
        $parts = explode('-', $order_code);
        $baseCode = $parts[0] . '-' . $parts[1];

        // Ubah status SEMUA barang di keranjang ini menjadi confirmed
        Order::where('order_code', 'like', $baseCode . '%')
             ->where('status', 'pending')
             ->update(['status' => 'confirmed']);

        return redirect()->route('customer.history')->with('success', 'Pembayaran Berhasil! Seluruh pesanan keranjang Anda berstatus Lunas.');
    }

    public function cancel($order_code)
    {
        // CARA AMAN MENGAMBIL KODE INDUK
        $parts = explode('-', $order_code);
        $baseCode = $parts[0] . '-' . $parts[1];

        // Cari semua pesanan dalam satu keranjang yang sama
        $orders = Order::where('order_code', 'like', $baseCode . '%')
                      ->where('user_id', auth()->id())
                      ->where('status', 'pending')
                      ->get();

        if ($orders->isNotEmpty()) {
            foreach ($orders as $o) {
                $o->update(['status' => 'cancelled']);
                
                // KEMBALIKAN STOK MASING-MASING PRODUK
                if ($o->product) {
                    $o->product->increment('stock', $o->total_item);
                }
            }
            return redirect()->back()->with('success', 'Pesanan keranjang berhasil dibatalkan. Stok telah dikembalikan.');
        }

        return redirect()->back()->with('error', 'Pesanan gagal dibatalkan karena status sudah berubah atau tidak ditemukan.');
    }
}