
@php
    $currentRoute = Route::currentRouteName();

    $menuItems = [
        [
            'title' => 'MENU UTAMA',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'icon' => 'fa-house',
                    'url' => route('customer.dashboard'),
                    'active' => ['customer.dashboard'],
                ],
                [
                    'label' => 'Jelajahi Makanan',
                    'icon' => 'fa-utensils',
                    'url' => route('customer.products.index'),
                    'active' => ['customer.products.index', 'customer.products.show'],
                ],
                [
                    'label' => 'Restoran & Merchant',
                    'icon' => 'fa-store',
                    'url' => route('customer.merchants.index'),
                    'active' => ['customer.merchants.index', 'customer.merchants.show'],
                ],
                [
                    'label' => 'Keranjang Saya',
                    'icon' => 'fa-bag-shopping',
                    'url' => route('customer.cart.index'),
                    'active' => ['customer.cart.index'],
                ],
                [
                    'label' => 'Pesanan Saya',
                    'icon' => 'fa-receipt',
                    'url' => route('orders.index'),
                    'active' => ['orders.index', 'customer.orders.show', 'customer.orders.tracking'],
                ],
            ],
        ],
        [
            'title' => 'INOVASI MEALORA',
            'items' => [
                [
                    'label' => 'Menu AI',
                    'icon' => 'fa-wand-magic-sparkles',
                    'url' => route('customer.menu-ai.index'),
                    'active' => ['customer.menu-ai.index'],
                    'tag' => 'AI',
                ],
                [
                    'label' => 'Eco Food',
                    'icon' => 'fa-leaf',
                    'url' => route('customer.eco-food.index'),
                    'active' => ['customer.eco-food.index'],
                    'tag' => 'SAVE',
                ],
                [
                    'label' => 'Komunitas',
                    'icon' => 'fa-people-group',
                    'url' => route('customer.komunitas.index'),
                    'active' => ['customer.komunitas.index', 'customer.komunitas.create', 'customer.komunitas.show'],
                ],
                [
                    'label' => 'Promo & Voucher',
                    'icon' => 'fa-ticket',
                    'url' => route('customer.promo.index'),
                    'active' => ['customer.promo.index'],
                    'tag' => 'HOT',
                ],
            ],
        ],
        [
            'title' => 'AKUN SAYA',
            'items' => [
                [
                    'label' => 'Profil Saya',
                    'icon' => 'fa-user',
                    'url' => route('customer.profile.index'),
                    'active' => ['customer.profile.index'],
                ],
                [
                    'label' => 'Notifikasi',
                    'icon' => 'fa-bell',
                    'url' => route('notifications.index'),
                    'active' => ['notifications.index'],
                ],
            ],
        ],
    ];
@endphp


<aside class="customer-sidebar" id="customerSidebar">

    {{-- SIDEBAR BRAND --}}
    <div class="sidebar-brand">

        <a href="{{ route('home') }}" class="sidebar-brand-link">

            <div class="sidebar-brand-icon">
                <i class="fa-solid fa-utensils"></i>
            </div>

            <div class="sidebar-brand-text">
                MEALO<span>RA</span>
                <small>FOOD EXPERIENCE</small>
            </div>

        </a>

        <button type="button"
                class="sidebar-close"
                id="customerSidebarClose"
                aria-label="Tutup menu">
            <i class="fa-solid fa-xmark"></i>
        </button>

    </div>


    {{-- SIDEBAR USER CARD --}}
    @auth

        <div class="sidebar-user-card">

            <div class="sidebar-user-avatar">
                @if(auth()->user()->profile_photo)
                    <img
                        src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                        alt="Foto Profil {{ auth()->user()->name }}"
                    >
                @else
                    {{ strtoupper(substr(auth()->user()->name ?? 'C', 0, 1)) }}
                @endif

                <span class="user-online-indicator"></span>
            </div>

            <div class="sidebar-user-info">
                <span>Selamat datang!</span>
                <strong>{{ auth()->user()->name }}</strong>
                <small>MEALORA Customer</small>
            </div>

        </div>

    @endauth


    {{-- SIDEBAR NAVIGATION --}}
    <nav class="sidebar-navigation">

        @foreach($menuItems as $group)

            <div class="sidebar-menu-group">

                <div class="sidebar-group-title">
                    {{ $group['title'] }}
                </div>

                @foreach($group['items'] as $item)

                    @php
                        $isActive = in_array($currentRoute, $item['active']);
                    @endphp

                    <a href="{{ $item['url'] }}"
                       class="sidebar-menu-link {{ $isActive ? 'active' : '' }}">

                        <span class="sidebar-menu-icon">
                            <i class="fa-solid {{ $item['icon'] }}"></i>
                        </span>

                        <span class="sidebar-menu-label">
                            {{ $item['label'] }}
                        </span>

                        @if(!empty($item['tag']))
                            <span class="sidebar-menu-tag {{ $item['tag'] === 'HOT' ? 'tag-hot' : '' }}">
                                {{ $item['tag'] }}
                            </span>
                        @endif

                        @if($isActive)
                            <span class="sidebar-active-indicator"></span>
                        @endif

                    </a>

                @endforeach

            </div>

        @endforeach

    </nav>


    {{-- SIDEBAR PROMO CARD --}}
    <div class="sidebar-promo-card">

        <div class="sidebar-promo-decoration decoration-one"></div>
        <div class="sidebar-promo-decoration decoration-two"></div>

        <div class="sidebar-promo-icon">
            <i class="fa-solid fa-gift"></i>
        </div>

        <div class="sidebar-promo-content">
            <span>SPESIAL UNTUKMU</span>
            <h4>Nikmati lebih banyak promo!</h4>
            <p>Temukan penawaran makanan favorit dengan harga terbaik.</p>
        </div>

        <a href="{{ url('/promo') }}" class="sidebar-promo-button">
            Lihat Promo
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>


    {{-- SIDEBAR FOOTER --}}
    <div class="sidebar-footer">

        <div class="sidebar-footer-brand">
            MEALORA <span>v1.0</span>
        </div>

        <p>Delicious moments, delivered with love.</p>

        <div class="sidebar-footer-links">
            <a href="{{ url('/') }}">Beranda</a>
            <span>•</span>
            <a href="{{ url('/profile') }}">Bantuan Akun</a>
        </div>

        <div class="sidebar-copyright">
            © {{ date('Y') }} MEALORA. All rights reserved.
        </div>

    </div>

</aside>


{{-- MOBILE SIDEBAR OVERLAY --}}
<div class="customer-sidebar-overlay" id="customerSidebarOverlay"></div>


<style>

/* =========================================================
   CUSTOMER SIDEBAR
========================================================= */

.customer-sidebar {
    width: 258px;
    height: 100vh;

    position: fixed;
    top: 0;
    left: 0;

    z-index: 300;

    display: flex;
    flex-direction: column;

    background: #FFFFFF;
    border-right: 1px solid #E9EDF5;

    overflow-y: auto;
    overflow-x: hidden;

    scrollbar-width: thin;
    scrollbar-color: #DCE4F2 transparent;

    transition: transform .3s ease;
}


/* =========================================================
   BRAND
========================================================= */

.sidebar-brand {
    min-height: 83px;
    padding: 0 23px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    border-bottom: 1px solid #F0F2F7;
}

.sidebar-brand-link {
    display: flex;
    align-items: center;
    gap: 11px;
}

.sidebar-brand-icon {
    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: white;
    background: linear-gradient(135deg, #2455D6, #173EA9);

    border-radius: 13px;

    font-size: 18px;

    box-shadow: 0 6px 15px rgba(36,85,214,.2);
}

.sidebar-brand-text {
    color: #2455D6;

    font-family: 'Poppins', sans-serif;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.8px;
    line-height: 1.1;
}

.sidebar-brand-text span {
    color: #FFB547;
}

.sidebar-brand-text small {
    display: block;
    margin-top: 4px;

    color: #A1AABD;

    font-family: 'DM Sans', sans-serif;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.sidebar-close {
    display: none;

    width: 34px;
    height: 34px;

    border: none;
    border-radius: 9px;

    color: #8490A5;
    background: #F4F6FB;

    font-size: 15px;
}


/* =========================================================
   USER CARD
========================================================= */

.sidebar-user-card {
    display: flex;
    align-items: center;
    gap: 12px;

    margin: 20px 17px 13px;
    padding: 13px;

    border: 1px solid #E9EDF5;
    border-radius: 13px;

    background: linear-gradient(135deg, #F8FAFF, #F0F4FF);
}

.sidebar-user-avatar {
    width: 39px;
    height: 39px;

    position: relative;
    flex-shrink: 0;
    overflow: hidden;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    color: white;
    background: linear-gradient(135deg, #2455D6, #648BEE);

    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.sidebar-user-avatar img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.user-online-indicator {
    position: absolute;
    right: 0;
    bottom: 0;

    width: 11px;
    height: 11px;

    border: 2px solid white;
    border-radius: 50%;

    background: #16A36A;
}

.sidebar-user-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: 3px;
}

.sidebar-user-info span {
    color: #8490A5;
    font-size: 9px;
}

.sidebar-user-info strong {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    color: #202B45;
    font-size: 12px;
    font-weight: 800;
}

.sidebar-user-info small {
    color: #2455D6;
    font-size: 9px;
    font-weight: 700;
}


/* =========================================================
   NAVIGATION
========================================================= */

.sidebar-navigation {
    flex: 1;
    padding: 8px 15px 20px;
}

.sidebar-menu-group {
    margin-bottom: 23px;
}

.sidebar-group-title {
    padding: 0 10px;
    margin-bottom: 10px;

    color: #A0AABC;

    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.sidebar-menu-link {
    min-height: 43px;

    display: flex;
    align-items: center;
    gap: 12px;

    position: relative;

    margin-bottom: 5px;
    padding: 0 11px;

    border-radius: 10px;

    color: #738099;

    font-size: 12px;
    font-weight: 600;

    transition: all .22s ease;
}

.sidebar-menu-icon {
    width: 21px;
    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    color: #8995AA;
    font-size: 15px;

    transition: .2s;
}

.sidebar-menu-label {
    flex: 1;
}

.sidebar-menu-link:hover {
    color: #2455D6;
    background: #F5F7FD;
    transform: translateX(2px);
}

.sidebar-menu-link:hover .sidebar-menu-icon {
    color: #2455D6;
}

.sidebar-menu-link.active {
    color: #2455D6;
    background: linear-gradient(90deg, #EEF3FF, #F7F9FF);

    font-weight: 800;
}

.sidebar-menu-link.active .sidebar-menu-icon {
    color: #2455D6;
}

.sidebar-active-indicator {
    width: 4px;
    height: 23px;

    position: absolute;
    left: -15px;

    border-radius: 0 5px 5px 0;
    background: #2455D6;
}

.sidebar-menu-tag {
    padding: 4px 6px;

    border-radius: 5px;

    color: #2455D6;
    background: #E7EEFF;

    font-size: 8px;
    font-weight: 900;
    letter-spacing: .3px;
}

.sidebar-menu-tag.tag-hot {
    color: #D97706;
    background: #FFF0D7;
}


/* =========================================================
   PROMO CARD
========================================================= */

.sidebar-promo-card {
    position: relative;
    overflow: hidden;

    margin: 0 17px 20px;
    padding: 17px 15px;

    border-radius: 15px;

    color: white;

    background: linear-gradient(
        145deg,
        #2455D6,
        #173EA9
    );

    box-shadow: 0 8px 20px rgba(36,85,214,.17);
}

.sidebar-promo-decoration {
    position: absolute;

    border-radius: 50%;
    background: rgba(255,255,255,.08);
    pointer-events: none;
}

.decoration-one {
    width: 120px;
    height: 120px;
    top: -65px;
    right: -35px;
}

.decoration-two {
    width: 80px;
    height: 80px;
    bottom: -50px;
    right: 25px;
}

.sidebar-promo-icon {
    position: relative;

    width: 35px;
    height: 35px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-bottom: 12px;

    border-radius: 10px;

    color: #A86A09;
    background: #FFD78F;

    font-size: 15px;
}

.sidebar-promo-content {
    position: relative;
}

.sidebar-promo-content span {
    color: #C6D7FF;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 1px;
}

.sidebar-promo-content h4 {
    margin: 6px 0;

    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    line-height: 1.5;
    font-weight: 700;
}

.sidebar-promo-content p {
    color: #D5E1FF;
    font-size: 10px;
    line-height: 1.6;
}

.sidebar-promo-button {
    position: relative;

    width: 100%;
    margin-top: 14px;
    padding: 9px 10px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    border-radius: 8px;

    color: #173EA9;
    background: #FFFFFF;

    font-size: 10px;
    font-weight: 800;

    transition: .2s;
}

.sidebar-promo-button:hover {
    background: #FFF2D9;
    transform: translateY(-2px);
}


/* =========================================================
   FOOTER
========================================================= */

.sidebar-footer {
    padding: 17px 19px 20px;

    border-top: 1px solid #F0F2F7;

    background: #FCFDFF;
}

.sidebar-footer-brand {
    color: #2455D6;

    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 800;
}

.sidebar-footer-brand span {
    margin-left: 5px;

    color: #9AA5B8;
    font-family: 'DM Sans', sans-serif;
    font-size: 8px;
    font-weight: 600;
}

.sidebar-footer p {
    margin-top: 5px;

    color: #9AA5B8;
    font-size: 9px;
}

.sidebar-footer-links {
    display: flex;
    gap: 8px;

    margin-top: 13px;

    color: #A1AABD;
    font-size: 9px;
}

.sidebar-footer-links a {
    color: #738099;
    font-weight: 600;
}

.sidebar-footer-links a:hover {
    color: #2455D6;
}

.sidebar-copyright {
    margin-top: 12px;

    color: #AAB3C2;
    font-size: 8px;
}


/* =========================================================
   MOBILE OVERLAY
========================================================= */

.customer-sidebar-overlay {
    display: none;

    position: fixed;
    inset: 0;

    z-index: 250;

    background: rgba(17, 29, 57, .48);
    backdrop-filter: blur(3px);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 992px) {

    .customer-sidebar {
        width: 275px;
        transform: translateX(-100%);
        box-shadow: 15px 0 40px rgba(15,35,80,.1);
    }

    body.customer-sidebar-open .customer-sidebar {
        transform: translateX(0);
    }

    body.customer-sidebar-open .customer-sidebar-overlay {
        display: block;
    }

    .sidebar-close {
        display: flex;
        align-items: center;
        justify-content: center;
    }

}

@media (max-width: 480px) {

    .customer-sidebar {
        width: min(290px, 85vw);
    }

}

</style>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('customerSidebar');
    const overlay = document.getElementById('customerSidebarOverlay');
    const closeButton = document.getElementById('customerSidebarClose');

    function closeSidebar() {
        document.body.classList.remove('customer-sidebar-open');
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeSidebar);
    }

    if (sidebar) {
        sidebar.querySelectorAll('.sidebar-menu-link').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 992) {
                    closeSidebar();
                }
            });
        });
    }

});
</script>
