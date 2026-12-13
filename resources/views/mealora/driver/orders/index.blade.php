
@extends('mealora.driver.layouts.app')

@section('title', 'Pesanan Driver')
@section('page-heading', 'Manajemen Pesanan')

@section('content')

@php
    $rupiah = fn ($nominal) => 'Rp ' . number_format((float) $nominal, 0, ',', '.');

    $statusLabels = [
        'ready' => 'Siap Diambil',
        'assigned' => 'Menunggu Pengambilan',
        'picked_up' => 'Sudah Diambil',
        'delivering' => 'Sedang Diantar',
        'completed' => 'Selesai',
    ];
@endphp

{{-- HEADER --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Daftar Pesanan</h1>
        <p class="page-description">
            Temukan pesanan yang tersedia dan kelola pengantaranmu di sini.
        </p>
    </div>

    <a href="{{ route('driver.dashboard') }}" class="btn btn-secondary">
        ← Kembali ke Dashboard
    </a>
</div>

{{-- SUMMARY --}}
<div class="order-summary-grid">

    <div class="order-summary-card">
        <div class="order-summary-icon blue">📦</div>
        <div>
            <span>Pesanan Tersedia</span>
            <h3>{{ $availableOrders->total() }}</h3>
        </div>
    </div>

    <div class="order-summary-card">
        <div class="order-summary-icon orange">🛵</div>
        <div>
            <span>Pesanan Aktif</span>
            <h3>{{ $currentOrders->count() }}</h3>
        </div>
    </div>

    <div class="order-summary-card">
        <div class="order-summary-icon green">●</div>
        <div>
            <span>Status Driver</span>
            <h3>{{ $driver->is_available ? 'Online' : 'Offline' }}</h3>
        </div>
    </div>

</div>

{{-- ACTIVE ORDERS --}}
<div class="driver-card order-section">

    <div class="driver-card-header">
        <div>
            <h3 class="driver-card-title">Pesanan Saya</h3>
            <p class="driver-card-description">
                Pesanan yang sudah kamu terima dan sedang diproses.
            </p>
        </div>

        <span class="status-badge status-info">
            {{ $currentOrders->count() }} Pesanan Aktif
        </span>
    </div>

    @if($currentOrders->count() > 0)

        <div class="active-order-list">

            @foreach($currentOrders as $order)

                <div class="active-order-card">

                    <div class="active-order-header">

                        <div>
                            <span class="order-reference">
                                PESANAN #{{ $order->id }}
                            </span>

                            <h4>
                                {{ $order->merchant->store_name ?? 'Merchant MEALORA' }}
                            </h4>

                            <small>
                                {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}
                            </small>
                        </div>

                        <span class="status-badge status-{{ $order->status }}">
                            {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>

                    </div>

                    <div class="active-order-information">

                        <div class="information-item">
                            <span class="information-label">Nama Customer</span>
                            <strong>{{ $order->user->name ?? '-' }}</strong>
                        </div>

                        <div class="information-item">
                            <span class="information-label">Jumlah Jenis Produk</span>
                            <strong>{{ $order->items->count() }} produk</strong>
                        </div>

                        <div class="information-item">
                            <span class="information-label">Ongkos Kirim</span>
                            <strong>{{ $rupiah($order->shipping_fee ?? 0) }}</strong>
                        </div>

                    </div>

                    <div class="active-order-footer">

                        <a href="{{ route('driver.orders.show', $order->id) }}"
                           class="btn btn-secondary btn-sm">
                            Lihat Detail
                        </a>

                        @if($order->status === 'assigned')

                            <form action="{{ route('driver.orders.pickup', $order->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Konfirmasi bahwa pesanan sudah diambil dari Merchant?')">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-warning btn-sm">
                                    ✓ Konfirmasi Pesanan Diambil
                                </button>
                            </form>

                        @elseif($order->status === 'picked_up')

                            <form action="{{ route('driver.orders.deliver', $order->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Mulai proses pengantaran pesanan ini?')">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-primary btn-sm">
                                    🛵 Mulai Pengantaran
                                </button>
                            </form>

                        @elseif($order->status === 'delivering')

                            <form action="{{ route('driver.orders.complete', $order->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah pesanan benar-benar sudah diterima Customer?')">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-success btn-sm">
                                    ✓ Selesaikan Pesanan
                                </button>
                            </form>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty-state">
            <div class="empty-state-icon">🛵</div>

            <h4 class="empty-state-title">
                Belum Ada Pesanan Aktif
            </h4>

            <p class="empty-state-description">
                Pesanan yang berhasil kamu terima akan muncul di bagian ini.
                Silakan pilih pesanan yang tersedia di bawah.
            </p>
        </div>

    @endif

</div>

{{-- AVAILABLE ORDERS --}}
<div class="driver-card order-section">

    <div class="driver-card-header">
        <div>
            <h3 class="driver-card-title">Pesanan Tersedia</h3>
            <p class="driver-card-description">
                Pilih pesanan yang siap diambil dari Merchant.
            </p>
        </div>

        <span class="status-badge status-ready">
            {{ $availableOrders->total() }} Tersedia
        </span>
    </div>

    @if($availableOrders->count() > 0)

        <div class="available-order-grid">

            @foreach($availableOrders as $order)

                <div class="available-order-card">

                    <div class="available-order-heading">

                        <div>
                            <span class="order-reference">
                                PESANAN #{{ $order->id }}
                            </span>

                            <h4>
                                {{ $order->merchant->store_name ?? 'Merchant MEALORA' }}
                            </h4>
                        </div>

                        <span class="status-badge status-ready">
                            Siap Diambil
                        </span>

                    </div>

                    <div class="available-order-content">

                        <div class="order-detail-row">
                            <span>👤 Customer</span>
                            <strong>{{ $order->user->name ?? '-' }}</strong>
                        </div>

                        <div class="order-detail-row">
                            <span>📅 Waktu Pesanan</span>
                            <strong>{{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}</strong>
                        </div>

                        <div class="order-detail-row">
                            <span>📦 Jenis Produk</span>
                            <strong>{{ $order->items->count() }} produk</strong>
                        </div>

                        <div class="order-detail-row">
                            <span>💰 Ongkos Kirim</span>
                            <strong class="shipping-value">
                                {{ $rupiah($order->shipping_fee ?? 0) }}
                            </strong>
                        </div>

                    </div>

                    
<div class="available-order-action">

    <div style="display: flex; gap: 10px;">

        <a href="{{ route('driver.orders.show', $order->id) }}"
           class="btn btn-secondary"
           style="flex: 1; text-align: center;">
            Lihat Detail
        </a>

        <form action="{{ route('driver.orders.accept', $order->id) }}"
              method="POST"
              style="flex: 1;"
              onsubmit="return confirm('Apakah kamu yakin ingin menerima pesanan ini?')">

            @csrf

            <button type="submit" class="btn btn-primary w-100">
                🛵 Terima Pesanan
            </button>

        </form>

    </div>

</div>


            @endforeach

        </div>

        @if($availableOrders->hasPages())
            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan {{ $availableOrders->firstItem() }}–{{ $availableOrders->lastItem() }}
                    dari {{ $availableOrders->total() }} pesanan
                </div>

                {{ $availableOrders->links() }}

            </div>
        @endif

    @else

        <div class="empty-state">
            <div class="empty-state-icon">📭</div>

            <h4 class="empty-state-title">
                Belum Ada Pesanan Tersedia
            </h4>

            <p class="empty-state-description">
                Saat ini belum ada pesanan yang siap diambil.
                Silakan periksa kembali beberapa saat lagi.
            </p>
        </div>

    @endif

</div>

@endsection

@push('styles')
<style>
    .order-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .order-summary-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 95px;
        padding: 17px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: #FFFFFF;
        box-shadow: var(--shadow);
    }

    .order-summary-icon {
        display: flex;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 20px;
    }

    .order-summary-icon.blue {
        color: var(--primary);
        background: var(--primary-light);
    }

    .order-summary-icon.orange {
        color: var(--warning);
        background: var(--warning-light);
    }

    .order-summary-icon.green {
        color: var(--success);
        background: var(--success-light);
    }

    .order-summary-card span {
        color: var(--text-secondary);
        font-size: 10px;
    }

    .order-summary-card h3 {
        margin-top: 6px;
        color: var(--navy);
        font-size: 20px;
        font-weight: 850;
    }

    .order-section {
        margin-bottom: 22px;
    }

    .active-order-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .active-order-card {
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #FFFFFF;
    }

    .active-order-header,
    .active-order-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .order-reference {
        color: var(--primary);
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .7px;
    }

    .active-order-header h4,
    .available-order-heading h4 {
        margin-top: 7px;
        color: var(--navy);
        font-size: 13px;
    }

    .active-order-header small {
        display: block;
        margin-top: 5px;
        color: var(--text-secondary);
        font-size: 10px;
    }

    .active-order-information {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        padding: 16px 0;
        margin: 16px 0;
        border-top: 1px solid #EEF3F8;
        border-bottom: 1px solid #EEF3F8;
    }

    .information-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .information-label {
        color: var(--text-secondary);
        font-size: 10px;
    }

    .information-item strong {
        color: var(--text-primary);
        font-size: 11px;
    }

    .active-order-footer {
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    .active-order-footer form {
        margin: 0;
    }

    .available-order-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .available-order-card {
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: #FFFFFF;
        transition: .2s ease;
    }

    .available-order-card:hover {
        border-color: #B8D8F7;
        box-shadow: 0 5px 18px rgba(35,75,120,.07);
        transform: translateY(-2px);
    }

    .available-order-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 15px;
        border-bottom: 1px solid #EEF3F8;
    }

    .available-order-content {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 16px 0;
    }

    .order-detail-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 10px;
    }

    .order-detail-row span {
        color: var(--text-secondary);
    }

    .order-detail-row strong {
        color: var(--text-primary);
        text-align: right;
    }

    .shipping-value {
        color: var(--success) !important;
    }

    .available-order-action {
        padding-top: 13px;
        border-top: 1px solid #EEF3F8;
    }

    @media (max-width: 1000px) {
        .available-order-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .order-summary-grid {
            grid-template-columns: 1fr;
        }

        .active-order-information {
            grid-template-columns: 1fr;
        }

        .active-order-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .active-order-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .active-order-footer .btn {
            width: 100%;
        }

        .available-order-heading {
            flex-direction: column;
        }
    }
</style>
@endpush
