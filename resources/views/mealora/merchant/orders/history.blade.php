
@extends('mealora.merchant.layouts.app')

@section('title', 'Riwayat Pesanan')
@section('page-title', 'Riwayat Pesanan')
@section('page-subtitle', 'Kelola dan lihat seluruh riwayat transaksi toko.')

@section('content')

@php
    $orders = $orders ?? collect();

    $counts = $counts ?? [
        'total' => 0,
        'completed' => 0,
        'rejected' => 0,
        'cancelled' => 0,
    ];

    $statusLabels = [
        'pending' => 'Menunggu Konfirmasi',
        'processing' => 'Diproses',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    $currentStatus = request('status', 'all');
    $search = request('search', '');
@endphp

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <h2 class="page-title">Riwayat Transaksi</h2>
        <p class="page-description">
            Pantau pesanan yang telah selesai, ditolak, atau dibatalkan.
        </p>
    </div>

    <div class="page-actions">
        <a href="{{ route('merchant.orders.index') }}" class="btn btn-outline">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Pesanan
        </a>
    </div>
</div>

{{-- STATISTIK --}}
<div class="history-stats">

    <div class="history-stat-card">
        <div class="history-stat-icon blue">
            <i class="fa-solid fa-receipt"></i>
        </div>

        <div>
            <span>Total Riwayat</span>
            <strong>{{ number_format($counts['total'] ?? 0) }}</strong>
            <small>Seluruh transaksi terdahulu</small>
        </div>
    </div>

    <div class="history-stat-card">
        <div class="history-stat-icon green">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <div>
            <span>Pesanan Selesai</span>
            <strong>{{ number_format($counts['completed'] ?? 0) }}</strong>
            <small>Transaksi berhasil diselesaikan</small>
        </div>
    </div>

    <div class="history-stat-card">
        <div class="history-stat-icon red">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>

        <div>
            <span>Pesanan Ditolak</span>
            <strong>{{ number_format($counts['rejected'] ?? 0) }}</strong>
            <small>Pesanan yang ditolak toko</small>
        </div>
    </div>

    <div class="history-stat-card">
        <div class="history-stat-icon orange">
            <i class="fa-solid fa-ban"></i>
        </div>

        <div>
            <span>Dibatalkan</span>
            <strong>{{ number_format($counts['cancelled'] ?? 0) }}</strong>
            <small>Pesanan yang dibatalkan</small>
        </div>
    </div>

</div>

{{-- FILTER DAN PENCARIAN --}}
<section class="merchant-card history-filter-card">

    <div class="merchant-card-header">
        <div>
            <h3>
                <i class="fa-solid fa-filter"></i>
                Filter Riwayat Pesanan
            </h3>
            <p>Cari transaksi berdasarkan nomor pesanan atau status.</p>
        </div>
    </div>

    <form action="{{ route('merchant.orders.history') }}" method="GET" class="history-filter-form">

        <div class="history-search">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nomor pesanan atau nama pelanggan..."
            >
        </div>

        <div class="history-status-filter">
            <select name="status" class="form-control">
                <option value="all" {{ $currentStatus === 'all' ? 'selected' : '' }}>
                    Semua Status
                </option>

                <option value="completed" {{ $currentStatus === 'completed' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="rejected" {{ $currentStatus === 'rejected' ? 'selected' : '' }}>
                    Ditolak
                </option>

                <option value="cancelled" {{ $currentStatus === 'cancelled' ? 'selected' : '' }}>
                    Dibatalkan
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i>
            Cari
        </button>

        <a href="{{ route('merchant.orders.history') }}" class="btn btn-outline">
            <i class="fa-solid fa-rotate-left"></i>
            Reset
        </a>

    </form>

</section>

{{-- TABEL RIWAYAT --}}
<section class="merchant-card history-table-card">

    <div class="merchant-card-header">
        <div>
            <h3>
                <i class="fa-solid fa-clock-rotate-left"></i>
                Daftar Riwayat Pesanan
            </h3>
            <p>Informasi transaksi yang pernah diterima toko.</p>
        </div>

        <span class="history-total-badge">
            {{ method_exists($orders, 'total') ? $orders->total() : $orders->count() }}
            Transaksi
        </span>
    </div>

    <div class="table-container">
        <table class="merchant-table history-table">
            <thead>
                <tr>
                    <th>Nomor Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Transaksi</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)

                    @php
                        $customerName = $order->recipient_name
                            ?? $order->user->name
                            ?? 'Pelanggan';

                        $payment = $order->payments->first();
                        $paymentStatus = $payment->status ?? 'pending';
                    @endphp

                    <tr>
                        <td>
                            <div class="history-order-number">
                                <strong>
                                    #{{ $order->order_number ?? $order->id }}
                                </strong>
                                <small>
                                    {{ $order->items->sum('quantity') }} item
                                </small>
                            </div>
                        </td>

                        <td>
                            <div class="history-customer">
                                <div class="history-customer-avatar">
                                    {{ strtoupper(substr($customerName, 0, 1)) }}
                                </div>

                                <div>
                                    <strong>{{ $customerName }}</strong>
                                    <small>
                                        {{ $order->recipient_phone
                                            ?? $order->user->phone
                                            ?? 'Nomor tidak tersedia' }}
                                    </small>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div class="history-date">
                                <strong>
                                    {{ $order->created_at
                                        ? $order->created_at->translatedFormat('d M Y')
                                        : '-' }}
                                </strong>

                                <small>
                                    {{ $order->created_at
                                        ? $order->created_at->format('H:i') . ' WIB'
                                        : '-' }}
                                </small>
                            </div>
                        </td>

                        <td>
                            <strong class="history-amount">
                                Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            <x-mealora.merchant.status-badge :status="$order->status ?? 'pending'" />
                            <small class="history-status-label">
                                {{ $statusLabels[$order->status ?? ''] ?? ucfirst($order->status ?? '-') }}
                            </small>
                        </td>

                        <td>
                            <x-mealora.merchant.status-badge :status="$paymentStatus" />
                        </td>

                        <td>
                            <a
                                href="{{ route('merchant.orders.show', $order->id) }}"
                                class="history-detail-button"
                                title="Lihat detail pesanan"
                            >
                                <i class="fa-solid fa-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            <div class="history-empty-state">
                                <div class="history-empty-icon">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                </div>

                                <h3>Belum Ada Riwayat Pesanan</h3>

                                <p>
                                    Riwayat transaksi akan muncul di sini
                                    setelah terdapat pesanan yang selesai,
                                    ditolak, atau dibatalkan.
                                </p>

                                <a href="{{ route('merchant.orders.index') }}" class="btn btn-primary">
                                    <i class="fa-solid fa-receipt"></i>
                                    Lihat Daftar Pesanan
                                </a>
                            </div>
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if(method_exists($orders, 'links'))
        <div class="pagination-wrapper">
            {{ $orders->withQueryString()->links() }}
        </div>
    @endif

</section>

{{-- INFORMASI --}}
<div class="history-information">
    <i class="fa-solid fa-circle-info"></i>

    <div>
        <strong>Informasi Riwayat Pesanan</strong>
        <p>
            Riwayat pesanan mencakup transaksi dengan status selesai,
            ditolak, dan dibatalkan. Pilih tombol Detail untuk melihat
            informasi lengkap setiap transaksi.
        </p>
    </div>
</div>

@endsection

@push('styles')
<style>
    .history-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .history-stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 19px;
        background: #fff;
        border: 1px solid #E5EDF7;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(31, 74, 125, .04);
        min-width: 0;
    }

    .history-stat-icon {
        width: 45px;
        height: 45px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        flex-shrink: 0;
        font-size: 18px;
    }

    .history-stat-icon.blue {
        color: #398FE0;
        background: #EAF4FF;
    }

    .history-stat-icon.green {
        color: #23965B;
        background: #E5F8EC;
    }

    .history-stat-icon.red {
        color: #D64A4A;
        background: #FFEAEA;
    }

    .history-stat-icon.orange {
        color: #C78322;
        background: #FFF3DD;
    }

    .history-stat-card span {
        display: block;
        color: #8295AA;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .history-stat-card strong {
        display: block;
        color: #173B68;
        font-size: 23px;
        font-weight: 850;
        line-height: 1.2;
    }

    .history-stat-card small {
        display: block;
        color: #A0ADBB;
        font-size: 9px;
        margin-top: 5px;
    }

    .history-filter-card,
    .history-table-card {
        margin-bottom: 18px;
    }

    .history-filter-form {
        display: flex;
        align-items: center;
        gap: 11px;
        flex-wrap: wrap;
    }

    .history-search {
        position: relative;
        flex: 1;
        min-width: 240px;
    }

    .history-search i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #91A5BB;
        font-size: 13px;
    }

    .history-search input {
        width: 100%;
        min-height: 42px;
        padding: 0 13px 0 39px;
        border: 1px solid #DCE6F1;
        border-radius: 10px;
        outline: none;
        color: #29445F;
        font-size: 12px;
        background: #fff;
    }

    .history-search input:focus {
        border-color: #398FE0;
        box-shadow: 0 0 0 3px rgba(57,143,224,.10);
    }

    .history-status-filter {
        width: 190px;
    }

    .history-status-filter select {
        min-height: 42px;
        font-size: 12px;
    }

    .history-filter-form .btn {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
    }

    .history-total-badge {
        color: #246DB5;
        background: #EAF4FF;
        border-radius: 20px;
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .history-table {
        min-width: 950px;
    }

    .history-order-number strong {
        display: block;
        color: #246DB5;
        font-size: 12px;
        font-weight: 850;
    }

    .history-order-number small,
    .history-customer small,
    .history-date small {
        display: block;
        color: #91A1B3;
        font-size: 10px;
        margin-top: 5px;
    }

    .history-customer {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
    }

    .history-customer-avatar {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #EAF4FF;
        color: #246DB5;
        font-size: 12px;
        font-weight: 850;
        flex-shrink: 0;
    }

    .history-customer strong {
        display: block;
        color: #29445F;
        font-size: 11px;
    }

    .history-date strong {
        display: block;
        color: #29445F;
        font-size: 11px;
    }

    .history-amount {
        color: #246DB5;
        font-size: 12px;
        font-weight: 850;
        white-space: nowrap;
    }

    .history-status-label {
        display: block;
        color: #8295AA;
        font-size: 9px;
        margin-top: 5px;
    }

    .history-detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 11px;
        border-radius: 8px;
        background: #EAF4FF;
        color: #246DB5;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s ease;
    }

    .history-detail-button:hover {
        color: #fff;
        background: #398FE0;
    }

    .history-empty-state {
        padding: 48px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .history-empty-icon {
        width: 65px;
        height: 65px;
        display: grid;
        place-items: center;
        border-radius: 20px;
        background: #EAF4FF;
        color: #398FE0;
        font-size: 25px;
        margin-bottom: 16px;
    }

    .history-empty-state h3 {
        color: #173B68;
        font-size: 15px;
        margin-bottom: 8px;
    }

    .history-empty-state p {
        max-width: 430px;
        color: #8295AA;
        font-size: 11px;
        line-height: 1.7;
        margin-bottom: 18px;
    }

    .history-empty-state .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .history-information {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px 19px;
        border: 1px solid #DCEBFA;
        border-radius: 13px;
        background: #F0F7FF;
        color: #398FE0;
        margin-bottom: 20px;
    }

    .history-information > i {
        font-size: 17px;
        margin-top: 2px;
    }

    .history-information strong {
        display: block;
        color: #173B68;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .history-information p {
        color: #68839F;
        font-size: 11px;
        line-height: 1.7;
    }

    @media (max-width: 1200px) {
        .history-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .history-filter-form {
            align-items: stretch;
        }

        .history-search,
        .history-status-filter {
            width: 100%;
            min-width: 100%;
        }

        .history-filter-form .btn {
            flex: 1;
        }
    }

    @media (max-width: 480px) {
        .history-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
