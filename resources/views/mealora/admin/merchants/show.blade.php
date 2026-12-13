
@extends('mealora.admin.layouts.app')

@section('title', 'Detail Mitra')
@section('page-title', 'Detail Mitra')

@section('content')

<style>
    .merchant-detail-hero {
        position:relative;
        overflow:hidden;
        padding:28px;
        border-radius:22px;
        color:white;
        background:linear-gradient(120deg,#102d66,#1769c7,#51bfff);
        box-shadow:0 15px 35px rgba(31,100,190,.2);
        margin-bottom:23px;
    }

    .merchant-detail-orb {
        position:absolute;
        width:180px;
        height:180px;
        right:7%;
        top:-85px;
        border:25px solid rgba(255,255,255,.11);
        border-radius:50%;
        animation:merchantDetailFloat 7s ease-in-out infinite;
    }

    .merchant-detail-logo {
        width:76px;
        height:76px;
        border-radius:22px;
        display:grid;
        place-items:center;
        overflow:hidden;
        color:#1769c7;
        background:linear-gradient(145deg,#fff,#cceaff);
        font-size:27px;
        margin-bottom:15px;
        box-shadow:0 10px 25px rgba(0,0,0,.13);
        animation:merchantDetailFloat 5s ease-in-out infinite;
    }

    .merchant-detail-logo img {
        width:100%;
        height:100%;
        object-fit:cover;
    }

    @keyframes merchantDetailFloat {
        0%,100% { transform:translateY(0) rotate(0); }
        50% { transform:translateY(-12px) rotate(5deg); }
    }

    .merchant-detail-hero h1 {
        font-size:23px;
        font-weight:800;
        margin-bottom:7px;
    }

    .merchant-detail-hero p {
        font-size:10px;
        color:#d9edff;
        line-height:1.8;
    }

    .merchant-info-grid {
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
        gap:15px;
    }

    .merchant-info-card {
        padding:17px;
        background:#f6f9ff;
        border:1px solid #edf2fa;
        border-radius:15px;
    }

    .merchant-info-card label {
        display:block;
        color:#8b9bb3;
        font-size:10px;
        margin-bottom:8px;
    }

    .merchant-info-card strong {
        color:#234a7e;
        font-size:12px;
        overflow-wrap:anywhere;
    }

    .merchant-product-row {
        padding:13px;
        border-radius:13px;
        border:1px solid #eaf0f8;
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        margin-bottom:9px;
        transition:.25s;
    }

    .merchant-product-row:hover {
        transform:translateX(4px);
        background:#f7fbff;
        border-color:#cde4ff;
    }
</style>

<div class="merchant-detail-hero">

    <div class="merchant-detail-orb"></div>

    <div style="position:relative;z-index:2">

        <div class="merchant-detail-logo">
            @if($merchant->logo)
                <img src="{{ asset('storage/'.$merchant->logo) }}" alt="Logo toko">
            @else
                <i class="fa-solid fa-store"></i>
            @endif
        </div>

        <div style="font-size:9px;letter-spacing:2px;font-weight:800;color:#bce3ff;margin-bottom:9px">
            MEALORA MERCHANT PROFILE
        </div>

        <h1>{{ $merchant->store_name }}</h1>

        <p>{{ $merchant->user->name ?? 'Pemilik toko' }} · {{ $merchant->city ?? 'Kota belum diisi' }}</p>

        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:13px">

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

            <span class="status {{ $merchant->is_open ? 'status-active' : 'status-default' }}">
                {{ $merchant->is_open ? 'Toko Buka' : 'Toko Tutup' }}
            </span>

        </div>

    </div>

</div>

<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px">

        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Informasi Toko
            </div>

            <div style="font-size:10px;color:#8b9bb3">
                Data profil dan operasional mitra.
            </div>
        </div>

        <a href="{{ route('admin.merchants.edit',$merchant->id) }}"
           class="btn btn-primary">
            <i class="fa-solid fa-pen"></i>
            Edit Mitra
        </a>

    </div>

    <div class="merchant-info-grid">

        <div class="merchant-info-card">
            <label>Nama Toko</label>
            <strong>{{ $merchant->store_name }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Slug Toko</label>
            <strong>{{ $merchant->slug }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Nama Pemilik</label>
            <strong>{{ $merchant->user->name ?? '-' }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Email Pemilik</label>
            <strong>{{ $merchant->user->email ?? '-' }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Nomor Telepon Toko</label>
            <strong>{{ $merchant->phone ?? '-' }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Kota</label>
            <strong>{{ $merchant->city ?? '-' }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Jam Buka</label>
            <strong>{{ $merchant->opening_time ? \Illuminate\Support\Str::substr($merchant->opening_time,0,5) : '-' }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Jam Tutup</label>
            <strong>{{ $merchant->closing_time ? \Illuminate\Support\Str::substr($merchant->closing_time,0,5) : '-' }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Tanggal Bergabung</label>
            <strong>{{ $merchant->created_at?->format('d F Y, H:i') ?? '-' }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Status Verifikasi</label>
            <strong>{{ ucfirst($merchant->status) }}</strong>
        </div>

    </div>

    <div style="margin-top:22px">
        <div style="font-size:11px;color:#8194b2;font-weight:800;margin-bottom:9px">
            DESKRIPSI TOKO
        </div>

        <div style="padding:17px;border-radius:14px;background:#f6f9ff;font-size:11px;color:#45668e;line-height:1.8">
            {{ $merchant->description ?: 'Belum ada deskripsi toko.' }}
        </div>
    </div>

    <div style="margin-top:22px">
        <div style="font-size:11px;color:#8194b2;font-weight:800;margin-bottom:9px">
            ALAMAT TOKO
        </div>

        <div style="padding:17px;border-radius:14px;background:#f6f9ff;font-size:11px;color:#45668e;line-height:1.8">
            <i class="fa-solid fa-location-dot" style="color:#287ee8"></i>
            {{ $merchant->address ?: 'Alamat belum diisi.' }}
        </div>
    </div>

</div>

<div class="panel">

    <div class="panel-title">Lokasi dan Koordinat Toko</div>

    <div class="merchant-info-grid">

        <div class="merchant-info-card">
            <label>Latitude</label>
            <strong>{{ $merchant->latitude ?? '-' }}</strong>
        </div>

        <div class="merchant-info-card">
            <label>Longitude</label>
            <strong>{{ $merchant->longitude ?? '-' }}</strong>
        </div>

    </div>

    <p style="font-size:9px;color:#8b9bb3;margin-top:12px">
        Koordinat ditampilkan berdasarkan informasi lokasi yang tersimpan di database.
    </p>

</div>

<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:18px">
        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Produk Milik Mitra
            </div>

            <div style="font-size:10px;color:#8b9bb3">
                Daftar produk yang terhubung dengan toko ini.
            </div>
        </div>

        <span class="status status-default">
            {{ $merchant->products->count() }} Produk
        </span>
    </div>

    @forelse($merchant->products as $product)

        <div class="merchant-product-row">

            <div style="display:flex;align-items:center;gap:12px">

                <div style="width:42px;height:42px;border-radius:12px;background:#eaf4ff;color:#287ee8;display:grid;place-items:center">
                    <i class="fa-solid fa-bowl-food"></i>
                </div>

                <div>
                    <div style="font-size:11px;font-weight:800;color:#244c80">
                        {{ $product->name }}
                    </div>

                    <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                        Stok: {{ $product->stock }}
                    </div>
                </div>

            </div>

            <div style="text-align:right">
                <div style="font-size:11px;font-weight:800;color:#287ee8">
                    Rp {{ number_format((float)$product->price,0,',','.') }}
                </div>

                <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                    {{ $product->is_available ? 'Tersedia' : 'Tidak tersedia' }}
                </div>
            </div>

        </div>

    @empty

        <div style="text-align:center;padding:30px;color:#8b9bb3">
            <i class="fa-solid fa-box-open" style="font-size:30px;color:#a7cef4"></i>

            <p style="font-size:11px;font-weight:800;margin-top:12px;color:#52749c">
                Belum Ada Produk
            </p>

            <p style="font-size:10px;margin-top:5px">
                Mitra ini belum menambahkan produk.
            </p>
        </div>

    @endforelse

</div>

<div style="display:flex;gap:10px;flex-wrap:wrap">

    <a href="{{ route('admin.merchants.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Data Mitra
    </a>

    <a href="{{ route('admin.merchants.edit',$merchant->id) }}" class="btn btn-primary">
        <i class="fa-solid fa-pen"></i>
        Edit Mitra
    </a>

</div>

@endsection
