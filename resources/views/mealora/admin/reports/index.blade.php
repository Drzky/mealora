
@extends('mealora.admin.layouts.app')

@section('title', 'Laporan & Analitik')
@section('page-title', 'Laporan & Analitik')

@section('content')

<div class="report-page">

<style>
/* MEALORA SKY POP 3D — REPORTS */
.report-page{--rp-ink:#18345f;--rp-muted:#7d91ae;position:relative;isolation:isolate;padding:3px 2px 28px;color:var(--rp-ink)}
.report-page:before,.report-page:after{content:"";position:absolute;z-index:-1;border-radius:50%;pointer-events:none;filter:blur(1px)}
.report-page:before{width:210px;height:210px;right:-55px;top:125px;background:radial-gradient(circle at 35% 30%,#e7fbff,#cbeaff 48%,#ded8ff 76%,transparent 77%);animation:rpFloat 9s ease-in-out infinite}
.report-page:after{width:150px;height:150px;left:-55px;bottom:180px;background:radial-gradient(circle,#fff 0,#e4dcff 50%,#d5f4ff 78%,transparent 79%);animation:rpFloat 8s ease-in-out infinite reverse}
.report-page .report-hero{position:relative;overflow:hidden;padding:34px;border-radius:28px;color:#fff;background:linear-gradient(118deg,#173b83,#287fe0 53%,#69d1f5);box-shadow:0 20px 42px rgba(43,112,205,.24),inset 0 1px 0 rgba(255,255,255,.3);margin-bottom:24px;transform-style:preserve-3d}
.report-page .report-hero:after{content:"✦";position:absolute;right:17%;bottom:16px;font-size:45px;color:rgba(255,255,255,.35);animation:rpTwinkle 4s ease-in-out infinite}
.report-page .report-hero h1{position:relative;font-size:clamp(23px,3vw,30px);font-weight:900;letter-spacing:-.7px;margin:0 0 9px;text-shadow:0 4px 12px rgba(12,43,99,.2)}
.report-page .report-hero p{position:relative;max-width:600px;font-size:12px;color:#e5f5ff;line-height:1.8;margin:0}
.report-page .report-orb{position:absolute;border:1px solid rgba(255,255,255,.42);border-radius:36px;background:linear-gradient(145deg,rgba(255,255,255,.28),rgba(255,255,255,.04));box-shadow:inset 0 2px 12px rgba(255,255,255,.25),0 18px 35px rgba(14,54,125,.18);backdrop-filter:blur(8px);animation:rpCube 8s ease-in-out infinite}
.report-page .report-orb.one{width:135px;height:135px;right:12%;top:20px;transform:rotate(28deg)}
.report-page .report-orb.two{width:78px;height:78px;right:30%;bottom:-24px;animation-delay:-3s;animation-duration:7s}
.report-page .panel{position:relative;border:1px solid rgba(220,235,255,.95);border-radius:23px;background:linear-gradient(145deg,rgba(255,255,255,.98),rgba(246,250,255,.95));box-shadow:0 14px 35px rgba(42,91,157,.085),inset 0 1px 0 #fff;padding:23px;margin-bottom:20px;overflow:hidden}
.report-page .panel-title{color:#234b82;font-size:16px;font-weight:900;letter-spacing:-.25px}
.report-page .report-filter{display:flex;gap:12px;align-items:end;flex-wrap:wrap}
.report-page .report-filter .form-group{flex:1;min-width:145px;margin:0}
.report-page .report-filter label{display:block;font-size:10px;color:#6682a6;font-weight:850;margin-bottom:8px}
.report-page .form-control{border:1px solid #dce9fb;border-radius:13px;background:linear-gradient(180deg,#fff,#f7faff);min-height:43px;padding:11px 13px;color:#24466f;box-shadow:0 3px 9px rgba(50,103,170,.035);transition:.22s}
.report-page .form-control:focus{border-color:#69b8f4;box-shadow:0 0 0 4px rgba(83,169,239,.14),0 8px 18px rgba(52,127,232,.09);outline:0}
.report-page .btn{border-radius:12px;font-weight:850;font-size:10px;transition:transform .22s,box-shadow .22s}
.report-page .btn:hover{transform:translateY(-3px);box-shadow:0 9px 18px rgba(48,112,190,.15)}
.report-page .btn-primary{background:linear-gradient(110deg,#246fe0,#399fea,#63c9ed);border:0;box-shadow:0 8px 17px rgba(44,123,222,.2)}
.report-page .btn-secondary{background:linear-gradient(110deg,#edf4ff,#f3f0ff);border:1px solid #dce8fb;color:#41658f}
.report-page .report-stat{padding:19px;border:1px solid #e4edfc;border-radius:19px;background:linear-gradient(145deg,#fff,#f7faff);box-shadow:0 10px 25px rgba(35,90,160,.07),inset 0 1px 0 #fff;transition:transform .25s,box-shadow .25s;transform-style:preserve-3d}
.report-page .report-stat:hover{transform:translateY(-6px) rotateX(2deg);box-shadow:0 17px 30px rgba(35,90,160,.14)}
.report-page .report-stat-label{color:#8295b1;font-size:9px;font-weight:900;letter-spacing:.5px}
.report-page .report-stat-icon{width:43px;height:43px;display:grid;place-items:center;border-radius:15px;background:linear-gradient(145deg,#eaf4ff,#e7e8ff);color:#287ee8;font-size:17px;box-shadow:inset 0 1px 0 #fff,0 6px 12px rgba(52,127,232,.09)}
.report-page .report-stat-value{color:#193c70;font-size:24px;font-weight:900;margin-top:13px;overflow-wrap:anywhere}
.report-page .report-stat-note{color:#91a1b8;font-size:9px;margin-top:5px}
.report-page .report-grid{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(260px,1fr);gap:18px}
.report-page .report-chart-wrap{width:100%;height:290px;position:relative}
.report-page .report-merchant-row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid #edf2f9}
.report-page .report-merchant-row:last-child{border-bottom:0}
.report-page .report-merchant-name{color:#315782;font-size:11px;font-weight:850}
.report-page .report-merchant-sub{color:#8b9bb3;font-size:9px;margin-top:4px}
.report-page .report-payment-row{margin-bottom:17px}
.report-page .report-payment-top{display:flex;justify-content:space-between;gap:10px;margin-bottom:7px;color:#52749c;font-size:10px;font-weight:750}
.report-page .report-progress{height:10px;background:#edf3fb;border-radius:20px;overflow:hidden;box-shadow:inset 0 2px 4px rgba(40,80,130,.05)}
.report-page .report-progress-fill{height:100%;border-radius:20px;background:linear-gradient(90deg,#287ee8,#56c5ff,#a99af5);box-shadow:0 2px 8px rgba(40,126,232,.2)}
.report-page .report-empty{padding:35px 15px;text-align:center;color:#8b9bb3;font-size:10px}
.report-page .report-empty i{display:block;color:#a4c9f0;font-size:30px;margin-bottom:10px}
.report-page .report-table-value{color:#287ee8;font-size:11px;font-weight:900}
.report-page .table-wrapper{overflow-x:auto;border-radius:15px}
.report-page .admin-table{width:100%;border-collapse:separate;border-spacing:0}
.report-page .admin-table thead th{background:#f0f6ff;color:#6682a6;font-size:9px;font-weight:900;letter-spacing:.45px;padding:13px 12px;white-space:nowrap}
.report-page .admin-table tbody td{padding:13px 12px;border-bottom:1px solid #edf2fa;color:#526d91;font-size:10px;vertical-align:middle}
.report-page .admin-table tbody tr:hover{background:#f8fbff}
@keyframes rpFloat{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(8px,-17px,0)}}
@keyframes rpCube{0%,100%{transform:translateY(0) rotate(25deg)}50%{transform:translateY(-14px) rotate(39deg)}}
@keyframes rpTwinkle{0%,100%{transform:scale(.9) rotate(0);opacity:.45}50%{transform:scale(1.16) rotate(18deg);opacity:.9}}
@media(max-width:900px){.report-page .report-grid{grid-template-columns:1fr}}
@media(max-width:600px){.report-page .report-hero{padding:25px 22px}.report-page .panel{padding:18px}.report-page .report-hero h1{font-size:22px}.report-page .report-chart-wrap{height:250px}}
@media(prefers-reduced-motion:reduce){.report-page:before,.report-page:after,.report-page .report-orb,.report-page .report-hero:after{animation:none!important}.report-page *{transition:none!important}}
</style>

@php
    $money = fn($value) => 'Rp '.number_format((float)$value,0,',','.');

    $paymentLabels = [
        'cash' => 'Cash',
        'transfer' => 'Transfer',
        'gateway' => 'Payment Gateway',
    ];

    $paymentData = $paymentMethods ?? [];
    $merchantData = $topMerchants ?? collect();
    $recentData = $recentTransactions ?? collect();
@endphp

<!-- HERO -->

<div class="report-hero">
    <div style="position:relative;z-index:2">
        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:12px">
            MEALORA BUSINESS INTELLIGENCE
        </div>

        <h1>Analytics & Performance Center 📊</h1>

        <p>
            Pantau performa bisnis MEALORA melalui laporan penjualan,
            aktivitas transaksi, kinerja merchant, dan metode pembayaran
            dalam satu pusat analitik.
        </p>
    </div>

    <div class="report-orb one"></div>
    <div class="report-orb two"></div>
</div>

<!-- FILTER PERIODE -->

<div class="panel">
    <div style="margin-bottom:16px">
        <div class="panel-title" style="margin-bottom:5px">
            Filter Periode Laporan
        </div>

        <div style="font-size:10px;color:#8b9bb3">
            Pilih rentang tanggal untuk melihat performa pada periode tertentu.
        </div>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="report-filter">

        <div class="form-group">
            <label>Dari Tanggal</label>
            <input type="date"
                   name="start_date"
                   class="form-control"
                   value="{{ request('start_date') }}">
        </div>

        <div class="form-group">
            <label>Sampai Tanggal</label>
            <input type="date"
                   name="end_date"
                   class="form-control"
                   value="{{ request('end_date') }}">
        </div>

        <div class="form-group">
            <label>Status Pesanan</label>
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-filter"></i>
            Terapkan
        </button>

        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
            Reset
        </a>
    </form>

    <div style="font-size:9px;color:#8b9bb3;margin-top:13px">
        @if(request('start_date') || request('end_date'))
            Periode:
            {{ request('start_date') ?: 'Awal' }}
            sampai
            {{ request('end_date') ?: 'Sekarang' }}
        @else
            Periode seluruh data yang tersedia.
        @endif
    </div>
</div>

<!-- STATISTIK UTAMA -->

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(165px,1fr));gap:14px;margin-bottom:22px">

    <div class="report-stat">
        <div class="report-stat-top">
            <div class="report-stat-label">TOTAL OMZET</div>
            <div class="report-stat-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        <div class="report-stat-value" style="font-size:20px">
            {{ $money($totalRevenue ?? 0) }}
        </div>

        <div class="report-stat-note">Berdasarkan pesanan selesai</div>
    </div>

    <div class="report-stat">
        <div class="report-stat-top">
            <div class="report-stat-label">TOTAL TRANSAKSI</div>
            <div class="report-stat-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <div class="report-stat-value">
            {{ number_format($totalTransactions ?? 0) }}
        </div>

        <div class="report-stat-note">Pesanan pada periode terpilih</div>
    </div>

    <div class="report-stat">
        <div class="report-stat-top">
            <div class="report-stat-label">PESANAN SELESAI</div>
            <div class="report-stat-icon" style="background:#e5f8f0;color:#20b486">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <div class="report-stat-value">
            {{ number_format($completedOrders ?? 0) }}
        </div>

        <div class="report-stat-note">Transaksi berhasil diselesaikan</div>
    </div>

    <div class="report-stat">
        <div class="report-stat-top">
            <div class="report-stat-label">PESANAN DIBATALKAN</div>
            <div class="report-stat-icon" style="background:#fff0f2;color:#e76c83">
                <i class="fa-solid fa-ban"></i>
            </div>
        </div>

        <div class="report-stat-value">
            {{ number_format($cancelledOrders ?? 0) }}
        </div>

        <div class="report-stat-note">Pesanan dengan status dibatalkan</div>
    </div>

    <div class="report-stat">
        <div class="report-stat-top">
            <div class="report-stat-label">RATA-RATA PESANAN</div>
            <div class="report-stat-icon" style="background:#fff4df;color:#d59a35">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>

        <div class="report-stat-value" style="font-size:20px">
            {{ $money($averageOrderValue ?? 0) }}
        </div>

        <div class="report-stat-note">Rata-rata nilai pesanan selesai</div>
    </div>

</div>

<!-- GRAFIK DAN PEMBAYARAN -->

<div class="report-grid">

    <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:15px">
            <div>
                <div class="panel-title" style="margin-bottom:5px">
                    Tren Penjualan
                </div>

                <div style="font-size:10px;color:#8b9bb3">
                    Perkembangan omzet berdasarkan tanggal.
                </div>
            </div>

            <span class="status status-default">Omzet</span>
        </div>

        <div class="report-chart-wrap">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="panel">
        <div class="panel-title" style="margin-bottom:5px">
            Metode Pembayaran
        </div>

        <div style="font-size:10px;color:#8b9bb3;margin-bottom:23px">
            Distribusi transaksi berdasarkan metode pembayaran.
        </div>

        @php
            $paymentTotal = collect($paymentData)->sum('count');
        @endphp

        @forelse($paymentData as $payment)

            @php
                $percentage = $paymentTotal > 0
                    ? round(($payment['count'] / $paymentTotal) * 100, 1)
                    : 0;

                $method = $payment['method'] ?? 'other';
                $count = $payment['count'] ?? 0;
            @endphp

            <div class="report-payment-row">
                <div class="report-payment-top">
                    <span>
                        {{ $paymentLabels[$method] ?? ucfirst(str_replace('_',' ',$method)) }}
                    </span>

                    <strong>{{ number_format($count) }} transaksi</strong>
                </div>

                <div class="report-progress">
                    <div class="report-progress-fill" style="width:{{ $percentage }}%"></div>
                </div>

                <div style="font-size:9px;color:#8b9bb3;margin-top:5px">
                    {{ $percentage }}% dari seluruh transaksi
                </div>
            </div>

        @empty

            <div class="report-empty">
                <i class="fa-solid fa-credit-card"></i>
                Belum ada data metode pembayaran.
            </div>

        @endforelse
    </div>

</div>

<!-- MERCHANT TERBAIK -->

<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px">
        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Performa Merchant Teratas
            </div>

            <div style="font-size:10px;color:#8b9bb3">
                Merchant dengan omzet tertinggi dari pesanan selesai.
            </div>
        </div>

        <i class="fa-solid fa-ranking-star" style="font-size:23px;color:#398be8"></i>
    </div>

    @forelse($merchantData as $index => $merchant)

        <div class="report-merchant-row">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="width:35px;height:35px;border-radius:11px;background:#eaf4ff;color:#287ee8;display:grid;place-items:center;font-size:11px;font-weight:800">
                    {{ $index + 1 }}
                </div>

                <div>
                    <div class="report-merchant-name">
                        {{ $merchant->store_name ?? 'Merchant' }}
                    </div>

                    <div class="report-merchant-sub">
                        {{ number_format($merchant->completed_orders ?? 0) }} pesanan selesai
                    </div>
                </div>
            </div>

            <div class="report-table-value">
                {{ $money($merchant->revenue ?? 0) }}
            </div>
        </div>

    @empty

        <div class="report-empty">
            <i class="fa-solid fa-store"></i>
            Belum ada data performa merchant.
        </div>

    @endforelse
</div>

<!-- TRANSAKSI TERBARU -->

<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:18px">
        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Transaksi Terbaru
            </div>

            <div style="font-size:10px;color:#8b9bb3">
                Ringkasan transaksi terbaru MEALORA.
            </div>
        </div>

        <a href="{{ route('admin.reports.transactions') }}" class="btn btn-primary">
            Lihat Semua
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nomor Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Merchant</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentData as $order)

                    @php
                        $statusClass = match($order->status) {
                            'completed', 'delivered' => 'status-active',
                            'pending' => 'status-pending',
                            'cancelled', 'rejected' => 'status-rejected',
                            default => 'status-default'
                        };
                    @endphp

                    <tr>
                        <td>
                            <strong style="color:#244c80;font-size:10px">
                                {{ $order->order_number ?? '-' }}
                            </strong>
                        </td>

                        <td>
                            {{ $order->recipient_name ?: ($order->user->name ?? '-') }}
                        </td>

                        <td>
                            {{ $order->merchant->store_name ?? '-' }}
                        </td>

                        <td>
                            <span class="report-table-value">
                                {{ $money($order->total_amount ?? 0) }}
                            </span>
                        </td>

                        <td>
                            <span class="status {{ $statusClass }}">
                                {{ ucfirst(str_replace('_',' ',$order->status ?? '-')) }}
                            </span>
                        </td>

                        <td>
                            {{ $order->created_at?->format('d M Y') ?? '-' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            <div class="report-empty">
                                <i class="fa-solid fa-receipt"></i>
                                Belum ada transaksi.
                            </div>
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>
</div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('salesChart');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const labels = @json($salesLabels ?? []);
    const values = @json($salesValues ?? []);

    new Chart(canvas, {
        type: 'line',

        data: {
            labels: labels,

            datasets: [{
                label: 'Omzet',
                data: values,

                borderColor: '#287ee8',
                backgroundColor: 'rgba(40,126,232,0.12)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,

                pointRadius: 4,
                pointHoverRadius: 7,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#287ee8',
                pointBorderWidth: 2
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID')
                                .format(context.raw);
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                notation: 'compact'
                            }).format(value);
                        }
                    },

                    grid: {
                        color: '#edf2f9'
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

});
</script>
@endpush
