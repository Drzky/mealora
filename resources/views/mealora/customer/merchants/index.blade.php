
@extends('mealora.customer.layouts.app')

@section('title', 'Jelajahi Merchant | MEALORA')

@section('content')

@php
    $merchants = $merchants ?? collect();
    $search = request('search');
    $category = request('category');

    $resultCount = method_exists($merchants, 'total')
        ? $merchants->total()
        : $merchants->count();
@endphp

<div class="merchant-catalog-page">

    {{-- HERO --}}
    <section class="merchant-catalog-hero">

        <div class="merchant-hero-content">

            <span class="merchant-hero-eyebrow">
                <i class="fa-solid fa-store"></i>
                MEALORA MERCHANT DIRECTORY
            </span>

            <h1>
                Temukan Merchant
                <span>Favoritmu</span>
            </h1>

            <p>
                Jelajahi berbagai restoran dan toko makanan pilihan.
                Temukan menu favoritmu dari Merchant MEALORA.
            </p>

            <div class="merchant-hero-stats">
                <div>
                    <i class="fa-solid fa-utensils"></i>
                    <span>Beragam pilihan menu</span>
                </div>

                <div>
                    <i class="fa-solid fa-motorcycle"></i>
                    <span>Pesan dan antar</span>
                </div>
            </div>

        </div>

        <div class="merchant-hero-art">
            <div class="merchant-hero-circle"></div>
            <div class="merchant-hero-main-icon">
                <i class="fa-solid fa-store"></i>
            </div>
            <span class="merchant-floating-icon floating-store-one">
                <i class="fa-solid fa-burger"></i>
            </span>
            <span class="merchant-floating-icon floating-store-two">
                <i class="fa-solid fa-pizza-slice"></i>
            </span>
        </div>

    </section>


    {{-- SEARCH --}}
    <section class="merchant-search-panel">

        <form action="{{ url('/merchants') }}" method="GET">

            <div class="merchant-search-input">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama restoran atau Merchant..."
                >

                @if($category)
                    <input type="hidden" name="category" value="{{ $category }}">
                @endif

                @if($search)
                    <a href="{{ url('/merchants') }}" aria-label="Hapus pencarian">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif

            </div>

            <button type="submit">
                Cari Merchant
                <i class="fa-solid fa-arrow-right"></i>
            </button>

        </form>

    </section>


    {{-- CATEGORY FILTER --}}
    <section class="merchant-category-section">

        <div class="merchant-section-heading">

            <div>
                <span class="merchant-section-eyebrow">TEMUKAN PILIHANMU</span>
                <h2>Kategori Merchant</h2>
                <p>Pilih kategori sesuai selera makanmu.</p>
            </div>

        </div>


        @php
            $merchantCategories = [
                ['name' => 'Semua', 'icon' => 'fa-border-all', 'value' => ''],
                ['name' => 'Makanan', 'icon' => 'fa-bowl-food', 'value' => 'Makanan'],
                ['name' => 'Minuman', 'icon' => 'fa-mug-hot', 'value' => 'Minuman'],
                ['name' => 'Snack', 'icon' => 'fa-cookie-bite', 'value' => 'Snack'],
                ['name' => 'Dessert', 'icon' => 'fa-ice-cream', 'value' => 'Dessert'],
                ['name' => 'Seafood', 'icon' => 'fa-fish', 'value' => 'Seafood'],
            ];
        @endphp

        <div class="merchant-category-list">

            @foreach($merchantCategories as $item)

                <a
                    href="{{ url('/merchants') . ($item['value'] ? '?category=' . urlencode($item['value']) : '') . ($search ? ($item['value'] ? '&' : '?') . 'search=' . urlencode($search) : '') }}"
                    class="merchant-category-item {{ ($category ?? '') === $item['value'] ? 'active' : '' }}"
                >

                    <span class="merchant-category-icon">
                        <i class="fa-solid {{ $item['icon'] }}"></i>
                    </span>

                    <span>{{ $item['name'] }}</span>

                </a>

            @endforeach

        </div>

    </section>


    {{-- MERCHANT RESULTS --}}
    <section class="merchant-results-section">

        <div class="merchant-section-heading merchant-results-heading">

            <div>
                <span class="merchant-section-eyebrow">OUR FOOD PARTNERS</span>
                <h2>Jelajahi Merchant</h2>

                <p>
                    Menampilkan
                    <strong>{{ number_format($resultCount, 0, ',', '.') }}</strong>
                    Merchant

                    @if($search)
                        untuk pencarian "{{ $search }}"
                    @endif
                </p>
            </div>

            <div class="merchant-results-icon">
                <i class="fa-solid fa-shop"></i>
            </div>

        </div>


        @if($merchants->isNotEmpty())

            <div class="merchant-catalog-grid">

                @foreach($merchants as $merchant)

                    @include('mealora.customer.components.merchant-card', [
                        'merchant' => $merchant
                    ])

                @endforeach

            </div>


            {{-- PAGINATION --}}
            @if(method_exists($merchants, 'links'))
                <div class="merchant-pagination">
                    {{ $merchants->withQueryString()->links() }}
                </div>
            @endif

        @else

            <div class="merchant-empty-state">

                <div class="merchant-empty-icon">
                    <i class="fa-solid fa-store-slash"></i>
                </div>

                <h3>Merchant belum ditemukan</h3>

                <p>
                    Coba kata kunci atau kategori lain.
                    Merchant yang tersedia akan muncul di halaman ini.
                </p>

                <a href="{{ url('/merchants') }}">
                    <i class="fa-solid fa-rotate-left"></i>
                    Tampilkan Semua Merchant
                </a>

            </div>

        @endif

    </section>


    {{-- BOTTOM CTA --}}
    <section class="merchant-bottom-banner">

        <div class="merchant-bottom-icon">
            <i class="fa-solid fa-heart"></i>
        </div>

        <div class="merchant-bottom-content">
            <h3>Belum menemukan makanan yang kamu inginkan?</h3>
            <p>Jelajahi seluruh menu dan temukan pilihan makanan lainnya.</p>
        </div>

        <a href="{{ url('/products') }}">
            Jelajahi Menu
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </section>

</div>

@endsection


@push('styles')

<style>

/* =====================================================
   MERCHANT CATALOG
===================================================== */

.merchant-catalog-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding-bottom: 30px;
}

.merchant-catalog-page section {
    margin-bottom: 30px;
}


/* =====================================================
   HERO
===================================================== */

.merchant-catalog-hero {
    position: relative;
    min-height: 225px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    overflow: hidden;

    padding: 32px 38px;

    border-radius: 19px;

    color: #FFFFFF;
    background: linear-gradient(
        115deg,
        #173EA9,
        #2455D6 65%,
        #5680E7
    );

    box-shadow: 0 10px 30px rgba(36,85,214,.13);
}

.merchant-hero-content {
    position: relative;
    z-index: 2;
    max-width: 570px;
}

.merchant-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    color: #DCE7FF;

    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.1px;
}

.merchant-hero-content h1 {
    margin-top: 13px;

    color: #FFFFFF;

    font-family: 'Poppins', sans-serif;
    font-size: 27px;
    font-weight: 800;
    line-height: 1.4;
}

.merchant-hero-content h1 span {
    color: #FFCB75;
}

.merchant-hero-content p {
    max-width: 460px;
    margin-top: 9px;

    color: #DCE7FF;

    font-size: 11px;
    line-height: 1.8;
}

.merchant-hero-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 17px;

    margin-top: 20px;
}

.merchant-hero-stats div {
    display: flex;
    align-items: center;
    gap: 7px;

    color: #FFFFFF;

    font-size: 10px;
    font-weight: 600;
}

.merchant-hero-stats i {
    color: #FFCB75;
}


/* HERO ILLUSTRATION */

.merchant-hero-art {
    position: relative;

    width: 235px;
    height: 180px;
    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;
}

.merchant-hero-circle {
    position: absolute;

    width: 170px;
    height: 170px;

    border-radius: 50%;
    background: rgba(255,255,255,.12);
}

.merchant-hero-main-icon {
    position: relative;
    z-index: 1;

    width: 115px;
    height: 115px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    color: #FFB547;
    background: #FFFFFF;

    box-shadow: 0 12px 30px rgba(0,0,0,.13);

    font-size: 51px;
}

.merchant-floating-icon {
    position: absolute;
    z-index: 2;

    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 13px;

    color: #FFFFFF;
    background: rgba(255,255,255,.18);

    backdrop-filter: blur(8px);

    font-size: 17px;
}

.floating-store-one {
    top: 8px;
    right: 13px;
    transform: rotate(12deg);
}

.floating-store-two {
    bottom: 7px;
    left: 12px;
    transform: rotate(-10deg);
}


/* =====================================================
   SEARCH PANEL
===================================================== */

.merchant-search-panel {
    padding: 19px;

    border: 1px solid #E9EDF5;
    border-radius: 14px;

    background: #FFFFFF;
    box-shadow: 0 3px 15px rgba(32,55,110,.035);
}

.merchant-search-panel form {
    display: flex;
    align-items: center;
    gap: 11px;
}

.merchant-search-input {
    flex: 1;
    min-width: 0;

    display: flex;
    align-items: center;
    gap: 11px;

    min-height: 48px;
    padding: 0 14px;

    border: 1px solid #E2E8F3;
    border-radius: 9px;

    background: #F9FAFD;
}

.merchant-search-input > i {
    color: #8995AA;
    font-size: 13px;
}

.merchant-search-input input {
    width: 100%;
    min-width: 0;

    border: none;
    outline: none;

    color: #202B45;
    background: transparent;

    font-family: inherit;
    font-size: 11px;
}

.merchant-search-input input::placeholder {
    color: #A6AFBF;
}

.merchant-search-input a {
    color: #8995AA;
}

.merchant-search-panel form > button {
    min-height: 44px;
    padding: 0 18px;

    display: inline-flex;
    align-items: center;
    gap: 9px;

    border: none;
    border-radius: 8px;

    color: #FFFFFF;
    background: #2455D6;

    font-family: inherit;
    font-size: 10px;
    font-weight: 800;

    cursor: pointer;
    transition: .2s;
}

.merchant-search-panel form > button:hover {
    background: #173EA9;
}


/* =====================================================
   SECTION HEADING
===================================================== */

.merchant-section-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 15px;

    margin-bottom: 17px;
}

.merchant-section-eyebrow {
    color: #2455D6;

    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.merchant-section-heading h2 {
    margin-top: 5px;

    color: #202B45;

    font-family: 'Poppins', sans-serif;
    font-size: 19px;
    font-weight: 800;
}

.merchant-section-heading p {
    margin-top: 5px;

    color: #8995AA;
    font-size: 10px;
}

.merchant-section-heading p strong {
    color: #2455D6;
}


/* =====================================================
   CATEGORY
===================================================== */

.merchant-category-list {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 12px;
}

.merchant-category-item {
    display: flex;
    align-items: center;
    gap: 10px;

    min-width: 0;
    padding: 13px 11px;

    border: 1px solid #E9EDF5;
    border-radius: 11px;

    color: #64718A;
    background: #FFFFFF;

    font-size: 10px;
    font-weight: 700;

    transition: .2s;
}

.merchant-category-item:hover,
.merchant-category-item.active {
    color: #2455D6;
    border-color: #C9D8FA;
    background: #EEF3FF;
}

.merchant-category-icon {
    width: 35px;
    height: 35px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 9px;

    color: #2455D6;
    background: #EEF3FF;

    font-size: 14px;
}

.merchant-category-item.active .merchant-category-icon {
    color: #FFFFFF;
    background: #2455D6;
}


/* =====================================================
   RESULTS
===================================================== */

.merchant-results-heading {
    align-items: center;
}

.merchant-results-icon {
    width: 43px;
    height: 43px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    color: #2455D6;
    background: #EEF3FF;

    font-size: 17px;
}


/* =====================================================
   MERCHANT GRID
===================================================== */

.merchant-catalog-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}


/* =====================================================
   EMPTY STATE
===================================================== */

.merchant-empty-state {
    min-height: 300px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    padding: 30px;

    border: 1px dashed #D8E1F1;
    border-radius: 16px;

    background: #FBFCFF;

    text-align: center;
}

.merchant-empty-icon {
    width: 65px;
    height: 65px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 19px;

    color: #2455D6;
    background: #EEF3FF;

    font-size: 25px;
}

.merchant-empty-state h3 {
    margin-top: 17px;

    color: #202B45;

    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    font-weight: 800;
}

.merchant-empty-state p {
    max-width: 350px;
    margin-top: 8px;

    color: #8995AA;

    font-size: 10px;
    line-height: 1.8;
}

.merchant-empty-state a {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    margin-top: 17px;
    padding: 11px 16px;

    border-radius: 8px;

    color: #FFFFFF;
    background: #2455D6;

    font-size: 10px;
    font-weight: 800;
}


/* =====================================================
   PAGINATION
===================================================== */

.merchant-pagination {
    display: flex;
    justify-content: center;

    margin-top: 28px;
}


/* =====================================================
   BOTTOM BANNER
===================================================== */

.merchant-bottom-banner {
    display: flex;
    align-items: center;
    gap: 14px;

    padding: 19px 22px;

    border: 1px solid #E2EAFB;
    border-radius: 14px;

    background: linear-gradient(100deg, #F0F4FF, #FFFFFF);
}

.merchant-bottom-icon {
    width: 44px;
    height: 44px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    color: #2455D6;
    background: #FFFFFF;

    font-size: 18px;
}

.merchant-bottom-content {
    flex: 1;
}

.merchant-bottom-content h3 {
    color: #202B45;

    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 800;
}

.merchant-bottom-content p {
    margin-top: 4px;

    color: #8995AA;
    font-size: 10px;
}

.merchant-bottom-banner > a {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 11px 15px;

    border-radius: 8px;

    color: #FFFFFF;
    background: #2455D6;

    font-size: 10px;
    font-weight: 800;

    transition: .2s;
}

.merchant-bottom-banner > a:hover {
    color: #FFFFFF;
    background: #173EA9;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1100px) {

    .merchant-category-list {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

}

@media (max-width: 768px) {

    .merchant-catalog-hero {
        min-height: 205px;
        padding: 25px;
    }

    .merchant-hero-content h1 {
        font-size: 22px;
    }

    .merchant-hero-art {
        position: absolute;
        right: -50px;
        opacity: .35;
    }

    .merchant-catalog-grid {
        grid-template-columns: 1fr;
    }

    .merchant-category-list {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .merchant-category-item {
        flex-direction: column;
        justify-content: center;
        gap: 7px;

        padding: 11px 5px;

        text-align: center;
    }

    .merchant-bottom-banner {
        flex-wrap: wrap;
    }

    .merchant-bottom-banner > a {
        width: 100%;
        justify-content: center;
    }

}

@media (max-width: 480px) {

    .merchant-catalog-hero {
        padding: 21px 18px;
    }

    .merchant-hero-content h1 {
        font-size: 19px;
    }

    .merchant-hero-content p {
        max-width: 260px;
        font-size: 10px;
    }

    .merchant-search-panel {
        padding: 13px;
    }

    .merchant-search-panel form {
        flex-direction: column;
    }

    .merchant-search-input,
    .merchant-search-panel form > button {
        width: 100%;
    }

    .merchant-search-panel form > button {
        justify-content: center;
    }

    .merchant-section-heading h2 {
        font-size: 16px;
    }

    .merchant-category-list {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

}

</style>

@endpush
