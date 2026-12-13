
@extends('mealora.customer.layouts.app')

@section('title', 'Detail Pesanan')

@section('content')

@php
    $formatRupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');

    $statusConfig = [
        'pending' => [
            'label' => 'Menunggu Konfirmasi',
            'description' => 'Pesanan berhasil dibuat dan sedang menunggu konfirmasi merchant.',
            'class' => 'status-pending',
            'icon' => 'fa-clock',
        ],
        'confirmed' => [
            'label' => 'Pesanan Dikonfirmasi',
            'description' => 'Merchant telah menerima pesananmu.',
            'class' => 'status-confirmed',
            'icon' => 'fa-check-circle',
        ],
        'preparing' => [
            'label' => 'Sedang Disiapkan',
            'description' => 'Merchant sedang menyiapkan makanan pesananmu.',
            'class' => 'status-preparing',
            'icon' => 'fa-utensils',
        ],
        'ready' => [
            'label' => 'Siap Diambil',
            'description' => 'Pesanan sudah siap dan menunggu driver.',
            'class' => 'status-ready',
            'icon' => 'fa-box',
        ],
        'picked_up' => [
            'label' => 'Dalam Pengiriman',
            'description' => 'Driver sedang mengantarkan pesananmu.',
            'class' => 'status-shipping',
            'icon' => 'fa-motorcycle',
        ],
        'delivered' => [
            'label' => 'Pesanan Selesai',
            'description' => 'Pesanan telah sampai di alamat tujuan.',
            'class' => 'status-delivered',
            'icon' => 'fa-check-circle',
        ],
        'completed' => [
            'label' => 'Pesanan Selesai',
            'description' => 'Transaksi pesanan telah selesai.',
            'class' => 'status-delivered',
            'icon' => 'fa-check-circle',
        ],
        'cancelled' => [
            'label' => 'Pesanan Dibatalkan',
            'description' => 'Pesanan ini telah dibatalkan.',
            'class' => 'status-cancelled',
            'icon' => 'fa-times-circle',
        ],
        'rejected' => [
            'label' => 'Pesanan Ditolak',
            'description' => 'Merchant tidak dapat menerima pesanan ini.',
            'class' => 'status-rejected',
            'icon' => 'fa-ban',
        ],
    ];

    $status = strtolower($order->status ?? 'pending');

    $currentStatus = $statusConfig[$status] ?? [
        'label' => ucfirst(str_replace('_', ' ', $status)),
        'description' => 'Status pesanan sedang diperbarui.',
        'class' => 'status-pending',
        'icon' => 'fa-info-circle',
    ];

    $timeline = [
        [
            'key' => 'pending',
            'title' => 'Pesanan Dibuat',
            'description' => 'Pesanan berhasil diterima oleh sistem MEALORA.',
            'icon' => 'fa-receipt',
        ],
        [
            'key' => 'confirmed',
            'title' => 'Pesanan Dikonfirmasi',
            'description' => 'Merchant menerima dan mengonfirmasi pesanan.',
            'icon' => 'fa-store',
        ],
        [
            'key' => 'preparing',
            'title' => 'Pesanan Disiapkan',
            'description' => 'Makanan sedang disiapkan oleh merchant.',
            'icon' => 'fa-utensils',
        ],
        [
            'key' => 'picked_up',
            'title' => 'Pesanan Diantar',
            'description' => 'Driver mengambil dan mengantarkan pesanan.',
            'icon' => 'fa-motorcycle',
        ],
        [
            'key' => 'delivered',
            'title' => 'Pesanan Diterima',
            'description' => 'Pesanan telah sampai kepada pelanggan.',
            'icon' => 'fa-check-circle',
        ],
    ];

    $statusOrder = [
        'pending' => 0,
        'confirmed' => 1,
        'preparing' => 2,
        'ready' => 2,
        'picked_up' => 3,
        'delivered' => 4,
        'completed' => 4,
    ];

    $currentStep = $statusOrder[$status] ?? -1;

    $merchant = $order->merchant ?? null;
    $items = $order->items ?? collect();
    $payment = $order->payments->sortByDesc('created_at')->first() ?? null;
@endphp

<style>
    .order-detail-page {
        max-width: 1250px;
        margin: 0 auto;
        padding-bottom: 45px;
    }

    .detail-heading {
        margin-bottom: 23px;
    }

    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #2455D6;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .detail-heading h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 26px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 5px;
    }

    .detail-heading p {
        color: #8490A5;
        font-size: 13px;
        margin: 0;
    }

    .detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 22px;
        align-items: start;
    }

    .detail-left {
        display: flex;
        flex-direction: column;
        gap: 19px;
    }

    .detail-card,
    .detail-summary {
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 17px;
        padding: 22px;
        box-shadow: 0 5px 22px rgba(28, 45, 85, .035);
    }

    .detail-card-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 20px;
    }

    .detail-card-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .detail-card-heading h3 {
        color: #202B45;
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .detail-card-heading p {
        color: #8490A5;
        font-size: 11px;
        margin: 0;
    }

    .order-status-banner {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 19px;
        border-radius: 13px;
        margin-bottom: 20px;
    }

    .order-status-banner.status-pending {
        background: #FFF8EB;
        color: #D68A18;
    }

    .order-status-banner.status-confirmed {
        background: #EEF3FF;
        color: #2455D6;
    }

    .order-status-banner.status-preparing {
        background: #F3EEFF;
        color: #7950C9;
    }

    .order-status-banner.status-ready {
        background: #EAF8F1;
        color: #168A55;
    }

    .order-status-banner.status-shipping {
        background: #EAF4FF;
        color: #2775C9;
    }

    .order-status-banner.status-delivered {
        background: #E8F8EF;
        color: #169653;
    }

    .order-status-banner.status-cancelled {
        background: #FFF0F0;
        color: #D94A55;
    }

    .order-status-banner.status-rejected {
        background: #FFF0F0;
        color: #D94A55;
    }

    .status-banner-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: rgba(255,255,255,.75);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .status-banner-info strong {
        display: block;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .status-banner-info span {
        font-size: 11px;
        line-height: 1.6;
    }

    .order-number-box {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        padding: 13px 14px;
        background: #F7F9FD;
        border-radius: 10px;
    }

    .order-number-box span {
        color: #8490A5;
        font-size: 11px;
    }

    .order-number-box strong {
        color: #202B45;
        font-size: 12px;
        font-weight: 800;
        word-break: break-all;
    }

    .order-date-info {
        margin-top: 13px;
        color: #8490A5;
        font-size: 11px;
    }

    .timeline {
        position: relative;
        padding-left: 8px;
    }

    .timeline-item {
        display: flex;
        gap: 14px;
        position: relative;
        padding-bottom: 25px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-marker {
        position: relative;
        width: 29px;
        height: 29px;
        border-radius: 50%;
        background: #F0F2F7;
        color: #A5AEC0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        z-index: 1;
        font-size: 11px;
    }

    .timeline-item:not(:last-child) .timeline-marker:after {
        content: '';
        position: absolute;
        top: 29px;
        left: 13px;
        width: 2px;
        height: 25px;
        background: #E5EAF3;
    }

    .timeline-item.done .timeline-marker {
        background: #E7F7EF;
        color: #169653;
    }

    .timeline-item.done:not(:last-child) .timeline-marker:after {
        background: #45B980;
    }

    .timeline-item.current .timeline-marker {
        background: #2455D6;
        color: #fff;
        box-shadow: 0 0 0 5px #EAF0FF;
    }

    .timeline-info {
        padding-top: 3px;
    }

    .timeline-info strong {
        display: block;
        color: #202B45;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .timeline-info span {
        color: #8490A5;
        font-size: 11px;
        line-height: 1.5;
    }

    .timeline-item:not(.done):not(.current) .timeline-info strong {
        color: #9AA5B7;
    }

    .merchant-detail {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .merchant-avatar {
        width: 58px;
        height: 58px;
        border-radius: 13px;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .merchant-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .merchant-info {
        flex: 1;
        min-width: 0;
    }

    .merchant-info strong {
        display: block;
        font-size: 14px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 5px;
    }

    .merchant-info span {
        display: block;
        color: #8490A5;
        font-size: 11px;
    }

    .merchant-link {
        color: #2455D6;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
    }

    .detail-product {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 14px 0;
        border-bottom: 1px solid #F0F2F7;
    }

    .detail-product:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .detail-product-image {
        width: 67px;
        height: 67px;
        background: #F1F4F9;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #AAB4C5;
        overflow: hidden;
        flex-shrink: 0;
    }

    .detail-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-product-info {
        flex: 1;
        min-width: 0;
    }

    .detail-product-info strong {
        display: block;
        font-size: 13px;
        color: #202B45;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .detail-product-info span {
        color: #8490A5;
        font-size: 11px;
    }

    .detail-product-price {
        font-size: 12px;
        font-weight: 800;
        color: #202B45;
        white-space: nowrap;
    }

    .information-row {
        display: flex;
        gap: 12px;
        margin-bottom: 17px;
    }

    .information-row:last-child {
        margin-bottom: 0;
    }

    .information-row i {
        color: #2455D6;
        font-size: 15px;
        width: 19px;
        margin-top: 2px;
    }

    .information-row strong {
        display: block;
        color: #202B45;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .information-row span {
        display: block;
        color: #8490A5;
        font-size: 11px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .detail-summary {
        position: sticky;
        top: 105px;
    }

    .detail-summary h3 {
        font-size: 16px;
        font-weight: 800;
        color: #202B45;
        margin: 0 0 20px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 15px;
        color: #8490A5;
        font-size: 12px;
    }

    .summary-row strong {
        color: #202B45;
        font-weight: 700;
        text-align: right;
    }

    .summary-divider {
        border-top: 1px dashed #E1E6F0;
        margin: 17px 0;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        align-items: center;
        margin-bottom: 20px;
    }

    .summary-total span {
        font-size: 13px;
        color: #202B45;
        font-weight: 800;
    }

    .summary-total strong {
        font-size: 19px;
        color: #2455D6;
        font-weight: 900;
        text-align: right;
    }

    .detail-action {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 13px;
        background: #2455D6;
        color: #fff;
        text-decoration: none;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        transition: .2s;
        margin-bottom: 10px;
    }

    .detail-action:hover {
        background: #173EA9;
        color: #fff;
    }

    .detail-action.secondary {
        color: #2455D6;
        background: #EEF3FF;
    }

    .detail-action.secondary:hover {
        background: #E0E9FF;
    }

    .payment-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        background: #FFF5E7;
        color: #D68A18;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .payment-status.paid {
        background: #E8F8EF;
        color: #169653;
    }

    .payment-status.failed {
        background: #FFF0F0;
        color: #D94A55;
    }

    .cancelled-notice {
        background: #FFF0F0;
        color: #D94A55;
        padding: 13px;
        border-radius: 10px;
        font-size: 11px;
        line-height: 1.6;
        margin-top: 15px;
    }

    @media(max-width: 950px) {
        .detail-layout {
            grid-template-columns: 1fr;
        }

        .detail-summary {
            position: static;
        }
    }

    @media(max-width: 600px) {
        .detail-heading h1 {
            font-size: 22px;
        }

        .detail-card,
        .detail-summary {
            padding: 17px;
        }

        .order-status-banner {
            padding: 14px;
        }

        .detail-product-image {
            width: 58px;
            height: 58px;
        }

        .detail-product-info strong {
            font-size: 12px;
        }

        .detail-product-price {
            font-size: 11px;
        }

        .merchant-link {
            font-size: 10px;
        }
    }
</style>

<div class="order-detail-page">

    <div class="detail-heading">

        <a href="{{ url('/my-orders') }}" class="detail-back">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Riwayat Pesanan
        </a>

        <h1>Detail Pesanan</h1>

        <p>Informasi lengkap mengenai pesanan makananmu di MEALORA.</p>

    </div>

    <div class="detail-layout">

        <div class="detail-left">

            {{-- STATUS PESANAN --}}
            <section class="detail-card">

                <div class="order-status-banner {{ $currentStatus['class'] }}">

                    <div class="status-banner-icon">
                        <i class="fas {{ $currentStatus['icon'] }}"></i>
                    </div>

                    <div class="status-banner-info">
                        <strong>{{ $currentStatus['label'] }}</strong>
                        <span>{{ $currentStatus['description'] }}</span>
                    </div>

                </div>

                <div class="order-number-box">
                    <span>Nomor Pesanan</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <div class="order-date-info">
                    <i class="far fa-calendar-alt"></i>
                    Dibuat pada:
                    {{ $order->created_at ? $order->created_at->format('d F Y, H:i') : '-' }}
                </div>

                @if($status === 'cancelled')
                    <div class="cancelled-notice">
                        <i class="fas fa-info-circle"></i>
                        Pesanan ini telah dibatalkan. Silakan hubungi layanan bantuan MEALORA jika membutuhkan informasi lebih lanjut.
                    </div>
                @elseif($status === 'rejected')
                    <div class="cancelled-notice">
                        <i class="fas fa-info-circle"></i>
                        Pesanan ditolak oleh merchant dan tidak akan diproses lebih lanjut. Silakan hubungi layanan bantuan MEALORA jika membutuhkan informasi lebih lanjut.
                    </div>
                @endif

            </section>

            {{-- PROGRESS PESANAN --}}
            @if(!in_array($status, ['cancelled', 'rejected'], true))

                <section class="detail-card">

                    <div class="detail-card-heading">
                        <div class="detail-card-icon">
                            <i class="fas fa-route"></i>
                        </div>

                        <div>
                            <h3>Perjalanan Pesanan</h3>
                            <p>Pantau tahapan pesananmu sampai diterima.</p>
                        </div>
                    </div>

                    <div class="timeline">

                        @foreach($timeline as $index => $step)

                            @php
                                $done = $currentStep >= $index;
                                $current = $currentStep === $index;
                            @endphp

                            <div class="timeline-item {{ $done ? 'done' : '' }} {{ $current ? 'current' : '' }}">

                                <div class="timeline-marker">
                                    <i class="fas {{ $done && !$current ? 'fa-check' : $step['icon'] }}"></i>
                                </div>

                                <div class="timeline-info">
                                    <strong>{{ $step['title'] }}</strong>
                                    <span>{{ $step['description'] }}</span>
                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>

            @endif

            {{-- INFORMASI MERCHANT --}}
            <section class="detail-card">

                <div class="detail-card-heading">
                    <div class="detail-card-icon">
                        <i class="fas fa-store"></i>
                    </div>

                    <div>
                        <h3>Informasi Merchant</h3>
                        <p>Merchant yang menyiapkan pesananmu.</p>
                    </div>
                </div>

                <div class="merchant-detail">

                    <div class="merchant-avatar">
                        @if($merchant && ($merchant->logo ?? null))
                            <img src="{{ asset('storage/' . $merchant->logo) }}" alt="Logo Merchant">
                        @else
                            <i class="fas fa-store"></i>
                        @endif
                    </div>

                    <div class="merchant-info">
                        <strong>
                            {{ $merchant->store_name ?? $merchant->name ?? 'Merchant MEALORA' }}
                        </strong>

                        <span>
                            {{ $merchant->address ?? $merchant->store_address ?? 'Informasi alamat merchant belum tersedia.' }}
                        </span>
                    </div>

                    @if($merchant)
                        <a href="{{ url('/merchants/' . ($merchant->slug ?? $merchant->id)) }}"
                           class="merchant-link">
                            Lihat Merchant
                        </a>
                    @endif

                </div>

            </section>

            {{-- PRODUK YANG DIPESAN --}}
            <section class="detail-card">

                <div class="detail-card-heading">
                    <div class="detail-card-icon">
                        <i class="fas fa-utensils"></i>
                    </div>

                    <div>
                        <h3>Produk Pesanan</h3>
                        <p>Daftar makanan yang kamu pesan.</p>
                    </div>
                </div>

                @forelse($items as $item)

                    @php
                        $product = $item->product ?? null;
                        $productImage = $product->image ?? null;
                    @endphp

                    <div class="detail-product">

                        <div class="detail-product-image">
                            @if($productImage)
                                <img src="{{ asset('storage/' . $productImage) }}"
                                     alt="{{ $item->product_name }}">
                            @else
                                <i class="fas fa-utensils"></i>
                            @endif
                        </div>

                        <div class="detail-product-info">
                            <strong>{{ $item->product_name }}</strong>

                            <span>
                                {{ $item->quantity }} × {{ $formatRupiah($item->price) }}
                            </span>
                        </div>

                        <div class="detail-product-price">
                            {{ $formatRupiah($item->subtotal) }}
                        </div>

                    </div>

                @empty

                    <p style="font-size:12px;color:#8490A5;">
                        Detail produk belum tersedia.
                    </p>

                @endforelse

            </section>

            {{-- ALAMAT PENERIMA --}}
            <section class="detail-card">

                <div class="detail-card-heading">
                    <div class="detail-card-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <div>
                        <h3>Informasi Pengiriman</h3>
                        <p>Alamat tujuan pesanan.</p>
                    </div>
                </div>

                <div class="information-row">
                    <i class="fas fa-user"></i>

                    <div>
                        <strong>Nama Penerima</strong>
                        <span>{{ $order->recipient_name }}</span>
                    </div>
                </div>

                <div class="information-row">
                    <i class="fas fa-phone-alt"></i>

                    <div>
                        <strong>Nomor Telepon</strong>
                        <span>{{ $order->recipient_phone }}</span>
                    </div>
                </div>

                <div class="information-row">
                    <i class="fas fa-map-marked-alt"></i>

                    <div>
                        <strong>Alamat Lengkap</strong>
                        <span>{{ $order->shipping_address }}</span>
                    </div>
                </div>

                @if($order->customer_note)
                    <div class="information-row">
                        <i class="fas fa-comment-alt"></i>

                        <div>
                            <strong>Catatan Pesanan</strong>
                            <span>{{ $order->customer_note }}</span>
                        </div>
                    </div>
                @endif

            </section>

            {{-- INFORMASI PEMBAYARAN --}}
            <section class="detail-card">

                <div class="detail-card-heading">
                    <div class="detail-card-icon">
                        <i class="fas fa-wallet"></i>
                    </div>

                    <div>
                        <h3>Informasi Pembayaran</h3>
                        <p>Status dan metode pembayaran pesanan.</p>
                    </div>
                </div>

                @if($payment)

                    <div class="information-row">
                        <i class="fas fa-receipt"></i>

                        <div>
                            <strong>Nomor Pembayaran</strong>
                            <span>{{ $payment->payment_number }}</span>
                        </div>
                    </div>

                    <div class="information-row">
                        <i class="fas fa-credit-card"></i>

                        <div>
                            <strong>Metode Pembayaran</strong>
                            <span>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                        </div>
                    </div>

                    <div class="information-row">
                        <i class="fas fa-money-bill-wave"></i>

                        <div>
                            <strong>Jumlah Pembayaran</strong>
                            <span>{{ $formatRupiah($payment->amount) }}</span>
                        </div>
                    </div>

                    @php
                        $paymentStatus = strtolower($payment->status ?? 'pending');
                    @endphp

                    <div class="information-row">
                        <i class="fas fa-info-circle"></i>

                        <div>
                            <strong>Status Pembayaran</strong>

                            <span>
                                <span class="payment-status {{ $paymentStatus === 'paid' ? 'paid' : (in_array($paymentStatus, ['failed', 'cancelled', 'expired']) ? 'failed' : '') }}">
                                    {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                                </span>
                            </span>
                        </div>
                    </div>

                @else

                    <div class="information-row">
                        <i class="fas fa-info-circle"></i>

                        <div>
                            <strong>Status Pembayaran</strong>
                            <span>Informasi pembayaran belum tersedia.</span>
                        </div>
                    </div>

                @endif

            </section>

        </div>

        {{-- RINGKASAN PEMBAYARAN --}}
        <aside class="detail-summary">

            <h3>Rincian Pembayaran</h3>

            <div class="summary-row">
                <span>Subtotal Produk</span>
                <strong>{{ $formatRupiah($order->subtotal) }}</strong>
            </div>

            <div class="summary-row">
                <span>Ongkos Kirim</span>
                <strong>{{ $formatRupiah($order->shipping_fee) }}</strong>
            </div>

            <div class="summary-row">
                <span>Diskon</span>
                <strong style="color:#169653;">
                    -{{ $formatRupiah($order->discount_amount) }}
                </strong>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-total">
                <span>Total Pembayaran</span>
                <strong>{{ $formatRupiah($order->total_amount) }}</strong>
            </div>

            @if(in_array($status, ['pending', 'confirmed', 'preparing', 'ready', 'picked_up']))
                <a href="{{ url('/my-orders/' . $order->id . '/tracking') }}"
                   class="detail-action">
                    <i class="fas fa-map-marker-alt"></i>
                    Lacak Pesanan
                </a>
            @endif

            @if($status === 'delivered' || $status === 'completed')
                <div class="detail-action" style="background:#E8F8EF;color:#169653;">
                    <i class="fas fa-check-circle"></i>
                    Pesanan Telah Selesai
                </div>
            @endif

            @if($status === 'pending')
                <p style="font-size:10px;color:#8490A5;line-height:1.6;margin:12px 0 0;">
                    Pesanan sedang menunggu konfirmasi dari merchant.
                </p>
            @endif

            <a href="{{ url('/my-orders') }}" class="detail-action secondary">
                <i class="fas fa-list"></i>
                Kembali ke Riwayat
            </a>

        </aside>

    </div>

</div>

@endsection
