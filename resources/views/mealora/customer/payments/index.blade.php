
@extends('mealora.customer.layouts.app')

@section('title', 'Pembayaran')

@section('content')

@php
    $payments = $payments ?? collect();

    $formatRupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');

    $paymentStatus = [
        'pending' => [
            'label' => 'Menunggu Pembayaran',
            'class' => 'payment-pending',
            'icon' => 'fa-clock',
        ],
        'paid' => [
            'label' => 'Pembayaran Berhasil',
            'class' => 'payment-paid',
            'icon' => 'fa-check-circle',
        ],
        'failed' => [
            'label' => 'Pembayaran Gagal',
            'class' => 'payment-failed',
            'icon' => 'fa-times-circle',
        ],
        'expired' => [
            'label' => 'Pembayaran Kedaluwarsa',
            'class' => 'payment-expired',
            'icon' => 'fa-hourglass-end',
        ],
        'cancelled' => [
            'label' => 'Pembayaran Dibatalkan',
            'class' => 'payment-cancelled',
            'icon' => 'fa-ban',
        ],
    ];
@endphp

<style>
    .payments-page {
        max-width: 1250px;
        margin: 0 auto;
        padding-bottom: 45px;
    }

    .payments-heading {
        margin-bottom: 25px;
    }

    .payments-heading h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 27px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 5px;
    }

    .payments-heading p {
        color: #8490A5;
        font-size: 14px;
        margin: 0;
    }

    .payment-overview {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 25px;
    }

    .overview-card {
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 15px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 13px;
        box-shadow: 0 5px 22px rgba(28, 45, 85, .035);
    }

    .overview-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .overview-icon.blue {
        background: #EEF3FF;
        color: #2455D6;
    }

    .overview-icon.green {
        background: #EAF8F1;
        color: #169653;
    }

    .overview-icon.orange {
        background: #FFF5E7;
        color: #D68A18;
    }

    .overview-info span {
        display: block;
        color: #8490A5;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .overview-info strong {
        display: block;
        color: #202B45;
        font-size: 18px;
        font-weight: 900;
    }

    .payment-filter {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .payment-tabs {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 4px;
    }

    .payment-tab {
        display: inline-block;
        white-space: nowrap;
        padding: 9px 14px;
        border: 1px solid #E6EAF2;
        border-radius: 9px;
        background: #fff;
        color: #8490A5;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .payment-tab.active,
    .payment-tab:hover {
        background: #2455D6;
        color: #fff;
        border-color: #2455D6;
    }

    .payment-search {
        display: flex;
        align-items: center;
        gap: 9px;
        border: 1px solid #E6EAF2;
        background: #fff;
        border-radius: 10px;
        padding: 0 12px;
        min-width: 240px;
    }

    .payment-search i {
        color: #9AA5B7;
        font-size: 13px;
    }

    .payment-search input {
        width: 100%;
        border: 0;
        outline: none;
        padding: 11px 0;
        font-size: 12px;
        color: #202B45;
    }

    .payments-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .payment-card {
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 5px 22px rgba(28, 45, 85, .035);
    }

    .payment-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 13px;
        padding-bottom: 15px;
        border-bottom: 1px solid #F0F2F7;
    }

    .payment-number {
        color: #202B45;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 5px;
        word-break: break-all;
    }

    .payment-date {
        color: #8490A5;
        font-size: 11px;
    }

    .payment-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 20px;
        padding: 7px 11px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-pending {
        background: #FFF5E7;
        color: #D68A18;
    }

    .payment-paid {
        background: #E8F8EF;
        color: #169653;
    }

    .payment-failed,
    .payment-cancelled {
        background: #FFF0F0;
        color: #D94A55;
    }

    .payment-expired {
        background: #F0F2F7;
        color: #758197;
    }

    .payment-card-content {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 17px 0;
    }

    .payment-method-icon {
        width: 54px;
        height: 54px;
        border-radius: 13px;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .payment-method-info {
        flex: 1;
        min-width: 0;
    }

    .payment-method-info strong {
        display: block;
        color: #202B45;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .payment-method-info span {
        display: block;
        color: #8490A5;
        font-size: 11px;
    }

    .payment-amount {
        text-align: right;
    }

    .payment-amount span {
        display: block;
        color: #8490A5;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .payment-amount strong {
        color: #2455D6;
        font-size: 17px;
        font-weight: 900;
        white-space: nowrap;
    }

    .payment-card-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-top: 1px solid #F0F2F7;
        padding-top: 15px;
    }

    .payment-order-reference {
        color: #8490A5;
        font-size: 11px;
    }

    .payment-order-reference strong {
        color: #202B45;
    }

    .payment-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .payment-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        border: 1px solid #E5EAF4;
        border-radius: 9px;
        padding: 9px 13px;
        color: #52617C;
        background: #fff;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .payment-button:hover {
        color: #2455D6;
        border-color: #2455D6;
    }

    .payment-button.primary {
        background: #2455D6;
        color: #fff;
        border-color: #2455D6;
    }

    .payment-button.primary:hover {
        background: #173EA9;
        color: #fff;
    }

    .payment-button.success {
        background: #EAF8F1;
        color: #169653;
        border-color: #D7F0E2;
    }

    .payment-empty {
        text-align: center;
        padding: 65px 20px;
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 17px;
    }

    .payment-empty-icon {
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

    .payment-empty h3 {
        color: #202B45;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .payment-empty p {
        color: #8490A5;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .payment-empty a {
        display: inline-block;
        background: #2455D6;
        color: #fff;
        border-radius: 9px;
        padding: 12px 20px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
    }

    .payments-pagination {
        margin-top: 22px;
    }

    @media(max-width: 850px) {
        .payment-overview {
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }

    @media(max-width: 600px) {
        .payments-heading h1 {
            font-size: 22px;
        }

        .payment-filter {
            align-items: stretch;
        }

        .payment-search {
            width: 100%;
            min-width: 0;
        }

        .payment-card {
            padding: 15px;
        }

        .payment-card-top {
            flex-direction: column;
        }

        .payment-card-content {
            flex-wrap: wrap;
        }

        .payment-amount {
            width: 100%;
            text-align: left;
        }

        .payment-card-bottom {
            align-items: flex-start;
            flex-direction: column;
        }

        .payment-actions {
            width: 100%;
        }

        .payment-button {
            flex: 1;
        }
    }
</style>

<div class="payments-page">

    <div class="payments-heading">
        <h1>Pembayaran</h1>
        <p>Kelola dan pantau seluruh transaksi pembayaran pesananmu.</p>
    </div>

    @php
        $totalTransactions = $payments->count();
        $successfulTransactions = $payments->where('status', 'paid')->count();
        $pendingTransactions = $payments->where('status', 'pending')->count();
    @endphp

    <div class="payment-overview">

        <div class="overview-card">
            <div class="overview-icon blue">
                <i class="fas fa-receipt"></i>
            </div>

            <div class="overview-info">
                <span>Total Transaksi</span>
                <strong>{{ $totalTransactions }}</strong>
            </div>
        </div>

        <div class="overview-card">
            <div class="overview-icon green">
                <i class="fas fa-check-circle"></i>
            </div>

            <div class="overview-info">
                <span>Pembayaran Berhasil</span>
                <strong>{{ $successfulTransactions }}</strong>
            </div>
        </div>

        <div class="overview-card">
            <div class="overview-icon orange">
                <i class="fas fa-clock"></i>
            </div>

            <div class="overview-info">
                <span>Menunggu Pembayaran</span>
                <strong>{{ $pendingTransactions }}</strong>
            </div>
        </div>

    </div>

    <div class="payment-filter">

        <div class="payment-tabs">

            <a href="{{ url('/payments') }}"
               class="payment-tab {{ !request('status') ? 'active' : '' }}">
                Semua
            </a>

            <a href="{{ url('/payments?status=pending') }}"
               class="payment-tab {{ request('status') === 'pending' ? 'active' : '' }}">
                Menunggu
            </a>

            <a href="{{ url('/payments?status=paid') }}"
               class="payment-tab {{ request('status') === 'paid' ? 'active' : '' }}">
                Berhasil
            </a>

            <a href="{{ url('/payments?status=failed') }}"
               class="payment-tab {{ request('status') === 'failed' ? 'active' : '' }}">
                Gagal
            </a>

            <a href="{{ url('/payments?status=expired') }}"
               class="payment-tab {{ request('status') === 'expired' ? 'active' : '' }}">
                Kedaluwarsa
            </a>

        </div>

        <form action="{{ url('/payments') }}" method="GET" class="payment-search">
            <i class="fas fa-search"></i>

            <input
                type="text"
                name="search"
                placeholder="Cari nomor pembayaran..."
                value="{{ request('search') }}"
            >

            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
        </form>

    </div>

    @if($payments->isNotEmpty())

        <div class="payments-list">

            @foreach($payments as $payment)

                @php
                    $status = strtolower($payment->status ?? 'pending');

                    $statusData = $paymentStatus[$status] ?? [
                        'label' => ucfirst(str_replace('_', ' ', $status)),
                        'class' => 'payment-pending',
                        'icon' => 'fa-info-circle',
                    ];

                    $method = strtolower($payment->payment_method ?? '');

                    $methodIcons = [
                        'cash' => 'fa-money-bill-wave',
                        'cod' => 'fa-money-bill-wave',
                        'bank_transfer' => 'fa-university',
                        'transfer' => 'fa-university',
                        'e_wallet' => 'fa-mobile-alt',
                        'ewallet' => 'fa-mobile-alt',
                    ];

                    $methodLabels = [
                        'cash' => 'Cash on Delivery',
                        'cod' => 'Cash on Delivery',
                        'bank_transfer' => 'Transfer Bank',
                        'transfer' => 'Transfer Bank',
                        'e_wallet' => 'E-Wallet',
                        'ewallet' => 'E-Wallet',
                    ];

                    $methodIcon = $methodIcons[$method] ?? 'fa-credit-card';
                    $methodLabel = $methodLabels[$method] ?? ucfirst(str_replace('_', ' ', $method));
                @endphp

                <article class="payment-card">

                    <div class="payment-card-top">

                        <div>
                            <div class="payment-number">
                                <i class="fas fa-file-invoice-dollar"
                                   style="color:#2455D6;margin-right:5px;"></i>
                                {{ $payment->payment_number }}
                            </div>

                            <div class="payment-date">
                                <i class="far fa-calendar-alt"></i>
                                {{ $payment->created_at ? $payment->created_at->format('d M Y, H:i') : '-' }}
                            </div>
                        </div>

                        <span class="payment-status {{ $statusData['class'] }}">
                            <i class="fas {{ $statusData['icon'] }}"></i>
                            {{ $statusData['label'] }}
                        </span>

                    </div>

                    <div class="payment-card-content">

                        <div class="payment-method-icon">
                            <i class="fas {{ $methodIcon }}"></i>
                        </div>

                        <div class="payment-method-info">
                            <strong>{{ $methodLabel }}</strong>
                            <span>
                                {{ $payment->gateway_name ?: 'Pembayaran MEALORA' }}
                            </span>
                        </div>

                        <div class="payment-amount">
                            <span>Total Pembayaran</span>
                            <strong>{{ $formatRupiah($payment->amount) }}</strong>
                        </div>

                    </div>

                    <div class="payment-card-bottom">

                        <div class="payment-order-reference">
                            Nomor Pesanan:
                            <strong>{{ $payment->order->order_number ?? '-' }}</strong>
                        </div>

                        <div class="payment-actions">

                            @if($payment->order)
                                <a href="{{ url('/my-orders/' . $payment->order->id) }}"
                                   class="payment-button">
                                    <i class="fas fa-eye"></i>
                                    Detail Pesanan
                                </a>
                            @endif

                            @if($status === 'pending' && $payment->payment_url)
                                <a href="{{ $payment->payment_url }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="payment-button primary">
                                    <i class="fas fa-credit-card"></i>
                                    Bayar Sekarang
                                </a>
                            @elseif($status === 'paid')
                                <span class="payment-button success">
                                    <i class="fas fa-check"></i>
                                    Lunas
                                </span>
                            @elseif(in_array($status, ['failed', 'expired', 'cancelled']))
                                <span class="payment-button">
                                    <i class="fas fa-info-circle"></i>
                                    Perlu Tindakan
                                </span>
                            @endif

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        @if(method_exists($payments, 'links'))
            <div class="payments-pagination">
                {{ $payments->withQueryString()->links() }}
            </div>
        @endif

    @else

        <div class="payment-empty">

            <div class="payment-empty-icon">
                <i class="fas fa-wallet"></i>
            </div>

            <h3>Belum Ada Transaksi</h3>

            <p>
                Riwayat pembayaranmu masih kosong.
                Transaksi akan muncul setelah kamu melakukan pemesanan.
            </p>

            <a href="{{ url('/products') }}">
                <i class="fas fa-utensils"></i>
                Cari Makanan
            </a>

        </div>

    @endif

</div>

@endsection
