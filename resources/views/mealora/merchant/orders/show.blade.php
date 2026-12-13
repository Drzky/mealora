
@extends('mealora.merchant.layouts.app')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', 'Lihat informasi lengkap pesanan dan transaksi pelanggan.')

@section('content')

@php
    $statusLabels = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Pesanan Diterima',
        'preparing' => 'Sedang Disiapkan',
        'ready' => 'Siap Diambil Driver',
        'picked_up' => 'Sedang Diantar',
        'delivered' => 'Telah Diterima Customer',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    $paymentLabels = [
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Sudah Dibayar',
        'failed' => 'Pembayaran Gagal',
        'expired' => 'Kedaluwarsa',
        'refunded' => 'Dana Dikembalikan',
    ];

    $status = $order->status ?? 'pending';
    $payments = $order->payments ?? collect();
    $items = $order->items ?? collect();

    $recipientName = $order->recipient_name
        ?? $order->user->name
        ?? 'Tidak tersedia';

    $recipientPhone = $order->recipient_phone
        ?? $order->user->phone
        ?? 'Tidak tersedia';

    $shippingAddress = $order->shipping_address
        ?? 'Tidak tersedia';

    $subtotal = $order->subtotal ?? $items->sum(function ($item) {
        return $item->subtotal ?? (($item->quantity ?? 0) * ($item->price ?? 0));
    });

    $shippingFee = $order->shipping_fee ?? 0;
    $discount = $order->discount_amount ?? 0;
    $total = $order->total_amount ?? ($subtotal + $shippingFee - $discount);
@endphp

{{-- HEADER DETAIL --}}
<div class="page-header order-detail-header">
    <div>
        <h2 class="page-title">Detail Pesanan</h2>
        <p class="page-description">
            Periksa informasi pelanggan, produk, dan pembayaran pesanan.
        </p>
    </div>

    <div class="page-actions">
        <a href="{{ route('merchant.orders.index') }}" class="btn btn-outline">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Pesanan
        </a>
    </div>
</div>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        <i class="fa-solid fa-circle-exclamation"></i>
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <i class="fa-solid fa-circle-exclamation"></i>
        {{ $errors->first() }}
    </div>
@endif

{{-- RINGKASAN PESANAN --}}
<div class="merchant-card order-summary-card">
    <div class="order-summary-main">
        <div class="order-icon">
            <i class="fa-solid fa-receipt"></i>
        </div>

        <div class="order-summary-info">
            <span class="summary-label">Nomor Pesanan</span>
            <h3>#{{ $order->order_number ?? $order->id }}</h3>

            <p>
                <i class="fa-regular fa-calendar"></i>
                {{ $order->created_at
                    ? $order->created_at->translatedFormat('d F Y, H:i')
                    : 'Tanggal tidak tersedia' }}
            </p>
        </div>
    </div>

    <div class="order-summary-status">
        <span class="summary-label">Status Pesanan</span>

        <x-mealora.merchant.status-badge :status="$status" />

        <span class="status-description">
            {{ $statusLabels[$status] ?? ucfirst($status) }}
        </span>
    </div>
</div>

{{-- AKSI PENGELOLAAN PESANAN --}}
<section class="merchant-card order-action-card">
    <div class="merchant-card-header">
        <div>
            <h3>
                <i class="fa-solid fa-clipboard-check"></i>
                Tindakan Pesanan
            </h3>
            <p>Kelola proses pesanan pelanggan.</p>
        </div>
    </div>

    @if($status === 'pending')

        <div class="order-action-message">
            Pesanan baru menunggu konfirmasi dari toko.
        </div>

        <div class="order-action-buttons">

            <form
                action="{{ route('merchant.orders.status.update', $order->id) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <input type="hidden" name="status" value="confirmed">

                <button type="submit" class="btn-order-action btn-accept">
                    <i class="fa-solid fa-check"></i>
                    Terima Pesanan
                </button>
            </form>

            <form
                action="{{ route('merchant.orders.status.update', $order->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin menolak pesanan ini?')"
            >
                @csrf
                @method('PATCH')

                <input type="hidden" name="status" value="rejected">

                <button type="submit" class="btn-order-action btn-reject">
                    <i class="fa-solid fa-xmark"></i>
                    Tolak Pesanan
                </button>
            </form>

        </div>

    @elseif($status === 'confirmed')

        <div class="order-action-message">
            Pesanan telah diterima. Silakan mulai menyiapkan makanan.
        </div>

        <form
            action="{{ route('merchant.orders.status.update', $order->id) }}"
            method="POST"
        >
            @csrf
            @method('PATCH')

            <input type="hidden" name="status" value="preparing">

            <button type="submit" class="btn-order-action btn-accept">
                <i class="fa-solid fa-fire-burner"></i>
                Mulai Siapkan Pesanan
            </button>
        </form>

    @elseif($status === 'preparing')

        <div class="order-action-message">
            Makanan sedang disiapkan. Tandai jika pesanan sudah siap.
        </div>

        <form
            action="{{ route('merchant.orders.status.update', $order->id) }}"
            method="POST"
        >
            @csrf
            @method('PATCH')

            <input type="hidden" name="status" value="ready">

            <button type="submit" class="btn-order-action btn-accept">
                <i class="fa-solid fa-check-double"></i>
                Tandai Siap Diambil
            </button>
        </form>

    @elseif($status === 'ready')

        <div class="order-action-message">
            Pesanan siap diambil oleh Driver. Menunggu proses pengantaran.
        </div>

    @elseif($status === 'picked_up')

        <div class="order-action-message">
            Pesanan sedang diantar oleh Driver.
        </div>

    @elseif($status === 'delivered')

        <div class="order-action-message">
            Pesanan telah diterima Customer.
        </div>

    @elseif($status === 'completed')

        <div class="order-action-message">
            Pesanan telah selesai.
        </div>

    @elseif($status === 'rejected')

        <div class="order-action-message">
            Pesanan telah ditolak oleh Merchant.
        </div>

    @elseif($status === 'cancelled')

        <div class="order-action-message">
            Pesanan telah dibatalkan.
        </div>

    @endif
</section>

{{-- INFORMASI PELANGGAN DAN CATATAN --}}
<div class="detail-grid">

    {{-- INFORMASI PELANGGAN --}}
    <section class="merchant-card">
        <div class="merchant-card-header">
            <div>
                <h3>
                    <i class="fa-solid fa-user"></i>
                    Informasi Pelanggan
                </h3>
                <p>Informasi penerima pesanan pelanggan.</p>
            </div>
        </div>

        <div class="detail-info-list">

            <div class="detail-info-item">
                <div class="detail-info-icon">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div>
                    <span>Nama Penerima</span>
                    <strong>{{ $recipientName }}</strong>
                </div>
            </div>

            <div class="detail-info-item">
                <div class="detail-info-icon">
                    <i class="fa-solid fa-phone"></i>
                </div>

                <div>
                    <span>Nomor Telepon</span>
                    <strong>{{ $recipientPhone }}</strong>
                </div>
            </div>

            <div class="detail-info-item">
                <div class="detail-info-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <div>
                    <span>Alamat Pengiriman</span>
                    <strong>{{ $shippingAddress }}</strong>
                </div>
            </div>

        </div>
    </section>

    {{-- CATATAN PESANAN --}}
    <section class="merchant-card">
        <div class="merchant-card-header">
            <div>
                <h3>
                    <i class="fa-solid fa-note-sticky"></i>
                    Catatan Pesanan
                </h3>
                <p>Pesan tambahan dari pelanggan.</p>
            </div>
        </div>

        <div class="customer-note">
            @if(!empty($order->customer_note))
                <i class="fa-solid fa-quote-left"></i>
                <p>{{ $order->customer_note }}</p>
            @else
                <div class="empty-note">
                    <i class="fa-regular fa-comment-dots"></i>
                    <p>Tidak ada catatan tambahan dari pelanggan.</p>
                </div>
            @endif
        </div>
    </section>

</div>

{{-- RINCIAN PRODUK --}}
<section class="merchant-card product-detail-card">
    <div class="merchant-card-header">
        <div>
            <h3>
                <i class="fa-solid fa-basket-shopping"></i>
                Rincian Produk
            </h3>
            <p>{{ $items->sum('quantity') }} item dalam pesanan ini.</p>
        </div>

        <span class="item-count">
            {{ $items->count() }} Produk
        </span>
    </div>

    @if($items->isNotEmpty())
        <div class="order-product-list">

            @foreach($items as $item)
                @php
                    $product = $item->product;
                    $productImage = $product->image ?? null;

                    $imageUrl = $productImage
                        ? (str_starts_with($productImage, 'images/')
                            ? asset($productImage)
                            : asset('storage/' . $productImage))
                        : null;

                    $quantity = $item->quantity ?? 0;
                    $price = $item->price ?? 0;
                    $itemSubtotal = $item->subtotal ?? ($quantity * $price);
                @endphp

                <article class="order-product-item">

                    <div class="order-product-image">
                        @if($imageUrl)
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $item->product_name ?? 'Produk' }}"
                                loading="lazy"
                            >
                        @else
                            <div class="product-image-placeholder">
                                <i class="fa-solid fa-utensils"></i>
                            </div>
                        @endif
                    </div>

                    <div class="order-product-info">
                        <h4>
                            {{ $item->product_name ?? $product->name ?? 'Produk tidak tersedia' }}
                        </h4>

                        <span>
                            {{ $quantity }} ×
                            Rp {{ number_format($price, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="order-product-subtotal">
                        <span>Subtotal</span>
                        <strong>
                            Rp {{ number_format($itemSubtotal, 0, ',', '.') }}
                        </strong>
                    </div>

                </article>
            @endforeach

        </div>
    @else
        <div class="empty-state">
            <i class="fa-solid fa-basket-shopping"></i>
            <h3>Belum Ada Produk</h3>
            <p>Rincian produk untuk pesanan ini belum tersedia.</p>
        </div>
    @endif
</section>

{{-- RINCIAN PEMBAYARAN --}}
<div class="detail-grid payment-detail-grid">

    <section class="merchant-card">
        <div class="merchant-card-header">
            <div>
                <h3>
                    <i class="fa-solid fa-money-bill-wave"></i>
                    Rincian Pembayaran
                </h3>
                <p>Ringkasan biaya pesanan pelanggan.</p>
            </div>
        </div>

        <div class="payment-price-list">

            <div class="payment-price-row">
                <span>Subtotal Produk</span>
                <strong>
                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                </strong>
            </div>

            <div class="payment-price-row">
                <span>Biaya Pengiriman</span>
                <strong>
                    Rp {{ number_format($shippingFee, 0, ',', '.') }}
                </strong>
            </div>

            <div class="payment-price-row">
                <span>Diskon</span>
                <strong class="discount-value">
                    - Rp {{ number_format($discount, 0, ',', '.') }}
                </strong>
            </div>

            <div class="payment-total-row">
                <span>Total Pembayaran</span>
                <strong>
                    Rp {{ number_format($total, 0, ',', '.') }}
                </strong>
            </div>

        </div>
    </section>

    {{-- STATUS PEMBAYARAN --}}
    <section class="merchant-card">
        <div class="merchant-card-header">
            <div>
                <h3>
                    <i class="fa-solid fa-credit-card"></i>
                    Status Pembayaran
                </h3>
                <p>Informasi metode dan status pembayaran.</p>
            </div>
        </div>

        @forelse($payments as $payment)
            <div class="payment-information">

                <div class="detail-info-item">
                    <div class="detail-info-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <div>
                        <span>Metode Pembayaran</span>
                        <strong>
                            {{ $payment->payment_method ?: 'Belum ditentukan' }}
                        </strong>
                    </div>
                </div>

                <div class="detail-info-item">
                    <div class="detail-info-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <div>
                        <span>Status Pembayaran</span>
                        <strong>
                            <x-mealora.merchant.status-badge :status="$payment->status ?? 'pending'" />
                        </strong>

                        <small>
                            {{ $paymentLabels[$payment->status ?? 'pending']
                                ?? ucfirst($payment->status ?? 'pending') }}
                        </small>
                    </div>
                </div>

                @if($payment->paid_at)
                    <div class="detail-info-item">
                        <div class="detail-info-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>

                        <div>
                            <span>Waktu Pembayaran</span>
                            <strong>
                                {{ \Carbon\Carbon::parse($payment->paid_at)->translatedFormat('d F Y, H:i') }}
                            </strong>
                        </div>
                    </div>
                @endif

                @if(!$loop->last)
                    <div class="payment-divider"></div>
                @endif

            </div>
        @empty
            <div class="empty-payment">
                <i class="fa-regular fa-credit-card"></i>
                <strong>Belum Ada Pembayaran</strong>
                <p>Informasi pembayaran pesanan ini belum tersedia.</p>
            </div>
        @endforelse
    </section>

</div>

{{-- INFORMASI TAMBAHAN --}}
<div class="order-footer-note">
    <i class="fa-solid fa-circle-info"></i>
    <div>
        <strong>Informasi Pesanan</strong>
        <p>
            Pastikan seluruh informasi pesanan dan pembayaran telah diperiksa
            sebelum memproses pesanan pelanggan.
        </p>
    </div>
</div>

@endsection

@push('styles')
<style>
    .order-detail-header {
        margin-bottom: 20px;
    }

    .order-summary-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 24px;
        margin-bottom: 20px;
        background: linear-gradient(115deg, #ffffff 0%, #f0f7ff 100%);
        border: 1px solid #dcecff;
    }

    .order-summary-main {
        display: flex;
        align-items: center;
        gap: 17px;
        min-width: 0;
    }

    .order-icon {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        color: #fff;
        font-size: 23px;
        border-radius: 17px;
        background: linear-gradient(135deg, #398FE0, #173B68);
        box-shadow: 0 7px 17px rgba(57,143,224,.22);
    }

    .summary-label {
        display: block;
        color: #8295AA;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .order-summary-info h3 {
        color: #173B68;
        font-size: 21px;
        font-weight: 850;
        margin: 0 0 7px;
        overflow-wrap: anywhere;
    }

    .order-summary-info p {
        color: #8295AA;
        font-size: 12px;
        margin: 0;
    }

    .order-summary-info p i {
        margin-right: 5px;
    }

    .order-summary-status {
        text-align: right;
        display: grid;
        justify-items: end;
        gap: 7px;
    }

    .status-description {
        color: #8295AA;
        font-size: 11px;
    }

    .order-action-card {
        margin-bottom: 20px;
    }

    .order-action-message {
        padding: 14px 16px;
        margin-bottom: 16px;
        color: #29445F;
        background: #F0F7FF;
        border: 1px solid #DCEBFA;
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.7;
    }

    .order-action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .order-action-buttons form {
        margin: 0;
    }

    .btn-order-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        padding: 11px 18px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 800;
        transition: .2s ease;
    }

    .btn-order-action:hover {
        transform: translateY(-2px);
        opacity: .9;
    }

    .btn-accept {
        color: #fff;
        background: #238B57;
    }

    .btn-reject {
        color: #fff;
        background: #D94B4B;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        align-items: stretch;
        margin-bottom: 18px;
    }

    .detail-grid > .merchant-card {
        margin-bottom: 0;
    }

    .merchant-card-header h3 {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #173B68;
        font-size: 15px;
        font-weight: 800;
    }

    .merchant-card-header h3 i {
        color: #398FE0;
    }

    .merchant-card-header p {
        color: #8295AA;
        font-size: 11px;
        margin-top: 5px;
    }

    .detail-info-list,
    .payment-information {
        display: grid;
        gap: 19px;
    }

    .detail-info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-width: 0;
    }

    .detail-info-icon {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        color: #398FE0;
        background: #EAF4FF;
        border-radius: 11px;
        font-size: 15px;
    }

    .detail-info-item > div:last-child {
        min-width: 0;
    }

    .detail-info-item span {
        display: block;
        color: #8295AA;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .detail-info-item strong {
        display: block;
        color: #29445F;
        font-size: 13px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .detail-info-item small {
        display: block;
        color: #8295AA;
        font-size: 10px;
        margin-top: 5px;
    }

    .customer-note {
        min-height: 115px;
        padding: 17px;
        border-radius: 12px;
        background: #F5F9FE;
        border: 1px solid #E2EDF7;
        color: #29445F;
    }

    .customer-note > i {
        color: #398FE0;
        font-size: 17px;
        margin-bottom: 10px;
    }

    .customer-note p {
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .empty-note {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 85px;
        gap: 9px;
        color: #8295AA;
        text-align: center;
    }

    .empty-note i {
        font-size: 24px;
        color: #A8C8E9;
    }

    .empty-note p {
        font-size: 11px;
    }

    .product-detail-card {
        margin-bottom: 18px;
    }

    .item-count {
        color: #246DB5;
        background: #EAF4FF;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .order-product-list {
        display: grid;
        gap: 0;
    }

    .order-product-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px 0;
        border-bottom: 1px solid #EAF0F7;
    }

    .order-product-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .order-product-image {
        width: 70px;
        height: 70px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 13px;
        background: #EAF4FF;
    }

    .order-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-image-placeholder {
        width: 100%;
        height: 100%;
        display: grid;
        place-items: center;
        color: #398FE0;
        font-size: 22px;
    }

    .order-product-info {
        flex: 1;
        min-width: 0;
    }

    .order-product-info h4 {
        color: #29445F;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .order-product-info span {
        color: #8295AA;
        font-size: 11px;
    }

    .order-product-subtotal {
        text-align: right;
        white-space: nowrap;
    }

    .order-product-subtotal span {
        display: block;
        color: #8295AA;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .order-product-subtotal strong {
        color: #246DB5;
        font-size: 13px;
        font-weight: 850;
    }

    .payment-detail-grid {
        align-items: stretch;
    }

    .payment-price-list {
        display: grid;
        gap: 16px;
    }

    .payment-price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        color: #8295AA;
        font-size: 12px;
    }

    .payment-price-row strong {
        color: #29445F;
        font-weight: 750;
        text-align: right;
    }

    .payment-price-row .discount-value {
        color: #23965B;
    }

    .payment-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-top: 1px solid #E2EDF7;
        padding-top: 17px;
        margin-top: 2px;
    }

    .payment-total-row span {
        color: #173B68;
        font-size: 13px;
        font-weight: 800;
    }

    .payment-total-row strong {
        color: #246DB5;
        font-size: 19px;
        font-weight: 900;
        text-align: right;
    }

    .payment-information {
        gap: 18px;
    }

    .payment-divider {
        height: 1px;
        background: #E2EDF7;
    }

    .empty-payment {
        min-height: 150px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 9px;
        text-align: center;
        color: #8295AA;
    }

    .empty-payment i {
        font-size: 29px;
        color: #A8C8E9;
    }

    .empty-payment strong {
        color: #29445F;
        font-size: 13px;
    }

    .empty-payment p {
        font-size: 11px;
    }

    .order-footer-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px 19px;
        margin-bottom: 20px;
        border: 1px solid #DCEBFA;
        border-radius: 13px;
        background: #F0F7FF;
        color: #398FE0;
    }

    .order-footer-note > i {
        font-size: 18px;
        margin-top: 2px;
    }

    .order-footer-note strong {
        display: block;
        color: #173B68;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .order-footer-note p {
        color: #68839F;
        font-size: 11px;
        line-height: 1.7;
    }

    @media (max-width: 1100px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 700px) {
        .order-summary-card {
            align-items: flex-start;
            flex-direction: column;
        }

        .order-summary-status {
            justify-items: start;
            text-align: left;
        }

        .order-product-image {
            width: 58px;
            height: 58px;
        }
    }

    @media (max-width: 480px) {
        .order-action-buttons {
            flex-direction: column;
        }

        .order-action-buttons form,
        .order-action-buttons button {
            width: 100%;
        }

        .order-product-item {
            gap: 10px;
        }

        .order-product-subtotal span {
            font-size: 9px;
        }

        .order-product-subtotal strong {
            font-size: 10px;
        }

        .payment-total-row strong {
            font-size: 15px;
        }
    }
</style>
@endpush
