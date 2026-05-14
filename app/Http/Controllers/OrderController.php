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
     * Menampilkan Halaman Semua Pesanan (Online & Offline/POS)
     */
    public function index() 
    { 
        // Mengambil SEMUA pesanan tanpa difilter, langsung diurutkan dari yang terbaru
        $orders = Order::with('product')->latest()->get(); 

        return view('pages.order.index', compact('orders')); 
    } 

    /**
     * Menampilkan Halaman Riwayat Transaksi Kasir Offline (Opsional jika masih butuh halaman terpisah)
     */
    public function indexOffline() 
    { 
        $orders = Order::with('product')
            ->where('notes', 'like', '%Kasir%')
            ->latest()
            ->get(); 

        return view('pages.order.index-offline', compact('orders')); 
    }

    /**
     * Update status pesanan oleh Admin (Massal per keranjang/struk)
     */
    public function updateStatus(Request $request, $order_code)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);

        // Ambil Kode Induk dengan aman
        $parts = explode('-', $order_code);
        $baseCode = $parts[0] . '-' . $parts[1];

        // Update semua produk di dalam satu keranjang
        Order::where('order_code', 'like', $baseCode . '%')
             ->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan ' . $baseCode . ' diperbarui!');
    }
 
    /**
     * Hapus pesanan oleh Admin (Massal per keranjang/struk)
     */
    public function destroy(string $id) 
    { 
        // Ambil Kode Induk dengan aman
        $parts = explode('-', $id);
        $baseCode = $parts[0] . '-' . $parts[1];

        // Hapus semua produk di dalam satu keranjang
        Order::where('order_code', 'like', $baseCode . '%')->delete(); 

        return redirect()->back()->with('success', 'Data pesanan ' . $baseCode . ' berhasil dihapus!');
    } 

    // ==========================================
    // AREA CUSTOMER (MIDTRANS & CART)
    // ==========================================

    public function storeCart(Request $request)
    {
        $cart = $request->cart;
        $notes = $request->notes;

        if (!$cart || count($cart) == 0) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong!']);
        }

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $orderCodeBase = 'WEB-' . time(); 
            
            foreach ($cart as $index => $item) {
                $product = \App\Models\Product::where('product_code', $item['product_code'])->firstOrFail();

                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok {$product->product_name} tidak mencukupi!");
                }

                $product->decrement('stock', $item['qty']);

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

            return response()->json([
                'success' => true,
                'redirect_url' => route('customer.order.pay', $orderCodeBase) 
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function pay($order_code)
    {
        $parts = explode('-', $order_code);
        $baseCode = $parts[0] . '-' . $parts[1]; 
        
        $orders = Order::where('order_code', 'like', $baseCode . '%')->get();

        if ($orders->isEmpty()) {
            abort(404, 'Pesanan tidak ditemukan');
        }

        $firstOrder = $orders->first();

        if ($firstOrder->snap_token) {
            $snapToken = $firstOrder->snap_token;
        } else {
            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $totalGross = $orders->sum('total_price');

            $params = array(
                'transaction_details' => array(
                    'order_id' => $baseCode, 
                    'gross_amount' => $totalGross, 
                ),
                'customer_details' => array(
                    'first_name' => $firstOrder->name,
                    'email' => $firstOrder->user->email ?? 'customer@example.com',
                    'phone' => $firstOrder->user->phone ?? '-',
                ),
            );

            $snapToken = Snap::getSnapToken($params);
            Order::where('order_code', 'like', $baseCode . '%')->update(['snap_token' => $snapToken]);
        }

        $order = $firstOrder;
        $order->total_price = $orders->sum('total_price'); 
        $order->order_code = $baseCode; 
        $order->total_item = $orders->sum('total_item'); 

        return view('pages.order.pay', compact('order', 'snapToken'));
    }

    public function paymentSuccess($order_code)
    {
        $parts = explode('-', $order_code);
        $baseCode = $parts[0] . '-' . $parts[1];

        Order::where('order_code', 'like', $baseCode . '%')
             ->where('status', 'pending')
             ->update(['status' => 'confirmed']);

        return redirect()->route('customer.history')->with('success', 'Pembayaran Berhasil! Seluruh pesanan keranjang Anda berstatus Lunas.');
    }

    public function cancel($order_code)
    {
        $parts = explode('-', $order_code);
        $baseCode = $parts[0] . '-' . $parts[1];

        $orders = Order::where('order_code', 'like', $baseCode . '%')
                      ->where('user_id', auth()->id())
                      ->where('status', 'pending')
                      ->get();

        if ($orders->isNotEmpty()) {
            foreach ($orders as $o) {
                $o->update(['status' => 'cancelled']);
                if ($o->product) {
                    $o->product->increment('stock', $o->total_item);
                }
            }
            return redirect()->back()->with('success', 'Pesanan keranjang berhasil dibatalkan. Stok telah dikembalikan.');
        }

        return redirect()->back()->with('error', 'Pesanan gagal dibatalkan karena status sudah berubah atau tidak ditemukan.');
    }
}