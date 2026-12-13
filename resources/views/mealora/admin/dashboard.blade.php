
@extends('mealora.admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')

<div class="mealora-dashboard">

<style>
/* MEALORA Admin Dashboard — Sky Pop 3D */
.mealora-dashboard{
  --d-ink:#244a78;--d-muted:#879db9;--d-blue:#347fe5;--d-cyan:#66c9e6;--d-lav:#aaa0ed;
  position:relative;isolation:isolate;color:var(--d-ink);padding:2px 0 20px
}
.mealora-dashboard *{box-sizing:border-box}
.mealora-dashboard .dashboard-hero{
  position:relative;isolation:isolate;overflow:hidden;min-height:220px;display:flex;align-items:center;
  padding:35px;border-radius:27px;color:#fff;margin-bottom:25px;
  background:linear-gradient(118deg,#244f98 0%,#347fd0 48%,#65c6e4 78%,#9b9be8 115%);
  box-shadow:0 19px 42px rgba(49,111,181,.22),inset 0 1px 0 rgba(255,255,255,.32)
}
.mealora-dashboard .dashboard-hero:before{
  content:"";position:absolute;z-index:-1;width:290px;height:290px;right:7%;top:-165px;border-radius:50%;
  border:1px solid rgba(255,255,255,.25);
  background:linear-gradient(145deg,rgba(255,255,255,.2),rgba(255,255,255,.025));
  box-shadow:inset -14px -17px 28px rgba(255,255,255,.08),0 22px 40px rgba(22,65,130,.12);
  animation:mdFloat 8s ease-in-out infinite
}
.mealora-dashboard .dashboard-hero:after{
  content:"";position:absolute;z-index:-1;width:165px;height:165px;right:0;bottom:-105px;border-radius:50%;
  background:radial-gradient(circle at 30% 25%,rgba(255,255,255,.48),rgba(255,255,255,.035) 70%);
  border:1px solid rgba(255,255,255,.18);animation:mdFloat 6s ease-in-out -2s infinite
}
.mealora-dashboard .dashboard-hero-content{position:relative;z-index:3;max-width:620px}
.mealora-dashboard .dashboard-hero h1{font-size:clamp(23px,2.6vw,29px);font-weight:900;margin:0 0 12px;letter-spacing:-.6px}
.mealora-dashboard .dashboard-hero p{color:#e4f3ff;font-size:11px;line-height:1.9;max-width:540px;margin:0}
.mealora-dashboard .dashboard-eyebrow{color:#c9eaff;font-size:9px;font-weight:900;letter-spacing:2px;margin-bottom:13px}
.mealora-dashboard .dashboard-hero-badge{
  display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:30px;margin-top:18px;
  font-size:9px;font-weight:800;color:#fff;background:rgba(255,255,255,.15);
  border:1px solid rgba(255,255,255,.25);backdrop-filter:blur(12px);box-shadow:inset 0 1px 0 rgba(255,255,255,.2)
}
.mealora-dashboard .dashboard-orb{position:absolute;border-radius:50%;pointer-events:none}
.mealora-dashboard .dashboard-orb.one{
  width:270px;height:270px;right:7%;top:-145px;border:35px solid rgba(255,255,255,.12);
  animation:mdFloat 8s ease-in-out infinite
}
.mealora-dashboard .dashboard-orb.two{
  width:155px;height:155px;right:1%;bottom:-85px;
  background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.5),rgba(255,255,255,.03));
  animation:mdFloat 6s ease-in-out infinite reverse
}
.mealora-dashboard .dashboard-orb.three{
  width:75px;height:75px;right:39%;bottom:17%;
  background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.6),rgba(255,255,255,.08));
  border:1px solid rgba(255,255,255,.3);box-shadow:inset 2px 2px 8px rgba(255,255,255,.2),0 12px 24px rgba(24,69,132,.12);
  animation:mdFloat 5s ease-in-out infinite
}
.mealora-dashboard .dashboard-section-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px}
.mealora-dashboard .dashboard-section-heading h3{color:#254c7c;font-size:14px;font-weight:900;margin:0 0 5px}
.mealora-dashboard .dashboard-section-heading p{color:#8b9fba;font-size:9px;margin:0}
.mealora-dashboard .dashboard-section-heading .btn{
  border-radius:11px;font-size:9px;font-weight:800;box-shadow:0 6px 14px rgba(51,119,193,.1)
}
.mealora-dashboard .dashboard-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin-bottom:25px}
.mealora-dashboard .dashboard-stat{
  position:relative;isolation:isolate;overflow:hidden;padding:20px;min-height:148px;border-radius:21px;
  border:1px solid rgba(255,255,255,.9);
  box-shadow:0 12px 27px rgba(47,93,148,.09),inset 0 1px 0 rgba(255,255,255,.95);
  transition:transform .28s,box-shadow .28s
}
.mealora-dashboard .dashboard-stat:hover{transform:translateY(-6px) rotateX(2deg);box-shadow:0 19px 35px rgba(47,93,148,.15),inset 0 1px 0 #fff}
.mealora-dashboard .dashboard-stat:after{
  content:"";position:absolute;z-index:-1;width:130px;height:130px;right:-45px;top:-55px;border-radius:50%;
  background:rgba(255,255,255,.38);box-shadow:inset 5px 5px 16px rgba(255,255,255,.16)
}
.mealora-dashboard .dashboard-stat.blue{background:linear-gradient(145deg,#f2f8ff,#dcecff 65%,#e6e9ff);border-bottom:4px solid #5a9bea}
.mealora-dashboard .dashboard-stat.orange{background:linear-gradient(145deg,#fffaf1,#fff0d9 65%,#fcecf0);border-bottom:4px solid #eab56a}
.mealora-dashboard .dashboard-stat.green{background:linear-gradient(145deg,#f2fcf8,#ddf5e9 65%,#e5f6f4);border-bottom:4px solid #68c49f}
.mealora-dashboard .dashboard-stat.red{background:linear-gradient(145deg,#fff7f8,#ffe8ed 65%,#f5eaff);border-bottom:4px solid #e88ca1}
.mealora-dashboard .dashboard-stat-top{display:flex;justify-content:space-between;align-items:center;position:relative;z-index:2}
.mealora-dashboard .dashboard-stat-label{color:#6985a7;font-size:9px;font-weight:900;letter-spacing:.35px}
.mealora-dashboard .dashboard-stat-icon{
  width:42px;height:42px;display:grid;place-items:center;border-radius:15px;background:rgba(255,255,255,.82);
  color:#347fe0;font-size:15px;box-shadow:5px 6px 13px rgba(45,93,150,.10),inset 1px 1px 0 #fff;
  transition:transform .3s
}
.mealora-dashboard .dashboard-stat:hover .dashboard-stat-icon{transform:translateY(-3px) rotate(-8deg)}
.mealora-dashboard .dashboard-stat-number{color:#244e83;font-size:29px;font-weight:900;margin-top:13px;position:relative;z-index:2;letter-spacing:-.5px}
.mealora-dashboard .dashboard-stat-description{color:#879db8;font-size:9px;margin-top:3px;position:relative;z-index:2}
.mealora-dashboard .dashboard-main-grid{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(250px,1fr);gap:18px;align-items:start}
.mealora-dashboard .panel{
  border:1px solid #e5eef9;border-radius:21px;
  background:linear-gradient(145deg,rgba(255,255,255,.99),rgba(248,251,255,.97));
  box-shadow:0 12px 28px rgba(48,94,150,.075),inset 0 1px 0 #fff;padding:21px;
  transition:box-shadow .25s,transform .25s
}
.mealora-dashboard .panel:hover{box-shadow:0 16px 34px rgba(48,94,150,.11),inset 0 1px 0 #fff}
.mealora-dashboard .dashboard-table{width:100%;border-collapse:separate;border-spacing:0;min-width:490px}
.mealora-dashboard .dashboard-table th{
  text-align:left;padding:13px 11px;background:linear-gradient(100deg,#edf5ff,#eef4ff 65%,#f3f0ff);
  color:#7f98b8;font-size:9px;font-weight:900;white-space:nowrap
}
.mealora-dashboard .dashboard-table th:first-child{border-radius:11px 0 0 11px}
.mealora-dashboard .dashboard-table th:last-child{border-radius:0 11px 11px 0}
.mealora-dashboard .dashboard-table td{padding:15px 11px;border-bottom:1px solid #edf2f9;color:#58779c;font-size:10px;vertical-align:middle}
.mealora-dashboard .dashboard-table tr:last-child td{border-bottom:0}
.mealora-dashboard .dashboard-table tbody tr{transition:background .2s}
.mealora-dashboard .dashboard-table tbody tr:hover{background:#f8fbff}
.mealora-dashboard .dashboard-table-name{color:#294f7d;font-weight:850;font-size:10px}
.mealora-dashboard .dashboard-table-sub{color:#97a9bf;font-size:9px;margin-top:4px}
.mealora-dashboard .dashboard-summary-item{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:15px 0;border-bottom:1px solid #edf2f9}
.mealora-dashboard .dashboard-summary-item:last-child{border-bottom:0}
.mealora-dashboard .dashboard-summary-left{display:flex;align-items:center;gap:11px}
.mealora-dashboard .dashboard-summary-icon{
  width:41px;height:41px;border-radius:14px;display:grid;place-items:center;
  background:linear-gradient(145deg,#f3f8ff,#e1efff);color:#347fe5;font-size:14px;
  box-shadow:4px 5px 11px rgba(57,108,166,.09),inset 1px 1px 0 #fff;flex-shrink:0
}
.mealora-dashboard .dashboard-summary-title{color:#3b5f87;font-size:10px;font-weight:850}
.mealora-dashboard .dashboard-summary-description{color:#9aabc0;font-size:9px;margin-top:4px}
.mealora-dashboard .dashboard-summary-number{font-size:18px;color:#347fe5;font-weight:900}
.mealora-dashboard .dashboard-main-grid .btn.btn-primary{
  border:0;border-radius:12px;background:linear-gradient(105deg,#347fe5,#4ca9e5 65%,#75c8df);
  box-shadow:0 8px 17px rgba(55,131,213,.2),inset 0 1px 0 rgba(255,255,255,.3);
  transition:transform .22s,box-shadow .22s
}
.mealora-dashboard .dashboard-main-grid .btn.btn-primary:hover{transform:translateY(-2px);box-shadow:0 12px 22px rgba(55,131,213,.27)}
.mealora-dashboard .dashboard-shortcuts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin-top:18px}
.mealora-dashboard .dashboard-shortcut{
  display:flex;align-items:center;gap:11px;padding:15px;border-radius:16px;
  border:1px solid #e5eef9;background:linear-gradient(145deg,#fff,#f7faff 70%,#faf9ff);
  color:#315782;text-decoration:none;box-shadow:0 7px 17px rgba(48,94,150,.045),inset 0 1px 0 #fff;
  transition:transform .25s,border-color .25s,box-shadow .25s
}
.mealora-dashboard .dashboard-shortcut:hover{
  transform:translateY(-4px);border-color:#cfe2f8;color:#347fe5;
  box-shadow:0 13px 22px rgba(48,103,164,.10),inset 0 1px 0 #fff
}
.mealora-dashboard .dashboard-shortcut-icon{
  width:40px;height:40px;display:grid;place-items:center;flex-shrink:0;border-radius:14px;
  background:linear-gradient(145deg,#f1f7ff,#dcecff 70%,#e9e6ff);color:#347fe5;
  box-shadow:4px 5px 11px rgba(57,108,166,.10),inset 1px 1px 0 #fff
}
.mealora-dashboard .dashboard-shortcut strong{display:block;font-size:10px;color:#355b85}
.mealora-dashboard .dashboard-shortcut small{display:block;font-size:8px;color:#98a9bf;margin-top:4px}
.mealora-dashboard .dashboard-empty{text-align:center;padding:38px 15px;color:#8b9db5}
.mealora-dashboard .dashboard-empty i{font-size:34px;color:#a7c9ef;margin-bottom:12px;filter:drop-shadow(3px 5px 4px rgba(75,132,190,.16))}
.mealora-dashboard .table-wrapper{overflow-x:auto;border-radius:13px}
@keyframes mdFloat{0%,100%{transform:translate3d(0,0,0) rotate(0)}50%{transform:translate3d(0,-16px,0) rotate(10deg)}}
@media(max-width:1050px){
  .mealora-dashboard .dashboard-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
  .mealora-dashboard .dashboard-main-grid{grid-template-columns:1fr}
}
@media(max-width:650px){
  .mealora-dashboard .dashboard-hero{padding:25px;min-height:205px}
  .mealora-dashboard .dashboard-hero h1{font-size:22px}
  .mealora-dashboard .dashboard-stats{gap:10px}
  .mealora-dashboard .dashboard-stat{padding:15px;min-height:135px}
  .mealora-dashboard .dashboard-stat-number{font-size:24px}
  .mealora-dashboard .dashboard-shortcuts{grid-template-columns:1fr}
  .mealora-dashboard .panel{padding:16px}
}
@media(max-width:420px){
  .mealora-dashboard .dashboard-stats{grid-template-columns:1fr 1fr}
  .mealora-dashboard .dashboard-stat-label{font-size:8px}
  .mealora-dashboard .dashboard-stat-number{font-size:22px}
}
@media(prefers-reduced-motion:reduce){
  .mealora-dashboard *, .mealora-dashboard *:before, .mealora-dashboard *:after{
    animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important
  }
}
</style>

<!-- HERO -->

<div class="dashboard-hero">

    <div class="dashboard-hero-content">

        <div class="dashboard-eyebrow">
            SMART FOOD EXPERIENCE · ADMIN PANEL
        </div>

        <h1>
            Halo, Admin MEALORA!
        </h1>

        <p>
            Selamat datang di pusat kendali MEALORA.
            Kelola ekosistem kuliner, pantau aktivitas merchant,
            dan awasi perkembangan platform dalam satu dashboard.
        </p>

        <div class="dashboard-hero-badge">
            <i class="fa-solid fa-sparkles"></i>
            Everything under control
        </div>

    </div>

    <div class="dashboard-orb one"></div>
    <div class="dashboard-orb two"></div>
    <div class="dashboard-orb three"></div>

</div>

<!-- MERCHANT OVERVIEW -->

<div class="dashboard-section-heading">

    <div>
        <h3>Merchant Overview </h3>
        <p>Pantau perkembangan dan status seluruh mitra MEALORA.</p>
    </div>

    <a href="{{ route('admin.merchants.index') }}"
       class="btn btn-secondary"
       style="font-size:9px">

        Kelola Merchant
        <i class="fa-solid fa-arrow-right"></i>

    </a>

</div>

<!-- STATISTIK -->

<div class="dashboard-stats">

    <div class="dashboard-stat blue">

        <div class="dashboard-stat-top">

            <div class="dashboard-stat-label">
                TOTAL MITRA TERDAFTAR
            </div>

            <div class="dashboard-stat-icon">
                <i class="fa-solid fa-store"></i>
            </div>

        </div>

        <div class="dashboard-stat-number">
            {{ number_format($totalMerchants ?? 0) }}
        </div>

        <div class="dashboard-stat-description">
            Seluruh akun mitra MEALORA
        </div>

    </div>

    <div class="dashboard-stat orange">

        <div class="dashboard-stat-top">

            <div class="dashboard-stat-label">
                MENUNGGU VERIFIKASI
            </div>

            <div class="dashboard-stat-icon" style="color:#d59a35">
                <i class="fa-solid fa-clock"></i>
            </div>

        </div>

        <div class="dashboard-stat-number">
            {{ number_format($pendingMerchants ?? 0) }}
        </div>

        <div class="dashboard-stat-description">
            Perlu ditinjau administrator
        </div>

    </div>

    <div class="dashboard-stat green">

        <div class="dashboard-stat-top">

            <div class="dashboard-stat-label">
                MITRA AKTIF
            </div>

            <div class="dashboard-stat-icon" style="color:#20a979">
                <i class="fa-solid fa-check"></i>
            </div>

        </div>

        <div class="dashboard-stat-number">
            {{ number_format($activeMerchants ?? 0) }}
        </div>

        <div class="dashboard-stat-description">
            Mitra telah disetujui
        </div>

    </div>

    <div class="dashboard-stat red">

        <div class="dashboard-stat-top">

            <div class="dashboard-stat-label">
                MITRA DITOLAK
            </div>

            <div class="dashboard-stat-icon" style="color:#df6982">
                <i class="fa-solid fa-xmark"></i>
            </div>

        </div>

        <div class="dashboard-stat-number">
            {{ number_format($rejectedMerchants ?? 0) }}
        </div>

        <div class="dashboard-stat-description">
            Pendaftaran tidak disetujui
        </div>

    </div>

</div>

<!-- GRID UTAMA -->

<div class="dashboard-main-grid">

    <!-- MERCHANT TERBARU -->

    <div class="panel">

        <div class="dashboard-section-heading">

            <div>
                <h3>Pendaftaran Mitra Terbaru</h3>
                <p>Aktivitas pendaftaran mitra MEALORA.</p>
            </div>

            <a href="{{ route('admin.merchants.index') }}"
               style="font-size:9px;font-weight:800;color:#287ee8;text-decoration:none">

                Lihat Semua
                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

        <div class="table-wrapper">

            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>NAMA TOKO</th>
                        <th>KOTA</th>
                        <th>TANGGAL DAFTAR</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentMerchants ?? [] as $merchant)

                        <tr>

                            <td>

                                <div class="dashboard-table-name">
                                    {{ $merchant->store_name }}
                                </div>

                                <div class="dashboard-table-sub">
                                    {{ $merchant->user->name ?? 'Mitra MEALORA' }}
                                </div>

                            </td>

                            <td>
                                {{ $merchant->city ?? '-' }}
                            </td>

                            <td>
                                {{ $merchant->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td>

                                @if($merchant->status === 'active')
                                    <span class="status status-active">Aktif</span>
                                @elseif($merchant->status === 'pending')
                                    <span class="status status-pending">Menunggu</span>
                                @elseif($merchant->status === 'rejected')
                                    <span class="status status-rejected">Ditolak</span>
                                @else
                                    <span class="status status-default">
                                        {{ ucfirst($merchant->status) }}
                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">

                                <div class="dashboard-empty">
                                    <i class="fa-solid fa-store"></i>

                                    <div style="font-size:10px;font-weight:800">
                                        Belum Ada Pendaftaran Merchant
                                    </div>

                                    <p style="font-size:9px;margin-top:5px">
                                        Data pendaftaran terbaru akan muncul di sini.
                                    </p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- RINGKASAN VERIFIKASI -->

    <div class="panel">

        <div class="dashboard-section-heading">

            <div>
                <h3>Ringkasan Verifikasi</h3>
                <p>Status pemeriksaan pendaftaran mitra.</p>
            </div>

        </div>

        <div class="dashboard-summary-item">

            <div class="dashboard-summary-left">

                <div class="dashboard-summary-icon" style="background:#fff5e7;color:#d59a35">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div>
                    <div class="dashboard-summary-title">
                        Menunggu Pemeriksaan
                    </div>

                    <div class="dashboard-summary-description">
                        Mitra perlu ditinjau
                    </div>
                </div>

            </div>

            <div class="dashboard-summary-number">
                {{ number_format($pendingMerchants ?? 0) }}
            </div>

        </div>

        <div class="dashboard-summary-item">

            <div class="dashboard-summary-left">

                <div class="dashboard-summary-icon" style="background:#e7f8ef;color:#20a979">
                    <i class="fa-solid fa-check"></i>
                </div>

                <div>
                    <div class="dashboard-summary-title">
                        Mitra Disetujui
                    </div>

                    <div class="dashboard-summary-description">
                        Sudah dapat bergabung aktif
                    </div>
                </div>

            </div>

            <div class="dashboard-summary-number">
                {{ number_format($activeMerchants ?? 0) }}
            </div>

        </div>

        <div class="dashboard-summary-item">

            <div class="dashboard-summary-left">

                <div class="dashboard-summary-icon">
                    <i class="fa-solid fa-store"></i>
                </div>

                <div>
                    <div class="dashboard-summary-title">
                        Total Pendaftar
                    </div>

                    <div class="dashboard-summary-description">
                        Seluruh pendaftaran mitra
                    </div>
                </div>

            </div>

            <div class="dashboard-summary-number">
                {{ number_format($totalMerchants ?? 0) }}
            </div>

        </div>

        <div class="dashboard-summary-item">

            <div class="dashboard-summary-left">

                <div class="dashboard-summary-icon" style="background:#fff0f2;color:#df6982">
                    <i class="fa-solid fa-xmark"></i>
                </div>

                <div>
                    <div class="dashboard-summary-title">
                        Mitra Ditolak
                    </div>

                    <div class="dashboard-summary-description">
                        Pendaftaran tidak disetujui
                    </div>
                </div>

            </div>

            <div class="dashboard-summary-number">
                {{ number_format($rejectedMerchants ?? 0) }}
            </div>

        </div>

        <a href="{{ route('admin.verifikasi.index') }}"
           class="btn btn-primary"
           style="width:100%;margin-top:17px">

            Buka Verifikasi Mitra
            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

</div>



    </div>

</div>

</div>

@endsection
