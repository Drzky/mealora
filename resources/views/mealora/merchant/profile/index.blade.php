
@extends('mealora.merchant.layouts.app')

@section('title', 'Profil Merchant')
@section('page-title', 'Profil Merchant')
@section('page-subtitle', 'Informasi pribadi dan identitas toko Anda.')

@section('content')

@php
    $user = auth()->user();
    $merchant = $merchant ?? $user?->merchant;

    $ownerName = $user?->name ?? 'Nama Pemilik';
    $ownerEmail = $user?->email ?? 'Email belum tersedia';
    $ownerPhone = $user?->phone ?? 'Nomor telepon belum diisi';

    $storeName = $merchant?->store_name ?? 'Nama Toko';
    $storeDescription = $merchant?->description ?? 'Deskripsi toko belum diisi';
    $storePhone = $merchant?->phone ?? 'Nomor toko belum diisi';
    $storeAddress = $merchant?->address ?? 'Alamat toko belum diisi';
    $storeCity = $merchant?->city ?? 'Kota belum diisi';

    $merchantId = $merchant?->id
        ? 'MRC-' . str_pad($merchant->id, 6, '0', STR_PAD_LEFT)
        : 'Belum tersedia';

    $storeStatus = $merchant?->status ?? 'pending';
    $isOpen = (bool) ($merchant?->is_open ?? false);

    $storeLogo = $merchant?->logo
        ? asset('storage/' . $merchant->logo)
        : null;

    $openingTime = $merchant?->opening_time
        ? \Illuminate\Support\Carbon::parse($merchant->opening_time)->format('H:i')
        : null;

    $closingTime = $merchant?->closing_time
        ? \Illuminate\Support\Carbon::parse($merchant->closing_time)->format('H:i')
        : null;

    $operatingHours = ($openingTime && $closingTime)
        ? $openingTime . ' - ' . $closingTime
        : 'Jam operasional belum diatur';

    $statusLabels = [
        'active' => 'Terverifikasi',
        'pending' => 'Menunggu Verifikasi',
        'rejected' => 'Ditolak',
        'inactive' => 'Tidak Aktif',
    ];

    $statusLabel = $statusLabels[$storeStatus] ?? ucfirst($storeStatus);
@endphp

{{-- HEADER HALAMAN --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Profil Merchant</h1>
        <p class="page-description">
            Kelola informasi pribadi dan identitas toko Anda di MEALORA.
        </p>
    </div>

    <div class="page-actions">
        @if(Route::has('merchant.profile.edit'))
            <a href="{{ route('merchant.profile.edit') }}" class="btn btn-primary">
                <icon name="pencil" />
                Ubah Profil
            </a>
        @endif
    </div>
</div>

{{-- IDENTITAS PEMILIK --}}
<div class="merchant-card profile-hero">
    <div class="profile-avatar">
        <span>
            {{ strtoupper(substr($ownerName, 0, 1)) }}
        </span>
    </div>

    <div class="profile-identity">
        <h2>{{ $ownerName }}</h2>
        <p>{{ $ownerEmail }}</p>

        <div class="profile-role">
            <icon name="store" />
            Mitra Merchant MEALORA
        </div>
    </div>

    <div class="profile-identity-status">
        <x-mealora.merchant.status-badge
            :status="$storeStatus"
            type="verification"
        />
        <span>ID {{ $merchantId }}</span>
    </div>
</div>

{{-- INFORMASI TOKO --}}
<div class="merchant-card store-profile-card">
    <div class="store-profile-image">
        @if($storeLogo)
            <img src="{{ $storeLogo }}" alt="Logo {{ $storeName }}">
        @else
            <div class="store-logo-placeholder">
                <icon name="store" size="2xl" />
                <span>MEALORA</span>
            </div>
        @endif
    </div>

    <div class="store-profile-information">
        <div class="store-title-row">
            <div>
                <span class="section-eyebrow">INFORMASI TOKO</span>
                <h2>{{ $storeName }}</h2>
            </div>

            <span class="store-open-status {{ $isOpen ? 'is-open' : 'is-closed' }}">
                <span class="status-dot"></span>
                {{ $isOpen ? 'Sedang Buka' : 'Sedang Tutup' }}
            </span>
        </div>

        <p class="store-description">
            {{ $storeDescription }}
        </p>

        <div class="store-meta">
            <span>
                <icon name="map-pin" />
                {{ $storeCity }}
            </span>

            <span>
                <icon name="clock" />
                {{ $operatingHours }}
            </span>
        </div>
    </div>
</div>

{{-- INFORMASI PEMILIK --}}
<div class="profile-section">
    <div class="section-heading">
        <div class="section-heading-icon">
            <icon name="user-round" />
        </div>

        <div>
            <h2>Informasi Pemilik</h2>
            <p>Informasi akun yang terdaftar di MEALORA.</p>
        </div>
    </div>

    <div class="merchant-card information-card">

        <div class="information-row">
            <div class="information-icon">
                <icon name="user-round" />
            </div>

            <div class="information-content">
                <span>Nama Lengkap</span>
                <strong>{{ $ownerName }}</strong>
            </div>
        </div>

        <div class="information-row">
            <div class="information-icon">
                <icon name="phone" />
            </div>

            <div class="information-content">
                <span>Nomor Telepon</span>
                <strong>{{ $ownerPhone }}</strong>
            </div>
        </div>

        <div class="information-row">
            <div class="information-icon">
                <icon name="mail" />
            </div>

            <div class="information-content">
                <span>Email</span>
                <strong>{{ $ownerEmail }}</strong>
            </div>
        </div>

    </div>
</div>

{{-- INFORMASI TOKO --}}
<div class="profile-section">
    <div class="section-heading">
        <div class="section-heading-icon">
            <icon name="store" />
        </div>

        <div>
            <h2>Informasi Toko</h2>
            <p>Identitas dan informasi operasional toko Anda.</p>
        </div>
    </div>

    <div class="merchant-card information-card">

        <div class="information-row">
            <div class="information-icon">
                <icon name="store" />
            </div>

            <div class="information-content">
                <span>Nama Toko</span>
                <strong>{{ $storeName }}</strong>
            </div>
        </div>

        <div class="information-row">
            <div class="information-icon">
                <icon name="phone" />
            </div>

            <div class="information-content">
                <span>Nomor Telepon Toko</span>
                <strong>{{ $storePhone }}</strong>
            </div>
        </div>

        <div class="information-row">
            <div class="information-icon">
                <icon name="map-pin" />
            </div>

            <div class="information-content">
                <span>Alamat Toko</span>
                <strong>{{ $storeAddress }}</strong>
            </div>
        </div>

        <div class="information-row">
            <div class="information-icon">
                <icon name="map" />
            </div>

            <div class="information-content">
                <span>Kota</span>
                <strong>{{ $storeCity }}</strong>
            </div>
        </div>

        <div class="information-row">
            <div class="information-icon">
                <icon name="clock" />
            </div>

            <div class="information-content">
                <span>Jam Operasional</span>
                <strong>{{ $operatingHours }}</strong>
            </div>
        </div>

        <div class="information-row">
            <div class="information-icon">
                <icon name="calendar-days" />
            </div>

            <div class="information-content">
                <span>Tanggal Bergabung</span>
                <strong>
                    {{ $merchant?->created_at
                        ? $merchant->created_at->translatedFormat('d F Y')
                        : 'Belum tersedia' }}
                </strong>
            </div>
        </div>

        <div class="information-row">
            <div class="information-icon">
                <icon name="badge-check" />
            </div>

            <div class="information-content">
                <span>ID Merchant</span>
                <strong>{{ $merchantId }}</strong>
            </div>
        </div>

        <div class="information-row">
            <div class="information-icon">
                <icon name="shield-check" />
            </div>

            <div class="information-content">
                <span>Status Verifikasi</span>
                <strong>{{ $statusLabel }}</strong>
            </div>
        </div>

    </div>
</div>

{{-- AKSI PROFIL --}}
<div class="profile-bottom-actions">
    <div>
        <h3>Ingin memperbarui informasi?</h3>
        <p>Pastikan informasi pemilik dan toko selalu sesuai.</p>
    </div>

    @if(Route::has('merchant.profile.edit'))
        <a href="{{ route('merchant.profile.edit') }}" class="btn btn-primary">
            <icon name="pencil" />
            Ubah Profil
        </a>
    @else
        <span class="text-muted">
            Halaman edit profil akan dihubungkan pada tahap integrasi routes.
        </span>
    @endif
</div>

@endsection

@push('styles')
<style>
    .profile-hero {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 27px;
        margin-bottom: 22px;
        color: white;
        background: linear-gradient(120deg, #173B68, #398FE0);
        border: none;
        overflow: hidden;
        position: relative;
    }

    .profile-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: 7%;
        top: -135px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        pointer-events: none;
    }

    .profile-avatar {
        width: 86px;
        height: 86px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid rgba(255,255,255,.9);
        border-radius: 50%;
        background: #B9DCFF;
        color: #173B68;
        font-size: 32px;
        font-weight: 800;
    }

    .profile-identity {
        min-width: 0;
        flex: 1;
    }

    .profile-identity h2 {
        margin: 0 0 6px;
        font-size: 22px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .profile-identity > p {
        margin: 0 0 12px;
        color: #EAF4FF;
        font-size: 13px;
    }

    .profile-role {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 20px;
        background: rgba(255,255,255,.16);
        color: white;
        font-size: 11px;
        font-weight: 700;
    }

    .profile-identity-status {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 9px;
        position: relative;
        z-index: 1;
    }

    .profile-identity-status > span {
        color: #D9EBFC;
        font-size: 11px;
    }

    .store-profile-card {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 20px;
        margin-bottom: 28px;
    }

    .store-profile-image {
        width: 145px;
        height: 125px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 15px;
        background: var(--primary-light);
    }

    .store-profile-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .store-logo-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: var(--primary-dark);
        background: linear-gradient(135deg, #EAF4FF, #D5E9FC);
        font-size: 11px;
        font-weight: 800;
    }

    .store-profile-information {
        flex: 1;
        min-width: 0;
    }

    .store-title-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 12px;
    }

    .section-eyebrow {
        display: block;
        margin-bottom: 7px;
        color: var(--primary);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .store-title-row h2 {
        color: var(--navy);
        font-size: 19px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .store-open-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .store-open-status.is-open {
        color: #16834D;
        background: #E4F7ED;
    }

    .store-open-status.is-closed {
        color: #A36B18;
        background: #FFF3DF;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .store-description {
        margin-bottom: 13px;
        color: var(--text-secondary);
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .store-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .store-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--text-muted);
        font-size: 11px;
    }

    .profile-section {
        margin-bottom: 26px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 13px;
    }

    .section-heading-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: var(--primary-dark);
        background: var(--primary-light);
    }

    .section-heading h2 {
        margin: 0 0 4px;
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
    }

    .section-heading p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
    }

    .information-card {
        padding: 5px 20px;
    }

    .information-row {
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 76px;
        border-bottom: 1px solid var(--border);
    }

    .information-row:last-child {
        border-bottom: none;
    }

    .information-icon {
        width: 41px;
        height: 41px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: var(--primary-dark);
        background: var(--primary-light);
    }

    .information-content {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }

    .information-content span {
        color: var(--text-muted);
        font-size: 11px;
    }

    .information-content strong {
        color: var(--text-primary);
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
        line-height: 1.5;
    }

    .profile-bottom-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 22px;
        margin: 28px 0 10px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: var(--surface);
    }

    .profile-bottom-actions h3 {
        margin: 0 0 6px;
        color: var(--navy);
        font-size: 14px;
        font-weight: 800;
    }

    .profile-bottom-actions p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
    }

    .profile-bottom-actions .btn {
        flex-shrink: 0;
    }

    @media (max-width: 800px) {
        .profile-hero {
            flex-wrap: wrap;
        }

        .profile-identity-status {
            width: 100%;
            align-items: flex-start;
        }

        .store-profile-card {
            align-items: flex-start;
        }

        .store-title-row {
            flex-direction: column;
        }
    }

    @media (max-width: 600px) {
        .profile-hero {
            padding: 20px;
            gap: 15px;
        }

        .profile-avatar {
            width: 65px;
            height: 65px;
            font-size: 25px;
        }

        .profile-identity h2 {
            font-size: 17px;
        }

        .store-profile-card {
            flex-direction: column;
        }

        .store-profile-image {
            width: 100%;
            height: 160px;
        }

        .information-card {
            padding: 5px 13px;
        }

        .information-row {
            gap: 11px;
        }

        .profile-bottom-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .profile-bottom-actions .btn {
            justify-content: center;
        }
    }
</style>
@endpush
