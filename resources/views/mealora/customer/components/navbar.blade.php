
@php
    // Total kuantitas seluruh produk milik customer yang sedang login.
    $cartCount = auth()->check()
        ? (int) \App\Models\Cart::where('user_id', auth()->id())->sum('quantity')
        : 0;
@endphp

<header class="mealora-navbar">

    {{-- LEFT: BRAND & MOBILE MENU --}}
    <div class="navbar-brand-area">

        <button type="button"
                class="navbar-mobile-toggle"
                id="customerMenuToggle"
                aria-label="Buka navigasi">
            <i class="fa-solid fa-bars"></i>
        </button>

        <a href="{{ route('home') }}" class="mealora-brand">

            <div class="brand-icon">
                <i class="fa-solid fa-utensils"></i>
            </div>

            <div class="brand-text">
                MEALO<span>RA</span>
                <small>FOOD EXPERIENCE</small>
            </div>

        </a>

    </div>


    {{-- CENTER: SEARCH --}}
    <div class="navbar-search-area">

        <form action="{{ url('/products') }}"
              method="GET"
              class="mealora-search-form">

            <div class="search-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari makanan, minuman, atau restoran favoritmu..."
                autocomplete="off"
                aria-label="Cari makanan atau restoran"
            >

            @if(request()->filled('search'))
                <a href="{{ url('/products') }}"
                   class="search-clear"
                   title="Hapus pencarian">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif

            <button type="submit" class="search-submit">
                Cari
            </button>

        </form>

        <div class="search-suggestions">
            <span>Populer:</span>
            <a href="{{ url('/products?search=Ayam') }}">Ayam</a>
            <a href="{{ url('/products?search=Bakso') }}">Bakso</a>
            <a href="{{ url('/products?search=Kopi') }}">Kopi</a>
            <a href="{{ url('/products?search=Seblak') }}">Seblak</a>
        </div>

    </div>


    {{-- RIGHT: ACTIONS --}}
    <div class="navbar-right-area">

        {{-- LOCATION / ATUR ALAMAT --}}
        <a href="{{ route('customer.addresses.index') }}"
           class="navbar-location"
           aria-label="Atur alamat pengiriman">

            <div class="location-icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>

            <div class="location-text">
                <span>Lokasi pengantaran</span>
                <strong>
                    Atur alamat
                    <i class="fa-solid fa-chevron-down"></i>
                </strong>
            </div>

        </a>


        {{-- CART --}}
        <a href="{{ url('/cart') }}"
           class="navbar-action cart-action"
           aria-label="Keranjang belanja"
           title="Keranjang belanja">

            <i class="fa-solid fa-bag-shopping"></i>

            <span class="action-label">Keranjang</span>

            @if($cartCount > 0)
                <span class="cart-count" id="navbarCartCount" aria-label="{{ $cartCount }} item di keranjang">
                    {{ $cartCount > 99 ? '99+' : $cartCount }}
                </span>
            @endif

        </a>


        {{-- NOTIFICATION --}}
        <a href="{{ url('/notifications') }}"
           class="navbar-action notification-action"
           aria-label="Notifikasi"
           title="Notifikasi">

            <i class="fa-regular fa-bell"></i>

            <span class="action-label">Notifikasi</span>

        </a>


        {{-- CUSTOMER PROFILE --}}
        @auth

            <div class="navbar-account" id="navbarAccount">

                <button type="button"
                        class="account-trigger"
                        id="accountTrigger"
                        aria-expanded="false">

                    <div class="account-avatar">
    @if(auth()->user()->profile_photo)
        <img
            src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
            alt="Foto Profil"
        >
    @else
        {{ strtoupper(substr(auth()->user()->name ?? 'C', 0, 1)) }}
    @endif
</div>

                    <div class="account-information">
                        <span>Selamat datang,</span>
                        <strong>
                            {{ auth()->user()->name }}
                        </strong>
                    </div>

                    <i class="fa-solid fa-chevron-down account-arrow"></i>

                </button>


                {{-- ACCOUNT DROPDOWN --}}
                <div class="account-dropdown" id="accountDropdown">

                    <div class="dropdown-profile-header">

                        <div class="dropdown-avatar">
                            @if(auth()->user()->profile_photo)
                                <img
                                    src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                    alt="Foto Profil"
                                >
                            @else
                                {{ strtoupper(substr(auth()->user()->name ?? 'C', 0, 1)) }}
                            @endif
                        </div>

                        <div>
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>

                    </div>

                    <div class="dropdown-divider"></div>

                    <a href="{{ url('/profile') }}" class="dropdown-link">
                        <i class="fa-regular fa-user"></i>
                        <span>Profil Saya</span>
                    </a>

                    <a href="{{ route('orders.index') }}" class="dropdown-link">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Pesanan Saya</span>
                    </a>

                    <a href="{{ url('/notifications') }}" class="dropdown-link">
                        <i class="fa-regular fa-bell"></i>
                        <span>Notifikasi</span>
                    </a>

                    <div class="dropdown-divider"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="dropdown-logout">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Keluar dari Akun</span>
                        </button>

                    </form>

                </div>

            </div>

        @else

            <div class="navbar-auth-buttons">

                <a href="{{ route('login') }}" class="login-button">
                    Masuk
                </a>

                <a href="{{ route('register') }}" class="register-button">
                    Daftar
                </a>

            </div>

        @endauth

    </div>

</header>


<style>

/* =========================================================
   MEALORA PREMIUM NAVBAR
========================================================= */

.mealora-navbar {
    width: 100%;
    min-height: 82px;
    padding: 0 38px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;

    background: rgba(255,255,255,.97);
    border-bottom: 1px solid #E9EDF5;

    position: sticky;
    top: 0;
    z-index: 200;

    box-shadow: 0 3px 18px rgba(32,55,110,.035);
    backdrop-filter: blur(15px);
}


/* =========================================================
   BRAND
========================================================= */

.navbar-brand-area {
    display: flex;
    align-items: center;
    gap: 13px;
    flex-shrink: 0;
}

.mealora-brand {
    display: flex;
    align-items: center;
    gap: 10px;
}

.brand-icon {
    width: 43px;
    height: 43px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 14px;

    color: white;
    font-size: 19px;

    background: linear-gradient(
        135deg,
        #2455D6,
        #173EA9
    );

    box-shadow: 0 6px 15px rgba(36,85,214,.23);
}

.brand-text {
    font-family: 'Poppins', sans-serif;
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -1px;
    line-height: 1.1;
    color: #2455D6;
}

.brand-text span {
    color: #FFB547;
}

.brand-text small {
    display: block;
    margin-top: 4px;

    color: #A1AABD;
    font-family: 'DM Sans', sans-serif;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 2px;
}


/* =========================================================
   MOBILE MENU BUTTON
========================================================= */

.navbar-mobile-toggle {
    display: none;

    width: 38px;
    height: 38px;

    border: none;
    border-radius: 10px;

    background: #EEF3FF;
    color: #2455D6;

    font-size: 17px;
}


/* =========================================================
   SEARCH AREA
========================================================= */

.navbar-search-area {
    flex: 1;
    max-width: 540px;
    min-width: 150px;
}

.mealora-search-form {
    width: 100%;
    height: 44px;

    display: flex;
    align-items: center;
    gap: 11px;

    padding: 0 7px 0 15px;

    border: 1px solid #E5EAF4;
    border-radius: 12px;

    background: #F7F9FD;

    transition: all .25s ease;
}

.mealora-search-form:focus-within {
    background: white;
    border-color: #2455D6;
    box-shadow: 0 0 0 4px rgba(36,85,214,.07);
}

.search-icon {
    color: #8490A5;
    font-size: 14px;
    flex-shrink: 0;
}

.mealora-search-form input {
    flex: 1;
    width: 100%;
    min-width: 0;

    outline: none;
    border: none;

    background: transparent;

    color: #202B45;
    font-size: 12px;
    font-weight: 500;
}

.mealora-search-form input::placeholder {
    color: #A1AABD;
}

.search-clear {
    color: #8490A5;
    font-size: 13px;
    padding: 5px;
}

.search-clear:hover {
    color: #E74C5B;
}

.search-submit {
    height: 32px;
    padding: 0 17px;

    border: none;
    border-radius: 8px;

    color: white;
    background: #2455D6;

    font-size: 11px;
    font-weight: 800;

    transition: all .2s ease;
}

.search-submit:hover {
    background: #173EA9;
    transform: translateY(-1px);
}

.search-suggestions {
    display: flex;
    align-items: center;
    gap: 12px;

    padding: 7px 3px 0;

    font-size: 10px;
    color: #A1AABD;
}

.search-suggestions span {
    font-weight: 700;
}

.search-suggestions a {
    color: #6D7B94;
    transition: .2s;
}

.search-suggestions a:hover {
    color: #2455D6;
}


/* =========================================================
   RIGHT AREA
========================================================= */

.navbar-right-area {
    display: flex;
    align-items: center;
    gap: 17px;
    flex-shrink: 0;
}


/* =========================================================
   LOCATION / ATUR ALAMAT
========================================================= */

.navbar-location {
    display: flex;
    align-items: center;
    gap: 9px;

    padding-right: 17px;
    border-right: 1px solid #E9EDF5;

    color: inherit;
    text-decoration: none;
    cursor: pointer;

    transition: all .2s ease;
}

.navbar-location:hover {
    opacity: .8;
}

.location-icon {
    width: 35px;
    height: 35px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 10px;

    color: #2455D6;
    background: #EEF3FF;

    font-size: 14px;
}

.location-text {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.location-text span {
    color: #9AA5B8;
    font-size: 9px;
    font-weight: 600;
}

.location-text strong {
    display: flex;
    align-items: center;
    gap: 7px;

    color: #202B45;
    font-size: 11px;
    font-weight: 800;
}

.location-text strong i {
    color: #2455D6;
    font-size: 9px;
}


/* =========================================================
   ACTION BUTTONS
========================================================= */

.navbar-action {
    min-width: 39px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    position: relative;

    color: #56627A;
    font-size: 16px;

    transition: all .2s ease;
}

.navbar-action:hover {
    color: #2455D6;
}

.action-label {
    font-size: 10px;
    font-weight: 700;
}

.cart-count {
    position: absolute;
    top: -1px;
    left: 19px;

    min-width: 17px;
    height: 17px;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 0 4px;

    border: 2px solid white;
    border-radius: 50px;

    color: white;
    background: #FF5B64;

    font-size: 9px;
    font-weight: 800;
}


/* =========================================================
   ACCOUNT
========================================================= */

.navbar-account {
    position: relative;
    padding-left: 12px;
    border-left: 1px solid #E9EDF5;
}

.account-trigger {
    display: flex;
    align-items: center;
    gap: 9px;

    border: none;
    background: transparent;

    text-align: left;
}

.account-avatar,
.dropdown-avatar {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;
    overflow: hidden;

    width: 39px;
    height: 39px;

    border-radius: 50%;

    color: white;

    background: linear-gradient(
        135deg,
        #2455D6,
        #648BEE
    );

    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.account-avatar img,
.dropdown-avatar img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.account-information {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.account-information span {
    color: #9AA5B8;
    font-size: 9px;
}

.account-information strong {
    max-width: 100px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    color: #202B45;
    font-size: 11px;
    font-weight: 800;
}

.account-arrow {
    color: #8490A5;
    font-size: 9px;
    transition: transform .2s;
}

.navbar-account.active .account-arrow {
    transform: rotate(180deg);
}


/* =========================================================
   DROPDOWN
========================================================= */

.account-dropdown {
    display: none;

    position: absolute;
    top: calc(100% + 16px);
    right: 0;

    width: 245px;
    padding: 12px;

    border: 1px solid #E9EDF5;
    border-radius: 15px;

    background: white;

    box-shadow: 0 12px 40px rgba(32,55,110,.13);

    animation: accountDropdownIn .2s ease;
}

.navbar-account.active .account-dropdown {
    display: block;
}

@keyframes accountDropdownIn {
    from {
        opacity: 0;
        transform: translateY(8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dropdown-profile-header {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 8px 13px;
}

.dropdown-avatar {
    width: 43px;
    height: 43px;
}

.dropdown-profile-header strong {
    display: block;
    color: #202B45;
    font-size: 12px;
    font-weight: 800;
}

.dropdown-profile-header span {
    display: block;
    margin-top: 4px;

    color: #8490A5;
    font-size: 10px;
    word-break: break-all;
}

.dropdown-divider {
    height: 1px;
    margin: 7px 0;
    background: #EDF0F6;
}

.dropdown-link,
.dropdown-logout {
    width: 100%;

    display: flex;
    align-items: center;
    gap: 11px;

    padding: 11px 10px;

    border: none;
    border-radius: 9px;

    color: #56627A;
    background: transparent;

    font-size: 11px;
    font-weight: 600;

    transition: all .2s;
}

.dropdown-link i,
.dropdown-logout i {
    width: 17px;
    color: #8490A5;
    font-size: 13px;
}

.dropdown-link:hover {
    color: #2455D6;
    background: #EEF3FF;
}

.dropdown-link:hover i {
    color: #2455D6;
}

.dropdown-logout {
    color: #E74C5B;
    cursor: pointer;
    text-align: left;
}

.dropdown-logout i {
    color: #E74C5B;
}

.dropdown-logout:hover {
    background: #FFF0F1;
}


/* =========================================================
   AUTH BUTTONS
========================================================= */

.navbar-auth-buttons {
    display: flex;
    align-items: center;
    gap: 9px;
}

.login-button,
.register-button {
    padding: 10px 15px;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 800;
    transition: .2s;
}

.login-button {
    color: #2455D6;
    background: #EEF3FF;
}

.login-button:hover {
    background: #E0E9FF;
}

.register-button {
    color: white;
    background: #2455D6;
}

.register-button:hover {
    background: #173EA9;
}


/* =========================================================
   RESPONSIVE TABLET
========================================================= */

@media (max-width: 1250px) {

    .mealora-navbar {
        padding: 0 23px;
        gap: 17px;
    }

    .navbar-right-area {
        gap: 12px;
    }

    .navbar-location {
        padding-right: 12px;
    }

    .action-label {
        display: none;
    }

    .navbar-search-area {
        max-width: 450px;
    }

}


/* =========================================================
   RESPONSIVE MOBILE
========================================================= */

@media (max-width: 992px) {

    .navbar-mobile-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .mealora-navbar {
        min-height: 75px;
        padding: 0 20px;
        gap: 15px;
    }

    .navbar-search-area {
        max-width: none;
    }

    .navbar-location {
        display: none;
    }

    .account-information,
    .account-arrow {
        display: none;
    }

    .navbar-account {
        padding-left: 0;
        border: none;
    }

}


/* =========================================================
   RESPONSIVE SMALL MOBILE
========================================================= */

@media (max-width: 600px) {

    .mealora-navbar {
        min-height: 68px;
        padding: 0 13px;
        gap: 10px;
    }

    .brand-icon {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        font-size: 15px;
    }

    .brand-text {
        font-size: 17px;
    }

    .brand-text small {
        font-size: 7px;
        letter-spacing: 1.4px;
    }

    .navbar-brand-area {
        gap: 8px;
    }

    .navbar-mobile-toggle {
        width: 33px;
        height: 33px;
        font-size: 14px;
    }

    .navbar-search-area {
        position: absolute;
        left: 13px;
        right: 13px;
        top: 75px;
        max-width: none;
    }

    .mealora-search-form {
        height: 40px;
    }

    .search-suggestions {
        display: none;
    }

    .customer-main {
        padding-top: 52px;
    }

    .navbar-right-area {
        gap: 11px;
    }

    .navbar-action {
        min-width: 29px;
        height: 35px;
        font-size: 15px;
    }

    .cart-count {
        left: 13px;
        top: -3px;
    }

    .account-avatar {
        width: 34px;
        height: 34px;
        font-size: 13px;
    }

    .account-dropdown {
        top: calc(100% + 12px);
        width: 230px;
    }

    .navbar-auth-buttons {
        gap: 5px;
    }

    .login-button,
    .register-button {
        padding: 8px 10px;
        font-size: 10px;
    }

}

</style>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // ACCOUNT DROPDOWN
    const account = document.getElementById('navbarAccount');
    const accountTrigger = document.getElementById('accountTrigger');

    if (account && accountTrigger) {

        accountTrigger.addEventListener('click', function (event) {

            event.stopPropagation();

            const isActive = account.classList.toggle('active');

            accountTrigger.setAttribute(
                'aria-expanded',
                isActive ? 'true' : 'false'
            );

        });

        document.addEventListener('click', function (event) {

            if (!account.contains(event.target)) {

                account.classList.remove('active');

                accountTrigger.setAttribute(
                    'aria-expanded',
                    'false'
                );

            }

        });

    }


    // MOBILE SIDEBAR TOGGLE
    const menuToggle = document.getElementById('customerMenuToggle');

    if (menuToggle) {

        menuToggle.addEventListener('click', function () {

            document.body.classList.toggle('customer-sidebar-open');

        });

    }

});
</script>
