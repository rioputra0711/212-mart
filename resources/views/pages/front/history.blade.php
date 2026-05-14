@extends('layouts.front')

@section('content')
<style>
    /* KONFIGURASI WARNA (Sama dengan Index) */
    :root {
        --bg-body: #F9FBF7;
        --primary-sage: #6E9075;
        --primary-dark: #374A50;
        --text-main: #2C3E50;
    }

    body {
        background-color: var(--bg-body);
        font-family: 'Nunito', sans-serif;
    }

    /* TYPOGRAPHY */
    h3.page-title {
        color: var(--primary-dark);
        font-weight: 700;
        letter-spacing: 0.5px;
        position: relative;
        display: inline-block;
        margin-bottom: 0;
    }
    
    h3.page-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background-color: var(--primary-sage);
        margin-top: 8px;
        border-radius: 2px;
    }

    /* CARD STYLING */
    .card-history {
        border: none;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(110, 144, 117, 0.1);
        overflow: hidden;
    }

    .card-header-custom {
        background-color: #fff;
        border-bottom: 2px solid #f1f3f5;
        padding: 20px 30px;
    }

    /* TABLE STYLING */
    .table-custom {
        margin-bottom: 0;
    }

    .table-custom thead th {
        background-color: #f8f9fa;
        color: var(--primary-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e9ecef;
        padding: 15px 20px;
        vertical-align: middle;
    }

    .table-custom tbody td {
        padding: 20px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f5;
        color: var(--text-main);
    }

    .table-custom tbody tr:last-child td {
        border-bottom: none;
    }

    .table-custom tbody tr:hover {
        background-color: #fafbfb;
    }

    /* BADGES */
    .badge-transaction {
        background-color: var(--primary-dark);
        font-weight: 500;
        padding: 8px 12px;
        border-radius: 8px;
        letter-spacing: 0.5px;
    }

    .badge-status-pending {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
    }

    .badge-status-confirmed {
        background-color: #cff4fc;
        color: #055160;
        border: 1px solid #b6effb;
    }

    .badge-status-completed {
        background-color: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }

    .badge-status-cancelled {
        background-color: #f8d7da;
        color: #842029;
        border: 1px solid #f5c2c7;
    }

    /* BUTTONS */
    .btn-sage-outline {
        color: var(--primary-sage);
        border: 2px solid var(--primary-sage);
        border-radius: 10px;
        font-weight: 600;
        padding: 8px 20px;
        transition: all 0.3s ease;
    }

    .btn-sage-outline:hover {
        background-color: var(--primary-sage);
        color: white;
    }

    .btn-sage {
        background-color: var(--primary-sage);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
        box-shadow: 0 4px 6px rgba(110, 144, 117, 0.3);
        transition: all 0.3s ease;
    }

    .btn-sage:hover {
        background-color: var(--primary-dark);
        color: white;
        transform: translateY(-2px);
    }

    /* TOMBOL BAYAR KECIL DI TABEL */
    .btn-bayar-table {
        background-color: var(--primary-dark);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .btn-bayar-table:hover {
        background-color: var(--primary-sage);
        color: white;
        transform: translateY(-2px);
    }

    /* EMPTY STATE */
    .empty-state-icon {
        color: #e9ecef;
        margin-bottom: 20px;
    }
    /* TOMBOL BATAL KECIL DI TABEL */
    .btn-batal-table {
        background-color: #dc3545;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .btn-batal-table:hover {
        background-color: #c82333;
        color: white;
        transform: translateY(-2px);
    }
</style>

{{-- LOGIKA GROUPING KERANJANG (Menggabungkan barang dengan kode struk yang sama) --}}
@php
    $groupedOrders = $orders->groupBy(function($order) {
        // Mengambil kode dasar (misal WEB-123456 dari WEB-123456-0)
        return preg_replace('/-\d+$/', '', $order->order_code);
    });
@endphp

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-11 col-lg-12"> 
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h3 class="page-title">Riwayat Pesanan</h3>
                    <p class="text-muted mb-0 mt-2 small">Daftar transaksi yang pernah Anda lakukan.</p>
                </div>
                <a href="{{ route('home-page') }}" class="btn btn-sage-outline btn-sm">
                    <i class="fas fa-arrow-left me-2"></i> Lanjut Belanja
                </a>
            </div>

            @if($groupedOrders->isEmpty())
                <div class="card card-history text-center py-5 px-3">
                    <div class="card-body">
                        <i class="fas fa-shopping-basket fa-4x empty-state-icon"></i>
                        <h4 class="fw-bold text-dark mb-2">Belum ada pesanan</h4>
                        <p class="text-muted mb-4">Sepertinya Anda belum pernah berbelanja di sini.</p>
                        <a href="{{ route('home-page') }}" class="btn btn-sage">
                            Mulai Belanja Sekarang
                        </a>
                    </div>
                </div>
            @else
                <div class="card card-history shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Kode Transaksi</th>
                                    <th>Detail Produk (Keranjang)</th>
                                    <th>Total Bayar</th>
                                    <th>Status Pesanan</th>
                                    <th>Tanggal</th>
                                    <th class="text-center">Pembayaran</th> 
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($groupedOrders as $baseCode => $group)
                                    @php
                                        // Mengambil informasi gabungan dari grup keranjang ini
                                        $firstOrder = $group->first();
                                        $totalPrice = $group->sum('total_price');
                                        $status = $firstOrder->status;
                                        $date = $firstOrder->created_at;
                                    @endphp
                                <tr>
                                    <td class="px-4">
                                        <span class="badge badge-transaction">
                                            {{ $baseCode }}
                                        </span>
                                    </td>
                                    
                                    <td>
                                        <ul class="list-unstyled mb-0">
                                            @foreach($group as $item)
                                            <li class="mb-1" style="font-size: 0.9rem;">
                                                <i class="fas fa-angle-right text-muted me-1 small"></i>
                                                <span class="fw-bold text-dark">{{ $item->product->product_name ?? 'Produk Dihapus' }}</span>
                                                <span class="text-muted ms-1">({{ $item->total_item }}x Rp {{ number_format($item->product->price ?? 0, 0, ',', '.') }})</span>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </td>

                                    <td>
                                        <h6 class="fw-bold text-success mb-0">
                                            Rp {{ number_format($totalPrice, 0, ',', '.') }}
                                        </h6>
                                    </td>

                                    <td>
                                        @if($status == 'pending')
                                            <span class="badge badge-status-pending px-3 py-2 rounded-pill">
                                                <i class="fas fa-clock me-1"></i> Menunggu
                                            </span>
                                        @elseif($status == 'confirmed')
                                            <span class="badge badge-status-confirmed px-3 py-2 rounded-pill">
                                                <i class="fas fa-box-open me-1"></i> Diproses
                                            </span>
                                        @elseif($status == 'completed')
                                            <span class="badge badge-status-completed px-3 py-2 rounded-pill">
                                                <i class="fas fa-check-circle me-1"></i> Selesai
                                            </span>
                                        @else
                                            <span class="badge badge-status-cancelled px-3 py-2 rounded-pill">
                                                <i class="fas fa-times-circle me-1"></i> Batal
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-muted small">
                                        <div class="fw-bold">{{ $date->format('d M Y') }}</div>
                                        <div>{{ $date->format('H:i') }} WIB</div>
                                    </td>

                                    <td class="text-center">
                                        @if($status == 'pending')
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 8px;">
                                                <a href="{{ route('customer.order.pay', $baseCode) }}" class="btn-bayar-table shadow-sm">
                                                    <i class="fas fa-credit-card me-1"></i> Bayar
                                                </a>
                                                
                                                <form action="{{ route('customer.order.cancel', $baseCode) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn-batal-table shadow-sm">
                                                        <i class="fas fa-times me-1"></i> Batal
                                                    </button>
                                                </form>
                                            </div>
                                        @elseif($status == 'cancelled')
                                            <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                                                <i class="fas fa-times-circle me-1"></i> DIBATALKAN
                                            </span>
                                        @else
                                            <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                                                <i class="fas fa-check-double me-1"></i> DIBAYAR
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection