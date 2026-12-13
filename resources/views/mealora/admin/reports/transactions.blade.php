
@extends('mealora.admin.layouts.app')

@section('title', 'Laporan Transaksi')
@section('page-title', 'Laporan Transaksi')

@section('content')

<div class="transaction-page">

<style>
/* MEALORA SKY POP 3D — TRANSACTION REPORT */
.transaction-page{--tp-ink:#18345f;position:relative;isolation:isolate;padding:3px 2px 28px;color:var(--tp-ink)}
.transaction-page:before,.transaction-page:after{content:"";position:absolute;z-index:-1;border-radius:50%;pointer-events:none}
.transaction-page:before{width:190px;height:190px;right:-42px;top:115px;background:radial-gradient(circle at 35% 30%,#e7fbff,#c9eaff 48%,#ded8ff 77%,transparent 78%);animation:tpFloat 8s ease-in-out infinite}
.transaction-page:after{width:125px;height:125px;left:-45px;bottom:120px;background:radial-gradient(circle,#fff,#e5dcff 55%,#d5f4ff 80%,transparent 81%);animation:tpFloat 7s ease-in-out infinite reverse}
.transaction-page .transaction-hero{position:relative;overflow:hidden;padding:33px;border-radius:27px;color:#fff;background:linear-gradient(118deg,#173b83,#287fe0 53%,#69d1f5);box-shadow:0 20px 42px rgba(43,112,205,.24),inset 0 1px 0 rgba(255,255,255,.3);margin-bottom:24px}
.transaction-page .transaction-hero:after{content:"✦";position:absolute;right:17%;bottom:15px;font-size:43px;color:rgba(255,255,255,.35);animation:tpTwinkle 4s ease-in-out infinite}
.transaction-page .transaction-hero h1{position:relative;font-size:clamp(23px,3vw,29px);font-weight:900;letter-spacing:-.7px;margin:0 0 9px;text-shadow:0 4px 12px rgba(12,43,99,.2)}
.transaction-page .transaction-hero p{position:relative;color:#e5f5ff;font-size:12px;line-height:1.8;max-width:590px;margin:0}
.transaction-page .transaction-orb{position:absolute;width:130px;height:130px;right:12%;top:20px;border:1px solid rgba(255,255,255,.4);border-radius:35px;background:linear-gradient(145deg,rgba(255,255,255,.3),rgba(255,255,255,.05));box-shadow:inset 0 2px 12px rgba(255,255,255,.25),0 18px 35px rgba(14,54,125,.18);backdrop-filter:blur(8px);transform:rotate(28deg);animation:tpCube 8s ease-in-out infinite}
.transaction-page .panel{position:relative;padding:23px;border:1px solid rgba(220,235,255,.95);border-radius:23px;background:linear-gradient(145deg,rgba(255,255,255,.98),rgba(246,250,255,.95));box-shadow:0 14px 35px rgba(42,91,157,.085),inset 0 1px 0 #fff;margin-bottom:20px;overflow:hidden}
.transaction-page .panel-title{color:#234b82;font-size:16px;font-weight:900}
.transaction-page .transaction-stat{padding:19px;border:1px solid #e4edfc;border-radius:19px;background:linear-gradient(145deg,#fff,#f7faff);box-shadow:0 10px 25px rgba(35,90,160,.07),inset 0 1px 0 #fff;transition:transform .25s,box-shadow .25s}
.transaction-page .transaction-stat:hover{transform:translateY(-6px) rotateX(2deg);box-shadow:0 17px 30px rgba(35,90,160,.14)}
.transaction-page .transaction-stat label{display:block;color:#8295b1;font-size:9px;font-weight:900;letter-spacing:.45px}
.transaction-page .transaction-stat strong{display:block;color:#193c70;font-size:22px;font-weight:900;margin-top:9px;overflow-wrap:anywhere}
.transaction-page .transaction-filter{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.transaction-page .transaction-filter label{display:block;color:#6682a6;font-size:10px;font-weight:850;margin-bottom:8px}
.transaction-page .form-control{width:100%;min-height:43px;padding:11px 13px;border:1px solid #dce9fb;border-radius:13px;background:linear-gradient(180deg,#fff,#f7faff);color:#24466f;box-shadow:0 3px 9px rgba(50,103,170,.035);transition:.22s}
.transaction-page .form-control:focus{border-color:#69b8f4;box-shadow:0 0 0 4px rgba(83,169,239,.14),0 8px 18px rgba(52,127,232,.09);outline:0}
.transaction-page .transaction-actions{display:flex;align-items:center;gap:9px;flex-wrap:wrap;margin-top:17px}
.transaction-page .btn{border-radius:12px;font-size:10px;font-weight:850;transition:transform .22s,box-shadow .22s}
.transaction-page .btn:hover{transform:translateY(-3px);box-shadow:0 9px 18px rgba(48,112,190,.15)}
.transaction-page .btn-primary{background:linear-gradient(110deg,#246fe0,#399fea,#63c9ed);border:0;box-shadow:0 8px 17px rgba(44,123,222,.2)}
.transaction-page .btn-secondary{background:linear-gradient(110deg,#edf4ff,#f3f0ff);border:1px solid #dce8fb;color:#41658f}
.transaction-page .transaction-number{font-size:10px;font-weight:850;color:#244c80}
.transaction-page .transaction-sub{font-size:9px;color:#8b9bb3;margin-top:4px}
.transaction-page .transaction-amount{color:#287ee8;font-size:11px;font-weight:900}
.transaction-page .transaction-empty{padding:40px 15px;text-align:center;color:#8b9bb3}
.transaction-page .transaction-empty i{display:block;font-size:34px;color:#9dc9f7;margin-bottom:12px}
.transaction-page .table-wrapper{overflow-x:auto;border-radius:15px}
.transaction-page .admin-table{width:100%;border-collapse:separate;border-spacing:0}
.transaction-page .admin-table thead th{background:#f0f6ff;color:#6682a6;font-size:9px;font-weight:900;letter-spacing:.4px;padding:13px 11px;white-space:nowrap}
.transaction-page .admin-table tbody td{padding:13px 11px;border-bottom:1px solid #edf2fa;color:#526d91;font-size:10px;vertical-align:middle}
.transaction-page .admin-table tbody tr:hover{background:#f8fbff}
.transaction-page .pagination{gap:5px}
.transaction-page .pagination .page-link{border-radius:9px!important;border-color:#e2ecfb;color:#397ac4}
@keyframes tpFloat{0%,100%{transform:translateY(0)}50%{transform:translate(8px,-15px)}}
@keyframes tpCube{0%,100%{transform:translateY(0) rotate(28deg)}50%{transform:translateY(-14px) rotate(40deg)}}
@keyframes tpTwinkle{0%,100%{transform:scale(.9) rotate(0);opacity:.45}50%{transform:scale(1.15) rotate(18deg);opacity:.9}}
@media(max-width:750px){.transaction-page .transaction-filter{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:550px){.transaction-page .transaction-filter{grid-template-columns:1fr}.transaction-page .transaction-hero{padding:25px 22px}.transaction-page .panel{padding:18px}.transaction-page .transaction-orb{width:85px;height:85px;right:4%}.transaction-page .transaction-actions .btn{flex:1 1 100%;justify-content:center}}
@media(prefers-reduced-motion:reduce){.transaction-page:before,.transaction-page:after,.transaction-page .transaction-orb,.transaction-page .transaction-hero:after{animation:none!important}.transaction-page *{transition:none!important}}
</style>

@php
    $money = fn($value) => 'Rp '.number_format((float)$value,0,',','.');
@endphp

<!-- HERO -->

<div class="transaction-hero">

    <div style="position:relative;z-index:2">

        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:11px">
            MEALORA FINANCIAL MONITORING
        </div>

        <h1>Transaction Intelligence 💳</h1>

        <p>
            Periksa riwayat transaksi, nilai pembayaran, status pesanan,
            dan aktivitas keuangan seluruh merchant MEALORA.
        </p>

    </div>

    <div class="transaction-orb"></div>

</div>

<!-- RINGKASAN -->

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:22px">

    <div class="transaction-stat">
        <label>TOTAL TRANSAKSI</label>
        <strong>{{ number_format($totalTransactions ?? 0) }}</strong>
    </div>

    <div class="transaction-stat">
        <label>TOTAL NILAI TRANSAKSI</label>
        <strong style="font-size:19px">{{ $money($totalTransactionValue ?? 0) }}</strong>
    </div>

    <div class="transaction-stat">
        <label>TRANSAKSI SELESAI</label>
        <strong>{{ number_format($completedTransactions ?? 0) }}</strong>
    </div>

    <div class="transaction-stat">
        <label>TRANSAKSI DIBATALKAN</label>
        <strong>{{ number_format($cancelledTransactions ?? 0) }}</strong>
    </div>

</div>

<!-- FILTER -->

<div class="panel">

    <div style="margin-bottom:17px">

        <div class="panel-title" style="margin-bottom:5px">
            Pencarian dan Filter Transaksi
        </div>

        <div style="font-size:10px;color:#8b9bb3">
            Gunakan filter untuk menemukan transaksi tertentu.
        </div>

    </div>

    <form method="GET" action="{{ route('admin.reports.transactions') }}">

        <div class="transaction-filter">

            <div>
                <label>Nomor Pesanan / Pelanggan</label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    value="{{ request('search') }}"
                    placeholder="Cari transaksi..."
                >
            </div>

            <div>
                <label>Dari Tanggal</label>

                <input
                    type="date"
                    name="start_date"
                    class="form-control"
                    value="{{ request('start_date') }}"
                >
            </div>

            <div>
                <label>Sampai Tanggal</label>

                <input
                    type="date"
                    name="end_date"
                    class="form-control"
                    value="{{ request('end_date') }}"
                >
            </div>

            <div>
                <label>Status Pesanan</label>

                <select name="status" class="form-control">

                    <option value="">Semua Status</option>
                    <option value="pending" @selected(request('status')==='pending')>Pending</option>
                    <option value="completed" @selected(request('status')==='completed')>Completed</option>
                    <option value="delivered" @selected(request('status')==='delivered')>Delivered</option>
                    <option value="cancelled" @selected(request('status')==='cancelled')>Cancelled</option>

                </select>
            </div>

            <div>
                <label>Metode Pembayaran</label>

                <select name="payment_method" class="form-control">

                    <option value="">Semua Metode</option>
                    <option value="cash" @selected(request('payment_method')==='cash')>Cash</option>
                    <option value="transfer" @selected(request('payment_method')==='transfer')>Transfer</option>
                    <option value="gateway" @selected(request('payment_method')==='gateway')>Gateway</option>

                </select>
            </div>

            <div>
                <label>Merchant</label>

                <select name="merchant_id" class="form-control">

                    <option value="">Semua Merchant</option>

                    @foreach(($merchants ?? collect()) as $merchant)

                        <option value="{{ $merchant->id }}"
                            @selected(request('merchant_id') == $merchant->id)>
                            {{ $merchant->store_name }}
                        </option>

                    @endforeach

                </select>
            </div>

        </div>

        <div class="transaction-actions">

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cari Transaksi
            </button>

            <a href="{{ route('admin.reports.transactions') }}" class="btn btn-secondary">
                <i class="fa-solid fa-rotate-left"></i>
                Reset
            </a>

            <a href="{{ route('admin.reports.transactions', array_merge(request()->query(), ['export'=>'csv'])) }}"
               class="btn btn-secondary">
                <i class="fa-solid fa-file-csv"></i>
                Ekspor CSV
            </a>

        </div>

    </form>

</div>

<!-- TABEL TRANSAKSI -->

<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:17px">

        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Riwayat Transaksi
            </div>

            <div style="font-size:10px;color:#8b9bb3">
                Daftar transaksi yang tercatat pada database MEALORA.
            </div>
        </div>

        <span class="status status-default">
            {{ $transactions->total() }} Data
        </span>

    </div>

    <div class="table-wrapper">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Nomor Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Merchant</th>
                    <th>Metode Pembayaran</th>
                    <th>Nilai Transaksi</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    
                </tr>

            </thead>

           <tbody>
    @forelse($transactions as $payment)

        @php
            $paymentStatus = strtolower($payment->payment_status ?? 'unknown');

            $statusClass = match($paymentStatus) {
                'paid' => 'status-active',
                'pending' => 'status-pending',
                'failed' => 'status-rejected',
                default => 'status-default'
            };

            $statusLabel = match($paymentStatus) {
                'paid' => 'Berhasil',
                'pending' => 'Menunggu',
                'failed' => 'Gagal',
                default => ucfirst($paymentStatus)
            };
        @endphp

        <tr>
            <td>
                <div class="transaction-number">
                    {{ $payment->order_number ?? '-' }}
                </div>
                <div class="transaction-sub">
                    Pembayaran #{{ $payment->payment_number ?? $payment->id }}
                </div>
            </td>

            <td>
                <div class="transaction-number">
                    {{ $payment->customer_name ?? '-' }}
                </div>
            </td>

            <td>
                <div class="transaction-number">
                    {{ $payment->store_name ?? '-' }}
                </div>
            </td>

            <td>
                <span class="status status-default">
                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '-')) }}
                </span>
            </td>

            <td>
                <div class="transaction-amount">
                    {{ $money($payment->amount ?? 0) }}
                </div>
            </td>

            <td>
                <span class="status {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
            </td>

            <td>
                <div class="transaction-number">
                    {{ $payment->created_at
                        ? \Illuminate\Support\Carbon::parse($payment->created_at)->format('d M Y')
                        : '-' }}
                </div>
                <div class="transaction-sub">
                    {{ $payment->created_at
                        ? \Illuminate\Support\Carbon::parse($payment->created_at)->format('H:i')
                        : '-' }}
                </div>
            </td>

            <td>
                @if(!empty($payment->order_id))
                    <a href="{{ route('admin.orders.show', $payment->order_id) }}"
                       class="btn btn-secondary"
                       style="width:34px;height:34px;padding:0"
                       title="Lihat detail pesanan">
                        <i class="fa-solid fa-eye"></i>
                    </a>
                @else
                    -
                @endif
            </td>
        </tr>

    @empty
        <tr>
            <td colspan="8">
                <div class="transaction-empty">
                    <i class="fa-solid fa-file-invoice-dollar"></i>

                    <div style="font-size:11px;font-weight:800;color:#52749c">
                        Transaksi Tidak Ditemukan
                    </div>

                    <p style="font-size:10px;margin-top:6px">
                        Belum ada transaksi yang sesuai dengan pencarian.
                    </p>
                </div>
            </td>
        </tr>
    @endforelse
</tbody>

        </table>

    </div>

    <div style="margin-top:20px">
        {{ $transactions->withQueryString()->links() }}
    </div>

</div>

<div style="margin-bottom:15px">

    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Laporan
    </a>

</div>

</div>

@endsection
