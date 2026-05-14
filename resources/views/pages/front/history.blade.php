@extends('layouts.front')

@section('content')
<style>
    :root {
        --mart-blue: #001A9E;
        --mart-red:  #E60000;
        --bg-body:   #F4F6F9;
        --text-dark: #333333;
        --text-muted: #777777;
    }

    body {
        background-color: var(--bg-body);
        font-family: 'Nunito', sans-serif;
    }

    /* TYPOGRAPHY */
    h3.page-title {
        color: var(--mart-blue);
        font-weight: 800;
        font-size: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        display: inline-block;
        margin-bottom: 0;
    }

    h3.page-title::after {
        content: '';
        display: block;
        width: 50%;
        height: 4px;
        background-color: var(--mart-red);
        margin-top: 8px;
        border-radius: 2px;
    }

    /* CARD */
    .card-history {
        border: none;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0, 26, 158, 0.08);
        overflow: hidden;
    }

    .card-header-custom {
        background-color: var(--mart-blue);
        padding: 18px 28px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header-custom h5 {
        color: #ffffff;
        font-weight: 800;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 1rem;
    }

    /* TABLE */
    .table-custom { margin-bottom: 0; }

    .table-custom thead th {
        background-color: #f0f2fb;
        color: var(--mart-blue);
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.78rem;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #dde2f5;
        padding: 15px 18px;
        vertical-align: middle;
    }

    .table-custom tbody td {
        padding: 18px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f5;
        color: var(--text-dark);
    }

    .table-custom tbody tr:last-child td { border-bottom: none; }

    .table-custom tbody tr:hover { background-color: #f8f9ff; }

    /* BADGES */
    .badge-transaction {
        background-color: var(--mart-blue);
        color: #ffffff;
        font-weight: 700;
        padding: 7px 13px;
        border-radius: 8px;
        letter-spacing: 0.5px;
        font-size: 0.78rem;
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

    /* HARGA */
    .price-text {
        color: var(--mart-red);
        font-weight: 800;
        font-size: 1rem;
    }

    /* TOMBOL BACK */
    .btn-mart-outline {
        color: var(--mart-blue);
        border: 2px solid var(--mart-blue);
        border-radius: 10px;
        font-weight: 700;
        padding: 8px 20px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .btn-mart-outline:hover {
        background-color: var(--mart-blue);
        color: white;
    }

    /* TOMBOL BAYAR */
    .btn-bayar-table {
        background-color: var(--mart-blue);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .btn-bayar-table:hover {
        background-color: var(--mart-red);
        color: white;
        transform: translateY(-2px);
    }

    /* TOMBOL BATAL */
    .btn-batal-table {
        background-color: var(--mart-red);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .btn-batal-table:hover {
        background-color: #b91d17;
        color: white;
        transform: translateY(-2px);
    }

    /* BADGE LUNAS & DIBATALKAN */
    .badge-dibayar {
        background-color: var(--mart-blue);
        color: #ffffff;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 0.82rem;
        font-weight: 700;
        display: inline-block;
        letter-spacing: 0.5px;
    }

    .badge-dibatalkan {
        background-color: var(--mart-red);
        color: #ffffff;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 0.82rem;
        font-weight: 700;
        display: inline-block;
        letter-spacing: 0.5px;
    }

    /* EMPTY STATE */
    .empty-state-icon { color: #dde2f5; margin-bottom: 20px; }

    /* TOMBOL BELANJA (Empty State) */
    .btn-mart-red {
        background-color: var(--mart-red);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px 28px;
        font-weight: 700;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-mart-red:hover {
        background-color: var(--mart-blue);
        color: white;
        transform: translateY(-2px);
    }
</style>

{{-- GROUPING PESANAN BERDASARKAN KODE STRUK --}}
@php
    $groupedOrders = $orders->groupBy(function($order) {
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
                <a href="{{ route('home-page') }}" class="btn btn-mart-outline">
                    <i class="fas fa-arrow-left me-2"></i> Lanjut Belanja
                </a>
            </div>

            @if($groupedOrders->isEmpty())
                <div class="card card-history text-center py-5 px-3">
                    <div class="card-body">
                        <i class="fas fa-shopping-basket fa-4x empty-state-icon"></i>
                        <h4 class="fw-bold text-dark mb-2">Belum ada pesanan</h4>
                        <p class="text-muted mb-4">Sepertinya Anda belum pernah berbelanja di sini.</p>
                        <a href="{{ route('home-page') }}" class="btn-mart-red">
                            <i class="fas fa-store me-2"></i> Mulai Belanja Sekarang
                        </a>
                    </div>
                </div>
            @else
                <div class="card card-history">

                    <div class="card-header-custom">
                        <i class="fas fa-receipt text-white fa-lg"></i>
                        <h5>Semua Transaksi</h5>
                    </div>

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
                                        $firstOrder = $group->first();
                                        $totalPrice = $group->sum('total_price');
                                        $status     = $firstOrder->status;
                                        $date       = $firstOrder->created_at;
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
                                            <li class="mb-1" style="font-size: 0.88rem;">
                                                <i class="fas fa-angle-right me-1" style="color: var(--mart-blue);"></i>
                                                <span class="fw-bold text-dark">{{ $item->product->product_name ?? 'Produk Dihapus' }}</span>
                                                <span class="text-muted ms-1">({{ $item->total_item }}x Rp {{ number_format($item->product->price ?? 0, 0, ',', '.') }})</span>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </td>

                                    <td>
                                        <span class="price-text">
                                            Rp {{ number_format($totalPrice, 0, ',', '.') }}
                                        </span>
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

                                    <td>
                                        <div class="fw-bold" style="font-size: 0.9rem;">{{ $date->format('d M Y') }}</div>
                                        <div class="text-muted small">{{ $date->format('H:i') }} WIB</div>
                                    </td>

                                    <td class="text-center">
                                        @if($status == 'pending')
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 8px;">
                                                <a href="{{ route('customer.order.pay', $baseCode) }}" class="btn-bayar-table shadow-sm">
                                                    <i class="fas fa-credit-card me-1"></i> Bayar
                                                </a>
                                                <form action="{{ route('customer.order.cancel', $baseCode) }}" method="POST"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn-batal-table shadow-sm">
                                                        <i class="fas fa-times me-1"></i> Batal
                                                    </button>
                                                </form>
                                            </div>
                                        @elseif($status == 'cancelled')
                                            <span class="badge-dibatalkan shadow-sm">
                                                <i class="fas fa-times-circle me-1"></i> DIBATALKAN
                                            </span>
                                        @else
                                            <span class="badge-dibayar shadow-sm">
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