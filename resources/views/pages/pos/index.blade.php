@extends('layouts.app')

@section('content')
<style>
    .pos-product-card {
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .pos-product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: #198754;
    }
    .cart-container {
        height: 70vh;
        display: flex;
        flex-direction: column;
    }
    .cart-items {
        flex: 1;
        overflow-y: auto;
    }
    .cart-item {
        border-bottom: 1px dashed #dee2e6;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }
    .cash-input-box {
        font-size: 2rem;
        font-weight: bold;
        text-align: right;
        color: #198754;
        border: 2px solid #198754;
    }
    .cash-input-box:focus {
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        border-color: #198754;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- SISI KIRI: DAFTAR PRODUK -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-th-large me-2"></i> Menu Produk</h5>
                </div>
                <div class="card-body bg-light" style="height: 75vh; overflow-y: auto;">
                    <div class="row g-3">
                        @foreach($products as $product)
                            <div class="col-md-3 col-sm-4">
                                <div class="card pos-product-card h-100"
                                     onclick="addToCart('{{ $product->product_code }}', '{{ $product->product_name }}', {{ $product->price }}, {{ $product->stock }})">
                                    <img src="{{ asset('storage/'.$product->product_image) }}" class="card-img-top p-2" style="height: 100px; object-fit: contain;">
                                    <div class="card-body p-2 text-center border-top">
                                        <div class="small fw-bold text-truncate" title="{{ $product->product_name }}">{{ $product->product_name }}</div>
                                        <div class="text-success fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                        <span class="badge bg-secondary mt-1">Stok: {{ $product->stock }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- SISI KANAN: KERANJANG KASIR -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 cart-container">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-shopping-cart me-2"></i> Keranjang Kasir</h5>
                </div>
                <div class="card-body cart-items" id="cart-items">
                    <div class="text-center text-muted mt-5">
                        <i class="fas fa-basket-shopping fa-3x mb-3 opacity-50"></i>
                        <p>Belum ada produk yang dipilih.</p>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 pt-0">
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="fw-bold">Total Tagihan</h5>
                        <h4 class="fw-bold text-danger" id="total-price">Rp 0</h4>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-success w-100 fw-bold shadow-sm py-2" id="btn-cash" onclick="processCheckout('cash')" disabled>
                                <i class="fas fa-money-bill-wave d-block mb-1 fa-lg"></i> TUNAI
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-primary w-100 fw-bold shadow-sm py-2" id="btn-gateway" onclick="processCheckout('gateway')" disabled>
                                <i class="fas fa-qrcode d-block mb-1 fa-lg"></i> CASHLESS
                            </button>
                        </div>
                    </div>

                    <button class="btn btn-outline-danger w-100 mt-3" onclick="clearCart()">
                        <i class="fas fa-trash-alt me-1"></i> Kosongkan Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PEMBAYARAN TUNAI -->
<div class="modal fade" id="cashModal" tabindex="-1" aria-labelledby="cashModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="cashModalLabel"><i class="fas fa-money-bill-wave me-2"></i> Pembayaran Tunai</h5>
            </div>
            <div class="modal-body p-4">

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted fw-bold">Total Tagihan:</span>
                    <h4 class="fw-bold text-danger mb-0" id="modal-total-tagihan">Rp 0</h4>
                </div>

                <hr class="mb-4">

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Uang Diterima (Rp)</label>
                    <input type="number" class="form-control form-control-lg cash-input-box" id="input-uang-pas" placeholder="0" onkeyup="calculateChange()" onchange="calculateChange()">
                </div>

                <div class="p-3 rounded bg-light border">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted fw-bold">Kembalian:</span>
                        <h3 class="fw-bold mb-0 text-success" id="modal-kembalian">Rp 0</h3>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-light border-top-0">
                <button type="button" class="btn btn-success w-100 fw-bold" id="btn-confirm-cash" onclick="executeCheckout('cash')" disabled>
                    <i class="fas fa-check-circle me-1"></i> Bayar & Selesaikan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT MIDTRANS -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>
    let cart = [];
    let cartTotalAmount = 0;

    function addToCart(code, name, price, maxStock) {
        let existingItem = cart.find(item => item.product_code === code);

        if (existingItem) {
            if (existingItem.qty < maxStock) {
                existingItem.qty += 1;
            } else {
                alert('Stok tidak mencukupi!');
            }
        } else {
            cart.push({
                product_code: code,
                name: name,
                price: price,
                qty: 1,
                maxStock: maxStock
            });
        }
        renderCart();
    }

    function renderCart() {
        let cartHtml = '';
        let total = 0;

        if (cart.length === 0) {
            cartHtml = `<div class="text-center text-muted mt-5"><i class="fas fa-basket-shopping fa-3x mb-3 opacity-50"></i><p>Belum ada produk yang dipilih.</p></div>`;
            document.getElementById('btn-cash').disabled = true;
            document.getElementById('btn-gateway').disabled = true;
        } else {
            cart.forEach((item, index) => {
                let subtotal = item.price * item.qty;
                total += subtotal;
                cartHtml += `
                    <div class="cart-item">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark">${item.name}</strong>
                            <button class="btn btn-sm text-danger border-0 p-0" onclick="removeItem(${index})"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="changeQty(${index}, -1)">-</button>
                                <span class="fw-bold">${item.qty}</span>
                                <button class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="changeQty(${index}, 1)">+</button>
                            </div>
                            <div class="fw-bold text-end" style="width: 80px;">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</div>
                        </div>
                    </div>
                `;
            });
            document.getElementById('btn-cash').disabled = false;
            document.getElementById('btn-gateway').disabled = false;
        }

        cartTotalAmount = total;
        document.getElementById('cart-items').innerHTML = cartHtml;
        document.getElementById('total-price').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    function changeQty(index, amount) {
        let item = cart[index];
        let newQty = item.qty + amount;

        if (newQty > 0 && newQty <= item.maxStock) {
            item.qty = newQty;
        } else if (newQty > item.maxStock) {
            alert('Stok mentok di ' + item.maxStock);
        }
        renderCart();
    }

    function removeItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function clearCart() {
        if (confirm('Yakin ingin mengosongkan keranjang?')) {
            cart = [];
            renderCart();
        }
    }

    function calculateChange() {
        let uangDiterima = parseInt(document.getElementById('input-uang-pas').value) || 0;
        let kembalian = uangDiterima - cartTotalAmount;

        let displayKembalian = document.getElementById('modal-kembalian');
        let btnConfirm = document.getElementById('btn-confirm-cash');

        if (kembalian >= 0 && uangDiterima > 0) {
            displayKembalian.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(kembalian);
            displayKembalian.classList.remove('text-danger');
            displayKembalian.classList.add('text-success');
            btnConfirm.disabled = false;
        } else {
            displayKembalian.innerText = 'Uang Kurang!';
            displayKembalian.classList.remove('text-success');
            displayKembalian.classList.add('text-danger');
            btnConfirm.disabled = true;
        }
    }

    function processCheckout(method) {
        if (cart.length === 0) return;

        if (method === 'cash') {
            var cashModal = new bootstrap.Modal(document.getElementById('cashModal'));
            document.getElementById('modal-total-tagihan').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(cartTotalAmount);
            document.getElementById('input-uang-pas').value = '';
            document.getElementById('modal-kembalian').innerText = 'Rp 0';
            document.getElementById('modal-kembalian').classList.remove('text-danger');
            document.getElementById('modal-kembalian').classList.add('text-success');
            document.getElementById('btn-confirm-cash').disabled = true;

            cashModal.show();

            document.getElementById('cashModal').addEventListener('shown.bs.modal', function () {
                document.getElementById('input-uang-pas').focus();
            }, { once: true });

        } else {
            executeCheckout('gateway');
        }
    }

    function executeCheckout(method) {
        let btnCash = document.getElementById('btn-cash');
        let btnGateway = document.getElementById('btn-gateway');
        let btnConfirmCash = document.getElementById('btn-confirm-cash');

        btnCash.disabled = true;
        btnGateway.disabled = true;
        btnConfirmCash.disabled = true;
        btnConfirmCash.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Proses...';

        fetch('{{ route("admin.pos.checkout") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ cart: cart, payment_method: method })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.is_gateway) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: function(result) {
                            fetch('{{ route("admin.pos.success") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ order_code: data.order_code })
                            })
                            .then(response => response.json())
                            .then(res => {
                                alert("Pembayaran Cashless Berhasil! Status telah diselesaikan.");
                                window.location.reload();
                            });
                        },
                        onPending: function(result) {
                            alert("Menunggu pembayaran diselesaikan.");
                            window.location.reload();
                        },
                        onError: function(result) {
                            alert("Pembayaran Gagal/Batal!");
                            btnCash.disabled = false;
                            btnGateway.disabled = false;
                        },
                        onClose: function() {
                            alert("Popup ditutup. Pembayaran berstatus Pending.");
                            window.location.reload();
                        }
                    });
                } else {
                    let kembalian = document.getElementById('modal-kembalian').innerText;
                    alert("Transaksi Tunai Berhasil!\n\nJangan lupa berikan kembalian: " + kembalian);
                    window.location.reload();
                }
            } else {
                alert('Gagal: ' + data.message);
                btnCash.disabled = false;
                btnGateway.disabled = false;
                btnConfirmCash.disabled = false;
                btnConfirmCash.innerHTML = '<i class="fas fa-check-circle me-1"></i> Bayar & Selesaikan';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan pada sistem.');
            window.location.reload();
        });
    }
</script>
@endsection