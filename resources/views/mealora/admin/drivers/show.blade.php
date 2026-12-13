
@extends('mealora.admin.layouts.app')

@section('title', 'Detail Driver')
@section('page-title', 'Detail Driver')

@section('content')

<style>
    .driver-detail-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        border-radius: 22px;
        color: white;
        background: linear-gradient(120deg,#102d66,#1769c7,#51bfff);
        box-shadow: 0 15px 35px rgba(31,100,190,.2);
        margin-bottom: 23px;
    }

    .driver-detail-orb {
        position: absolute;
        width: 180px;
        height: 180px;
        right: 7%;
        top: -85px;
        border: 25px solid rgba(255,255,255,.11);
        border-radius: 50%;
        animation: detailFloat 7s ease-in-out infinite;
    }

    .driver-detail-avatar {
        width: 76px;
        height: 76px;
        border-radius: 22px;
        display: grid;
        place-items: center;
        color: #1769c7;
        background: linear-gradient(145deg,#fff,#cceaff);
        font-size: 29px;
        font-weight: 800;
        margin-bottom: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,.13);
        animation: detailFloat 5s ease-in-out infinite;
        overflow: hidden;
    }

    .driver-detail-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    @keyframes detailFloat {
        0%,100% {
            transform: translateY(0) rotate(0);
        }

        50% {
            transform: translateY(-12px) rotate(5deg);
        }
    }

    .driver-detail-hero h1 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .driver-detail-hero p {
        font-size: 10px;
        color: #d9edff;
        line-height: 1.8;
    }

    .driver-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(190px,1fr));
        gap: 15px;
    }

    .driver-info-card {
        padding: 17px;
        background: #f6f9ff;
        border: 1px solid #edf2fa;
        border-radius: 15px;
        min-width: 0;
    }

    .driver-info-card label {
        display: block;
        color: #8b9bb3;
        font-size: 10px;
        margin-bottom: 8px;
    }

    .driver-info-card strong {
        color: #234a7e;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .location-card {
        padding: 18px;
        border-radius: 16px;
        background: linear-gradient(120deg,#f1f7ff,#e4f1ff);
        border: 1px solid #dcecff;
    }

    .location-card p {
        color: #6d86a6;
        font-size: 10px;
        line-height: 1.8;
    }

    .driver-detail-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    @media(max-width:600px) {
        .driver-detail-hero {
            padding: 22px;
        }

        .driver-detail-hero h1 {
            font-size: 20px;
        }
    }
</style>

{{-- FLASH MESSAGE --}}
@if(session('success'))
    <div style="padding:13px 16px;background:#e5f8f0;color:#16845f;border-radius:12px;margin-bottom:18px;font-size:12px">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="padding:13px 16px;background:#fff0f0;color:#c0392b;border-radius:12px;margin-bottom:18px;font-size:12px">
        <i class="fa-solid fa-circle-exclamation"></i>
        {{ session('error') }}
    </div>
@endif


{{-- HERO PROFILE --}}
<div class="driver-detail-hero">

    <div class="driver-detail-orb"></div>

    <div style="position:relative;z-index:2">

        <div class="driver-detail-avatar">

            @if($driver->photo)
                <img
                    src="{{ asset('storage/'.$driver->photo) }}"
                    alt="Foto driver"
                >
            @else
                {{ strtoupper(substr($driver->user->name ?? 'D',0,1)) }}
            @endif

        </div>

        <div style="font-size:9px;letter-spacing:2px;font-weight:800;color:#bce3ff;margin-bottom:9px">
            MEALORA DRIVER PROFILE
        </div>

        <h1>
            {{ $driver->user->name ?? 'Driver MEALORA' }}
        </h1>

        <p>
            {{ $driver->user->email ?? 'Akun pengguna tidak ditemukan' }}
        </p>

        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:13px">

            @php
                $statusClass = match($driver->status) {
                    'active' => 'status-active',
                    'pending' => 'status-pending',
                    'rejected' => 'status-rejected',
                    default => 'status-default'
                };
            @endphp

            <span class="status {{ $statusClass }}">
                {{ ucfirst($driver->status) }}
            </span>

            <span class="status {{ $driver->is_available ? 'status-active' : 'status-default' }}">
                {{ $driver->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
            </span>

        </div>

    </div>

</div>


{{-- INFORMASI AKUN DAN DRIVER --}}
<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px">

        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Informasi Driver
            </div>

            <div style="font-size:10px;color:#8b9bb3">
                Informasi akun dan data pengemudi MEALORA.
            </div>
        </div>

        <a href="{{ route('admin.drivers.edit',$driver->id) }}"
           class="btn btn-primary">
            <i class="fa-solid fa-pen"></i>
            Edit Driver
        </a>

    </div>


    <div class="driver-info-grid">

        <div class="driver-info-card">
            <label>Nama Lengkap</label>
            <strong>{{ $driver->user->name ?? '-' }}</strong>
        </div>

        <div class="driver-info-card">
            <label>Email</label>
            <strong>{{ $driver->user->email ?? '-' }}</strong>
        </div>

        <div class="driver-info-card">
            <label>Nomor Telepon Driver</label>
            <strong>{{ $driver->phone ?? '-' }}</strong>
        </div>

        <div class="driver-info-card">
            <label>Jenis Kendaraan</label>
            <strong>{{ $driver->vehicle_type ?? '-' }}</strong>
        </div>

        <div class="driver-info-card">
            <label>Nomor Kendaraan</label>
            <strong>{{ $driver->vehicle_number ?? '-' }}</strong>
        </div>

        <div class="driver-info-card">
            <label>Status Verifikasi</label>
            <strong>{{ ucfirst($driver->status) }}</strong>
        </div>

        <div class="driver-info-card">
            <label>Ketersediaan</label>
            <strong>
                {{ $driver->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
            </strong>
        </div>

        <div class="driver-info-card">
            <label>Tanggal Bergabung</label>
            <strong>
                {{ $driver->created_at?->format('d F Y, H:i') ?? '-' }}
            </strong>
            <div style="font-size:9px;color:#8b9bb3;margin-top:5px">
                Waktu server aplikasi
            </div>
        </div>

    </div>

</div>


{{-- INFORMASI LOKASI --}}
<div class="panel">

    <div class="panel-title" style="margin-bottom:15px">
        Informasi Lokasi Driver
    </div>

    <div class="location-card">

        <div style="display:flex;align-items:center;gap:12px;margin-bottom:17px">

            <div style="width:43px;height:43px;border-radius:13px;background:linear-gradient(135deg,#287ee8,#57c5ff);color:white;display:grid;place-items:center">
                <i class="fa-solid fa-location-dot"></i>
            </div>

            <div>
                <div style="font-size:12px;font-weight:800;color:#234a7e">
                    Lokasi Terakhir
                </div>

                <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                    Berdasarkan koordinat yang tersimpan di database.
                </div>
            </div>

        </div>


        <div class="driver-info-grid">

            <div>
                <label style="font-size:9px;color:#8b9bb3">
                    Latitude
                </label>

                <strong style="display:block;font-size:12px;color:#234a7e;margin-top:5px">
                    {{ $driver->current_latitude ?? $driver->latitude ?? '-' }}
                </strong>
            </div>

            <div>
                <label style="font-size:9px;color:#8b9bb3">
                    Longitude
                </label>

                <strong style="display:block;font-size:12px;color:#234a7e;margin-top:5px">
                    {{ $driver->current_longitude ?? $driver->longitude ?? '-' }}
                </strong>
            </div>

            <div>
                <label style="font-size:9px;color:#8b9bb3">
                    Pembaruan Lokasi
                </label>

                <strong style="display:block;font-size:12px;color:#234a7e;margin-top:5px">
                    {{ $driver->location_updated_at?->format('d M Y H:i') ?? $driver->last_location_at?->format('d M Y H:i') ?? '-' }}
                </strong>
            </div>

        </div>

        <p style="margin-top:15px">
            <i class="fa-solid fa-circle-info"></i>
            Lokasi ini bukan jaminan posisi real-time. Posisi hanya diperbarui
            ketika aplikasi driver mengirimkan koordinat terbaru.
        </p>

    </div>

</div>


{{-- TOMBOL NAVIGASI --}}
<div class="driver-detail-actions">

    <a href="{{ route('admin.drivers.index') }}"
       class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Data Driver
    </a>

    <a href="{{ route('admin.drivers.edit',$driver->id) }}"
       class="btn btn-primary">
        <i class="fa-solid fa-pen"></i>
        Edit Driver
    </a>

</div>

@endsection
