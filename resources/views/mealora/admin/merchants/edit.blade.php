
@extends('mealora.admin.layouts.app')

@section('title', 'Edit Mitra')
@section('page-title', 'Edit Data Mitra')

@section('content')

<style>
    .merchant-edit-hero {
        position:relative;
        overflow:hidden;
        padding:27px;
        border-radius:21px;
        color:white;
        background:linear-gradient(115deg,#102d66,#1769c7 65%,#54c7ff);
        margin-bottom:23px;
        box-shadow:0 14px 30px rgba(31,100,190,.2);
    }

    .merchant-edit-hero h1 {
        font-size:23px;
        font-weight:800;
        margin-bottom:8px;
    }

    .merchant-edit-hero p {
        font-size:10px;
        color:#d9edff;
        line-height:1.8;
    }

    .merchant-edit-orb {
        position:absolute;
        right:9%;
        top:-65px;
        width:160px;
        height:160px;
        border:25px solid rgba(255,255,255,.11);
        border-radius:50%;
        animation:merchantEditFloat 6s ease-in-out infinite;
    }

    @keyframes merchantEditFloat {
        0%,100% { transform:translateY(0) rotate(0); }
        50% { transform:translateY(-15px) rotate(10deg); }
    }

    .merchant-edit-form {
        max-width:900px;
    }

    .merchant-edit-form .form-group {
        margin-bottom:19px;
    }

    .merchant-edit-form .form-group label {
        display:block;
        font-size:11px;
        color:#34577f;
        font-weight:800;
        margin-bottom:9px;
    }

    .merchant-edit-form .form-control {
        padding:13px;
        border-radius:12px;
        background:#f9fbff;
    }

    .merchant-edit-form textarea {
        resize:vertical;
        min-height:110px;
        line-height:1.7;
    }

    .merchant-edit-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:15px;
    }

    .merchant-field-hint {
        display:block;
        color:#92a2b9;
        font-size:9px;
        margin-top:7px;
    }

    .merchant-edit-preview {
        padding:17px;
        border:1px solid #e5effb;
        border-radius:15px;
        background:linear-gradient(120deg,#f5faff,#eaf4ff);
        margin-top:20px;
    }

    .merchant-edit-actions {
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        margin-top:25px;
    }

    @media(max-width:600px) {
        .merchant-edit-grid {
            grid-template-columns:1fr;
        }

        .merchant-edit-hero {
            padding:22px;
        }
    }
</style>

<div class="merchant-edit-hero">

    <div class="merchant-edit-orb"></div>

    <div style="position:relative;z-index:2">

        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:10px">
            MEALORA PARTNER MANAGEMENT
        </div>

        <h1>Edit Merchant Profile ✨</h1>

        <p>
            Perbarui informasi toko, kontak, lokasi, jam operasional,
            dan status mitra MEALORA.
        </p>

    </div>

</div>

<div class="panel merchant-edit-form">

    <div style="margin-bottom:23px">
        <div class="panel-title" style="margin-bottom:6px">
            Formulir Edit Mitra
        </div>

        <p style="font-size:10px;color:#8b9bb3">
            Periksa informasi toko sebelum menyimpan perubahan.
        </p>
    </div>

    <div style="display:flex;align-items:center;gap:12px;padding:14px;background:#f5f9ff;border-radius:14px;margin-bottom:22px">

        <div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,#287ee8,#57c5ff);color:white;display:grid;place-items:center;font-size:18px">
            <i class="fa-solid fa-store"></i>
        </div>

        <div>
            <div style="font-size:12px;font-weight:800;color:#234a7e">
                {{ $merchant->store_name }}
            </div>

            <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                Pemilik: {{ $merchant->user->name ?? '-' }}
            </div>
        </div>

    </div>

    <form action="{{ route('admin.merchants.update',$merchant->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div style="font-size:11px;font-weight:800;color:#2876c8;margin-bottom:15px">
            <i class="fa-solid fa-store"></i>
            INFORMASI TOKO
        </div>

        <div class="merchant-edit-grid">

            <div class="form-group">

                <label for="store_name">
                    Nama Toko <span style="color:#e76c83">*</span>
                </label>

                <input
                    type="text"
                    id="store_name"
                    name="store_name"
                    class="form-control"
                    value="{{ old('store_name',$merchant->store_name) }}"
                    maxlength="255"
                    required
                >

                @error('store_name')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="phone">
                    Nomor Telepon Toko
                </label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone',$merchant->phone) }}"
                    maxlength="255"
                    placeholder="Nomor telepon toko"
                >

                @error('phone')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

        </div>

        <div class="form-group">

            <label for="description">
                Deskripsi Toko
            </label>

            <textarea
                id="description"
                name="description"
                class="form-control"
                maxlength="2000"
                placeholder="Tuliskan informasi mengenai toko..."
            >{{ old('description',$merchant->description) }}</textarea>

            @error('description')
                <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                    {{ $message }}
                </span>
            @enderror

        </div>

        <div style="font-size:11px;font-weight:800;color:#2876c8;margin:25px 0 15px">
            <i class="fa-solid fa-location-dot"></i>
            INFORMASI LOKASI
        </div>

        <div class="form-group">

            <label for="address">
                Alamat Toko
            </label>

            <textarea
                id="address"
                name="address"
                class="form-control"
                placeholder="Masukkan alamat lengkap toko..."
            >{{ old('address',$merchant->address) }}</textarea>

            @error('address')
                <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                    {{ $message }}
                </span>
            @enderror

        </div>

        <div class="merchant-edit-grid">

            <div class="form-group">

                <label for="city">
                    Kota
                </label>

                <input
                    type="text"
                    id="city"
                    name="city"
                    class="form-control"
                    value="{{ old('city',$merchant->city) }}"
                    placeholder="Contoh: Bandung"
                >

                @error('city')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="latitude">
                    Latitude
                </label>

                <input
                    type="number"
                    step="any"
                    id="latitude"
                    name="latitude"
                    class="form-control"
                    value="{{ old('latitude',$merchant->latitude) }}"
                    placeholder="-6.9000000"
                >

                @error('latitude')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="longitude">
                    Longitude
                </label>

                <input
                    type="number"
                    step="any"
                    id="longitude"
                    name="longitude"
                    class="form-control"
                    value="{{ old('longitude',$merchant->longitude) }}"
                    placeholder="107.6000000"
                >

                @error('longitude')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

        </div>

        <div style="font-size:11px;font-weight:800;color:#2876c8;margin:25px 0 15px">
            <i class="fa-solid fa-clock"></i>
            JAM OPERASIONAL
        </div>

        <div class="merchant-edit-grid">

            <div class="form-group">

                <label for="opening_time">
                    Jam Buka
                </label>

                <input
                    type="time"
                    id="opening_time"
                    name="opening_time"
                    class="form-control"
                    value="{{ old('opening_time',$merchant->opening_time ? \Illuminate\Support\Str::substr($merchant->opening_time,0,5) : '') }}"
                >

                @error('opening_time')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="closing_time">
                    Jam Tutup
                </label>

                <input
                    type="time"
                    id="closing_time"
                    name="closing_time"
                    class="form-control"
                    value="{{ old('closing_time',$merchant->closing_time ? \Illuminate\Support\Str::substr($merchant->closing_time,0,5) : '') }}"
                >

                @error('closing_time')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

        </div>

        <div style="font-size:11px;font-weight:800;color:#2876c8;margin:25px 0 15px">
            <i class="fa-solid fa-shield-halved"></i>
            STATUS MITRA
        </div>

        <div class="merchant-edit-grid">

            <div class="form-group">

                <label for="status">
                    Status Verifikasi
                </label>

                <select id="status" name="status" class="form-control" required>

                    <option value="pending" @selected(old('status',$merchant->status)==='pending')>
                        Menunggu Verifikasi
                    </option>

                    <option value="active" @selected(old('status',$merchant->status)==='active')>
                        Aktif / Disetujui
                    </option>

                    <option value="rejected" @selected(old('status',$merchant->status)==='rejected')>
                        Ditolak
                    </option>

                </select>

                @error('status')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="is_open">
                    Status Operasional Toko
                </label>

                <select id="is_open" name="is_open" class="form-control" required>

                    <option value="1" @selected((string)old('is_open',$merchant->is_open)==='1')>
                        Buka
                    </option>

                    <option value="0" @selected((string)old('is_open',$merchant->is_open)==='0')>
                        Tutup
                    </option>

                </select>

                @error('is_open')
                    <span style="display:block;color:#dc536c;font-size:10px;margin-top:7px">
                        {{ $message }}
                    </span>
                @enderror

            </div>

        </div>

        <div class="merchant-edit-preview">

            <div style="font-size:9px;font-weight:800;letter-spacing:1px;color:#8a9fbb;margin-bottom:10px">
                MERCHANT ACCOUNT
            </div>

            <div style="display:flex;align-items:center;gap:12px">

                <div style="width:43px;height:43px;border-radius:13px;background:linear-gradient(135deg,#287ee8,#57c5ff);color:white;display:grid;place-items:center">
                    <i class="fa-solid fa-store"></i>
                </div>

                <div>
                    <div style="font-size:12px;font-weight:800;color:#234a7e">
                        {{ $merchant->store_name }}
                    </div>

                    <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                        ID Mitra: #{{ $merchant->id }}
                    </div>
                </div>

            </div>

        </div>

        <div class="merchant-edit-actions">

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.merchants.show',$merchant->id) }}"
               class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
