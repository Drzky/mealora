
@extends('mealora.merchant.layouts.app')

@section('title', 'Pesanan')
@section('page-title', 'Pesanan')
@section('page-subtitle', 'Kelola dan pantau pesanan yang masuk ke toko MEALORA.')

@section('content')

@php
    $tab = $tab ?? request('tab', 'baru');

    $tab = in_array($tab, ['baru', 'diproses', 'riwayat'])
        ? $tab
        : 'baru';

    $counts = $counts ?? [
        'baru' => 0,
        'diproses' => 0,
        'riwayat' => 0,
    ];

    $statusLabels = [
        'pending' => 'Menunggu Konfirmasi',
        'processing' => 'Sedang Diproses',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    $statusClasses = [
        'pending' => 'order-status-pending',
        'processing' => 'order-status-processing',
        'completed' => 'order-status-completed',
        'rejected' => 'order-status-rejected',
        'cancelled' => 'order-status-cancelled',
    ];
@endphp

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <h2 class="page-title">Manajemen Pesanan</h2>
        <p class="page-description">
            Pantau pesanan pelanggan dan kelola proses pemesanan toko kamu.
        </p>
    </div>
</div>

{{-- FLASH MESSAGE --}}
@if (session('success'))
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        <i class="fa-solid fa-circle-exclamation"></i>
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <i class="fa-solid fa-circle-exclamation"></i>
        <div>
            <strong>Terjadi kesalahan.</strong>
            <ul style="margin: 6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- STATISTICS --}}
<div class="order-stat-grid">

    <div class="order-stat-card">
        <div class="order-stat-icon stat-icon-orange">
            <i class="fa-solid fa-bell"></i>
        </div>

        <div class="order-stat-info">
            <span>Pesanan Baru</span>
            <strong>{{ number_format($counts['baru'] ?? 0, 0, ',', '.') }}</strong>
            <small>Menunggu konfirmasi</small>
        </div>
    </div>

    <div class="order-stat-card">
        <div class="order-stat-icon stat-icon-blue">
            <i class="fa-solid fa-kitchen-set"></i>
        </div>

        <div class="order-stat-info">
            <span>Sedang Diproses</span>
            <strong>{{ number_format($counts['diproses'] ?? 0, 0, ',', '.') }}</strong>
            <small>Pesanan dalam pengerjaan</small>
        </div>
    </div>

    <div class="order-stat-card">
        <div class="order-stat-icon stat-icon-green">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>

        <div class="order-stat-info">
            <span>Riwayat Pesanan</span>
            <strong>{{ number_format($counts['riwayat'] ?? 0, 0, ',', '.') }}</strong>
            <small>Selesai dan dibatalkan</small>
        </div>
    </div>

</div>

{{-- ORDER SECTION --}}
<section class="merchant-card order-main-card">

    <div class="merchant-card-header order-section-header">
        <div>
            <h3>Daftar Pesanan</h3>
            <p>Periksa detail pesanan yang diterima toko kamu.</p>
        </div>

        <div class="order-total-count">
            <i class="fa-solid fa-receipt"></i>
            {{ $orders->total() }} Pesanan
        </div>
    </div>

    {{-- FILTER TABS --}}
    <div class="order-tabs-wrapper">
        <nav class="order-tabs" aria-label="Filter status pesanan">

            <a
                href="{{ route('merchant.orders.index', ['tab' => 'baru']) }}"
                class="order-tab {{ $tab === 'baru' ? 'active' : '' }}"
            >
                <i class="fa-solid fa-bell"></i>
                <span>Pesanan Baru</span>
                <span class="order-tab-count">
                    {{ $counts['baru'] ?? 0 }}
                </span>
            </a>

            <a
                href="{{ route('merchant.orders.index', ['tab' => 'diproses']) }}"
                class="order-tab {{ $tab === 'diproses' ? 'active' : '' }}"
            >
                <i class="fa-solid fa-kitchen-set"></i>
                <span>Diproses</span>
                <span class="order-tab-count">
                    {{ $counts['diproses'] ?? 0 }}
                </span>
            </a>

            <a
                href="{{ route('merchant.orders.index', ['tab' => 'riwayat']) }}"
                class="order-tab {{ $tab === 'riwayat' ? 'active' : '' }}"
            >
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Riwayat</span>
                <span class="order-tab-count">
                    {{ $counts['riwayat'] ?? 0 }}
                </span>
            </a>

        </nav>
    </div>

    {{-- ORDER LIST --}}
    <div class="order-list">

        @forelse ($orders as $order)

            @php
                $status = $order->status ?? 'pending';

                $statusClass = $statusClasses[$status] ?? 'order-status-default';

                $statusLabel = $statusLabels[$status] ?? ucfirst($status);

                $customerName = $order->recipient_name
                    ?? $order->user?->name
                    ?? 'Pelanggan';

                $customerPhone = $order->recipient_phone
                    ?? $order->user?->phone
                    ?? 'Nomor telepon tidak tersedia';

                $orderNumber = $order->order_number ?? $order->id;

                $orderTotal = $order->total_amount ?? 0;
            @endphp

            <article class="order-card">

                {{-- ORDER TOP --}}
                <div class="order-card-header">

                    <div class="order-identity">
                        <div class="order-receipt-icon">
                            <i class="fa-solid fa-receipt"></i>
                        </div>

                        <div>
                            <strong class="order-number">
                                #{{ $orderNumber }}
                            </strong>

                            <span class="order-date">
                                <i class="fa-regular fa-calendar"></i>

                                {{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <span class="order-status {{ $statusClass }}">
                        <span class="status-dot"></span>
                        {{ $statusLabel }}
                    </span>

                </div>

                {{-- CUSTOMER --}}
                <div class="order-customer">

                    <div class="customer-avatar">
                        {{ strtoupper(substr($customerName, 0, 1)) }}
                    </div>

                    <div class="customer-details">
                        <strong>{{ $customerName }}</strong>

                        <span>
                            <i class="fa-solid fa-phone"></i>
                            {{ $customerPhone }}
                        </span>
                    </div>

                </div>

                {{-- ORDER ITEMS --}}
                <div class="order-items-section">

                    <div class="order-items-heading">
                        <span>Rincian Produk</span>
                        <span>
                            {{ $order->items->count() }} Jenis Produk
                        </span>
                    </div>

                    <div class="order-items">

                        @forelse ($order->items as $item)

                            @php
                                $product = $item->product;

                                $productName = $item->product_name
                                    ?? $product?->name
                                    ?? 'Produk';

                                $imagePath = $product?->image;

                                $imageUrl = null;

                                if ($imagePath) {
                                    if (
                                        str_starts_with($imagePath, 'http://') ||
                                        str_starts_with($imagePath, 'https://')
                                    ) {
                                        $imageUrl = $imagePath;
                                    } elseif (str_starts_with($imagePath, 'images/')) {
                                        $imageUrl = asset($imagePath);
                                    } else {
                                        $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath);
                                    }
                                }

                                $quantity = (int) ($item->quantity ?? 0);
                                $price = (float) ($item->price ?? 0);

                                $subtotal = $item->subtotal
                                    ?? ($price * $quantity);
                            @endphp

                            <div class="order-item">

                                <div class="order-item-image">

                                    @if ($imageUrl)
                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $productName }}"
                                            loading="lazy"
                                        >
                                    @else
                                        <i class="fa-solid fa-utensils"></i>
                                    @endif

                                </div>

                                <div class="order-item-info">
                                    <strong>{{ $productName }}</strong>

                                    <span>
                                        {{ $quantity }} ×
                                        Rp {{ number_format($price, 0, ',', '.') }}
                                    </span>
                                </div>

                                <strong class="order-item-subtotal">
                                    Rp {{ number_format((float) $subtotal, 0, ',', '.') }}
                                </strong>

                            </div>

                        @empty

                            <div class="order-no-items">
                                <i class="fa-solid fa-circle-info"></i>
                                Detail item pesanan tidak tersedia.
                            </div>

                        @endforelse

                    </div>

                </div>

                {{-- ORDER TOTAL --}}
                <div class="order-card-total">
                    <div>
                        <span>Total Pesanan</span>
                        <small>Jumlah pembayaran pesanan</small>
                    </div>

                    <strong>
                        Rp {{ number_format((float) $orderTotal, 0, ',', '.') }}
                    </strong>
                </div>

                {{-- ORDER ACTION --}}
                <div class="order-card-actions">

                    <a
                        href="{{ route('merchant.orders.show', $order->id) }}"
                        class="btn btn-primary order-detail-button"
                    >
                        Lihat Detail Pesanan
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>

        @empty

            <div class="order-empty-state">

                <div class="order-empty-icon">
                    @if ($tab === 'baru')
                        <i class="fa-solid fa-bell-slash"></i>
                    @elseif ($tab === 'diproses')
                        <i class="fa-solid fa-kitchen-set"></i>
                    @else
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    @endif
                </div>

                @if ($tab === 'baru')

                    <h3>Belum Ada Pesanan Baru</h3>

                    <p>
                        Pesanan pelanggan yang masuk ke toko kamu akan muncul di sini.
                    </p>

                @elseif ($tab === 'diproses')

                    <h3>Belum Ada Pesanan Diproses</h3>

                    <p>
                        Pesanan yang sedang disiapkan akan ditampilkan pada halaman ini.
                    </p>

                @else

                    <h3>Belum Ada Riwayat Pesanan</h3>

                    <p>
                        Pesanan yang selesai, ditolak, atau dibatalkan akan muncul di sini.
                    </p>

                @endif

                <a
                    href="{{ route('merchant.dashboard') }}"
                    class="btn btn-secondary"
                >
                    <i class="fa-solid fa-house"></i>
                    Kembali ke Dashboard
                </a>

            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    @if ($orders->hasPages())
        <div class="order-pagination">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    @endif

</section>

@endsection

@push('styles')
<style>
    /* STATISTICS */

    .order-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 23px;
    }

    .order-stat-card {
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

    .order-stat-icon {
        width: 49px;
        height: 49px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 14px;
        font-size: 19px;
    }

    .stat-icon-orange {
        color: #D99429;
        background: #FFF4DF;
    }

    .stat-icon-blue {
        color: var(--primary);
        background: var(--primary-light);
    }

    .stat-icon-green {
        color: var(--success);
        background: rgba(34, 197, 94, .12);
    }

    .order-stat-info span {
        display: block;
        margin-bottom: 5px;
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .order-stat-info strong {
        display: block;
        color: var(--navy);
        font-size: 25px;
        font-weight: 900;
    }

    .order-stat-info small {
        display: block;
        margin-top: 4px;
        color: var(--text-muted);
        font-size: 10px;
    }

    /* MAIN SECTION */

    .order-main-card {
        overflow: hidden;
        margin-bottom: 30px;
    }

    .order-section-header {
        padding: 22px 24px;
        border-bottom: 1px solid var(--border);
    }

    .order-section-header h3 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
    }

    .order-section-header p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
    }

    .order-total-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border-radius: 20px;
        color: var(--primary-dark);
        background: var(--primary-light);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* TABS */

    .order-tabs-wrapper {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border);
    }

    .order-tabs {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 5px;
        border-radius: 12px;
        background: var(--background);
    }

    .order-tab {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        padding: 9px 16px;
        border-radius: 9px;
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
        white-space: nowrap;
    }

    .order-tab:hover {
        color: var(--primary-dark);
        background: var(--surface);
    }

    .order-tab.active {
        color: #fff;
        background: var(--primary);
        box-shadow: 0 3px 10px rgba(57, 143, 224, .2);
    }

    .order-tab-count {
        min-width: 22px;
        padding: 3px 6px;
        border-radius: 20px;
        color: #647C96;
        background: #E3ECF6;
        text-align: center;
        font-size: 9px;
        font-weight: 800;
    }

    .order-tab.active .order-tab-count {
        color: #fff;
        background: rgba(255,255,255,.23);
    }

    /* ORDER LIST */

    .order-list {
        display: grid;
        gap: 16px;
        padding: 23px;
    }

    .order-card {
        min-width: 0;
        padding: 19px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: var(--surface);
        transition: border-color .2s, box-shadow .2s;
    }

    .order-card:hover {
        border-color: #BDDDFB;
        box-shadow: 0 5px 17px rgba(35, 91, 150, .06);
    }

    .order-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--border);
    }

    .order-identity {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .order-receipt-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 12px;
        color: var(--primary);
        background: var(--primary-light);
        font-size: 16px;
    }

    .order-number {
        display: block;
        margin-bottom: 6px;
        color: var(--navy);
        font-size: 13px;
        font-weight: 900;
        overflow-wrap: anywhere;
    }

    .order-date {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--text-muted);
        font-size: 10px;
    }

    /* STATUS */

    .order-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .order-status-pending {
        color: #A66B13;
        background: #FFF3D9;
    }

    .order-status-processing {
        color: #2369AE;
        background: #E4F2FF;
    }

    .order-status-completed {
        color: #247A49;
        background: #E5F8EC;
    }

    .order-status-rejected,
    .order-status-cancelled {
        color: #A42E2E;
        background: #FFE8E8;
    }

    .order-status-default {
        color: #64748B;
        background: #EEF2F7;
    }

    /* CUSTOMER */

    .order-customer {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 15px 0;
    }

    .customer-avatar {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 50%;
        color: var(--primary-dark);
        background: var(--primary-light);
        font-size: 14px;
        font-weight: 900;
    }

    .customer-details strong {
        display: block;
        margin-bottom: 5px;
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
    }

    .customer-details span {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--text-muted);
        font-size: 10px;
    }

    /* ORDER ITEMS */

    .order-items-section {
        padding: 14px 0;
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
    }

    .order-items-heading {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
        color: var(--text-muted);
        font-size: 10px;
        font-weight: 700;
    }

    .order-items {
        display: grid;
        gap: 13px;
    }

    .order-item {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .order-item-image {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 11px;
        color: var(--primary);
        background: var(--primary-light);
        font-size: 18px;
    }

    .order-item-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .order-item-info {
        flex: 1;
        min-width: 0;
    }

    .order-item-info strong {
        display: block;
        margin-bottom: 6px;
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .order-item-info span {
        color: var(--text-muted);
        font-size: 10px;
    }

    .order-item-subtotal {
        color: var(--primary-dark);
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .order-no-items {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-muted);
        font-size: 11px;
    }

    /* TOTAL */

    .order-card-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 17px 0;
    }

    .order-card-total span {
        display: block;
        margin-bottom: 5px;
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
    }

    .order-card-total small {
        display: block;
        color: var(--text-muted);
        font-size: 10px;
    }

    .order-card-total > strong {
        color: var(--primary-dark);
        font-size: 19px;
        font-weight: 900;
        white-space: nowrap;
    }

    .order-card-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 13px;
        border-top: 1px solid var(--border);
    }

    .order-detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-width: 190px;
    }

    /* EMPTY STATE */

    .order-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 65px 20px;
        text-align: center;
    }

    .order-empty-icon {
        width: 75px;
        height: 75px;
        display: grid;
        place-items: center;
        margin-bottom: 19px;
        border-radius: 22px;
        color: var(--primary);
        background: var(--primary-light);
        font-size: 29px;
    }

    .order-empty-state h3 {
        margin: 0 0 8px;
        color: var(--navy);
        font-size: 17px;
        font-weight: 800;
    }

    .order-empty-state p {
        max-width: 430px;
        margin: 0 0 20px;
        color: var(--text-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    /* PAGINATION */

    .order-pagination {
        display: flex;
        justify-content: center;
        padding: 0 22px 24px;
    }

    .order-pagination svg {
        width: 18px;
        height: 18px;
    }

    @media (max-width: 1100px) {
        .order-stat-grid {
            gap: 12px;
        }

        .order-stat-card {
            padding: 16px;
        }

        .order-tabs-wrapper {
            overflow-x: auto;
        }

        .order-tabs {
            min-width: 540px;
        }
    }

    @media (max-width: 700px) {
        .order-stat-grid {
            grid-template-columns: 1fr;
        }

        .order-stat-card {
            min-height: 95px;
        }

        .order-section-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .order-tabs-wrapper {
            padding: 14px;
        }

        .order-tabs {
            min-width: 0;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .order-tab {
            flex-direction: column;
            gap: 5px;
            padding: 9px 5px;
            font-size: 9px;
            white-space: normal;
            text-align: center;
        }

        .order-list {
            padding: 14px;
        }

        .order-card {
            padding: 14px;
        }

        .order-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .order-item-image {
            width: 49px;
            height: 49px;
        }

        .order-item-subtotal {
            font-size: 10px;
        }

        .order-detail-button {
            width: 100%;
        }
    }
</style>
@endpush
