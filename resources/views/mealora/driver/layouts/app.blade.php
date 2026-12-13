
@php
    $user = auth()->user();
    $driver = $user?->driver;

    $currentRoute = request()->route()?->getName();

    $pageTitle = match (true) {
        request()->routeIs('driver.dashboard') => 'Dashboard Driver',
        request()->routeIs('driver.orders.*') => 'Manajemen Pesanan',
        request()->routeIs('driver.profile.*') => 'Profil Driver',
        request()->routeIs('driver.verification.status') => 'Status Verifikasi',
        default => 'Driver Center',
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Driver Center') | MEALORA</title>

    <meta name="description" content="MEALORA Driver Center - Kelola pesanan dan pengantaran makanan.">

    <style>
        :root {
            --primary: #398FE0;
            --primary-dark: #246DB5;
            --primary-light: #EAF4FF;
            --navy: #173B68;
            --navy-light: #285A91;

            --background: #F4F7FC;
            --surface: #FFFFFF;

            --text-primary: #29445F;
            --text-secondary: #8295AA;

            --border: #E3ECF5;

            --success: #239B67;
            --success-light: #E8F7EF;

            --warning: #C68A2B;
            --warning-light: #FFF5E5;

            --danger: #D45E62;
            --danger-light: #FDEEEF;

            --info: #398FE0;
            --info-light: #EAF4FF;

            --sidebar-width: 250px;
            --topbar-height: 76px;

            --shadow: 0 5px 20px rgba(35, 75, 120, 0.06);
            --radius: 13px;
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
            min-height: 100vh;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            color: var(--text-primary);
            background: var(--background);
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, textarea, select {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        img {
            max-width: 100%;
        }

        /* APPLICATION */

        .driver-app {
            min-height: 100vh;
        }

        /* SIDEBAR */

        .driver-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            z-index: 100;
            display: flex;
            flex-direction: column;
            color: #FFFFFF;
            background: linear-gradient(180deg, #173B68 0%, #2866A4 100%);
            overflow-y: auto;
            transition: transform .25s ease;
        }

        .driver-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .driver-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.25);
            border-radius: 10px;
        }

        .sidebar-brand {
            padding: 28px 22px 30px;
        }

        .sidebar-brand-name {
            font-size: 27px;
            font-weight: 850;
            letter-spacing: 1.5px;
        }

        .sidebar-brand-caption {
            display: block;
            margin-top: 5px;
            color: #C6DDF5;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .sidebar-content {
            padding: 0 17px 20px;
        }

        .sidebar-section-label {
            margin: 12px 10px;
            color: #B8D2ED;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 45px;
            padding: 0 13px;
            border-radius: 9px;
            color: #E6F1FC;
            font-size: 13px;
            transition: .2s ease;
        }

        .sidebar-menu-item:hover {
            background: rgba(255,255,255,.12);
        }

        .sidebar-menu-item.active {
            color: var(--primary-dark);
            background: #FFFFFF;
            font-weight: 750;
            box-shadow: 0 5px 15px rgba(10, 35, 65, .12);
        }

        .sidebar-menu-icon {
            display: inline-flex;
            width: 21px;
            height: 21px;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .sidebar-menu-text {
            flex: 1;
        }

        .sidebar-divider {
            height: 1px;
            margin: 17px 8px;
            background: rgba(255,255,255,.17);
        }

        .sidebar-bottom {
            padding: 0 17px 20px;
            margin-top: auto;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 9px;
            margin-bottom: 10px;
            border-radius: 10px;
            background: rgba(255,255,255,.09);
        }

        .sidebar-user-avatar {
            display: flex;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: var(--navy);
            background: #FFFFFF;
            font-size: 14px;
            font-weight: 800;
            overflow: hidden;
        }

        .sidebar-user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-user-info {
            min-width: 0;
        }

        .sidebar-user-info strong,
        .sidebar-user-info span {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user-info strong {
            font-size: 11px;
        }

        .sidebar-user-info span {
            margin-top: 4px;
            color: #C8DDF1;
            font-size: 10px;
        }

        .sidebar-logout {
            display: block;
            width: 100%;
            min-height: 42px;
            padding: 0 13px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 9px;
            color: #FFFFFF;
            background: transparent;
            font-size: 12px;
            text-align: left;
            transition: .2s;
        }

        .sidebar-logout:hover {
            background: rgba(255,255,255,.12);
        }

        /* MAIN AREA */

        .driver-main {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        /* TOPBAR */

        .driver-topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: var(--topbar-height);
            padding: 0 38px;
            border-bottom: 1px solid var(--border);
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(12px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .topbar-title {
            color: var(--navy);
            font-size: 18px;
            font-weight: 800;
        }

        .topbar-subtitle {
            margin-top: 4px;
            color: var(--text-secondary);
            font-size: 11px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-date {
            display: flex;
            align-items: center;
            gap: 8px;
            min-height: 38px;
            padding: 0 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: #64809B;
            background: #FFFFFF;
            font-size: 11px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .topbar-user-avatar {
            display: flex;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #FFFFFF;
            background: var(--primary);
            font-size: 12px;
            font-weight: 800;
            overflow: hidden;
        }

        .topbar-user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .topbar-user-info strong {
            display: block;
            color: var(--text-primary);
            font-size: 11px;
        }

        .topbar-user-info span {
            display: block;
            margin-top: 3px;
            color: var(--text-secondary);
            font-size: 10px;
        }

        .sidebar-toggle {
            display: none;
            width: 36px;
            height: 36px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--navy);
            background: #FFFFFF;
            font-size: 18px;
        }

        .sidebar-overlay {
            display: none;
        }

        /* PAGE CONTENT */

        .driver-content {
            width: 100%;
            max-width: 1700px;
            padding: 30px 38px 45px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-title {
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
        }

        .page-description {
            margin-top: 6px;
            color: var(--text-secondary);
            font-size: 12px;
            line-height: 1.6;
        }

        .page-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* CARDS */

        .driver-card {
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .driver-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .driver-card-title {
            color: var(--text-primary);
            font-size: 14px;
            font-weight: 800;
        }

        .driver-card-description {
            margin-top: 5px;
            color: var(--text-secondary);
            font-size: 11px;
        }

        /* BUTTONS */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 39px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 750;
            transition: .2s ease;
        }

        .btn-primary {
            color: #FFFFFF;
            background: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            color: #526F8A;
            background: #FFFFFF;
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: #F6FAFE;
        }

        .btn-success {
            color: #FFFFFF;
            background: var(--success);
        }

        .btn-danger {
            color: #FFFFFF;
            background: var(--danger);
        }

        .btn-warning {
            color: #FFFFFF;
            background: var(--warning);
        }

        .btn-sm {
            min-height: 32px;
            padding: 0 11px;
            font-size: 10px;
        }

        /* FORMS */

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #405D78;
            font-size: 11px;
            font-weight: 750;
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 42px;
            padding: 10px 13px;
            border: 1px solid #DCE6F0;
            border-radius: 8px;
            outline: none;
            color: var(--text-primary);
            background: #FFFFFF;
            font-size: 12px;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(57,143,224,.10);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-hint {
            display: block;
            margin-top: 6px;
            color: var(--text-secondary);
            font-size: 10px;
        }

        .form-error {
            display: block;
            margin-top: 6px;
            color: var(--danger);
            font-size: 10px;
        }

        /* TABLES */

        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #FFFFFF;
        }

        .driver-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .driver-table th {
            padding: 14px 15px;
            border-bottom: 1px solid var(--border);
            color: #71869B;
            background: #F8FAFD;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .driver-table td {
            padding: 14px 15px;
            border-bottom: 1px solid #EEF3F8;
            color: #526B83;
            font-size: 11px;
            vertical-align: middle;
        }

        .driver-table tr:last-child td {
            border-bottom: 0;
        }

        .driver-table tbody tr:hover {
            background: #FAFCFF;
        }

        /* STATUS BADGES */

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-pending {
            color: var(--warning);
            background: var(--warning-light);
        }

        .status-processing,
        .status-assigned {
            color: #B47C20;
            background: #FFF4DF;
        }

        .status-completed,
        .status-active,
        .status-picked_up {
            color: var(--success);
            background: var(--success-light);
        }

        .status-rejected,
        .status-cancelled,
        .status-inactive {
            color: var(--danger);
            background: var(--danger-light);
        }

        .status-info,
        .status-delivering,
        .status-ready {
            color: var(--info);
            background: var(--info-light);
        }

        /* ALERTS */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 16px;
            margin-bottom: 18px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 11px;
            line-height: 1.6;
        }

        .alert-success {
            color: #247B55;
            background: #EAF8F0;
            border-color: #CDEDD9;
        }

        .alert-danger {
            color: #B84950;
            background: #FFF0F0;
            border-color: #F6D1D3;
        }

        .alert-warning {
            color: #986B21;
            background: #FFF8E9;
            border-color: #F4E4B8;
        }

        .alert-info {
            color: #3478B4;
            background: #EEF7FF;
            border-color: #D7EAFE;
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 45px 20px;
            color: var(--text-secondary);
            text-align: center;
        }

        .empty-state-icon {
            margin-bottom: 12px;
            font-size: 35px;
        }

        .empty-state-title {
            margin-bottom: 6px;
            color: #496783;
            font-size: 13px;
            font-weight: 800;
        }

        .empty-state-description {
            font-size: 11px;
            line-height: 1.6;
        }

        /* PAGINATION */

        .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-top: 18px;
        }

        .pagination-info {
            color: var(--text-secondary);
            font-size: 10px;
        }

        .pagination-wrapper nav {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .pagination-wrapper nav a,
        .pagination-wrapper nav span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 31px;
            height: 31px;
            padding: 0 8px;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: #668098;
            background: #FFFFFF;
            font-size: 10px;
        }

        .pagination-wrapper nav .active span,
        .pagination-wrapper nav span[aria-current="page"] {
            color: #FFFFFF;
            background: var(--primary);
            border-color: var(--primary);
        }

        /* UTILITIES */

        .text-primary { color: var(--primary); }
        .text-success { color: var(--success); }
        .text-danger { color: var(--danger); }
        .text-muted { color: var(--text-secondary); }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: 800; }

        .mt-1 { margin-top: 5px; }
        .mt-2 { margin-top: 10px; }
        .mt-3 { margin-top: 15px; }
        .mt-4 { margin-top: 20px; }

        .mb-1 { margin-bottom: 5px; }
        .mb-2 { margin-bottom: 10px; }
        .mb-3 { margin-bottom: 15px; }
        .mb-4 { margin-bottom: 20px; }

        .d-flex { display: flex; }
        .align-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 10px; }
        .w-100 { width: 100%; }

        /* FOOTER */

        .driver-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 22px 0 5px;
            color: #9AAABC;
            font-size: 10px;
        }

        /* RESPONSIVE */

        @media (min-width: 1500px) {
            .driver-content {
                padding-right: 50px;
                padding-left: 50px;
            }

            .driver-topbar {
                padding-right: 50px;
                padding-left: 50px;
            }
        }

        @media (max-width: 1150px) {
            .driver-content {
                padding-right: 25px;
                padding-left: 25px;
            }

            .driver-topbar {
                padding-right: 25px;
                padding-left: 25px;
            }
        }

        @media (max-width: 768px) {
            .driver-sidebar {
                transform: translateX(-100%);
            }

            .driver-sidebar.open {
                transform: translateX(0);
            }

            .driver-main {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(15, 35, 60, .45);
            }

            .driver-topbar {
                min-height: 65px;
                padding: 0 16px;
            }

            .topbar-date,
            .topbar-user-info {
                display: none;
            }

            .driver-content {
                padding: 22px 16px 35px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 21px;
            }

            .driver-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="driver-app">

    {{-- SIDEBAR --}}
    <aside class="driver-sidebar" id="driverSidebar">

        <div class="sidebar-brand">
            <div class="sidebar-brand-name">MEALORA</div>
            <span class="sidebar-brand-caption">DRIVER CENTER</span>
        </div>

        <div class="sidebar-content">

            <div class="sidebar-section-label">Menu Utama</div>

            <nav class="sidebar-menu">

                <a href="{{ route('driver.dashboard') }}"
                   class="sidebar-menu-item {{ request()->routeIs('driver.dashboard') ? 'active' : '' }}">
                    <span class="sidebar-menu-icon">▦</span>
                    <span class="sidebar-menu-text">Dashboard</span>
                </a>

                <a href="{{ route('driver.orders.index') }}"
                   class="sidebar-menu-item {{ request()->routeIs('driver.orders.index', 'driver.orders.show') ? 'active' : '' }}">
                    <span class="sidebar-menu-icon">🛵</span>
                    <span class="sidebar-menu-text">Pesanan Tersedia</span>
                </a>

                <a href="{{ route('driver.orders.history') }}"
                   class="sidebar-menu-item {{ request()->routeIs('driver.orders.history') ? 'active' : '' }}">
                    <span class="sidebar-menu-icon">◷</span>
                    <span class="sidebar-menu-text">Riwayat Pengantaran</span>
                </a>

            </nav>

            <div class="sidebar-divider"></div>

            <div class="sidebar-section-label">Akun Saya</div>

            <nav class="sidebar-menu">

                <a href="{{ route('driver.profile.edit') }}"
                   class="sidebar-menu-item {{ request()->routeIs('driver.profile.*') ? 'active' : '' }}">
                    <span class="sidebar-menu-icon">♙</span>
                    <span class="sidebar-menu-text">Profil Driver</span>
                </a>

            </nav>

        </div>

        <div class="sidebar-bottom">

            <div class="sidebar-user">

                <div class="sidebar-user-avatar">
                    @if($driver?->photo)
                        <img src="{{ asset('storage/' . $driver->photo) }}" alt="Foto Driver">
                    @else
                        {{ strtoupper(substr($user?->name ?? 'D', 0, 1)) }}
                    @endif
                </div>

                <div class="sidebar-user-info">
                    <strong>{{ $user?->name ?? 'Driver MEALORA' }}</strong>
                    <span>Driver MEALORA</span>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout">
                    ↪ &nbsp; Keluar dari Akun
                </button>
            </form>

        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- MAIN --}}
    <div class="driver-main">

        {{-- TOPBAR --}}
        <header class="driver-topbar">

            <div class="topbar-left">

                <button type="button" class="sidebar-toggle" id="sidebarToggle">
                    ☰
                </button>

                <div>
                    <div class="topbar-title">@yield('page-heading', $pageTitle)</div>
                    <div class="topbar-subtitle">
                        Selamat bekerja dan semangat mengantar pesanan!
                    </div>
                </div>

            </div>

            <div class="topbar-right">

                <div class="topbar-date">
                    📅 {{ now()->translatedFormat('d F Y') }}
                </div>

                <div class="topbar-user">

                    <div class="topbar-user-avatar">
                        @if($driver?->photo)
                            <img src="{{ asset('storage/' . $driver->photo) }}" alt="Foto Driver">
                        @else
                            {{ strtoupper(substr($user?->name ?? 'D', 0, 1)) }}
                        @endif
                    </div>

                    <div class="topbar-user-info">
                        <strong>{{ $user?->name ?? 'Driver' }}</strong>
                        <span>Driver MEALORA</span>
                    </div>

                </div>

            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <main class="driver-content">

            {{-- NOTIFICATIONS --}}

            @if(session('success'))
                <div class="alert alert-success">
                    <strong>Berhasil!</strong>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <strong>Gagal!</strong>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning">
                    <strong>Perhatian!</strong>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">
                    <strong>Informasi!</strong>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            {{-- VALIDATION ERRORS --}}

            @if($errors->any())
                <div class="alert alert-danger">
                    <div>
                        <strong>Periksa kembali data yang kamu masukkan:</strong>

                        <ul style="margin: 8px 0 0 18px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- PAGE SLOT --}}

            @yield('content')

            <footer class="driver-footer">
                <span>© {{ date('Y') }} MEALORA Driver Center.</span>
                <span>Antarkan makanan, hadirkan kebahagiaan.</span>
            </footer>

        </main>

    </div>

</div>

{{-- SIDEBAR SCRIPT --}}
<script>
    const sidebar = document.getElementById('driverSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    }

    toggle?.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay?.addEventListener('click', closeSidebar);
</script>

@stack('scripts')

</body>
</html>
