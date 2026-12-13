
@extends('mealora.admin.layouts.app')

@section('title', 'Data Mitra')
@section('page-title', 'Manajemen Mitra')

@section('content')

<style>
    .merchant-hero {
        position:relative;
        overflow:hidden;
        padding:30px;
        border-radius:23px;
        color:white;
        background:linear-gradient(115deg,#102d66,#1769c7 60%,#54c7ff);
        box-shadow:0 15px 35px rgba(31,100,190,.22);
        margin-bottom:24px;
    }

    .merchant-hero h1 {
        font-size:25px;
        font-weight:800;
        margin-bottom:9px;
    }

    .merchant-hero p {
        font-size:11px;
        color:#d9edff;
        line-height:1.8;
        max-width:510px;
    }

    .merchant-orb {
        position:absolute;
        border:25px solid rgba(255,255,255,.12);
        border-radius:50%;
        animation:merchantFloat 7s ease-in-out infinite;
    }

    .merchant-orb.one {
        width:190px;
        height:190px;
        right:8%;
        top:-95px;
    }

    .merchant-orb.two {
        width:125px;
        height:125px;
        right:25%;
        bottom:-90px;
        animation-delay:-3s;
    }

    @keyframes merchantFloat {
        0%,100% { transform:translateY(0) rotate(0); }
        50% { transform:translateY(-16px) rotate(12deg); }
    }

    .merchant-stat {
        display:flex;
        justify-content:space-between;
        align-items:center;
        background:white;
        border:1px solid #eaf0f9;
        border-radius:18px;
        padding:19px;
        box-shadow:0 10px 25px rgba(35,90,160,.07);
        transition:.3s;
    }

    .merchant-stat:hover {
        transform:translateY(-5px);
        box-shadow:0 15px 30px rgba(35,90,160,.13);
    }

    .merchant-stat-label {
        font-size:10px;
        font-weight:700;
        color:#8295b1;
    }

    .merchant-stat-number {
        font-size:27px;
        font-weight:800;
        color:#193c70;
        margin-top:8px;
    }

    .merchant-stat-icon {
        width:46px;
        height:46px;
        display:grid;
        place-items:center;
        border-radius:15px;
        background:linear-gradient(145deg,#eaf4ff,#d5eaff);
        color:#287ee8;
        font-size:18px;
    }

    .merchant-filter {
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        margin-bottom:20px;
    }

    .merchant-filter .form-control {
        flex:1;
        min-width:150px;
    }

    .merchant-avatar {
        width:40px;
        height:40px;
        border-radius:13px;
        display:grid;
        place-items:center;
        flex-shrink:0;
        overflow:hidden;
        color:#287ee8;
        background:linear-gradient(145deg,#eaf4ff,#d5eaff);
        font-size:15px;
        font-weight:800;
    }

    .merchant-avatar img {
        width:100%;
        height:100%;
        object-fit:cover;
    }

    .merchant-name {
        color:#244c80;
        font-size:11px;
        font-weight:800;
    }

    .merchant-sub {
        color:#8b9bb3;
        font-size:9px;
        margin-top:4px;
    }

    .merchant-actions {
        display:flex;
        gap:6px;
    }

    .merchant-actions .btn {
        width:34px;
        height:34px;
        padding:0;
    }

    .merchant-empty {
        padding:40px 15px;
        text-align:center;
        color:#8b9bb3;
    }

    .merchant-empty i {
        font-size:35px;
        color:#9dc9f7;
        margin-bottom:12px;
    }

    @media(max-width:600px) {
        .merchant-hero { padding:23px; }
        .merchant-hero h1 { font-size:21px; }
    }
</style>

<div class="merchant-hero">
    <div style="position:relative;z-index:2">
        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:12px">
            MEALORA PARTNER MANAGEMENT
        </div>

        <h1>Merchant Management Center ✨</h1>

        <p>
            Kelola seluruh mitra usaha MEALORA, pantau status toko,
            periksa informasi pemilik, dan pastikan setiap mitra
            memberikan pengalaman terbaik bagi pelanggan.
        </p>
    </div>

    <div class="merchant-orb one"></div>
    <div class="merchant-orb two"></div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:15px;margin-bottom:23px">

    <div class="merchant-stat">
        <div>
            <div class="merchant-stat-label">TOTAL MITRA</div>
            <div class="merchant-stat-number">{{ number_format($totalMerchants) }}</div>
        </div>
        <div class="merchant-stat-icon">
            <i class="fa-solid fa-store"></i>
        </div>
    </div>

    <div class="merchant-stat">
        <div>
            <div class="merchant-stat-label">MITRA AKTIF</div>
            <div class="merchant-stat-number">{{ number_format($activeMerchants) }}</div>
        </div>
        <div class="merchant-stat-icon" style="background:#e5f8f0;color:#20b486">
            <i class="fa-solid fa-circle-check"></i>
        </div>
    </div>

    <div class="merchant-stat">
        <div>
            <div class="merchant-stat-label">MENUNGGU VERIFIKASI</div>
            <div class="merchant-stat-number">{{ number_format($pendingMerchants) }}</div>
        </div>
        <div class="merchant-stat-icon" style="background:#fff4df;color:#d59a35">
            <i class="fa-solid fa-clock"></i>
        </div>
    </div>

    <div class="merchant-stat">
        <div>
            <div class="merchant-stat-label">MITRA DITOLAK</div>
            <div class="merchant-stat-number">{{ number_format($rejectedMerchants) }}</div>
        </div>
        <div class="merchant-stat-icon" style="background:#fff0f2;color:#e76c83">
            <i class="fa-solid fa-ban"></i>
        </div>
    </div>

</div>

<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:19px">
        <div>
            <div class="panel-title" style="margin-bottom:5px">Daftar Mitra MEALORA</div>
            <div style="font-size:10px;color:#8b9bb3">
                Seluruh toko yang terdaftar dalam platform.
            </div>
        </div>
    </div>

    <form action="{{ route('admin.merchants.index') }}" method="GET" class="merchant-filter">

        <input type="text"
               name="search"
               class="form-control"
               value="{{ request('search') }}"
               placeholder="Cari nama toko, pemilik, atau kota...">

        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
            <option value="active" @selected(request('status') === 'active')>Aktif</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
        </select>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-filter"></i> Filter
        </button>

        <a href="{{ route('admin.merchants.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <div class="table-wrapper">
        <table class="admin-table">

            <thead>
                <tr>
                    <th>Nama Toko</th>
                    <th>Pemilik</th>
                    <th>Kota</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Operasional</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($merchants as $merchant)

                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">

                                <div class="merchant-avatar">
                                    @if($merchant->logo)
                                        <img src="{{ asset('storage/'.$merchant->logo) }}" alt="Logo toko">
                                    @else
                                        <i class="fa-solid fa-store"></i>
                                    @endif
                                </div>

                                <div>
                                    <div class="merchant-name">
                                        {{ $merchant->store_name }}
                                    </div>
                                    <div class="merchant-sub">
                                        {{ $merchant->slug }}
                                    </div>
                                </div>

                            </div>
                        </td>

                        <td>
                            <div class="merchant-name">
                                {{ $merchant->user->name ?? '-' }}
                            </div>
                            <div class="merchant-sub">
                                {{ $merchant->user->email ?? '-' }}
                            </div>
                        </td>

                        <td>{{ $merchant->city ?? '-' }}</td>

                        <td>{{ $merchant->phone ?? '-' }}</td>

                        <td>
                            @php
                                $statusClass = match($merchant->status) {
                                    'active' => 'status-active',
                                    'pending' => 'status-pending',
                                    'rejected' => 'status-rejected',
                                    default => 'status-default'
                                };
                            @endphp

                            <span class="status {{ $statusClass }}">
                                {{ ucfirst($merchant->status) }}
                            </span>
                        </td>

                        <td>
                            @if($merchant->is_open)
                                <span class="status status-active">Buka</span>
                            @else
                                <span class="status status-default">Tutup</span>
                            @endif
                        </td>

                        <td>
                            {{ $merchant->created_at?->format('d M Y') ?? '-' }}
                        </td>

                        <td>
                            <div class="merchant-actions">

                                <a href="{{ route('admin.merchants.show', $merchant->id) }}"
                                   class="btn btn-secondary"
                                   title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <a href="{{ route('admin.merchants.edit', $merchant->id) }}"
                                   class="btn btn-primary"
                                   title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8">
                            <div class="merchant-empty">
                                <i class="fa-solid fa-store-slash"></i>

                                <div style="font-weight:800;color:#52749c">
                                    Belum Ada Data Mitra
                                </div>

                                <p style="font-size:10px;margin-top:6px">
                                    Data mitra akan muncul ketika pengguna mendaftar sebagai merchant.
                                </p>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div style="margin-top:20px">
        {{ $merchants->links() }}
    </div>

</div>

@endsection
