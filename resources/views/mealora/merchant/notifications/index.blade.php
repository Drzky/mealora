
@extends('mealora.merchant.layouts.app')

@section('title', 'Notifikasi Merchant')
@section('page-title', 'Notifikasi')
@section('page-subtitle', 'Pantau informasi terbaru dan aktivitas toko Anda.')

@section('content')

@php
    $notifications = $notifications ?? collect();

    $isPaginator = $notifications instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

    $notificationList = $isPaginator
        ? $notifications->getCollection()
        : collect($notifications);

    $unreadCount = $unreadCount ?? $notificationList->whereNull('read_at')->count();

    $totalCount = $isPaginator
        ? $notifications->total()
        : $notificationList->count();

    $activeTab = request('filter', $tab ?? 'all');

    $filterOptions = [
        'all' => 'Semua',
        'unread' => 'Belum Dibaca',
        'read' => 'Sudah Dibaca',
    ];

    $getNotificationTitle = function ($notification) {
        $data = data_get($notification, 'data', []);

        return data_get($data, 'title')
            ?? data_get($data, 'subject')
            ?? data_get($data, 'notification_title')
            ?? 'Informasi MEALORA';
    };

    $getNotificationMessage = function ($notification) {
        $data = data_get($notification, 'data', []);

        return data_get($data, 'message')
            ?? data_get($data, 'body')
            ?? data_get($data, 'description')
            ?? 'Anda memiliki informasi terbaru dari MEALORA.';
    };

    $getNotificationType = function ($notification) {
        $data = data_get($notification, 'data', []);

        return strtolower(
            (string) (
                data_get($data, 'type')
                ?? data_get($data, 'notification_type')
                ?? class_basename(data_get($notification, 'type', 'general'))
            )
        );
    };

    $getNotificationIcon = function ($type) {
        if (str_contains($type, 'order') || str_contains($type, 'pesanan')) {
            return 'shopping-bag';
        }

        if (str_contains($type, 'payment') || str_contains($type, 'pembayaran')) {
            return 'wallet';
        }

        if (str_contains($type, 'verification') || str_contains($type, 'verifikasi')) {
            return 'shield-check';
        }

        if (str_contains($type, 'product') || str_contains($type, 'produk')) {
            return 'package';
        }

        if (str_contains($type, 'store') || str_contains($type, 'toko')) {
            return 'store';
        }

        return 'bell';
    };

    $getNotificationColor = function ($type) {
        if (str_contains($type, 'order') || str_contains($type, 'pesanan')) {
            return 'blue';
        }

        if (str_contains($type, 'payment') || str_contains($type, 'pembayaran')) {
            return 'green';
        }

        if (str_contains($type, 'verification') || str_contains($type, 'verifikasi')) {
            return 'purple';
        }

        if (str_contains($type, 'product') || str_contains($type, 'produk')) {
            return 'orange';
        }

        return 'gray';
    };
@endphp

{{-- HEADER HALAMAN --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Notifikasi</h1>
        <p class="page-description">
            Semua informasi dan aktivitas terbaru toko Anda dalam satu tempat.
        </p>
    </div>

    <div class="page-actions">
        @if(Route::has('merchant.notifications.read-all') && $unreadCount > 0)
            <form
                action="{{ route('merchant.notifications.read-all') }}"
                method="POST"
                onsubmit="return confirm('Tandai semua notifikasi sebagai sudah dibaca?')"
            >
                @csrf
                @method('PATCH')

                <button type="submit" class="btn btn-secondary">
                    <icon name="check-check" />
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>
</div>

{{-- RINGKASAN --}}
<div class="notification-stats">

    <div class="merchant-card notification-stat-card">
        <div class="notification-stat-icon blue">
            <icon name="bell" />
        </div>

        <div>
            <span>Total Notifikasi</span>
            <strong>{{ number_format($totalCount, 0, ',', '.') }}</strong>
            <small>Notifikasi yang ditampilkan</small>
        </div>
    </div>

    <div class="merchant-card notification-stat-card">
        <div class="notification-stat-icon orange">
            <icon name="bell-ring" />
        </div>

        <div>
            <span>Belum Dibaca</span>
            <strong>{{ number_format($unreadCount, 0, ',', '.') }}</strong>
            <small>Perlu Anda periksa</small>
        </div>
    </div>

    <div class="merchant-card notification-stat-card">
        <div class="notification-stat-icon green">
            <icon name="check-check" />
        </div>

        <div>
            <span>Sudah Dibaca</span>
            <strong>{{ number_format(max(0, $totalCount - $unreadCount), 0, ',', '.') }}</strong>
            <small>Sudah diperiksa</small>
        </div>
    </div>

</div>

{{-- FILTER NOTIFIKASI --}}
<div class="merchant-card notification-filter-card">

    <div class="notification-filter-heading">
        <div>
            <h3>Daftar Notifikasi</h3>
            <p>Kelola informasi terbaru dari aktivitas toko Anda.</p>
        </div>

        <div class="notification-filter-icon">
            <icon name="list-filter" />
        </div>
    </div>

    <div class="notification-tabs">
        @foreach($filterOptions as $key => $label)
            <a
                href="{{ route('merchant.notifications.index', ['filter' => $key]) }}"
                class="notification-tab {{ $activeTab === $key ? 'active' : '' }}"
            >
                {{ $label }}

                @if($key === 'unread' && $unreadCount > 0)
                    <span class="tab-count">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- DAFTAR NOTIFIKASI --}}
    <div class="notification-list">

        @forelse($notificationList as $notification)

            @php
                $type = $getNotificationType($notification);
                $title = $getNotificationTitle($notification);
                $message = $getNotificationMessage($notification);

                $icon = $getNotificationIcon($type);
                $color = $getNotificationColor($type);

                $isRead = !is_null(data_get($notification, 'read_at'));

                $createdAt = data_get($notification, 'created_at');

                $notificationUrl = data_get(
                    $notification,
                    'data.url'
                ) ?? data_get(
                    $notification,
                    'data.action_url'
                );

                $notificationId = data_get($notification, 'id');
            @endphp

            <article class="notification-item {{ $isRead ? 'is-read' : 'is-unread' }}">

                <div class="notification-item-icon {{ $color }}">
                    <icon name="{{ $icon }}" size="lg" />
                </div>

                <div class="notification-item-content">

                    <div class="notification-item-heading">
                        <div class="notification-title-wrapper">
                            <h4>{{ $title }}</h4>

                            @if(!$isRead)
                                <span class="unread-indicator"></span>
                            @endif
                        </div>

                        <span class="notification-time">
                            @if($createdAt)
                                {{ \Illuminate\Support\Carbon::parse($createdAt)->diffForHumans() }}
                            @else
                                -
                            @endif
                        </span>
                    </div>

                    <p class="notification-message">
                        {{ $message }}
                    </p>

                    <div class="notification-item-footer">

                        <div class="notification-metadata">
                            @if($createdAt)
                                <span>
                                    <icon name="calendar-days" />
                                    {{ \Illuminate\Support\Carbon::parse($createdAt)->translatedFormat('d F Y, H:i') }}
                                </span>
                            @endif

                            <span class="notification-read-status {{ $isRead ? 'read' : 'unread' }}">
                                {{ $isRead ? 'Sudah dibaca' : 'Belum dibaca' }}
                            </span>
                        </div>

                        <div class="notification-actions">

                            @if($notificationUrl && \Illuminate\Support\Str::startsWith($notificationUrl, '/'))
                                <a
                                    href="{{ $notificationUrl }}"
                                    class="notification-action-link"
                                >
                                    Lihat Detail
                                    <icon name="arrow-up-right" />
                                </a>
                            @endif

                            @if(!$isRead && Route::has('merchant.notifications.read'))
                                <form
                                    action="{{ route('merchant.notifications.read', $notificationId) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="mark-read-button">
                                        <icon name="check" />
                                        Tandai Dibaca
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>

                </div>

            </article>

        @empty

            <div class="notification-empty">

                <div class="notification-empty-icon">
                    <icon name="bell-off" size="2xl" />
                </div>

                <h3>
                    @if($activeTab === 'unread')
                        Tidak Ada Notifikasi Baru
                    @elseif($activeTab === 'read')
                        Belum Ada Notifikasi Dibaca
                    @else
                        Belum Ada Notifikasi
                    @endif
                </h3>

                <p>
                    @if($activeTab === 'unread')
                        Semua notifikasi sudah Anda periksa.
                    @elseif($activeTab === 'read')
                        Notifikasi yang sudah dibaca akan muncul di sini.
                    @else
                        Informasi aktivitas toko Anda akan ditampilkan di sini.
                    @endif
                </p>

                @if($activeTab !== 'all')
                    <a
                        href="{{ route('merchant.notifications.index', ['filter' => 'all']) }}"
                        class="btn btn-secondary"
                    >
                        Lihat Semua Notifikasi
                    </a>
                @endif

            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    @if($isPaginator && $notifications->hasPages())
        <div class="pagination-wrapper">

            <div class="pagination-info">
                Menampilkan
                <strong>{{ $notifications->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $notifications->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $notifications->total() }}</strong>
                notifikasi.
            </div>

            {{ $notifications->withQueryString()->links() }}

        </div>
    @endif

</div>

@endsection

@push('styles')
<style>
    .notification-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .notification-stat-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
    }

    .notification-stat-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
    }

    .notification-stat-icon.blue {
        color: #246DB5;
        background: #EAF4FF;
    }

    .notification-stat-icon.orange {
        color: #C27A18;
        background: #FFF4E5;
    }

    .notification-stat-icon.green {
        color: #16834D;
        background: #E4F7ED;
    }

    .notification-stat-card span {
        display: block;
        margin-bottom: 5px;
        color: var(--text-muted);
        font-size: 11px;
    }

    .notification-stat-card strong {
        display: block;
        color: var(--navy);
        font-size: 23px;
        font-weight: 800;
    }

    .notification-stat-card small {
        display: block;
        margin-top: 4px;
        color: var(--text-muted);
        font-size: 10px;
    }

    .notification-filter-card {
        padding: 0;
        overflow: hidden;
    }

    .notification-filter-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 22px 24px;
    }

    .notification-filter-heading h3 {
        margin: 0 0 6px;
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
    }

    .notification-filter-heading p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
    }

    .notification-filter-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: var(--primary-dark);
        background: var(--primary-light);
    }

    .notification-tabs {
        display: flex;
        align-items: center;
        gap: 24px;
        padding: 0 24px;
        border-bottom: 1px solid var(--border);
    }

    .notification-tab {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 14px 2px;
        color: var(--text-muted);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .notification-tab.active {
        color: var(--primary-dark);
    }

    .notification-tab.active::after {
        content: "";
        position: absolute;
        right: 0;
        bottom: -1px;
        left: 0;
        height: 3px;
        border-radius: 5px 5px 0 0;
        background: var(--primary);
    }

    .tab-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 19px;
        height: 19px;
        padding: 0 5px;
        border-radius: 20px;
        color: white;
        background: var(--primary);
        font-size: 9px;
    }

    .notification-list {
        padding: 0 24px;
    }

    .notification-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 22px 0;
        border-bottom: 1px solid var(--border);
        transition: background .2s;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item.is-unread {
        position: relative;
    }

    .notification-item.is-unread::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: -24px;
        width: 3px;
        background: var(--primary);
    }

    .notification-item-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
    }

    .notification-item-icon.blue {
        color: #246DB5;
        background: #EAF4FF;
    }

    .notification-item-icon.green {
        color: #16834D;
        background: #E4F7ED;
    }

    .notification-item-icon.purple {
        color: #8056BA;
        background: #F2EAFE;
    }

    .notification-item-icon.orange {
        color: #C27A18;
        background: #FFF4E5;
    }

    .notification-item-icon.gray {
        color: #64748B;
        background: #F0F3F7;
    }

    .notification-item-content {
        flex: 1;
        min-width: 0;
    }

    .notification-item-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
    }

    .notification-title-wrapper {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .notification-title-wrapper h4 {
        margin: 0;
        color: var(--text-primary);
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .is-unread .notification-title-wrapper h4 {
        color: var(--navy);
    }

    .unread-indicator {
        width: 8px;
        height: 8px;
        flex-shrink: 0;
        border-radius: 50%;
        background: var(--primary);
    }

    .notification-time {
        flex-shrink: 0;
        color: var(--text-muted);
        font-size: 10px;
    }

    .notification-message {
        margin: 9px 0 14px;
        color: var(--text-secondary);
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .notification-item-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .notification-metadata {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .notification-metadata > span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--text-muted);
        font-size: 10px;
    }

    .notification-read-status.unread {
        color: #246DB5;
        font-weight: 800;
    }

    .notification-read-status.read {
        color: var(--success);
    }

    .notification-actions {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .notification-actions form {
        margin: 0;
    }

    .notification-action-link,
    .mark-read-button {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 0;
        border: none;
        background: transparent;
        color: var(--primary-dark);
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
    }

    .mark-read-button {
        color: var(--success);
    }

    .notification-action-link:hover,
    .mark-read-button:hover {
        text-decoration: underline;
    }

    .notification-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 65px 20px;
        text-align: center;
    }

    .notification-empty-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 17px;
        border-radius: 22px;
        color: var(--primary-dark);
        background: var(--primary-light);
    }

    .notification-empty h3 {
        margin: 0 0 8px;
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
    }

    .notification-empty p {
        max-width: 400px;
        margin: 0 0 17px;
        color: var(--text-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .pagination-info {
        color: var(--text-muted);
        font-size: 11px;
    }

    .pagination-info strong {
        color: var(--text-primary);
    }

    @media (max-width: 1000px) {
        .notification-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .notification-stat-card:last-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 700px) {
        .notification-stats {
            grid-template-columns: 1fr;
        }

        .notification-stat-card:last-child {
            grid-column: auto;
        }

        .notification-filter-heading {
            padding: 18px;
        }

        .notification-tabs {
            gap: 17px;
            padding: 0 18px;
        }

        .notification-list {
            padding: 0 18px;
        }

        .notification-item.is-unread::before {
            left: -18px;
        }

        .notification-item {
            gap: 11px;
        }

        .notification-item-icon {
            width: 40px;
            height: 40px;
        }

        .notification-item-heading {
            flex-direction: column;
            gap: 6px;
        }

        .notification-item-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush
