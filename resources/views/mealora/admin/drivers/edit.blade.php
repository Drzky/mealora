
@extends('mealora.admin.layouts.app')

@section('title', 'Edit Driver')
@section('page-title', 'Edit Data Driver')

@section('content')

<style>
    .driver-edit-hero {
        position: relative;
        overflow: hidden;
        padding: 27px;
        border-radius: 21px;
        color: white;
        background: linear-gradient(115deg,#102d66,#1769c7 65%,#54c7ff);
        margin-bottom: 23px;
        box-shadow: 0 14px 30px rgba(31,100,190,.2);
    }

    .driver-edit-hero h1 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .driver-edit-hero p {
        font-size: 10px;
        color: #d9edff;
        line-height: 1.8;
    }

    .driver-edit-orb {
        position: absolute;
        right: 9%;
        top: -65px;
        width: 160px;
        height: 160px;
        border: 25px solid rgba(255,255,255,.11);
        border-radius: 50%;
        animation: driverEditFloat 6s ease-in-out infinite;
    }

    @keyframes driverEditFloat {
        0%,100% {
            transform: translateY(0) rotate(0);
        }

        50% {
            transform: translateY(-15px) rotate(10deg);
        }
    }

    .driver-edit-form {
        max-width: 850px;
    }

    .driver-edit-form .form-group {
        margin-bottom: 20px;
    }

    .driver-edit-form .form-group label {
        display: block;
        font-size: 11px;
        color: #34577f;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .driver-edit-form .form-control {
        padding: 13px;
        border-radius: 12px;
        background: #f9fbff;
    }

    .driver-field-hint {
        display: block;
        color: #92a2b9;
        font-size: 9px;
        margin-top: 7px;
    }

    .driver-edit-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 15px;
    }

    .driver-edit-preview {
        padding: 17px;
        border: 1px solid #e5effb;
        border-radius: 15px;
        background: linear-gradient(120deg,#f5faff,#eaf4ff);
        margin-top: 20px;
    }

    .driver-edit-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
    }

    @media(max-width:600px) {
        .driver-edit-grid {
            grid-template-columns: 1fr;
        }

        .driver-edit-hero {
            padding: 22px;
        }
    }
</style>


{{-- HERO --}}
<div class="driver-edit-hero">

    <div class="driver-edit-orb"></div>

    <div style="position:relative;z-index:2">

        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:10px">
            MEALORA DRIVER MANAGEMENT
        </div>

        <h1>Edit Driver Profile 🛵</h1>

        <p>
            Perbarui informasi akun, kendaraan, kontak, status verifikasi,
            dan ketersediaan driver MEALORA.
        </p>

    </div>

</div>


{{-- FORM PANEL --}}
<div class="panel driver-edit-form">

    <div style="margin-bottom:23px">

        <div class="panel-title" style="margin-bottom:6px">
            Formulir Data Driver
        </div>

        <p style="font-size:10px;color:#8b9bb3">
            Perubahan akan disimpan ke database driver MEALORA.
        </p>

    </div>


    {{-- ERROR VALIDASI --}}
    @if($errors->any())

        <div style="padding:14px 16px;background:#fff0f0;color:#c0392b;border-radius:12px;margin-bottom:20px;font-size:11px">

            <strong>
                <i class="fa-solid fa-circle-exclamation"></i>
                Periksa kembali data yang dimasukkan.
            </strong>

            <ul style="margin:8px 0 0 18px">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    {{-- INFORMASI AKUN --}}
    <div style="display:flex;align-items:center;gap:12px;padding:14px;background:#f5f9ff;border-radius:14px;margin-bottom:22px">

        <div style="width:45px;height:45px;border-radius:14px;background:linear-gradient(135deg,#287ee8,#57c5ff);color:white;display:grid;place-items:center;font-size:18px;font-weight:800">

            {{ strtoupper(substr($driver->user->name ?? 'D',0,1)) }}

        </div>

        <div>

            <div style="font-size:12px;font-weight:800;color:#234a7e">
                {{ $driver->user->name ?? 'Driver MEALORA' }}
            </div>

            <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                {{ $driver->user->email ?? '-' }}
            </div>

        </div>

    </div>


    {{-- FORM UPDATE --}}
    <form action="{{ route('admin.drivers.update',$driver->id) }}"
          method="POST">

        @csrf
        @method('PUT')


        <div class="driver-edit-grid">


            {{-- NAMA --}}
            <div class="form-group">

                <label for="name">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name',$driver->user->name ?? '') }}"
                    maxlength="255"
                    placeholder="Masukkan nama driver"
                >

                @error('name')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>


            {{-- EMAIL --}}
            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email',$driver->user->email ?? '') }}"
                    maxlength="255"
                    placeholder="Masukkan email driver"
                >

                @error('email')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>


            {{-- TELEPON --}}
            <div class="form-group">

                <label for="phone">
                    Nomor Telepon <span style="color:#e76c83">*</span>
                </label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone',$driver->phone) }}"
                    maxlength="20"
                    required
                    placeholder="Contoh: 081234567890"
                >

                @error('phone')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>


            {{-- JENIS KENDARAAN --}}
            <div class="form-group">

                <label for="vehicle_type">
                    Jenis Kendaraan <span style="color:#e76c83">*</span>
                </label>

                <select
                    id="vehicle_type"
                    name="vehicle_type"
                    class="form-control"
                    required
                >

                    <option value="">Pilih kendaraan</option>

                    @php
                        $vehicleOptions = [
                            'Motor',
                            'Mobil',
                            'Sepeda',
                            'Lainnya'
                        ];

                        $selectedVehicle = old(
                            'vehicle_type',
                            $driver->vehicle_type
                        );
                    @endphp

                    @foreach($vehicleOptions as $vehicle)

                        <option
                            value="{{ $vehicle }}"
                            @selected($selectedVehicle === $vehicle)
                        >
                            {{ $vehicle }}
                        </option>

                    @endforeach

                    @if($selectedVehicle && !in_array($selectedVehicle,$vehicleOptions))
                        <option value="{{ $selectedVehicle }}" selected>
                            {{ $selectedVehicle }}
                        </option>
                    @endif

                </select>

                @error('vehicle_type')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>


            {{-- NOMOR KENDARAAN --}}
            <div class="form-group">

                <label for="vehicle_number">
                    Nomor Kendaraan <span style="color:#e76c83">*</span>
                </label>

                <input
                    type="text"
                    id="vehicle_number"
                    name="vehicle_number"
                    class="form-control"
                    value="{{ old('vehicle_number',$driver->vehicle_number) }}"
                    maxlength="20"
                    required
                    placeholder="Contoh: B 1234 ABC"
                >

                @error('vehicle_number')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>


            {{-- STATUS --}}
            <div class="form-group">

                <label for="status">
                    Status Verifikasi
                </label>

                <select id="status" name="status" class="form-control" required>

                    <option value="pending"
                        @selected(old('status',$driver->status)==='pending')>
                        Pending
                    </option>

                    <option value="active"
                        @selected(old('status',$driver->status)==='active')>
                        Active
                    </option>

                    <option value="rejected"
                        @selected(old('status',$driver->status)==='rejected')>
                        Rejected
                    </option>

                </select>

                @error('status')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

        </div>


        {{-- KETERSEDIAAN --}}
        <div class="form-group">

            <label for="is_available">
                Ketersediaan Driver
            </label>

            <select
                id="is_available"
                name="is_available"
                class="form-control"
                required
            >

                <option value="1"
                    @selected((string)old('is_available',(int)$driver->is_available)==='1')>
                    Tersedia
                </option>

                <option value="0"
                    @selected((string)old('is_available',(int)$driver->is_available)==='0')>
                    Tidak Tersedia
                </option>

            </select>

            <span class="driver-field-hint">
                Ketersediaan menunjukkan apakah driver dapat menerima pesanan.
            </span>

            @error('is_available')
                <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                    {{ $message }}
                </span>
            @enderror

        </div>


        {{-- PREVIEW AKUN --}}
        <div class="driver-edit-preview">

            <div style="font-size:9px;font-weight:800;letter-spacing:1px;color:#8a9fbb;margin-bottom:10px">
                DRIVER ACCOUNT
            </div>

            <div style="display:flex;align-items:center;gap:12px">

                <div style="width:43px;height:43px;border-radius:13px;background:linear-gradient(135deg,#287ee8,#57c5ff);color:white;display:grid;place-items:center">
                    <i class="fa-solid fa-motorcycle"></i>
                </div>

                <div>

                    <div style="font-size:12px;font-weight:800;color:#234a7e">
                        {{ $driver->user->name ?? 'Driver MEALORA' }}
                    </div>

                    <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                        ID Driver: #{{ $driver->id }}
                    </div>

                </div>

            </div>

        </div>


        {{-- ACTION BUTTON --}}
        <div class="driver-edit-actions">

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.drivers.show',$driver->id) }}"
               class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
