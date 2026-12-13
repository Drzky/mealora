
@extends('mealora.admin.layouts.app')

@section('title', 'Verifikasi Mitra')
@section('page-title', 'Verifikasi Mitra')

@section('content')

<div class="verify-page">

<style>
/* MEALORA SKY POP 3D — MERCHANT VERIFICATION */
.verify-page{--v-ink:#18345f;position:relative;isolation:isolate;padding:3px 2px 28px;color:var(--v-ink)}
.verify-page:before,.verify-page:after{content:"";position:absolute;z-index:-1;border-radius:50%;pointer-events:none}
.verify-page:before{width:205px;height:205px;right:-45px;top:120px;background:radial-gradient(circle at 35% 30%,#e7fbff,#c9eaff 48%,#ded8ff 77%,transparent 78%);animation:vFloat 8s ease-in-out infinite}
.verify-page:after{width:135px;height:135px;left:-45px;bottom:100px;background:radial-gradient(circle,#fff,#e5dcff 55%,#d5f4ff 80%,transparent 81%);animation:vFloat 7s ease-in-out infinite reverse}
.verify-page .verify-hero{position:relative;overflow:hidden;padding:34px;border-radius:28px;color:#fff;background:linear-gradient(118deg,#173b83,#287fe0 53%,#69d1f5);box-shadow:0 20px 42px rgba(43,112,205,.24),inset 0 1px 0 rgba(255,255,255,.3);margin-bottom:24px}
.verify-page .verify-hero:after{content:"✦";position:absolute;right:17%;bottom:15px;font-size:44px;color:rgba(255,255,255,.35);animation:vTwinkle 4s ease-in-out infinite}
.verify-page .verify-hero h1{position:relative;font-size:clamp(23px,3vw,30px);font-weight:900;letter-spacing:-.7px;margin:0 0 9px;text-shadow:0 4px 12px rgba(12,43,99,.2)}
.verify-page .verify-hero p{position:relative;color:#e5f5ff;font-size:12px;line-height:1.8;max-width:600px;margin:0}
.verify-page .verify-orb{position:absolute;border:1px solid rgba(255,255,255,.4);border-radius:35px;background:linear-gradient(145deg,rgba(255,255,255,.3),rgba(255,255,255,.05));box-shadow:inset 0 2px 12px rgba(255,255,255,.25),0 18px 35px rgba(14,54,125,.18);backdrop-filter:blur(8px);animation:vCube 8s ease-in-out infinite}
.verify-page .verify-orb.one{width:135px;height:135px;right:12%;top:18px;transform:rotate(28deg)}
.verify-page .verify-orb.two{width:75px;height:75px;right:30%;bottom:-20px;animation-delay:-3s;animation-duration:7s}
.verify-page .verify-stat{padding:19px;border:1px solid #e4edfc;border-radius:19px;background:linear-gradient(145deg,#fff,#f7faff);box-shadow:0 10px 25px rgba(35,90,160,.07),inset 0 1px 0 #fff;transition:transform .25s,box-shadow .25s}
.verify-page .verify-stat:hover{transform:translateY(-6px) rotateX(2deg);box-shadow:0 17px 30px rgba(35,90,160,.14)}
.verify-page .verify-stat-label{color:#8295b1;font-size:9px;font-weight:900;letter-spacing:.4px}
.verify-page .verify-stat-number{color:#193c70;font-size:27px;font-weight:900;margin-top:9px}
.verify-page .verify-stat-icon{width:43px;height:43px;display:grid;place-items:center;border-radius:15px;background:linear-gradient(145deg,#eaf4ff,#e7e8ff);color:#287ee8;font-size:17px;box-shadow:inset 0 1px 0 #fff,0 6px 12px rgba(52,127,232,.09)}
.verify-page .panel{position:relative;padding:23px;border:1px solid rgba(220,235,255,.95);border-radius:23px;background:linear-gradient(145deg,rgba(255,255,255,.98),rgba(246,250,255,.95));box-shadow:0 14px 35px rgba(42,91,157,.085),inset 0 1px 0 #fff;margin-bottom:20px;overflow:hidden}
.verify-page .panel-title{color:#234b82;font-size:16px;font-weight:900}
.verify-page .form-control{width:100%;min-height:43px;padding:11px 13px;border:1px solid #dce9fb;border-radius:13px;background:linear-gradient(180deg,#fff,#f7faff);color:#24466f;box-shadow:0 3px 9px rgba(50,103,170,.035);transition:.22s}
.verify-page .form-control:focus{border-color:#69b8f4;box-shadow:0 0 0 4px rgba(83,169,239,.14),0 8px 18px rgba(52,127,232,.09);outline:0}
.verify-page .btn{border-radius:12px;font-size:10px;font-weight:850;transition:transform .22s,box-shadow .22s}
.verify-page .btn:hover{transform:translateY(-3px);box-shadow:0 9px 18px rgba(48,112,190,.15)}
.verify-page .btn-primary{background:linear-gradient(110deg,#246fe0,#399fea,#63c9ed);border:0;box-shadow:0 8px 17px rgba(44,123,222,.2)}
.verify-page .btn-secondary{background:linear-gradient(110deg,#edf4ff,#f3f0ff);border:1px solid #dce8fb;color:#41658f}
.verify-page .verify-filter{display:grid;grid-template-columns:2fr 1fr;gap:12px;margin-bottom:16px}
.verify-page .verify-merchant{display:flex;align-items:center;gap:12px}
.verify-page .verify-avatar{width:45px;height:45px;border-radius:15px;display:grid;place-items:center;flex-shrink:0;background:linear-gradient(145deg,#287ee8,#62c9ff 65%,#a99af4);color:#fff;font-size:16px;font-weight:900;box-shadow:0 7px 15px rgba(40,126,232,.2);transform:rotate(-4deg);transition:transform .25s}
.verify-page tr:hover .verify-avatar{transform:rotate(0) translateY(-2px)}
.verify-page .verify-name{color:#244c80;font-size:11px;font-weight:850}
.verify-page .verify-sub{color:#8b9bb3;font-size:9px;margin-top:4px}
.verify-page .verify-empty{text-align:center;padding:40px 15px;color:#8b9bb3}
.verify-page .verify-empty i{display:block;color:#a4c9f0;font-size:35px;margin-bottom:12px}
.verify-page .table-wrapper{overflow-x:auto;border-radius:15px}
.verify-page .admin-table{width:100%;border-collapse:separate;border-spacing:0}
.verify-page .admin-table thead th{background:#f0f6ff;color:#6682a6;font-size:9px;font-weight:900;letter-spacing:.4px;padding:13px 11px;white-space:nowrap}
.verify-page .admin-table tbody td{padding:13px 11px;border-bottom:1px solid #edf2fa;color:#526d91;font-size:10px;vertical-align:middle}
.verify-page .admin-table tbody tr:hover{background:#f8fbff}
.verify-page .pagination{gap:5px}
.verify-page .pagination .page-link{border-radius:9px!important;border-color:#e2ecfb;color:#397ac4}
.verify-page .alert{border-radius:14px;border:1px solid transparent;box-shadow:0 7px 17px rgba(40,90,150,.06)}
@keyframes vFloat{0%,100%{transform:translateY(0)}50%{transform:translate(8px,-16px)}}
@keyframes vCube{0%,100%{transform:translateY(0) rotate(27deg)}50%{transform:translateY(-14px) rotate(40deg)}}
@keyframes vTwinkle{0%,100%{transform:scale(.9) rotate(0);opacity:.45}50%{transform:scale(1.15) rotate(18deg);opacity:.9}}
@media(max-width:650px){.verify-page .verify-hero{padding:25px 22px}.verify-page .verify-filter{grid-template-columns:1fr}.verify-page .panel{padding:18px}}
@media(prefers-reduced-motion:reduce){.verify-page:before,.verify-page:after,.verify-page .verify-orb,.verify-page .verify-hero:after{animation:none!important}.verify-page *{transition:none!important}}
</style>

<!-- HERO -->

<div class="verify-hero">

    <div style="position:relative;z-index:2">

        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:12px">
            MEALORA MERCHANT VERIFICATION
        </div>

        <h1>Merchant Verification Center </h1>

        <p>
            Periksa kelayakan calon mitra, tinjau informasi toko,
            dan berikan persetujuan agar merchant dapat bergabung
            dalam ekosistem marketplace MEALORA.
        </p>

    </div>

    <div class="verify-orb one"></div>
    <div class="verify-orb two"></div>

</div>

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom:18px">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" style="margin-bottom:18px">
        {{ session('error') }}
    </div>
@endif

<!-- STATISTIK -->

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:23px">

    <div class="verify-stat">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div class="verify-stat-label">TOTAL PENDAFTARAN</div>
            <div class="verify-stat-icon">
                <i class="fa-solid fa-store"></i>
            </div>
        </div>
        <div class="verify-stat-number">{{ number_format($totalMerchants ?? 0) }}</div>
    </div>

    <div class="verify-stat">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div class="verify-stat-label">MENUNGGU VERIFIKASI</div>
            <div class="verify-stat-icon" style="background:#fff4df;color:#d59a35">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>
        <div class="verify-stat-number">{{ number_format($pendingMerchants ?? 0) }}</div>
    </div>

    <div class="verify-stat">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div class="verify-stat-label">DISETUJUI</div>
            <div class="verify-stat-icon" style="background:#e5f8f0;color:#20b486">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
        <div class="verify-stat-number">{{ number_format($activeMerchants ?? 0) }}</div>
    </div>

    <div class="verify-stat">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div class="verify-stat-label">DITOLAK</div>
            <div class="verify-stat-icon" style="background:#fff0f2;color:#e76c83">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
        </div>
        <div class="verify-stat-number">{{ number_format($rejectedMerchants ?? 0) }}</div>
    </div>

</div>

<!-- DAFTAR VERIFIKASI -->

<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px">

        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Daftar Pendaftaran Merchant
            </div>

            <div style="font-size:10px;color:#8b9bb3">
                Tinjau semua pendaftaran merchant yang masuk ke MEALORA.
            </div>
        </div>

        <span class="status status-default">
            {{ $merchants->total() }} Data
        </span>

    </div>

    <form method="GET" action="{{ route('admin.verifikasi.index') }}">

        <div class="verify-filter">

            <input
                type="text"
                name="search"
                class="form-control"
                value="{{ request('search') }}"
                placeholder="Cari nama toko, pemilik, atau email..."
            >

            <select name="status" class="form-control">

                <option value="">Semua Status</option>

                <option value="pending" @selected(request('status')==='pending')>
                    Menunggu Verifikasi
                </option>

                <option value="active" @selected(request('status')==='active')>
                    Disetujui
                </option>

                <option value="rejected" @selected(request('status')==='rejected')>
                    Ditolak
                </option>

            </select>

        </div>

        <div style="display:flex;gap:9px;margin-bottom:20px">

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i>
                Terapkan Filter
            </button>

            <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-secondary">
                Reset
            </a>

        </div>

    </form>

    <div class="table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Merchant</th>
                    <th>Pemilik Akun</th>
                    <th>Kontak</th>
                    <th>Kota</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($merchants as $merchant)

                    <tr>

                        <td>

                            <div class="verify-merchant">

                                <div class="verify-avatar">
                                    {{ strtoupper(substr($merchant->store_name ?? 'M',0,1)) }}
                                </div>

                                <div>
                                    <div class="verify-name">
                                        {{ $merchant->store_name }}
                                    </div>

                                    <div class="verify-sub">
                                        ID Merchant #{{ $merchant->id }}
                                    </div>
                                </div>

                            </div>

                        </td>

                        <td>
                            <div class="verify-name">
                                {{ $merchant->user->name ?? '-' }}
                            </div>

                            <div class="verify-sub">
                                {{ $merchant->user->email ?? '-' }}
                            </div>
                        </td>

                        <td>
                            <div class="verify-name">
                                {{ $merchant->phone ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ $merchant->city ?? '-' }}
                        </td>

                        <td>
                            {{ $merchant->created_at?->format('d M Y') ?? '-' }}
                        </td>

                        <td>

                            @if($merchant->status === 'pending')
                                <span class="status status-pending">Menunggu</span>
                            @elseif($merchant->status === 'active')
                                <span class="status status-active">Disetujui</span>
                            @elseif($merchant->status === 'rejected')
                                <span class="status status-rejected">Ditolak</span>
                            @else
                                <span class="status status-default">{{ ucfirst($merchant->status) }}</span>
                            @endif

                        </td>

                        <td>

                            <a href="{{ route('admin.verifikasi.show',$merchant->id) }}"
                               class="btn btn-primary"
                               style="padding:8px 11px;font-size:9px">

                                <i class="fa-solid fa-eye"></i>
                                Periksa

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7">

                            <div class="verify-empty">

                                <i class="fa-solid fa-clipboard-check"></i>

                                <div style="font-size:11px;font-weight:800;color:#52749c">
                                    Tidak Ada Pendaftaran Merchant
                                </div>

                                <p style="font-size:10px;margin-top:6px">
                                    Belum ada data yang sesuai dengan pencarian.
                                </p>

                            </div>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:20px">
        {{ $merchants->withQueryString()->links() }}
    </div>

</div>

</div>

@endsection
