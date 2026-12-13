
@extends('mealora.admin.layouts.app')

@section('title', 'Detail Pengguna')
@section('page-title', 'Detail Pengguna')

@section('content')

<div class="user-detail-page">

<style>
/* MEALORA • SKY POP 3D — DETAIL USER */
.user-detail-page {
    --detail-ink:#203e68;
    --detail-blue:#397ce5;
    --detail-muted:#8297b7;
    color:var(--detail-ink);
    position:relative;
    isolation:isolate;
    padding:2px 1px 20px;
}
.user-detail-page * { box-sizing:border-box; }

.user-detail-hero {
    position:relative;
    isolation:isolate;
    overflow:hidden;
    padding:32px;
    min-height:225px;
    border:1px solid rgba(255,255,255,.68);
    border-radius:28px;
    color:white;
    background:
        radial-gradient(ellipse at 78% 0%,rgba(255,255,255,.34),transparent 28%),
        radial-gradient(ellipse at 100% 100%,rgba(157,230,255,.35),transparent 36%),
        linear-gradient(116deg,#214caa 0%,#3478d9 43%,#69bce9 76%,#a6d9f2 100%);
    box-shadow:0 22px 48px rgba(45,99,180,.23),0 5px 12px rgba(53,112,195,.12),inset 0 1px 0 rgba(255,255,255,.55);
    margin-bottom:23px;
}
.user-detail-hero::before {
    content:"";
    position:absolute;
    z-index:0;
    width:300px;height:300px;
    right:2%;top:-185px;
    border-radius:50%;
    background:linear-gradient(145deg,rgba(255,255,255,.35),rgba(255,255,255,.02));
    border:1px solid rgba(255,255,255,.28);
    box-shadow:inset -18px -20px 35px rgba(22,69,147,.10),0 22px 42px rgba(22,69,147,.10);
    animation:userDetailOrb 9s ease-in-out infinite;
}
.user-detail-hero::after {
    content:"";
    position:absolute;
    z-index:0;
    width:135px;height:135px;
    right:29%;bottom:-95px;
    border-radius:38px;
    transform:rotate(35deg);
    background:linear-gradient(145deg,rgba(255,255,255,.28),rgba(211,241,255,.05));
    border:1px solid rgba(255,255,255,.36);
    box-shadow:12px 18px 30px rgba(21,69,147,.12),inset 1px 1px 0 rgba(255,255,255,.42);
    animation:userDetailCube 7s ease-in-out infinite;
}
.user-detail-orb {
    position:absolute;
    z-index:1;
    width:150px;height:150px;
    right:11%;top:50%;
    transform:translateY(-50%) rotate(-12deg);
    border:1px solid rgba(255,255,255,.4);
    border-radius:42px;
    background:linear-gradient(145deg,rgba(255,255,255,.30),rgba(255,255,255,.06));
    box-shadow:18px 24px 40px rgba(17,60,133,.22),inset 2px 2px 0 rgba(255,255,255,.45),inset -8px -10px 18px rgba(39,100,177,.10);
    backdrop-filter:blur(12px);
    animation:userDetailWobble 6s ease-in-out infinite;
}
.user-detail-orb::before {
    content:"✦";
    position:absolute;inset:0;
    display:grid;place-items:center;
    color:#fff;font-size:72px;font-weight:300;
    text-shadow:0 7px 18px rgba(22,62,133,.28);
}
.user-detail-avatar {
    position:relative;z-index:2;
    width:76px;height:76px;
    display:grid;place-items:center;
    border:1px solid rgba(255,255,255,.8);
    border-radius:25px;
    background:linear-gradient(145deg,#fff 0%,#d8f1ff 55%,#b6d8ff 100%);
    color:#286bc2;
    font-size:29px;font-weight:900;
    margin-bottom:15px;
    box-shadow:0 13px 25px rgba(13,54,125,.20),inset 2px 2px 0 #fff,inset -5px -7px 12px rgba(60,130,207,.13);
    animation:userDetailAvatar 5s ease-in-out infinite;
}
.user-detail-hero h1 {
    position:relative;z-index:2;
    font-size:26px;font-weight:900;letter-spacing:-.6px;
    margin:0 0 7px;
    text-shadow:0 5px 18px rgba(20,57,123,.22);
}
.user-detail-hero p {
    position:relative;z-index:2;
    font-size:10px;color:#e4f3ff;line-height:1.8;margin:0;
}
.user-detail-hero .status { position:relative;z-index:2; }

.user-detail-page .panel {
    position:relative;
    padding:21px;
    margin-bottom:20px;
    border:1px solid rgba(224,236,251,.96);
    border-radius:22px;
    background:linear-gradient(145deg,rgba(255,255,255,.96),rgba(249,252,255,.9));
    box-shadow:0 12px 28px rgba(47,91,145,.075),inset 0 1px 0 rgba(255,255,255,.95);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
}
.user-detail-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
    gap:14px;
}
.user-info-card {
    position:relative;
    overflow:hidden;
    padding:17px;
    background:linear-gradient(145deg,#fff 0%,#f7faff 58%,#eef6ff 100%);
    border:1px solid #e4edfa;
    border-radius:17px;
    box-shadow:0 7px 16px rgba(47,91,151,.055),inset 0 1px 0 #fff;
    transition:transform .28s ease,box-shadow .28s ease,border-color .28s ease;
}
.user-info-card::after {
    content:"";
    position:absolute;
    width:75px;height:75px;
    right:-30px;bottom:-40px;
    border-radius:50%;
    background:radial-gradient(circle,rgba(112,177,247,.18),transparent 70%);
    pointer-events:none;
}
.user-info-card:hover {
    transform:translateY(-4px);
    border-color:#cbdfff;
    box-shadow:0 14px 25px rgba(47,103,180,.11),inset 0 1px 0 #fff;
}
.user-info-card label {
    display:block;
    color:#8297b5;
    font-size:10px;
    font-weight:800;
    margin-bottom:8px;
}
.user-info-card strong {
    color:#234a7e;
    font-size:12px;
    overflow-wrap:anywhere;
}
.user-activity-row {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    padding:14px 13px;
    margin-bottom:8px;
    border:1px solid #e9f0fb;
    border-radius:14px;
    background:linear-gradient(145deg,#fff,#f7faff);
    box-shadow:0 5px 12px rgba(47,91,151,.045);
    transition:transform .2s ease,box-shadow .2s ease;
}
.user-activity-row:hover {
    transform:translateX(3px);
    box-shadow:0 9px 18px rgba(47,91,151,.09);
}
.user-activity-row:last-child { margin-bottom:0; }
.user-detail-page .btn {
    border-radius:12px;
    transition:transform .2s ease,box-shadow .2s ease;
}
.user-detail-page .btn:hover {
    transform:translateY(-2px);
    box-shadow:0 8px 16px rgba(49,103,180,.14);
}
.user-detail-actions {
    display:flex;gap:10px;flex-wrap:wrap;margin-bottom:15px;
}
@keyframes userDetailOrb {
    0%,100%{transform:translate3d(0,0,0) scale(1)}
    50%{transform:translate3d(-14px,17px,0) scale(1.04)}
}
@keyframes userDetailCube {
    0%,100%{transform:translate3d(0,0,0) rotate(35deg)}
    50%{transform:translate3d(0,-15px,0) rotate(47deg)}
}
@keyframes userDetailWobble {
    0%,100%{transform:translateY(-50%) rotate(-12deg)}
    25%{transform:translateY(calc(-50% - 8px)) rotate(-5deg)}
    50%{transform:translateY(-50%) rotate(8deg)}
    75%{transform:translateY(calc(-50% + 6px)) rotate(1deg)}
}
@keyframes userDetailAvatar {
    0%,100%{transform:translateY(0) rotate(0)}
    50%{transform:translateY(-6px) rotate(2deg)}
}
@media(max-width:700px) {
    .user-detail-hero{padding:24px 21px;min-height:210px}
    .user-detail-hero h1{font-size:23px}
    .user-detail-orb{right:-28px;transform:translateY(-50%) scale(.72);opacity:.65}
    .user-detail-grid{grid-template-columns:repeat(auto-fit,minmax(145px,1fr))}
    .user-detail-page .panel{padding:15px}
}
@media(prefers-reduced-motion:reduce) {
    .user-detail-hero::before,.user-detail-hero::after,.user-detail-orb,.user-detail-avatar{animation:none!important}
    .user-info-card,.user-activity-row,.user-detail-page .btn{transition:none!important}
}
</style>

@php
    $roleLabel = ucfirst($user->role);

    $roleDescription = match($user->role) {
        'admin' => 'Administrator platform MEALORA',
        'merchant' => 'Mitra usaha atau pemilik toko',
        'driver' => 'Mitra pengemudi pengantaran',
        'customer' => 'Pelanggan MEALORA',
        default => 'Pengguna platform'
    };
@endphp

<!-- HERO -->

<div class="user-detail-hero">

    <div class="user-detail-orb"></div>

    <div style="position:relative;z-index:2">

        <div class="user-detail-avatar">
            {{ strtoupper(substr($user->name ?? 'U',0,1)) }}
        </div>

        <div style="font-size:9px;letter-spacing:2px;font-weight:800;color:#bce3ff;margin-bottom:9px">
            MEALORA USER PROFILE
        </div>

        <h1>{{ $user->name }}</h1>

        <p>{{ $user->email }}</p>

        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:13px">

            <span class="status status-default">
                {{ $roleLabel }}
            </span>

            @if($user->is_active)
                <span class="status status-active">Aktif</span>
            @else
                <span class="status status-rejected">Nonaktif</span>
            @endif

        </div>

    </div>

</div>

<!-- INFORMASI AKUN -->

<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px">

        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Informasi Akun
            </div>

            <div style="font-size:10px;color:#8b9bb3">
                Identitas dan informasi dasar pengguna.
            </div>
        </div>

        <a href="{{ route('admin.users.edit',$user->id) }}" class="btn btn-primary">
            <i class="fa-solid fa-pen"></i>
            Edit Pengguna
        </a>

    </div>

    <div class="user-detail-grid">

        <div class="user-info-card">
            <label>ID Pengguna</label>
            <strong>#{{ $user->id }}</strong>
        </div>

        <div class="user-info-card">
            <label>Nama Lengkap</label>
            <strong>{{ $user->name }}</strong>
        </div>

        <div class="user-info-card">
            <label>Email</label>
            <strong>{{ $user->email }}</strong>
        </div>

        <div class="user-info-card">
            <label>Nomor Telepon</label>
            <strong>{{ $user->phone ?? '-' }}</strong>
        </div>

        <div class="user-info-card">
            <label>Jenis Akun</label>
            <strong>{{ $roleLabel }}</strong>
        </div>

        <div class="user-info-card">
            <label>Deskripsi Role</label>
            <strong>{{ $roleDescription }}</strong>
        </div>

        <div class="user-info-card">
            <label>Status Akun</label>
            <strong>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</strong>
        </div>

        <div class="user-info-card">
            <label>Email Terverifikasi</label>
            <strong>{{ $user->email_verified_at ? $user->email_verified_at->format('d M Y H:i') : 'Belum terverifikasi' }}</strong>
        </div>

        <div class="user-info-card">
            <label>Tanggal Bergabung</label>
            <strong>{{ $user->created_at?->format('d F Y H:i') ?? '-' }}</strong>
        </div>

        <div class="user-info-card">
            <label>Terakhir Diperbarui</label>
            <strong>{{ $user->updated_at?->format('d F Y H:i') ?? '-' }}</strong>
        </div>

    </div>

</div>

<!-- INFORMASI MERCHANT -->

@if($user->merchant)

    <div class="panel">

        <div class="panel-title" style="margin-bottom:16px">
            <i class="fa-solid fa-store" style="color:#287ee8"></i>
            Informasi Merchant
        </div>

        <div class="user-detail-grid">

            <div class="user-info-card">
                <label>Nama Toko</label>
                <strong>{{ $user->merchant->store_name }}</strong>
            </div>

            <div class="user-info-card">
                <label>Status Merchant</label>
                <strong>{{ ucfirst($user->merchant->status) }}</strong>
            </div>

            <div class="user-info-card">
                <label>Kota</label>
                <strong>{{ $user->merchant->city ?? '-' }}</strong>
            </div>

        </div>

        <div style="margin-top:15px">
            <a href="{{ route('admin.merchants.show',$user->merchant->id) }}"
               class="btn btn-secondary">
                Lihat Profil Merchant
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>

@endif

<!-- INFORMASI DRIVER -->

@if($user->driver)

    <div class="panel">

        <div class="panel-title" style="margin-bottom:16px">
            <i class="fa-solid fa-motorcycle" style="color:#287ee8"></i>
            Informasi Driver
        </div>

        <div class="user-detail-grid">

            <div class="user-info-card">
                <label>Nomor Telepon</label>
                <strong>{{ $user->driver->phone ?? '-' }}</strong>
            </div>

            <div class="user-info-card">
                <label>Jenis Kendaraan</label>
                <strong>{{ $user->driver->vehicle_type ?? '-' }}</strong>
            </div>

            <div class="user-info-card">
                <label>Nomor Kendaraan</label>
                <strong>{{ $user->driver->vehicle_number ?? '-' }}</strong>
            </div>

            <div class="user-info-card">
                <label>Status Driver</label>
                <strong>{{ ucfirst($user->driver->status ?? '-') }}</strong>
            </div>

        </div>

        <div style="margin-top:15px">
            <a href="{{ route('admin.drivers.show',$user->driver->id) }}"
               class="btn btn-secondary">
                Lihat Profil Driver
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>

@endif

<!-- AKTIVITAS PESANAN -->

@if($user->role === 'customer')

    <div class="panel">

        <div class="panel-title" style="margin-bottom:5px">
            Aktivitas Pesanan
        </div>

        <div style="font-size:10px;color:#8b9bb3;margin-bottom:15px">
            Riwayat pesanan yang terkait dengan akun pelanggan ini.
        </div>

        @forelse($user->orders as $order)

            <div class="user-activity-row">

                <div>
                    <div style="font-size:11px;font-weight:800;color:#315782">
                        {{ $order->order_number }}
                    </div>

                    <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                        {{ $order->created_at?->format('d M Y H:i') }}
                    </div>
                </div>

                <div style="text-align:right">

                    <div style="font-size:10px;font-weight:800;color:#287ee8">
                        Rp {{ number_format((float)$order->total_amount,0,',','.') }}
                    </div>

                    <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                        {{ ucfirst(str_replace('_',' ',$order->status)) }}
                    </div>

                </div>

            </div>

        @empty

            <div style="padding:20px;text-align:center;color:#8b9bb3;font-size:10px">
                Belum ada riwayat pesanan.
            </div>

        @endforelse

    </div>

@endif

<!-- AKSI -->

<div class="user-detail-actions">

    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Pengguna
    </a>

    <a href="{{ route('admin.users.edit',$user->id) }}" class="btn btn-primary">
        <i class="fa-solid fa-pen"></i>
        Edit Pengguna
    </a>

</div>

</div>

@endsection
