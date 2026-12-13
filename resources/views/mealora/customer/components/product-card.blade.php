
@props([
    'product',
])

@php
    $merchantName = $product->merchant->store_name
        ?? $product->merchant_name
        ?? 'Merchant MEALORA';

    $isAvailable = (bool) $product->is_available
        && ((int) $product->stock > 0);

    $imageUrl = $product->image
        ? asset('storage/' . $product->image)
        : null;

    $detailUrl = url('/products/' . ($product->slug ?? $product->id));
@endphp

<article class="mealora-product-card">

    {{-- PRODUCT IMAGE --}}
    <a href="{{ $detailUrl }}" class="product-image-wrapper">

        @if($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="{{ $product->name }}"
                class="product-image"
                loading="lazy"
            >
        @else
            <div class="product-image-placeholder">
                <i class="fa-solid fa-utensils"></i>
                <span>MEALORA FOOD</span>
            </div>
        @endif

        {{-- ECO FOOD BADGE --}}
        @if($product->is_eco_food)
            <span class="product-badge eco-badge">
                <i class="fa-solid fa-leaf"></i>
                ECO FOOD
            </span>
        @endif

        {{-- AVAILABILITY --}}
        @unless($isAvailable)
            <div class="product-unavailable-overlay">
                <span>Stok Habis</span>
            </div>
        @endunless

        {{-- CATEGORY --}}
        @if($product->category)
            <span class="product-category-badge">
                {{ $product->category }}
            </span>
        @endif

    </a>


    {{-- PRODUCT INFORMATION --}}
    <div class="product-information">

        <div class="product-merchant">
            <i class="fa-solid fa-store"></i>
            <span>{{ $merchantName }}</span>
        </div>

        <a href="{{ $detailUrl }}" class="product-name-link">
            <h3 class="product-name">
                {{ $product->name }}
            </h3>
        </a>

        <p class="product-description">
            {{ $product->description ?: 'Nikmati menu pilihan dari Merchant MEALORA.' }}
        </p>


        {{-- PRICE AND STOCK --}}
        <div class="product-price-row">

            <div class="product-price">
                <span>Harga</span>

                <strong>
                    Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                </strong>
            </div>

            <div class="product-stock {{ $isAvailable ? 'stock-available' : 'stock-empty' }}">
                <i class="fa-solid {{ $isAvailable ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>

                {{ $isAvailable ? 'Tersedia' : 'Habis' }}
            </div>

        </div>


        {{-- PRODUCT ACTIONS --}}
        <div class="product-card-actions">

            <a href="{{ $detailUrl }}" class="product-detail-button">
                Detail
            </a>

            @if($isAvailable)

                <form
                    action="{{ route('customer.cart.store') }}"
                    method="POST"
                    class="product-add-form"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="product_id"
                        value="{{ $product->id }}"
                    >

                    <input
                        type="hidden"
                        name="quantity"
                        value="1"
                    >

                    <button
                        type="submit"
                        class="product-add-button"
                        aria-label="Tambah {{ $product->name }} ke keranjang"
                    >
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah</span>
                    </button>

                </form>

            @else

                <button
                    type="button"
                    class="product-add-button disabled"
                    disabled
                >
                    <i class="fa-solid fa-ban"></i>
                    <span>Habis</span>
                </button>

            @endif

        </div>

    </div>

</article>


<style>

/* =========================================================
   MEALORA PRODUCT CARD
========================================================= */

.mealora-product-card {
    min-width: 0;
    overflow: hidden;

    background: #FFFFFF;
    border: 1px solid #E9EDF5;
    border-radius: 17px;

    box-shadow: 0 3px 15px rgba(32,55,110,.045);

    transition: all .28s ease;
}

.mealora-product-card:hover {
    transform: translateY(-5px);
    border-color: #D9E3FA;

    box-shadow: 0 12px 30px rgba(32,55,110,.10);
}


/* =========================================================
   PRODUCT IMAGE
========================================================= */

.product-image-wrapper {
    display: block;

    height: 185px;
    position: relative;

    overflow: hidden;

    background: #EEF3FF;
}

.product-image {
    width: 100%;
    height: 100%;

    object-fit: cover;

    transition: transform .45s ease;
}

.mealora-product-card:hover .product-image {
    transform: scale(1.06);
}

.product-image-placeholder {
    width: 100%;
    height: 100%;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;

    color: #7895D9;

    background: linear-gradient(
        135deg,
        #EAF0FF,
        #F8FAFF
    );
}

.product-image-placeholder i {
    font-size: 39px;
}

.product-image-placeholder span {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}


/* =========================================================
   PRODUCT BADGES
========================================================= */

.product-badge {
    position: absolute;
    top: 12px;
    left: 12px;

    display: inline-flex;
    align-items: center;
    gap: 5px;

    padding: 7px 10px;

    border-radius: 7px;

    font-size: 9px;
    font-weight: 900;
    letter-spacing: .3px;
}

.eco-badge {
    color: #147A4B;
    background: #E4F8ED;

    box-shadow: 0 3px 10px rgba(0,0,0,.06);
}

.product-category-badge {
    position: absolute;
    bottom: 11px;
    left: 11px;

    max-width: calc(100% - 22px);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    padding: 6px 10px;

    border-radius: 7px;

    color: #FFFFFF;
    background: rgba(25,39,68,.75);

    backdrop-filter: blur(8px);

    font-size: 9px;
    font-weight: 700;
}


/* =========================================================
   UNAVAILABLE
========================================================= */

.product-unavailable-overlay {
    position: absolute;
    inset: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    background: rgba(20,30,50,.42);
}

.product-unavailable-overlay span {
    padding: 9px 17px;

    border-radius: 7px;

    color: #FFFFFF;
    background: rgba(30,39,56,.85);

    font-size: 11px;
    font-weight: 800;
}


/* =========================================================
   PRODUCT INFORMATION
========================================================= */

.product-information {
    padding: 15px;
}

.product-merchant {
    display: flex;
    align-items: center;
    gap: 6px;

    margin-bottom: 9px;

    color: #8995AA;

    font-size: 10px;
    font-weight: 600;
}

.product-merchant i {
    color: #2455D6;
    font-size: 10px;
}

.product-name-link {
    display: block;
}

.product-name {
    min-height: 42px;

    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;

    overflow: hidden;

    color: #202B45;

    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.55;

    transition: .2s;
}

.product-name-link:hover .product-name {
    color: #2455D6;
}

.product-description {
    height: 32px;
    overflow: hidden;

    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;

    margin-top: 5px;

    color: #9AA5B8;

    font-size: 10px;
    line-height: 1.6;
}


/* =========================================================
   PRICE
========================================================= */

.product-price-row {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 8px;

    margin-top: 15px;
    padding-top: 12px;

    border-top: 1px solid #F0F2F7;
}

.product-price {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.product-price span {
    color: #A1AABD;
    font-size: 9px;
}

.product-price strong {
    color: #2455D6;

    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.product-stock {
    display: inline-flex;
    align-items: center;
    gap: 5px;

    padding-bottom: 2px;

    font-size: 9px;
    font-weight: 700;
}

.stock-available {
    color: #16A36A;
}

.stock-empty {
    color: #E74C5B;
}


/* =========================================================
   BUTTONS
========================================================= */

.product-card-actions {
    display: flex;
    align-items: center;
    gap: 8px;

    margin-top: 14px;
}

.product-detail-button {
    flex: 1;

    display: flex;
    align-items: center;
    justify-content: center;

    min-height: 36px;

    border: 1px solid #DCE5FA;
    border-radius: 8px;

    color: #2455D6;
    background: #FFFFFF;

    font-size: 10px;
    font-weight: 800;

    text-decoration: none;
    transition: .2s;
}

.product-detail-button:hover {
    background: #EEF3FF;
    border-color: #2455D6;
}

.product-add-form {
    flex: 1.3;
    margin: 0;
    min-width: 0;
}

.product-add-button {
    width: 100%;
    flex: 1.3;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    min-height: 36px;

    border: 1px solid #2455D6;
    border-radius: 8px;

    color: white;
    background: #2455D6;

    font-size: 10px;
    font-weight: 800;

    cursor: pointer;
    transition: .2s;
}

.product-add-button:hover {
    background: #173EA9;
    border-color: #173EA9;

    box-shadow: 0 4px 12px rgba(36,85,214,.18);
}

.product-add-button:disabled,
.product-add-button.disabled {
    color: #A1AABD;
    background: #F0F2F7;
    border-color: #E9EDF5;

    cursor: not-allowed;
    box-shadow: none;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .product-image-wrapper {
        height: 155px;
    }

    .product-information {
        padding: 12px;
    }

    .product-name {
        font-size: 12px;
    }

    .product-price strong {
        font-size: 13px;
    }

}

@media (max-width: 420px) {

    .product-image-wrapper {
        height: 135px;
    }

    .product-card-actions {
        gap: 5px;
    }

    .product-add-button,
    .product-detail-button {
        font-size: 9px;
    }

}

</style>
