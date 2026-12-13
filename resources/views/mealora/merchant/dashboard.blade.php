
@extends('mealora.merchant.layouts.app')

@section('title', 'Dashboard Merchant | MEALORA')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Pantau performa, pesanan, dan perkembangan tokomu hari ini.')

@section('content')

@php
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Storage;

    /*
    |--------------------------------------------------------------------------
    | DATA DASHBOARD
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();
    $merchant = $merchant ?? $user?->merchant;

    $storeName = $merchant?->store_name ?? 'Toko MEALORA';
    $storeAddress = $merchant?->address ?? 'Alamat toko belum diisi';
    $storeDescription = $merchant?->description ?? 'Kelola dan kembangkan bisnis kulinermu bersama MEALORA.';

    $todayOrders = (int) ($todayOrders ?? 0);
    $todayRevenue = (float) ($todayRevenue ?? 0);

    $totalProducts = (int) ($totalProducts ?? 0);
    $availableProducts = (int) ($availableProducts ?? 0);
    $outOfStock = (int) ($outOfStock ?? 0);
    $inactiveProducts = (int) ($inactiveProducts ?? 0);

    $pendingOrders = (int) ($pendingOrders ?? 0);
    $processingOrders = (int) ($processingOrders ?? 0);
    $completedOrders = (int) ($completedOrders ?? 0);

    $recentOrders = $recentOrders ?? collect();
    $topProducts = $topProducts ?? collect();

    $isStoreOpen = (bool) ($merchant?->is_open ?? false);

    $storeStatus = $merchant?->status ?? 'pending';

    $storeLogo = $merchant?->logo
        ? Storage::url($merchant->logo)
        : null;

    $formattedRevenue = 'Rp ' . number_format(
        $todayRevenue,
        0,
        ',',
        '.'
    );

    $totalOrderQueue = $pendingOrders + $processingOrders;

    $productAvailability = $totalProducts > 0
        ? round(($availableProducts / $totalProducts) * 100)
        : 0;

    $topProductsCollection = collect($topProducts);

    $maximumSold = max(
        1,
        (int) $topProductsCollection->max('total_sold')
    );

    $topProductsCollection = $topProductsCollection->take(5);

    $statusConfiguration = [
        'pending' => [
            'label' => 'Menunggu',
            'class' => 'dashboard-status-warning',
        ],
        'confirmed' => [
            'label' => 'Dikonfirmasi',
            'class' => 'dashboard-status-info',
        ],
        'accepted' => [
            'label' => 'Diterima',
            'class' => 'dashboard-status-info',
        ],
        'processing' => [
            'label' => 'Diproses',
            'class' => 'dashboard-status-primary',
        ],
        'ready' => [
            'label' => 'Siap Diambil',
            'class' => 'dashboard-status-purple',
        ],
        'completed' => [
            'label' => 'Selesai',
            'class' => 'dashboard-status-success',
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'class' => 'dashboard-status-danger',
        ],
        'cancelled' => [
            'label' => 'Dibatalkan',
            'class' => 'dashboard-status-danger',
        ],
    ];

    $orderDetailRouteExists = Route::has('merchant.orders.show');
    $orderIndexRouteExists = Route::has('merchant.orders.index');
    $productIndexRouteExists = Route::has('merchant.products.index');
    $productCreateRouteExists = Route::has('merchant.products.create');
    $reportRouteExists = Route::has('merchant.reports.index');
    $storeRouteExists = Route::has('merchant.store.edit');
    $verificationRouteExists = Route::has('merchant.verification.status');

    $hour = now()->hour;

    if ($hour >= 5 && $hour < 11) {
        $greeting = 'Selamat pagi';
    } elseif ($hour >= 11 && $hour < 15) {
        $greeting = 'Selamat siang';
    } elseif ($hour >= 15 && $hour < 18) {
        $greeting = 'Selamat sore';
    } else {
        $greeting = 'Selamat malam';
    }
@endphp


{{-- =========================================================
     WELCOME SECTION
========================================================= --}}

<section class="dashboard-welcome">

    <div class="welcome-main">

        <div class="welcome-eyebrow">
            <span class="welcome-eyebrow-dot"></span>
            MERCHANT OVERVIEW
        </div>

        <h2>
            {{ $greeting }}, {{ $user?->name ?? 'Merchant' }}!
            <span>👋</span>
        </h2>

        <p>
            Selamat datang kembali di Merchant Center MEALORA.
            Berikut ringkasan aktivitas dan performa tokomu hari ini.
        </p>

        <div class="welcome-date">
            <span>📅</span>
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </div>

    </div>

    <div class="welcome-decoration">
        <div class="welcome-decoration-circle circle-one"></div>
        <div class="welcome-decoration-circle circle-two"></div>
        <div class="welcome-decoration-icon">🍽️</div>
        <span class="decoration-spark spark-one">✦</span>
        <span class="decoration-spark spark-two">✧</span>
    </div>

</section>


{{-- =========================================================
     STORE INFORMATION
========================================================= --}}

<section class="dashboard-store-card">

    <div class="store-card-identity">

        <div class="dashboard-store-logo">

            @if($storeLogo)
                <img
                    src="{{ $storeLogo }}"
                    alt="Logo {{ $storeName }}"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >

                <span class="store-logo-fallback" style="display:none;">
                    {{ strtoupper(mb_substr($storeName, 0, 1)) }}
                </span>
            @else
                <span class="store-logo-fallback">
                    {{ strtoupper(mb_substr($storeName, 0, 1)) }}
                </span>
            @endif

        </div>

        <div class="dashboard-store-info">

            <div class="store-name-row">
                <h3>{{ $storeName }}</h3>

                @if($storeStatus === 'active')
                    <span class="store-verified-label">
                        <span>✓</span> Terverifikasi
                    </span>
                @else
                    <span class="store-unverified-label">
                        {{ ucfirst(str_replace('_', ' ', $storeStatus)) }}
                    </span>
                @endif
            </div>

            <p class="store-address">
                <span>📍</span>
                {{ $storeAddress }}
            </p>

            <p class="store-description">
                {{ $storeDescription }}
            </p>

        </div>

    </div>


    <div class="store-card-right">

        <div class="store-open-status {{ $isStoreOpen ? 'store-open' : 'store-closed' }}">

            <span class="store-open-indicator"></span>

            <div>
                <strong>{{ $isStoreOpen ? 'Toko Sedang Buka' : 'Toko Sedang Tutup' }}</strong>
                <small>
                    {{ $isStoreOpen
                        ? 'Pelanggan dapat melihat tokomu'
                        : 'Toko belum menerima pesanan baru' }}
                </small>
            </div>

        </div>

        @if($storeRouteExists)
            <a href="{{ route('merchant.store.edit') }}" class="store-settings-link">
                <span>⚙</span>
                Pengaturan Toko
            </a>
        @elseif($verificationRouteExists && $storeStatus !== 'active')
            <a href="{{ route('merchant.verification.status') }}" class="store-settings-link">
                Lihat Verifikasi →
            </a>
        @endif

    </div>

</section>


{{-- =========================================================
     STATISTICS
========================================================= --}}

<section class="dashboard-section">

    <div class="dashboard-section-heading">

        <div>
            <span class="section-eyebrow">BUSINESS PERFORMANCE</span>
            <h3>Ringkasan Hari Ini</h3>
            <p>Pantau perkembangan aktivitas tokomu secara ringkas.</p>
        </div>

        @if($reportRouteExists)
            <a href="{{ route('merchant.reports.index') }}" class="section-action">
                Lihat Laporan Lengkap
                <span>→</span>
            </a>
        @endif

    </div>


    <div class="dashboard-stats-grid">

        <x-mealora.merchant.stat-card
            title="Pesanan Hari Ini"
            :value="number_format($todayOrders, 0, ',', '.')"
            description="Total pesanan yang masuk hari ini"
            period="Hari ini"
            icon="🛍️"
            color="blue"
        />

        <x-mealora.merchant.stat-card
            title="Pendapatan Hari Ini"
            :value="$formattedRevenue"
            description="Pendapatan dari pembayaran berhasil"
            period="Hari ini"
            icon="💰"
            color="green"
        />

        <x-mealora.merchant.stat-card
            title="Total Menu"
            :value="number_format($totalProducts, 0, ',', '.')"
            description="Jumlah seluruh produk terdaftar"
            period="Inventaris"
            icon="🍽️"
            color="purple"
        />

        <x-mealora.merchant.stat-card
            title="Menu Tersedia"
            :value="number_format($availableProducts, 0, ',', '.')"
            description="Menu aktif dengan stok tersedia"
            period="Ketersediaan"
            icon="✓"
            color="cyan"
            :progress="$productAvailability"
            progress-label="Persentase menu tersedia"
        />

    </div>

</section>


{{-- =========================================================
     ORDER OVERVIEW
========================================================= --}}

<section class="dashboard-section">

    <div class="dashboard-section-heading">

        <div>
            <span class="section-eyebrow">ORDER MANAGEMENT</span>
            <h3>Aktivitas Pesanan</h3>
            <p>Pantau pesanan pelanggan dan antrean yang perlu ditangani.</p>
        </div>

        @if($orderIndexRouteExists)
            <a href="{{ route('merchant.orders.index') }}" class="section-action">
                Kelola Pesanan
                <span>→</span>
            </a>
        @endif

    </div>


    <div class="dashboard-order-stats">

        <div class="order-overview-card">

            <div class="order-overview-icon order-icon-blue">
                <span>🛍️</span>
            </div>

            <div class="order-overview-content">
                <span>Pesanan Baru</span>
                <strong>{{ number_format($pendingOrders, 0, ',', '.') }}</strong>
                <small>Menunggu tindakan merchant</small>
            </div>

            <div class="order-overview-arrow">01</div>

        </div>


        <div class="order-overview-card">

            <div class="order-overview-icon order-icon-orange">
                <span>🍳</span>
            </div>

            <div class="order-overview-content">
                <span>Sedang Diproses</span>
                <strong>{{ number_format($processingOrders, 0, ',', '.') }}</strong>
                <small>Pesanan sedang disiapkan</small>
            </div>

            <div class="order-overview-arrow">02</div>

        </div>


        <div class="order-overview-card">

            <div class="order-overview-icon order-icon-green">
                <span>✓</span>
            </div>

            <div class="order-overview-content">
                <span>Selesai Hari Ini</span>
                <strong>{{ number_format($completedOrders, 0, ',', '.') }}</strong>
                <small>Pesanan selesai hari ini</small>
            </div>

            <div class="order-overview-arrow">03</div>

        </div>

    </div>


    {{-- RECENT ORDERS --}}

    <div class="dashboard-content-card recent-orders-card">

        <div class="dashboard-card-header">

            <div>
                <h4>Pesanan Terbaru</h4>
                <p>Daftar aktivitas pesanan terbaru dari pelanggan.</p>
            </div>

            @if($orderIndexRouteExists)
                <a href="{{ route('merchant.orders.index') }}" class="card-header-link">
                    Lihat Semua →
                </a>
            @endif

        </div>


        <div class="recent-orders-list">

            @forelse($recentOrders as $order)

                @php
                    $orderStatus = strtolower($order->status ?? 'pending');

                    $orderStatusInfo = $statusConfiguration[$orderStatus] ?? [
                        'label' => ucfirst(str_replace('_', ' ', $orderStatus)),
                        'class' => 'dashboard-status-neutral',
                    ];

                    $customerName = $order->user?->name
                        ?? $order->recipient_name
                        ?? 'Pelanggan';

                    $customerInitial = strtoupper(
                        mb_substr($customerName, 0, 1)
                    );

                    $orderTotal = (float) ($order->total_amount ?? 0);

                    $itemCount = $order->items_count
                        ?? $order->items?->count()
                        ?? 0;
                @endphp

                @if($orderDetailRouteExists)
                    <a href="{{ route('merchant.orders.show', $order->id) }}"
                       class="recent-order-item">
                @else
                    <div class="recent-order-item">
                @endif

                    <div class="recent-order-avatar">
                        {{ $customerInitial }}
                    </div>

                    <div class="recent-order-customer">

                        <strong>{{ $customerName }}</strong>

                        <span>
                            {{ $itemCount }} menu
                            <span class="order-separator">•</span>
                            {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}
                        </span>

                    </div>

                    <div class="recent-order-total">
                        <strong>
                            Rp {{ number_format($orderTotal, 0, ',', '.') }}
                        </strong>

                        <small>Total pesanan</small>
                    </div>

                    <div class="recent-order-status">
                        <span class="dashboard-status {{ $orderStatusInfo['class'] }}">
                            <span class="dashboard-status-dot"></span>
                            {{ $orderStatusInfo['label'] }}
                        </span>
                    </div>

                    <div class="recent-order-arrow">
                        →
                    </div>

                @if($orderDetailRouteExists)
                    </a>
                @else
                    </div>
                @endif

            @empty

                <div class="dashboard-empty-state">

                    <div class="empty-state-icon">🛍️</div>

                    <h4>Belum Ada Pesanan</h4>

                    <p>
                        Pesanan baru dari pelanggan akan muncul di bagian ini.
                        Pastikan toko dan daftar menu sudah siap.
                    </p>

                    @if($productIndexRouteExists)
                        <a href="{{ route('merchant.products.index') }}">
                            Periksa Daftar Menu →
                        </a>
                    @endif

                </div>

            @endforelse

        </div>

    </div>

</section>

@if($productIndexRouteExists)
    <a href="{{ route('merchant.products.index') }}" class="mobile-manage-menu">
        <span class="mobile-manage-icon">♨</span>
        <span>Kelola Menu</span>
        <span class="mobile-manage-arrow">→</span>
    </a>
@endif


{{-- =========================================================
     PRODUCT PERFORMANCE
========================================================= --}}

<section class="dashboard-section dashboard-secondary-section">

    <div class="dashboard-section-heading">

        <div>
            <span class="section-eyebrow">PRODUCT PERFORMANCE</span>
            <h3>Performa dan Ketersediaan Menu</h3>
            <p>Pantau produk terlaris serta kondisi stok menu tokomu.</p>
        </div>

        @if($productIndexRouteExists)
            <a href="{{ route('merchant.products.index') }}" class="section-action">
                Kelola Daftar Menu
                <span>→</span>
            </a>
        @endif

    </div>


    <div class="dashboard-product-grid">

        {{-- TOP PRODUCTS --}}

        <div class="dashboard-content-card">

            <div class="dashboard-card-header">

                <div>
                    <h4>Produk Terlaris</h4>
                    <p>Produk dengan jumlah penjualan tertinggi.</p>
                </div>

                <span class="card-header-tag">TOP 5</span>

            </div>


            <div class="top-products-list">

                @forelse($topProductsCollection as $index => $product)

                    @php
                        $productName = $product->product_name ?? 'Produk';
                        $productImage = !empty($product->image)
                            ? Storage::url($product->image)
                            : null;

                        $soldCount = (int) ($product->total_sold ?? 0);
                        $totalProductRevenue = (float) ($product->total_revenue ?? 0);

                        $soldPercentage = min(
                            100,
                            round(($soldCount / $maximumSold) * 100)
                        );
                    @endphp

                    <div class="top-product-item">

                        <div class="product-ranking">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="top-product-image">

                            @if($productImage)
                                <img
                                    src="{{ $productImage }}"
                                    alt="{{ $productName }}"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <span class="product-image-fallback" style="display:none;">
                                    🍽️
                                </span>
                            @else
                                <span class="product-image-fallback">
                                    🍽️
                                </span>
                            @endif

                        </div>

                        <div class="top-product-info">

                            <strong>{{ $productName }}</strong>

                            <div class="product-sales-progress">
                                <span style="width: {{ $soldPercentage }}%;"></span>
                            </div>

                            <small>
                                Rp {{ number_format($totalProductRevenue, 0, ',', '.') }}
                                omzet
                            </small>

                        </div>

                        <div class="top-product-sold">
                            <strong>{{ number_format($soldCount, 0, ',', '.') }}</strong>
                            <span>Terjual</span>
                        </div>

                    </div>

                @empty

                    <div class="dashboard-empty-state compact-empty">

                        <div class="empty-state-icon">🍽️</div>

                        <h4>Belum Ada Produk Terlaris</h4>

                        <p>
                            Data produk terlaris akan tersedia setelah terdapat
                            pesanan yang berstatus selesai.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>


        {{-- STOCK SUMMARY --}}

        <div class="dashboard-content-card">

            <div class="dashboard-card-header">

                <div>
                    <h4>Ketersediaan Menu</h4>
                    <p>Ringkasan kondisi inventaris produk.</p>
                </div>

                <span class="inventory-icon">📦</span>

            </div>


            <div class="inventory-summary">

                <div class="inventory-total">
                    <div>
                        <span>Total Menu</span>
                        <strong>{{ number_format($totalProducts, 0, ',', '.') }}</strong>
                    </div>

                    <div class="inventory-total-icon">🍽️</div>
                </div>


                <div class="inventory-progress">

                    <div class="inventory-progress-heading">
                        <span>Menu tersedia</span>
                        <strong>{{ $productAvailability }}%</strong>
                    </div>

                    <div class="inventory-progress-track">
                        <span style="width: {{ $productAvailability }}%;"></span>
                    </div>

                </div>


                <div class="inventory-detail-row">

                    <div class="inventory-detail-label">
                        <span class="inventory-dot inventory-dot-green"></span>
                        <span>Menu tersedia</span>
                    </div>

                    <strong>{{ number_format($availableProducts, 0, ',', '.') }}</strong>

                </div>


                <div class="inventory-detail-row">

                    <div class="inventory-detail-label">
                        <span class="inventory-dot inventory-dot-red"></span>
                        <span>Stok habis</span>
                    </div>

                    <strong>{{ number_format($outOfStock, 0, ',', '.') }}</strong>

                </div>


                <div class="inventory-detail-row">

                    <div class="inventory-detail-label">
                        <span class="inventory-dot inventory-dot-gray"></span>
                        <span>Menu nonaktif</span>
                    </div>

                    <strong>{{ number_format($inactiveProducts, 0, ',', '.') }}</strong>

                </div>


                @if($productIndexRouteExists)
                    <a href="{{ route('merchant.products.index') }}"
                       class="inventory-manage-button">
                        Kelola Stok dan Menu
                        <span>→</span>
                    </a>
                @endif

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     QUICK ACTIONS
========================================================= --}}

<section class="dashboard-section dashboard-quick-section">

    <div class="dashboard-section-heading">

        <div>
            <span class="section-eyebrow">QUICK ACCESS</span>
            <h3>Akses Cepat</h3>
            <p>Kelola kebutuhan tokomu melalui pintasan berikut.</p>
        </div>

    </div>


    <div class="dashboard-quick-actions">

        @if($productCreateRouteExists)
            <a href="{{ route('merchant.products.create') }}"
               class="quick-action-card">

                <div class="quick-action-icon quick-blue">
                    <span>＋</span>
                </div>

                <div>
                    <strong>Tambah Menu</strong>
                    <small>Tambahkan produk baru ke toko.</small>
                </div>

                <span class="quick-action-arrow">→</span>

            </a>
        @endif


        @if($orderIndexRouteExists)
            <a href="{{ route('merchant.orders.index') }}"
               class="quick-action-card">

                <div class="quick-action-icon quick-orange">
                    <span>🛍️</span>
                </div>

                <div>
                    <strong>Kelola Pesanan</strong>
                    <small>
                        {{ number_format($totalOrderQueue, 0, ',', '.') }}
                        pesanan perlu dipantau.
                    </small>
                </div>

                <span class="quick-action-arrow">→</span>

            </a>
        @endif


        @if($reportRouteExists)
            <a href="{{ route('merchant.reports.index') }}"
               class="quick-action-card">

                <div class="quick-action-icon quick-purple">
                    <span>📊</span>
                </div>

                <div>
                    <strong>Lihat Laporan</strong>
                    <small>Pantau pendapatan dan transaksi.</small>
                </div>

                <span class="quick-action-arrow">→</span>

            </a>
        @endif


        @if($storeRouteExists)
            <a href="{{ route('merchant.store.edit') }}"
               class="quick-action-card">

                <div class="quick-action-icon quick-green">
                    <span>⚙</span>
                </div>

                <div>
                    <strong>Pengaturan Toko</strong>
                    <small>Perbarui informasi dan operasional toko.</small>
                </div>

                <span class="quick-action-arrow">→</span>

            </a>
        @endif

    </div>

</section>


{{-- =========================================================
     BOTTOM INFORMATION
========================================================= --}}

<section class="dashboard-footer-banner">

    <div class="footer-banner-icon">
        ✨
    </div>

    <div class="footer-banner-content">
        <strong>Terus kembangkan tokomu bersama MEALORA!</strong>
        <p>
            Pastikan informasi toko, harga, foto produk, dan ketersediaan menu
            selalu diperbarui agar pelanggan mendapatkan pengalaman terbaik.
        </p>
    </div>

</section>


@endsection


@push('styles')
<style>
/* =========================================================
   MEALORA MERCHANT DASHBOARD
   Royal Blue Dynamic 3D
========================================================= */

.dashboard-welcome {
    min-height: 190px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    padding: 28px 34px;
    margin-bottom: 22px;
    overflow: hidden;
    color: white;
    background: linear-gradient(115deg, #173B68 0%, #286EAE 58%, #398FE0 100%);
    border-radius: 19px;
    box-shadow: 0 12px 28px rgba(36,109,181,.16);
}

.welcome-main {
    position: relative;
    z-index: 2;
    max-width: 620px;
}

.welcome-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
    color: #CDE6FF;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.welcome-eyebrow-dot {
    width: 7px;
    height: 7px;
    background: #63E5B1;
    border-radius: 50%;
    box-shadow: 0 0 0 4px rgba(99,229,177,.15);
}

.welcome-main h2 {
    margin: 0 0 8px;
    color: white;
    font-size: 25px;
    font-weight: 850;
    letter-spacing: -.5px;
}

.welcome-main h2 span {
    font-size: 21px;
}

.welcome-main > p {
    max-width: 510px;
    margin: 0;
    color: rgba(255,255,255,.82);
    font-size: 11px;
    line-height: 1.7;
}

.welcome-date {
    width: fit-content;
    display: flex;
    align-items: center;
    gap: 7px;
    margin-top: 17px;
    padding: 7px 11px;
    color: white;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 8px;
    font-size: 10px;
    font-weight: 650;
}

.welcome-decoration {
    width: 230px;
    height: 170px;
    position: relative;
    flex-shrink: 0;
}

.welcome-decoration-circle {
    position: absolute;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 50%;
}

.circle-one {
    width: 180px;
    height: 180px;
    top: -5px;
    right: 0;
}

.circle-two {
    width: 130px;
    height: 130px;
    top: 20px;
    right: 25px;
    background: rgba(255,255,255,.06);
}

.welcome-decoration-icon {
    width: 95px;
    height: 95px;
    position: absolute;
    top: 35px;
    right: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, rgba(255,255,255,.24), rgba(255,255,255,.08));
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 27px;
    box-shadow: 0 12px 28px rgba(10,35,65,.15);
    font-size: 42px;
    transform: rotate(-8deg);
}

.decoration-spark {
    position: absolute;
    color: #D7EDFF;
    font-size: 25px;
}

.spark-one {
    top: 8px;
    right: 170px;
}

.spark-two {
    bottom: 5px;
    right: 15px;
}


/* STORE CARD */

.dashboard-store-card {
    min-width: 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;
    padding: 19px 22px;
    margin-bottom: 28px;
    background: white;
    border: 1px solid #E7EEF7;
    border-radius: 16px;
    box-shadow: 0 5px 18px rgba(28,66,112,.035);
}

.store-card-identity {
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
}

.dashboard-store-logo {
    width: 65px;
    height: 65px;
    flex-shrink: 0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #398FE0, #173B68);
    border: 3px solid #EAF4FF;
    border-radius: 15px;
}

.dashboard-store-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.store-logo-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    font-weight: 850;
}

.dashboard-store-info {
    min-width: 0;
}

.store-name-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
}

.store-name-row h3 {
    margin: 0;
    color: #173B68;
    font-size: 16px;
    font-weight: 850;
}

.store-verified-label,
.store-unverified-label {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 9px;
    font-weight: 800;
}

.store-verified-label {
    color: #138D63;
    background: #E8F8F0;
}

.store-unverified-label {
    color: #B87519;
    background: #FFF5E6;
}

.store-address {
    margin: 7px 0 0;
    color: #71849B;
    font-size: 10px;
}

.store-address span {
    margin-right: 3px;
}

.store-description {
    max-width: 550px;
    margin: 5px 0 0;
    overflow: hidden;
    color: #94A2B4;
    font-size: 10px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.store-card-right {
    display: flex;
    align-items: center;
    gap: 13px;
}

.store-open-status {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 10px 13px;
    border-radius: 10px;
}

.store-open {
    color: #138D63;
    background: #EAF9F2;
}

.store-closed {
    color: #B87519;
    background: #FFF5E6;
}

.store-open-indicator {
    width: 8px;
    height: 8px;
    flex-shrink: 0;
    background: currentColor;
    border-radius: 50%;
}

.store-open-status div {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.store-open-status strong {
    font-size: 10px;
    font-weight: 800;
}

.store-open-status small {
    font-size: 8px;
    opacity: .8;
}

.store-settings-link {
    min-height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 0 12px;
    color: #398FE0;
    background: #EDF6FF;
    border: 1px solid #DDEEFF;
    border-radius: 9px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
    text-decoration: none;
    transition: .2s;
}

.store-settings-link:hover {
    color: white;
    background: #398FE0;
}


/* SECTION */

.dashboard-section {
    margin-bottom: 29px;
}

.dashboard-section-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 15px;
}

.section-eyebrow {
    display: block;
    margin-bottom: 5px;
    color: #398FE0;
    font-size: 8px;
    font-weight: 850;
    letter-spacing: 1.25px;
}

.dashboard-section-heading h3 {
    margin: 0;
    color: #173B68;
    font-size: 16px;
    font-weight: 850;
}

.dashboard-section-heading p {
    margin: 5px 0 0;
    color: #8B9BAF;
    font-size: 10px;
}

.section-action {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #398FE0;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
}

.section-action:hover {
    color: #173B68;
}


/* STATISTICS GRID */

.dashboard-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
}


/* ORDER SUMMARY */

.dashboard-order-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 17px;
}

.order-overview-card {
    min-width: 0;
    position: relative;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 18px;
    overflow: hidden;
    background: white;
    border: 1px solid #E8EEF6;
    border-radius: 14px;
    box-shadow: 0 5px 17px rgba(28,66,112,.035);
    transition: .2s ease;
}

.order-overview-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 20px rgba(28,66,112,.08);
}

.order-overview-icon {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    font-size: 19px;
}

.order-icon-blue {
    color: #246DB5;
    background: #EAF4FF;
}

.order-icon-orange {
    color: #C17B1E;
    background: #FFF4E5;
}

.order-icon-green {
    color: #138D63;
    background: #E8F8F0;
}

.order-overview-content {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.order-overview-content > span {
    color: #8494A8;
    font-size: 10px;
    font-weight: 650;
}

.order-overview-content strong {
    color: #173B68;
    font-size: 23px;
    font-weight: 850;
    line-height: 1.2;
}

.order-overview-content small {
    color: #9AAABC;
    font-size: 9px;
}

.order-overview-arrow {
    position: absolute;
    top: 12px;
    right: 14px;
    color: #E9EFF6;
    font-size: 17px;
    font-weight: 850;
}


/* CONTENT CARDS */

.dashboard-content-card {
    min-width: 0;
    overflow: hidden;
    background: white;
    border: 1px solid #E8EEF6;
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(28,66,112,.035);
}

.dashboard-card-header {
    min-height: 68px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px 19px;
    border-bottom: 1px solid #EDF2F7;
}

.dashboard-card-header h4 {
    margin: 0;
    color: #294C70;
    font-size: 12px;
    font-weight: 850;
}

.dashboard-card-header p {
    margin: 5px 0 0;
    color: #94A2B4;
    font-size: 9px;
}

.card-header-link {
    color: #398FE0;
    font-size: 9px;
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
}

.card-header-link:hover {
    text-decoration: underline;
}

.card-header-tag {
    padding: 5px 9px;
    color: #398FE0;
    background: #EDF6FF;
    border-radius: 6px;
    font-size: 9px;
    font-weight: 850;
}


/* RECENT ORDERS */

.recent-orders-list {
    padding: 0 19px;
}

.recent-order-item {
    min-width: 0;
    min-height: 68px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #EEF2F7;
    text-decoration: none;
    transition: .2s;
}

.recent-order-item:last-child {
    border-bottom: 0;
}

a.recent-order-item:hover {
    background: #FAFCFF;
}

.recent-order-avatar {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #246DB5;
    background: #EAF4FF;
    border-radius: 11px;
    font-size: 13px;
    font-weight: 850;
}

.recent-order-customer {
    min-width: 0;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.recent-order-customer strong {
    overflow: hidden;
    color: #365775;
    font-size: 10px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.recent-order-customer > span {
    color: #96A4B5;
    font-size: 9px;
}

.order-separator {
    padding: 0 4px;
}

.recent-order-total {
    min-width: 110px;
    display: flex;
    flex-direction: column;
    gap: 5px;
    text-align: right;
}

.recent-order-total strong {
    color: #315372;
    font-size: 10px;
    font-weight: 800;
}

.recent-order-total small {
    color: #9AAABC;
    font-size: 8px;
}

.recent-order-status {
    min-width: 105px;
    display: flex;
    justify-content: flex-end;
}

.dashboard-status {
    width: fit-content;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 8px;
    font-weight: 800;
    white-space: nowrap;
}

.dashboard-status-dot {
    width: 6px;
    height: 6px;
    background: currentColor;
    border-radius: 50%;
}

.dashboard-status-warning {
    color: #B87519;
    background: #FFF5E6;
}

.dashboard-status-info {
    color: #1685B9;
    background: #EAF8FF;
}

.dashboard-status-primary {
    color: #246DB5;
    background: #EAF4FF;
}

.dashboard-status-purple {
    color: #7053BB;
    background: #F1EDFF;
}

.dashboard-status-success {
    color: #138D63;
    background: #E8F8F0;
}

.dashboard-status-danger {
    color: #CF4141;
    background: #FFF0F0;
}

.dashboard-status-neutral {
    color: #64748B;
    background: #F1F4F8;
}

.recent-order-arrow {
    color: #A5B4C5;
    font-size: 15px;
}

.dashboard-empty-state {
    min-height: 190px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 25px;
    text-align: center;
}

.empty-state-icon {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 11px;
    color: #398FE0;
    background: #EDF6FF;
    border-radius: 14px;
    font-size: 20px;
}

.dashboard-empty-state h4 {
    margin: 0;
    color: #365775;
    font-size: 12px;
    font-weight: 800;
}

.dashboard-empty-state p {
    max-width: 330px;
    margin: 7px 0 0;
    color: #94A2B4;
    font-size: 10px;
    line-height: 1.6;
}

.dashboard-empty-state a {
    margin-top: 12px;
    color: #398FE0;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
}

.compact-empty {
    min-height: 240px;
}


/* PRODUCT AND INVENTORY GRID */

.dashboard-product-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(270px, .85fr);
    gap: 17px;
}


/* TOP PRODUCTS */

.top-products-list {
    padding: 0 18px;
}

.top-product-item {
    min-width: 0;
    min-height: 73px;
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 11px 0;
    border-bottom: 1px solid #EEF2F7;
}

.top-product-item:last-child {
    border-bottom: 0;
}

.product-ranking {
    width: 24px;
    flex-shrink: 0;
    color: #A2B0C0;
    font-size: 10px;
    font-weight: 850;
}

.top-product-image {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #EDF6FF;
    border-radius: 10px;
}

.top-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-image-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.top-product-info {
    min-width: 0;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.top-product-info strong {
    overflow: hidden;
    color: #365775;
    font-size: 10px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.top-product-info small {
    color: #96A4B5;
    font-size: 8px;
}

.product-sales-progress {
    width: 100%;
    max-width: 180px;
    height: 4px;
    overflow: hidden;
    background: #EEF3F8;
    border-radius: 10px;
}

.product-sales-progress span {
    height: 100%;
    display: block;
    background: linear-gradient(90deg, #398FE0, #75B8F0);
    border-radius: 10px;
}

.top-product-sold {
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
}

.top-product-sold strong {
    color: #246DB5;
    font-size: 12px;
    font-weight: 850;
}

.top-product-sold span {
    color: #96A4B5;
    font-size: 8px;
}


/* INVENTORY */

.inventory-summary {
    padding: 17px 19px;
}

.inventory-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 16px;
    border-bottom: 1px solid #EEF2F7;
}

.inventory-total > div:first-child {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.inventory-total span {
    color: #8797AB;
    font-size: 10px;
}

.inventory-total strong {
    color: #173B68;
    font-size: 26px;
    font-weight: 850;
}

.inventory-total-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #398FE0;
    background: #EDF6FF;
    border-radius: 12px;
    font-size: 19px;
}

.inventory-progress {
    padding: 15px 0 13px;
}

.inventory-progress-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
    color: #71849B;
    font-size: 9px;
    font-weight: 650;
}

.inventory-progress-heading strong {
    color: #138D63;
    font-size: 10px;
}

.inventory-progress-track {
    height: 7px;
    overflow: hidden;
    background: #EAF0F6;
    border-radius: 20px;
}

.inventory-progress-track span {
    height: 100%;
    display: block;
    background: linear-gradient(90deg, #20B982, #68D7AB);
    border-radius: 20px;
}

.inventory-detail-row {
    min-height: 37px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    border-top: 1px solid #F0F3F7;
}

.inventory-detail-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #74879D;
    font-size: 10px;
}

.inventory-detail-row > strong {
    color: #365775;
    font-size: 11px;
    font-weight: 850;
}

.inventory-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
}

.inventory-dot-green {
    background: #20B982;
}

.inventory-dot-red {
    background: #EB6262;
}

.inventory-dot-gray {
    background: #A0ACB9;
}

.inventory-manage-button {
    min-height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 13px;
    color: #398FE0;
    background: #EDF6FF;
    border: 1px solid #DCEEFF;
    border-radius: 9px;
    font-size: 9px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s;
}

.inventory-manage-button:hover {
    color: white;
    background: #398FE0;
}


/* QUICK ACTION */

.dashboard-quick-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.quick-action-card {
    min-width: 0;
    min-height: 76px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 15px;
    background: white;
    border: 1px solid #E8EEF6;
    border-radius: 13px;
    box-shadow: 0 4px 13px rgba(28,66,112,.025);
    text-decoration: none;
    transition: .2s;
}

.quick-action-card:hover {
    transform: translateY(-3px);
    border-color: #D5E9FC;
    box-shadow: 0 9px 20px rgba(28,66,112,.07);
}

.quick-action-icon {
    width: 41px;
    height: 41px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    font-size: 18px;
    font-weight: 850;
}

.quick-blue {
    color: #246DB5;
    background: #EAF4FF;
}

.quick-orange {
    color: #C17B1E;
    background: #FFF4E5;
}

.quick-purple {
    color: #7053BB;
    background: #F1EDFF;
}

.quick-green {
    color: #138D63;
    background: #E8F8F0;
}

.quick-action-card > div:nth-child(2) {
    min-width: 0;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.quick-action-card strong {
    color: #365775;
    font-size: 10px;
    font-weight: 850;
}

.quick-action-card small {
    overflow: hidden;
    color: #96A4B5;
    font-size: 9px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.quick-action-arrow {
    color: #A1B2C5;
    font-size: 16px;
}


/* FOOTER BANNER */

.dashboard-footer-banner {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 17px 20px;
    margin-bottom: 10px;
    background: linear-gradient(100deg, #EDF6FF, #F8FBFF);
    border: 1px solid #DFEDFB;
    border-radius: 13px;
}

.footer-banner-icon {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border-radius: 11px;
    font-size: 18px;
}

.footer-banner-content strong {
    color: #315B82;
    font-size: 11px;
    font-weight: 850;
}

.footer-banner-content p {
    margin: 5px 0 0;
    color: #8298AE;
    font-size: 9px;
    line-height: 1.6;
}


/* RESPONSIVE DESKTOP WINDOWS */

@media (max-width: 1350px) {
    .dashboard-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dashboard-store-card {
        align-items: flex-start;
    }

    .store-card-right {
        flex-direction: column;
        align-items: flex-end;
    }
}

@media (max-width: 1150px) {
    .dashboard-product-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .dashboard-welcome {
        padding: 25px;
    }
}

@media (max-width: 1050px) {
    .dashboard-order-stats {
        grid-template-columns: 1fr;
    }

    .dashboard-store-card {
        flex-direction: column;
    }

    .store-card-right {
        width: 100%;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
    }
}


/* ACCESSIBILITY */

@media (prefers-reduced-motion: reduce) {
    .dashboard-welcome *,
    .dashboard-content-card *,
    .quick-action-card,
    .order-overview-card {
        transition: none !important;
        animation: none !important;
    }
}


/* =========================================================
   MOBILE DASHBOARD — mengikuti referensi aplikasi MEALORA
========================================================= */

.mobile-manage-menu {
    display: none;
}

@media (max-width: 768px) {
    .dashboard-welcome {
        min-height: auto;
        display: block;
        padding: 3px 4px 15px;
        margin: 0 0 13px;
        overflow: visible;
        color: #173B68;
        background: transparent;
        border-radius: 0;
        box-shadow: none;
    }

    .welcome-eyebrow,
    .welcome-date,
    .welcome-decoration {
        display: none !important;
    }

    .welcome-main h2 {
        margin: 0 0 3px;
        color: #FFFFFF;
        font-size: 20px;
        line-height: 1.2;
    }

    .welcome-main h2 span {
        font-size: 17px;
    }

    .welcome-main > p {
        color: rgba(255,255,255,.86);
        font-size: 10px;
        line-height: 1.45;
    }

    .dashboard-store-card {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 8px;
        padding: 8px;
        margin: 0 -1px 14px;
        border: 0;
        border-radius: 17px;
        background: rgba(255,255,255,.82);
        box-shadow: 0 7px 18px rgba(20,48,89,.08);
    }

    .store-card-identity {
        min-width: 0;
        gap: 9px;
    }

    .dashboard-store-logo {
        width: 76px;
        height: 60px;
        border: 0;
        border-radius: 12px;
    }

    .store-name-row {
        gap: 4px;
    }

    .store-name-row h3 {
        max-width: 145px;
        overflow: hidden;
        color: #142C52;
        font-size: 10px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .store-verified-label,
    .store-unverified-label {
        padding: 3px 5px;
        font-size: 7px;
    }

    .store-address {
        margin-top: 5px;
        overflow: hidden;
        color: #526985;
        font-size: 9px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .store-description {
        display: none;
    }

    .store-card-right {
        width: auto;
        flex: 0 0 auto;
        display: block;
    }

    .store-open-status {
        gap: 5px;
        padding: 7px 8px;
        border-radius: 8px;
    }

    .store-open-status strong {
        font-size: 8px;
    }

    .store-open-status small,
    .store-open-indicator {
        display: none;
    }

    .store-settings-link {
        display: none;
    }

    .dashboard-section {
        margin-bottom: 14px;
    }

    .dashboard-section-heading {
        align-items: center;
        margin-bottom: 9px;
    }

    .dashboard-section-heading > div > .section-eyebrow,
    .dashboard-section-heading > div > p,
    .dashboard-section-heading > .section-action {
        display: none;
    }

    .dashboard-section-heading h3 {
        color: #142C52;
        font-size: 12px;
    }

    .dashboard-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .dashboard-stats-grid > * {
        min-width: 0;
    }

    .dashboard-stats-grid > *:nth-child(n+3) {
        display: none !important;
    }

    .dashboard-order-stats {
        display: none !important;
    }

    .dashboard-content-card {
        border: 0;
        border-radius: 13px;
        box-shadow: none;
    }

    .dashboard-card-header {
        min-height: auto;
        padding: 0 0 10px;
        border-bottom: 0;
    }

    .dashboard-card-header h4 {
        color: #142C52;
        font-size: 11px;
    }

    .dashboard-card-header p {
        display: none;
    }

    .card-header-link {
        font-size: 9px;
    }

    .recent-orders-list {
        padding: 0;
    }

    .recent-order-item {
        min-height: 56px;
        gap: 8px;
        padding: 8px;
        margin-bottom: 7px;
        border: 0;
        border-radius: 10px;
        background: rgba(255,255,255,.83);
        box-shadow: 0 3px 10px rgba(20,48,89,.045);
    }

    .recent-order-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        font-size: 10px;
    }

    .recent-order-customer {
        gap: 3px;
    }

    .recent-order-customer strong {
        color: #172E50;
        font-size: 9px;
    }

    .recent-order-customer > span {
        font-size: 8px;
    }

    .recent-order-total {
        min-width: auto;
        gap: 3px;
    }

    .recent-order-total strong {
        color: #172E50;
        font-size: 8px;
    }

    .recent-order-total small,
    .recent-order-arrow {
        display: none;
    }

    .recent-order-status {
        min-width: 0;
    }

    .dashboard-status {
        padding: 4px 6px;
        font-size: 7px;
    }

    .dashboard-status-dot {
        width: 5px;
        height: 5px;
    }

    .dashboard-empty-state {
        min-height: 130px;
        padding: 16px;
        border-radius: 12px;
        background: rgba(255,255,255,.8);
    }

    .dashboard-empty-state p {
        font-size: 9px;
    }

    .mobile-manage-menu {
        min-height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 0 16px;
        margin: 14px 0 16px;
        border-radius: 13px;
        color: #FFFFFF;
        background: #19365F;
        box-shadow: 0 6px 15px rgba(20,48,89,.16);
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
    }

    .mobile-manage-icon {
        font-size: 16px;
    }

    .mobile-manage-arrow {
        margin-left: 2px;
        font-size: 14px;
    }

    .dashboard-secondary-section,
    .dashboard-quick-section,
    .dashboard-footer-banner {
        display: none !important;
    }
}

@media (prefers-reduced-motion: reduce) {
    .mobile-manage-menu,
    .recent-order-item {
        transition: none !important;
    }
}

</style>
@endpush
