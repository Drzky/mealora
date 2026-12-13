
@extends('mealora.merchant.layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', 'Riwayat transaksi dan pembayaran toko Anda.')

@section('content')

@php
    $merchant = auth()->user()?->merchant;

    $isPaginator = $orders instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

    $transactionList = $isPaginator
        ? $orders->getCollection()
        : collect($orders ?? []);

    $totalTransactions = $isPaginator
        ? $orders->total()
        : $transactionList->count();

    $totalRevenue = $transactionList->sum(function ($order) {
        return (float) ($order->merchant_amount ?? 0);
    });

    $startDate = request('start_date');
    $endDate = request('end_date');
    $keyword = request('search');

    $startNumber = $isPaginator
        ? ($orders->firstItem() ?? 0)
        : 1;
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Detail Transaksi</h1>
        <p class="page-description">
            Pantau seluruh transaksi dan pendapatan dari
            {{ $merchant?->store_name ?? 'toko Anda' }}.
        </p>
    </div>

    <div class="page-actions">
        <a href="{{ route('merchant.reports.index') }}" class="btn btn-outline">
            <span>←</span>
            Kembali ke Laporan
        </a>
    </div>
</div>

{{-- RINGKASAN TRANSAKSI --}}
<div class="stats-grid">
    <x-mealora.merchant.stat-card
        title="Total Transaksi"
        :value="number_format($totalTransactions, 0, ',', '.')"
        description="Jumlah transaksi sesuai filter"
        icon="receipt"
        color="blue"
    />

    <x-mealora.merchant.stat-card
        title="Pendapatan Halaman Ini"
        :value="'Rp' . number_format($totalRevenue, 0, ',', '.')"
        description="Akumulasi pendapatan data halaman ini"
        icon="wallet"
        color="green"
    />
</div>

{{-- FILTER TRANSAKSI --}}
<div class="merchant-card">
    <div class="merchant-card-header">
        <div>
            <h3>Filter Transaksi</h3>
            <p class="text-muted">
                Cari transaksi berdasarkan pelanggan atau rentang tanggal.
            </p>
        </div>
    </div>

    <form
        action="{{ route('merchant.reports.transactions') }}"
        method="GET"
        class="filter-bar transaction-filter"
    >
        <div class="form-group filter-search">
            <label for="search" class="form-label">Cari Transaksi</label>
            <input
                type="text"
                name="search"
                id="search"
                class="form-control"
                value="{{ $keyword }}"
                placeholder="Nama pelanggan atau nomor pesanan"
            >
        </div>

        <div class="form-group">
            <label for="start_date" class="form-label">Dari Tanggal</label>
            <input
                type="date"
                name="start_date"
                id="start_date"
                class="form-control"
                value="{{ $startDate }}"
            >
        </div>

        <div class="form-group">
            <label for="end_date" class="form-label">Sampai Tanggal</label>
            <input
                type="date"
                name="end_date"
                id="end_date"
                class="form-control"
                value="{{ $endDate }}"
                min="{{ $startDate }}"
            >
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <icon name="search" />
                Terapkan
            </button>

            <a
                href="{{ route('merchant.reports.transactions') }}"
                class="btn btn-secondary"
            >
                Reset
            </a>
        </div>
    </form>
</div>

{{-- TABEL TRANSAKSI --}}
<div class="merchant-card transaction-table-card">

    <div class="merchant-card-header">
        <div>
            <h3>Riwayat Transaksi</h3>
            <p class="text-muted">
                {{ number_format($totalTransactions, 0, ',', '.') }}
                transaksi ditemukan.
            </p>
        </div>
    </div>

    <div class="table-container">
        <table class="merchant-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal Pembayaran</th>
                    <th>Metode Pembayaran</th>
                    <th>Pendapatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactionList as $index => $order)

                    @php
                        $payments = $order->payments ?? collect();

                        $payment = $payments
                            ->whereNotNull('paid_at')
                            ->sortByDesc('paid_at')
                            ->first();

                        $orderNumber = $order->order_number
                            ?? $order->invoice_number
                            ?? ('ORD-' . $order->id);

                        $customerName = $order->user?->name
                            ?? $order->recipient_name
                            ?? 'Pelanggan';

                        $paidDate = $payment?->paid_at
                            ?? $order->created_at;

                        $income = (float) ($order->merchant_amount ?? 0);

                        $rowNumber = $startNumber + $index;

                        $paymentMethod = $payment?->payment_method;

                        $paymentMethodLabel = $paymentMethod
                            ? ucwords(str_replace('_', ' ', $paymentMethod))
                            : '-';
                    @endphp

                    <tr>
                        <td>
                            {{ $rowNumber }}
                        </td>

                        <td>
                            <span class="order-number">
                                {{ $orderNumber }}
                            </span>
                        </td>

                        <td>
                            <div class="customer-cell">
                                <div class="customer-avatar">
                                    {{ strtoupper(substr($customerName, 0, 1)) }}
                                </div>

                                <div>
                                    <strong>{{ $customerName }}</strong>
                                    <small>
                                        {{ $order->user?->email ?? '-' }}
                                    </small>
                                </div>
                            </div>
                        </td>

                        <td>
                            @if($paidDate)
                                <div class="date-cell">
                                    <strong>
                                        {{ \Illuminate\Support\Carbon::parse($paidDate)->format('d M Y') }}
                                    </strong>
                                    <small>
                                        {{ \Illuminate\Support\Carbon::parse($paidDate)->format('H:i') }}
                                    </small>
                                </div>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            {{ $paymentMethodLabel }}
                        </td>

                        <td>
                            <strong class="text-success">
                                Rp{{ number_format($income, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            @if($payment)
                                <x-mealora.merchant.status-badge
                                    status="paid"
                                    type="payment"
                                />
                            @else
                                <x-mealora.merchant.status-badge
                                    status="pending"
                                    type="payment"
                                />
                            @endif
                        </td>

                        <td>
                            @if(Route::has('merchant.orders.show'))
                                <a
                                    href="{{ route('merchant.orders.show', $order->id) }}"
                                    class="btn btn-sm btn-secondary"
                                    title="Lihat detail pesanan"
                                >
                                    <icon name="eye" />
                                    Detail
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <icon name="receipt" size="2xl" />
                                </div>

                                <h3>Belum Ada Transaksi</h3>

                                <p>
                                    Belum ada transaksi yang sesuai dengan
                                    pencarian atau filter tanggal Anda.
                                </p>

                                @if($keyword || $startDate || $endDate)
                                    <a
                                        href="{{ route('merchant.reports.transactions') }}"
                                        class="btn btn-primary"
                                    >
                                        Reset Filter
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($isPaginator && $orders->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Menampilkan
                <strong>{{ $orders->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $orders->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $orders->total() }}</strong>
                transaksi.
            </div>

            {{ $orders->withQueryString()->links() }}
        </div>
    @endif

</div>

@endsection

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .transaction-filter {
        display: grid;
        grid-template-columns: minmax(220px, 1.5fr) minmax(150px, 1fr) minmax(150px, 1fr) auto;
        align-items: end;
        gap: 14px;
        padding: 0;
        background: transparent;
        border: 0;
    }

    .transaction-filter .form-group {
        margin-bottom: 0;
        min-width: 0;
    }

    .filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 0;
    }

    .filter-actions .btn {
        white-space: nowrap;
    }

    .transaction-table-card {
        margin-top: 24px;
    }

    .order-number {
        color: var(--primary-dark);
        font-weight: 700;
        white-space: nowrap;
    }

    .customer-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 160px;
    }

    .customer-avatar {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        color: var(--primary-dark);
        background: var(--primary-light);
        font-size: 13px;
        font-weight: 800;
    }

    .customer-cell strong,
    .date-cell strong {
        display: block;
        color: var(--text-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .customer-cell small,
    .date-cell small {
        display: block;
        margin-top: 4px;
        color: var(--text-muted);
        font-size: 10px;
    }

    .date-cell {
        min-width: 95px;
    }

    .text-success {
        color: var(--success) !important;
    }

    .empty-state {
        padding: 45px 20px;
        text-align: center;
    }

    .empty-state-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 16px;
        color: var(--primary);
        background: var(--primary-light);
    }

    .empty-state h3 {
        margin-bottom: 7px;
        color: var(--text-primary);
        font-size: 15px;
    }

    .empty-state p {
        margin-bottom: 16px;
        color: var(--text-muted);
        font-size: 12px;
    }

    .pagination-info {
        color: var(--text-muted);
        font-size: 12px;
    }

    .pagination-info strong {
        color: var(--text-primary);
    }

    @media (max-width: 1100px) {
        .transaction-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-search {
            grid-column: span 2;
        }

        .filter-actions {
            grid-column: span 2;
        }
    }

    @media (max-width: 700px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .transaction-filter {
            grid-template-columns: 1fr;
        }

        .filter-search,
        .filter-actions {
            grid-column: auto;
        }

        .filter-actions {
            flex-wrap: wrap;
        }

        .filter-actions .btn {
            flex: 1;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');

        if (!startDate || !endDate) {
            return;
        }

        startDate.addEventListener('change', function () {
            endDate.min = this.value;

            if (endDate.value && endDate.value < this.value) {
                endDate.value = this.value;
            }
        });
    });
</script>
@endpush
