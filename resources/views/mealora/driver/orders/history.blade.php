
@extends('mealora.driver.layouts.app')

@section('title', 'Riwayat Pengantaran')
@section('page-heading', 'Riwayat Pengantaran')

@section('content')

@php
    $rupiah = fn ($nominal) => 'Rp ' . number_format((float) $nominal, 0, ',', '.');

    $statusLabels = [
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'rejected' => 'Ditolak',
    ];

    // Mengambil total dari seluruh riwayat, bukan hanya halaman aktif.
    $completedCount = $summary['completed'] ?? 0;
    $cancelledCount = $summary['cancelled'] ?? 0;
    $rejectedCount = $summary['rejected'] ?? 0;
@endphp

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Riwayat Pengantaran</h1>
        <p class="page-description">
            Pantau seluruh aktivitas pengantaran yang pernah kamu tangani.
        </p>
    </div>

    <a href="{{ route('driver.dashboard') }}" class="btn btn-secondary">
        ← Kembali ke Dashboard
    </a>
</div>

{{-- SUMMARY --}}
<div class="history-summary-grid">

    <div class="history-summary-card">
        <div class="history-summary-icon green">✓</div>
        <div>
            <span>Pengantaran Selesai</span>
            <h3>{{ number_format($completedCount) }}</h3>
        </div>
    </div>

    <div class="history-summary-card">
        <div class="history-summary-icon red">×</div>
        <div>
            <span>Dibatalkan</span>
            <h3>{{ number_format($cancelledCount) }}</h3>
        </div>
    </div>

    <div class="history-summary-card">
        <div class="history-summary-icon orange">!</div>
        <div>
            <span>Ditolak</span>
            <h3>{{ number_format($rejectedCount) }}</h3>
        </div>
    </div>

</div>

{{-- HISTORY TABLE --}}
<div class="driver-card history-section">

    <div class="driver-card-header">
        <div>
            <h3 class="driver-card-title">Daftar Riwayat Pesanan</h3>
            <p class="driver-card-description">
                Riwayat pesanan berdasarkan aktivitas terbaru.
            </p>
        </div>

        <span class="status-badge status-info">
            {{ number_format($orders->total()) }} Total Riwayat
        </span>
    </div>

    @if($orders->count() > 0)

        <div class="table-container">

            <table class="driver-table">
                <thead>
                    <tr>
                        <th>ID PESANAN</th>
                        <th>MERCHANT</th>
                        <th>CUSTOMER</th>
                        <th>TANGGAL</th>
                        <th>ONGKIR</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($orders as $order)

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
                                {{ $order->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $order->updated_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td>
                                {{ $rupiah($order->shipping_fee ?? 0) }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $order->status }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('driver.orders.show', $order->id) }}"
                                   class="btn btn-secondary btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @endforeach

                </tbody>
            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="pagination-wrapper">

            <div class="pagination-info">
                Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }}
                dari {{ $orders->total() }} riwayat pesanan
            </div>

            {{ $orders->links() }}

        </div>

    @else

        <div class="empty-state">

            <div class="empty-state-icon">📋</div>

            <h4 class="empty-state-title">
                Belum Ada Riwayat Pengantaran
            </h4>

            <p class="empty-state-description">
                Pesanan yang sudah selesai atau memiliki status akhir
                akan ditampilkan di halaman ini.
            </p>

            <a href="{{ route('driver.orders.index') }}"
               class="btn btn-primary mt-3">
                Lihat Pesanan
            </a>

        </div>

    @endif

</div>

{{-- INFORMATION --}}
<div class="history-information">
    <span class="history-information-icon">ℹ️</span>

    <div>
        <strong>Informasi Riwayat</strong>
        <p>
            Riwayat ditampilkan berdasarkan pesanan yang terhubung
            dengan akun Driver. Data akan diperbarui ketika status
            pesanan berubah.
        </p>
    </div>
</div>

@endsection

@push('styles')
<style>
    .history-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .history-summary-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 100px;
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: #FFFFFF;
        box-shadow: var(--shadow);
    }

    .history-summary-icon {
        display: flex;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
        font-weight: 800;
    }

    .history-summary-icon.green {
        color: var(--success);
        background: var(--success-light);
    }

    .history-summary-icon.red {
        color: var(--danger);
        background: var(--danger-light);
    }

    .history-summary-icon.orange {
        color: var(--warning);
        background: var(--warning-light);
    }

    .history-summary-card span {
        color: var(--text-secondary);
        font-size: 10px;
    }

    .history-summary-card h3 {
        margin-top: 7px;
        color: var(--navy);
        font-size: 22px;
        font-weight: 850;
    }

    .history-section {
        margin-bottom: 20px;
    }

    .history-information {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border: 1px solid #D7EAFE;
        border-radius: 10px;
        color: #3478B4;
        background: #EEF7FF;
    }

    .history-information-icon {
        font-size: 19px;
    }

    .history-information strong {
        font-size: 11px;
    }

    .history-information p {
        margin-top: 5px;
        font-size: 10px;
        line-height: 1.7;
    }

    @media (max-width: 768px) {
        .history-summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
