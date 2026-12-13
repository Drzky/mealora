
@php
    $currentRoute = request()->route()
        ? request()->route()->getName()
        : '';

    $user = auth()->user();

    $merchant = $user?->merchant;

    $merchantName = $merchant?->store_name ?? 'Toko MEALORA';

    $userName = $user?->name ?? 'Merchant';

    $initial = strtoupper(
        substr(trim($userName), 0, 1)
    );

    /*
    |--------------------------------------------------------------------------
    | MENU SIDEBAR
    |--------------------------------------------------------------------------
    */

    $menus = [
        [
            'label' => 'Dashboard',
            'icon' => '▦',
            'route' => 'merchant.dashboard',
            'active' => ['merchant.dashboard'],
        ],
        [
            'label' => 'Pesanan',
            'icon' => '▤',
            'route' => 'merchant.orders.index',
            'active' => [
                'merchant.orders.index',
                'merchant.orders.show',
                'merchant.orders.history',
            ],
        ],
        [
            'label' => 'Daftar Menu',
            'icon' => '🍽',
            'route' => 'merchant.products.index',
            'active' => [
                'merchant.products.index',
                'merchant.products.create',
                'merchant.products.edit',
                'merchant.products.show',
            ],
        ],
        [
            'label' => 'Kategori Menu',
            'icon' => '▧',
            'route' => 'merchant.categories.index',
            'active' => [
                'merchant.categories.index',
            ],
        ],
        [
            'label' => 'Laporan',
            'icon' => '▥',
            'route' => 'merchant.reports.index',
            'active' => [
                'merchant.reports.index',
                'merchant.reports.transactions',
            ],
        ],
        [
            'label' => 'Profil Toko',
            'icon' => '♙',
            'route' => 'merchant.profile.index',
            'active' => [
                'merchant.profile.index',
                'merchant.profile.edit',
            ],
        ],
        [
            'label' => 'Pengaturan Toko',
            'icon' => '⚙',
            'route' => 'merchant.store.edit',
            'active' => [
                'merchant.store.edit',
            ],
        ],
        [
            'label' => 'Notifikasi',
            'icon' => '♧',
            'route' => 'merchant.notifications.index',
            'active' => [
                'merchant.notifications.index',
            ],
        ],
    ];
@endphp


<aside class="merchant-sidebar">

    {{-- BRAND --}}

    <div class="sidebar-brand">

        <a href="{{ Route::has('merchant.dashboard') ? route('merchant.dashboard') : '#' }}"
           class="sidebar-brand-link">

            <div class="sidebar-brand-name">
                MEALORA
            </div>

            <span class="sidebar-brand-caption">
                MERCHANT CENTER
            </span>

        </a>

    </div>


    {{-- NAVIGATION --}}

    <div class="sidebar-content">

        <div class="sidebar-section-label">
            Menu Utama
        </div>

        <nav class="sidebar-menu">

            @foreach($menus as $menu)

                @php
                    $isActive = in_array(
                        $currentRoute,
                        $menu['active'],
                        true
                    );

                    $routeExists = Route::has($menu['route']);
                @endphp

                @if($routeExists)

                    <a href="{{ route($menu['route']) }}"
                       class="sidebar-menu-item {{ $isActive ? 'active' : '' }}"
                       @if($isActive) aria-current="page" @endif>

                        <span class="sidebar-menu-icon">
                            {{ $menu['icon'] }}
                        </span>

                        <span class="sidebar-menu-text">
                            {{ $menu['label'] }}
                        </span>

                        @if($menu['label'] === 'Notifikasi' && isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)

                            <span class="sidebar-menu-badge">
                                {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                            </span>

                        @endif

                    </a>

                @endif

            @endforeach

        </nav>


        {{-- ACCOUNT SECTION --}}

        <div class="sidebar-divider"></div>

        <div class="sidebar-section-label">
            Akun
        </div>

        <nav class="sidebar-menu">

            @if(Route::has('merchant.verification.status'))

                <a href="{{ route('merchant.verification.status') }}"
                   class="sidebar-menu-item {{ $currentRoute === 'merchant.verification.status' ? 'active' : '' }}">

                    <span class="sidebar-menu-icon">
                        ✓
                    </span>

                    <span class="sidebar-menu-text">
                        Status Verifikasi
                    </span>

                </a>

            @endif

        </nav>

    </div>


    {{-- SIDEBAR BOTTOM --}}

    <div class="sidebar-bottom">

        <div class="sidebar-divider"></div>


        {{-- MERCHANT INFORMATION --}}

        <div class="sidebar-user">

            <div class="sidebar-user-avatar">

                {{ $initial }}

            </div>

            <div class="sidebar-user-info">

                <strong title="{{ $userName }}">
                    {{ $userName }}
                </strong>

                <span title="{{ $merchantName }}">
                    {{ $merchantName }}
                </span>

            </div>

        </div>


        {{-- LOGOUT --}}

        @if(Route::has('logout'))

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button type="submit" class="sidebar-logout">

                    <span class="sidebar-logout-icon">
                        ↪
                    </span>

                    Keluar dari Akun

                </button>

            </form>

        @endif

    </div>

</aside>


<style>
    /* =====================================
       SIDEBAR BRAND
    ===================================== */

    .sidebar-brand-link {
        display: block;
        color: inherit;
    }

    .sidebar-brand-link:hover {
        opacity: .92;
    }


    /* =====================================
       SIDEBAR MENU
    ===================================== */

    .sidebar-menu-item {
        position: relative;
    }

    .sidebar-menu-item.active::before {
        content: "";

        position: absolute;

        left: 0;
        top: 10px;
        bottom: 10px;

        width: 3px;

        border-radius: 0 5px 5px 0;

        background: var(--primary);
    }

    .sidebar-menu-icon {
        flex-shrink: 0;
    }

    .sidebar-menu-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }


    /* =====================================
       USER ACCOUNT
    ===================================== */

    .sidebar-user-avatar {
        text-transform: uppercase;
    }

    .sidebar-user-info strong {
        max-width: 145px;
    }

    .sidebar-user-info span {
        max-width: 145px;
    }


    /* =====================================
       LOGOUT BUTTON
    ===================================== */

    .sidebar-logout {
        display: flex;

        align-items: center;
        gap: 10px;
    }

    .sidebar-logout-icon {
        font-size: 17px;
    }

</style>
