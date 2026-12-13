@extends('mealora.customer.layouts.app')

@section('title', (request('category') ?: 'Jelajahi Menu') . ' | MEALORA')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA KATALOG
    |--------------------------------------------------------------------------
    | Controller saat ini mengirim:
    | - $products   : paginator Product::with('merchant')
    | - $categories : daftar kategori produk
    */
    $products = $products ?? collect();
    $categories = $categories ?? collect();

    $selectedCategory = request('category');
    $search = request('search');
    $sort = request('sort');
    $ecoFood = request('eco_food');

    $categoryEmojiMap = [
        'makanan berat' => '🍗',
        'nasi & rice' => '🍚',
        'ayam' => '🍗',
        'mie' => '🍜',
        'mi' => '🍜',
        'mi & pasta' => '🍝',
        'mie & pasta' => '🍝',
        'seafood' => '🦐',
        'cepat saji' => '🌮',
        'minuman' => '🥤',
        'makanan penutup' => '🍰',
        'dessert' => '🍰',
        'snack' => '🍟',
        'makanan sehat' => '🥗',
        'lainnya' => '🍽️',
    ];

    $categoryKey = mb_strtolower(trim($selectedCategory ?? ''));
    $categoryEmoji = $categoryEmojiMap[$categoryKey] ?? '🍽️';
    $pageTitle = $selectedCategory ?: 'Semua Menu';

    $resultCount = method_exists($products, 'total')
        ? $products->total()
        : $products->count();

    /*
     * Ambil koleksi item dari paginator, lalu kelompokkan per merchant.
     * Relasi merchant sudah di-eager-load oleh ProductController.
     */
    $productCollection = method_exists($products, 'getCollection')
        ? $products->getCollection()
        : collect($products);

    $merchantGroups = $productCollection->groupBy(function ($product) {
        if ($product->merchant_id) {
            return 'merchant-' . $product->merchant_id;
        }

        return 'merchant-name-' . ($product->merchant_name ?: 'merchant-mealora');
    });
@endphp

<div class="mealora-category-page">

    {{-- HEADER KATEGORI --}}
    <header class="mealora-category-header">
        <div class="mealora-brand-row">
            <a href="{{ route('customer.dashboard') }}" class="mealora-wordmark" aria-label="MEALORA Dashboard">
                MEALORA<span>.</span>
            </a>

            <div class="mealora-header-actions">
                <a href="{{ route('customer.profile.index') }}" aria-label="Profil">
                    <i class="fa-regular fa-circle-user"></i>
                </a>
                <a href="{{ route('customer.cart.index') }}" aria-label="Keranjang">
                    <i class="fa-solid fa-bag-shopping"></i>
                </a>
            </div>
        </div>

        <a href="{{ route('customer.dashboard') }}" class="category-back-link">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Dashboard
        </a>

        <div class="category-title-row">
            <h1>{{ $pageTitle }} <span>{{ $categoryEmoji }}</span></h1>
            <p>Temukan pilihan {{ strtolower($pageTitle) }} dari merchant MEALORA.</p>
        </div>
    </header>

    {{-- FILTER CEPAT SEPERTI FIGMA --}}
    <section class="category-quick-filters" aria-label="Filter menu">
        <button type="button" class="quick-filter-button" id="openFilterButton">
            <i class="fa-solid fa-sliders"></i>
        </button>

        <a
            href="{{ url('/products') . ($selectedCategory ? '?' . http_build_query(['category' => $selectedCategory, 'sort' => 'nearest']) : '?sort=nearest') }}"
            class="quick-filter-chip {{ $sort === 'nearest' ? 'active' : '' }}"
        >
            <i class="fa-solid fa-location-dot"></i>
            Lokasi Terdekat
        </a>

        <button type="button" class="quick-filter-chip" title="Informasi rating belum tersedia">
            <i class="fa-solid fa-star"></i>
            Rating 4.5+
        </button>

        <button type="button" class="quick-filter-chip" title="Filter promo akan tersedia setelah data promo terhubung">
            <i class="fa-solid fa-tag"></i>
            Diskon & Promo
        </button>
    </section>

    {{-- SEARCH DAN FILTER LANJUTAN --}}
    <section class="category-filter-panel" id="categoryFilterPanel">
        <form action="{{ url('/products') }}" method="GET" class="category-filter-form">
            @if($selectedCategory)
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif

            <label class="category-search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama makanan atau merchant..."
                    aria-label="Cari menu"
                >
                @if($search)
                    <a href="{{ url('/products') . ($selectedCategory ? '?category=' . urlencode($selectedCategory) : '') }}"
                       class="clear-search" aria-label="Hapus pencarian">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </label>

            <label class="category-sort-control">
                <span>Urutkan</span>
                <select name="sort">
                    <option value="">Paling relevan</option>
                    <option value="price_low" @selected($sort === 'price_low')>Harga terendah</option>
                    <option value="price_high" @selected($sort === 'price_high')>Harga tertinggi</option>
                    <option value="name" @selected($sort === 'name')>Nama A-Z</option>
                </select>
            </label>

            <label class="category-eco-control">
                <input type="checkbox" name="eco_food" value="1" @checked($ecoFood)>
                <i class="fa-solid fa-leaf"></i>
                Eco Food
            </label>

            <button type="submit" class="apply-filter-button">Terapkan</button>
        </form>
    </section>

    {{-- JUDUL HASIL --}}
    <section class="category-list-heading">
        <div>
            <span class="category-eyebrow">FOOD DISCOVERY</span>
            <h2>Merchant {{ $pageTitle }}</h2>
            <p>{{ number_format($resultCount, 0, ',', '.') }} produk ditemukan</p>
        </div>
        <span class="category-total-badge">
            <i class="fa-solid fa-utensils"></i>
            {{ number_format($resultCount, 0, ',', '.') }} menu
        </span>
    </section>

    {{-- DAFTAR MERCHANT: SATU KARTU UNTUK SETIAP MERCHANT --}}
    @if($merchantGroups->isNotEmpty())
        <section class="merchant-feed">
            @foreach($merchantGroups as $merchantProducts)
                @php
                    $firstProduct = $merchantProducts->first();
                    $merchant = $firstProduct->merchant;

                    $merchantName = $merchant->store_name
                        ?? $firstProduct->merchant_name
                        ?? 'Merchant MEALORA';

                    $merchantLocation = $merchant->city
                        ?? $merchant->address
                        ?? 'Lokasi belum ditambahkan';

                    $merchantBanner = $merchant && $merchant->banner
                        ? asset('storage/' . $merchant->banner)
                        : null;

                    $merchantLogo = $merchant && $merchant->logo
                        ? asset('storage/' . $merchant->logo)
                        : null;

                    $merchantIsOpen = $merchant->is_open ?? null;
                    $merchantSlug = $merchant->slug ?? null;
                @endphp

                <article class="merchant-feed-card">

                    {{-- BAGIAN IDENTITAS MERCHANT --}}
                    <div class="merchant-summary">
                        <a
                            class="merchant-cover"
                            @if($merchantSlug)
                                href="{{ url('/merchants/' . $merchantSlug) }}"
                            @else
                                href="javascript:void(0)"
                            @endif
                            aria-label="{{ $merchantName }}"
                        >
                            @if($merchantBanner)
                                <img src="{{ $merchantBanner }}" alt="Banner {{ $merchantName }}" loading="lazy">
                            @elseif($merchantLogo)
                                <img src="{{ $merchantLogo }}" alt="Logo {{ $merchantName }}" loading="lazy">
                            @else
                                <span class="merchant-cover-placeholder">
                                    <i class="fa-solid fa-store"></i>
                                    <small>MEALORA MERCHANT</small>
                                </span>
                            @endif
                        </a>

                        <div class="merchant-summary-content">
                            <div class="merchant-name-line">
                                <h3>{{ $merchantName }}</h3>
                                @if($merchantSlug)
                                    <a href="{{ url('/merchants/' . $merchantSlug) }}" class="merchant-open-link">
                                        Lihat <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                @endif
                            </div>

                            <p class="merchant-location">
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $merchantLocation }}
                            </p>

                            <div class="merchant-info-pills">
                                @if($merchantIsOpen !== null)
                                    <span class="merchant-open-status {{ $merchantIsOpen ? 'open' : 'closed' }}">
                                        <i class="fa-solid fa-circle"></i>
                                        {{ $merchantIsOpen ? 'Buka' : 'Tutup' }}
                                    </span>
                                @endif

                                <span class="merchant-info-pill">
                                    <i class="fa-solid fa-star"></i>
                                    Rating belum tersedia
                                </span>
                            </div>

                            <div class="merchant-delivery-info">
                                <span><i class="fa-solid fa-motorcycle"></i> Info ongkir dari merchant</span>
                                <span><i class="fa-regular fa-clock"></i> Estimasi menyesuaikan lokasi</span>
                            </div>
                        </div>
                    </div>

                    {{-- PRODUK-PRODUK MILIK MERCHANT --}}
                    <div class="merchant-menu-strip">
                        @foreach($merchantProducts as $product)
                            @php
                                $productImage = $product->image
                                    ? asset('storage/' . $product->image)
                                    : null;

                                $productUrl = url('/products/' . ($product->slug ?: $product->id));

                                $isProductAvailable = (bool) $product->is_available
                                    && (int) $product->stock > 0;
                            @endphp

                            <a href="{{ $productUrl }}" class="merchant-mini-product">
                                <div class="merchant-mini-image">
                                    @if($productImage)
                                        <img src="{{ $productImage }}" alt="{{ $product->name }}" loading="lazy">
                                    @else
                                        <span class="mini-image-placeholder">
                                            <i class="fa-solid fa-utensils"></i>
                                        </span>
                                    @endif

                                    @if($product->is_eco_food)
                                        <span class="mini-eco-label"><i class="fa-solid fa-leaf"></i></span>
                                    @endif
                                </div>

                                <span class="merchant-mini-price">
                                    Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                </span>
                                <span class="merchant-mini-name">{{ $product->name }}</span>
                                <span class="merchant-mini-availability {{ $isProductAvailable ? 'available' : 'sold-out' }}">
                                    {{ $isProductAvailable ? 'Tersedia' : 'Habis' }}
                                </span>
                            </a>
                        @endforeach
                    </div>

                </article>
            @endforeach
        </section>

        {{-- PAGINATION --}}
        @if(method_exists($products, 'links'))
            <div class="category-pagination">
                {{ $products->withQueryString()->links() }}
            </div>
        @endif
    @else
        <section class="category-empty-state">
            <div class="empty-state-icon"><i class="fa-solid fa-bowl-food"></i></div>
            <h3>Belum ada menu {{ strtolower($pageTitle) }}</h3>
            <p>Produk dari merchant untuk kategori ini akan muncul di sini.</p>
            <a href="{{ route('customer.dashboard') }}">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Dashboard
            </a>
        </section>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButton = document.getElementById('openFilterButton');
    const filterPanel = document.getElementById('categoryFilterPanel');

    if (filterButton && filterPanel) {
        filterButton.addEventListener('click', function () {
            filterPanel.classList.toggle('is-visible');
        });
    }
});
</script>

@endsection

@push('styles')
<style>
/* =========================================================
   MEALORA CATEGORY PAGE
   Struktur kartu merchant mengikuti referensi Figma mobile.
   Desktop menggunakan ruang lebih lebar tanpa mengubah urutan.
========================================================= */
.mealora-category-page{
    width:100%;
    max-width:1450px;
    margin:0 auto;
    padding:5px 0 34px;
    color:#18386f;
}
.mealora-category-page *{box-sizing:border-box}

/* Brand/header */
.mealora-category-header{
    margin-bottom:15px;
}
.mealora-brand-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:17px;
}
.mealora-wordmark{
    color:#18386f;
    font-family:'Poppins',sans-serif;
    font-size:19px;
    font-weight:900;
    letter-spacing:-.7px;
}
.mealora-wordmark span{color:#6b91e9}
.mealora-header-actions{
    display:flex;
    align-items:center;
    gap:15px;
}
.mealora-header-actions a{
    color:#254779;
    font-size:17px;
}
.category-back-link{
    display:inline-flex;
    align-items:center;
    gap:6px;
    margin-bottom:9px;
    color:#244779;
    font-size:11px;
    font-weight:800;
}
.category-back-link:hover{color:#4779d5}
.category-title-row h1{
    margin:0;
    color:#17386f;
    font-family:'Poppins',sans-serif;
    font-size:clamp(19px,2vw,26px);
    font-weight:900;
    line-height:1.25;
}
.category-title-row h1 span{font-size:.9em}
.category-title-row p{
    margin:4px 0 0;
    color:#7184a5;
    font-size:11px;
}

/* Quick filters */
.category-quick-filters{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:7px;
    margin-bottom:13px;
}
.quick-filter-button{
    width:29px;
    height:25px;
    display:grid;
    place-items:center;
    border:1px solid #dce4f1;
    border-radius:20px;
    background:#fff;
    color:#385a91;
    font-size:10px;
    cursor:pointer;
}
.quick-filter-chip{
    min-height:25px;
    display:inline-flex;
    align-items:center;
    gap:4px;
    padding:0 9px;
    border:1px solid #dce4f1;
    border-radius:20px;
    background:#fff;
    color:#435b80;
    font-size:9px;
    font-weight:750;
    white-space:nowrap;
    cursor:pointer;
}
.quick-filter-chip i{font-size:8px;color:#6484c6}
.quick-filter-chip.active{
    border-color:#b9caef;
    background:#eaf0ff;
    color:#234a96;
}

/* Search/filter panel */
.category-filter-panel{
    display:none;
    margin-bottom:16px;
    padding:12px;
    border:1px solid #e4eaf4;
    border-radius:13px;
    background:#fff;
}
.category-filter-panel.is-visible{display:block}
.category-filter-form{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:9px;
}
.category-search-box{
    min-height:37px;
    display:flex;
    align-items:center;
    flex:1;
    min-width:190px;
    gap:8px;
    padding:0 10px;
    border:1px solid #e4eaf4;
    border-radius:9px;
    background:#f8faff;
}
.category-search-box>i{color:#8092b2;font-size:11px}
.category-search-box input{
    width:100%;
    min-width:0;
    border:0;
    outline:0;
    background:transparent;
    color:#29436e;
    font:inherit;
    font-size:10px;
}
.clear-search{color:#8191aa}
.category-sort-control{
    display:flex;
    align-items:center;
    gap:7px;
    color:#7183a0;
    font-size:9px;
}
.category-sort-control select{
    min-height:36px;
    padding:0 8px;
    border:1px solid #e4eaf4;
    border-radius:8px;
    background:#fff;
    color:#40577d;
    font-size:9px;
}
.category-eco-control{
    display:flex;
    align-items:center;
    gap:6px;
    color:#18865b;
    font-size:9px;
    font-weight:800;
}
.category-eco-control input{accent-color:#18865b}
.apply-filter-button{
    min-height:36px;
    padding:0 13px;
    border:0;
    border-radius:8px;
    background:#1c3d79;
    color:#fff;
    font-size:9px;
    font-weight:800;
    cursor:pointer;
}

/* Heading */
.category-list-heading{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:12px;
    margin:0 0 11px;
}
.category-eyebrow{
    color:#7d91bb;
    font-size:8px;
    font-weight:900;
    letter-spacing:1.3px;
}
.category-list-heading h2{
    margin:3px 0 2px;
    color:#18396f;
    font-family:'Poppins',sans-serif;
    font-size:17px;
    font-weight:900;
}
.category-list-heading p{
    margin:0;
    color:#8794aa;
    font-size:9px;
}
.category-total-badge{
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:6px 9px;
    border-radius:20px;
    background:#eaf0ff;
    color:#345ba6;
    font-size:8px;
    font-weight:800;
    white-space:nowrap;
}

/* Merchant feed cards */
.merchant-feed{
    display:flex;
    flex-direction:column;
    gap:11px;
}
.merchant-feed-card{
    overflow:hidden;
    padding:10px;
    border:1px solid #e4e9f1;
    border-radius:15px;
    background:#e5e7ec;
    box-shadow:0 4px 13px rgba(25,48,89,.045);
}
.merchant-summary{
    display:grid;
    grid-template-columns:112px minmax(0,1fr);
    gap:11px;
    align-items:stretch;
}
.merchant-cover{
    min-height:105px;
    display:block;
    overflow:hidden;
    border-radius:11px;
    background:#d4dceb;
}
.merchant-cover img{
    width:100%;
    height:100%;
    min-height:105px;
    display:block;
    object-fit:cover;
}
.merchant-cover-placeholder{
    width:100%;
    height:100%;
    min-height:105px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:7px;
    background:linear-gradient(145deg,#dce6fa,#c7d2e7);
    color:#7792cf;
}
.merchant-cover-placeholder i{font-size:27px}
.merchant-cover-placeholder small{
    font-size:7px;
    font-weight:900;
    letter-spacing:1.4px;
}
.merchant-summary-content{
    min-width:0;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:2px 1px;
}
.merchant-name-line{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:7px;
}
.merchant-name-line h3{
    margin:0;
    color:#19376d;
    font-size:11px;
    line-height:1.35;
    font-weight:900;
}
.merchant-open-link{
    flex-shrink:0;
    color:#3159a6;
    font-size:8px;
    font-weight:800;
}
.merchant-location{
    display:flex;
    align-items:flex-start;
    gap:4px;
    margin:4px 0 0;
    color:#71819a;
    font-size:8px;
    line-height:1.35;
}
.merchant-location i{color:#ef9a42}
.merchant-info-pills{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:5px;
    margin-top:5px;
}
.merchant-open-status,
.merchant-info-pill{
    display:inline-flex;
    align-items:center;
    gap:4px;
    padding:3px 6px;
    border-radius:12px;
    background:#fff;
    color:#61728e;
    font-size:7px;
    font-weight:800;
}
.merchant-open-status i{font-size:6px}
.merchant-open-status.open{color:#158555;background:#e9f8ef}
.merchant-open-status.closed{color:#c64b58;background:#fff0f1}
.merchant-info-pill i{color:#e6a329}
.merchant-delivery-info{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:7px;
    margin-top:6px;
}
.merchant-delivery-info span{
    display:inline-flex;
    align-items:center;
    gap:3px;
    color:#74839b;
    font-size:7px;
}
.merchant-delivery-info i{color:#1b9a62}

/* Horizontal product row: five compact product photos per merchant, matching the Figma reference */
.merchant-menu-strip{
    display:grid;
    grid-template-columns:repeat(5,minmax(0,1fr));
    gap:7px;
    margin-top:8px;
    align-items:start;
}
.merchant-mini-product{
    min-width:0;
    max-width:190px;
    overflow:hidden;
    display:flex;
    flex-direction:column;
    gap:4px;
    padding:5px;
    border-radius:14px;
    background:#fff;
    text-decoration:none;
}
.merchant-mini-image{
    position:relative;
    width:100%;
    height:92px;
    overflow:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    background:#edf1f7;
}
.merchant-mini-image img{
    width:100%;
    height:100%;
    display:block;
    object-fit:cover;
    object-position:center;
}
.mini-image-placeholder{
    width:100%;
    height:100%;
    display:grid;
    place-items:center;
    color:#8ba0cf;
    background:linear-gradient(135deg,#f4f6fa,#e8edf6);
    font-size:17px;
}
.mini-eco-label{
    position:absolute;
    top:3px;
    right:3px;
    width:16px;
    height:16px;
    display:grid;
    place-items:center;
    border-radius:50%;
    background:#e5f8ed;
    color:#168052;
    font-size:8px;
}
.merchant-mini-price{
    overflow:hidden;
    color:#244d9c;
    font-size:8px;
    font-weight:900;
    white-space:nowrap;
    text-overflow:ellipsis;
}
.merchant-mini-name{
    min-height:22px;
    display:-webkit-box;
    overflow:hidden;
    -webkit-box-orient:vertical;
    -webkit-line-clamp:2;
    color:#52627d;
    font-size:7px;
    line-height:1.3;
}
.merchant-mini-availability{
    font-size:6px;
    font-weight:800;
}
.merchant-mini-availability.available{color:#15945f}
.merchant-mini-availability.sold-out{color:#cf4d5a}

/* Empty state / pagination */
.category-empty-state{
    min-height:245px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    padding:25px;
    border:1px dashed #d5dfef;
    border-radius:16px;
    background:#fff;
    text-align:center;
}
.empty-state-icon{
    width:55px;
    height:55px;
    display:grid;
    place-items:center;
    border-radius:16px;
    background:#eaf0ff;
    color:#6c89cf;
    font-size:23px;
}
.category-empty-state h3{
    margin:12px 0 5px;
    color:#1b396f;
    font-size:15px;
    font-weight:900;
}
.category-empty-state p{
    color:#8492a8;
    font-size:10px;
}
.category-empty-state a{
    display:inline-flex;
    align-items:center;
    gap:7px;
    margin-top:13px;
    padding:9px 13px;
    border-radius:9px;
    background:#1c3d79;
    color:#fff;
    font-size:9px;
    font-weight:800;
}
.category-pagination{display:flex;justify-content:center;margin-top:20px}

/* Tablet */
@media(max-width:900px){
    .merchant-summary{grid-template-columns:100px minmax(0,1fr)}
    .merchant-cover,.merchant-cover img,.merchant-cover-placeholder{min-height:100px}
}

/* Mobile */
@media(max-width:600px){
    .mealora-category-page{padding:2px 0 25px}
    .mealora-brand-row{margin-bottom:12px}
    .mealora-wordmark{font-size:16px}
    .mealora-header-actions{gap:12px}
    .mealora-header-actions a{font-size:14px}
    .category-back-link{margin-bottom:7px;font-size:9px}
    .category-title-row h1{font-size:15px}
    .category-title-row p{font-size:8px}
    .category-quick-filters{gap:4px;margin-bottom:9px}
    .quick-filter-button{width:25px;height:22px;font-size:9px}
    .quick-filter-chip{min-height:22px;padding:0 6px;font-size:7px}
    .quick-filter-chip i{font-size:7px}
    .category-filter-panel{margin-bottom:11px;padding:9px}
    .category-filter-form{gap:7px}
    .category-search-box{min-width:100%;min-height:32px}
    .category-search-box input{font-size:9px}
    .category-sort-control{flex:1;justify-content:space-between}
    .category-sort-control select{flex:1;min-height:30px}
    .category-eco-control{padding:0 5px}
    .apply-filter-button{min-height:30px}
    .category-list-heading{margin-bottom:8px}
    .category-list-heading h2{font-size:13px}
    .category-list-heading p{font-size:8px}
    .category-eyebrow{font-size:7px}
    .category-total-badge{font-size:7px;padding:5px 7px}
    .merchant-feed{gap:8px}
    .merchant-feed-card{padding:7px;border-radius:12px}
    .merchant-summary{grid-template-columns:76px minmax(0,1fr);gap:7px}
    .merchant-cover,.merchant-cover img,.merchant-cover-placeholder{min-height:76px;border-radius:8px}
    .merchant-cover-placeholder i{font-size:20px}
    .merchant-cover-placeholder small{font-size:5px}
    .merchant-name-line h3{font-size:8px}
    .merchant-open-link{font-size:6px}
    .merchant-location{font-size:6px;margin-top:3px}
    .merchant-info-pills{gap:3px;margin-top:4px}
    .merchant-open-status,.merchant-info-pill{padding:2px 4px;font-size:6px}
    .merchant-delivery-info{gap:5px;margin-top:4px}
    .merchant-delivery-info span{font-size:5.5px}
    .merchant-menu-strip{grid-template-columns:repeat(5,minmax(0,1fr));gap:4px;margin-top:6px}
    .merchant-mini-product{gap:3px;padding:4px;border-radius:11px}
    .merchant-mini-image{height:66px;border-radius:10px}
    .mini-image-placeholder{font-size:12px}
    .mini-eco-label{width:12px;height:12px;font-size:6px}
    .merchant-mini-price{font-size:6px}
    .merchant-mini-name{min-height:17px;font-size:5.5px}
    .merchant-mini-availability{font-size:5px}
}
@media(max-width:360px){
    .merchant-summary{grid-template-columns:68px minmax(0,1fr)}
    .merchant-cover,.merchant-cover img,.merchant-cover-placeholder{min-height:68px}
    .merchant-menu-strip{grid-template-columns:repeat(5,minmax(0,1fr))}
    .merchant-mini-image{height:58px;border-radius:9px}
    .merchant-delivery-info{gap:4px}
}

/* =========================================================
   MEALORA SKY POP 3D — CATEGORY / PRODUCT DISCOVERY
   Visual refresh only. Blade data, routes, filters and JS
   are intentionally kept unchanged.
========================================================= */
.mealora-category-page{
    --mp-ink:#234575;
    --mp-blue:#397fe8;
    --mp-sky:#79d2f5;
    --mp-lav:#b7a9f5;
    --mp-border:rgba(255,255,255,.9);
    --mp-shadow:0 12px 26px rgba(57,103,174,.12);
    position:relative;
    isolation:isolate;
    padding:14px 16px 42px;
    border-radius:28px;
    background:
      radial-gradient(ellipse at 5% 3%,rgba(117,211,255,.20),transparent 28%),
      radial-gradient(ellipse at 95% 18%,rgba(190,174,255,.22),transparent 30%),
      linear-gradient(145deg,#f4f9ff 0%,#eef4ff 52%,#f8f4ff 100%);
    color:var(--mp-ink);
}
.mealora-category-page:before,
.mealora-category-page:after{
    content:"";
    position:absolute;
    z-index:-1;
    border-radius:50%;
    pointer-events:none;
    filter:blur(1px);
}
.mealora-category-page:before{
    width:230px;height:230px;right:-85px;top:180px;
    background:radial-gradient(circle,rgba(133,205,255,.15),rgba(133,205,255,0) 70%);
}
.mealora-category-page:after{
    width:190px;height:190px;left:-90px;bottom:120px;
    background:radial-gradient(circle,rgba(190,169,255,.15),rgba(190,169,255,0) 70%);
}

/* Header */
.mealora-category-header{
    position:relative;
    overflow:hidden;
    margin-bottom:18px;
    padding:22px 25px 24px;
    border:1px solid rgba(255,255,255,.7);
    border-radius:23px;
    background:linear-gradient(115deg,#1d4c9a 0%,#347fe0 57%,#7b91eb 100%);
    box-shadow:0 8px 0 rgba(61,105,180,.12),0 16px 30px rgba(44,91,165,.16);
    color:#fff;
}
.mealora-category-header:after{
    content:"";
    position:absolute;
    width:220px;height:220px;right:-55px;top:-145px;
    border:1px solid rgba(255,255,255,.2);
    border-radius:50%;
    box-shadow:0 0 0 18px rgba(255,255,255,.06),0 0 0 42px rgba(255,255,255,.035);
    pointer-events:none;
}
.mealora-brand-row,.category-back-link,.category-title-row{position:relative;z-index:1}
.mealora-wordmark{color:#fff!important;text-shadow:0 3px 0 rgba(16,48,108,.18)}
.mealora-wordmark span{color:#a9edff!important}
.mealora-header-actions a{
    display:grid;place-items:center;width:36px;height:36px;
    border:1px solid rgba(255,255,255,.28);border-radius:13px;
    background:rgba(255,255,255,.15);color:#fff!important;
    transition:transform .22s,background .22s,box-shadow .22s;
}
.mealora-header-actions a:hover{transform:translateY(-3px) rotate(-4deg);background:rgba(255,255,255,.26);box-shadow:0 5px 0 rgba(20,55,120,.14)}
.category-back-link{color:rgba(255,255,255,.82)!important}
.category-back-link:hover{color:#fff!important}
.category-title-row h1{color:#fff!important;text-shadow:0 2px 0 rgba(22,58,120,.13)}
.category-title-row p{color:rgba(255,255,255,.8)!important}

/* Quick filter chips */
.category-quick-filters{gap:9px;margin-bottom:15px}
.quick-filter-button,.quick-filter-chip{
    min-height:36px;border:1px solid rgba(255,255,255,.95);
    border-radius:14px;background:linear-gradient(145deg,#fff,#edf5ff);
    color:#42618f;box-shadow:0 4px 0 rgba(104,147,214,.10),0 8px 16px rgba(60,99,161,.07);
    transition:transform .2s,box-shadow .2s,background .2s;
}
.quick-filter-button{width:38px;height:36px}
.quick-filter-chip{padding:0 13px;font-size:10px}
.quick-filter-button:hover,.quick-filter-chip:hover{
    transform:translateY(-3px);box-shadow:0 6px 0 rgba(104,147,214,.11),0 12px 20px rgba(60,99,161,.12)
}
.quick-filter-chip.active{border-color:#b8d5ff;background:linear-gradient(120deg,#dff2ff,#e9e7ff);color:#285cae}

/* Search and filters */
.category-filter-panel{
    border:1px solid rgba(255,255,255,.95);border-radius:19px;
    background:rgba(255,255,255,.78);backdrop-filter:blur(12px);
    box-shadow:0 8px 22px rgba(55,94,157,.08);
}
.category-search-box,.category-sort-control select{
    border:1px solid #dce9fb;border-radius:12px;background:#f8fbff;
}
.category-search-box:focus-within{border-color:#80bafa;box-shadow:0 0 0 4px rgba(100,166,240,.12)}
.category-search-box input{font-size:11px}
.apply-filter-button{
    border-radius:12px;background:linear-gradient(120deg,#2869d7,#4d9af2 70%,#70c9ef);
    box-shadow:0 4px 0 #2456b0,0 8px 15px rgba(46,105,203,.18);
    transition:transform .2s,box-shadow .2s;
}
.apply-filter-button:hover{transform:translateY(-2px);box-shadow:0 6px 0 #2456b0,0 12px 18px rgba(46,105,203,.22)}

/* Section heading */
.category-list-heading{margin:20px 0 14px}
.category-eyebrow{color:#668bd0}
.category-list-heading h2{color:#214a87}
.category-total-badge{
    border:1px solid #dceaff;
    background:linear-gradient(120deg,#e1f4ff,#eee9ff);
    color:#3569b9;box-shadow:0 4px 0 rgba(105,150,217,.10)
}

/* Merchant cards: soft 3D hover and subtle idle sway */
.merchant-feed{gap:17px;perspective:1200px}
.merchant-feed-card{
    position:relative;overflow:hidden;
    padding:13px;border:1px solid rgba(255,255,255,.96);
    border-radius:21px;
    background:linear-gradient(145deg,rgba(255,255,255,.98),rgba(239,247,255,.96));
    box-shadow:0 7px 0 rgba(107,150,218,.10),0 14px 27px rgba(50,89,153,.09);
    transform-style:preserve-3d;will-change:transform;
    animation:mealoraMerchantFloat 7s ease-in-out infinite;
    transition:transform .28s ease,box-shadow .28s ease;
}
.merchant-feed-card:nth-child(2n){animation-delay:-2.4s}
.merchant-feed-card:nth-child(3n){animation-delay:-4.7s}
.merchant-feed-card:hover{
    z-index:2;transform:translateY(-7px) rotateX(1.2deg) rotateY(-.5deg);
    box-shadow:0 11px 0 rgba(107,150,218,.11),0 22px 35px rgba(50,89,153,.15)
}
.merchant-summary{gap:14px}
.merchant-cover{
    border:1px solid rgba(255,255,255,.95);
    border-radius:15px;background:linear-gradient(135deg,#dff3ff,#eae5ff);
    box-shadow:0 4px 0 rgba(103,148,216,.10),0 8px 15px rgba(56,95,157,.08);
}
.merchant-cover img{transition:transform .4s ease}
.merchant-feed-card:hover .merchant-cover img{transform:scale(1.045)}
.merchant-cover-placeholder{background:linear-gradient(135deg,#dff2ff,#e9e5ff);color:#7298d8}
.merchant-name-line h3{color:#21477f;font-size:13px}
.merchant-open-link{color:#397fe0}
.merchant-location{color:#7b8eaa;font-size:9px}
.merchant-open-status,.merchant-info-pill{
    padding:5px 8px;border:1px solid rgba(255,255,255,.95);
    border-radius:20px;background:linear-gradient(120deg,#f1f8ff,#f5f1ff);
    font-size:8px;box-shadow:0 2px 5px rgba(60,95,151,.05)
}
.merchant-delivery-info span{color:#7b8eaa;font-size:8px}

/* Mini product cards */
.merchant-menu-strip{gap:9px;margin-top:13px}
.merchant-mini-product{
    position:relative;max-width:none;gap:5px;padding:7px;
    border:1px solid #edf3fc;border-radius:15px;
    background:linear-gradient(155deg,#fff,#f5f9ff);
    box-shadow:0 4px 0 rgba(111,153,218,.08),0 8px 14px rgba(49,89,154,.07);
    transition:transform .23s ease,box-shadow .23s ease;
}
.merchant-mini-product:hover{
    z-index:2;transform:translateY(-5px) rotate(-.6deg);
    box-shadow:0 7px 0 rgba(111,153,218,.10),0 14px 20px rgba(49,89,154,.13)
}
.merchant-mini-image{
    height:112px;border:1px solid rgba(255,255,255,.95);
    border-radius:12px;background:linear-gradient(135deg,#e7f5ff,#f0ebff);
}
.merchant-mini-image img{transition:transform .35s ease}
.merchant-mini-product:hover .merchant-mini-image img{transform:scale(1.08)}
.merchant-mini-price{color:#2866c4;font-size:9px}
.merchant-mini-name{color:#536b8e;font-size:8px;min-height:25px}
.merchant-mini-availability{font-size:7px}

/* Empty state and pagination */
.category-empty-state{
    border:1px solid rgba(255,255,255,.95);border-radius:22px;
    background:linear-gradient(145deg,#fff,#f0f6ff);
    box-shadow:0 8px 0 rgba(107,150,218,.09),0 16px 28px rgba(50,89,153,.09)
}
.empty-state-icon{
    border:1px solid #fff;border-radius:19px;
    background:linear-gradient(135deg,#dcf3ff,#eee8ff);
    box-shadow:0 5px 0 rgba(103,148,216,.12),0 9px 17px rgba(56,95,157,.10)
}
.category-empty-state a{
    border-radius:12px;background:linear-gradient(120deg,#2869d7,#4d9af2);
    box-shadow:0 4px 0 #2456b0,0 8px 15px rgba(46,105,203,.18)
}
.category-pagination{padding-top:5px}

/* gentle decorative movement */
@keyframes mealoraMerchantFloat{
    0%,100%{transform:translateY(0)}
    25%{transform:translateY(-2px)}
    50%{transform:translateY(-3px)}
    75%{transform:translateY(-1px)}
}

@media(max-width:900px){
    .mealora-category-page{padding:10px 12px 32px}
    .merchant-mini-image{height:88px}
}
@media(max-width:600px){
    .mealora-category-page{padding:7px 8px 25px;border-radius:18px}
    .mealora-category-header{padding:17px 16px 19px;border-radius:18px}
    .mealora-header-actions a{width:31px;height:31px;border-radius:11px}
    .category-quick-filters{gap:5px}
    .quick-filter-button{width:30px;height:29px;min-height:29px}
    .quick-filter-chip{min-height:29px;padding:0 8px;font-size:8px}
    .merchant-feed{gap:11px}
    .merchant-feed-card{padding:8px;border-radius:16px}
    .merchant-summary{grid-template-columns:82px minmax(0,1fr);gap:9px}
    .merchant-cover,.merchant-cover img,.merchant-cover-placeholder{min-height:82px}
    .merchant-name-line h3{font-size:9px}
    .merchant-menu-strip{gap:5px;margin-top:9px}
    .merchant-mini-product{padding:4px;border-radius:11px}
    .merchant-mini-image{height:64px;border-radius:9px}
    .merchant-mini-price{font-size:6.5px}
    .merchant-mini-name{font-size:5.8px;min-height:18px}
    .merchant-mini-availability{font-size:5.5px}
    .merchant-feed-card:hover{transform:translateY(-3px)}
}
@media(prefers-reduced-motion:reduce){
    .merchant-feed-card{animation:none!important}
    .merchant-feed-card,.merchant-mini-product,.merchant-cover img,.merchant-mini-image img,
    .quick-filter-button,.quick-filter-chip,.apply-filter-button{transition:none!important}
}



/* =========================================================
   MEALORA — 3D FLOATING HERO HEADER
   Motion applies to the blue header block only (not menu cards).
========================================================= */
.mealora-category-header{
    transform-origin:50% 55%;
    transform-style:preserve-3d;
    will-change:transform;
    animation:mealoraHeroHeaderWobble 4.8s ease-in-out infinite !important;
    box-shadow:
        0 9px 0 rgba(61,105,180,.14),
        0 19px 0 rgba(61,105,180,.055),
        0 28px 38px rgba(44,91,165,.20) !important;
}
.mealora-category-header:after{
    animation:mealoraHeroRings 6s ease-in-out infinite;
    transform-origin:70% 60%;
}
.mealora-category-header .mealora-brand-row,
.mealora-category-header .category-back-link,
.mealora-category-header .category-title-row{
    transform:translateZ(18px);
}
.mealora-category-header .mealora-header-actions a{
    box-shadow:0 4px 0 rgba(19,52,117,.18),0 9px 16px rgba(19,52,117,.13);
    transition:transform .25s ease,box-shadow .25s ease,background .25s ease;
}
.mealora-category-header .mealora-header-actions a:hover{
    transform:translate3d(0,-5px,18px) rotateY(-8deg) rotateX(5deg);
    box-shadow:0 7px 0 rgba(19,52,117,.18),0 15px 20px rgba(19,52,117,.19);
}
@keyframes mealoraHeroHeaderWobble{
    0%,100%{
        transform:translate3d(0,0,0) perspective(1100px) rotateX(0deg) rotateY(0deg);
    }
    20%{
        transform:translate3d(0,-7px,12px) perspective(1100px) rotateX(1.1deg) rotateY(-1.2deg);
    }
    45%{
        transform:translate3d(0,-3px,5px) perspective(1100px) rotateX(-.8deg) rotateY(1deg);
    }
    70%{
        transform:translate3d(0,-8px,14px) perspective(1100px) rotateX(.9deg) rotateY(.7deg);
    }
}
@keyframes mealoraHeroRings{
    0%,100%{transform:scale(1) rotate(0deg);opacity:.9}
    50%{transform:scale(1.10) rotate(5deg);opacity:1}
}
@media(max-width:600px){
    .mealora-category-header{
        animation-duration:4.4s !important;
    }
}
@media(prefers-reduced-motion:reduce){
    .mealora-category-header,
    .mealora-category-header:after{
        animation:none!important;
        transform:none!important;
    }
}

</style>
@endpush
