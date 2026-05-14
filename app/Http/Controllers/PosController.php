<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class PosController extends Controller
{
    /**
     * Menampilkan Halaman Kasir (POS)
     */
    public function index()
    {
        // Mengambil produk yang stoknya masih ada
        $products = Product::where('stock', '>', 0)->get();
        return view('pages.pos.index', compact('products'));
    }

    /**
     * Memproses transaksi dari kasir (Tunai atau Payment Gateway)
     */
    public function checkout(Request $request)
    {
        $cart = $request->cart; // Menerima data keranjang dari Javascript
        $method = $request->payment_method; // Menerima metode pembayaran ('cash' atau 'gateway')

        if (!$cart || count($cart) == 0) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong!']);
        }

        DB::beginTransaction();
        try {
            $orderCodeBase = 'POS-' . time(); // Kode dasar pembelian offline
            $totalGross = 0;

            foreach ($cart as $index => $item) {
                // Cari produk
                $product = Product::where('product_code', $item['product_code'])->firstOrFail();

                // Validasi stok
                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok {$product->product_name} tidak mencukupi!");
                }

                // 1. KURANGI STOK PRODUK SECARA REAL-TIME
                $product->decrement('stock', $item['qty']);

                // 2. TENTUKAN STATUS BERDASARKAN METODE PEMBAYARAN
                $status = ($method == 'cash') ? 'completed' : 'pending';

                // TENTUKAN PENAMAAN METODE (CASHLESS / CASH) UNTUK DI TAMPILAN
                $namaMetode = ($method == 'gateway') ? 'CASHLESS' : 'CASH';

                // 3. SIMPAN KE TABEL ORDERS 
                Order::create([
                    'order_code'   => $orderCodeBase . '-' . $index, // Pastikan unik per item
                    'user_id'      => Auth::id(), // ID Kasir yang bertugas
                    'product_code' => $product->product_code,
                    'name'         => 'Pembeli di Toko Offline', 
                    'email'        => '-',
                    'address'      => '-', // Sudah diubah
                    'notes'        => 'Dilayani oleh Kasir: ' . Auth::user()->name . ' | Metode: ' . $namaMetode, // Sudah diubah menggunakan variabel $namaMetode
                    'total_item'   => $item['qty'],
                    'total_price'  => $item['price'] * $item['qty'],
                    'status'       => $status, 
                ]);

                // Hitung total keseluruhan untuk Midtrans
                $totalGross += ($item['price'] * $item['qty']);
            }

            DB::commit();

            // ==========================================
            // LOGIKA PAYMENT GATEWAY (MIDTRANS)
            // ==========================================
            if ($method == 'gateway') {
                Config::$serverKey = env('MIDTRANS_SERVER_KEY');
                Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
                Config::$isSanitized = true;
                Config::$is3ds = true;

                $params = [
                    'transaction_details' => [
                        'order_id' => $orderCodeBase, // Gunakan kode dasar sebagai ID Transaksi Midtrans
                        'gross_amount' => $totalGross,
                    ],
                    'customer_details' => [
                        'first_name' => 'Pelanggan',
                        'last_name'  => 'Kasir (' . Auth::user()->name . ')',
                    ]
                ];

                $snapToken = Snap::getSnapToken($params);

                return response()->json([
                    'success'    => true, 
                    'is_gateway' => true, 
                    'snap_token' => $snapToken,
                    'order_code' => $orderCodeBase // DITAMBAHKAN UNTUK REFERENSI UPDATE STATUS
                ]);
            }

            // ==========================================
            // LOGIKA TUNAI (CASH)
            // ==========================================
            return response()->json([
                'success'    => true, 
                'is_gateway' => false, 
                'message'    => 'Transaksi Tunai Berhasil!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Mengubah status pesanan POS menjadi Completed setelah sukses Gateway
     */
    public function paymentSuccess(Request $request)
    {
        $orderCodeBase = $request->order_code;
        
        // Cari semua pesanan yang berawalan kode struk ini dan masih pending
        Order::where('order_code', 'like', $orderCodeBase . '-%')
             ->where('status', 'pending')
             ->update(['status' => 'completed']);

        return response()->json(['success' => true]);
    }
}