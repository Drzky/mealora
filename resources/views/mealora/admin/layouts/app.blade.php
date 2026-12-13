
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') | MEALORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy: #102957;
            --navy-light: #173e7b;
            --blue: #1769d2;
            --royal: #287ee8;
            --electric: #388fff;
            --sky: #57c5ff;
            --ice: #eaf4ff;

            --text: #19345e;
            --muted: #8194b2;
            --white: #ffffff;

            --success: #20b486;
            --danger: #ed6681;
            --warning: #efa83e;

            --shadow: 0 12px 35px rgba(28, 83, 155, .10);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f6ff;
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* =====================================
           BACKGROUND ANIMATION
        ===================================== */

        .background-orb {
            position: fixed;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            opacity: .18;
            filter: blur(3px);

            background: radial-gradient(
                circle at 30% 30%,
                #7bdcff,
                #347de4 60%,
                transparent 75%
            );

            animation: backgroundFloat 10s ease-in-out infinite;
        }

        .orb-one {
            top: 110px;
            right: -90px;
        }

        .orb-two {
            bottom: -100px;
            left: 35%;
            animation-delay: -4s;
        }

        .orb-three {
            top: 55%;
            left: -130px;
            width: 180px;
            height: 180px;
            animation-delay: -6s;
        }

        @keyframes backgroundFloat {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-28px) rotate(12deg);
            }
        }

        /* =====================================
           ADMIN WRAPPER
        ===================================== */

        .admin-wrapper {
            position: relative;
            min-height: 100vh;
            z-index: 1;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .sidebar {
            width: 250px;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;

            display: flex;
            flex-direction: column;

            padding: 25px 17px;

            color: white;

            background: linear-gradient(
                160deg,
                #102957 0%,
                #164d91 60%,
                #1476c9 100%
            );

            box-shadow: 8px 0 35px rgba(16, 44, 99, .15);

            overflow-y: auto;
            overflow-x: hidden;

            transition: transform .35s ease;
        }

        .sidebar::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border: 35px solid rgba(255,255,255,.045);
            border-radius: 50%;
            right: -180px;
            top: 230px;
            pointer-events: none;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 28px solid rgba(255,255,255,.035);
            border-radius: 50%;
            left: -160px;
            bottom: 60px;
            pointer-events: none;
        }

        .sidebar-content {
            position: relative;
            z-index: 2;
        }

        /* BRAND */

        .brand {
            padding: 5px 8px 27px;
        }

        .brand-name {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1.7px;
            color: white;
        }

        .brand-name span {
            color: #65d0ff;
        }

        .brand-subtitle {
            font-size: 8px;
            letter-spacing: 2.5px;
            font-weight: 800;
            margin-top: 4px;
            color: #b7d7ff;
        }

        /* ADMIN PROFILE */

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 13px;

            border: 1px solid rgba(255,255,255,.2);
            background: rgba(255,255,255,.10);

            border-radius: 17px;
            margin-bottom: 29px;

            backdrop-filter: blur(10px);

            transition: .3s;
        }

        .admin-profile:hover {
            background: rgba(255,255,255,.16);
            transform: translateY(-2px);
        }

        .profile-avatar {
            width: 42px;
            height: 42px;
            flex-shrink: 0;

            border-radius: 13px;

            background: linear-gradient(145deg, white, #9bdcff);
            color: #1554a0;

            display: grid;
            place-items: center;

            font-weight: 800;
            font-size: 18px;

            box-shadow: 0 5px 15px rgba(0,0,0,.12);
        }

        .profile-name {
            font-size: 11px;
            font-weight: 800;
            color: white;
        }

        .profile-role {
            font-size: 9px;
            color: #c8e1ff;
            margin-top: 4px;
        }

        /* NAVIGATION */

        .nav-heading {
            color: #a8cefa;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.8px;

            padding: 0 10px;
            margin-bottom: 12px;
        }

        .nav-link {
            position: relative;

            display: flex;
            align-items: center;
            gap: 13px;

            padding: 13px 12px;
            margin: 5px 0;

            border-radius: 13px;

            font-size: 10px;
            font-weight: 700;

            color: #d6e8ff;

            transition: .3s ease;
        }

        .nav-link i {
            width: 21px;
            text-align: center;
            font-size: 14px;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.13);
            transform: translateX(4px);
            color: white;
        }

        .nav-link.active {
            background: linear-gradient(
                100deg,
                #3288f2,
                #52c2ff
            );

            color: white;

            box-shadow: 0 8px 22px rgba(34, 143, 245, .3);
        }

        .nav-link.active::before {
            content: "";
            position: absolute;
            left: -17px;
            top: 9px;
            bottom: 9px;
            width: 4px;
            background: #9ce4ff;
            border-radius: 0 5px 5px 0;
        }

        .nav-link .nav-arrow {
            margin-left: auto;
            font-size: 9px;
            opacity: .65;
        }

        /* SIDEBAR FOOTER */

        .sidebar-footer {
            position: relative;
            z-index: 2;

            margin-top: auto;
            padding: 15px;

            background: rgba(5, 27, 66, .22);
            border: 1px solid rgba(255,255,255,.12);

            border-radius: 15px;

            font-size: 9px;
            line-height: 1.8;
            color: #d5e8ff;
        }

        .sidebar-footer strong {
            font-size: 10px;
        }

        .sidebar-footer p {
            margin-top: 6px;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            transition: .3s ease;
        }

        /* =====================================
           TOPBAR
        ===================================== */

        .topbar {
            height: 70px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 0 30px;

            background: rgba(255,255,255,.92);
            border-bottom: 1px solid #e7effa;

            position: sticky;
            top: 0;
            z-index: 500;

            backdrop-filter: blur(15px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .topbar-title {
            font-size: 14px;
            font-weight: 800;
            color: #193b70;
        }

        .topbar-subtitle {
            font-size: 9px;
            color: var(--muted);
            margin-top: 4px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-badge {
            background: #eef6ff;
            color: #3675bd;
            border-radius: 10px;

            padding: 10px 13px;

            font-size: 9px;
            font-weight: 800;
        }

        .logout-button {
            border: 0;

            padding: 11px 17px;
            border-radius: 11px;

            color: white;

            font-size: 10px;
            font-weight: 800;

            cursor: pointer;

            background: linear-gradient(
                110deg,
                #2876df,
                #4bbdff
            );

            box-shadow: 0 7px 17px rgba(40, 118, 223, .22);

            transition: .3s;
        }

        .logout-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(40, 118, 223, .32);
        }

        .menu-toggle {
            display: none;

            border: 0;
            background: #edf5ff;
            color: #226cc4;

            width: 37px;
            height: 37px;

            border-radius: 10px;

            cursor: pointer;
        }

        /* =====================================
           PAGE CONTENT
        ===================================== */

        .page-content {
            position: relative;
            z-index: 1;
            padding: 28px 30px 40px;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.8px;
            color: #193b70;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.7;
        }

        /* =====================================
           PANEL / CARD
        ===================================== */

        .panel {
            background: white;
            border: 1px solid #eaf0f9;
            border-radius: 20px;

            padding: 22px;

            box-shadow: var(--shadow);

            margin-bottom: 22px;

            transition: .3s ease;
        }

        .panel:hover {
            box-shadow: 0 15px 38px rgba(28, 83, 155, .13);
        }

        .panel-title {
            font-size: 14px;
            font-weight: 800;
            color: #244c80;
            margin-bottom: 17px;
        }

        /* =====================================
           BUTTON
        ===================================== */

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;

            border: 0;
            cursor: pointer;

            padding: 11px 16px;
            border-radius: 10px;

            font-size: 10px;
            font-weight: 800;

            transition: .25s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(30, 105, 210, .17);
        }

        .btn-primary {
            color: white;
            background: linear-gradient(110deg,#2169d3,#48b9f6);
        }

        .btn-secondary {
            background: #edf4fd;
            color: #3268aa;
        }

        .btn-success {
            background: #e5f8f0;
            color: #15956c;
        }

        .btn-danger {
            background: #fff0f2;
            color: #dc536c;
        }

        .btn-warning {
            background: #fff5df;
            color: #c58a27;
        }

        /* =====================================
           FORM
        ===================================== */

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 10px;
            font-weight: 800;
            color: #34577f;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;

            border: 1px solid #e2eaf5;
            border-radius: 11px;

            background: #fbfdff;

            padding: 12px 13px;

            font-size: 11px;
            color: var(--text);

            outline: none;

            transition: .2s;
        }

        .form-control:focus {
            border-color: #479ce9;
            box-shadow: 0 0 0 3px rgba(71,156,233,.12);
            background: white;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        /* =====================================
           TABLE
        ===================================== */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .admin-table th {
            padding: 13px 12px;

            background: #f1f6fd;
            color: #7890b1;

            font-size: 9px;
            font-weight: 800;

            text-align: left;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .admin-table th:first-child {
            border-radius: 9px 0 0 9px;
        }

        .admin-table th:last-child {
            border-radius: 0 9px 9px 0;
        }

        .admin-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf2f9;

            font-size: 10px;
            vertical-align: middle;
        }

        .admin-table tr:hover td {
            background: #f9fcff;
        }

        /* =====================================
           STATUS BADGES
        ===================================== */

        .status {
            display: inline-block;

            padding: 6px 10px;
            border-radius: 20px;

            font-size: 9px;
            font-weight: 800;
        }

        .status-active,
        .status-approved,
        .status-delivered {
            background: #e5f8f0;
            color: #169b70;
        }

        .status-pending {
            background: #fff4df;
            color: #c58a27;
        }

        .status-rejected,
        .status-cancelled {
            background: #fff0f2;
            color: #dc536c;
        }

        .status-default {
            background: #edf3fb;
            color: #6983a6;
        }

        /* =====================================
           ALERT
        ===================================== */

        .alert {
            border-radius: 12px;
            padding: 13px 16px;
            font-size: 11px;
            margin-bottom: 18px;
            line-height: 1.7;
        }

        .alert-success {
            background: #e8f9f1;
            color: #16845f;
        }

        .alert-danger {
            background: #fff0f2;
            color: #ca435d;
        }

        .alert-warning {
            background: #fff5df;
            color: #a97820;
        }

        .alert-info {
            background: #eaf4ff;
            color: #2871c4;
        }

        /* =====================================
           PAGINATION
        ===================================== */

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination svg {
            width: 15px;
        }

        /* =====================================
           MOBILE OVERLAY
        ===================================== */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 900;
            background: rgba(5, 22, 50, .45);
            backdrop-filter: blur(3px);
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media(max-width: 1050px) {
            .sidebar {
                width: 230px;
            }

            .main-content {
                margin-left: 230px;
            }
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 250px;
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: grid;
                place-items: center;
            }

            .topbar {
                padding: 0 20px;
            }

            .page-content {
                padding: 23px 20px;
            }
        }

        @media(max-width: 600px) {
            .topbar {
                height: 65px;
                padding: 0 13px;
            }

            .topbar-title {
                font-size: 12px;
            }

            .topbar-subtitle {
                font-size: 8px;
            }

            .page-content {
                padding: 20px 13px 30px;
            }

            .admin-badge {
                display: none;
            }

            .logout-button {
                padding: 10px 12px;
                font-size: 9px;
            }

            .page-heading h1 {
                font-size: 20px;
            }

            .panel {
                padding: 16px;
                border-radius: 16px;
            }
        }

        /* =====================================
           ACCESSIBILITY
        ===================================== */

        @media(prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- BACKGROUND -->
    <div class="background-orb orb-one"></div>
    <div class="background-orb orb-two"></div>
    <div class="background-orb orb-three"></div>

    <div class="admin-wrapper">

        <!-- =================================
             SIDEBAR
        ================================== -->

        <aside class="sidebar" id="adminSidebar">

            <div class="sidebar-content">

                <!-- BRAND -->
                <div class="brand">
                    <div class="brand-name">
                        MEAL<span>ORA.</span>
                    </div>

                    <div class="brand-subtitle">
                        SMART FOOD EXPERIENCE
                    </div>
                </div>

                <!-- ADMIN PROFILE -->
                <div class="admin-profile">

                    <div class="profile-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div>
                        <div class="profile-name">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </div>

                        <div class="profile-role">
                            Administrator MEALORA
                        </div>
                    </div>

                </div>

                <!-- NAVIGATION -->
                <div class="nav-heading">
                    MAIN WORKSPACE
                </div>

                @php
                    $menus = [
                        [
                            'label' => 'Dashboard',
                            'icon' => 'fa-house',
                            'route' => 'admin.dashboard',
                            'active' => 'admin.dashboard',
                        ],
                        [
                            'label' => 'Verifikasi Mitra',
                            'icon' => 'fa-circle-check',
                            'route' => 'admin.verifikasi.index',
                            'active' => 'admin.verifikasi.*',
                        ],
                        [
                            'label' => 'Data Mitra',
                            'icon' => 'fa-store',
                            'route' => 'admin.merchants.index',
                            'active' => 'admin.merchants.*',
                        ],
                        [
                            'label' => 'Data Pengguna',
                            'icon' => 'fa-users',
                            'route' => 'admin.users.index',
                            'active' => 'admin.users.*',
                        ],
                        [
                            'label' => 'Data Driver',
                            'icon' => 'fa-motorcycle',
                            'route' => 'admin.drivers.index',
                            'active' => 'admin.drivers.*',
                        ],
                        [
                            'label' => 'Data Produk',
                            'icon' => 'fa-box-open',
                            'route' => 'admin.products.index',
                            'active' => 'admin.products.*',
                        ],
                        [
                            'label' => 'Laporan',
                            'icon' => 'fa-chart-line',
                            'route' => 'admin.reports.index',
                            'active' => 'admin.reports.*',
                        ],
                        [
                            'label' => 'Pengaturan',
                            'icon' => 'fa-gear',
                            'route' => 'admin.settings.index',
                            'active' => 'admin.settings.*',
                        ],
                    ];
                @endphp

                <nav>

                    @foreach($menus as $menu)

                        @if(\Illuminate\Support\Facades\Route::has($menu['route']))

                            <a href="{{ route($menu['route']) }}"
                               class="nav-link {{ request()->routeIs($menu['active']) ? 'active' : '' }}">

                                <i class="fa-solid {{ $menu['icon'] }}"></i>

                                <span>{{ $menu['label'] }}</span>

                            </a>

                        @endif

                    @endforeach

                </nav>

            </div>

            <!-- SIDEBAR FOOTER -->
            <div class="sidebar-footer">

                <strong>
                    <i class="fa-solid fa-star"></i>
                    MEALORA CONTROL CENTER
                </strong>

                <p>
                    One beautiful workspace to manage your entire food ecosystem.
                </p>

                <div style="margin-top:10px;color:#9bcaff;font-size:8px">
                    MEALORA ADMIN PANEL · v1.0
                </div>

            </div>

        </aside>

        <!-- MOBILE OVERLAY -->
        <div class="sidebar-overlay"
             id="sidebarOverlay"
             onclick="closeSidebar()">
        </div>

        <!-- =================================
             MAIN CONTENT
        ================================== -->

        <main class="main-content">

            <!-- TOPBAR -->
            <header class="topbar">

                <div class="topbar-left">

                    <button class="menu-toggle"
                            type="button"
                            onclick="toggleSidebar()"
                            aria-label="Buka navigasi">

                        <i class="fa-solid fa-bars"></i>

                    </button>

                    <div>

                        <div class="topbar-title">
                            @yield('page-title', 'Dashboard Overview')
                        </div>

                        <div class="topbar-subtitle">
                            Your MEALORA administration workspace
                        </div>

                    </div>

                </div>

                <div class="topbar-actions">

                    <div class="admin-badge">
                        <i class="fa-solid fa-star"></i>
                        Admin Control Center
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="logout-button">
                            Keluar
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </button>

                    </form>

                </div>

            </header>

            <!-- =================================
                 PAGE CONTENT
            ================================== -->

            <section class="page-content">

                <!-- SUCCESS MESSAGE -->
                @if(session('success'))

                    <div class="alert alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('success') }}
                    </div>

                @endif

                <!-- ERROR MESSAGE -->
                @if(session('error'))

                    <div class="alert alert-danger">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ session('error') }}
                    </div>

                @endif

                <!-- WARNING MESSAGE -->
                @if(session('warning'))

                    <div class="alert alert-warning">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        {{ session('warning') }}
                    </div>

                @endif

                <!-- VALIDATION ERRORS -->
                @if($errors->any())

                    <div class="alert alert-danger">

                        <strong>
                            <i class="fa-solid fa-circle-exclamation"></i>
                            Periksa kembali data yang dimasukkan.
                        </strong>

                        <ul style="padding-left:20px;margin-top:8px">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <!-- CHILD PAGE -->
                @yield('content')

            </section>

        </main>

    </div>

    <!-- =====================================
         JAVASCRIPT
    ====================================== -->

    <script>
        const adminSidebar = document.getElementById('adminSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            adminSidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        }

        function closeSidebar() {
            adminSidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        }

        // Tutup sidebar setelah memilih menu pada layar mobile
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 900) {
                    closeSidebar();
                }
            });
        });

        // Tutup sidebar jika layar kembali ke desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth > 900) {
                closeSidebar();
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
