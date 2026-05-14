@extends('layouts.app')

@section('content')
<style>
    /* TEMA SAGE GREEN - MANAJEMEN PESANAN */
    :root {
        --primary-sage: #6E9075;
        --primary-dark: #374A50;
        --bg-soft: #F9FBF7;
    }

    .content-wrapper {
        background-color: var(--bg-soft);
    }

    /* Judul Halaman */
    .page-title {
        color: var(--primary-dark);
        font-weight: 700;
        position: relative;
        display: inline-block;
        margin-bottom: 25px;
    }

    .page-title::after {
        content: '';
        display: block;
        width: 50px;
        height: 3px;
        background-color: var(--primary-sage);
        margin-top: 5px;
        border-radius: 2px;
    }

    /* Card Styling */
    .card-sage-orders {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(110, 144, 117, 0.1);
        overflow: hidden;
    }

    .card-header-sage {
        background-color: #fff;
        border-bottom: 2px solid var(--bg-soft);
        padding: 20px 30px;
    }

    .card-header-sage h5 {
        font-weight: 700;
        color: var(--primary-dark);
        margin: 0;
    }

    /* Table Styling */
    .table-custom thead th {
        background-color: var(--bg-soft);
        color: var(--primary-dark);
        border: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        padding: 15px 20px;
        vertical-align: middle;
    }

    .table-custom tbody td {
        vertical-align: middle;
        padding: 20px;
        color: var(--primary-dark);
        border-bottom: 1px solid #f1f3f5;
    }

    /* Badge Custom */
    .badge-order-code {
        background-color: var(--primary-dark);
        color: #fff;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    .badge-pos {
        background-color: var(--primary-sage);
    }

    /* Status Dropdown Styling */
    .select-status {
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 5px 10px;
        border: 2px solid #e1e5e1;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .select-status:focus {
        border-color: var(--primary-sage);
        box-shadow: 0 0 0 3px rgba(110, 144, 117, 0.1);
        outline: none;
    }

    /* Status Colors */
    .status-pending { background-color: #fff3cd; color: #856404; border-color: #ffeeba !important; }
    .status-confirmed { background-color: #cff4fc; color: #055160; border-color: #b6effb !important; }
    .status-completed { background-color: #d1e7dd; color: #0f5132; border-color: #badbcc !important; }
    .status-cancelled { background-color: #f8d7da; color: #842029; border-color: #f5c2c7 !important; }

    /* Action Buttons */
    .btn-delete-custom {
        color: #dc3545;
        background: transparent;
        border: 1px solid #f5c2c7;
        padding: 6px 12px;
        border-radius: 8px;
        transition: all 0.3s;
        display: inline-block;
    }

    .btn-delete-custom:hover {
        background-color: #dc3545;
        color: #fff;
    }

    .note-box {
        background-color: #fff9db;
        border-left: 3px solid #fab005;
        padding: 5px 10px;
        border-radius: 4px;
        margin-top: 5px;
        font-size: 0.8rem;
    }

    .note-box-pos {
        background-color: #e8f0fe;
        border-left: 3px solid #1971c2;
        color: #1864ab;
    }
</style>

{{-- LOGIKA GROUPING KERANJANG & POS --}}
@php
    $groupedOrders = $orders->groupBy(function($order) {
        return preg_replace('/-\d+$/', '', $order->order_code); // Mengambil Kode Induk
    });
@endphp

<div class="content-header">
    <div class="container-fluid">
        <h1 class="page-title">Semua Data Pesanan</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 15px;">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card card-sage-orders shadow-sm">
            <div class="card-header-sage d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-list-alt mr-2 text-sage"></i> Daftar Transaksi (Online & Offline)</h5>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-custom m-0">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Waktu Transaksi</th>
                                <th>Produk & Jumlah</th>
                                <th>Informasi Pembeli</th>
                                <th>Total Bayar</th>
                                <th width="180">Ubah Status</th>
                                <th class="text-center" width="100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($groupedOrders as $baseCode => $group)
                                @php
                                    $firstOrder = $group->first();
                                    $totalPrice = $group->sum('total_price');
                                    // Mendeteksi apakah ini transaksi POS (Offline)
                                    $isPos = str_contains($baseCode, 'POS');
                                @endphp
                            <tr>
                                <td>
                                    <span class="badge-order-code {{ $isPos ? 'badge-pos' : '' }}">
                                        @if($isPos) <i class="fas fa-cash-register me-1"></i> @else <i class="fas fa-globe me-1"></i> @endif
                                        {{ $baseCode }}
                                    </span>
                                </td>

                                <td>
                                    <div class="font-weight-bold">{{ $firstOrder->created_at->format('d M Y') }}</div>
                                    <small class="text-muted"><i class="far fa-clock mr-1"></i> {{ $firstOrder->created_at->format('H:i') }} WIB</small>
                                </td>

                                <td>
                                    <ul class="list-unstyled mb-0 small">
                                        @foreach($group as $item)
                                        <li class="mb-1 border-bottom pb-1">
                                            <div class="font-weight-bold text-dark">{{ $item->product->product_name ?? 'Produk Dihapus' }}</div>
                                            <span class="text-muted">{{ $item->total_item }}x Rp {{ number_format($item->product->price ?? 0, 0, ',', '.') }}</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                </td>

                                <td>
                                    <div class="font-weight-bold">{{ $firstOrder->name }}</div>
                                    <div class="small mb-1"><i class="fab fa-whatsapp text-success mr-1"></i> {{ $firstOrder->user->phone ?? '-' }}</div>
                                    <div class="text-muted small" title="{{ $firstOrder->address }}">
                                        <i class="fas fa-map-marker-alt mr-1"></i> {{ Str::limit($firstOrder->address, 40) }}
                                    </div>
                                    @if($firstOrder->notes)
                                        <div class="note-box {{ $isPos ? 'note-box-pos' : '' }}">
                                            <i class="fas {{ $isPos ? 'fa-user-tie' : 'fa-sticky-note' }} mr-1"></i> {{ $firstOrder->notes }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="text-success font-weight-bold" style="font-size: 1.1rem;">
                                        Rp {{ number_format($totalPrice, 0, ',', '.') }}
                                    </div>
                                </td>

                                <td>
                                    <form action="{{ route('order.status', $baseCode) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="select-status w-100 
                                            {{ $firstOrder->status == 'pending' ? 'status-pending' : '' }}
                                            {{ $firstOrder->status == 'confirmed' ? 'status-confirmed' : '' }}
                                            {{ $firstOrder->status == 'completed' ? 'status-completed' : '' }}
                                            {{ $firstOrder->status == 'cancelled' ? 'status-cancelled' : '' }}" 
                                            onchange="this.form.submit()">
                                            
                                            @if($firstOrder->status == 'pending')
                                                <option value="pending" selected>Pending (Belum Bayar)</option>
                                                <option value="cancelled">Batalkan Pesanan</option>
                                            @else
                                                <option value="confirmed" {{ $firstOrder->status == 'confirmed' ? 'selected' : '' }}>Paid</option>
                                                <option value="completed" {{ $firstOrder->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                                <option value="cancelled" {{ $firstOrder->status == 'cancelled' ? 'selected' : '' }}>Batalkan</option>
                                            @endif
                                        </select>
                                    </form>
                                    <div class="text-center mt-2">
                                        <small class="text-uppercase font-weight-bold" style="font-size: 0.65rem; opacity: 0.6;">Otomatis Simpan</small>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <form action="{{ route('order.destroy', $baseCode) }}" method="POST" onsubmit="return confirm('Hapus permanen KESELURUHAN data pesanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-custom" title="Hapus Pesanan">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="fas fa-inbox fa-4x text-light"></i>
                                    </div>
                                    <h5 class="text-muted">Belum ada pesanan masuk hari ini.</h5>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection