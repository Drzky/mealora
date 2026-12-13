
@extends('mealora.customer.layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')

@php
    $orders = $orders ?? collect();

    $formatRupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');

    $statusConfig = [
        'pending' => [
            'label' => 'Menunggu Konfirmasi',
            'class' => 'status-pending',
            'icon' => 'fa-clock'
        ],
        'confirmed' => [
            'label' => 'Pesanan Dikonfirmasi',
            'class' => 'status-confirmed',
            'icon' => 'fa-check-circle'
        ],
        'preparing' => [
            'label' => 'Sedang Disiapkan',
            'class' => 'status-preparing',
            'icon' => 'fa-utensils'
        ],
        'ready' => [
            'label' => 'Siap Diambil',
            'class' => 'status-ready',
            'icon' => 'fa-box'
        ],
        'picked_up' => [
            'label' => 'Dalam Pengiriman',
            'class' => 'status-shipping',
            'icon' => 'fa-motorcycle'
        ],
        'delivered' => [
            'label' => 'Pesanan Selesai',
            'class' => 'status-delivered',
            'icon' => 'fa-check-circle'
        ],
        'completed' => [
            'label' => 'Pesanan Selesai',
            'class' => 'status-delivered',
            'icon' => 'fa-check-circle'
        ],
        'cancelled' => [
            'label' => 'Pesanan Dibatalkan',
            'class' => 'status-cancelled',
            'icon' => 'fa-times-circle'
        ],
    ];
@endphp

<style>
    .orders-page {
        max-width: 1250px;
        margin: 0 auto;
        padding-bottom: 40px;
    }

    .orders-heading {
        margin-bottom: 25px;
    }

    .orders-heading h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 27px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 5px;
    }

    .orders-heading p {
        font-size: 14px;
        color: #8490A5;
        margin: 0;
    }

    .orders-tabs {
        display: flex;
        gap: 9px;
        overflow-x: auto;
        padding-bottom: 13px;
        margin-bottom: 12px;
    }

    .orders-tab {
        border: 1px solid #E6EAF2;
        background: #fff;
        color: #8490A5;
        border-radius: 9px;
        padding: 10px 16px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
    }

    .orders-tab:hover,
    .orders-tab.active {
        background: #2455D6;
        border-color: #2455D6;
        color: #fff;
    }

    .orders-search {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border: 1px solid #E7EBF3;
        border-radius: 11px;
        padding: 0 14px;
        margin-bottom: 20px;
        max-width: 440px;
    }

    .orders-search i {
        color: #9AA5B7;
    }

    .orders-search input {
        width: 100%;
        border: 0;
        outline: none;
        padding: 13px 0;
        font-size: 13px;
        color: #202B45;
    }

    .orders-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .order-card {
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 5px 22px rgba(28, 45, 85, .035);
        transition: .2s;
    }

    .order-card:hover {
        border-color: #D7E1FA;
        box-shadow: 0 8px 25px rgba(36, 85, 214, .06);
    }

    .order-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding-bottom: 16px;
        border-bottom: 1px solid #F0F2F7;
    }

    .order-number {
        font-size: 13px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 5px;
    }

    .order-date {
        font-size: 11px;
        color: #8490A5;
    }

    .order-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-pending {
        background: #FFF5E7;
        color: #D68A18;
    }

    .status-confirmed {
        background: #EEF3FF;
        color: #2455D6;
    }

    .status-preparing {
        background: #F2EDFF;
        color: #7950C9;
    }

    .status-ready {
        background: #EAF8F1;
        color: #168A55;
    }

    .status-shipping {
        background: #EAF4FF;
        color: #2775C9;
    }

    .status-delivered {
        background: #E8F8EF;
        color: #169653;
    }

    .status-cancelled {
        background: #FFF0F0;
        color: #D94A55;
    }

    .order-content {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 17px 0;
    }

    .order-image {
        width: 78px;
        height: 78px;
        border-radius: 12px;
        background: #F1F4F9;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        color: #AAB4C5;
        font-size: 24px;
    }

    .order-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .order-info {
        flex: 1;
        min-width: 0;
    }

    .order-merchant {
        font-size: 11px;
        color: #8490A5;
        margin-bottom: 5px;
    }

    .order-product-name {
        color: #202B45;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .order-product-detail {
        color: #8490A5;
        font-size: 11px;
    }

    .order-product-price {
        text-align: right;
        color: #202B45;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .order-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border-top: 1px solid #F0F2F7;
        padding-top: 16px;
    }

    .order-total-label {
        color: #8490A5;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .order-total {
        color: #2455D6;
        font-size: 17px;
        font-weight: 900;
    }

    .order-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .order-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 14px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        border: 1px solid #E5EAF4;
        color: #52617C;
        background: #fff;
        transition: .2s;
    }

    .order-button:hover {
        border-color: #2455D6;
        color: #2455D6;
    }

    .order-button.primary {
        background: #2455D6;
        border-color: #2455D6;
        color: #fff;
    }

    .order-button.primary:hover {
        background: #173EA9;
        color: #fff;
    }

    .order-button.success {
        color: #168A55;
        background: #EAF8F1;
        border-color: #D7F0E2;
    }

    .orders-empty {
        text-align: center;
        padding: 65px 20px;
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 17px;
    }

    .orders-empty-icon {
        width: 95px;
        height: 95px;
        border-radius: 50%;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 37px;
        margin: 0 auto 20px;
    }

    .orders-empty h3 {
        font-size: 18px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 8px;
    }

    .orders-empty p {
        color: #8490A5;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .orders-empty a {
        display: inline-block;
        background: #2455D6;
        color: #fff;
        border-radius: 9px;
        padding: 12px 20px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
    }

    .orders-pagination {
        margin-top: 22px;
    }

    @media(max-width: 650px) {
        .orders-heading h1 {
            font-size: 22px;
        }

        .order-card {
            padding: 15px;
        }

        .order-top {
            flex-direction: column;
            gap: 10px;
        }

        .order-content {
            gap: 11px;
        }

        .order-image {
            width: 65px;
            height: 65px;
        }

        .order-product-name {
            font-size: 12px;
        }

        .order-product-price {
            font-size: 11px;
        }

        .order-bottom {
            align-items: flex-start;
            flex-direction: column;
        }

        .order-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .order-button {
            flex: 1;
        }
    }
</style>

<div class="orders-page">

    <div class="orders-heading">
        <h1>Riwayat Pesanan</h1>
        <p>Pantau dan kelola semua pesanan makananmu di MEALORA.</p>
    </div>

    <div class="orders-tabs">
        <a href="{{ url('/my-orders') }}"
           class="orders-tab {{ !request('status') ? 'active' : '' }}">
            Semua Pesanan
        </a>

        <a href="{{ url('/my-orders?status=pending') }}"
           class="orders-tab {{ request('status') === 'pending' ? 'active' : '' }}">
            Menunggu
        </a>

        <a href="{{ url('/my-orders?status=preparing') }}"
           class="orders-tab {{ request('status') === 'preparing' ? 'active' : '' }}">
            Diproses
        </a>

        <a href="{{ url('/my-orders?status=picked_up') }}"
           class="orders-tab {{ request('status') === 'picked_up' ? 'active' : '' }}">
            Dikirim
        </a>

        <a href="{{ url('/my-orders?status=delivered') }}"
           class="orders-tab {{ request('status') === 'delivered' ? 'active' : '' }}">
            Selesai
        </a>

        <a href="{{ url('/my-orders?status=cancelled') }}"
           class="orders-tab {{ request('status') === 'cancelled' ? 'active' : '' }}">
            Dibatalkan
        </a>
    </div>

    <form action="{{ url('/my-orders') }}" method="GET" class="orders-search">
        <i class="fas fa-search"></i>
        <input
            type="text"
            name="search"
            placeholder="Cari nomor pesanan atau nama merchant..."
            value="{{ request('search') }}"
        >
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
    </form>

    @if($orders->isNotEmpty())

        <div class="orders-list">

            @foreach($orders as $order)

                @php
                    $status = strtolower($order->status ?? 'pending');

                    $statusData = $statusConfig[$status] ?? [
                        'label' => ucfirst(str_replace('_', ' ', $status)),
                        'class' => 'status-pending',
                        'icon' => 'fa-info-circle'
                    ];

                    $firstItem = $order->orderItems->first();

                    $productName = $firstItem
                        ? $firstItem->product_name
                        : 'Pesanan MEALORA';

                    $productImage = $firstItem && $firstItem->product
                        ? $firstItem->product->image
                        : null;

                    $itemCount = $order->orderItems->sum('quantity');

                    $merchantName = $order->merchant->store_name
                        ?? $order->merchant->name
                        ?? 'Merchant MEALORA';
                @endphp

                <article class="order-card">

                    <div class="order-top">

                        <div>
                            <div class="order-number">
                                <i class="fas fa-receipt" style="color:#2455D6;margin-right:5px;"></i>
                                {{ $order->order_number }}
                            </div>

                            <div class="order-date">
                                <i class="far fa-calendar-alt"></i>
                                {{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }}
                            </div>
                        </div>

                        <div class="order-status {{ $statusData['class'] }}">
                            <i class="fas {{ $statusData['icon'] }}"></i>
                            {{ $statusData['label'] }}
                        </div>

                    </div>

                    <div class="order-content">

                        <div class="order-image">
                            @if($productImage)
                                <img src="{{ asset('storage/' . $productImage) }}" alt="{{ $productName }}">
                            @else
                                <i class="fas fa-utensils"></i>
                            @endif
                        </div>

                        <div class="order-info">

                            <div class="order-merchant">
                                <i class="fas fa-store"></i>
                                {{ $merchantName }}
                            </div>

                            <div class="order-product-name">
                                {{ $productName }}
                            </div>

                            <div class="order-product-detail">
                                {{ $itemCount }} item
                                @if($order->orderItems->count() > 1)
                                    · dan {{ $order->orderItems->count() - 1 }} produk lainnya
                                @endif
                            </div>

                        </div>

                        <div class="order-product-price">
                            {{ $formatRupiah($order->total_amount) }}
                        </div>

                    </div>

                    <div class="order-bottom">

                        <div>
                            <div class="order-total-label">Total Pembayaran</div>
                            <div class="order-total">
                                {{ $formatRupiah($order->total_amount) }}
                            </div>
                        </div>

                        <div class="order-actions">

                            <a href="{{ url('/my-orders/' . $order->id) }}"
                               class="order-button">
                                <i class="fas fa-eye"></i>
                                Detail
                            </a>

                            @if(in_array($status, ['pending', 'confirmed', 'preparing', 'ready', 'picked_up']))
                                <a href="{{ url('/my-orders/' . $order->id . '/tracking') }}"
                                   class="order-button primary">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Lacak Pesanan
                                </a>
                            @endif

                            @if(in_array($status, ['delivered', 'completed']))
                                <a href="{{ url('/my-orders/' . $order->id) }}"
                                   class="order-button success">
                                    <i class="fas fa-check"></i>
                                    Pesanan Selesai
                                </a>
                            @endif

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        @if(method_exists($orders, 'links'))
            <div class="orders-pagination">
                {{ $orders->withQueryString()->links() }}
            </div>
        @endif

    @else

        <div class="orders-empty">

            <div class="orders-empty-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <h3>Belum Ada Pesanan</h3>

            <p>
                Kamu belum memiliki riwayat pesanan.
                Yuk, pesan makanan favoritmu sekarang!
            </p>

            <a href="{{ url('/products') }}">
                <i class="fas fa-utensils"></i>
                Mulai Pesan Makanan
            </a>

        </div>

    @endif

</div>

@endsection
