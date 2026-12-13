@extends('mealora.customer.layouts.app')

@section('title', ($product->name ?? 'Detail Produk') . ' | MEALORA')

@section('content')

@php
    $merchant = $product->merchant ?? null;

    $merchantName = $merchant->store_name
        ?? $product->merchant_name
        ?? 'Merchant MEALORA';

    $merchantSlug = $merchant->slug ?? $merchant->id ?? null;

    $merchantUrl = $merchantSlug
        ? url('/merchants/' . $merchantSlug)
        : url('/merchants');

    $imageUrl = $product->image
        ? asset('storage/' . $product->image)
        : null;

    $isAvailable = (bool) $product->is_available
        && (int) $product->stock > 0;

    $price = (float) $product->price;
@endphp


<div class="product-detail-page">

    {{-- BREADCRUMB --}}
    <nav class="product-breadcrumb">
        <a href="{{ url('/') }}">Beranda</a>
        <i class="fa-solid fa-chevron-right"></i>
        <a href="{{ url('/products') }}">Semua Menu</a>
        <i class="fa-solid fa-chevron-right"></i>
        <span>{{ $product->name }}</span>
    </nav>


    {{-- MAIN PRODUCT DETAIL --}}
    <section class="product-detail-container">

        {{-- PRODUCT IMAGE --}}
        <div class="product-detail-gallery">

            <div class="product-main-image">

                @if($imageUrl)
                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $product->name }}"
                        id="productMainImage"
                    >
                @else
                    <div class="product-detail-placeholder">
                        <i class="fa-solid fa-utensils"></i>
                        <span>MEALORA FOOD</span>
                    </div>
                @endif

                @if($product->is_eco_food)
                    <span class="detail-eco-badge">
                        <i class="fa-solid fa-leaf"></i>
                        ECO FOOD
                    </span>
                @endif

                @unless($isAvailable)
                    <div class="detail-unavailable-overlay">
                        <span>Produk Tidak Tersedia</span>
                    </div>
                @endunless

            </div>

            <div class="product-image-caption">
                <i class="fa-regular fa-image"></i>
                <span>Foto produk {{ $product->name }}</span>
            </div>

        </div>


        {{-- PRODUCT INFORMATION --}}
        <div class="product-detail-information">

            <div class="detail-category-row">

                @if($product->category)
                    <span class="detail-category">
                        <i class="fa-solid fa-utensils"></i>
                        {{ $product->category }}
                    </span>
                @endif

                @if($product->is_eco_food)
                    <span class="detail-eco-text">
                        <i class="fa-solid fa-leaf"></i>
                        Pilihan Eco Food
                    </span>
                @endif

            </div>


            <h1 class="detail-product-name">
                {{ $product->name }}
            </h1>


            <div class="detail-merchant">

                <div class="detail-merchant-icon">
                    <i class="fa-solid fa-store"></i>
                </div>

                <div class="detail-merchant-info">
                    <span>Disediakan oleh</span>
                    <a href="{{ $merchantUrl }}">
                        {{ $merchantName }}
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

            </div>


            <div class="detail-price-section">
                <span class="detail-price-label">Harga Produk</span>

                <strong>
                    Rp{{ number_format($price, 0, ',', '.') }}
                </strong>

                <span class="detail-price-note">
                    Harga per porsi
                </span>
            </div>


            {{-- AVAILABILITY --}}
            <div class="detail-availability {{ $isAvailable ? 'available' : 'unavailable' }}">

                <i class="fa-solid {{ $isAvailable ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>

                <div>
                    <strong>
                        {{ $isAvailable ? 'Produk Tersedia' : 'Produk Tidak Tersedia' }}
                    </strong>

                    <span>
                        {{ $isAvailable ? 'Siap dipesan sekarang.' : 'Maaf, produk sedang tidak dapat dipesan.' }}
                    </span>
                </div>

                @if($isAvailable)
                    <span class="detail-stock">
                        Stok: {{ $product->stock }}
                    </span>
                @endif

            </div>


            {{-- DESCRIPTION --}}
            <div class="detail-description-section">

                <h3>Deskripsi Produk</h3>

                <p>
                    {{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}
                </p>

            </div>


            {{-- QUANTITY --}}
            <div class="detail-order-section">

                <div class="detail-quantity-heading">
                    <strong>Jumlah Pesanan</strong>
                    <span>Pilih jumlah yang ingin dipesan.</span>
                </div>


                <div class="detail-quantity-control">

                    <button
                        type="button"
                        id="quantityMinus"
                        aria-label="Kurangi jumlah"
                        {{ !$isAvailable ? 'disabled' : '' }}
                    >
                        <i class="fa-solid fa-minus"></i>
                    </button>

                    <input
                        type="number"
                        id="productQuantity"
                        value="{{ $isAvailable ? 1 : 0 }}"
                        min="{{ $isAvailable ? 1 : 0 }}"
                        max="{{ $product->stock }}"
                        readonly
                    >

                    <button
                        type="button"
                        id="quantityPlus"
                        aria-label="Tambah jumlah"
                        {{ !$isAvailable ? 'disabled' : '' }}
                    >
                        <i class="fa-solid fa-plus"></i>
                    </button>

                </div>

            </div>


            {{-- TOTAL PRICE --}}
            <div class="detail-total-row">

                <span>Total Harga</span>

                <strong id="productTotalPrice">
                    Rp{{ number_format($isAvailable ? $price : 0, 0, ',', '.') }}
                </strong>

            </div>


            {{-- ACTION BUTTONS --}}
            <form method="POST" action="{{ route('customer.cart.store') }}" id="addToCartForm">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" id="cartQuantityInput" value="{{ $isAvailable ? 1 : 0 }}">

                <div class="detail-action-buttons">

                    <button
                        type="submit"
                        id="addProductToCart"
                        class="detail-add-cart-button"
                        data-product-id="{{ $product->id }}"
                        data-product-name="{{ $product->name }}"
                        data-product-price="{{ $price }}"
                        {{ !$isAvailable ? 'disabled' : '' }}
                    >
                        <i class="fa-solid fa-cart-plus"></i>
                        Tambah ke Keranjang
                    </button>

                    <a href="{{ url('/products') }}" class="detail-back-button">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </a>

                </div>
            </form>


            <div class="detail-security-note">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Pesan makanan dengan mudah melalui MEALORA.</span>
            </div>

        </div>

    </section>


    {{-- PRODUCT BENEFITS --}}
    <section class="product-benefit-section">

        <div class="product-benefit-item">
            <div class="benefit-icon">
                <i class="fa-solid fa-basket-shopping"></i>
            </div>

            <div>
                <strong>Mudah Dipesan</strong>
                <span>Pilih menu favoritmu dengan praktis.</span>
            </div>
        </div>


        <div class="product-benefit-item">
            <div class="benefit-icon">
                <i class="fa-solid fa-motorcycle"></i>
            </div>

            <div>
                <strong>Pesan dan Antar</strong>
                <span>Nikmati kemudahan layanan pengantaran.</span>
            </div>
        </div>


        <div class="product-benefit-item">
            <div class="benefit-icon">
                <i class="fa-solid fa-heart"></i>
            </div>

            <div>
                <strong>Pengalaman MEALORA</strong>
                <span>Temukan pilihan makanan favoritmu.</span>
            </div>
        </div>

    </section>


</div>

@endsection


@push('styles')

<style>

/* =====================================================
   PRODUCT DETAIL PAGE
===================================================== */

.product-detail-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding-bottom: 30px;
}


/* =====================================================
   BREADCRUMB
===================================================== */

.product-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;

    margin-bottom: 22px;

    color: #8995AA;
    font-size: 10px;
}

.product-breadcrumb a {
    color: #64718A;
    transition: .2s;
}

.product-breadcrumb a:hover {
    color: #2455D6;
}

.product-breadcrumb i {
    color: #B8C1D0;
    font-size: 9px;
}

.product-breadcrumb span {
    color: #2455D6;
    font-weight: 700;
}


/* =====================================================
   MAIN CONTAINER
===================================================== */

.product-detail-container {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 35px;

    padding: 25px;

    border: 1px solid #E9EDF5;
    border-radius: 18px;

    background: #FFFFFF;

    box-shadow: 0 4px 20px rgba(32,55,110,.045);
}


/* =====================================================
   PRODUCT GALLERY
===================================================== */

.product-detail-gallery {
    min-width: 0;
}

.product-main-image {
    position: relative;

    width: 100%;
    height: 420px;

    overflow: hidden;

    border-radius: 14px;

    background: #EEF3FF;
}

.product-main-image img {
    width: 100%;
    height: 100%;

    object-fit: cover;
}

.product-detail-placeholder {
    width: 100%;
    height: 100%;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;

    color: #7895D9;

    background: linear-gradient(135deg, #EAF0FF, #F8FAFF);
}

.product-detail-placeholder i {
    font-size: 85px;
}

.product-detail-placeholder span {
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 2px;
}

.detail-eco-badge {
    position: absolute;
    top: 17px;
    left: 17px;

    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 9px 13px;

    border-radius: 8px;

    color: #147A4B;
    background: #E4F8ED;

    font-size: 10px;
    font-weight: 900;
}

.detail-unavailable-overlay {
    position: absolute;
    inset: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    background: rgba(20,30,50,.45);
}

.detail-unavailable-overlay span {
    padding: 12px 18px;

    border-radius: 8px;

    color: #FFFFFF;
    background: rgba(30,39,56,.9);

    font-size: 12px;
    font-weight: 800;
}

.product-image-caption {
    display: flex;
    align-items: center;
    gap: 7px;

    margin-top: 12px;

    color: #8995AA;
    font-size: 10px;
}


/* =====================================================
   PRODUCT INFORMATION
===================================================== */

.product-detail-information {
    min-width: 0;
    padding: 5px 0;
}

.detail-category-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.detail-category,
.detail-eco-text {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    padding: 7px 10px;

    border-radius: 7px;

    font-size: 9px;
    font-weight: 800;
}

.detail-category {
    color: #2455D6;
    background: #EEF3FF;
}

.detail-eco-text {
    color: #13845B;
    background: #EAF8F0;
}

.detail-product-name {
    margin-top: 17px;

    color: #202B45;

    font-family: 'Poppins', sans-serif;
    font-size: 25px;
    font-weight: 800;
    line-height: 1.4;
}


/* =====================================================
   MERCHANT
===================================================== */

.detail-merchant {
    display: flex;
    align-items: center;
    gap: 12px;

    margin-top: 19px;
    padding: 13px;

    border: 1px solid #EDF0F6;
    border-radius: 11px;

    background: #FBFCFF;
}

.detail-merchant-icon {
    width: 42px;
    height: 42px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 11px;

    color: #2455D6;
    background: #EEF3FF;

    font-size: 16px;
}

.detail-merchant-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.detail-merchant-info > span {
    color: #8995AA;
    font-size: 9px;
}

.detail-merchant-info a {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    color: #2455D6;

    font-size: 11px;
    font-weight: 800;
}


/* =====================================================
   PRICE
===================================================== */

.detail-price-section {
    display: flex;
    flex-direction: column;
    align-items: flex-start;

    margin-top: 22px;
}

.detail-price-label {
    color: #8995AA;
    font-size: 10px;
}

.detail-price-section strong {
    margin-top: 5px;

    color: #2455D6;

    font-family: 'Poppins', sans-serif;
    font-size: 29px;
    font-weight: 900;
}

.detail-price-note {
    margin-top: 4px;

    color: #A1AABD;
    font-size: 9px;
}


/* =====================================================
   AVAILABILITY
===================================================== */

.detail-availability {
    display: flex;
    align-items: center;
    gap: 11px;

    margin-top: 19px;
    padding: 13px;

    border-radius: 10px;
}

.detail-availability.available {
    color: #13845B;
    background: #F0FAF4;
}

.detail-availability.unavailable {
    color: #D94D5A;
    background: #FFF1F2;
}

.detail-availability > i {
    font-size: 17px;
}

.detail-availability > div {
    display: flex;
    flex: 1;
    flex-direction: column;
    gap: 4px;
}

.detail-availability strong {
    font-size: 10px;
    font-weight: 800;
}

.detail-availability div span {
    color: #8995AA;
    font-size: 9px;
}

.detail-stock {
    font-size: 9px;
    font-weight: 800;
}


/* =====================================================
   DESCRIPTION
===================================================== */

.detail-description-section {
    margin-top: 23px;
}

.detail-description-section h3 {
    color: #202B45;

    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 800;
}

.detail-description-section p {
    margin-top: 9px;

    color: #748199;

    font-size: 11px;
    line-height: 1.9;
}


/* =====================================================
   QUANTITY
===================================================== */

.detail-order-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;

    margin-top: 23px;
    padding-top: 18px;

    border-top: 1px solid #EDF0F6;
}

.detail-quantity-heading {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.detail-quantity-heading strong {
    color: #202B45;
    font-size: 11px;
    font-weight: 800;
}

.detail-quantity-heading span {
    color: #8995AA;
    font-size: 9px;
}

.detail-quantity-control {
    display: flex;
    align-items: center;
    gap: 12px;

    padding: 5px;

    border: 1px solid #E5EAF3;
    border-radius: 9px;

    background: #FFFFFF;
}

.detail-quantity-control button {
    width: 30px;
    height: 30px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: none;
    border-radius: 7px;

    color: #2455D6;
    background: #EEF3FF;

    cursor: pointer;
    transition: .2s;
}

.detail-quantity-control button:hover:not(:disabled) {
    color: #FFFFFF;
    background: #2455D6;
}

.detail-quantity-control button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.detail-quantity-control input {
    width: 27px;

    border: none;
    outline: none;

    color: #202B45;
    background: transparent;

    font-size: 12px;
    font-weight: 800;
    text-align: center;

    appearance: textfield;
}


/* =====================================================
   TOTAL PRICE
===================================================== */

.detail-total-row {
    display: flex;
    align-items: center;
    justify-content: space-between;

    margin-top: 18px;
    padding: 15px 0;

    border-top: 1px solid #EDF0F6;
}

.detail-total-row span {
    color: #64718A;
    font-size: 11px;
    font-weight: 700;
}

.detail-total-row strong {
    color: #2455D6;

    font-family: 'Poppins', sans-serif;
    font-size: 19px;
    font-weight: 900;
}


/* =====================================================
   ACTION BUTTONS
===================================================== */

.detail-action-buttons {
    display: flex;
    gap: 10px;
}

.detail-add-cart-button,
.detail-back-button {
    min-height: 45px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    border-radius: 9px;

    font-family: inherit;
    font-size: 10px;
    font-weight: 800;

    transition: .2s;
}

.detail-add-cart-button {
    flex: 1;

    border: 1px solid #2455D6;

    color: #FFFFFF;
    background: #2455D6;

    cursor: pointer;
}

.detail-add-cart-button:hover:not(:disabled) {
    background: #173EA9;
}

.detail-add-cart-button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.detail-back-button {
    padding: 0 15px;

    border: 1px solid #DCE5FA;

    color: #2455D6;
    background: #FFFFFF;
}

.detail-back-button:hover {
    background: #EEF3FF;
}


/* =====================================================
   SECURITY NOTE
===================================================== */

.detail-security-note {
    display: flex;
    align-items: center;
    gap: 8px;

    margin-top: 16px;

    color: #8995AA;
    font-size: 9px;
}

.detail-security-note i {
    color: #16A36A;
}


/* =====================================================
   BENEFITS
===================================================== */

.product-benefit-section {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;

    margin-top: 25px;
}

.product-benefit-item {
    display: flex;
    align-items: center;
    gap: 12px;

    padding: 17px;

    border: 1px solid #E9EDF5;
    border-radius: 12px;

    background: #FFFFFF;
}

.benefit-icon {
    width: 39px;
    height: 39px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 11px;

    color: #2455D6;
    background: #EEF3FF;

    font-size: 15px;
}

.product-benefit-item div:last-child {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.product-benefit-item strong {
    color: #202B45;
    font-size: 10px;
    font-weight: 800;
}

.product-benefit-item span {
    color: #8995AA;
    font-size: 9px;
    line-height: 1.5;
}


/* =====================================================
   RESPONSIVE TABLET
===================================================== */

@media (max-width: 1000px) {

    .product-detail-container {
        gap: 22px;
        padding: 20px;
    }

    .product-main-image {
        height: 350px;
    }

    .detail-product-name {
        font-size: 21px;
    }

    .detail-price-section strong {
        font-size: 25px;
    }

}


/* =====================================================
   RESPONSIVE MOBILE
===================================================== */

@media (max-width: 768px) {

    .product-detail-container {
        grid-template-columns: 1fr;
        gap: 22px;

        padding: 15px;
    }

    .product-main-image {
        height: 320px;
    }

    .product-detail-information {
        padding: 0;
    }

    .detail-product-name {
        font-size: 21px;
    }

    .product-benefit-section {
        grid-template-columns: 1fr;
        gap: 9px;
    }

}

@media (max-width: 480px) {

    .product-main-image {
        height: 245px;
    }

    .detail-product-name {
        font-size: 19px;
    }

    .detail-order-section {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-quantity-control {
        align-self: flex-start;
    }

    .detail-action-buttons {
        flex-direction: column;
    }

    .detail-back-button {
        width: 100%;
    }

    .detail-add-cart-button {
        width: 100%;
    }

}



/* =========================================================
   MEALORA SKY POP 3D — PRODUCT DETAIL
   Visual-only refresh: no database/controller/route changes.
========================================================= */
.product-detail-page{
    --pd-ink:#234575;
    --pd-blue:#347ce0;
    --pd-sky:#77d4f4;
    --pd-lav:#b8a9f4;
    position:relative;
    isolation:isolate;
    padding:16px 18px 42px;
    border-radius:28px;
    background:
      radial-gradient(ellipse at 4% 5%,rgba(116,211,255,.22),transparent 28%),
      radial-gradient(ellipse at 96% 18%,rgba(190,174,255,.23),transparent 32%),
      linear-gradient(145deg,#f4f9ff 0%,#edf4ff 54%,#faf5ff 100%);
    color:var(--pd-ink);
}
.product-detail-page:before,
.product-detail-page:after{
    content:"";
    position:absolute;
    z-index:-1;
    border-radius:50%;
    pointer-events:none;
    filter:blur(1px);
}
.product-detail-page:before{
    width:230px;height:230px;right:-75px;top:220px;
    background:radial-gradient(circle,rgba(122,197,255,.18),transparent 70%);
}
.product-detail-page:after{
    width:190px;height:190px;left:-80px;bottom:100px;
    background:radial-gradient(circle,rgba(192,170,255,.17),transparent 70%);
}
.product-breadcrumb{
    color:#8193b1;
    font-size:11px;
}
.product-breadcrumb a{color:#5577ad;font-weight:700}
.product-breadcrumb a:hover{color:#347ce0}

/* Main glass panel with layered 3D depth */
.product-detail-container{
    position:relative;
    overflow:visible;
    gap:30px;
    padding:24px;
    border:1px solid rgba(255,255,255,.95);
    border-radius:26px;
    background:linear-gradient(145deg,rgba(255,255,255,.96),rgba(239,247,255,.94) 58%,rgba(247,242,255,.94));
    box-shadow:0 8px 0 rgba(103,148,216,.10),0 18px 38px rgba(50,89,153,.12),inset 0 1px 0 #fff;
    transform-style:preserve-3d;
}
.product-detail-gallery,
.product-detail-information{
    transform-style:preserve-3d;
}
.product-main-image{
    height:440px;
    border:1px solid rgba(255,255,255,.95);
    border-radius:22px;
    background:linear-gradient(135deg,#dff3ff,#e9e5ff);
    box-shadow:0 7px 0 rgba(104,148,215,.13),0 17px 27px rgba(49,87,150,.14),inset 0 1px 0 #fff;
    transform:translateZ(18px);
    animation:mealoraProductImageFloat 5.8s ease-in-out infinite;
    transform-style:preserve-3d;
}
.product-main-image img{
    transition:transform .55s cubic-bezier(.2,.8,.2,1),filter .4s ease;
}
.product-main-image:hover img{
    transform:scale(1.055);
    filter:saturate(1.06);
}
.product-detail-placeholder{
    background:linear-gradient(135deg,#dff3ff,#e7eaff 55%,#f1e9ff);
    color:#7298d8;
}
.detail-eco-badge{
    border:1px solid rgba(255,255,255,.85);
    border-radius:14px;
    background:linear-gradient(120deg,#e2faed,#c9f1dc);
    box-shadow:0 4px 0 rgba(44,145,103,.10),0 9px 18px rgba(30,100,75,.12);
}
.product-image-caption{
    color:#8193b1;
    font-size:10px;
}
.product-image-caption i{color:#6d91d1}

/* Product info */
.detail-category,
.detail-eco-text{
    border:1px solid rgba(255,255,255,.95);
    border-radius:13px;
    box-shadow:0 3px 0 rgba(99,143,211,.08),0 7px 13px rgba(53,92,154,.06);
}
.detail-category{
    color:#326cc2;
    background:linear-gradient(120deg,#e1f4ff,#e9edff);
}
.detail-eco-text{
    background:linear-gradient(120deg,#e4faef,#e8f8e9);
}
.detail-product-name{
    color:#21477f;
    letter-spacing:-.6px;
    text-shadow:0 2px 0 rgba(255,255,255,.9);
}
.detail-merchant{
    border:1px solid rgba(255,255,255,.98);
    border-radius:17px;
    background:linear-gradient(125deg,#f4faff,#f3f0ff);
    box-shadow:0 4px 0 rgba(105,148,215,.09),0 10px 18px rgba(51,91,153,.07);
    transition:transform .25s ease,box-shadow .25s ease;
}
.detail-merchant:hover{
    transform:translateY(-4px) rotateX(2deg);
    box-shadow:0 7px 0 rgba(105,148,215,.10),0 15px 22px rgba(51,91,153,.12);
}
.detail-merchant-icon{
    border-radius:14px;
    color:#fff;
    background:linear-gradient(145deg,#397fe8,#70c9ef 58%,#9c9cf0);
    box-shadow:0 4px 0 #2b62b7,0 9px 15px rgba(52,112,204,.18);
}
.detail-merchant-info a{color:#347ce0}

/* Price gets a soft gradient highlight */
.detail-price-section{
    position:relative;
    overflow:hidden;
    padding:16px 18px;
    border:1px solid rgba(255,255,255,.95);
    border-radius:18px;
    background:linear-gradient(120deg,#e5f6ff 0%,#edf0ff 58%,#f5edff 100%);
    box-shadow:0 5px 0 rgba(104,148,215,.10),0 11px 19px rgba(51,91,153,.08);
}
.detail-price-section:after{
    content:"";
    position:absolute;
    width:110px;height:110px;right:-35px;top:-55px;
    border:1px solid rgba(255,255,255,.8);
    border-radius:50%;
    box-shadow:0 0 0 12px rgba(255,255,255,.18),0 0 0 27px rgba(255,255,255,.12);
    pointer-events:none;
}
.detail-price-label,.detail-price-section strong,.detail-price-note{position:relative;z-index:1}
.detail-price-section strong{
    color:#286bd0;
    text-shadow:0 2px 0 rgba(255,255,255,.8);
}
.detail-availability{
    border:1px solid rgba(255,255,255,.95);
    border-radius:16px;
    box-shadow:0 4px 0 rgba(70,137,112,.07),0 9px 17px rgba(53,91,147,.06);
}
.detail-availability.available{background:linear-gradient(120deg,#e8faef,#f1fbf5)}
.detail-availability.unavailable{background:linear-gradient(120deg,#fff0f2,#fff7f7)}
.detail-description-section h3,
.detail-quantity-heading strong{color:#254a80}
.detail-description-section p{color:#7185a5}

/* Quantity controls and total */
.detail-quantity-control{
    border:1px solid #e2ecfb;
    border-radius:14px;
    background:linear-gradient(145deg,#fff,#f0f6ff);
    box-shadow:0 4px 0 rgba(103,148,216,.10),0 8px 15px rgba(51,91,153,.07);
}
.detail-quantity-control button{
    border-radius:10px;
    color:#fff;
    background:linear-gradient(145deg,#367ce0,#69bdf0);
    box-shadow:0 3px 0 #285eaf;
    transition:transform .2s ease,box-shadow .2s ease;
}
.detail-quantity-control button:hover:not(:disabled){
    transform:translateY(-3px) rotate(-5deg);
    color:#fff;
    background:linear-gradient(145deg,#2868cf,#54a9e9);
    box-shadow:0 5px 0 #285eaf,0 9px 14px rgba(46,105,203,.17);
}
.detail-total-row{
    padding:16px 17px;
    border:1px solid rgba(255,255,255,.95);
    border-radius:16px;
    background:linear-gradient(120deg,#f1f8ff,#f3efff);
}
.detail-total-row strong{color:#286bd0}

/* Main CTA: chunky 3D button */
.detail-add-cart-button{
    border:0;
    border-radius:15px;
    color:#fff;
    background:linear-gradient(110deg,#245bb9 0%,#347fe3 53%,#38a9e8 100%);
    box-shadow:0 5px 0 #204d9d,0 12px 22px rgba(42,105,199,.22),inset 0 1px 0 rgba(255,255,255,.28);
    transition:transform .22s ease,box-shadow .22s ease,filter .22s ease;
}
.detail-add-cart-button:hover:not(:disabled){
    transform:translateY(-4px);
    filter:saturate(1.08);
    box-shadow:0 8px 0 #204d9d,0 17px 25px rgba(42,105,199,.25),inset 0 1px 0 rgba(255,255,255,.35);
}
.detail-add-cart-button:active:not(:disabled){
    transform:translateY(1px);
    box-shadow:0 2px 0 #204d9d,0 5px 10px rgba(42,105,199,.18);
}
.detail-back-button{
    border:1px solid #dce9fb;
    border-radius:15px;
    color:#3d68a5;
    background:linear-gradient(145deg,#fff,#edf4ff);
    box-shadow:0 4px 0 rgba(104,148,215,.11),0 8px 14px rgba(51,91,153,.06);
}
.detail-back-button:hover{
    transform:translateY(-3px);
    background:linear-gradient(120deg,#e7f5ff,#eeeaff);
}
.detail-security-note{
    color:#7c8fac;
}
.detail-security-note i{color:#36a77c}

/* Benefit cards */
.product-benefit-section{gap:16px}
.product-benefit-item{
    position:relative;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.98);
    border-radius:18px;
    background:linear-gradient(145deg,#fff 0%,#f1f7ff 65%,#f6f0ff 100%);
    box-shadow:0 5px 0 rgba(105,148,215,.10),0 12px 22px rgba(51,91,153,.08);
    transform-style:preserve-3d;
    animation:mealoraBenefitFloat 6s ease-in-out infinite;
    transition:transform .25s ease,box-shadow .25s ease;
}
.product-benefit-item:nth-child(2){animation-delay:-2s}
.product-benefit-item:nth-child(3){animation-delay:-4s}
.product-benefit-item:hover{
    transform:translate3d(0,-7px,18px) rotateX(3deg) rotateY(-2deg);
    box-shadow:0 8px 0 rgba(105,148,215,.12),0 18px 28px rgba(51,91,153,.14);
}
.benefit-icon{
    border:1px solid rgba(255,255,255,.95);
    border-radius:14px;
    color:#fff;
    background:linear-gradient(145deg,#367ce0,#69c6ef 60%,#a69af0);
    box-shadow:0 4px 0 rgba(43,96,174,.20),0 8px 14px rgba(53,112,196,.16);
    transform:translateZ(12px);
}
.product-benefit-item strong{color:#2a4e82}
.product-benefit-item span{color:#7b8eaa}

@keyframes mealoraProductImageFloat{
    0%,100%{transform:translate3d(0,0,18px) rotateX(0deg)}
    25%{transform:translate3d(0,-5px,22px) rotateX(.8deg)}
    50%{transform:translate3d(0,-2px,19px) rotateX(-.5deg)}
    75%{transform:translate3d(0,-6px,23px) rotateX(.7deg)}
}
@keyframes mealoraBenefitFloat{
    0%,100%{translate:0 0}
    35%{translate:0 -4px}
    70%{translate:0 -2px}
}
@media(max-width:1000px){
    .product-detail-page{padding:12px 12px 32px}
    .product-main-image{height:360px}
}
@media(max-width:768px){
    .product-detail-page{padding:9px 8px 26px;border-radius:19px}
    .product-detail-container{padding:15px;border-radius:20px}
    .product-main-image{height:320px}
    .product-benefit-item{animation-duration:7s}
}
@media(max-width:480px){
    .product-main-image{height:245px}
    .detail-price-section{padding:13px 14px}
}
@media(prefers-reduced-motion:reduce){
    .product-main-image,.product-benefit-item{animation:none!important}
    .product-main-image,.detail-merchant,.detail-quantity-control button,
    .detail-add-cart-button,.detail-back-button,.product-benefit-item{
        transition:none!important;
    }
    .product-benefit-item:hover,.detail-merchant:hover,
    .detail-quantity-control button:hover,.detail-add-cart-button:hover,
    .detail-back-button:hover{transform:none!important}
}

</style>

@endpush


@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const minusButton = document.getElementById('quantityMinus');
    const plusButton = document.getElementById('quantityPlus');
    const quantityInput = document.getElementById('productQuantity');
    const hiddenQuantityInput = document.getElementById('cartQuantityInput');
    const totalPrice = document.getElementById('productTotalPrice');
    const addButton = document.getElementById('addProductToCart');
    const addToCartForm = document.getElementById('addToCartForm');

    if (!quantityInput || !totalPrice) return;

    const price = Number(addButton?.dataset.productPrice || 0);
    const maximum = Number(quantityInput.max || 0);

    let quantity = Number(quantityInput.value || 0);

    const formatRupiah = function (amount) {
        return 'Rp' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(amount);
    };

    const updateQuantity = function () {

        quantityInput.value = quantity;

        if (hiddenQuantityInput) {
            hiddenQuantityInput.value = quantity;
        }

        totalPrice.textContent = formatRupiah(price * quantity);

        if (minusButton) {
            minusButton.disabled = quantity <= 1;
        }

        if (plusButton) {
            plusButton.disabled = quantity >= maximum;
        }

    };

    minusButton?.addEventListener('click', function () {

        if (quantity > 1) {
            quantity--;
            updateQuantity();
        }

    });

    plusButton?.addEventListener('click', function () {

        if (quantity < maximum) {
            quantity++;
            updateQuantity();
        }

    });

    addToCartForm?.addEventListener('submit', function (event) {

        if (quantity < 1 || quantity > maximum) {
            event.preventDefault();
            alert('Jumlah produk tidak valid atau stok habis.');
        }

    });

    updateQuantity();

});
</script>

@endpush