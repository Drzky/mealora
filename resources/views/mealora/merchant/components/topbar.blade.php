
@php
    use Illuminate\Support\Facades\Route;

    $topbarUser = auth()->user();
    $topbarMerchant = $topbarUser?->merchant;

    $topbarUserName = $topbarUser?->name ?? 'Merchant';
    $topbarStoreName = $topbarMerchant?->store_name ?? 'Toko MEALORA';

    $topbarInitial = strtoupper(
        mb_substr($topbarUserName, 0, 1)
    );

    $topbarStoreInitial = strtoupper(
        mb_substr($topbarStoreName, 0, 1)
    );

    $topbarCurrentRoute = request()->route()?->getName() ?? '';

    $topbarUnreadCount = $unreadNotificationsCount
        ?? (isset($notifications) && method_exists($notifications, 'where')
            ? $notifications->where('read_at', null)->count()
            : 0);

    $topbarUnreadCount = (int) $topbarUnreadCount;

    $topbarIsOpen = (bool) ($topbarMerchant?->is_open ?? false);

    $topbarHour = now()->hour;

    if ($topbarHour >= 5 && $topbarHour < 11) {
        $topbarGreeting = 'Selamat pagi';
        $topbarGreetingIcon = '☀️';
    } elseif ($topbarHour >= 11 && $topbarHour < 15) {
        $topbarGreeting = 'Selamat siang';
        $topbarGreetingIcon = '🌤️';
    } elseif ($topbarHour >= 15 && $topbarHour < 18) {
        $topbarGreeting = 'Selamat sore';
        $topbarGreetingIcon = '🌇';
    } else {
        $topbarGreeting = 'Selamat malam';
        $topbarGreetingIcon = '🌙';
    }

    $topbarBreadcrumbs = [
        'merchant.dashboard' => [
            'title' => 'Dashboard',
            'parent' => 'Beranda',
        ],
        'merchant.orders.index' => [
            'title' => 'Pesanan Masuk',
            'parent' => 'Manajemen Pesanan',
        ],
        'merchant.orders.show' => [
            'title' => 'Detail Pesanan',
            'parent' => 'Manajemen Pesanan',
        ],
        'merchant.orders.history' => [
            'title' => 'Riwayat Pesanan',
            'parent' => 'Manajemen Pesanan',
        ],
        'merchant.products.index' => [
            'title' => 'Daftar Menu',
            'parent' => 'Manajemen Menu',
        ],
        'merchant.products.create' => [
            'title' => 'Tambah Menu',
            'parent' => 'Manajemen Menu',
        ],
        'merchant.products.edit' => [
            'title' => 'Edit Menu',
            'parent' => 'Manajemen Menu',
        ],
        'merchant.products.show' => [
            'title' => 'Detail Menu',
            'parent' => 'Manajemen Menu',
        ],
        'merchant.categories.index' => [
            'title' => 'Kategori Menu',
            'parent' => 'Manajemen Menu',
        ],
        'merchant.reports.index' => [
            'title' => 'Ringkasan Laporan',
            'parent' => 'Analisis Bisnis',
        ],
        'merchant.reports.transactions' => [
            'title' => 'Transaksi',
            'parent' => 'Analisis Bisnis',
        ],
        'merchant.profile.index' => [
            'title' => 'Profil Merchant',
            'parent' => 'Pengaturan',
        ],
        'merchant.profile.edit' => [
            'title' => 'Edit Profil',
            'parent' => 'Pengaturan',
        ],
        'merchant.store.edit' => [
            'title' => 'Pengaturan Toko',
            'parent' => 'Pengaturan',
        ],
        'merchant.notifications.index' => [
            'title' => 'Notifikasi',
            'parent' => 'Informasi',
        ],
        'merchant.verification.status' => [
            'title' => 'Status Verifikasi',
            'parent' => 'Akun Merchant',
        ],
    ];

    $topbarPage = $topbarBreadcrumbs[$topbarCurrentRoute] ?? [
        'title' => 'Merchant Center',
        'parent' => 'MEALORA',
    ];

    $topbarPageTitle = trim($__env->yieldContent('page-title'))
        ?: $topbarPage['title'];

    $topbarPageSubtitle = trim($__env->yieldContent('page-subtitle'));

    $topbarCanAddProduct = Route::has('merchant.products.create');
    $topbarCanViewNotifications = Route::has('merchant.notifications.index');
    $topbarCanViewProfile = Route::has('merchant.profile.index');
    $topbarCanEditStore = Route::has('merchant.store.edit');
@endphp

<header class="merchant-topbar">

    {{-- BAGIAN KIRI --}}
    <div class="topbar-left">

        <div class="topbar-heading-group">

            <div class="topbar-breadcrumb">
                <span class="breadcrumb-home">MEALORA</span>
                <span class="breadcrumb-separator">/</span>
                <span class="breadcrumb-parent">
                    {{ $topbarPage['parent'] }}
                </span>
                <span class="breadcrumb-separator">/</span>
                <span class="breadcrumb-current">
                    {{ $topbarPageTitle }}
                </span>
            </div>

            <div class="topbar-title-row">
                <h1 class="topbar-title">
                    {{ $topbarPageTitle }}
                </h1>

                <span class="topbar-title-dot"></span>

                <span class="topbar-merchant-label">
                    Merchant Center
                </span>
            </div>

            <p class="topbar-subtitle">
                @if($topbarPageSubtitle)
                    {{ $topbarPageSubtitle }}
                @else
                    {{ $topbarGreeting }}, {{ $topbarUserName }}!
                    {{ $topbarGreetingIcon }}
                    Kelola bisnis dan pesanan tokomu hari ini.
                @endif
            </p>

        </div>

    </div>


    {{-- BAGIAN KANAN --}}
    <div class="topbar-right">

        {{-- TANGGAL --}}
        <div class="topbar-date-card">
            <div class="topbar-date-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="5" width="18" height="16" rx="3"
                        stroke="currentColor" stroke-width="1.7"/>
                    <path d="M16 3V7M8 3V7M3 10H21"
                        stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round"/>
                    <path d="M8 14H8.01M12 14H12.01M16 14H16.01M8 17H8.01M12 17H12.01"
                        stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round"/>
                </svg>
            </div>

            <div class="topbar-date-info">
                <span class="topbar-date-label">Hari ini</span>
                <strong class="topbar-date">
                    {{ now()->locale('id')->translatedFormat('d M Y') }}
                </strong>
            </div>
        </div>


        {{-- TOMBOL TAMBAH MENU --}}
        @if($topbarCanAddProduct)
            <a href="{{ route('merchant.products.create') }}"
               class="topbar-add-button">

                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 5V19M5 12H19"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"/>
                </svg>

                <span>Tambah Menu</span>
            </a>
        @endif


        {{-- NOTIFIKASI --}}
        @if($topbarCanViewNotifications)
            <a href="{{ route('merchant.notifications.index') }}"
               class="topbar-icon-button topbar-notification"
               aria-label="Buka notifikasi"
               title="Notifikasi">

                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M18 8C18 4.686 15.314 2 12 2C8.686 2 6 4.686 6 8C6 15 3 15 3 17H21C21 15 18 15 18 8Z"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linejoin="round"/>
                    <path d="M10 21H14"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"/>
                </svg>

                @if($topbarUnreadCount > 0)
                    <span class="topbar-notification-count">
                        {{ $topbarUnreadCount > 99 ? '99+' : $topbarUnreadCount }}
                    </span>
                @endif

            </a>
        @endif


        {{-- PEMISAH --}}
        <div class="topbar-divider"></div>


        {{-- PROFIL MERCHANT --}}
        <div class="topbar-profile-wrapper" id="merchantProfileWrapper">

            <button type="button"
                    class="topbar-profile-button"
                    id="merchantProfileButton"
                    aria-expanded="false"
                    aria-controls="merchantProfileDropdown">

                <div class="topbar-profile-avatar">
                    @if($topbarMerchant?->logo)
                        <img
                            src="{{ asset('storage/' . $topbarMerchant->logo) }}"
                            alt="Logo {{ $topbarStoreName }}"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <span class="topbar-avatar-fallback" style="display:none;">
                            {{ $topbarStoreInitial }}
                        </span>
                    @else
                        <span class="topbar-avatar-fallback">
                            {{ $topbarStoreInitial }}
                        </span>
                    @endif
                </div>

                <div class="topbar-profile-info">
                    <strong>{{ $topbarStoreName }}</strong>
                    <span>
                        <i class="topbar-status-dot {{ $topbarIsOpen ? 'is-open' : 'is-closed' }}"></i>
                        {{ $topbarIsOpen ? 'Toko Buka' : 'Toko Tutup' }}
                    </span>
                </div>

                <svg class="topbar-chevron" viewBox="0 0 24 24" fill="none">
                    <path d="M7 10L12 15L17 10"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                </svg>

            </button>


            {{-- DROPDOWN PROFIL --}}
            <div class="topbar-profile-dropdown"
                 id="merchantProfileDropdown">

                <div class="dropdown-profile-header">

                    <div class="dropdown-avatar">
                        {{ $topbarInitial }}
                    </div>

                    <div class="dropdown-profile-detail">
                        <strong>{{ $topbarUserName }}</strong>
                        <span>{{ $topbarUser?->email }}</span>
                        <small>{{ $topbarStoreName }}</small>
                    </div>

                </div>


                <div class="dropdown-divider"></div>


                <div class="dropdown-menu-list">

                    @if($topbarCanViewProfile)
                        <a href="{{ route('merchant.profile.index') }}"
                           class="dropdown-menu-item">

                            <span class="dropdown-menu-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="8" r="4"
                                        stroke="currentColor" stroke-width="1.7"/>
                                    <path d="M4 21C4 17.134 7.582 14 12 14C16.418 14 20 17.134 20 21"
                                        stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round"/>
                                </svg>
                            </span>

                            <span>Profil Merchant</span>
                        </a>
                    @endif


                    @if($topbarCanEditStore)
                        <a href="{{ route('merchant.store.edit') }}"
                           class="dropdown-menu-item">

                            <span class="dropdown-menu-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M3 10L5 3H19L21 10"
                                        stroke="currentColor" stroke-width="1.7"
                                        stroke-linejoin="round"/>
                                    <path d="M4 10V20H20V10"
                                        stroke="currentColor" stroke-width="1.7"
                                        stroke-linejoin="round"/>
                                    <path d="M9 20V14H15V20"
                                        stroke="currentColor" stroke-width="1.7"
                                        stroke-linejoin="round"/>
                                </svg>
                            </span>

                            <span>Pengaturan Toko</span>
                        </a>
                    @endif


                    @if($topbarCanViewNotifications)
                        <a href="{{ route('merchant.notifications.index') }}"
                           class="dropdown-menu-item">

                            <span class="dropdown-menu-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M18 8C18 4.686 15.314 2 12 2C8.686 2 6 4.686 6 8C6 15 3 15 3 17H21C21 15 18 15 18 8Z"
                                        stroke="currentColor" stroke-width="1.7"
                                        stroke-linejoin="round"/>
                                    <path d="M10 21H14"
                                        stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round"/>
                                </svg>
                            </span>

                            <span>Notifikasi</span>

                            @if($topbarUnreadCount > 0)
                                <span class="dropdown-notification-count">
                                    {{ $topbarUnreadCount > 99 ? '99+' : $topbarUnreadCount }}
                                </span>
                            @endif
                        </a>
                    @endif

                </div>


                <div class="dropdown-divider"></div>


                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="dropdown-logout-button">

                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M10 17L15 12L10 7M15 12H3"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                            <path d="M12 3H19C20.105 3 21 3.895 21 5V19C21 20.105 20.105 21 19 21H12"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"/>
                        </svg>

                        <span>Keluar dari Akun</span>

                    </button>
                </form>

            </div>

        </div>

    </div>

</header>


<style>
/* =========================================================
   MEALORA MERCHANT TOPBAR
   Royal Blue Dynamic 3D Design
========================================================= */

.merchant-topbar {
    min-height: 76px;
    width: 100%;
    padding: 12px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    background: rgba(255,255,255,.96);
    border-bottom: 1px solid #E8EEF7;
    box-shadow: 0 4px 18px rgba(28,66,112,.035);
    position: sticky;
    top: 0;
    z-index: 100;
    box-sizing: border-box;
}

.topbar-left {
    min-width: 0;
    flex: 1;
}

.topbar-heading-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.topbar-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #94A3B8;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: .35px;
    white-space: nowrap;
}

.breadcrumb-home {
    color: #398FE0;
    font-weight: 800;
}

.breadcrumb-separator {
    color: #CBD5E1;
}

.breadcrumb-parent {
    color: #94A3B8;
}

.breadcrumb-current {
    color: #52647C;
    font-weight: 700;
}

.topbar-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
}

.topbar-title {
    margin: 0;
    color: #173B68;
    font-size: 20px;
    line-height: 1.3;
    font-weight: 800;
    letter-spacing: -.5px;
}

.topbar-title-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #398FE0;
}

.topbar-merchant-label {
    color: #398FE0;
    font-size: 10px;
    font-weight: 700;
    background: #EDF6FF;
    padding: 4px 9px;
    border-radius: 20px;
}

.topbar-subtitle {
    margin: 0;
    color: #8795A9;
    font-size: 11px;
    line-height: 1.4;
    font-weight: 500;
}


/* RIGHT SECTION */

.topbar-right {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 14px;
    flex-shrink: 0;
}


/* DATE */

.topbar-date-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    background: #F7FAFE;
    border: 1px solid #EDF2F8;
    border-radius: 12px;
}

.topbar-date-icon {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #398FE0;
    background: #E8F3FF;
    border-radius: 9px;
}

.topbar-date-icon svg {
    width: 17px;
    height: 17px;
}

.topbar-date-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.topbar-date-label {
    color: #94A3B8;
    font-size: 9px;
    font-weight: 600;
}

.topbar-date {
    color: #344B69;
    font-size: 11px;
    font-weight: 800;
}


/* ADD PRODUCT BUTTON */

.topbar-add-button {
    min-height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 14px;
    color: #FFFFFF;
    text-decoration: none;
    background: linear-gradient(135deg, #398FE0, #246DB5);
    border-radius: 11px;
    font-size: 11px;
    font-weight: 800;
    box-shadow: 0 5px 12px rgba(57,143,224,.22);
    transition: .2s ease;
    white-space: nowrap;
}

.topbar-add-button:hover {
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(57,143,224,.3);
}

.topbar-add-button svg {
    width: 16px;
    height: 16px;
}


/* ICON BUTTON */

.topbar-icon-button {
    width: 40px;
    height: 40px;
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #536984;
    background: #F7FAFE;
    border: 1px solid #EDF2F8;
    border-radius: 11px;
    text-decoration: none;
    transition: .2s ease;
}

.topbar-icon-button:hover {
    color: #398FE0;
    background: #EAF4FF;
    border-color: #D5E9FC;
}

.topbar-icon-button svg {
    width: 19px;
    height: 19px;
}

.topbar-notification-count {
    min-width: 17px;
    height: 17px;
    position: absolute;
    top: -6px;
    right: -5px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
    color: white;
    background: #EF5350;
    border: 2px solid white;
    border-radius: 20px;
    font-size: 8px;
    font-weight: 800;
}

.topbar-divider {
    width: 1px;
    height: 35px;
    background: #E9EEF5;
}


/* PROFILE */

.topbar-profile-wrapper {
    position: relative;
}

.topbar-profile-button {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 5px 7px;
    border: 1px solid transparent;
    border-radius: 13px;
    background: transparent;
    cursor: pointer;
    transition: .2s ease;
    text-align: left;
}

.topbar-profile-button:hover,
.topbar-profile-button[aria-expanded="true"] {
    background: #F6F9FE;
    border-color: #EAF0F8;
}

.topbar-profile-avatar {
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #398FE0, #173B68);
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(36,109,181,.18);
}

.topbar-profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.topbar-avatar-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 15px;
    font-weight: 800;
}

.topbar-profile-info {
    min-width: 90px;
    max-width: 145px;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.topbar-profile-info strong {
    overflow: hidden;
    color: #263F5E;
    font-size: 11px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.topbar-profile-info > span {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #8998AB;
    font-size: 9px;
    font-weight: 600;
}

.topbar-status-dot {
    width: 7px;
    height: 7px;
    flex-shrink: 0;
    display: inline-block;
    border-radius: 50%;
}

.topbar-status-dot.is-open {
    background: #20B982;
    box-shadow: 0 0 0 3px rgba(32,185,130,.12);
}

.topbar-status-dot.is-closed {
    background: #F29B38;
    box-shadow: 0 0 0 3px rgba(242,155,56,.12);
}

.topbar-chevron {
    width: 15px;
    height: 15px;
    color: #98A6B8;
    transition: transform .2s ease;
}

.topbar-profile-button[aria-expanded="true"] .topbar-chevron {
    transform: rotate(180deg);
}


/* PROFILE DROPDOWN */

.topbar-profile-dropdown {
    width: 270px;
    position: absolute;
    top: calc(100% + 13px);
    right: 0;
    padding: 10px;
    background: white;
    border: 1px solid #E8EEF6;
    border-radius: 16px;
    box-shadow: 0 16px 45px rgba(24,58,98,.15);
    opacity: 0;
    visibility: hidden;
    transform: translateY(8px);
    transition: .2s ease;
    z-index: 300;
}

.topbar-profile-dropdown.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-profile-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 8px 14px;
}

.dropdown-avatar {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    background: linear-gradient(135deg, #398FE0, #173B68);
    border-radius: 13px;
    font-size: 16px;
    font-weight: 800;
}

.dropdown-profile-detail {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.dropdown-profile-detail strong {
    overflow: hidden;
    color: #203B5B;
    font-size: 12px;
    font-weight: 800;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.dropdown-profile-detail span {
    overflow: hidden;
    color: #8998AB;
    font-size: 10px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.dropdown-profile-detail small {
    color: #398FE0;
    font-size: 10px;
    font-weight: 700;
}

.dropdown-divider {
    height: 1px;
    margin: 5px 0;
    background: #EDF1F6;
}

.dropdown-menu-list {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.dropdown-menu-item {
    min-height: 41px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 9px;
    color: #52647C;
    text-decoration: none;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 600;
    transition: .2s ease;
}

.dropdown-menu-item:hover {
    color: #246DB5;
    background: #EDF6FF;
}

.dropdown-menu-icon {
    width: 29px;
    height: 29px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #398FE0;
    background: #EFF6FF;
    border-radius: 8px;
}

.dropdown-menu-icon svg {
    width: 15px;
    height: 15px;
}

.dropdown-notification-count {
    margin-left: auto;
    padding: 3px 7px;
    color: white;
    background: #EF5350;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
}

.dropdown-logout-button {
    width: 100%;
    min-height: 40px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 10px;
    color: #E05252;
    background: transparent;
    border: none;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.dropdown-logout-button:hover {
    background: #FFF1F1;
}

.dropdown-logout-button svg {
    width: 17px;
    height: 17px;
}


/* DESKTOP COMPACT */

@media (max-width: 1200px) {
    .merchant-topbar {
        padding-left: 22px;
        padding-right: 22px;
        gap: 12px;
    }

    .topbar-right {
        gap: 9px;
    }

    .topbar-date-card {
        padding: 7px 9px;
    }

    .topbar-profile-info {
        max-width: 115px;
    }
}


/* SMALLER DESKTOP WINDOW */

@media (max-width: 1050px) {
    .topbar-date-card {
        display: none;
    }

    .topbar-merchant-label {
        display: none;
    }

    .topbar-title {
        font-size: 18px;
    }
}
</style>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const profileWrapper = document.getElementById('merchantProfileWrapper');
    const profileButton = document.getElementById('merchantProfileButton');
    const profileDropdown = document.getElementById('merchantProfileDropdown');

    if (!profileWrapper || !profileButton || !profileDropdown) {
        return;
    }

    function openProfileDropdown() {
        profileDropdown.classList.add('show');
        profileButton.setAttribute('aria-expanded', 'true');
    }

    function closeProfileDropdown() {
        profileDropdown.classList.remove('show');
        profileButton.setAttribute('aria-expanded', 'false');
    }

    profileButton.addEventListener('click', function (event) {
        event.stopPropagation();

        const isOpen = profileDropdown.classList.contains('show');

        if (isOpen) {
            closeProfileDropdown();
        } else {
            openProfileDropdown();
        }
    });

    document.addEventListener('click', function (event) {
        if (!profileWrapper.contains(event.target)) {
            closeProfileDropdown();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeProfileDropdown();
            profileButton.focus();
        }
    });

});
</script>
