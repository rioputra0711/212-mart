@extends('layouts.front') {{-- Asumsi ini adalah layout utama untuk customer/pembeli --}}

@section('content')
<style>
    :root {
        --primary-sage: #6E9075;
        --primary-dark: #374A50;
        --bg-body: #F9FBF7;
    }

    body {
        background-color: var(--bg-body);
    }

    .payment-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(110, 144, 117, 0.1);
        overflow: hidden;
    }

    .payment-header {
        background-color: var(--primary-sage);
        color: white;
        padding: 30px;
        text-align: center;
    }

    .payment-body {
        padding: 40px;
        background-color: white;
    }

    .order-detail-box {
        background-color: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
        border-left: 4px solid var(--primary-sage);
    }

    .btn-pay-now {
        background-color: var(--primary-dark);
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        width: 100%;
        transition: all 0.3s ease;
    }

    .btn-pay-now:hover {
        background-color: var(--primary-sage);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(110, 144, 117, 0.3);
    }
</style>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert" style="border-radius: 10px;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card payment-card">
                <div class="payment-header">
                    <h3 class="fw-bold mb-0"><i class="fas fa-wallet me-2"></i> Selesaikan Pembayaran</h3>
                </div>
                
                <div class="payment-body">
                    <div class="text-center mb-4">
                        <h5 class="text-muted mb-1">Total Tagihan Keranjang</h5>
                        <h1 class="fw-bold text-success">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h1>
                    </div>

                    <div class="order-detail-box">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Kode Transaksi</span>
                            <span class="fw-bold text-dark">{{ $order->order_code }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Isi Keranjang</span>
                            {{-- Diubah agar menampilkan total barang gabungan, bukan 1 nama produk --}}
                            <span class="fw-bold text-dark text-end">{{ $order->total_item }} Barang (Gabungan)</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Pemesan</span>
                            <span class="fw-bold text-dark text-end">{{ $order->name }}<br><small>{{ $order->user->phone ?? '-' }}</small></span>
                        </div>
                    </div>

                    <p class="text-center text-muted small mb-4">
                        Silakan klik tombol di bawah ini untuk memilih metode pembayaran (Transfer Bank, e-Wallet, QRIS, dll).
                    </p>

                    <button id="pay-button" class="btn-pay-now">
                        PILIH METODE PEMBAYARAN <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('customer.history') }}" class="text-muted small text-decoration-none">
                            <i class="fas fa-arrow-left me-1"></i> Bayar Nanti (Kembali ke Riwayat)
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <img src="https://upload.wikimedia.org/wikipedia/commons/e/e1/Midtrans_Logo.png" alt="Powered by Midtrans" height="30" style="opacity: 0.6;">
            </div>
            
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                // REDIRECT KE ROUTE SUCCESS UNTUK UBAH STATUS OTOMATIS MENGGUNAKAN ROUTE HELPER
                window.location.href = "{{ route('customer.payment.success', $order->order_code) }}";
            },
            onPending: function(result){
                alert("Menunggu pembayaran Anda diselesaikan.");
                window.location.href = "{{ route('customer.history') }}";
            },
            onError: function(result){
                alert("Pembayaran gagal atau dibatalkan!");
            },
            onClose: function(){
                console.log('User closed the popup without finishing the payment');
            }
        });
    };
</script>
@endsection