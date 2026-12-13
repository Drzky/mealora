
@extends('mealora.merchant.layouts.app')

@section('title', 'Daftar Menu | MEALORA')
@section('page-title', 'Daftar Menu')
@section('page-subtitle', 'Kelola produk, harga, stok, dan ketersediaan menu tokomu.')

@section('content')

@php
    $totalProductCount = $totalProducts ?? $products->total();
    $availableProductCount = $availableProducts ?? $products->getCollection()->filter(function ($product) {
        return (bool) $product->is_available && (int) $product->stock > 0;
    })->count();

    $outOfStockCount = $outOfStock ?? 0;
    $currentSearch = request('search');
    $currentCategory = request('category');

    $formatRupiah = function ($amount) {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    };
@endphp

<div class="product-page">

    {{-- PAGE HEADER --}}
    <div class="product-welcome">
        <div>
            <div class="welcome-eyebrow">
                <span class="welcome-dot"></span>
                PRODUCT MANAGEMENT
            </div>
            <h2>Kelola Menu Toko Kamu</h2>
            <p>
                Atur daftar makanan dan minuman, pantau stok,
                serta pastikan produk siap dipesan pelanggan.
            </p>
        </div>

        @if(Route::has('merchant.products.create'))
            <a href="{{ route('merchant.products.create') }}" class="btn-add-product">
                <span class="add-icon">+</span>
                Tambah Menu
            </a>
        @endif
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="product-alert success">
            <span class="alert-icon">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="product-alert danger">
            <span class="alert-icon">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- STATISTICS --}}
    <section class="product-statistics">

        <article class="product-stat-card">
            <div class="stat-top">
                <div class="stat-icon blue">▦</div>
                <span class="stat-caption">SELURUH MENU</span>
            </div>
            <div class="stat-number">{{ number_format($totalProductCount) }}</div>
            <div class="stat-description">Total produk terdaftar</div>
        </article>

        <article class="product-stat-card">
            <div class="stat-top">
                <div class="stat-icon green">✓</div>
                <span class="stat-caption">PRODUK AKTIF</span>
            </div>
            <div class="stat-number">{{ number_format($availableProductCount) }}</div>
            <div class="stat-description">Produk siap dipesan</div>
        </article>

        <article class="product-stat-card">
            <div class="stat-top">
                <div class="stat-icon orange">!</div>
                <span class="stat-caption">STOK HABIS</span>
            </div>
            <div class="stat-number">{{ number_format($outOfStockCount) }}</div>
            <div class="stat-description">Produk perlu diisi ulang</div>
        </article>

    </section>

    {{-- FILTER AND SEARCH --}}
    <section class="product-filter-card">

        <div class="filter-card-heading">
            <div>
                <h3>Daftar Produk</h3>
                <p>Temukan dan kelola produk tokomu dengan mudah.</p>
            </div>

            <span class="product-total-label">
                {{ $products->total() }} produk ditemukan
            </span>
        </div>

        <form action="{{ route('merchant.products.index') }}"
              method="GET"
              class="product-filter-form">

            <div class="search-field">
                <span class="search-icon">⌕</span>
                <input
                    type="search"
                    name="search"
                    value="{{ $currentSearch }}"
                    placeholder="Cari nama makanan atau minuman..."
                >
            </div>

            <div class="category-field">
                <select name="category">
                    <option value="">Semua Kategori</option>

                    @foreach(($categories ?? collect()) as $category)
                        <option value="{{ $category }}"
                            {{ (string) $currentCategory === (string) $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-filter">
                Cari Produk
            </button>

            @if($currentSearch || $currentCategory)
                <a href="{{ route('merchant.products.index') }}" class="btn-reset-filter">
                    Reset
                </a>
            @endif

        </form>

    </section>

    {{-- PRODUCT LIST --}}
    <section class="product-list-section">

        <div class="product-list-heading">
            <div>
                <h3>Produk Toko</h3>
                <p>Daftar seluruh menu yang terdaftar di tokomu.</p>
            </div>

            <div class="product-list-meta">
                <span class="meta-dot"></span>
                {{ $products->total() }} Produk
            </div>
        </div>

        <div class="product-grid">

            @forelse($products as $product)

                @php
                    $isAvailable = (bool) $product->is_available && (int) $product->stock > 0;

                    $imageUrl = null;

                    if ($product->image) {
                        if (
                            str_starts_with($product->image, 'http://') ||
                            str_starts_with($product->image, 'https://')
                        ) {
                            $imageUrl = $product->image;
                        } elseif (
                            str_starts_with($product->image, 'images/') ||
                            str_starts_with($product->image, 'assets/')
                        ) {
                            $imageUrl = asset($product->image);
                        } else {
                            $imageUrl = asset('storage/' . $product->image);
                        }
                    }
                @endphp

                <article class="product-card">

                    {{-- PRODUCT IMAGE --}}
                    <div class="product-image-wrapper">

                        @if($imageUrl)
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $product->name }}"
                                class="product-image"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                            <div class="product-image-placeholder" style="display:none;">
                                <span>🍽️</span>
                                <small>MEALORA</small>
                            </div>
                        @else
                            <div class="product-image-placeholder">
                                <span>🍽️</span>
                                <small>MEALORA</small>
                            </div>
                        @endif

                        <span class="availability-badge {{ $isAvailable ? 'available' : 'unavailable' }}">
                            <span></span>
                            {{ $isAvailable ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>

                    </div>

                    {{-- PRODUCT DETAILS --}}
                    <div class="product-card-body">

                        <div class="product-category">
                            {{ $product->category ?: 'Tanpa Kategori' }}
                        </div>

                        <h4 class="product-name">
                            {{ $product->name }}
                        </h4>

                        @if(!empty($product->description))
                            <p class="product-description">
                                {{ $product->description }}
                            </p>
                        @else
                            <p class="product-description muted">
                                Belum ada deskripsi produk.
                            </p>
                        @endif

                        <div class="product-price">
                            {{ $formatRupiah($product->price) }}
                        </div>

                        <div class="product-stock-row">
                            <span>Stok produk</span>

                            <strong class="{{ (int) $product->stock <= 0 ? 'stock-empty' : ((int) $product->stock <= 5 ? 'stock-low' : 'stock-normal') }}">
                                {{ number_format((int) $product->stock) }} unit
                            </strong>
                        </div>

                        <div class="stock-progress">
                            @php
                                $stockPercentage = min(100, max(0, (int) $product->stock * 10));
                            @endphp

                            <span
                                class="{{ (int) $product->stock <= 0 ? 'empty' : ((int) $product->stock <= 5 ? 'low' : '') }}"
                                style="width: {{ $stockPercentage }}%;">
                            </span>
                        </div>

                        {{-- ACTIONS --}}
                        <div class="product-card-actions">

                            @if(Route::has('merchant.products.edit'))
                                <a href="{{ route('merchant.products.edit', $product->id) }}"
                                   class="btn-product-edit">
                                    <span>✎</span>
                                    Edit Menu
                                </a>
                            @endif

                            @if(Route::has('merchant.products.destroy'))
                                <form
                                    action="{{ route('merchant.products.destroy', $product->id) }}"
                                    method="POST"
                                    class="product-delete-form"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk {{ addslashes($product->name) }}?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-product-delete" title="Hapus produk">
                                        <span>⌫</span>
                                    </button>
                                </form>
                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="product-empty-state">

                    <div class="empty-illustration">
                        <span>🍽️</span>
                    </div>

                    @if($currentSearch || $currentCategory)
                        <h3>Produk Tidak Ditemukan</h3>
                        <p>
                            Tidak ada produk yang sesuai dengan pencarian atau kategori tersebut.
                            Coba gunakan kata kunci lain.
                        </p>

                        <a href="{{ route('merchant.products.index') }}" class="btn-empty-primary">
                            Tampilkan Semua Produk
                        </a>
                    @else
                        <h3>Belum Ada Menu Toko</h3>
                        <p>
                            Tambahkan produk makanan atau minuman pertama kamu
                            agar pelanggan dapat mulai melakukan pemesanan.
                        </p>

                        @if(Route::has('merchant.products.create'))
                            <a href="{{ route('merchant.products.create') }}" class="btn-empty-primary">
                                + Tambahkan Produk Pertama
                            </a>
                        @endif
                    @endif

                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($products->hasPages())
            <div class="product-pagination">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @endif

    </section>

    {{-- PRODUCT MANAGEMENT NOTE --}}
    <div class="product-information-note">
        <div class="note-icon">ⓘ</div>
        <div>
            <strong>Informasi Pengelolaan Menu</strong>
            <p>
                Pastikan nama, harga, deskripsi, foto, dan stok produk selalu diperbarui.
                Produk dengan stok kosong atau status tidak tersedia tidak dapat dipesan pelanggan.
            </p>
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    .product-page {
        max-width: 1450px;
        margin: 0 auto;
    }

    /* PAGE WELCOME */
    .product-welcome {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        padding: 26px 30px;
        margin-bottom: 22px;
        border-radius: 18px;
        background: linear-gradient(110deg, #173B68, #246DB5, #398FE0);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .product-welcome::after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        right: 100px;
        top: -170px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        box-shadow: 0 0 0 35px rgba(255,255,255,.04),
                    0 0 0 70px rgba(255,255,255,.025);
    }

    .welcome-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #CBE8FF;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
    }

    .welcome-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #70D5FF;
        box-shadow: 0 0 10px #70D5FF;
    }

    .product-welcome h2 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .product-welcome p {
        color: #D9ECFF;
        font-size: 11px;
        line-height: 1.7;
    }

    .btn-add-product {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 19px;
        border-radius: 11px;
        color: #246DB5;
        background: white;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        position: relative;
        z-index: 1;
        box-shadow: 0 7px 20px rgba(12,40,75,.15);
        transition: .2s;
    }

    .btn-add-product:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(12,40,75,.2);
    }

    .add-icon {
        font-size: 20px;
        line-height: 1;
    }

    /* ALERTS */
    .product-alert {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 600;
    }

    .product-alert.success {
        color: #167347;
        background: #E7FAF0;
        border: 1px solid #C8EED9;
    }

    .product-alert.danger {
        color: #B83E4C;
        background: #FFF0F1;
        border: 1px solid #FFD8DC;
    }

    .alert-icon {
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: rgba(255,255,255,.7);
        font-weight: 900;
    }

    /* STATISTICS */
    .product-statistics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 22px;
    }

    .product-stat-card {
        padding: 19px 21px;
        background: white;
        border: 1px solid #E8EEF7;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(23,59,104,.04);
        transition: .2s;
    }

    .product-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 9px 23px rgba(23,59,104,.08);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 19px;
        font-weight: 800;
    }

    .stat-icon.blue {
        color: #246DB5;
        background: #EAF4FF;
    }

    .stat-icon.green {
        color: #168653;
        background: #E7FAF0;
    }

    .stat-icon.orange {
        color: #B87512;
        background: #FFF3DC;
    }

    .stat-caption {
        color: #9AA9BB;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .stat-number {
        color: #173B68;
        font-size: 27px;
        font-weight: 900;
        line-height: 1.2;
        margin-bottom: 5px;
    }

    .stat-description {
        color: #91A0B4;
        font-size: 10px;
    }

    /* FILTER CARD */
    .product-filter-card {
        background: white;
        border: 1px solid #E8EEF7;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 25px;
        box-shadow: 0 5px 18px rgba(23,59,104,.04);
    }

    .filter-card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 18px;
    }

    .filter-card-heading h3 {
        color: #173B68;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .filter-card-heading p {
        color: #91A0B4;
        font-size: 10px;
    }

    .product-total-label {
        color: #246DB5;
        background: #EAF4FF;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .product-filter-form {
        display: grid;
        grid-template-columns: minmax(250px, 1fr) 230px auto auto;
        gap: 10px;
    }

    .search-field {
        position: relative;
    }

    .search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #91A0B4;
        font-size: 21px;
    }

    .search-field input,
    .category-field select {
        width: 100%;
        height: 43px;
        padding: 0 13px;
        border: 1px solid #E4ECF6;
        border-radius: 10px;
        background: #FBFCFE;
        color: #29496E;
        outline: none;
        font-family: inherit;
        font-size: 11px;
        transition: .2s;
    }

    .search-field input {
        padding-left: 40px;
    }

    .search-field input:focus,
    .category-field select:focus {
        border-color: #398FE0;
        box-shadow: 0 0 0 3px rgba(57,143,224,.09);
    }

    .search-field input::placeholder {
        color: #A5B1C0;
    }

    .btn-filter {
        height: 43px;
        padding: 0 19px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(100deg, #246DB5, #398FE0);
        color: white;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .btn-filter:hover {
        background: #173B68;
    }

    .btn-reset-filter {
        height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 14px;
        border: 1px solid #E4ECF6;
        border-radius: 10px;
        color: #75879E;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-reset-filter:hover {
        background: #F4F8FD;
        color: #246DB5;
    }

    /* PRODUCT LIST */
    .product-list-section {
        margin-bottom: 22px;
    }

    .product-list-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 16px;
    }

    .product-list-heading h3 {
        color: #173B68;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .product-list-heading p {
        color: #91A0B4;
        font-size: 10px;
    }

    .product-list-meta {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #71849B;
        font-size: 10px;
        font-weight: 700;
    }

    .meta-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #398FE0;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .product-card {
        min-width: 0;
        overflow: hidden;
        background: white;
        border: 1px solid #E8EEF7;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(23,59,104,.045);
        transition: .22s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 27px rgba(23,59,104,.10);
        border-color: #D3E6F8;
    }

    .product-image-wrapper {
        position: relative;
        height: 175px;
        overflow: hidden;
        background: linear-gradient(145deg, #EAF4FF, #D6EAFE);
    }

    .product-image {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform .35s;
    }

    .product-card:hover .product-image {
        transform: scale(1.045);
    }

    .product-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        color: #398FE0;
    }

    .product-image-placeholder span {
        font-size: 37px;
    }

    .product-image-placeholder small {
        font-size: 9px;
        font-weight: 900;
        letter-spacing: 2px;
    }

    .availability-badge {
        position: absolute;
        top: 11px;
        left: 11px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 800;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
    }

    .availability-badge > span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .availability-badge.available {
        color: #168653;
        background: #E7FAF0;
    }

    .availability-badge.unavailable {
        color: #C54E5A;
        background: #FFF0F1;
    }

    .product-card-body {
        padding: 15px;
    }

    .product-category {
        display: inline-block;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        padding: 5px 8px;
        margin-bottom: 9px;
        border-radius: 6px;
        color: #246DB5;
        background: #EAF4FF;
        font-size: 9px;
        font-weight: 700;
    }

    .product-name {
        min-height: 38px;
        color: #173B68;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
        margin-bottom: 5px;
    }

    .product-description {
        height: 31px;
        overflow: hidden;
        color: #91A0B4;
        font-size: 9px;
        line-height: 1.6;
        margin-bottom: 9px;
    }

    .product-description.muted {
        font-style: italic;
    }

    .product-price {
        color: #246DB5;
        font-size: 17px;
        font-weight: 900;
        margin-bottom: 12px;
    }

    .product-stock-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: #91A0B4;
        font-size: 9px;
        margin-bottom: 7px;
    }

    .product-stock-row strong {
        font-size: 10px;
    }

    .stock-normal {
        color: #168653;
    }

    .stock-low {
        color: #B87512;
    }

    .stock-empty {
        color: #C54E5A;
    }

    .stock-progress {
        height: 5px;
        overflow: hidden;
        border-radius: 10px;
        background: #EDF1F6;
        margin-bottom: 14px;
    }

    .stock-progress span {
        display: block;
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, #398FE0, #70B9F3);
    }

    .stock-progress span.low {
        background: #E9B34F;
    }

    .stock-progress span.empty {
        background: #E27B83;
    }

    .product-card-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #EDF1F6;
    }

    .btn-product-edit {
        flex: 1;
        min-width: 0;
        min-height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border-radius: 8px;
        background: #EAF4FF;
        color: #246DB5;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .btn-product-edit:hover {
        background: #D6EAFE;
    }

    .btn-product-edit span {
        font-size: 14px;
    }

    .product-delete-form {
        flex-shrink: 0;
    }

    .btn-product-delete {
        width: 35px;
        height: 35px;
        display: grid;
        place-items: center;
        border: 1px solid #FFDCDD;
        border-radius: 8px;
        background: #FFF0F1;
        color: #C54E5A;
        font-size: 17px;
        cursor: pointer;
        transition: .2s;
    }

    .btn-product-delete:hover {
        background: #FFDCDD;
    }

    /* EMPTY STATE */
    .product-empty-state {
        grid-column: 1 / -1;
        padding: 55px 25px;
        text-align: center;
        background: white;
        border: 1px dashed #C9DDF1;
        border-radius: 16px;
    }

    .empty-illustration {
        width: 75px;
        height: 75px;
        display: grid;
        place-items: center;
        margin: 0 auto 17px;
        border-radius: 23px;
        background: linear-gradient(145deg, #EAF4FF, #D6EAFE);
    }

    .empty-illustration span {
        font-size: 34px;
    }

    .product-empty-state h3 {
        color: #173B68;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .product-empty-state p {
        max-width: 440px;
        margin: 0 auto 18px;
        color: #91A0B4;
        font-size: 11px;
        line-height: 1.8;
    }

    .btn-empty-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 17px;
        border-radius: 9px;
        background: linear-gradient(100deg, #246DB5, #398FE0);
        color: white;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
    }

    .btn-empty-primary:hover {
        background: #173B68;
    }

    /* PAGINATION */
    .product-pagination {
        display: flex;
        justify-content: center;
        margin-top: 24px;
    }

    .product-pagination nav {
        display: flex;
        justify-content: center;
    }

    .product-pagination svg {
        width: 17px;
        height: 17px;
    }

    /* INFORMATION NOTE */
    .product-information-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        background: #EAF4FF;
        border: 1px solid #D5E8FA;
        border-radius: 12px;
    }

    .note-icon {
        flex-shrink: 0;
        color: #246DB5;
        font-size: 18px;
        font-weight: 800;
    }

    .product-information-note strong {
        display: block;
        color: #246DB5;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .product-information-note p {
        color: #6482A2;
        font-size: 9px;
        line-height: 1.7;
    }

    /* RESPONSIVE DESKTOP */
    @media (max-width: 1250px) {
        .product-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 1050px) {
        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .product-filter-form {
            grid-template-columns: minmax(200px, 1fr) 190px auto;
        }

        .btn-reset-filter {
            grid-column: 3;
        }
    }
</style>
@endpush
