
@extends('mealora.admin.layouts.app')

@section('title', 'Data Driver')
@section('page-title', 'Manajemen Driver')

@section('content')

<style>
    .driver-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 23px;
        color: white;
        background: linear-gradient(115deg, #102d66, #1769c7 60%, #54c7ff);
        box-shadow: 0 15px 35px rgba(31,100,190,.22);
        margin-bottom: 24px;
    }

    .driver-hero h1 {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .driver-hero p {
        font-size: 11px;
        color: #d9edff;
        line-height: 1.8;
        max-width: 500px;
    }

    .driver-orb {
        position: absolute;
        border: 25px solid rgba(255,255,255,.12);
        border-radius: 50%;
        animation: driverFloat 7s ease-in-out infinite;
    }

    .driver-orb.one {
        width: 190px;
        height: 190px;
        right: 8%;
        top: -95px;
    }

    .driver-orb.two {
        width: 125px;
        height: 125px;
        right: 25%;
        bottom: -90px;
        animation-delay: -3s;
    }

    @keyframes driverFloat {
        0%, 100% {
            transform: translateY(0) rotate(0);
        }

        50% {
            transform: translateY(-16px) rotate(12deg);
        }
    }

    .driver-stat {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        border: 1px solid #eaf0f9;
        border-radius: 18px;
        padding: 19px;
        box-shadow: 0 10px 25px rgba(35,90,160,.07);
        transition: .3s;
    }

    .driver-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(35,90,160,.13);
    }

    .driver-stat-label {
        font-size: 10px;
        font-weight: 700;
        color: #8295b1;
    }

    .driver-stat-number {
        font-size: 27px;
        font-weight: 800;
        color: #193c70;
        margin-top: 8px;
    }

    .driver-stat-icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 15px;
        background: linear-gradient(145deg, #eaf4ff, #d5eaff);
        color: #287ee8;
        font-size: 18px;
    }

    .driver-avatar {
        width: 38px;
        height: 38px;
        border-radius: 13px;
        display: grid;
        place-items: center;
        overflow: hidden;
        color: #287ee8;
        background: linear-gradient(145deg, #eaf4ff, #d5eaff);
        font-weight: 800;
        flex-shrink: 0;
    }

    .driver-name {
        color: #244c80;
        font-size: 11px;
        font-weight: 800;
    }

    .driver-sub {
        color: #8b9bb3;
        font-size: 9px;
        margin-top: 4px;
    }

    .driver-actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .driver-actions .btn {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .driver-actions form {
        margin: 0;
    }

    .driver-filter {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .driver-filter .form-control {
        flex: 1;
        min-width: 150px;
    }

    .driver-empty {
        padding: 40px 15px;
        text-align: center;
        color: #8b9bb3;
    }

    .driver-empty i {
        font-size: 35px;
        color: #9dc9f7;
        margin-bottom: 12px;
    }

    .driver-pagination {
        margin-top: 20px;
    }

    @media(max-width: 600px) {
        .driver-hero {
            padding: 23px;
        }

        .driver-hero h1 {
            font-size: 21px;
        }

        .driver-stat-number {
            font-size: 23px;
        }
    }
</style>

{{-- HERO SECTION --}}
<div class="driver-hero">

    <div style="position:relative;z-index:2">

        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:12px">
            MEALORA DELIVERY MANAGEMENT
        </div>

        <h1>Driver Management Center 🛵</h1>

        <p>
            Pantau seluruh mitra pengemudi MEALORA, kelola informasi kendaraan,
            periksa status verifikasi, dan pantau ketersediaan driver.
        </p>

    </div>

    <div class="driver-orb one"></div>
    <div class="driver-orb two"></div>

</div>


{{-- STATISTIK DRIVER --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:15px;margin-bottom:23px">

    {{-- TOTAL DRIVER --}}
    <div class="driver-stat">
        <div>
            <div class="driver-stat-label">TOTAL DRIVER</div>
            <div class="driver-stat-number">
                {{ number_format($totalDrivers) }}
            </div>
        </div>

        <div class="driver-stat-icon">
            <i class="fa-solid fa-motorcycle"></i>
        </div>
    </div>


    {{-- DRIVER AKTIF --}}
    <div class="driver-stat">
        <div>
            <div class="driver-stat-label">DRIVER AKTIF</div>
            <div class="driver-stat-number">
                {{ number_format($activeDrivers) }}
            </div>
        </div>

        <div class="driver-stat-icon" style="background:#e5f8f0;color:#20b486">
            <i class="fa-solid fa-circle-check"></i>
        </div>
    </div>


    {{-- PENDING --}}
    <div class="driver-stat">
        <div>
            <div class="driver-stat-label">MENUNGGU VERIFIKASI</div>
            <div class="driver-stat-number">
                {{ number_format($pendingDrivers) }}
            </div>
        </div>

        <div class="driver-stat-icon" style="background:#fff4df;color:#d59a35">
            <i class="fa-solid fa-clock"></i>
        </div>
    </div>


    {{-- DRIVER TERSEDIA --}}
    <div class="driver-stat">
        <div>
            <div class="driver-stat-label">SEDANG TERSEDIA</div>
            <div class="driver-stat-number">
                {{ number_format($availableDrivers) }}
            </div>
        </div>

        <div class="driver-stat-icon" style="background:#eeeaff;color:#9272dc">
            <i class="fa-solid fa-location-dot"></i>
        </div>
    </div>

</div>


{{-- DAFTAR DRIVER --}}
<div class="panel">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:19px">

        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Daftar Driver MEALORA
            </div>

            <div style="font-size:10px;color:#8b9bb3">
                Data pengemudi yang terdaftar pada platform.
            </div>
        </div>

    </div>


    {{-- SEARCH DAN FILTER --}}
    <form action="{{ route('admin.drivers.index') }}"
          method="GET"
          class="driver-filter">

        <input
            type="text"
            name="search"
            class="form-control"
            value="{{ request('search') }}"
            placeholder="Cari nama, email, telepon, atau kendaraan..."
        >


        {{-- FILTER STATUS --}}
        <select name="status" class="form-control">

            <option value="">Semua Status</option>

            <option value="pending"
                @selected(request('status') === 'pending')>
                Pending
            </option>

            <option value="active"
                @selected(request('status') === 'active')>
                Active
            </option>

            <option value="rejected"
                @selected(request('status') === 'rejected')>
                Rejected
            </option>

        </select>


        {{-- FILTER KETERSEDIAAN --}}
        <select name="availability" class="form-control">

            <option value="">Semua Ketersediaan</option>

            <option value="available"
                @selected(request('availability') === 'available')>
                Tersedia
            </option>

            <option value="unavailable"
                @selected(request('availability') === 'unavailable')>
                Tidak Tersedia
            </option>

        </select>


        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-filter"></i>
            Filter
        </button>


        <a href="{{ route('admin.drivers.index') }}"
           class="btn btn-secondary">
            <i class="fa-solid fa-rotate-left"></i>
            Reset
        </a>

    </form>


    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div style="padding:12px 15px;background:#e5f8f0;color:#16845f;border-radius:10px;margin-bottom:15px;font-size:12px">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif


    {{-- PESAN ERROR --}}
    @if($errors->any())
        <div style="padding:12px 15px;background:#fff0f0;color:#c0392b;border-radius:10px;margin-bottom:15px;font-size:12px">
            <strong>Terjadi kesalahan:</strong>

            <ul style="margin:8px 0 0 18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- TABEL DRIVER --}}
    <div class="table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Driver</th>
                    <th>Telepon</th>
                    <th>Kendaraan</th>
                    <th>Nomor Kendaraan</th>
                    <th>Verifikasi</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>


            <tbody>

                @forelse($drivers as $driver)

                    <tr>

                        {{-- IDENTITAS DRIVER --}}
                        <td>

                            <div style="display:flex;align-items:center;gap:10px">

                                <div class="driver-avatar">

                                    @if($driver->photo)

                                        <img
                                            src="{{ asset('storage/'.$driver->photo) }}"
                                            alt="Foto driver"
                                            style="width:100%;height:100%;object-fit:cover"
                                        >

                                    @else

                                        {{ strtoupper(substr($driver->user->name ?? 'D', 0, 1)) }}

                                    @endif

                                </div>


                                <div>

                                    <div class="driver-name">
                                        {{ $driver->user->name ?? 'Pengguna tidak ditemukan' }}
                                    </div>

                                    <div class="driver-sub">
                                        {{ $driver->user->email ?? '-' }}
                                    </div>

                                </div>

                            </div>

                        </td>


                        {{-- TELEPON --}}
                        <td>
                            {{ $driver->phone ?: '-' }}
                        </td>


                        {{-- JENIS KENDARAAN --}}
                        <td>
                            {{ $driver->vehicle_type ?: '-' }}
                        </td>


                        {{-- NOMOR KENDARAAN --}}
                        <td>
                            <strong>
                                {{ $driver->vehicle_number ?: '-' }}
                            </strong>
                        </td>


                        {{-- STATUS VERIFIKASI --}}
                        <td>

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

                        </td>


                        {{-- KETERSEDIAAN --}}
                        <td>

                            @if($driver->is_available)

                                <span class="status status-active">
                                    Tersedia
                                </span>

                            @else

                                <span class="status status-default">
                                    Tidak Tersedia
                                </span>

                            @endif

                        </td>


                        {{-- TOMBOL AKSI --}}
                        <td>

                            <div class="driver-actions">

                                {{-- DETAIL --}}
                                <a
                                    href="{{ route('admin.drivers.show', $driver->id) }}"
                                    class="btn btn-secondary"
                                    title="Detail"
                                >
                                    <i class="fa-solid fa-eye"></i>
                                </a>


                                {{-- EDIT --}}
                                <a
                                    href="{{ route('admin.drivers.edit', $driver->id) }}"
                                    class="btn btn-primary"
                                    title="Edit"
                                >
                                    <i class="fa-solid fa-pen"></i>
                                </a>


                                {{-- HAPUS --}}
                                <form
                                    action="{{ route('admin.drivers.destroy', $driver->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus profil driver ini?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-secondary"
                                        title="Hapus"
                                        style="color:#dc3545"
                                    >
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>


                @empty

                    {{-- JIKA DATA KOSONG --}}
                    <tr>

                        <td colspan="7">

                            <div class="driver-empty">

                                <i class="fa-solid fa-motorcycle"></i>

                                <div style="font-weight:800;color:#52749c">
                                    Belum Ada Data Driver
                                </div>

                                <p style="font-size:10px;margin-top:6px">
                                    Data driver akan muncul ketika pengguna
                                    mendaftar sebagai driver.
                                </p>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- PAGINATION --}}
    <div class="driver-pagination">
        {{ $drivers->links() }}
    </div>

</div>

@endsection
