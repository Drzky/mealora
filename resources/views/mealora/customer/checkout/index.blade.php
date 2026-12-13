
@extends('mealora.customer.layouts.app')

@section('title', 'Checkout')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">

@php
    $items = collect($cartItems ?? $cart ?? []);
    $subtotal = (float) ($subtotal ?? $items->sum(fn ($item) => (float) data_get($item, 'product.price', 0) * (int) data_get($item, 'quantity', 1)));
    $shippingFee = (float) ($shippingFee ?? 0);
    $discount = (float) ($discount ?? 0);
    $total = max(0, $subtotal + $shippingFee - $discount);
    $formatRupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
    $customer = auth()->user();
@endphp

<style>
    .checkout-page {
        max-width: 1250px;
        margin: 0 auto;
        padding-bottom: 45px;
    }

    .checkout-heading {
        margin-bottom: 25px;
    }

    .checkout-heading h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 27px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 5px;
    }

    .checkout-heading p {
        color: #8490A5;
        font-size: 14px;
        margin: 0;
    }

    .checkout-progress {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 27px;
        flex-wrap: wrap;
    }

    .progress-step {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #A1AABC;
        font-size: 12px;
        font-weight: 700;
    }

    .progress-number {
        width: 27px;
        height: 27px;
        border-radius: 50%;
        background: #EDF0F6;
        color: #8490A5;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 11px;
    }

    .progress-step.active {
        color: #2455D6;
    }

    .progress-step.active .progress-number {
        background: #2455D6;
        color: white;
    }

    .progress-line {
        width: 45px;
        height: 2px;
        background: #E6EAF2;
    }

    .checkout-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 365px;
        gap: 24px;
        align-items: start;
    }

    .checkout-left {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .checkout-card,
    .checkout-summary {
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 17px;
        padding: 23px;
        box-shadow: 0 5px 22px rgba(28, 45, 85, .035);
    }

    .checkout-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 21px;
    }

    .checkout-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .checkout-card-heading h3 {
        font-size: 15px;
        font-weight: 800;
        color: #202B45;
        margin: 0 0 3px;
    }

    .checkout-card-heading p {
        font-size: 11px;
        color: #8490A5;
        margin: 0;
    }

    .checkout-form-group {
        margin-bottom: 17px;
    }

    .checkout-form-group:last-child {
        margin-bottom: 0;
    }

    .checkout-form-group label {
        display: block;
        color: #46516A;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .checkout-form-group label span {
        color: #E45B65;
    }

    .checkout-input {
        width: 100%;
        border: 1px solid #E4E9F2;
        border-radius: 10px;
        padding: 12px 13px;
        font-size: 13px;
        color: #202B45;
        background: #fff;
        outline: none;
        transition: .2s;
        box-sizing: border-box;
    }

    .checkout-input:focus {
        border-color: #2455D6;
        box-shadow: 0 0 0 3px rgba(36, 85, 214, .08);
    }

    .checkout-input::placeholder {
        color: #A8B1C0;
    }

    textarea.checkout-input {
        resize: vertical;
        min-height: 85px;
    }

    .checkout-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .checkout-map-tools {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin: 14px 0 10px;
    }

    .checkout-location-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 0;
        border-radius: 9px;
        padding: 11px 14px;
        background: #2455D6;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .checkout-location-button:disabled {
        opacity: .65;
        cursor: wait;
    }

    .checkout-coordinate-status {
        color: #8490A5;
        font-size: 11px;
        line-height: 1.5;
    }

    #checkoutMap {
        width: 100%;
        height: 320px;
        border: 1px solid #E4E9F2;
        border-radius: 12px;
        overflow: hidden;
        background: #F3F6FB;
    }

    @media(max-width: 600px) {
        #checkoutMap {
            height: 260px;
        }
    }

    .address-note {
        display: flex;
        gap: 9px;
        align-items: flex-start;
        background: #F3F7FF;
        border-radius: 10px;
        padding: 12px;
        color: #64728D;
        font-size: 11px;
        line-height: 1.6;
        margin-top: 16px;
    }

    .address-note i {
        color: #2455D6;
        margin-top: 2px;
    }

    .delivery-option,
    .payment-option {
        display: flex;
        align-items: center;
        gap: 13px;
        border: 1px solid #E7EBF3;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 11px;
        cursor: pointer;
        transition: .2s;
    }

    .delivery-option:last-child,
    .payment-option:last-child {
        margin-bottom: 0;
    }

    .delivery-option:has(input:checked),
    .payment-option:has(input:checked) {
        border-color: #2455D6;
        background: #F5F8FF;
    }

    .delivery-option input,
    .payment-option input {
        accent-color: #2455D6;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .option-icon {
        width: 38px;
        height: 38px;
        background: #F0F3F9;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2455D6;
        flex-shrink: 0;
    }

    .option-info {
        flex: 1;
        min-width: 0;
    }

    .option-info strong {
        display: block;
        font-size: 13px;
        color: #202B45;
        margin-bottom: 3px;
    }

    .option-info span {
        display: block;
        font-size: 11px;
        color: #8490A5;
    }

    .option-price {
        font-size: 12px;
        font-weight: 800;
        color: #202B45;
        white-space: nowrap;
    }

    .checkout-summary {
        position: sticky;
        top: 105px;
    }

    .checkout-summary h3 {
        color: #202B45;
        font-size: 17px;
        font-weight: 800;
        margin: 0 0 19px;
    }

    .summary-product {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px 0;
        border-bottom: 1px solid #F0F2F7;
    }

    .summary-product-image {
        width: 54px;
        height: 54px;
        border-radius: 10px;
        background: #F1F4F9;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #AAB4C5;
    }

    .summary-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .summary-product-info {
        flex: 1;
        min-width: 0;
    }

    .summary-product-info strong {
        display: block;
        color: #202B45;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 4px;
    }

    .summary-product-info span {
        color: #8490A5;
        font-size: 11px;
    }

    .summary-product-price {
        color: #202B45;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .summary-calculation {
        padding-top: 17px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: #8490A5;
        font-size: 12px;
        margin-bottom: 14px;
    }

    .summary-row strong {
        color: #202B45;
        font-weight: 700;
    }

    .summary-divider {
        border-top: 1px dashed #E1E6F0;
        margin: 17px 0;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .summary-total span {
        color: #202B45;
        font-size: 13px;
        font-weight: 800;
    }

    .summary-total strong {
        color: #2455D6;
        font-size: 19px;
        font-weight: 900;
    }

    .place-order-button {
        width: 100%;
        border: 0;
        border-radius: 11px;
        background: #2455D6;
        color: #fff;
        padding: 14px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .place-order-button:hover {
        background: #173EA9;
        transform: translateY(-2px);
    }

    .place-order-button:disabled {
        background: #AAB6D1;
        cursor: not-allowed;
        transform: none;
    }

    .checkout-security {
        text-align: center;
        margin-top: 15px;
        font-size: 10px;
        color: #8490A5;
    }

    .checkout-security i {
        color: #16A36A;
        margin-right: 4px;
    }

    .back-cart {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #2455D6;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        margin-top: 17px;
    }

    .empty-checkout {
        text-align: center;
        background: #fff;
        padding: 65px 20px;
        border-radius: 17px;
        border: 1px solid #EDF0F6;
    }

    .empty-checkout i {
        font-size: 45px;
        color: #2455D6;
        margin-bottom: 17px;
    }

    .empty-checkout h3 {
        color: #202B45;
        font-size: 18px;
        font-weight: 800;
    }

    .empty-checkout p {
        color: #8490A5;
        font-size: 13px;
    }

    .empty-checkout a {
        display: inline-block;
        margin-top: 12px;
        background: #2455D6;
        color: #fff;
        text-decoration: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 12px;
        font-weight: 800;
    }

    @media(max-width: 950px) {
        .checkout-layout {
            grid-template-columns: 1fr;
        }

        .checkout-summary {
            position: static;
        }
    }

    @media(max-width: 600px) {
        .checkout-heading h1 {
            font-size: 22px;
        }

        .checkout-card,
        .checkout-summary {
            padding: 17px;
        }

        .checkout-form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .checkout-progress {
            gap: 7px;
        }

        .progress-line {
            width: 20px;
        }

        .progress-step {
            font-size: 10px;
            gap: 5px;
        }

        .progress-number {
            width: 23px;
            height: 23px;
        }
    }
</style>

<div class="checkout-page">

    <div class="checkout-heading">
        <h1>Checkout</h1>
        <p>Selesaikan pesananmu dan nikmati makanan favorit dari MEALORA.</p>
    </div>

    <div class="checkout-progress">
        <div class="progress-step">
            <div class="progress-number"><i class="fas fa-check"></i></div>
            Keranjang
        </div>

        <div class="progress-line"></div>

        <div class="progress-step active">
            <div class="progress-number">2</div>
            Checkout
        </div>

        <div class="progress-line"></div>

        <div class="progress-step">
            <div class="progress-number">3</div>
            Pembayaran
        </div>
    </div>

    @if($items->isNotEmpty())

        <form action="{{ url('/checkout') }}" method="POST" id="checkoutForm">
            @csrf

            <div class="checkout-layout">

                <div class="checkout-left">

                    {{-- INFORMASI PENERIMA --}}
                    <section class="checkout-card">

                        <div class="checkout-card-heading">
                            <div class="checkout-icon">
                                <i class="fas fa-user"></i>
                            </div>

                            <div>
                                <h3>Informasi Penerima</h3>
                                <p>Masukkan informasi orang yang menerima pesanan.</p>
                            </div>
                        </div>

                        <div class="checkout-form-group">
                            <label for="recipient_name">
                                Nama Penerima <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="recipient_name"
                                id="recipient_name"
                                class="checkout-input"
                                placeholder="Masukkan nama penerima"
                                value="{{ old('recipient_name', $customer->name ?? '') }}"
                                required
                            >

                            @error('recipient_name')
                                <small style="color:#E45B65;">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="checkout-form-group">
                            <label for="recipient_phone">
                                Nomor Telepon <span>*</span>
                            </label>

                            <input
                                type="tel"
                                name="recipient_phone"
                                id="recipient_phone"
                                class="checkout-input"
                                placeholder="Contoh: 081234567890"
                                value="{{ old('recipient_phone', $customer->phone ?? '') }}"
                                required
                            >

                            @error('recipient_phone')
                                <small style="color:#E45B65;">{{ $message }}</small>
                            @enderror
                        </div>

                    </section>

                    {{-- ALAMAT PENGIRIMAN --}}
                    <section class="checkout-card">

                        <div class="checkout-card-heading">
                            <div class="checkout-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>

                            <div>
                                <h3>Alamat Pengiriman</h3>
                                <p>Tentukan lokasi tujuan pengantaran makanan.</p>
                            </div>
                        </div>

                        <div class="checkout-form-group">
                            <label for="shipping_address">
                                Alamat Lengkap <span>*</span>
                            </label>

                            <textarea
                                name="shipping_address"
                                id="shipping_address"
                                class="checkout-input"
                                placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota..."
                                required
                            >{{ old('shipping_address', $customer->address ?? '') }}</textarea>

                            @error('shipping_address')
                                <small style="color:#E45B65;">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="checkout-form-grid">

                            <div class="checkout-form-group">
                                <label for="address_detail">Detail Lokasi</label>

                                <input
                                    type="text"
                                    name="address_detail"
                                    id="address_detail"
                                    class="checkout-input"
                                    placeholder="Contoh: Rumah pagar hitam"
                                    value="{{ old('address_detail') }}"
                                >
                            </div>

                            <div class="checkout-form-group">
                                <label for="postal_code">Kode Pos</label>

                                <input
                                    type="text"
                                    name="postal_code"
                                    id="postal_code"
                                    class="checkout-input"
                                    placeholder="Masukkan kode pos"
                                    value="{{ old('postal_code') }}"
                                >
                            </div>

                        </div>

                        <div class="checkout-form-group">
                            <label>Pin Lokasi Pengantaran</label>

                            <div class="checkout-map-tools">
                                <button type="button" class="checkout-location-button" id="useMyLocation">
                                    <i class="fas fa-crosshairs"></i>
                                    Gunakan Lokasi Saya
                                </button>
                                <span class="checkout-coordinate-status" id="coordinateStatus" aria-live="polite">
                                    Pilih lokasi pada peta atau gunakan lokasi perangkat.
                                </span>
                            </div>

                            <div id="checkoutMap" role="application" aria-label="Peta untuk memilih lokasi pengantaran"></div>

                            <input type="hidden" name="customer_latitude" id="customer_latitude"
                                   value="{{ old('customer_latitude') }}">
                            <input type="hidden" name="customer_longitude" id="customer_longitude"
                                   value="{{ old('customer_longitude') }}">

                            @error('customer_latitude')
                                <small style="color:#E45B65;">{{ $message }}</small>
                            @enderror
                            @error('customer_longitude')
                                <small style="color:#E45B65;">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="address-note">
                            <i class="fas fa-info-circle"></i>
                            <span>
                                Pastikan alamat yang dimasukkan benar agar driver dapat
                                menemukan lokasi pengantaran dengan mudah.
                            </span>
                        </div>

                    </section>

                    {{-- METODE PENGIRIMAN --}}
                    <section class="checkout-card">

                        <div class="checkout-card-heading">
                            <div class="checkout-icon">
                                <i class="fas fa-motorcycle"></i>
                            </div>

                            <div>
                                <h3>Metode Pengiriman</h3>
                                <p>Pilih metode pengiriman pesananmu.</p>
                            </div>
                        </div>

                        <label class="delivery-option">
                            <input
                                type="radio"
                                name="delivery_method"
                                value="regular"
                                checked
                            >

                            <div class="option-icon">
                                <i class="fas fa-motorcycle"></i>
                            </div>

                            <div class="option-info">
                                <strong>Pengiriman Reguler</strong>
                                <span>Pengiriman standar MEALORA.</span>
                            </div>

                            <div class="option-price">Standar</div>
                        </label>

                        <label class="delivery-option">
                            <input
                                type="radio"
                                name="delivery_method"
                                value="express"
                            >

                            <div class="option-icon">
                                <i class="fas fa-bolt"></i>
                            </div>

                            <div class="option-info">
                                <strong>Pengiriman Express</strong>
                                <span>Prioritas pengantaran pesanan.</span>
                            </div>

                            <div class="option-price">Express</div>
                        </label>

                    </section>

                    {{-- CATATAN PESANAN --}}
                    <section class="checkout-card">

                        <div class="checkout-card-heading">
                            <div class="checkout-icon">
                                <i class="fas fa-comment-alt"></i>
                            </div>

                            <div>
                                <h3>Catatan Pesanan</h3>
                                <p>Berikan instruksi tambahan untuk merchant.</p>
                            </div>
                        </div>

                        <div class="checkout-form-group">
                            <textarea
                                name="customer_note"
                                class="checkout-input"
                                placeholder="Contoh: Sambal dipisah, jangan terlalu pedas, atau instruksi lainnya..."
                            >{{ old('customer_note') }}</textarea>
                        </div>

                    </section>

                    {{-- METODE PEMBAYARAN --}}
                    <section class="checkout-card">

                        <div class="checkout-card-heading">
                            <div class="checkout-icon">
                                <i class="fas fa-wallet"></i>
                            </div>

                            <div>
                                <h3>Metode Pembayaran</h3>
                                <p>Pilih metode pembayaran yang tersedia.</p>
                            </div>
                        </div>

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="cash"
                                checked
                                required
                            >

                            <div class="option-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>

                            <div class="option-info">
                                <strong>Cash on Delivery (COD)</strong>
                                <span>Bayar langsung kepada driver saat pesanan diterima.</span>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="bank_transfer"
                            >

                            <div class="option-icon">
                                <i class="fas fa-university"></i>
                            </div>

                            <div class="option-info">
                                <strong>Transfer Bank</strong>
                                <span>Pembayaran melalui transfer bank.</span>
                            </div>
                        </label>

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="payment_method"
                                value="e_wallet"
                            >

                            <div class="option-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>

                            <div class="option-info">
                                <strong>E-Wallet</strong>
                                <span>Pembayaran melalui dompet digital.</span>
                            </div>
                        </label>

                    </section>

                </div>

                {{-- RINGKASAN PESANAN --}}
                <aside class="checkout-summary">

                    <h3>Ringkasan Pesanan</h3>

                    @foreach($items as $item)

                        @php
                            $product = data_get($item, 'product');
                            $name = data_get($item, 'name', data_get($product, 'name', 'Produk'));
                            $price = (float) data_get($item, 'price', data_get($product, 'price', 0));
                            $quantity = (int) data_get($item, 'quantity', 1);
                            $image = data_get($item, 'image', data_get($product, 'image'));
                        @endphp

                        <div class="summary-product">

                            <div class="summary-product-image">
                                @if($image)
                                    <img src="{{ asset('storage/' . $image) }}" alt="{{ $name }}">
                                @else
                                    <i class="fas fa-utensils"></i>
                                @endif
                            </div>

                            <div class="summary-product-info">
                                <strong>{{ $name }}</strong>
                                <span>{{ $quantity }} produk × {{ $formatRupiah($price) }}</span>
                            </div>

                            <div class="summary-product-price">
                                {{ $formatRupiah($price * $quantity) }}
                            </div>

                        </div>

                    @endforeach

                    @if($appliedPromo)
                        <div style="padding:12px;background:#EAF8F1;border-radius:10px;margin:15px 0;color:#168A55;">
                            <strong><i class="fas fa-ticket-alt"></i> Voucher {{ $appliedPromo->code }} aktif</strong>
                            <div style="font-size:11px;margin-top:4px;">{{ $appliedPromo->name }}</div>
                        </div>
                    @endif

                    @error('voucher')
                        <div style="color:#D94A55;font-size:12px;margin-bottom:10px;">{{ $message }}</div>
                    @enderror

                    <div class="summary-calculation">

                        <div class="summary-row">
                            <span>Subtotal produk</span>
                            <strong>{{ $formatRupiah($subtotal) }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>Ongkos kirim</span>
                            <strong>{{ $formatRupiah($shippingFee) }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>Diskon</span>
                            <strong style="color:#16A36A;">
                                -{{ $formatRupiah($discount) }}
                            </strong>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-total">
                            <span>Total Pembayaran</span>
                            <strong>{{ $formatRupiah($total) }}</strong>
                        </div>

                    </div>

                    <button type="submit" class="place-order-button">
                        Buat Pesanan
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>

                    <div class="checkout-security">
                        <i class="fas fa-shield-alt"></i>
                        Informasi pesanan dan pembayaran diproses dengan aman.
                    </div>

                    <a href="{{ url('/cart') }}" class="back-cart">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Keranjang
                    </a>

                </aside>

            </div>

        </form>

    @else

        <div class="empty-checkout">
            <i class="fas fa-shopping-basket"></i>
            <h3>Keranjang Belanja Kosong</h3>
            <p>Tambahkan produk terlebih dahulu sebelum melanjutkan checkout.</p>

            <a href="{{ url('/products') }}">
                Jelajahi Menu
            </a>
        </div>

    @endif

</div>


@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let checkoutMap;
    let checkoutMarker;

    function setCheckoutLocation(latitude, longitude, zoom = 16) {
        const lat = Number(latitude);
        const lng = Number(longitude);
        if (!Number.isFinite(lat) || !Number.isFinite(lng) || lat < -90 || lat > 90 || lng < -180 || lng > 180) return;

        document.getElementById('customer_latitude').value = lat.toFixed(7);
        document.getElementById('customer_longitude').value = lng.toFixed(7);
        const position = [lat, lng];

        if (checkoutMap) {
            checkoutMap.setView(position, zoom);
            if (!checkoutMarker) {
                checkoutMarker = L.marker(position, { draggable: true }).addTo(checkoutMap);
                checkoutMarker.bindPopup('Lokasi Pengantaran').openPopup();
                checkoutMarker.on('dragend', function (event) {
                    const point = event.target.getLatLng();
                    setCheckoutLocation(point.lat, point.lng, checkoutMap.getZoom());
                });
            } else {
                checkoutMarker.setLatLng(position);
            }
        }
        document.getElementById('coordinateStatus').textContent =
            'Lokasi dipilih: ' + lat.toFixed(6) + ', ' + lng.toFixed(6);
    }

    function initCheckoutMap() {
        const mapElement = document.getElementById('checkoutMap');
        if (!mapElement || typeof L === 'undefined') return;

        const savedLat = document.getElementById('customer_latitude').value;
        const savedLng = document.getElementById('customer_longitude').value;
        const hasSavedLocation = savedLat !== '' && savedLng !== '';
        const initialCenter = hasSavedLocation ? [Number(savedLat), Number(savedLng)] : [-2.5, 118];

        checkoutMap = L.map('checkoutMap').setView(initialCenter, hasSavedLocation ? 16 : 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
        }).addTo(checkoutMap);

        if (hasSavedLocation) setCheckoutLocation(savedLat, savedLng, 16);
        checkoutMap.on('click', function (event) {
            setCheckoutLocation(event.latlng.lat, event.latlng.lng);
        });

        const locationButton = document.getElementById('useMyLocation');
        if (locationButton) {
            locationButton.addEventListener('click', function () {
                const button = this;
                const status = document.getElementById('coordinateStatus');
                if (!navigator.geolocation) {
                    status.textContent = 'Browser ini tidak mendukung fitur lokasi.';
                    return;
                }
                button.disabled = true;
                status.textContent = 'Mengambil lokasi perangkat...';
                navigator.geolocation.getCurrentPosition(
                    function (position) {
                        setCheckoutLocation(position.coords.latitude, position.coords.longitude);
                        button.disabled = false;
                    },
                    function (error) {
                        const messages = {
                            1: 'Izin lokasi ditolak. Aktifkan izin lokasi pada browser.',
                            2: 'Lokasi perangkat tidak tersedia. Coba pilih titik pada peta.',
                            3: 'Permintaan lokasi terlalu lama. Silakan coba lagi.'
                        };
                        status.textContent = messages[error.code] || 'Gagal mengambil lokasi perangkat.';
                        button.disabled = false;
                    },
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            });
        }
        setTimeout(function () { checkoutMap.invalidateSize(); }, 250);
    }

    document.addEventListener('DOMContentLoaded', initCheckoutMap);
</script>
@endpush

@endsection
