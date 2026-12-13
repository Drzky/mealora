
@extends('mealora.customer.layouts.app')

@section('title', ($merchant->store_name ?? $merchant->name ?? 'Detail Merchant') . ' | MEALORA')

@section('content')

@php
    $merchantName = $merchant->store_name ?? $merchant->name ?? 'Merchant MEALORA';

    $merchantImage = $merchant->cover_image
        ?? $merchant->image
        ?? $merchant->logo
        ?? null;

    $merchantLogo = $merchant->logo ?? $merchant->image ?? null;

    $imageUrl = function ($image) {
        if (!$image) return null;

        return preg_match('/^https?:\/\//', $image)
            ? $image
            : asset('storage/' . $image);
    };

    $coverUrl = $imageUrl($merchantImage);
    $logoUrl = $imageUrl($merchantLogo);

    $products = $products ?? collect();
    $resultCount = method_exists($products, 'total')
        ? $products->total()
        : $products->count();

    $categories = $products->pluck('category')
        ->filter()
        ->unique()
        ->values();
@endphp

<div class="mealora-store-page">

    {{-- BACK --}}
    <a href="{{ url('/merchants') }}" class="store-back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Merchant
    </a>

    {{-- STORE HEADER --}}
    <section class="store-header">

        <div class="store-cover">
            @if($coverUrl)
                <img src="{{ $coverUrl }}" alt="{{ $merchantName }}">
            @else
                <div class="store-cover-placeholder">
                    <i class="fa-solid fa-store"></i>
                </div>
            @endif
            <div class="store-cover-overlay"></div>
        </div>

        <div class="store-info">

            <div class="store-logo">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $merchantName }}">
                @else
                    <i class="fa-solid fa-store"></i>
                @endif
            </div>

            <div class="store-info-text">
                <span class="store-eyebrow">MEALORA FOOD PARTNER</span>

                <h1>{{ $merchantName }}</h1>

                <p>
                    {{ $merchant->description ?? 'Temukan menu favoritmu dan nikmati pengalaman makan bersama MEALORA.' }}
                </p>

                <div class="store-address">
                    <i class="fa-solid fa-location-dot"></i>
                    {{ $merchant->address ?? $merchant->store_address ?? 'Alamat belum tersedia' }}
                </div>
            </div>

        </div>

        <div class="store-meta">
            <span>
                <i class="fa-solid fa-utensils"></i>
                {{ number_format($resultCount, 0, ',', '.') }} Menu
            </span>

            <span>
                <i class="fa-solid fa-motorcycle"></i>
                Pesan Antar
            </span>

            @if($merchant->is_open !== null)
                <span class="{{ $merchant->is_open ? 'store-open' : 'store-closed' }}">
                    <i class="fa-solid fa-circle"></i>
                    {{ $merchant->is_open ? 'Buka' : 'Tutup' }}
                </span>
            @endif
        </div>

    </section>


    {{-- MENU TITLE --}}
    <section class="store-menu-section">

        <div class="store-menu-title">
            <div>
                <span class="store-eyebrow">FRESH & DELICIOUS</span>
                <h2>Menu Pilihan</h2>
                <p>Temukan makanan favorit dari {{ $merchantName }}.</p>
            </div>

            <span class="store-menu-count">
                {{ $resultCount }} menu
            </span>
        </div>


        {{-- SEARCH --}}
        <form
            action="{{ url('/merchants/' . ($merchant->slug ?? $merchant->id)) }}"
            method="GET"
            class="store-search"
        >
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari menu favoritmu..."
            >

            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif

            <button type="submit">Cari</button>
        </form>


        {{-- CATEGORY --}}
        @if($categories->isNotEmpty())
            <div class="store-categories">

                <a
                    href="{{ url('/merchants/' . ($merchant->slug ?? $merchant->id)) }}"
                    class="{{ !request('category') ? 'active' : '' }}"
                >
                    Semua
                </a>

                @foreach($categories as $category)
                    <a
                        href="{{ url('/merchants/' . ($merchant->slug ?? $merchant->id)) . '?category=' . urlencode($category) . (request('search') ? '&search=' . urlencode(request('search')) : '') }}"
                        class="{{ request('category') === $category ? 'active' : '' }}"
                    >
                        {{ $category }}
                    </a>
                @endforeach

            </div>
        @endif


        {{-- PRODUCTS --}}
        @if($products->isNotEmpty())

            <div class="store-product-list">

                @foreach($products as $product)

                    @php
                        $productImage = $imageUrl($product->image);
                        $available = $product->is_available && $product->stock > 0;
                    @endphp

                    <article class="store-product-card">

                        <div class="store-product-info">

                            @if($product->is_eco_food)
                                <span class="store-eco-label">
                                    <i class="fa-solid fa-leaf"></i> Eco Food
                                </span>
                            @endif

                            <h3>{{ $product->name }}</h3>

                            <p class="store-product-description">
                                {{ $product->description ?: 'Nikmati menu lezat pilihan dari ' . $merchantName . '.' }}
                            </p>

                            <div class="store-product-rating">
                                <i class="fa-solid fa-star"></i>
                                <span>Menu pilihan MEALORA</span>
                            </div>

                            <strong class="store-product-price">
                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                            </strong>

                            @if(!$available)
                                <span class="store-sold-out">Stok habis</span>
                            @endif

                        </div>

                        <div class="store-product-visual">

                            <a href="{{ url('/products/' . ($product->slug ?: $product->id)) }}"
                               class="store-product-image">

                                @if($productImage)
                                    <img
                                        src="{{ $productImage }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="store-no-image">
                                        <i class="fa-solid fa-utensils"></i>
                                    </div>
                                @endif

                            </a>

                            <form
                                method="POST"
                                action="{{ route('customer.cart.store') }}"
                                class="store-add-form"
                            >
                                @csrf

                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">

                                <button
                                    type="submit"
                                    class="store-add-button"
                                    {{ !$available ? 'disabled' : '' }}
                                    aria-label="Tambah {{ $product->name }} ke keranjang"
                                >
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </form>

                        </div>

                    </article>

                @endforeach

            </div>

            @if(method_exists($products, 'links'))
                <div class="store-pagination">
                    {{ $products->withQueryString()->links() }}
                </div>
            @endif

        @else

            <div class="store-empty">
                <i class="fa-solid fa-bowl-food"></i>
                <h3>Menu belum tersedia</h3>
                <p>Coba kata kunci lain atau kembali ke semua menu.</p>

                <a href="{{ url('/merchants/' . ($merchant->slug ?? $merchant->id)) }}">
                    Tampilkan Semua Menu
                </a>
            </div>

        @endif

    </section>

</div>

@endsection


@push('styles')
<style>
.mealora-store-page {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    padding-bottom: 35px;
    color: #202b45;
    box-sizing: border-box;
}

.mealora-store-page *,
.mealora-store-page *::before,
.mealora-store-page *::after {
    box-sizing: border-box;
}

.store-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 18px;
    color: #2455d6;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.store-header {
    overflow: hidden;
    border: 1px solid #e8edf5;
    border-radius: 17px;
    background: white;
    box-shadow: 0 5px 20px rgba(30, 55, 100, .05);
}

.store-cover {
    height: 180px;
    position: relative;
    overflow: hidden;
    background: linear-gradient(120deg, #173ea9, #6488e9);
}

.store-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.store-cover-placeholder {
    height: 100%;
    display: grid;
    place-items: center;
    color: white;
    font-size: 48px;
}

.store-cover-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(transparent, rgba(15, 30, 65, .3));
}

.store-info {
    display: flex;
    align-items: flex-start;
    gap: 17px;
    padding: 20px 22px 12px;
}

.store-logo {
    width: 76px;
    height: 76px;
    flex: 0 0 76px;
    margin-top: -42px;
    position: relative;
    z-index: 2;
    display: grid;
    place-items: center;
    overflow: hidden;
    border: 4px solid white;
    border-radius: 15px;
    background: #eef3ff;
    color: #2455d6;
    font-size: 25px;
}

.store-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.store-info-text {
    min-width: 0;
    flex: 1;
}

.store-eyebrow {
    color: #2455d6;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.store-info h1 {
    margin: 5px 0;
    font-size: 21px;
    font-weight: 800;
}

.store-info-text p {
    color: #78859a;
    font-size: 12px;
    line-height: 1.6;
}

.store-address {
    display: flex;
    gap: 7px;
    margin-top: 9px;
    color: #8793a8;
    font-size: 11px;
}

.store-address i {
    color: #ed9b37;
}

.store-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    padding: 14px 22px;
    border-top: 1px solid #edf0f6;
}

.store-meta span {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #68768d;
    font-size: 11px;
    font-weight: 700;
}

.store-meta i {
    color: #2455d6;
}

.store-meta .store-open {
    color: #168451;
}

.store-meta .store-open i {
    color: #168451;
    font-size: 8px;
}

.store-meta .store-closed,
.store-meta .store-closed i {
    color: #c03945;
}

.store-menu-section {
    margin-top: 30px;
}

.store-menu-title {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 17px;
}

.store-menu-title h2 {
    margin-top: 5px;
    font-size: 22px;
    font-weight: 800;
}

.store-menu-title p {
    margin-top: 5px;
    color: #8995aa;
    font-size: 12px;
}

.store-menu-count {
    color: #2455d6;
    background: #eef3ff;
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
}

.store-search {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px 8px 14px;
    border: 1px solid #e5eaf3;
    border-radius: 11px;
    background: white;
}

.store-search > i {
    color: #8995aa;
}

.store-search input {
    flex: 1;
    width: 100%;
    min-width: 0;
    border: 0;
    outline: 0;
    background: transparent;
    font-size: 12px;
}

.store-search button {
    padding: 10px 17px;
    border: 0;
    border-radius: 8px;
    background: #2455d6;
    color: white;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.store-categories {
    display: flex;
    gap: 9px;
    overflow-x: auto;
    padding: 15px 0 5px;
    scrollbar-width: none;
}

.store-categories::-webkit-scrollbar {
    display: none;
}

.store-categories a {
    flex: 0 0 auto;
    padding: 9px 15px;
    border: 1px solid #e5eaf3;
    border-radius: 25px;
    color: #68768d;
    background: white;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
}

.store-categories a.active {
    border-color: #2455d6;
    background: #2455d6;
    color: white;
}

.store-product-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin-top: 17px;
}

.store-product-card {
    min-width: 0;
    min-height: 150px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px;
    border: 1px solid #e9edf5;
    border-radius: 14px;
    background: white;
    box-shadow: 0 3px 13px rgba(32, 55, 110, .04);
    transition: .2s ease;
}

.store-product-card:hover {
    border-color: #cbd8f7;
    box-shadow: 0 7px 18px rgba(32, 55, 110, .08);
    transform: translateY(-2px);
}

.store-product-info {
    min-width: 0;
    flex: 1;
}

.store-product-info h3 {
    color: #202b45;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.4;
}

.store-product-description {
    display: -webkit-box;
    overflow: hidden;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    margin-top: 5px;
    color: #8995aa;
    font-size: 10px;
    line-height: 1.5;
}

.store-product-rating {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 9px;
    color: #8995aa;
    font-size: 9px;
}

.store-product-rating i {
    color: #f5ae35;
}

.store-product-price {
    display: block;
    margin-top: 9px;
    color: #2455d6;
    font-size: 14px;
    font-weight: 900;
}

.store-eco-label {
    display: inline-block;
    margin-bottom: 5px;
    color: #168451;
    font-size: 9px;
    font-weight: 700;
}

.store-sold-out {
    display: inline-block;
    margin-top: 6px;
    color: #c03945;
    font-size: 10px;
    font-weight: 700;
}

.store-product-visual {
    width: 105px;
    flex: 0 0 105px;
    position: relative;
}

.store-product-image {
    display: block;
    width: 105px;
    height: 105px;
    overflow: hidden;
    border-radius: 12px;
    background: #f0f3f9;
}

.store-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s;
}

.store-product-card:hover .store-product-image img {
    transform: scale(1.06);
}

.store-no-image {
    width: 100%;
    height: 100%;
    display: grid;
    place-items: center;
    color: #a3b2ce;
    font-size: 27px;
}

.store-add-form {
    position: absolute;
    right: -5px;
    bottom: -7px;
}

.store-add-button {
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    border: 3px solid white;
    border-radius: 50%;
    background: #2455d6;
    color: white;
    font-size: 12px;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(30, 60, 130, .2);
}

.store-add-button:hover {
    background: #173ea9;
}

.store-add-button:disabled {
    background: #aab3c3;
    cursor: not-allowed;
}

.store-pagination {
    display: flex;
    justify-content: center;
    margin-top: 25px;
}

.store-empty {
    padding: 50px 20px;
    margin-top: 20px;
    border: 1px dashed #dce4f2;
    border-radius: 15px;
    background: white;
    text-align: center;
}

.store-empty > i {
    color: #2455d6;
    font-size: 35px;
}

.store-empty h3 {
    margin-top: 13px;
    font-size: 17px;
}

.store-empty p {
    margin-top: 7px;
    color: #8995aa;
    font-size: 12px;
}

.store-empty a {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 15px;
    border-radius: 8px;
    background: #2455d6;
    color: white;
    font-size: 11px;
    text-decoration: none;
}

/* TABLET */
@media (max-width: 850px) {
    .store-product-list {
        grid-template-columns: 1fr;
    }
}

/* MOBILE */
@media (max-width: 600px) {
    .mealora-store-page {
        padding-bottom: 25px;
    }

    .store-cover {
        height: 125px;
    }

    .store-info {
        gap: 12px;
        padding: 15px 13px 10px;
    }

    .store-logo {
        width: 59px;
        height: 59px;
        flex-basis: 59px;
        margin-top: -32px;
        border-radius: 12px;
    }

    .store-info h1 {
        font-size: 16px;
    }

    .store-info-text p {
        font-size: 10px;
    }

    .store-address {
        font-size: 9px;
    }

    .store-meta {
        gap: 13px;
        padding: 12px 14px;
    }

    .store-meta span {
        font-size: 9px;
    }

    .store-menu-section {
        margin-top: 24px;
    }

    .store-menu-title h2 {
        font-size: 19px;
    }

    .store-menu-title p {
        font-size: 10px;
    }

    .store-search {
        padding: 7px 8px 7px 11px;
    }

    .store-search input {
        font-size: 10px;
    }

    .store-search button {
        padding: 9px 12px;
        font-size: 10px;
    }

    .store-product-list {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .store-product-card {
        min-height: 118px;
        padding: 12px;
        border-radius: 12px;
    }

    .store-product-info h3 {
        font-size: 12px;
    }

    .store-product-description {
        font-size: 9px;
    }

    .store-product-price {
        font-size: 12px;
    }

    .store-product-visual {
        width: 86px;
        flex-basis: 86px;
    }

    .store-product-image {
        width: 86px;
        height: 86px;
        border-radius: 10px;
    }

    .store-add-button {
        width: 29px;
        height: 29px;
        font-size: 10px;
    }

    .store-menu-count {
        font-size: 9px;
        padding: 7px 9px;
    }
}
</style>
@endpush
