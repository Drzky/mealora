
@extends('mealora.customer.layouts.app')

@section('title', 'Notifikasi MEALORA')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    $notificationCollection = method_exists($notifications, 'getCollection')
        ? $notifications->getCollection()
        : collect($notifications);

    $notificationItems = $notificationCollection->map(function ($notification) {

        $data = $notification->data ?? [];

        if ($data instanceof \Illuminate\Support\Collection) {
            $data = $data->toArray();
        }

        $rawType = strtolower((string) data_get($data, 'type', 'general'));

        $typeAliases = [
            'pesanan' => 'order',
            'orders' => 'order',
            'order_status' => 'order',
            'order_update' => 'order',
            'pesanan_baru' => 'order',
            'pesanan_diperbarui' => 'order',

            'pembayaran' => 'payment',
            'payments' => 'payment',
            'payment_status' => 'payment',
            'payment_success' => 'payment',
            'pembayaran_berhasil' => 'payment',

            'voucher' => 'promo',
            'promosi' => 'promo',
            'promotion' => 'promo',
            'discount' => 'promo',

            'pengiriman' => 'driver',
            'delivery' => 'driver',
            'shipping' => 'driver',
            'kurir' => 'driver',
            'driver_update' => 'driver',
        ];

        $type = $typeAliases[$rawType] ?? $rawType;

        if (!in_array($type, ['order', 'payment', 'promo', 'driver'])) {
            $type = 'general';
        }

        $title = data_get($data, 'title', 'Notifikasi MEALORA');
        $message = data_get($data, 'message', 'Ada informasi terbaru untuk akun kamu.');

        $url = data_get($data, 'url');

        /*
        |--------------------------------------------------------------------------
        | FALLBACK LINK BERDASARKAN JENIS NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        if (!$url) {

            $orderId = data_get($data, 'order_id');
            $paymentId = data_get($data, 'payment_id');

            if ($type === 'order' && $orderId) {
                $url = url('/my-orders/' . $orderId);
            } elseif ($type === 'driver' && $orderId) {
                $url = url('/my-orders/' . $orderId . '/tracking');
            } elseif ($type === 'payment' && $paymentId) {
                $url = url('/payments');
            } elseif ($type === 'payment' && $orderId) {
                $url = url('/my-orders/' . $orderId);
            } elseif ($type === 'promo') {
                $url = url('/promo');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ICON DAN WARNA
        |--------------------------------------------------------------------------
        */

        $appearance = [
            'order' => [
                'icon' => 'fa-receipt',
                'label' => 'Pesanan',
            ],
            'payment' => [
                'icon' => 'fa-wallet',
                'label' => 'Pembayaran',
            ],
            'promo' => [
                'icon' => 'fa-tags',
                'label' => 'Promo',
            ],
            'driver' => [
                'icon' => 'fa-motorcycle',
                'label' => 'Driver',
            ],
            'general' => [
                'icon' => 'fa-bell',
                'label' => 'Umum',
            ],
        ];

        return [
            'id' => $notification->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'type_label' => $appearance[$type]['label'],
            'icon' => $appearance[$type]['icon'],
            'url' => $url,
            'created_at' => $notification->created_at,
            'read_at' => $notification->read_at,
            'is_unread' => empty($notification->read_at),
        ];
    });

    /*
    |--------------------------------------------------------------------------
    | SUMMARY
    |--------------------------------------------------------------------------
    */

    $totalNotifications = method_exists($notifications, 'total')
        ? $notifications->total()
        : $notificationCollection->count();

    $unreadCount = $unreadCount ?? $notificationCollection->whereNull('read_at')->count();

    $readCount = max(0, $totalNotifications - $unreadCount);

    $typeCounts = [
        'order' => $notificationItems->where('type', 'order')->count(),
        'payment' => $notificationItems->where('type', 'payment')->count(),
        'promo' => $notificationItems->where('type', 'promo')->count(),
        'driver' => $notificationItems->where('type', 'driver')->count(),
    ];

@endphp

<style>
/* =====================================================
   NOTIFICATION PAGE
===================================================== */

.notification-page {
    max-width: 1150px;
    margin: 0 auto;
    padding-bottom: 45px;
}

.notification-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 24px;
}

.notification-heading h1 {
    font-family: 'Poppins', sans-serif;
    color: #202B45;
    font-size: 26px;
    font-weight: 900;
    margin: 0 0 6px;
}

.notification-heading p {
    color: #8490A5;
    font-size: 12px;
    margin: 0;
}

.notification-count {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #EEF3FF;
    color: #2455D6;
    padding: 10px 15px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

/* SUMMARY */

.notification-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.notification-summary-card {
    background: #fff;
    border: 1px solid #EDF0F6;
    border-radius: 14px;
    padding: 18px;
    display: flex;
    align-items: center;
    gap: 13px;
    box-shadow: 0 4px 18px rgba(28,45,85,.025);
}

.notification-summary-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}

.notification-summary-icon.blue {
    background: #EEF3FF;
    color: #2455D6;
}

.notification-summary-icon.orange {
    background: #FFF5E8;
    color: #F09A24;
}

.notification-summary-icon.green {
    background: #EAF8F1;
    color: #15965A;
}

.notification-summary-card strong {
    display: block;
    font-size: 21px;
    font-weight: 900;
    color: #202B45;
}

.notification-summary-card span {
    color: #8490A5;
    font-size: 10px;
}

/* MAIN CONTAINER */

.notification-container {
    background: #fff;
    border: 1px solid #EDF0F6;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 5px 22px rgba(28,45,85,.035);
}

/* SEARCH */

.notification-search-wrapper {
    padding: 17px 22px;
    border-bottom: 1px solid #F0F2F7;
}

.notification-search {
    display: flex;
    align-items: center;
    gap: 10px;
    border: 1px solid #E8ECF3;
    background: #FAFBFD;
    border-radius: 10px;
    padding: 0 13px;
    height: 43px;
}

.notification-search i {
    color: #A0A9B9;
    font-size: 12px;
}

.notification-search input {
    width: 100%;
    background: transparent;
    border: 0;
    outline: none;
    color: #26334F;
    font-family: inherit;
    font-size: 11px;
}

/* CATEGORY FILTER */

.notification-category-tabs {
    display: flex;
    gap: 8px;
    padding: 17px 22px 12px;
    overflow-x: auto;
}

.notification-category-tab {
    border: 1px solid #E8ECF3;
    background: #fff;
    color: #8490A5;
    border-radius: 9px;
    padding: 9px 13px;
    font-size: 10px;
    font-weight: 800;
    font-family: inherit;
    cursor: pointer;
    white-space: nowrap;
    transition: .2s;
}

.notification-category-tab:hover,
.notification-category-tab.active {
    background: #2455D6;
    border-color: #2455D6;
    color: #fff;
}

.notification-category-tab span {
    margin-left: 4px;
    opacity: .8;
}

/* TOOLBAR */

.notification-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 13px;
    padding: 10px 22px 17px;
    border-bottom: 1px solid #F0F2F7;
}

.notification-tabs {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
}

.notification-tab {
    border: 0;
    background: #F5F7FB;
    color: #8490A5;
    border-radius: 8px;
    padding: 9px 13px;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.notification-tab:hover,
.notification-tab.active {
    background: #EEF3FF;
    color: #2455D6;
}

.mark-all-button {
    border: 0;
    background: transparent;
    color: #2455D6;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.mark-all-button:hover {
    text-decoration: underline;
}

/* NOTIFICATION ITEM */

.notification-list {
    display: flex;
    flex-direction: column;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 20px 22px;
    border-bottom: 1px solid #F0F2F7;
    transition: .2s;
}

.notification-item:last-child {
    border-bottom: 0;
}

.notification-item:hover {
    background: #FAFBFE;
}

.notification-item.unread {
    background: #F8FAFF;
}

.notification-item[hidden] {
    display: none !important;
}

.notification-icon {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 17px;
}

.notification-icon.order {
    background: #EEF3FF;
    color: #2455D6;
}

.notification-icon.payment {
    background: #EAF8F1;
    color: #15965A;
}

.notification-icon.promo {
    background: #FFF3E4;
    color: #ED9624;
}

.notification-icon.driver {
    background: #F2EDFF;
    color: #8055D6;
}

.notification-icon.general {
    background: #F0F2F7;
    color: #64728D;
}

.notification-body {
    flex: 1;
    min-width: 0;
}

.notification-title-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 6px;
}

.notification-title {
    color: #26334F;
    font-size: 13px;
    font-weight: 900;
    margin: 0;
    overflow-wrap: anywhere;
}

.notification-message {
    color: #8490A5;
    font-size: 11px;
    line-height: 1.8;
    margin: 0 0 11px;
    overflow-wrap: anywhere;
}

.notification-time {
    color: #A0A9B9;
    font-size: 10px;
}

.notification-unread-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #2455D6;
    flex-shrink: 0;
    margin-top: 5px;
}

.notification-type-label {
    display: inline-block;
    padding: 5px 8px;
    border-radius: 5px;
    background: #F1F4F9;
    color: #64728D;
    font-size: 9px;
    font-weight: 800;
    margin-bottom: 8px;
}

.notification-actions {
    display: flex;
    align-items: center;
    gap: 13px;
    flex-wrap: wrap;
}

.notification-action-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #2455D6;
    font-size: 10px;
    font-weight: 900;
    text-decoration: none;
}

.notification-action-link:hover {
    text-decoration: underline;
}

.notification-read-form {
    display: inline-flex;
}

.notification-read-button {
    background: none;
    border: 0;
    color: #8490A5;
    font-size: 10px;
    cursor: pointer;
    padding: 0;
    font-family: inherit;
}

.notification-read-button:hover {
    color: #2455D6;
}

/* EMPTY STATE */

.notification-empty {
    padding: 65px 20px;
    text-align: center;
}

.notification-empty-icon {
    width: 75px;
    height: 75px;
    margin: 0 auto 17px;
    border-radius: 50%;
    background: #EEF3FF;
    color: #2455D6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 29px;
}

.notification-empty h3 {
    font-size: 16px;
    font-weight: 900;
    color: #26334F;
    margin: 0 0 7px;
}

.notification-empty p {
    font-size: 11px;
    color: #8490A5;
    margin: 0;
}

.notification-no-results {
    display: none;
    padding: 45px 20px;
    text-align: center;
    color: #8490A5;
    font-size: 11px;
}

.notification-no-results i {
    display: block;
    font-size: 27px;
    margin-bottom: 10px;
    color: #B9C3D4;
}

.notification-pagination {
    padding: 18px 22px;
    border-top: 1px solid #F0F2F7;
}

/* CATEGORY INFORMATION */

.notification-info {
    margin-top: 22px;
    background: #EEF3FF;
    border-radius: 13px;
    padding: 16px 19px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.notification-info i {
    color: #2455D6;
    margin-top: 2px;
}

.notification-info strong {
    display: block;
    color: #2455D6;
    font-size: 11px;
    margin-bottom: 5px;
}

.notification-info p {
    color: #64728D;
    font-size: 10px;
    line-height: 1.7;
    margin: 0;
}

/* RESPONSIVE */

@media(max-width: 700px) {

    .notification-heading {
        flex-direction: column;
        align-items: flex-start;
    }

    .notification-heading h1 {
        font-size: 23px;
    }

    .notification-summary {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .notification-summary-card {
        padding: 13px 15px;
    }

    .notification-search-wrapper {
        padding: 14px;
    }

    .notification-category-tabs {
        padding: 14px 14px 10px;
    }

    .notification-toolbar {
        padding: 10px 14px 14px;
        align-items: flex-start;
        flex-direction: column;
    }

    .notification-item {
        padding: 16px 14px;
        gap: 11px;
    }

    .notification-icon {
        width: 39px;
        height: 39px;
        font-size: 15px;
    }

    .notification-title {
        font-size: 12px;
    }

    .notification-title-row {
        gap: 5px;
    }

    .notification-message {
        font-size: 10px;
    }

    .notification-info {
        padding: 14px;
    }
}
</style>

<div class="notification-page">

    {{-- =================================================
         HEADER
    ================================================== --}}

    <div class="notification-heading">

        <div>
            <h1>Notifikasi</h1>

            <p>
                Pantau pesanan, pembayaran, promo, dan perjalanan driver kamu.
            </p>
        </div>

        <div class="notification-count">
            <i class="fas fa-bell"></i>
            <span>{{ $unreadCount }} Belum Dibaca</span>
        </div>

    </div>

    {{-- =================================================
         SUMMARY
    ================================================== --}}

    <div class="notification-summary">

        <div class="notification-summary-card">

            <div class="notification-summary-icon blue">
                <i class="fas fa-bell"></i>
            </div>

            <div>
                <strong>{{ $totalNotifications }}</strong>
                <span>Total Notifikasi</span>
            </div>

        </div>

        <div class="notification-summary-card">

            <div class="notification-summary-icon orange">
                <i class="fas fa-envelope"></i>
            </div>

            <div>
                <strong>{{ $unreadCount }}</strong>
                <span>Belum Dibaca</span>
            </div>

        </div>

        <div class="notification-summary-card">

            <div class="notification-summary-icon green">
                <i class="fas fa-envelope-open"></i>
            </div>

            <div>
                <strong>{{ $readCount }}</strong>
                <span>Sudah Dibaca</span>
            </div>

        </div>

    </div>

    {{-- =================================================
         MAIN NOTIFICATION CONTAINER
    ================================================== --}}

    <div class="notification-container">

        {{-- SEARCH --}}

        <div class="notification-search-wrapper">

            <div class="notification-search">

                <i class="fas fa-search"></i>

                <input type="text"
                       id="notificationSearch"
                       placeholder="Cari notifikasi pesanan, pembayaran, promo...">

            </div>

        </div>

        {{-- CATEGORY FILTER --}}

        <div class="notification-category-tabs">

            <button type="button"
                    class="notification-category-tab active"
                    data-category="all">
                <i class="fas fa-layer-group"></i>
                Semua
            </button>

            <button type="button"
                    class="notification-category-tab"
                    data-category="order">
                <i class="fas fa-receipt"></i>
                Pesanan
                <span>{{ $typeCounts['order'] }}</span>
            </button>

            <button type="button"
                    class="notification-category-tab"
                    data-category="payment">
                <i class="fas fa-wallet"></i>
                Pembayaran
                <span>{{ $typeCounts['payment'] }}</span>
            </button>

            <button type="button"
                    class="notification-category-tab"
                    data-category="promo">
                <i class="fas fa-tags"></i>
                Promo
                <span>{{ $typeCounts['promo'] }}</span>
            </button>

            <button type="button"
                    class="notification-category-tab"
                    data-category="driver">
                <i class="fas fa-motorcycle"></i>
                Driver
                <span>{{ $typeCounts['driver'] }}</span>
            </button>

        </div>

        {{-- STATUS FILTER AND MARK ALL --}}

        <div class="notification-toolbar">

            <div class="notification-tabs">

                <button type="button"
                        class="notification-tab active"
                        data-status="all">
                    Semua
                </button>

                <button type="button"
                        class="notification-tab"
                        data-status="unread">
                    Belum Dibaca
                </button>

                <button type="button"
                        class="notification-tab"
                        data-status="read">
                    Sudah Dibaca
                </button>

            </div>

            @if($unreadCount > 0)

                <form action="{{ url('/notifications/read-all') }}"
                      method="POST"
                      onsubmit="return confirm('Tandai semua notifikasi sebagai sudah dibaca?')">

                    @csrf

                    <button type="submit" class="mark-all-button">
                        <i class="fas fa-check-double"></i>
                        Tandai Semua Dibaca
                    </button>

                </form>

            @endif

        </div>

        {{-- NOTIFICATION LIST --}}

        <div class="notification-list" id="notificationList">

            @forelse($notificationItems as $notification)

                <article
                    class="notification-item {{ $notification['is_unread'] ? 'unread' : '' }}"
                    data-status="{{ $notification['is_unread'] ? 'unread' : 'read' }}"
                    data-type="{{ $notification['type'] }}"
                    data-search="{{ strtolower($notification['title'].' '.$notification['message'].' '.$notification['type_label']) }}"
                >

                    {{-- ICON --}}

                    <div class="notification-icon {{ $notification['type'] }}">
                        <i class="fas {{ $notification['icon'] }}"></i>
                    </div>

                    {{-- BODY --}}

                    <div class="notification-body">

                        <div class="notification-title-row">

                            <h3 class="notification-title">
                                {{ $notification['title'] }}
                            </h3>

                            @if($notification['is_unread'])
                                <span class="notification-unread-dot"
                                      title="Belum dibaca"></span>
                            @endif

                        </div>

                        <span class="notification-type-label">
                            {{ $notification['type_label'] }}
                        </span>

                        <p class="notification-message">
                            {{ $notification['message'] }}
                        </p>

                        <div class="notification-actions">

                            <span class="notification-time">
                                <i class="far fa-clock"></i>

                                {{ $notification['created_at']
                                    ? $notification['created_at']->diffForHumans()
                                    : '-' }}
                            </span>

                            @if($notification['url'])

                                <a href="{{ $notification['url'] }}"
                                   class="notification-action-link">

                                    Lihat Detail
                                    <i class="fas fa-arrow-right"></i>

                                </a>

                            @endif

                            @if($notification['is_unread'])

                                <form
                                    action="{{ url('/notifications/'.$notification['id'].'/read') }}"
                                    method="POST"
                                    class="notification-read-form"
                                >

                                    @csrf

                                    <button type="submit"
                                            class="notification-read-button">
                                        <i class="fas fa-check"></i>
                                        Tandai Dibaca
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="notification-empty">

                    <div class="notification-empty-icon">
                        <i class="far fa-bell-slash"></i>
                    </div>

                    <h3>Belum Ada Notifikasi</h3>

                    <p>
                        Informasi pesanan, pembayaran, promo, dan driver
                        akan muncul di halaman ini.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- NO SEARCH RESULTS --}}

        <div class="notification-no-results" id="notificationNoResults">

            <i class="fas fa-search"></i>

            <strong>Notifikasi tidak ditemukan.</strong>

            <p>Coba gunakan kata kunci atau filter yang berbeda.</p>

        </div>

        {{-- PAGINATION --}}

        @if(method_exists($notifications, 'links') && $notifications->hasPages())

            <div class="notification-pagination">
                {{ $notifications->links() }}
            </div>

        @endif

    </div>

    {{-- =================================================
         INFORMATION
    ================================================== --}}

    <div class="notification-info">

        <i class="fas fa-info-circle"></i>

        <div>

            <strong>Informasi Notifikasi MEALORA</strong>

            <p>
                Pastikan kamu selalu memeriksa pembaruan status pesanan,
                konfirmasi pembayaran, informasi voucher, serta perjalanan
                driver agar pengalaman pemesanan makanan tetap nyaman.
            </p>

        </div>

    </div>

</div>

{{-- =====================================================
     JAVASCRIPT FILTER DAN SEARCH
===================================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const categoryTabs = document.querySelectorAll('.notification-category-tab');
    const statusTabs = document.querySelectorAll('.notification-tab');
    const notificationItems = document.querySelectorAll('.notification-item');

    const searchInput = document.getElementById('notificationSearch');
    const noResults = document.getElementById('notificationNoResults');

    let selectedCategory = 'all';
    let selectedStatus = 'all';
    let searchKeyword = '';

    function filterNotifications() {

        let visibleCount = 0;

        notificationItems.forEach(function (item) {

            const type = item.dataset.type;
            const status = item.dataset.status;
            const searchText = item.dataset.search || '';

            const categoryMatch =
                selectedCategory === 'all' || type === selectedCategory;

            const statusMatch =
                selectedStatus === 'all' || status === selectedStatus;

            const searchMatch =
                searchText.includes(searchKeyword);

            const shouldShow =
                categoryMatch && statusMatch && searchMatch;

            item.hidden = !shouldShow;

            if (shouldShow) {
                visibleCount++;
            }

        });

        if (noResults) {
            noResults.style.display =
                visibleCount === 0 ? 'block' : 'none';
        }

    }

    // CATEGORY FILTER

    categoryTabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            categoryTabs.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            selectedCategory = this.dataset.category;

            filterNotifications();

        });

    });

    // READ STATUS FILTER

    statusTabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            statusTabs.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            selectedStatus = this.dataset.status;

            filterNotifications();

        });

    });

    // SEARCH

    if (searchInput) {

        searchInput.addEventListener('input', function () {

            searchKeyword = this.value.trim().toLowerCase();

            filterNotifications();

        });

    }

});
</script>

@endsection
