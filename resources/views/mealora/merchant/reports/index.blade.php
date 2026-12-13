
@extends('mealora.merchant.layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')
@section('page-subtitle', 'Pantau performa dan pendapatan tokomu di MEALORA.')

@section('content')

@php
    $reports = [
        'daily' => $dailyReport ?? [],
        'weekly' => $weeklyReport ?? [],
        'monthly' => $monthlyReport ?? [],
    ];
@endphp

{{-- HEADER HALAMAN --}}
<div class="page-header">
    <div>
        <h2 class="page-title">Laporan Penjualan</h2>
        <p class="page-description">
            Analisis perkembangan penjualan dan pendapatan tokomu.
        </p>
    </div>

    <div class="page-actions">
        <a href="{{ route('merchant.reports.transactions') }}" class="btn btn-primary">
            <i class="fa-solid fa-receipt"></i>
            Detail Transaksi
        </a>
    </div>
</div>

{{-- TOTAL PENDAPATAN --}}
<section class="revenue-card">
    <div class="revenue-background-decoration"></div>

    <div class="revenue-content">
        <div class="revenue-top">
            <div>
                <span class="revenue-label">Total Pendapatan</span>

                <h2 class="revenue-value" id="revenueValue">
                    Rp0
                </h2>

                <p class="revenue-description" id="periodInfo">
                    Laporan 7 hari terakhir
                </p>
            </div>

            <div class="revenue-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        <div class="revenue-bottom">
            <div class="growth-indicator" id="growthValue">
                <i class="fa-solid fa-arrow-right"></i>
                <span>0%</span>
            </div>

            <span class="growth-caption">
                Pertumbuhan dibanding periode sebelumnya
            </span>
        </div>
    </div>
</section>

{{-- GRAFIK PENDAPATAN --}}
<section class="merchant-card report-chart-card">

    <div class="merchant-card-header report-chart-header">
        <div>
            <h3>
                <i class="fa-solid fa-chart-column"></i>
                Grafik Pendapatan
            </h3>

            <p>
                Perkembangan pendapatan berdasarkan periode laporan.
            </p>
        </div>

        <div class="period-tabs" role="group" aria-label="Pilih periode laporan">

            <button
                type="button"
                class="period-tab active"
                data-period="daily"
                aria-pressed="true"
            >
                Harian
            </button>

            <button
                type="button"
                class="period-tab"
                data-period="weekly"
                aria-pressed="false"
            >
                Mingguan
            </button>

            <button
                type="button"
                class="period-tab"
                data-period="monthly"
                aria-pressed="false"
            >
                Bulanan
            </button>

        </div>
    </div>

    <div class="chart-summary">
        <div>
            <span class="chart-summary-label">Pendapatan Periode Terpilih</span>

            <strong id="chartRevenueValue">
                Rp0
            </strong>
        </div>

        <span class="chart-period-badge" id="chartPeriodBadge">
            Harian
        </span>
    </div>

    <div class="chart-wrapper">

        <div class="chart-axis" id="chartAxis">
            <span>Rp0</span>
            <span>Rp0</span>
            <span>Rp0</span>
            <span>Rp0</span>
            <span>Rp0</span>
        </div>

        <div class="chart-content">
            <div class="chart-grid" id="chartBars"></div>
            <div class="chart-labels" id="chartLabels"></div>
        </div>

    </div>

    <div class="empty-chart" id="emptyChart" style="display:none;">
        <div class="empty-chart-icon">
            <i class="fa-solid fa-chart-simple"></i>
        </div>

        <strong>Belum Ada Data Pendapatan</strong>

        <p>
            Data grafik akan muncul ketika terdapat transaksi yang menghasilkan pendapatan.
        </p>
    </div>

    <div class="chart-legend">
        <span class="legend-dot"></span>
        Pendapatan
    </div>

</section>

{{-- RINGKASAN PENJUALAN --}}
<section class="report-summary-section">

    <div class="section-heading">
        <div>
            <h3>Ringkasan Penjualan</h3>
            <p>Informasi transaksi pada periode yang dipilih.</p>
        </div>
    </div>

    <div class="summary-grid">

        {{-- TOTAL TRANSAKSI --}}
        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon blue">
                    <i class="fa-solid fa-receipt"></i>
                </div>

                <span class="summary-period">Periode terpilih</span>
            </div>

            <div class="summary-label">Total Transaksi</div>

            <div class="summary-value" id="transactionValue">
                0
            </div>

            <p class="summary-description">
                Jumlah transaksi berhasil
            </p>
        </article>

        {{-- RATA-RATA TRANSAKSI --}}
        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon purple">
                    <i class="fa-solid fa-calculator"></i>
                </div>

                <span class="summary-period">Periode terpilih</span>
            </div>

            <div class="summary-label">Rata-rata Transaksi</div>

            <div class="summary-value currency-value" id="averageValue">
                Rp0
            </div>

            <p class="summary-description">
                Rata-rata nilai setiap transaksi
            </p>
        </article>

        {{-- TOTAL PENDAPATAN --}}
        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon green">
                    <i class="fa-solid fa-money-bill-trend-up"></i>
                </div>

                <span class="summary-period">Periode terpilih</span>
            </div>

            <div class="summary-label">Total Pendapatan</div>

            <div class="summary-value currency-value" id="summaryRevenue">
                Rp0
            </div>

            <p class="summary-description">
                Akumulasi pendapatan transaksi
            </p>
        </article>

    </div>

</section>

{{-- AKSES DETAIL TRANSAKSI --}}
<section class="transaction-access-card">
    <div class="transaction-access-icon">
        <i class="fa-solid fa-file-invoice-dollar"></i>
    </div>

    <div class="transaction-access-content">
        <h3>Periksa Detail Transaksi</h3>

        <p>
            Lihat daftar transaksi, informasi pelanggan, tanggal pembayaran,
            dan nilai setiap transaksi toko.
        </p>
    </div>

    <a href="{{ route('merchant.reports.transactions') }}" class="btn btn-primary">
        Lihat Detail
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</section>

@endsection

@push('styles')
<style>
    /* REVENUE CARD */
    .revenue-card {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        margin-bottom: 22px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(120deg, #398FE0 0%, #246DB5 55%, #173B68 100%);
        box-shadow: 0 10px 25px rgba(36,109,181,.16);
    }

    .revenue-background-decoration {
        position: absolute;
        width: 250px;
        height: 250px;
        top: -130px;
        right: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }

    .revenue-background-decoration::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        top: 120px;
        left: 120px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
    }

    .revenue-content {
        position: relative;
        z-index: 1;
    }

    .revenue-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
    }

    .revenue-label {
        display: block;
        color: rgba(255,255,255,.83);
        font-size: 12px;
        font-weight: 650;
        margin-bottom: 10px;
    }

    .revenue-value {
        color: #fff;
        font-size: 34px;
        font-weight: 900;
        letter-spacing: -.8px;
        overflow-wrap: anywhere;
    }

    .revenue-description {
        color: rgba(255,255,255,.75);
        font-size: 11px;
        margin-top: 9px;
    }

    .revenue-icon {
        width: 57px;
        height: 57px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 17px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: 24px;
    }

    .revenue-bottom {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 22px;
    }

    .growth-indicator {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 30px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: 11px;
        font-weight: 850;
    }

    .growth-indicator.positive {
        background: rgba(220,255,232,.20);
        color: #E1FFEC;
    }

    .growth-indicator.negative {
        background: rgba(255,225,225,.20);
        color: #FFE4E4;
    }

    .growth-caption {
        color: rgba(255,255,255,.75);
        font-size: 10px;
    }

    /* CHART */
    .report-chart-card {
        margin-bottom: 22px;
    }

    .report-chart-header {
        align-items: center;
        flex-wrap: wrap;
    }

    .merchant-card-header h3 {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #173B68;
        font-size: 15px;
        font-weight: 800;
    }

    .merchant-card-header h3 i {
        color: #398FE0;
    }

    .merchant-card-header p {
        color: #8295AA;
        font-size: 11px;
        margin-top: 5px;
    }

    .period-tabs {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 4px;
        border-radius: 11px;
        background: #F0F6FD;
    }

    .period-tab {
        padding: 9px 15px;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #728BA5;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        transition: .2s ease;
    }

    .period-tab:hover {
        color: #246DB5;
        background: #E4F0FC;
    }

    .period-tab.active {
        color: #fff;
        background: linear-gradient(135deg, #398FE0, #246DB5);
        box-shadow: 0 3px 8px rgba(36,109,181,.17);
    }

    .chart-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: 22px;
        margin-bottom: 8px;
    }

    .chart-summary-label {
        display: block;
        color: #8295AA;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .chart-summary strong {
        display: block;
        color: #173B68;
        font-size: 20px;
        font-weight: 900;
    }

    .chart-period-badge {
        padding: 7px 11px;
        border-radius: 20px;
        background: #EAF4FF;
        color: #246DB5;
        font-size: 10px;
        font-weight: 800;
    }

    .chart-wrapper {
        display: flex;
        gap: 12px;
        height: 255px;
        margin-top: 15px;
    }

    .chart-axis {
        width: 65px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding-bottom: 26px;
        text-align: right;
        color: #8295AA;
        font-size: 9px;
    }

    .chart-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        min-width: 0;
    }

    .chart-grid {
        position: relative;
        display: flex;
        flex: 1;
        align-items: flex-end;
        justify-content: space-around;
        gap: 10px;
        border-bottom: 1px solid #DCE6F1;
        background: repeating-linear-gradient(
            to bottom,
            transparent 0,
            transparent calc(25% - 1px),
            #EAF1F8 calc(25% - 1px),
            #EAF1F8 25%
        );
    }

    .chart-column {
        display: flex;
        flex: 1;
        align-items: flex-end;
        justify-content: center;
        height: 100%;
        min-width: 0;
    }

    .chart-bar {
        width: 55%;
        max-width: 43px;
        min-height: 0;
        border-radius: 7px 7px 0 0;
        background: linear-gradient(180deg, #91C9FA, #398FE0);
        transition: height .3s ease, background .2s ease;
        cursor: pointer;
    }

    .chart-bar:hover {
        background: linear-gradient(180deg, #398FE0, #173B68);
    }

    .chart-labels {
        display: flex;
        justify-content: space-around;
        gap: 10px;
        padding-top: 10px;
    }

    .chart-labels span {
        flex: 1;
        min-width: 0;
        color: #8295AA;
        text-align: center;
        font-size: 9px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .empty-chart {
        padding: 28px 15px 12px;
        text-align: center;
        color: #8295AA;
    }

    .empty-chart-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        margin: 0 auto 10px;
        border-radius: 14px;
        color: #398FE0;
        background: #EAF4FF;
        font-size: 20px;
    }

    .empty-chart strong {
        display: block;
        color: #29445F;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .empty-chart p {
        font-size: 10px;
    }

    .chart-legend {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 16px;
        color: #8295AA;
        font-size: 10px;
    }

    .legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #398FE0;
    }

    /* SUMMARY */
    .report-summary-section {
        margin-bottom: 22px;
    }

    .section-heading {
        margin-bottom: 14px;
    }

    .section-heading h3 {
        color: #173B68;
        font-size: 16px;
        font-weight: 850;
    }

    .section-heading p {
        color: #8295AA;
        font-size: 11px;
        margin-top: 5px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .summary-card {
        padding: 20px;
        border: 1px solid #E4ECF5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(31,74,125,.035);
        min-width: 0;
    }

    .summary-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 17px;
    }

    .summary-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        font-size: 17px;
    }

    .summary-icon.blue {
        background: #EAF4FF;
        color: #398FE0;
    }

    .summary-icon.purple {
        background: #F1ECFF;
        color: #8466D9;
    }

    .summary-icon.green {
        background: #E5F8EC;
        color: #23965B;
    }

    .summary-period {
        color: #9AAABD;
        font-size: 9px;
    }

    .summary-label {
        color: #8295AA;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .summary-value {
        color: #173B68;
        font-size: 25px;
        font-weight: 900;
        overflow-wrap: anywhere;
    }

    .summary-value.currency-value {
        font-size: 21px;
    }

    .summary-description {
        color: #A0ADBB;
        font-size: 10px;
        margin-top: 8px;
    }

    /* DETAIL TRANSAKSI */
    .transaction-access-card {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 21px;
        margin-bottom: 20px;
        border: 1px solid #DCEBFA;
        border-radius: 15px;
        background: linear-gradient(110deg, #F0F7FF, #FFFFFF);
    }

    .transaction-access-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        color: #398FE0;
        background: #E0EFFF;
        border-radius: 13px;
        font-size: 20px;
    }

    .transaction-access-content {
        flex: 1;
        min-width: 0;
    }

    .transaction-access-content h3 {
        color: #173B68;
        font-size: 13px;
        font-weight: 850;
        margin-bottom: 5px;
    }

    .transaction-access-content p {
        color: #8295AA;
        font-size: 10px;
        line-height: 1.7;
    }

    .transaction-access-card .btn {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        white-space: nowrap;
    }

    @media (max-width: 1100px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .revenue-card {
            padding: 22px;
        }

        .revenue-value {
            font-size: 27px;
        }

        .report-chart-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .period-tabs {
            width: 100%;
        }

        .period-tab {
            flex: 1;
            padding: 9px 5px;
        }

        .summary-grid {
            grid-template-columns: 1fr;
        }

        .transaction-access-card {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .transaction-access-content {
            flex-basis: calc(100% - 70px);
        }

        .transaction-access-card .btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 420px) {
        .revenue-top {
            gap: 10px;
        }

        .revenue-icon {
            width: 45px;
            height: 45px;
            font-size: 19px;
        }

        .revenue-value {
            font-size: 23px;
        }

        .chart-wrapper {
            height: 210px;
            gap: 7px;
        }

        .chart-axis {
            width: 53px;
            font-size: 8px;
        }

        .chart-summary strong {
            font-size: 17px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    const reports = @json($reports);

    const periodNames = {
        daily: 'Laporan 7 hari terakhir',
        weekly: 'Laporan 4 minggu terakhir',
        monthly: 'Laporan 7 bulan terakhir'
    };

    const periodLabels = {
        daily: 'Harian',
        weekly: 'Mingguan',
        monthly: 'Bulanan'
    };

    function formatRupiah(value) {
        const number = Number(value) || 0;

        return 'Rp' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(number);
    }

    function formatCompact(value) {
        const number = Number(value) || 0;

        if (number >= 1000000000) {
            return 'Rp' + (number / 1000000000)
                .toFixed(1).replace('.0', '') + 'M';
        }

        if (number >= 1000000) {
            return 'Rp' + (number / 1000000)
                .toFixed(1).replace('.0', '') + 'jt';
        }

        if (number >= 1000) {
            return 'Rp' + (number / 1000)
                .toFixed(0) + 'rb';
        }

        return 'Rp' + number.toLocaleString('id-ID');
    }

    function updateReport(period) {
        const report = reports[period] || {};

        const chartValues = Array.isArray(report.values)
            ? report.values.map(value => Number(value) || 0)
            : [];

        const labels = Array.isArray(report.labels)
            ? report.labels
            : [];

        const revenue = Number(report.revenue) || 0;
        const transactions = Number(report.transactions) || 0;
        const average = Number(report.average) || 0;
        const growth = Number(report.growth) || 0;

        // PENDAPATAN UTAMA
        document.getElementById('revenueValue').textContent =
            formatRupiah(revenue);

        document.getElementById('chartRevenueValue').textContent =
            formatRupiah(revenue);

        document.getElementById('summaryRevenue').textContent =
            formatRupiah(revenue);

        document.getElementById('transactionValue').textContent =
            transactions.toLocaleString('id-ID');

        document.getElementById('averageValue').textContent =
            formatRupiah(average);

        document.getElementById('periodInfo').textContent =
            periodNames[period];

        document.getElementById('chartPeriodBadge').textContent =
            periodLabels[period];

        // PERTUMBUHAN
        const growthElement = document.getElementById('growthValue');

        let growthIcon = 'fa-arrow-right';
        let growthText = '0%';
        let growthClass = 'growth-indicator';

        if (growth > 0) {
            growthIcon = 'fa-arrow-trend-up';
            growthText = Math.abs(growth).toFixed(1) + '%';
            growthClass += ' positive';
        } else if (growth < 0) {
            growthIcon = 'fa-arrow-trend-down';
            growthText = Math.abs(growth).toFixed(1) + '%';
            growthClass += ' negative';
        }

        growthElement.className = growthClass;

        growthElement.innerHTML = `
            <i class="fa-solid ${growthIcon}"></i>
            <span>${growthText}</span>
        `;

        // GRAFIK
        const chartBars = document.getElementById('chartBars');
        const chartLabels = document.getElementById('chartLabels');
        const chartAxis = document.getElementById('chartAxis');
        const emptyChart = document.getElementById('emptyChart');
        const chartWrapper = document.querySelector('.chart-wrapper');
        const chartLegend = document.querySelector('.chart-legend');

        chartBars.innerHTML = '';
        chartLabels.innerHTML = '';

        const maxValue = Math.max(...chartValues, 0);

        const hasChartData = chartValues.length > 0 && maxValue > 0;

        chartWrapper.style.display = hasChartData ? 'flex' : 'none';
        chartLegend.style.display = hasChartData ? 'flex' : 'none';
        emptyChart.style.display = hasChartData ? 'none' : 'block';

        const axisValues = [
            maxValue,
            maxValue * 0.75,
            maxValue * 0.50,
            maxValue * 0.25,
            0
        ];

        chartAxis.innerHTML = axisValues.map(value =>
            `<span>${formatCompact(value)}</span>`
        ).join('');

        chartValues.forEach((value, index) => {
            const height = maxValue > 0
                ? (value / maxValue) * 100
                : 0;

            const column = document.createElement('div');
            column.className = 'chart-column';

            const bar = document.createElement('div');
            bar.className = 'chart-bar';
            bar.style.height = height + '%';
            bar.title = formatRupiah(value);

            column.appendChild(bar);
            chartBars.appendChild(column);

            const label = document.createElement('span');
            label.textContent = labels[index] ?? '';

            chartLabels.appendChild(label);
        });

        // PERIODE AKTIF
        document.querySelectorAll('.period-tab').forEach(button => {
            const isActive = button.dataset.period === period;

            button.classList.toggle('active', isActive);

            button.setAttribute(
                'aria-pressed',
                isActive ? 'true' : 'false'
            );
        });
    }

    // EVENT PERGANTIAN PERIODE
    document.querySelectorAll('.period-tab').forEach(button => {
        button.addEventListener('click', function () {
            updateReport(this.dataset.period);
        });
    });

    // TAMPILKAN LAPORAN HARIAN PERTAMA KALI
    updateReport('daily');
</script>
@endpush
