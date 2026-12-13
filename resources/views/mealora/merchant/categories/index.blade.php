
@extends('mealora.merchant.layouts.app')

@section('title', 'Kategori Menu')
@section('page-title', 'Kategori Menu')
@section('page-subtitle', 'Kelola dan pantau kategori menu yang digunakan pada produk toko kamu.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA KATEGORI
    |--------------------------------------------------------------------------
    | Kategori diambil dari nilai kolom products.category.
    | Controller nantinya mengirimkan $categories sebagai collection
    | berisi nama kategori dalam bentuk string.
    */

    $categoryStyles = [
        'Makanan' => [
            'icon' => 'fa-bowl-food',
            'color' => 'category-orange',
            'description' => 'Berbagai pilihan makanan utama dan hidangan.',
        ],
        'Minuman' => [
            'icon' => 'fa-mug-hot',
            'color' => 'category-blue',
            'description' => 'Berbagai pilihan minuman untuk pelanggan.',
        ],
        'Snack' => [
            'icon' => 'fa-cookie-bite',
            'color' => 'category-yellow',
            'description' => 'Camilan dan makanan ringan.',
        ],
        'Dessert' => [
            'icon' => 'fa-ice-cream',
            'color' => 'category-pink',
            'description' => 'Hidangan penutup dan makanan manis.',
        ],
    ];

    $categoryList = collect($categories ?? [])
        ->filter(fn ($category) => is_string($category) && trim($category) !== '')
        ->unique()
        ->values();

    $totalCategories = $categoryList->count();

    $categoryCounts = $categoryCounts ?? [];

    $totalCategoryProducts = collect($categoryCounts)->sum();

    $searchValue = request('search', '');
@endphp

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <h2 class="page-title">Kategori Menu</h2>
        <p class="page-description">
            Lihat kategori yang digunakan untuk mengelompokkan produk di toko kamu.
        </p>
    </div>

    <div class="page-actions">
        <a
            href="{{ route('merchant.products.create') }}"
            class="btn btn-primary"
        >
            <i class="fa-solid fa-plus"></i>
            Tambah Produk
        </a>
    </div>
</div>

{{-- STATISTICS --}}
<div class="category-stat-grid">

    <div class="category-stat-card">
        <div class="category-stat-icon icon-blue">
            <i class="fa-solid fa-layer-group"></i>
        </div>

        <div>
            <span>Total Kategori</span>
            <strong>{{ number_format($totalCategories, 0, ',', '.') }}</strong>
            <small>Kategori yang digunakan</small>
        </div>
    </div>

    <div class="category-stat-card">
        <div class="category-stat-icon icon-green">
            <i class="fa-solid fa-utensils"></i>
        </div>

        <div>
            <span>Total Produk Berkategori</span>
            <strong>{{ number_format($totalCategoryProducts, 0, ',', '.') }}</strong>
            <small>Produk yang memiliki kategori</small>
        </div>
    </div>

    <div class="category-stat-card">
        <div class="category-stat-icon icon-purple">
            <i class="fa-solid fa-chart-pie"></i>
        </div>

        <div>
            <span>Jenis Kategori</span>
            <strong>{{ number_format($totalCategories, 0, ',', '.') }}</strong>
            <small>Kelompok menu toko</small>
        </div>
    </div>

</div>

{{-- CATEGORY CONTENT --}}
<section class="merchant-card category-main-card">

    <div class="merchant-card-header category-header">
        <div>
            <h3>Daftar Kategori</h3>
            <p>
                Seluruh kategori yang telah digunakan pada produk toko.
            </p>
        </div>

        <div class="category-header-count">
            {{ $totalCategories }} Kategori
        </div>
    </div>

    {{-- SEARCH --}}
    <div class="category-toolbar">
        <div class="category-search">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                id="categorySearch"
                class="form-control"
                placeholder="Cari nama kategori..."
                value="{{ $searchValue }}"
                autocomplete="off"
            >
        </div>

        <span class="category-search-hint">
            <i class="fa-solid fa-circle-info"></i>
            Pilih kategori untuk melihat produknya.
        </span>
    </div>

    {{-- CATEGORY CARDS --}}
    @if ($categoryList->isNotEmpty())

        <div class="category-grid" id="categoryGrid">

            @foreach ($categoryList as $index => $category)

                @php
                    $style = $categoryStyles[$category] ?? [
                        'icon' => 'fa-tags',
                        'color' => 'category-default',
                        'description' => 'Kategori produk toko MEALORA.',
                    ];

                    $productCount = (int) ($categoryCounts[$category] ?? 0);
                @endphp

                <article
                    class="category-card"
                    data-category-name="{{ strtolower($category) }}"
                >

                    <div class="category-card-top">
                        <div class="category-icon {{ $style['color'] }}">
                            <i class="fa-solid {{ $style['icon'] }}"></i>
                        </div>

                        <span class="category-number">
                            {{ sprintf('%02d', $index + 1) }}
                        </span>
                    </div>

                    <div class="category-card-content">
                        <h4>{{ $category }}</h4>

                        <p>{{ $style['description'] }}</p>
                    </div>

                    <div class="category-card-footer">
                        <div class="category-product-count">
                            <i class="fa-solid fa-box-open"></i>

                            <strong>
                                {{ number_format($productCount, 0, ',', '.') }}
                            </strong>

                            <span>Produk</span>
                        </div>

                        <a
                            href="{{ route('merchant.products.index', ['category' => $category]) }}"
                            class="category-view-link"
                            title="Lihat produk kategori {{ $category }}"
                        >
                            Lihat Produk
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                </article>

            @endforeach

        </div>

        {{-- SEARCH EMPTY STATE --}}
        <div class="category-search-empty" id="categorySearchEmpty" hidden>
            <div class="empty-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>

            <h4>Kategori Tidak Ditemukan</h4>

            <p>
                Tidak ada kategori yang sesuai dengan kata pencarian kamu.
            </p>

            <button type="button" class="btn btn-secondary" id="resetCategorySearch">
                <i class="fa-solid fa-rotate-left"></i>
                Reset Pencarian
            </button>
        </div>

    @else

        {{-- EMPTY STATE --}}
        <div class="category-empty-state">
            <div class="empty-category-icon">
                <i class="fa-solid fa-layer-group"></i>
            </div>

            <h3>Belum Ada Kategori Menu</h3>

            <p>
                Kategori akan muncul secara otomatis setelah kamu menambahkan
                produk dan menentukan kategori pada produk tersebut.
            </p>

            <a
                href="{{ route('merchant.products.create') }}"
                class="btn btn-primary"
            >
                <i class="fa-solid fa-plus"></i>
                Tambahkan Produk Pertama
            </a>
        </div>

    @endif

</section>

{{-- INFORMATION --}}
<div class="category-information">
    <div class="category-information-icon">
        <i class="fa-solid fa-lightbulb"></i>
    </div>

    <div>
        <strong>Informasi Kategori Menu</strong>

        <p>
            Kategori pada MEALORA saat ini mengikuti nilai kategori yang
            digunakan pada produk. Untuk menambahkan kategori baru,
            buka halaman Tambah Produk dan masukkan kategori pada produk tersebut.
        </p>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* STATISTICS */

    .category-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 23px;
    }

    .category-stat-card {
        display: flex;
        align-items: center;
        gap: 16px;
        min-height: 115px;
        padding: 20px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: var(--shadow);
    }

    .category-stat-icon {
        width: 49px;
        height: 49px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 14px;
        font-size: 19px;
    }

    .icon-blue {
        color: var(--primary);
        background: var(--primary-light);
    }

    .icon-green {
        color: var(--success);
        background: rgba(34, 197, 94, .12);
    }

    .icon-purple {
        color: #8665D8;
        background: rgba(134, 101, 216, .12);
    }

    .category-stat-card span {
        display: block;
        margin-bottom: 5px;
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .category-stat-card strong {
        display: block;
        color: var(--navy);
        font-size: 24px;
        font-weight: 900;
    }

    .category-stat-card small {
        display: block;
        margin-top: 4px;
        color: var(--text-muted);
        font-size: 10px;
    }

    /* MAIN CARD */

    .category-main-card {
        margin-bottom: 22px;
        overflow: hidden;
    }

    .category-header {
        padding: 22px 24px;
        border-bottom: 1px solid var(--border);
    }

    .category-header h3 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
    }

    .category-header p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
    }

    .category-header-count {
        padding: 8px 13px;
        border-radius: 20px;
        color: var(--primary-dark);
        background: var(--primary-light);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* TOOLBAR */

    .category-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }

    .category-search {
        position: relative;
        width: min(350px, 100%);
    }

    .category-search > i {
        position: absolute;
        top: 50%;
        left: 14px;
        z-index: 1;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 13px;
    }

    .category-search .form-control {
        padding-left: 40px;
    }

    .category-search-hint {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--text-muted);
        font-size: 10px;
    }

    /* CATEGORY GRID */

    .category-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        padding: 24px;
    }

    .category-card {
        min-width: 0;
        padding: 19px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: var(--surface);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .category-card:hover {
        transform: translateY(-3px);
        border-color: rgba(57, 143, 224, .45);
        box-shadow: 0 9px 24px rgba(37, 91, 151, .09);
    }

    .category-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .category-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        font-size: 20px;
    }

    .category-orange {
        color: #E78A3D;
        background: #FFF1E4;
    }

    .category-blue {
        color: #398FE0;
        background: #EAF4FF;
    }

    .category-yellow {
        color: #D6A125;
        background: #FFF7DC;
    }

    .category-pink {
        color: #D76C9B;
        background: #FCEAF2;
    }

    .category-default {
        color: #7666C5;
        background: #F0EDFF;
    }

    .category-number {
        color: #B3C0D0;
        font-size: 12px;
        font-weight: 800;
    }

    .category-card-content {
        min-height: 78px;
    }

    .category-card-content h4 {
        margin: 0 0 7px;
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
    }

    .category-card-content p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .category-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding-top: 15px;
        margin-top: 12px;
        border-top: 1px solid var(--border);
    }

    .category-product-count {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--text-muted);
        font-size: 10px;
        white-space: nowrap;
    }

    .category-product-count i {
        color: var(--primary);
    }

    .category-product-count strong {
        color: var(--navy);
        font-size: 12px;
    }

    .category-view-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--primary-dark);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        transition: gap .2s ease;
    }

    .category-view-link:hover {
        gap: 10px;
        color: var(--primary);
    }

    /* EMPTY STATE */

    .category-empty-state,
    .category-search-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 65px 25px;
        text-align: center;
    }

    .empty-category-icon,
    .empty-icon {
        width: 75px;
        height: 75px;
        display: grid;
        place-items: center;
        margin-bottom: 20px;
        border-radius: 23px;
        color: var(--primary);
        background: var(--primary-light);
        font-size: 29px;
    }

    .category-empty-state h3,
    .category-search-empty h4 {
        margin: 0 0 9px;
        color: var(--navy);
        font-size: 17px;
        font-weight: 800;
    }

    .category-empty-state p,
    .category-search-empty p {
        max-width: 440px;
        margin: 0 0 22px;
        color: var(--text-muted);
        font-size: 12px;
        line-height: 1.8;
    }

    .category-search-empty {
        padding: 45px 20px;
    }

    /* INFORMATION */

    .category-information {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 19px 21px;
        margin-bottom: 25px;
        border: 1px solid #D7E9FC;
        border-radius: 14px;
        background: #F0F7FF;
    }

    .category-information-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 11px;
        color: var(--primary);
        background: #DDEEFF;
    }

    .category-information strong {
        display: block;
        margin-bottom: 5px;
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
    }

    .category-information p {
        margin: 0;
        color: #58738F;
        font-size: 11px;
        line-height: 1.7;
    }

    @media (max-width: 1150px) {
        .category-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .category-stat-grid {
            grid-template-columns: 1fr;
        }

        .category-grid {
            grid-template-columns: 1fr;
            padding: 17px;
        }

        .category-toolbar {
            flex-direction: column;
            align-items: stretch;
        }

        .category-search {
            width: 100%;
        }

        .category-search-hint {
            line-height: 1.5;
        }

        .category-card-footer {
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('categorySearch');
    const categoryCards = document.querySelectorAll('.category-card');
    const emptyState = document.getElementById('categorySearchEmpty');
    const resetButton = document.getElementById('resetCategorySearch');

    if (!searchInput) {
        return;
    }

    function filterCategories() {
        const keyword = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        categoryCards.forEach(function (card) {
            const categoryName = card.dataset.categoryName || '';
            const isMatch = categoryName.includes(keyword);

            card.style.display = isMatch ? '' : 'none';

            if (isMatch) {
                visibleCount++;
            }
        });

        if (emptyState) {
            emptyState.hidden = visibleCount !== 0;
        }
    }

    searchInput.addEventListener('input', filterCategories);

    if (resetButton) {
        resetButton.addEventListener('click', function () {
            searchInput.value = '';
            filterCategories();
            searchInput.focus();
        });
    }

    filterCategories();
});
</script>
@endpush
