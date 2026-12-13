
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MEALORA') | Food Experience</title>

    <meta name="theme-color" content="#173EA9">
    <meta name="description" content="MEALORA - Temukan makanan favoritmu, nikmati pengalaman pesan makanan yang lebih menyenangkan.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =====================================================
           MEALORA CUSTOMER DESIGN SYSTEM
           MODERN PREMIUM FOOD EXPERIENCE
        ===================================================== */

        :root {
            --primary: #2455D6;
            --primary-dark: #173EA9;
            --primary-deep: #102F82;
            --primary-soft: #EEF3FF;
            --primary-pale: #F6F8FF;

            --secondary: #FFB547;
            --secondary-dark: #F39A22;
            --secondary-soft: #FFF5E5;

            --text: #202B45;
            --text-dark: #15213B;
            --muted: #8490A5;
            --muted-light: #A9B2C2;

            --background: #F7F9FD;
            --surface: #FFFFFF;
            --border: #E9EDF5;

            --success: #16A36A;
            --success-soft: #E8F8F0;

            --danger: #E74C5B;
            --danger-soft: #FFF0F1;

            --purple: #8156D9;
            --purple-soft: #F2EDFF;

            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 22px;
            --radius-xl: 28px;

            --shadow-sm: 0 3px 12px rgba(32, 55, 110, 0.04);
            --shadow-md: 0 8px 28px rgba(32, 55, 110, 0.07);
            --shadow-lg: 0 15px 45px rgba(32, 55, 110, 0.10);

            --sidebar-width: 258px;
            --navbar-height: 82px;

            --transition: all .25s ease;
        }

        /* =====================================================
           RESET
        ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scrollbar-color: #CBD5EA #F7F9FD;
            scrollbar-width: thin;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--background);
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        body,
        button,
        input,
        select,
        textarea {
            font-family: 'DM Sans', sans-serif;
        }

        button,
        input,
        select,
        textarea {
            font-size: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        ul {
            list-style: none;
        }

        /* =====================================================
           MAIN WRAPPER
        ===================================================== */

        .customer-wrapper {
            min-height: 100vh;
            width: 100%;
        }

        .customer-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
        }

        .customer-content {
            width: 100%;
            max-width: 1700px;
            margin: 0 auto;
            padding: 34px 40px;
            flex: 1;
            min-height: calc(100vh - var(--navbar-height));
        }

        /* =====================================================
           PAGE HEADER
        ===================================================== */

        .customer-page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 30px;
        }

        .customer-page-header h1 {
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.7px;
        }

        .customer-page-header p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 7px;
            line-height: 1.7;
        }

        .page-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 9px;
        }

        .page-eyebrow i {
            color: var(--secondary-dark);
        }

        /* =====================================================
           SECTION
        ===================================================== */

        .customer-section {
            margin-bottom: 35px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
        }

        .section-heading h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 19px;
            font-weight: 700;
            color: var(--text-dark);
            letter-spacing: -.3px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .section-heading a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            transition: var(--transition);
        }

        .section-heading a:hover {
            color: var(--primary-dark);
            gap: 11px;
        }

        /* =====================================================
           BUTTON SYSTEM
        ===================================================== */

        .mealora-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 20px;
            border: 1px solid transparent;
            border-radius: var(--radius-sm);
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(36, 85, 214, .17);
        }

        .mealora-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(36, 85, 214, .24);
        }

        .mealora-btn:active {
            transform: translateY(0);
        }

        .mealora-btn-outline {
            background: white;
            color: var(--primary);
            border-color: #DCE5FA;
            box-shadow: none;
        }

        .mealora-btn-outline:hover {
            background: var(--primary-soft);
            border-color: var(--primary);
        }

        .mealora-btn-orange {
            background: linear-gradient(135deg, #FFC56A, #FF9F36);
            color: #603B0B;
            box-shadow: 0 5px 15px rgba(255, 181, 71, .2);
        }

        .mealora-btn-orange:hover {
            background: linear-gradient(135deg, #FFB547, #F39A22);
        }

        /* =====================================================
           CARD SYSTEM
        ===================================================== */

        .mealora-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .mealora-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: #D8E2FA;
        }

        /* =====================================================
           BADGE SYSTEM
        ===================================================== */

        .mealora-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 800;
        }

        .badge-primary {
            color: var(--primary);
            background: var(--primary-soft);
        }

        .badge-success {
            color: var(--success);
            background: var(--success-soft);
        }

        .badge-warning {
            color: #A96A08;
            background: var(--secondary-soft);
        }

        .badge-danger {
            color: var(--danger);
            background: var(--danger-soft);
        }

        .badge-purple {
            color: var(--purple);
            background: var(--purple-soft);
        }

        /* =====================================================
           FORM ELEMENTS
        ===================================================== */

        .mealora-input {
            width: 100%;
            min-height: 44px;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: white;
            color: var(--text);
            outline: none;
            font-size: 13px;
            transition: var(--transition);
        }

        .mealora-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(36, 85, 214, .08);
        }

        .mealora-input::placeholder {
            color: var(--muted-light);
        }

        /* =====================================================
           EMPTY STATE
        ===================================================== */

        .mealora-empty-state {
            background: white;
            border: 1px dashed #D9E2F3;
            border-radius: var(--radius-lg);
            padding: 45px 20px;
            text-align: center;
        }

        .mealora-empty-state i {
            color: #9BAFDF;
            font-size: 40px;
            margin-bottom: 16px;
        }

        .mealora-empty-state h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: var(--text-dark);
            margin-bottom: 7px;
        }

        .mealora-empty-state p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* =====================================================
           FOOTER
        ===================================================== */

        .customer-footer {
            background: white;
            border-top: 1px solid var(--border);
            padding: 22px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .footer-brand {
            font-family: 'Poppins', sans-serif;
            color: var(--primary);
            font-size: 14px;
            font-weight: 800;
        }

        .footer-brand span {
            color: var(--secondary-dark);
        }

        .customer-footer p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* =====================================================
           SCROLLBAR
        ===================================================== */

        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: #F2F5FB;
        }

        ::-webkit-scrollbar-thumb {
            background: #CAD4E8;
            border-radius: 20px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #9AAED2;
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 1200px) {
            :root {
                --sidebar-width: 230px;
            }

            .customer-content {
                padding: 28px 25px;
            }
        }

        @media (max-width: 992px) {
            :root {
                --sidebar-width: 0px;
            }

            .customer-main {
                margin-left: 0;
            }

            .customer-content {
                padding: 25px 22px;
            }
        }

        @media (max-width: 768px) {
            .customer-content {
                padding: 22px 16px 30px;
                min-height: calc(100vh - 130px);
            }

            .customer-page-header h1 {
                font-size: 22px;
            }

            .section-heading h2 {
                font-size: 17px;
            }

            .customer-footer {
                padding: 18px 16px;
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .customer-content {
                padding: 18px 13px 25px;
            }

            .customer-page-header {
                margin-bottom: 23px;
            }

            .customer-page-header h1 {
                font-size: 20px;
            }

            .section-heading {
                margin-bottom: 15px;
            }

            .mealora-btn {
                padding: 10px 15px;
                font-size: 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="customer-wrapper">

        {{-- SIDEBAR CUSTOMER --}}
        @include('mealora.customer.components.sidebar')

        <div class="customer-main">

            {{-- NAVBAR CUSTOMER --}}
            @include('mealora.customer.components.navbar')

            {{-- MAIN CONTENT --}}
            <main class="customer-content">
                @yield('content')
            </main>

            {{-- FOOTER CUSTOMER --}}
            @include('mealora.customer.components.footer')

        </div>

    </div>

    @stack('scripts')

</body>
</html>
