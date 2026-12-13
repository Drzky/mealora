
@extends('mealora.customer.layouts.app')

@section('title', 'Eco Food')

@section('content')

@php
    $products = $products ?? collect();
    $products = $products->filter(function ($product) {
        return (bool) ($product->is_eco_food ?? false);
    });

    $categories = $categories ?? $products
        ->pluck('category')
        ->filter()
        ->unique()
        ->values();

    $selectedCategory = request('category');
    $search = request('search');
@endphp

<style>
.eco-page {
    max-width: 1200px;
    margin: 0 auto;
    padding-bottom: 45px;
}

.eco-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(115deg, #145C42, #20845D 60%, #43A879);
    border-radius: 22px;
    padding: 38px 40px;
    color: #fff;
    margin-bottom: 25px;
}

.eco-hero-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.eco-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.22);
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    margin-bottom: 15px;
}

.eco-hero h1 {
    font-family: 'Poppins', sans-serif;
    font-size: 30px;
    font-weight: 900;
    line-height: 1.3;
    margin: 0 0 12px;
}

.eco-hero p {
    color: rgba(255,255,255,.85);
    font-size: 13px;
    line-height: 1.8;
    max-width: 550px;
    margin: 0;
}

.eco-hero-decoration {
    position: absolute;
    right: 55px;
    bottom: 5px;
    font-size: 125px;
    opacity: .17;
    transform: rotate(-15deg);
}

.eco-intro-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.eco-intro-card {
    background: #fff;
    border: 1px solid #EDF0F6;
    border-radius: 14px;
    padding: 19px;
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

.eco-intro-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #EAF8F1;
    color: #198A5B;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.eco-intro-card h3 {
    color: #26334F;
    font-size: 12px;
    font-weight: 800;
    margin: 2px 0 5px;
}

.eco-intro-card p {
    color: #8490A5;
    font-size: 10px;
    line-height: 1.6;
    margin: 0;
}

.eco-catalog {
    background: #fff;
    border: 1px solid #EDF0F6;
    border-radius: 17px;
    padding: 24px;
    box-shadow: 0 5px 22px rgba(28,45,85,.035);
}

.eco-catalog-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.eco-catalog-heading h2 {
    font-family: 'Poppins', sans-serif;
    font-size: 19px;
    font-weight: 900;
    color: #202B45;
    margin: 0 0 5px;
}

.eco-catalog-heading p {
    color: #8490A5;
    font-size: 11px;
    margin: 0;
}

.eco-total {
    background: #EAF8F1;
    color: #198A5B;
    border-radius: 20px;
    padding: 8px 12px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.eco-filter-form {
    display: grid;
    grid-template-columns: minmax(180px, 1fr) 190px auto;
    gap: 10px;
    margin-bottom: 18px;
}

.eco-search-wrap {
    position: relative;
}

.eco-search-wrap i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #A0A9B9;
    font-size: 12px;
}

.eco-input,
.eco-select {
    width: 100%;
    box-sizing: border-box;
    height: 43px;
    border: 1px solid #E4E9F2;
    border-radius: 9px;
    padding: 0 12px;
    outline: none;
    background: #fff;
    color: #26334F;
    font-size: 11px;
    font-family: inherit;
}

.eco-search-wrap .eco-input {
    padding-left: 36px;
}

.eco-input:focus,
.eco-select:focus {
    border-color: #20845D;
    box-shadow: 0 0 0 3px rgba(32,132,93,.08);
}

.eco-filter-button {
    border: 0;
    border-radius: 9px;
    background: #198A5B;
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    padding: 0 17px;
    cursor: pointer;
}

.eco-filter-button:hover {
    background: #145C42;
}

.eco-categories {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 21px;
}

.eco-category {
    display: inline-flex;
    align-items: center;
    border: 1px solid #E9EDF5;
    border-radius: 20px;
    padding: 8px 13px;
    color: #64728D;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s;
}

.eco-category:hover,
.eco-category.active {
    background: #EAF8F1;
    border-color: #20845D;
    color: #198A5B;
}

.eco-product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
}

.eco-product-card {
    border: 1px solid #EDF0F6;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
    transition: .2s;
}

.eco-product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 9px 22px rgba(28,45,85,.08);
}

.eco-product-image {
    height: 175px;
    position: relative;
    overflow: hidden;
    background: #F3F5FA;
}

.eco-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .3s;
}

.eco-product-card:hover .eco-product-image img {
    transform: scale(1.04);
}

.eco-image-placeholder {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #AAB5C8;
    font-size: 35px;
}

.eco-badge {
    position: absolute;
    left: 11px;
    top: 11px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #EAF8F1;
    color: #198A5B;
    border-radius: 20px;
    padding: 6px 9px;
    font-size: 9px;
    font-weight: 900;
}

.eco-product-content {
    padding: 14px;
}

.eco-product-category {
    color: #198A5B;
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.eco-product-content h3 {
    color: #26334F;
    font-size: 13px;
    font-weight: 800;
    margin: 0 0 6px;
}

.eco-merchant {
    color: #8490A5;
    font-size: 10px;
    margin-bottom: 11px;
}

.eco-product-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    border-top: 1px solid #F0F2F7;
    padding-top: 11px;
}

.eco-price {
    color: #2455D6;
    font-size: 14px;
    font-weight: 900;
}

.eco-stock {
    color: #8490A5;
    font-size: 9px;
}

.eco-detail-link {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    background: #EAF8F1;
    color: #198A5B;
    text-decoration: none;
    border-radius: 8px;
    padding: 10px;
    font-size: 10px;
    font-weight: 800;
    margin-top: 12px;
    transition: .2s;
}

.eco-detail-link:hover {
    background: #D8F1E4;
}

.eco-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 55px 20px;
    border: 1px dashed #DDE4F0;
    border-radius: 14px;
}

.eco-empty i {
    font-size: 35px;
    color: #AAB5C8;
    margin-bottom: 13px;
}

.eco-empty h3 {
    color: #26334F;
    font-size: 15px;
    margin-bottom: 6px;
}

.eco-empty p {
    color: #8490A5;
    font-size: 11px;
    margin: 0 0 15px;
}

.eco-reset {
    display: inline-flex;
    background: #EAF8F1;
    color: #198A5B;
    padding: 9px 13px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
}

.eco-pagination {
    margin-top: 22px;
}

.eco-note {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    background: #F0F9F4;
    border: 1px solid #D8F1E4;
    border-radius: 13px;
    padding: 17px;
    margin-top: 20px;
}

.eco-note i {
    color: #198A5B;
    font-size: 17px;
    margin-top: 2px;
}

.eco-note strong {
    display: block;
    color: #145C42;
    font-size: 11px;
    margin-bottom: 4px;
}

.eco-note p {
    color: #648A78;
    font-size: 10px;
    line-height: 1.7;
    margin: 0;
}

@media(max-width: 950px) {
    .eco-product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .eco-intro-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 650px) {
    .eco-hero {
        padding: 28px 22px;
    }

    .eco-hero h1 {
        font-size: 23px;
    }

    .eco-hero-decoration {
        font-size: 80px;
        right: 15px;
    }

    .eco-catalog {
        padding: 16px;
    }

    .eco-catalog-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .eco-filter-form {
        grid-template-columns: 1fr;
    }

    .eco-filter-button {
        height: 42px;
    }

    .eco-product-grid {
        grid-template-columns: 1fr;
    }

    .eco-product-image {
        height: 205px;
    }
}
</style>

<div class="eco-page">

    {{-- HERO --}}
    <section class="eco-hero">
        <div class="eco-hero-content">

            <div class="eco-label">
                <i class="fas fa-leaf"></i>
                MEALORA ECO FOOD
            </div>

            <h1>Makan Enak, Lebih Peduli Lingkungan!</h1>

            <p>
                Temukan pilihan makanan dari merchant yang menandai produknya
                sebagai Eco Food. Nikmati makanan favorit sambil mengenal
                pilihan konsumsi yang lebih bertanggung jawab.
            </p>

        </div>

        <div class="eco-hero-decoration">
            <i class="fas fa-seedling"></i>
        </div>
    </section>

    {{-- INFORMASI ECO FOOD --}}
    <div class="eco-intro-grid">

        <div class="eco-intro-card">
            <div class="eco-intro-icon">
                <i class="fas fa-leaf"></i>
            </div>
            <div>
                <h3>Pilihan Eco Food</h3>
                <p>Menampilkan produk yang telah ditandai Eco Food oleh merchant.</p>
            </div>
        </div>

        <div class="eco-intro-card">
            <div class="eco-intro-icon">
                <i class="fas fa-store"></i>
            </div>
            <div>
                <h3>Dari Merchant MEALORA</h3>
                <p>Temukan berbagai pilihan menu dari merchant yang bergabung.</p>
            </div>
        </div>

        <div class="eco-intro-card">
            <div class="eco-intro-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div>
                <h3>Mudah Dipesan</h3>
                <p>Lihat detail produk dan lanjutkan pemesanan melalui MEALORA.</p>
            </div>
        </div>

    </div>

    {{-- KATALOG --}}
    <section class="eco-catalog">

        <div class="eco-catalog-heading">
            <div>
                <h2>
                    <i class="fas fa-seedling" style="color:#198A5B"></i>
                    Katalog Eco Food
                </h2>
                <p>Jelajahi berbagai menu Eco Food yang tersedia.</p>
            </div>

            <span class="eco-total">
                {{ method_exists($products, 'total') ? $products->total() : $products->count() }} Produk
            </span>
        </div>

        {{-- SEARCH DAN FILTER --}}
        <form action="{{ url('/eco-food') }}" method="GET" class="eco-filter-form">

            <div class="eco-search-wrap">
                <i class="fas fa-search"></i>

                <input type="text"
                       name="search"
                       class="eco-input"
                       value="{{ $search }}"
                       placeholder="Cari makanan Eco Food...">
            </div>

            <select name="category" class="eco-select">
                <option value="">Semua Kategori</option>

                @foreach($categories as $category)
                    <option value="{{ $category }}"
                        {{ $selectedCategory == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="eco-filter-button">
                <i class="fas fa-filter"></i>
                Terapkan
            </button>

        </form>

        {{-- QUICK CATEGORY --}}
        <div class="eco-categories">

            <a href="{{ url('/eco-food') }}"
               class="eco-category {{ !$selectedCategory ? 'active' : '' }}">
                Semua
            </a>

            @foreach($categories as $category)
                <a href="{{ url('/eco-food') . '?' . http_build_query(array_merge(request()->except('category', 'page'), ['category' => $category])) }}"
                   class="eco-category {{ $selectedCategory == $category ? 'active' : '' }}">
                    {{ $category }}
                </a>
            @endforeach

        </div>

        {{-- PRODUCT GRID --}}
        <div class="eco-product-grid">

            @forelse($products as $product)

                <article class="eco-product-card">

                    <div class="eco-product-image">

                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}"
                                 alt="{{ $product->name }}"
                                 loading="lazy">
                        @else
                            <div class="eco-image-placeholder">
                                <i class="fas fa-utensils"></i>
                            </div>
                        @endif

                        <span class="eco-badge">
                            <i class="fas fa-leaf"></i>
                            ECO FOOD
                        </span>

                    </div>

                    <div class="eco-product-content">

                        <div class="eco-product-category">
                            {{ $product->category ?: 'Makanan' }}
                        </div>

                        <h3>{{ $product->name }}</h3>

                        <div class="eco-merchant">
                            <i class="fas fa-store"></i>
                            {{ $product->merchant->store_name ?? $product->merchant_name ?? 'Merchant MEALORA' }}
                        </div>

                        <div class="eco-product-bottom">

                            <div>
                                <div class="eco-price">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </div>

                                <div class="eco-stock">
                                    @if(($product->stock ?? 0) > 0 && ($product->is_available ?? false))
                                        <i class="fas fa-check-circle" style="color:#198A5B"></i>
                                        Tersedia
                                    @else
                                        <i class="fas fa-times-circle" style="color:#E45B65"></i>
                                        Stok habis
                                    @endif
                                </div>
                            </div>

                        </div>

                        <a href="{{ url('/products/'.($product->slug ?? $product->id)) }}"
                           class="eco-detail-link">
                            Lihat Detail Produk
                            <i class="fas fa-arrow-right"></i>
                        </a>

                    </div>

                </article>

            @empty

                <div class="eco-empty">
                    <i class="fas fa-leaf"></i>

                    <h3>Belum Ada Produk Eco Food</h3>

                    <p>
                        Belum ditemukan produk yang sesuai dengan pencarianmu.
                        Coba kata kunci atau kategori lainnya.
                    </p>

                    <a href="{{ url('/eco-food') }}" class="eco-reset">
                        <i class="fas fa-redo"></i>
                        Tampilkan Semua Produk
                    </a>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if(method_exists($products, 'links'))
            <div class="eco-pagination">
                {{ $products->withQueryString()->links() }}
            </div>
        @endif

    </section>

    {{-- INFORMASI --}}
    <div class="eco-note">
        <i class="fas fa-info-circle"></i>

        <div>
            <strong>Tentang Label Eco Food MEALORA</strong>

            <p>
                Label Eco Food pada halaman ini berdasarkan penandaan
                yang diberikan merchant pada produk melalui sistem MEALORA.
                Label tersebut bukan sertifikasi lingkungan independen.
            </p>
        </div>
    </div>

</div>

@endsection
