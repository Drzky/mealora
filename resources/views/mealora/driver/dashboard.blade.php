
@extends('mealora.driver.layouts.app')

@section('title', 'Dashboard Driver')
@section('page-heading', 'Dashboard')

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
@endphp

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Halo, {{ $user->name }}! 👋</h1>
        <p class="page-description">
            Selamat datang di Driver Center MEALORA.
            Pantau aktivitas pengantaranmu hari ini.
        </p>
    </div>

    <div class="page-actions">
        <span class="status-badge {{ $isOnline ? 'status-active' : 'status-inactive' }}">
            <span style="margin-right:5px;">●</span>
            {{ $isOnline ? 'Sedang Online' : 'Sedang Offline' }}
        </span>
    </div>
</div>

{{-- DRIVER WELCOME CARD --}}
<div class="driver-welcome">
    <div class="welcome-content">
        <span class="welcome-label">DRIVER MEALORA</span>

        <h2>Siap untuk pengantaran berikutnya?</h2>

        <p>
            Terus berikan pelayanan terbaik dan antarkan setiap pesanan
            dengan aman sampai ke tangan pelanggan.
        </p>

        <div class="welcome-info">
            <span>🛵 {{ $driver->vehicle_type === 'motorcycle' ? 'Sepeda Motor' : ($driver->vehicle_type === 'car' ? 'Mobil' : 'Kendaraan') }}</span>
            <span>•</span>
            <span>{{ $driver->vehicle_number ?: 'Nomor kendaraan belum diisi' }}</span>
        </div>
    </div>

    <div class="welcome-illustration">
        <div class="welcome-circle">🛵</div>
    </div>
</div>

{{-- STATISTICS --}}
<div class="statistics-grid">

    <div class="stat-card">
        <div class="stat-icon stat-blue">📦</div>
        <div class="stat-information">
            <span>Total Pesanan</span>
            <h3>{{ number_format($totalOrders) }}</h3>
            <small>Seluruh pesanan yang ditangani</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-orange">🛵</div>
        <div class="stat-information">
            <span>Pesanan Aktif</span>
            <h3>{{ number_format($activeOrders) }}</h3>
            <small>Pesanan dalam proses pengantaran</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-green">✓</div>
        <div class="stat-information">
            <span>Pesanan Selesai</span>
            <h3>{{ number_format($completedCount) }}</h3>
            <small>Total pengantaran berhasil</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-purple">📅</div>
        <div class="stat-information">
            <span>Selesai Hari Ini</span>
            <h3>{{ number_format($todayCompletedCount) }}</h3>
            <small>Pengantaran berhasil hari ini</small>
        </div>
    </div>

</div>

{{-- INCOME SECTION --}}
<div class="income-grid">

    <div class="income-card">
        <div class="income-card-top">
            <div>
                <span class="income-label">Total Ongkir Pesanan Selesai</span>
                <h2>{{ $rupiah($totalDeliveryFees) }}</h2>
                <p>Akumulasi ongkir dari pesanan yang selesai.</p>
            </div>

            <div class="income-icon">💰</div>
        </div>
    </div>

    <div class="income-card income-today">
        <div class="income-card-top">
            <div>
                <span class="income-label">Ongkir Pesanan Selesai Hari Ini</span>
                <h2>{{ $rupiah($todayDeliveryFees) }}</h2>
                <p>Ongkir dari pengantaran yang selesai hari ini.</p>
            </div>

            <div class="income-icon">📈</div>
        </div>
    </div>

</div>

{{-- QUICK INFORMATION --}}
<div class="quick-info-grid">

    <div class="quick-info-card">
        <div class="quick-info-icon">🛍️</div>

        <div>
            <strong>{{ number_format($availableOrderCount) }} Pesanan Tersedia</strong>
            <p>Pesanan yang siap diterima oleh Driver.</p>
        </div>

        <a href="{{ route('driver.orders.index') }}" class="quick-info-link">
            Lihat Pesanan →
        </a>
    </div>

    <div class="quick-info-card">
        <div class="quick-info-icon">🚚</div>

        <div>
            <strong>{{ number_format($activeOrders) }} Pengantaran Aktif</strong>
            <p>Pesanan yang sedang kamu tangani.</p>
        </div>

        <a href="{{ route('driver.orders.index') }}" class="quick-info-link">
            Lihat Detail →
        </a>
    </div>

</div>

{{-- CURRENT ORDERS --}}
<div class="driver-card dashboard-section">

    <div class="driver-card-header">
        <div>
            <h3 class="driver-card-title">Pesanan Sedang Dikerjakan</h3>
            <p class="driver-card-description">
                Daftar pesanan yang sudah kamu terima dan belum selesai.
            </p>
        </div>

        <a href="{{ route('driver.orders.index') }}" class="btn btn-secondary btn-sm">
            Lihat Semua
        </a>
    </div>

    @if($currentOrders->count() > 0)

        <div class="table-container">
            <table class="driver-table">
                <thead>
                    <tr>
                        <th>ID PESANAN</th>
                        <th>MERCHANT</th>
                        <th>TANGGAL</th>
                        <th>STATUS</th>
                        <th>ONGKIR</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($currentOrders as $order)
                        <tr>
                            <td>
                                <strong>#{{ $order->id }}</strong>
                            </td>

                            <td>
                                <strong>
                                    {{ $order->merchant->store_name ?? 'Merchant MEALORA' }}
                                </strong>
                            </td>

                            <td>
                                {{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $order->status }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>

                            <td>
                                {{ $rupiah($order->shipping_fee ?? 0) }}
                            </td>

                            <td>
                                <a href="{{ route('driver.orders.show', $order->id) }}"
                                   class="btn btn-primary btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else

        <div class="empty-state">
            <div class="empty-state-icon">🛵</div>

            <h4 class="empty-state-title">
                Belum Ada Pengantaran Aktif
            </h4>

            <p class="empty-state-description">
                Pesanan yang sudah kamu terima akan muncul di bagian ini.
                Yuk, cek pesanan yang tersedia!
            </p>

            <a href="{{ route('driver.orders.index') }}"
               class="btn btn-primary mt-3">
                Cari Pesanan
            </a>
        </div>

    @endif

</div>

{{-- AVAILABLE ORDERS --}}
<div class="driver-card dashboard-section">

    <div class="driver-card-header">
        <div>
            <h3 class="driver-card-title">Pesanan Siap Diambil</h3>
            <p class="driver-card-description">
                Pilih pesanan yang tersedia untuk mulai melakukan pengantaran.
            </p>
        </div>

        <span class="status-badge status-info">
            {{ $availableOrderCount }} Tersedia
        </span>
    </div>

    @if($availableOrders->count() > 0)

        <div class="available-orders-grid">

            @foreach($availableOrders as $order)

                <div class="available-order-card">

                    <div class="available-order-top">
                        <div>
                            <span class="order-number">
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

                    <div class="available-order-details">

                        <div>
                            <span>📅</span>
                            {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}
                        </div>

                        <div>
                            <span>📦</span>
                            {{ $order->items->count() }} jenis produk
                        </div>

                        <div>
                            <span>💰</span>
                            Ongkir: {{ $rupiah($order->shipping_fee ?? 0) }}
                        </div>

                    </div>

                    <div class="available-order-footer">
                        <span>Pesanan tersedia untuk Driver</span>

                        <a href="{{ route('driver.orders.index') }}"
                           class="btn btn-primary btn-sm">
                            Ambil Pesanan
                        </a>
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
                Silakan periksa kembali nanti.
            </p>
        </div>

    @endif

</div>

{{-- RECENT COMPLETED ORDERS --}}
<div class="driver-card dashboard-section">

    <div class="driver-card-header">
        <div>
            <h3 class="driver-card-title">Pengantaran Terakhir</h3>
            <p class="driver-card-description">
                Beberapa pesanan yang berhasil kamu selesaikan.
            </p>
        </div>

        <a href="{{ route('driver.orders.history') }}"
           class="btn btn-secondary btn-sm">
            Lihat Riwayat
        </a>
    </div>

    @if($completedOrders->count() > 0)

        <div class="table-container">
            <table class="driver-table">
                <thead>
                    <tr>
                        <th>ID PESANAN</th>
                        <th>MERCHANT</th>
                        <th>SELESAI</th>
                        <th>ONGKIR</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($completedOrders as $order)
                        <tr>
                            <td>
                                <strong>#{{ $order->id }}</strong>
                            </td>

                            <td>
                                {{ $order->merchant->store_name ?? 'Merchant MEALORA' }}
                            </td>

                            <td>
                                {{ $order->updated_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td>
                                {{ $rupiah($order->shipping_fee ?? 0) }}
                            </td>

                            <td>
                                <span class="status-badge status-completed">
                                    Selesai
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else

        <div class="empty-state">
            <div class="empty-state-icon">🏆</div>

            <h4 class="empty-state-title">
                Belum Ada Riwayat Pengantaran
            </h4>

            <p class="empty-state-description">
                Pesanan yang sudah berhasil diantar akan muncul di sini.
            </p>
        </div>

    @endif

</div>

@endsection

@push('styles')
<style>
    /* WELCOME CARD */

    .driver-welcome {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 190px;
        padding: 28px 35px;
        margin-bottom: 22px;
        border-radius: 15px;
        color: #FFFFFF;
        background: linear-gradient(115deg, #173B68 0%, #398FE0 100%);
        overflow: hidden;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .welcome-label {
        display: inline-block;
        padding: 6px 10px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        color: #E1F0FF;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .welcome-content h2 {
        margin-top: 13px;
        font-size: 23px;
        font-weight: 850;
    }

    .welcome-content p {
        max-width: 510px;
        margin-top: 8px;
        color: #E0EDFA;
        font-size: 11px;
        line-height: 1.7;
    }

    .welcome-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 17px;
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 650;
    }

    .welcome-illustration {
        position: absolute;
        right: 60px;
        top: 50%;
        transform: translateY(-50%);
    }

    .welcome-circle {
        display: flex;
        width: 125px;
        height: 125px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
        background: rgba(255,255,255,.13);
        font-size: 62px;
    }

    /* STATISTICS */

    .statistics-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 115px;
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #FFFFFF;
        box-shadow: var(--shadow);
    }

    .stat-icon {
        display: flex;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
    }

    .stat-blue {
        color: #398FE0;
        background: #EAF4FF;
    }

    .stat-orange {
        color: #C68A2B;
        background: #FFF5E5;
    }

    .stat-green {
        color: #239B67;
        background: #E8F7EF;
    }

    .stat-purple {
        color: #8165C8;
        background: #F0ECFF;
    }

    .stat-information {
        min-width: 0;
    }

    .stat-information span {
        display: block;
        color: #7890A7;
        font-size: 10px;
        font-weight: 650;
    }

    .stat-information h3 {
        margin-top: 6px;
        color: var(--navy);
        font-size: 23px;
        font-weight: 850;
    }

    .stat-information small {
        display: block;
        margin-top: 4px;
        color: #9AAABC;
        font-size: 9px;
    }

    /* INCOME */

    .income-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .income-card {
        padding: 21px;
        border: 1px solid #DDEBFA;
        border-radius: 12px;
        background: linear-gradient(110deg, #FFFFFF, #F1F8FF);
        box-shadow: var(--shadow);
    }

    .income-today {
        border-color: #D5EDE0;
        background: linear-gradient(110deg, #FFFFFF, #F0FAF4);
    }

    .income-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .income-label {
        color: #7890A7;
        font-size: 11px;
        font-weight: 700;
    }

    .income-card h2 {
        margin-top: 9px;
        color: var(--navy);
        font-size: 25px;
        font-weight: 850;
    }

    .income-card p {
        margin-top: 6px;
        color: #93A4B5;
        font-size: 10px;
    }

    .income-icon {
        display: flex;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        color: var(--primary);
        background: #E4F1FF;
        font-size: 23px;
    }

    .income-today .income-icon {
        color: var(--success);
        background: #E4F6EB;
    }

    /* QUICK INFORMATION */

    .quick-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .quick-info-card {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 16px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: #FFFFFF;
    }

    .quick-info-icon {
        display: flex;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #EAF4FF;
        font-size: 20px;
    }

    .quick-info-card strong {
        display: block;
        color: var(--navy);
        font-size: 12px;
    }

    .quick-info-card p {
        margin-top: 5px;
        color: var(--text-secondary);
        font-size: 10px;
    }

    .quick-info-link {
        margin-left: auto;
        color: var(--primary);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* SECTIONS */

    .dashboard-section {
        margin-bottom: 20px;
    }

    .available-orders-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .available-order-card {
        padding: 17px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #FFFFFF;
        transition: .2s ease;
    }

    .available-order-card:hover {
        border-color: #B8D8F7;
        box-shadow: 0 5px 18px rgba(35,75,120,.07);
        transform: translateY(-2px);
    }

    .available-order-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .order-number {
        color: var(--primary);
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .7px;
    }

    .available-order-top h4 {
        margin-top: 7px;
        color: var(--navy);
        font-size: 13px;
    }

    .available-order-details {
        display: flex;
        flex-direction: column;
        gap: 9px;
        padding: 15px 0;
        margin-top: 13px;
        border-top: 1px solid #EEF3F8;
        border-bottom: 1px solid #EEF3F8;
        color: #71869B;
        font-size: 10px;
    }

    .available-order-details span {
        margin-right: 6px;
    }

    .available-order-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 13px;
    }

    .available-order-footer > span {
        color: #91A2B2;
        font-size: 9px;
    }

    @media (max-width: 1200px) {
        .statistics-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .welcome-illustration {
            right: 30px;
        }
    }

    @media (max-width: 768px) {
        .statistics-grid,
        .income-grid,
        .quick-info-grid,
        .available-orders-grid {
            grid-template-columns: 1fr;
        }

        .driver-welcome {
            min-height: 180px;
            padding: 23px;
        }

        .welcome-content {
            max-width: 100%;
        }

        .welcome-content h2 {
            max-width: 250px;
            font-size: 19px;
        }

        .welcome-content p {
            max-width: 270px;
        }

        .welcome-illustration {
            right: -25px;
            opacity: .18;
        }

        .welcome-circle {
            width: 125px;
            height: 125px;
        }

        .quick-info-card {
            flex-wrap: wrap;
        }

        .quick-info-link {
            width: 100%;
            margin-left: 56px;
        }

        .available-order-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush
