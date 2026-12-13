
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Points | MEALORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f5f8fa;
            color: #263746;
        }

        .navbar {
            height: 76px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
        }

        .logo {
            font-size: 25px;
            font-weight: 900;
            color: #2478bd;
            text-decoration: none;
        }

        .logo span {
            color: #45b879;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: #647482;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #36a96d;
        }

        .profile {
            background: #eff8f3;
            color: #319966;
            padding: 9px 16px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 13px;
        }

        .container {
            width: 84%;
            max-width: 1200px;
            margin: 42px auto;
        }

        .breadcrumb {
            color: #94a1aa;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: #399d70;
            text-decoration: none;
            font-weight: 800;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-size: 30px;
            font-weight: 900;
            color: #253d4d;
            margin-bottom: 6px;
        }

        .page-heading p {
            color: #84929d;
            font-size: 14px;
        }

        .balance-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #167f75, #39b77b);
            border-radius: 23px;
            padding: 36px 40px;
            color: white;
            box-shadow: 0 12px 30px rgba(35, 160, 112, .18);
        }

        .balance-card::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            right: -65px;
            top: -110px;
            border-radius: 50%;
            background: rgba(255,255,255,.10);
        }

        .balance-card::after {
            content: "";
            position: absolute;
            width: 170px;
            height: 170px;
            right: 130px;
            bottom: -110px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
        }

        .balance-content {
            position: relative;
            z-index: 1;
        }

        .balance-label {
            font-size: 14px;
            font-weight: 700;
            opacity: .9;
        }

        .balance-number {
            font-size: 48px;
            font-weight: 900;
            margin: 9px 0 5px;
        }

        .balance-number span {
            font-size: 18px;
            font-weight: 800;
        }

        .balance-description {
            font-size: 13px;
            opacity: .88;
        }

        .balance-icon {
            position: absolute;
            right: 25px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 90px;
            opacity: .17;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 24px 0 34px;
        }

        .info-card {
            background: #ffffff;
            border-radius: 17px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            border: 1px solid #edf1f3;
        }

        .info-icon {
            width: 49px;
            height: 49px;
            border-radius: 14px;
            background: #e9f8ef;
            color: #39a96d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .info-card h3 {
            font-size: 21px;
            font-weight: 900;
            color: #294052;
        }

        .info-card p {
            font-size: 12px;
            color: #8b99a2;
            margin-top: 2px;
        }

        .section-card {
            background: #ffffff;
            border-radius: 19px;
            padding: 27px;
            border: 1px solid #edf1f3;
            margin-bottom: 25px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 23px;
        }

        .section-heading h2 {
            font-size: 19px;
            font-weight: 900;
            color: #294052;
        }

        .section-heading span {
            font-size: 12px;
            color: #8a989f;
        }

        .transaction {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 17px 0;
            border-bottom: 1px solid #eff2f3;
            gap: 15px;
        }

        .transaction:last-child {
            border-bottom: none;
        }

        .transaction-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .transaction-icon {
            width: 43px;
            height: 43px;
            background: #e9f8ef;
            color: #35a86d;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .transaction-info h4 {
            font-size: 14px;
            color: #344957;
            font-weight: 800;
        }

        .transaction-info p {
            font-size: 11px;
            color: #98a4ab;
            margin-top: 4px;
        }

        .points {
            color: #31a56a;
            font-weight: 900;
            font-size: 15px;
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #94a2aa;
        }

        .empty-state i {
            font-size: 42px;
            color: #b8dfc6;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            color: #526675;
            font-size: 17px;
            margin-bottom: 7px;
        }

        .empty-state p {
            font-size: 13px;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav div:first-child {
            display: none;
        }

        .pagination nav div:last-child {
            display: flex;
            justify-content: center;
        }

        .pagination a,
        .pagination span {
            padding: 8px 13px;
            margin: 0 3px;
            border-radius: 8px;
            font-size: 12px;
            text-decoration: none;
        }

        .pagination a {
            background: #eff8f3;
            color: #319966;
        }

        .pagination span[aria-current="page"] span {
            background: #35a86d;
            color: white;
        }

        .how-it-works {
            background: #eef8f2;
            border: 1px solid #e0f0e5;
            border-radius: 17px;
            padding: 23px;
            margin-top: 25px;
        }

        .how-it-works h3 {
            color: #27865b;
            font-size: 16px;
            font-weight: 900;
            margin-bottom: 9px;
        }

        .how-it-works p {
            color: #647d70;
            font-size: 13px;
            line-height: 1.8;
        }

        .footer {
            text-align: center;
            padding: 30px 15px;
            color: #a0acb3;
            font-size: 12px;
        }

        @media(max-width: 768px) {
            .navbar {
                padding: 0 5%;
                height: 65px;
            }

            .nav-links {
                display: none;
            }

            .container {
                width: 91%;
                margin: 28px auto;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .balance-card {
                padding: 28px 24px;
            }

            .balance-number {
                font-size: 38px;
            }

            .balance-icon {
                font-size: 65px;
                right: 12px;
            }

            .info-grid {
                gap: 12px;
            }

            .info-card {
                padding: 15px 12px;
                gap: 10px;
            }

            .info-icon {
                width: 40px;
                height: 40px;
                font-size: 17px;
            }

            .info-card h3 {
                font-size: 17px;
            }

            .section-card {
                padding: 19px 15px;
            }

            .transaction-info h4 {
                font-size: 12px;
            }

            .points {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="{{ route('customer.dashboard') }}" class="logo">
            MEA<span>LORA.</span>
        </a>

        <div class="nav-links">
            <a href="{{ route('customer.dashboard') }}">Beranda</a>
            <a href="{{ route('customer.products.index') }}">Produk</a>
            <a href="{{ route('customer.eco-food.index') }}">Eco Food</a>
            <a href="{{ route('customer.eco-points.index') }}" class="active">Eco Points</a>
            <a href="{{ route('orders.index') }}">Pesanan</a>
        </div>

        <div class="profile">
            <i class="fa-solid fa-user"></i>
            {{ auth()->user()->name }}
        </div>
    </nav>


    <!-- MAIN CONTENT -->
    <main class="container">

        <div class="breadcrumb">
            <a href="{{ route('customer.dashboard') }}">Beranda</a>
            <span> / Eco Points</span>
        </div>

        <div class="page-heading">
            <h1>My Eco Points 🌱</h1>
            <p>Kumpulkan poin dari setiap pembelian produk Eco Food dan dukung gaya hidup yang lebih ramah lingkungan.</p>
        </div>


        <!-- BALANCE CARD -->
        <section class="balance-card">
            <div class="balance-content">
                <div class="balance-label">
                    <i class="fa-solid fa-leaf"></i>
                    Total Saldo Eco Points
                </div>

                <div class="balance-number">
                    {{ number_format($ecoPoints, 0, ',', '.') }}
                    <span>Points</span>
                </div>

                <div class="balance-description">
                    Terima kasih telah menjadi bagian dari gerakan ramah lingkungan!
                </div>
            </div>

            <i class="fa-solid fa-seedling balance-icon"></i>
        </section>


        <!-- INFORMATION CARDS -->
        <section class="info-grid">

            <div class="info-card">
                <div class="info-icon">
                    <i class="fa-solid fa-coins"></i>
                </div>

                <div>
                    <h3>{{ number_format($ecoPoints, 0, ',', '.') }}</h3>
                    <p>Saldo poin saat ini</p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">
                    <i class="fa-solid fa-gift"></i>
                </div>

                <div>
                    <h3>{{ $transactions->total() }}</h3>
                    <p>Transaksi perolehan poin</p>
                </div>
            </div>

        </section>


        <!-- TRANSACTION HISTORY -->
        <section class="section-card">

            <div class="section-heading">
                <h2>
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Riwayat Eco Points
                </h2>

                <span>{{ $transactions->total() }} transaksi</span>
            </div>

            @forelse($transactions as $transaction)

                <div class="transaction">

                    <div class="transaction-left">

                        <div class="transaction-icon">
                            <i class="fa-solid fa-leaf"></i>
                        </div>

                        <div class="transaction-info">
                            <h4>
                                {{ $transaction->description ?? 'Reward Eco Food' }}
                            </h4>

                            <p>
                                {{ $transaction->created_at->format('d M Y, H:i') }}

                                @if($transaction->order_id)
                                    · Pesanan #{{ $transaction->order_id }}
                                @endif
                            </p>
                        </div>

                    </div>

                    <div class="points">
                        +{{ number_format($transaction->points, 0, ',', '.') }} Poin
                    </div>

                </div>

            @empty

                <div class="empty-state">
                    <i class="fa-solid fa-seedling"></i>

                    <h3>Belum Ada Eco Points</h3>

                    <p>
                        Kamu belum memiliki riwayat perolehan poin.
                        Yuk, mulai pesan produk Eco Food!
                    </p>
                </div>

            @endforelse

            @if($transactions->hasPages())
                <div class="pagination">
                    {{ $transactions->links() }}
                </div>
            @endif

        </section>


        <!-- HOW TO EARN POINTS -->
        <section class="how-it-works">
            <h3>
                <i class="fa-solid fa-circle-info"></i>
                Bagaimana Cara Mendapatkan Eco Points?
            </h3>

            <p>
                Setiap pembelian produk Eco Food akan memberikan
                <strong>50 Eco Points untuk setiap unit produk</strong>.
                Poin akan otomatis masuk ke saldo setelah pesanan
                berhasil diselesaikan oleh Driver.
            </p>
        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">
        © {{ date('Y') }} MEALORA. Eat Better, Live Greener.
    </footer>

</body>
</html>
