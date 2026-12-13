
@extends('mealora.driver.layouts.app')

@section('title', 'Detail Pesanan')
@section('page-heading', 'Detail Pesanan')

@section('content')

@php
    $rupiah = fn ($nominal) => 'Rp ' . number_format((float) $nominal, 0, ',', '.');

    $statusLabels = [
        'ready' => 'Siap Diambil',
        'assigned' => 'Pesanan Diterima',
        'picked_up' => 'Sudah Diambil',
        'delivering' => 'Sedang Diantar',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'rejected' => 'Ditolak',
    ];

    $statusDescriptions = [
        'assigned' => 'Pesanan sudah kamu terima. Silakan menuju Merchant untuk mengambil pesanan.',
        'picked_up' => 'Pesanan sudah kamu ambil dari Merchant. Siapkan pengantaran ke Customer.',
        'delivering' => 'Pesanan sedang dalam perjalanan menuju alamat Customer.',
        'completed' => 'Pesanan telah berhasil diselesaikan.',
    ];

    $recipientName = $order->recipient_name ?? $order->user->name ?? '-';
    $recipientPhone = $order->recipient_phone ?? $order->user->phone ?? '-';
    $recipientAddress = $order->shipping_address ?? '-';
@endphp

{{-- HEADER --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Detail Pesanan #{{ $order->id }}</h1>
        <p class="page-description">
            Informasi lengkap pesanan dan proses pengantaran.
        </p>
    </div>

    <a href="{{ route('driver.orders.index') }}" class="btn btn-secondary">
        ← Kembali ke Pesanan
    </a>
</div>

{{-- STATUS CARD --}}
<div class="detail-status-card">
    <div class="detail-status-icon">
        @if($order->status === 'completed')
            ✓
        @elseif($order->status === 'delivering')
            🛵
        @elseif($order->status === 'picked_up')
            📦
        @else
            ⏳
        @endif
    </div>

    <div class="detail-status-content">
        <span>STATUS PESANAN</span>

        <h2>
            {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
        </h2>

        <p>
            {{ $statusDescriptions[$order->status] ?? 'Informasi status pesanan saat ini.' }}
        </p>
    </div>

    <span class="status-badge status-{{ $order->status }}">
        {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
    </span>
</div>

<div class="detail-layout">

    {{-- LEFT COLUMN --}}
    <div class="detail-main-column">

        {{-- MERCHANT INFORMATION --}}
        <div class="driver-card detail-section">

            <div class="driver-card-header">
                <div>
                    <h3 class="driver-card-title">Informasi Merchant</h3>
                    <p class="driver-card-description">
                        Lokasi pengambilan pesanan.
                    </p>
                </div>

                <span class="detail-icon">🏪</span>
            </div>

            <div class="contact-information">
                <div class="contact-avatar merchant-avatar">🏪</div>

                <div class="contact-data">
                    <strong>{{ $order->merchant->store_name ?? 'Merchant MEALORA' }}</strong>

                    <span>
                        {{ $order->merchant->phone ?? 'Nomor telepon tidak tersedia' }}
                    </span>

                    <p>
                        {{ $order->merchant->address ?? 'Alamat Merchant belum tersedia' }}
                    </p>
                </div>
            </div>

            @if($order->status === 'assigned')
                <div class="information-note">
                    <span>ℹ️</span>
                    Silakan hubungi Merchant jika kamu mengalami kesulitan saat mengambil pesanan.
                </div>
            @endif

        </div>

        {{-- CUSTOMER INFORMATION --}}
        <div class="driver-card detail-section">

            <div class="driver-card-header">
                <div>
                    <h3 class="driver-card-title">Informasi Customer</h3>
                    <p class="driver-card-description">
                        Data penerima pesanan.
                    </p>
                </div>

                <span class="detail-icon">👤</span>
            </div>

            <div class="contact-information">
                <div class="contact-avatar customer-avatar">
                    {{ strtoupper(substr($recipientName, 0, 1)) }}
                </div>

                <div class="contact-data">
                    <strong>{{ $recipientName }}</strong>

                    <span>{{ $recipientPhone }}</span>

                    <p>
                        {{ $recipientAddress }}
                    </p>
                </div>
            </div>

            @if($recipientPhone !== '-')
                <a href="tel:{{ $recipientPhone }}" class="btn btn-secondary btn-sm mt-3">
                    ☎ Hubungi Customer
                </a>
            @endif

        </div>

        {{-- PRODUCT DETAILS --}}
        <div class="driver-card detail-section">

            <div class="driver-card-header">
                <div>
                    <h3 class="driver-card-title">Rincian Produk</h3>
                    <p class="driver-card-description">
                        Daftar produk yang harus diantarkan.
                    </p>
                </div>

                <span class="status-badge status-info">
                    {{ $order->items->count() }} Jenis Produk
                </span>
            </div>

            @if($order->items->count() > 0)

                <div class="product-list">

                    @foreach($order->items as $item)

                        <div class="product-item">

                            <div class="product-image">
                                @if($item->product?->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                         alt="{{ $item->product->name }}">
                                @else
                                    🍽️
                                @endif
                            </div>

                            <div class="product-information">
                                <strong>
                                    {{ $item->product->name ?? 'Produk MEALORA' }}
                                </strong>

                                <span>
                                    {{ $item->quantity }} ×
                                    {{ $rupiah($item->price ?? 0) }}
                                </span>
                            </div>

                            <div class="product-subtotal">
                                {{ $rupiah(($item->quantity ?? 0) * ($item->price ?? 0)) }}
                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-state">
                    <div class="empty-state-icon">🍽️</div>
                    <h4 class="empty-state-title">Produk Tidak Ditemukan</h4>
                </div>

            @endif

        </div>

        {{-- DELIVERY ADDRESS --}}
        <div class="driver-card detail-section">

            <div class="driver-card-header">
                <div>
                    <h3 class="driver-card-title">Alamat Pengantaran</h3>
                    <p class="driver-card-description">
                        Tujuan pengiriman pesanan.
                    </p>
                </div>

                <span class="detail-icon">📍</span>
            </div>

            <div class="address-box">
                <div class="address-icon">📍</div>

                <div>
                    <strong>{{ $recipientName }}</strong>
                    <p>{{ $recipientAddress }}</p>

                    @if($order->customer_note)
    <div class="delivery-note">
        <strong>Catatan Customer:</strong>
        <p>{{ $order->customer_note }}</p>
    </div>
@endif
                </div>
            </div>

        </div>

    </div>

    {{-- RIGHT COLUMN --}}
    <div class="detail-side-column">

        {{-- ORDER INFORMATION --}}
        <div class="driver-card detail-section">

            <div class="driver-card-header">
                <div>
                    <h3 class="driver-card-title">Informasi Pesanan</h3>
                </div>
            </div>

            <div class="order-information-list">

                <div class="order-information-row">
                    <span>Nomor Pesanan</span>
                    <strong>#{{ $order->id }}</strong>
                </div>

                <div class="order-information-row">
                    <span>Tanggal Pesanan</span>
                    <strong>{{ $order->created_at?->format('d/m/Y') ?? '-' }}</strong>
                </div>

                <div class="order-information-row">
                    <span>Waktu Pesanan</span>
                    <strong>{{ $order->created_at?->format('H:i') ?? '-' }}</strong>
                </div>

                <div class="order-information-row">
                    <span>Status</span>
                    <span class="status-badge status-{{ $order->status }}">
                        {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>

            </div>

        </div>

        {{-- PAYMENT SUMMARY --}}
        <div class="driver-card detail-section">

            <div class="driver-card-header">
                <div>
                    <h3 class="driver-card-title">Ringkasan Pembayaran</h3>
                    <p class="driver-card-description">
                        Informasi nilai transaksi.
                    </p>
                </div>
            </div>

            <div class="payment-summary">

                <div>
                    <span>Subtotal Produk</span>
                    <strong>{{ $rupiah($order->subtotal ?? 0) }}</strong>
                </div>

                <div>
                    <span>Ongkos Kirim</span>
                    <strong>{{ $rupiah($order->shipping_fee ?? 0) }}</strong>
                </div>

                @if(isset($order->discount_amount) && $order->discount_amount > 0)
                    <div>
                        <span>Diskon</span>
                        <strong class="text-success">
                            -{{ $rupiah($order->discount_amount) }}
                        </strong>
                    </div>
                @endif

                <div class="payment-total">
                    <span>Total Pesanan</span>
                    <strong>{{ $rupiah($order->total_amount ?? 0) }}</strong>
                </div>

            </div>

            <p class="payment-note">
                Informasi pembayaran ditampilkan untuk referensi Driver.
            </p>

        </div>

        {{-- DRIVER ACTIONS --}}
        <div class="driver-card detail-section action-card">

            <div class="driver-card-header">
                <div>
                    <h3 class="driver-card-title">Tindakan Pengantaran</h3>
                    <p class="driver-card-description">
                        Perbarui status pesanan sesuai proses pengantaran.
                    </p>
                </div>
            </div>

            @if($order->status === 'ready')

                <form action="{{ route('driver.orders.accept', $order->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menerima pesanan ini?')">
                    @csrf

                    <button type="submit" class="btn btn-primary w-100">
                        🛵 Terima Pesanan
                    </button>
                </form>

                <p class="action-description">
                    Periksa informasi Merchant, Customer, dan produk sebelum menerima pesanan.
                </p>

            @elseif($order->status === 'assigned')

                <form action="{{ route('driver.orders.pickup', $order->id) }}"
                      method="POST"
                      onsubmit="return confirm('Konfirmasi bahwa pesanan sudah kamu ambil dari Merchant?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-warning w-100">
                        📦 Konfirmasi Pesanan Diambil
                    </button>
                </form>

                <p class="action-description">
                    Pastikan semua produk sudah diterima sebelum melakukan konfirmasi.
                </p>

            @elseif($order->status === 'picked_up')

                <form action="{{ route('driver.orders.deliver', $order->id) }}"
                      method="POST"
                      onsubmit="return confirm('Mulai pengantaran ke Customer?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-primary w-100">
                        🛵 Mulai Pengantaran
                    </button>
                </form>

                <p class="action-description">
                    Pastikan alamat Customer sudah benar sebelum memulai perjalanan.
                </p>

            @elseif($order->status === 'delivering')

                <form action="{{ route('driver.orders.complete', $order->id) }}"
                      method="POST"
                      onsubmit="return confirm('Pastikan pesanan sudah diterima Customer. Selesaikan pengantaran?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-success w-100">
                        ✓ Selesaikan Pengantaran
                    </button>
                </form>

                <p class="action-description">
                    Klik tombol setelah pesanan benar-benar diterima oleh Customer.
                </p>

            @elseif($order->status === 'completed')

                <div class="completion-message">
                    <div>✓</div>
                    <strong>Pengantaran Selesai</strong>
                    <p>Pesanan ini sudah berhasil kamu antarkan.</p>
                </div>

            @else

                <div class="information-note">
                    Status pesanan ini tidak memiliki tindakan lanjutan.
                </div>

            @endif

        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
    .detail-status-card {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 21px;
        margin-bottom: 22px;
        border: 1px solid #DCEBFA;
        border-radius: 12px;
        background: linear-gradient(110deg, #FFFFFF, #F1F8FF);
    }

    .detail-status-icon {
        display: flex;
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        color: var(--primary);
        background: #E4F1FF;
        font-size: 24px;
    }

    .detail-status-content {
        flex: 1;
    }

    .detail-status-content > span {
        color: #8295AA;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .detail-status-content h2 {
        margin-top: 5px;
        color: var(--navy);
        font-size: 19px;
    }

    .detail-status-content p {
        margin-top: 5px;
        color: var(--text-secondary);
        font-size: 10px;
        line-height: 1.6;
    }

    .detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(280px, .85fr);
        align-items: start;
        gap: 20px;
    }

    .detail-section {
        margin-bottom: 18px;
    }

    .detail-icon {
        font-size: 20px;
    }

    .contact-information {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .contact-avatar {
        display: flex;
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
    }

    .merchant-avatar {
        background: #EAF4FF;
    }

    .customer-avatar {
        color: var(--primary-dark);
        background: #EAF4FF;
        font-size: 16px;
        font-weight: 800;
    }

    .contact-data {
        min-width: 0;
    }

    .contact-data strong {
        display: block;
        color: var(--navy);
        font-size: 13px;
    }

    .contact-data span {
        display: block;
        margin-top: 6px;
        color: var(--primary);
        font-size: 11px;
    }

    .contact-data p {
        margin-top: 8px;
        color: #71869B;
        font-size: 11px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .information-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 12px;
        margin-top: 16px;
        border: 1px solid #D7EAFE;
        border-radius: 8px;
        color: #3478B4;
        background: #EEF7FF;
        font-size: 10px;
        line-height: 1.6;
    }

    .product-list {
        display: flex;
        flex-direction: column;
    }

    .product-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #EEF3F8;
    }

    .product-item:last-child {
        border-bottom: 0;
    }

    .product-image {
        display: flex;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #F1F6FB;
        font-size: 20px;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-information {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .product-information strong {
        color: var(--navy);
        font-size: 11px;
    }

    .product-information span {
        color: var(--text-secondary);
        font-size: 10px;
    }

    .product-subtotal {
        color: var(--navy);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .address-box {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 15px;
        border: 1px solid #E3ECF5;
        border-radius: 9px;
        background: #F8FAFD;
    }

    .address-icon {
        font-size: 21px;
    }

    .address-box strong {
        color: var(--navy);
        font-size: 11px;
    }

    .address-box p {
        margin-top: 7px;
        color: #71869B;
        font-size: 10px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .delivery-note {
        padding-top: 10px;
        margin-top: 12px;
        border-top: 1px solid var(--border);
    }

    .order-information-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .order-information-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 10px;
    }

    .order-information-row > span:first-child {
        color: var(--text-secondary);
    }

    .order-information-row strong {
        color: var(--navy);
        text-align: right;
    }

    .payment-summary {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .payment-summary > div {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 10px;
    }

    .payment-summary span {
        color: var(--text-secondary);
    }

    .payment-summary strong {
        color: var(--navy);
        text-align: right;
    }

    .payment-summary .payment-total {
        padding-top: 14px;
        margin-top: 3px;
        border-top: 1px solid var(--border);
        font-size: 12px;
        font-weight: 800;
    }

    .payment-note {
        margin-top: 14px;
        color: #96A7B7;
        font-size: 9px;
        line-height: 1.6;
    }

    .action-description {
        margin-top: 12px;
        color: var(--text-secondary);
        font-size: 10px;
        line-height: 1.6;
    }

    .completion-message {
        padding: 18px;
        border-radius: 10px;
        color: var(--success);
        background: var(--success-light);
        text-align: center;
    }

    .completion-message div {
        display: flex;
        width: 42px;
        height: 42px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        border-radius: 50%;
        color: #FFFFFF;
        background: var(--success);
        font-size: 20px;
        font-weight: 800;
    }

    .completion-message strong {
        font-size: 12px;
    }

    .completion-message p {
        margin-top: 6px;
        font-size: 10px;
    }

    @media (max-width: 950px) {
        .detail-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .detail-status-card {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .detail-status-card > .status-badge {
            margin-left: 72px;
        }
    }
</style>
@endpush
