<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;
 
class OrderController extends Controller 
{ 
    // ==========================================
    // AREA ADMIN
    // ==========================================

    public function index() 
    { 
        // Mengambil data pesanan beserta informasi produknya 
        $orders = Order::with('product')->latest()->get(); 
        return view('pages.order.index', compact('orders')); 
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
        Order::where('order_code', $id)->delete(); // Sesuaikan query ke order_code
        return redirect()->back()->with('success', 'Data pesanan dihapus!');
    } 

    // ==========================================
    // AREA CUSTOMER (MIDTRANS)
    // ==========================================

    /**
     * Menampilkan halaman pembayaran untuk Customer
     */
    public function pay($order_code)
    {
        // Cari pesanan berdasarkan order_code
        $order = Order::where('order_code', $order_code)->firstOrFail();

        // Jika pesanan sudah punya snap_token, gunakan yang lama!
        if ($order->snap_token) {
            $snapToken = $order->snap_token;
        } 
        // Jika belum punya (baru pertama kali), minta ke Midtrans lalu simpan!
        else {
            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $params = array(
                'transaction_details' => array(
                    'order_id' => $order->order_code,
                    'gross_amount' => $order->total_price, 
                ),
                'customer_details' => array(
                    'first_name' => $order->name,
                    'email' => $order->user->email ?? 'customer@example.com',
                    'phone' => $order->user->phone ?? '-',
                ),
            );

            $snapToken = Snap::getSnapToken($params);
            
            // Simpan token ke database agar bisa dipakai lagi nanti
            $order->update(['snap_token' => $snapToken]);
        }

        return view('pages.order.pay', compact('order', 'snapToken'));
    }
}