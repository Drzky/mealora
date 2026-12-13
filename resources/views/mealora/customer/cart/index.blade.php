@extends('mealora.customer.layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')

@php
    $items = collect($cartItems ?? $cart ?? []);

    $subtotal = $items->sum(function ($item) {
        $price = data_get($item, 'price', data_get($item, 'product.price', 0));
        $quantity = data_get($item, 'quantity', 1);

        return (float) $price * (int) $quantity;
    });

    $shippingFee = (float) ($shippingFee ?? 0);
    $discount = (float) ($discount ?? 0);
    $total = max(0, $subtotal + $shippingFee - $discount);

    $formatRupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
@endphp

<style>
    .cart-page {
        max-width: 1250px;
        margin: 0 auto;
        padding-bottom: 40px;
    }

    .cart-heading {
        margin-bottom: 26px;
    }

    .cart-heading h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 27px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 5px;
    }

    .cart-heading p {
        color: #8490A5;
        font-size: 14px;
        margin: 0;
    }

    .cart-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 24px;
        align-items: start;
    }

    .cart-main,
    .summary-card {
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 18px;
        box-shadow: 0 5px 22px rgba(28, 45, 85, .035);
    }

    .cart-main {
        padding: 22px;
    }

    .cart-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .cart-section-title h3 {
        font-size: 16px;
        font-weight: 800;
        margin: 0;
        color: #202B45;
    }

    .cart-count {
        background: #EEF3FF;
        color: #2455D6;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 105px minmax(0, 1fr) auto;
        gap: 17px;
        padding: 20px 0;
        border-top: 1px solid #F0F2F7;
    }

    .cart-item:first-of-type {
        border-top: 0;
    }

    .cart-image {
        width: 105px;
        height: 105px;
        border-radius: 14px;
        background: #F2F5FB;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cart-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cart-image i {
        font-size: 30px;
        color: #B6C0D2;
    }

    .cart-item-info {
        min-width: 0;
    }

    .cart-merchant {
        color: #8490A5;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .cart-product-name {
        font-size: 15px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 7px;
        line-height: 1.4;
    }

    .cart-product-price {
        color: #2455D6;
        font-size: 14px;
        font-weight: 800;
    }

    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        gap: 13px;
        border: 1px solid #E6EAF2;
        border-radius: 9px;
        padding: 5px 9px;
    }

    .quantity-control button {
        border: 0;
        background: transparent;
        color: #2455D6;
        font-size: 16px;
        font-weight: 800;
        cursor: pointer;
        width: 20px;
    }

    .quantity-control button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .quantity-control span {
        min-width: 15px;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
    }

    .remove-button {
        border: 0;
        background: transparent;
        color: #E45B65;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .cart-item-total {
        text-align: right;
        white-space: nowrap;
        font-size: 14px;
        font-weight: 800;
        color: #202B45;
        padding-top: 3px;
    }

    .summary-card {
        padding: 23px;
        position: sticky;
        top: 105px;
    }

    .summary-card h3 {
        font-size: 17px;
        font-weight: 800;
        color: #202B45;
        margin: 0 0 22px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: #8490A5;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .summary-row strong {
        color: #202B45;
        font-weight: 700;
    }

    .voucher-box {
        display: flex;
        gap: 8px;
        margin: 20px 0;
    }

    .voucher-box input {
        min-width: 0;
        flex: 1;
        border: 1px solid #E6EAF2;
        border-radius: 9px;
        padding: 11px;
        font-size: 12px;
        outline: none;
    }

    .voucher-box input:focus {
        border-color: #2455D6;
    }

    .voucher-box button {
        background: #EEF3FF;
        color: #2455D6;
        border: 0;
        border-radius: 9px;
        padding: 0 13px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }

    .summary-divider {
        border-top: 1px dashed #E1E6F0;
        margin: 18px 0;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 21px;
    }

    .total-row span {
        font-size: 14px;
        font-weight: 700;
        color: #202B45;
    }

    .total-row strong {
        color: #2455D6;
        font-size: 20px;
        font-weight: 900;
    }

    .checkout-button {
        width: 100%;
        border: 0;
        border-radius: 11px;
        background: #2455D6;
        color: #fff;
        padding: 14px;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        display: block;
        text-align: center;
        transition: .2s;
    }

    .checkout-button:hover {
        background: #173EA9;
        color: #fff;
        transform: translateY(-2px);
    }

    .continue-shopping {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #2455D6;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .delivery-info {
        display: flex;
        gap: 11px;
        background: #F3F7FF;
        border-radius: 12px;
        padding: 13px;
        margin-top: 19px;
    }

    .delivery-info i {
        color: #2455D6;
        font-size: 17px;
        margin-top: 2px;
    }

    .delivery-info strong {
        display: block;
        color: #202B45;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .delivery-info span {
        color: #8490A5;
        font-size: 11px;
        line-height: 1.5;
    }

    .empty-cart {
        text-align: center;
        padding: 65px 20px;
    }

    .empty-cart-icon {
        width: 100px;
        height: 100px;
        background: #EEF3FF;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
    }

    .empty-cart-icon i {
        font-size: 39px;
        color: #2455D6;
    }

    .empty-cart h3 {
        font-size: 19px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 8px;
    }

    .empty-cart p {
        font-size: 13px;
        color: #8490A5;
        margin-bottom: 22px;
    }

    @media(max-width: 900px) {
        .cart-layout {
            grid-template-columns: 1fr;
        }

        .summary-card {
            position: static;
        }
    }

    @media(max-width: 600px) {
        .cart-page {
            padding: 0 0 25px;
        }

        .cart-heading h1 {
            font-size: 22px;
        }

        .cart-main {
            padding: 15px;
        }

        .cart-item {
            grid-template-columns: 78px minmax(0, 1fr);
            gap: 12px;
        }

        .cart-image {
            width: 78px;
            height: 78px;
        }

        .cart-item-total {
            grid-column: 2;
            text-align: left;
            padding: 0;
        }

        .cart-product-name {
            font-size: 13px;
        }

        .cart-product-price {
            font-size: 13px;
        }

        .summary-card {
            padding: 18px;
        }
    }
</style>

<div class="cart-page">

    <div class="cart-heading">
        <h1>Keranjang Belanja</h1>
        <p>Periksa kembali pesanan makanan favoritmu sebelum checkout.</p>
    </div>

    @if($items->isNotEmpty())

        <div class="cart-layout">

            <div class="cart-main">

                <div class="cart-section-title">
                    <h3>Daftar Pesanan</h3>
                    <span class="cart-count">{{ $items->count() }} Produk</span>
                </div>

                @foreach($items as $item)

                    @php
                        $cartId = data_get($item, 'id');
                        $product = data_get($item, 'product');
                        $name = data_get($item, 'name', data_get($product, 'name', 'Produk'));
                        $price = (float) data_get($item, 'price', data_get($product, 'price', 0));
                        $quantity = (int) data_get($item, 'quantity', 1);
                        $image = data_get($item, 'image', data_get($product, 'image'));
                        $merchant = data_get($item, 'merchant_name', data_get($product, 'merchant_name', data_get($product, 'merchant.store_name', 'Merchant MEALORA')));
                    @endphp

                    <div class="cart-item">

                        <div class="cart-image">
                            @if($image)
                                <img src="{{ asset('storage/' . $image) }}" alt="{{ $name }}">
                            @else
                                <i class="fas fa-utensils"></i>
                            @endif
                        </div>

                        <div class="cart-item-info">

                            <div class="cart-merchant">
                                <i class="fas fa-store"></i>
                                {{ $merchant }}
                            </div>

                            <div class="cart-product-name">
                                {{ $name }}
                            </div>

                            <div class="cart-product-price">
                                {{ $formatRupiah($price) }}
                            </div>

                            <div class="cart-item-actions">

                                <div class="quantity-control">
                                    <form method="POST"
                                          action="{{ route('customer.cart.update', $cartId) }}"
                                          style="display:inline-flex;margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ max(1, $quantity - 1) }}">
                                        <button type="submit"
                                                class="quantity-minus"
                                                aria-label="Kurangi jumlah"
                                                {{ $quantity <= 1 ? 'disabled' : '' }}>&minus;</button>
                                    </form>

                                    <span>{{ $quantity }}</span>

                                    <form method="POST"
                                          action="{{ route('customer.cart.update', $cartId) }}"
                                          style="display:inline-flex;margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $quantity + 1 }}">
                                        <button type="submit"
                                                class="quantity-plus"
                                                aria-label="Tambah jumlah">+</button>
                                    </form>
                                </div>

                                <form method="POST"
                                      action="{{ route('customer.cart.destroy', $cartId) }}"
                                      style="display:inline-flex;margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="remove-button">
                                        <i class="far fa-trash-alt"></i>
                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </div>

                        <div class="cart-item-total">
                            {{ $formatRupiah($price * $quantity) }}
                        </div>

                    </div>

                @endforeach

            </div>

            <aside class="summary-card">

                <h3>Ringkasan Belanja</h3>

                <div class="summary-row">
                    <span>Total harga produk</span>
                    <strong>{{ $formatRupiah($subtotal) }}</strong>
                </div>

                <div class="summary-row">
                    <span>Ongkos kirim</span>
                    <strong>{{ $shippingFee > 0 ? $formatRupiah($shippingFee) : 'Dihitung saat checkout' }}</strong>
                </div>

                <div class="summary-row">
                    <span>Diskon</span>
                    <strong style="color:#16A36A;">
                        -{{ $formatRupiah($discount) }}
                    </strong>
                </div>

                @if(session('success'))
                    <div style="padding:10px;background:#EAF8F1;color:#168A55;border-radius:9px;margin:12px 0;font-size:12px;">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div style="padding:10px;background:#FFF0F0;color:#D94A55;border-radius:9px;margin:12px 0;font-size:12px;">{{ session('error') }}</div>
                @endif

                @if($appliedPromo)
                    <div style="padding:12px;background:#EAF8F1;border-radius:10px;margin:18px 0;color:#168A55;">
                        <strong><i class="fas fa-ticket-alt"></i> {{ $appliedPromo->code }}</strong>
                        <div style="font-size:11px;margin:5px 0;">{{ $appliedPromo->name }} berhasil diterapkan.</div>
                        <form method="POST" action="{{ route('customer.cart.remove-voucher') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:0;background:transparent;color:#D94A55;font-weight:700;cursor:pointer;padding:0;">Lepas voucher</button>
                        </form>
                    </div>
                @else
                    <form class="voucher-box" method="POST" action="{{ route('customer.cart.apply-voucher') }}">
                        @csrf
                        <input type="text" name="code" placeholder="Masukkan kode voucher" required>
                        <button type="submit">Pakai</button>
                    </form>
                @endif

                <div class="summary-divider"></div>

                <div class="total-row">
                    <span>Total sementara</span>
                    <strong>{{ $formatRupiah($total) }}</strong>
                </div>

                <a href="{{ url('/checkout') }}" class="checkout-button">
                    Lanjut ke Checkout
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>

                <a href="{{ url('/products') }}" class="continue-shopping">
                    <i class="fas fa-arrow-left"></i>
                    Lanjut Belanja
                </a>

                <div class="delivery-info">
                    <i class="fas fa-shield-alt"></i>
                    <div>
                        <strong>Belanja Aman di MEALORA</strong>
                        <span>Periksa kembali alamat dan rincian pesanan sebelum melakukan pembayaran.</span>
                    </div>
                </div>

            </aside>

        </div>

    @else

        <div class="cart-main empty-cart">

            <div class="empty-cart-icon">
                <i class="fas fa-shopping-basket"></i>
            </div>

            <h3>Keranjangmu Masih Kosong</h3>

            <p>
                Sepertinya kamu belum menambahkan makanan.
                Yuk, temukan makanan favoritmu sekarang!
            </p>

            <a href="{{ url('/products') }}" class="checkout-button"
               style="max-width:220px;margin:auto;">
                <i class="fas fa-utensils mr-2"></i>
                Jelajahi Menu
            </a>

        </div>

    @endif

</div>



@endsection