
@extends('mealora.admin.layouts.app')

@section('title', 'Pengaturan MEALORA')
@section('page-title', 'Pengaturan Platform')

@section('content')

<div class="mealora-settings-page">

<style>
/* MEALORA — Sky Pop 3D Settings */
.mealora-settings-page{
    --sp-ink:#24466f;
    --sp-muted:#7f96b5;
    --sp-blue:#347fe5;
    --sp-cyan:#63c9e9;
    --sp-lav:#a99bea;
    --sp-line:#e4eefb;
    position:relative;
    isolation:isolate;
    color:var(--sp-ink);
    padding:2px 0 18px;
}
.mealora-settings-page *{box-sizing:border-box}
.mealora-settings-page .setting-hero{
    position:relative;isolation:isolate;overflow:hidden;
    padding:32px 34px;border-radius:26px;color:#fff;
    background:linear-gradient(118deg,#244f9b 0%,#398cda 54%,#72cce5 100%);
    box-shadow:0 18px 38px rgba(54,117,190,.20),inset 0 1px 0 rgba(255,255,255,.3);
    margin-bottom:24px;
}
.mealora-settings-page .setting-hero:before,
.mealora-settings-page .setting-hero:after{
    content:"";position:absolute;z-index:-1;border-radius:50%;pointer-events:none;
}
.mealora-settings-page .setting-hero:before{
    width:270px;height:270px;right:7%;top:-170px;
    background:linear-gradient(145deg,rgba(255,255,255,.24),rgba(255,255,255,.035));
    border:1px solid rgba(255,255,255,.28);box-shadow:inset -12px -15px 25px rgba(255,255,255,.08),0 20px 35px rgba(24,70,140,.12);
    animation:spBob 7s ease-in-out infinite;
}
.mealora-settings-page .setting-hero:after{
    width:115px;height:115px;right:31%;bottom:-75px;
    background:linear-gradient(145deg,rgba(213,244,255,.36),rgba(255,255,255,.05));
    border:1px solid rgba(255,255,255,.25);animation:spBob 6s ease-in-out -2s infinite;
}
.mealora-settings-page .setting-hero h1{font-size:clamp(21px,2.4vw,27px);font-weight:850;letter-spacing:-.5px;margin:0 0 9px}
.mealora-settings-page .setting-hero p{font-size:11px;color:#e5f4ff;line-height:1.85;max-width:570px;margin:0}
.mealora-settings-page .setting-orb{position:absolute;border-radius:28px;pointer-events:none;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.18);box-shadow:inset 2px 2px 8px rgba(255,255,255,.14),0 12px 25px rgba(20,65,130,.12);animation:spTilt 8s ease-in-out infinite}
.mealora-settings-page .setting-orb.one{width:72px;height:72px;right:17%;top:34px;transform:rotate(18deg)}
.mealora-settings-page .setting-orb.two{width:42px;height:42px;right:8%;bottom:25px;border-radius:14px;animation-delay:-3s}
.mealora-settings-page .setting-layout{display:grid;grid-template-columns:225px minmax(0,1fr);gap:19px;align-items:start}
.mealora-settings-page .setting-menu{
    position:sticky;top:18px;padding:12px;border:1px solid rgba(220,234,250,.95);border-radius:20px;
    background:linear-gradient(145deg,rgba(255,255,255,.98),rgba(242,248,255,.96));
    box-shadow:0 12px 28px rgba(50,99,157,.08),inset 0 1px 0 #fff;
}
.mealora-settings-page .setting-menu:before{content:"PENGATURAN";display:block;padding:8px 11px 10px;color:#9aacc4;font-size:9px;font-weight:900;letter-spacing:1.5px}
.mealora-settings-page .setting-menu a{
    display:flex;align-items:center;gap:11px;padding:11px 12px;border-radius:12px;color:#7189a8;
    font-size:10px;font-weight:750;text-decoration:none;transition:transform .25s,background .25s,color .25s,box-shadow .25s;margin-bottom:4px
}
.mealora-settings-page .setting-menu a:hover,
.mealora-settings-page .setting-menu a.active{
    background:linear-gradient(110deg,#e7f2ff,#e8f4fb 65%,#f0edff);color:#347bd2;
    transform:translateX(3px);box-shadow:inset 0 1px 0 #fff,0 5px 12px rgba(72,133,204,.08)
}
.mealora-settings-page .setting-menu a i{width:18px;text-align:center;font-size:13px}
.mealora-settings-page .setting-section{
    scroll-margin-top:20px;margin-bottom:18px;padding:22px 23px;border-radius:21px;
    border:1px solid rgba(224,236,250,.95);
    background:linear-gradient(145deg,rgba(255,255,255,.99),rgba(248,251,255,.97));
    box-shadow:0 12px 28px rgba(52,101,157,.065),inset 0 1px 0 #fff;
    transition:transform .28s,box-shadow .28s;
}
.mealora-settings-page .setting-section:hover{box-shadow:0 16px 34px rgba(52,101,157,.10),inset 0 1px 0 #fff}
.mealora-settings-page .setting-heading{display:flex;align-items:center;gap:12px;margin-bottom:20px}
.mealora-settings-page .setting-heading-icon{
    width:43px;height:43px;border-radius:15px;display:grid;place-items:center;flex-shrink:0;color:#347fe0;
    background:linear-gradient(145deg,#f4f8ff,#dcecff 70%,#e7e4ff);
    box-shadow:5px 6px 12px rgba(63,117,183,.12),inset 1px 1px 0 #fff,inset -2px -2px 5px rgba(104,150,210,.08);
    font-size:16px;transform:translateY(0);transition:transform .25s
}
.mealora-settings-page .setting-section:hover .setting-heading-icon{transform:translateY(-2px) rotate(-4deg)}
.mealora-settings-page .setting-heading h3{color:#294f7c;font-size:13px;font-weight:850;margin:0 0 4px}
.mealora-settings-page .setting-heading p{color:#91a3bc;font-size:9px;margin:0}
.mealora-settings-page .setting-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px 15px}
.mealora-settings-page .setting-field{margin-bottom:16px}
.mealora-settings-page .setting-field label{display:block;color:#49698f;font-size:10px;font-weight:800;margin-bottom:8px}
.mealora-settings-page .setting-field .form-control{
    width:100%;min-height:42px;padding:11px 12px;border:1px solid #e2ebf7;border-radius:12px;
    color:#34577f;background:linear-gradient(145deg,#fff,#f7faff);font-size:11px;
    box-shadow:inset 0 1px 3px rgba(52,93,143,.035);transition:border-color .2s,box-shadow .2s,background .2s
}
.mealora-settings-page .setting-field .form-control:focus{
    outline:none;border-color:#8bbcf0;background:#fff;box-shadow:0 0 0 3px rgba(76,148,224,.12),0 5px 14px rgba(76,148,224,.07)
}
.mealora-settings-page .setting-field textarea.form-control{resize:vertical;min-height:76px}
.mealora-settings-page .setting-hint{color:#95a7bf;font-size:9px;display:block;margin-top:6px;line-height:1.6}
.mealora-settings-page .setting-toggle{
    display:flex;align-items:center;justify-content:space-between;gap:14px;padding:14px 15px;
    border:1px solid #e8eff9;border-radius:15px;margin-bottom:10px;
    background:linear-gradient(110deg,#fbfdff,#f4f9ff 65%,#faf9ff);
    box-shadow:inset 0 1px 0 #fff;transition:transform .22s,border-color .22s,box-shadow .22s
}
.mealora-settings-page .setting-toggle:hover{transform:translateY(-2px);border-color:#d4e6fa;box-shadow:0 8px 17px rgba(67,121,181,.07),inset 0 1px 0 #fff}
.mealora-settings-page .setting-toggle strong{color:#3b5f87;font-size:10px}
.mealora-settings-page .setting-toggle p{color:#91a3bc;font-size:9px;margin:5px 0 0;line-height:1.55}
.mealora-settings-page .setting-toggle input{width:19px;height:19px;accent-color:#438be0;cursor:pointer;flex-shrink:0}
.mealora-settings-page .setting-danger{background:linear-gradient(115deg,#fff7f7,#fff3f6);border:1px solid #f8dfe5;border-radius:15px;padding:16px;box-shadow:inset 0 1px 0 #fff}
.mealora-settings-page .setting-danger strong{color:#c65c70;font-size:11px}
.mealora-settings-page .setting-danger p{color:#a77f89;font-size:9px;line-height:1.7;margin:7px 0 0}
.mealora-settings-page .setting-save{
    position:sticky;bottom:12px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;
    background:rgba(255,255,255,.91);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
    padding:14px 17px;border:1px solid #e1ebf8;border-radius:17px;
    box-shadow:0 12px 30px rgba(40,91,151,.13),inset 0 1px 0 #fff;z-index:5
}
.mealora-settings-page .setting-save small{color:#8da1bb;font-size:9px}
.mealora-settings-page .setting-save .btn,
.mealora-settings-page .btn.btn-primary{
    border:0;border-radius:12px;padding:11px 17px;font-size:10px;font-weight:850;
    background:linear-gradient(105deg,#347fe5,#4ca9e5 65%,#67c6df);
    box-shadow:0 8px 17px rgba(55,131,213,.22),inset 0 1px 0 rgba(255,255,255,.3);
    transition:transform .22s,box-shadow .22s,filter .22s
}
.mealora-settings-page .setting-save .btn:hover,
.mealora-settings-page .btn.btn-primary:hover{transform:translateY(-2px);filter:saturate(1.08);box-shadow:0 12px 22px rgba(55,131,213,.28),inset 0 1px 0 rgba(255,255,255,.3)}
.mealora-settings-page .setting-logo-preview{
    width:78px;height:78px;border-radius:19px;border:1px dashed #b8d5f3;
    background:linear-gradient(145deg,#f8fbff,#e8f3ff);display:grid;place-items:center;color:#4388d8;
    font-size:23px;overflow:hidden;box-shadow:5px 7px 14px rgba(63,117,183,.09),inset 1px 1px 0 #fff
}
.mealora-settings-page .setting-logo-preview img{width:100%;height:100%;object-fit:contain}
.mealora-settings-page .alert{border-radius:14px;box-shadow:0 7px 18px rgba(50,90,140,.06)}
@keyframes spBob{0%,100%{transform:translate3d(0,0,0) rotate(0)}50%{transform:translate3d(0,-13px,0) rotate(8deg)}}
@keyframes spTilt{0%,100%{transform:translateY(0) rotate(18deg)}50%{transform:translateY(-9px) rotate(29deg)}}
@media(max-width:850px){
    .mealora-settings-page .setting-layout{grid-template-columns:1fr}
    .mealora-settings-page .setting-menu{position:static;display:flex;flex-wrap:wrap;gap:4px}
    .mealora-settings-page .setting-menu:before{width:100%;padding-bottom:5px}
    .mealora-settings-page .setting-menu a{margin:0}
}
@media(max-width:600px){
    .mealora-settings-page .setting-hero{padding:24px 22px}
    .mealora-settings-page .setting-hero h1{font-size:21px}
    .mealora-settings-page .setting-grid{grid-template-columns:1fr}
    .mealora-settings-page .setting-section{padding:18px 16px}
    .mealora-settings-page .setting-save{position:static}
    .mealora-settings-page .setting-save .btn{width:100%}
}
@media(prefers-reduced-motion:reduce){
    .mealora-settings-page *, .mealora-settings-page *:before, .mealora-settings-page *:after{
        animation-duration:.01ms!important;animation-iteration-count:1!important;scroll-behavior:auto!important;transition-duration:.01ms!important
    }
}
</style>

<!-- HERO -->

<div class="setting-hero">

    <div style="position:relative;z-index:2">

        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:12px">
            MEALORA PLATFORM CONFIGURATION
        </div>

        <h1>Platform Settings Center</h1>

        <p>
            Pusat konfigurasi dan pengelolaan sistem MEALORA.
            Atur identitas platform, operasional marketplace,
            transaksi, merchant, driver, notifikasi, dan keamanan.
        </p>

    </div>

    <div class="setting-orb one"></div>
    <div class="setting-orb two"></div>

</div>

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom:18px">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger" style="margin-bottom:18px">
        <strong>Periksa kembali pengaturan:</strong>
        <ul style="margin:8px 0 0;padding-left:20px">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="setting-layout">

    <!-- MENU NAVIGASI PENGATURAN -->

    <aside class="setting-menu">

        <a href="#general" class="active">
            <i class="fa-solid fa-globe"></i>
            Umum
        </a>

        <a href="#branding">
            <i class="fa-solid fa-palette"></i>
            Branding
        </a>

        <a href="#transaction">
            <i class="fa-solid fa-wallet"></i>
            Transaksi
        </a>

        <a href="#merchant">
            <i class="fa-solid fa-store"></i>
            Merchant
        </a>

        <a href="#driver">
            <i class="fa-solid fa-motorcycle"></i>
            Driver
        </a>

        <a href="#order">
            <i class="fa-solid fa-receipt"></i>
            Pesanan
        </a>

        <a href="#notification">
            <i class="fa-solid fa-bell"></i>
            Notifikasi
        </a>

        <a href="#security">
            <i class="fa-solid fa-shield-halved"></i>
            Keamanan
        </a>

        <a href="#maintenance">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            Maintenance
        </a>

    </aside>

    <!-- FORM PENGATURAN -->

    <div>

        <form action="{{ route('admin.settings.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- UMUM -->

            <div class="panel setting-section" id="general">

                <div class="setting-heading">

                    <div class="setting-heading-icon">
                        <i class="fa-solid fa-globe"></i>
                    </div>

                    <div>
                        <h3>Pengaturan Umum</h3>
                        <p>Identitas dasar dan informasi kontak platform.</p>
                    </div>

                </div>

                <div class="setting-grid">

                    <div class="setting-field">
                        <label>Nama Platform</label>

                        <input
                            type="text"
                            name="platform_name"
                            class="form-control"
                            value="{{ old('platform_name',$settings['platform_name'] ?? 'MEALORA') }}"
                            required
                        >
                    </div>

                    <div class="setting-field">
                        <label>Email Resmi</label>

                        <input
                            type="email"
                            name="platform_email"
                            class="form-control"
                            value="{{ old('platform_email',$settings['platform_email'] ?? '') }}"
                        >
                    </div>

                    <div class="setting-field">
                        <label>Nomor Telepon</label>

                        <input
                            type="text"
                            name="platform_phone"
                            class="form-control"
                            value="{{ old('platform_phone',$settings['platform_phone'] ?? '') }}"
                        >
                    </div>

                    <div class="setting-field">
                        <label>Zona Waktu</label>

                        <select name="timezone" class="form-control">

                            @foreach([
                                'Asia/Jakarta' => 'WIB - Jakarta',
                                'Asia/Makassar' => 'WITA - Makassar',
                                'Asia/Jayapura' => 'WIT - Jayapura',
                            ] as $value => $label)

                                <option value="{{ $value }}"
                                    @selected(old('timezone',$settings['timezone'] ?? 'Asia/Jakarta') === $value)>
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                </div>

                <div class="setting-field">
                    <label>Deskripsi Platform</label>

                    <textarea
                        name="platform_description"
                        class="form-control"
                        rows="3"
                        placeholder="Deskripsi singkat tentang MEALORA..."
                    >{{ old('platform_description',$settings['platform_description'] ?? '') }}</textarea>
                </div>

                <div class="setting-field">
                    <label>Alamat Kantor</label>

                    <textarea
                        name="platform_address"
                        class="form-control"
                        rows="2"
                    >{{ old('platform_address',$settings['platform_address'] ?? '') }}</textarea>
                </div>

            </div>

            <!-- BRANDING -->

            <div class="panel setting-section" id="branding">

                <div class="setting-heading">

                    <div class="setting-heading-icon">
                        <i class="fa-solid fa-palette"></i>
                    </div>

                    <div>
                        <h3>Branding dan Identitas</h3>
                        <p>Pengaturan logo dan identitas visual MEALORA.</p>
                    </div>

                </div>

                <div style="display:flex;gap:17px;align-items:center;flex-wrap:wrap;margin-bottom:20px">

                    <div class="setting-logo-preview">

                        @if(!empty($settings['platform_logo'] ?? null))
                            <img src="{{ asset('storage/'.$settings['platform_logo']) }}" alt="Logo MEALORA">
                        @else
                            <i class="fa-solid fa-utensils"></i>
                        @endif

                    </div>

                    <div style="flex:1;min-width:180px">

                        <div class="setting-field" style="margin:0">
                            <label>Upload Logo Platform</label>

                            <input
                                type="file"
                                name="platform_logo"
                                class="form-control"
                                accept="image/png,image/jpeg,image/webp"
                            >

                            <span class="setting-hint">
                                Format PNG, JPG, atau WEBP. Maksimal 2 MB.
                            </span>
                        </div>

                    </div>

                </div>

                <div class="setting-grid">

                    <div class="setting-field">
                        <label>Warna Utama</label>

                        <input
                            type="color"
                            name="primary_color"
                            class="form-control"
                            value="{{ old('primary_color',$settings['primary_color'] ?? '#1769c7') }}"
                            style="height:48px;padding:5px"
                        >
                    </div>

                    <div class="setting-field">
                        <label>Warna Sekunder</label>

                        <input
                            type="color"
                            name="secondary_color"
                            class="form-control"
                            value="{{ old('secondary_color',$settings['secondary_color'] ?? '#54c7ff') }}"
                            style="height:48px;padding:5px"
                        >
                    </div>

                </div>

            </div>

            <!-- TRANSAKSI -->

            <div class="panel setting-section" id="transaction">

                <div class="setting-heading">

                    <div class="setting-heading-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <div>
                        <h3>Pengaturan Transaksi</h3>
                        <p>Komisi, biaya layanan, dan ongkos pengiriman.</p>
                    </div>

                </div>

                <div class="setting-grid">

                    <div class="setting-field">
                        <label>Komisi Merchant (%)</label>

                        <input
                            type="number"
                            name="merchant_commission"
                            class="form-control"
                            min="0"
                            max="100"
                            step="0.01"
                            value="{{ old('merchant_commission',$settings['merchant_commission'] ?? 10) }}"
                        >

                        <span class="setting-hint">
                            Persentase komisi platform dari transaksi merchant.
                        </span>
                    </div>

                    <div class="setting-field">
                        <label>Biaya Layanan (Rp)</label>

                        <input
                            type="number"
                            name="service_fee"
                            class="form-control"
                            min="0"
                            step="100"
                            value="{{ old('service_fee',$settings['service_fee'] ?? 0) }}"
                        >
                    </div>

                    <div class="setting-field">
                        <label>Ongkos Kirim Dasar (Rp)</label>

                        <input
                            type="number"
                            name="base_shipping_fee"
                            class="form-control"
                            min="0"
                            step="500"
                            value="{{ old('base_shipping_fee',$settings['base_shipping_fee'] ?? 0) }}"
                        >
                    </div>

                    <div class="setting-field">
                        <label>Minimal Transaksi (Rp)</label>

                        <input
                            type="number"
                            name="minimum_order"
                            class="form-control"
                            min="0"
                            step="1000"
                            value="{{ old('minimum_order',$settings['minimum_order'] ?? 0) }}"
                        >
                    </div>

                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Aktifkan biaya layanan</strong>
                        <p>Menerapkan biaya layanan pada checkout pelanggan.</p>
                    </div>

                    <input type="checkbox"
                           name="service_fee_enabled"
                           value="1"
                           @checked(old('service_fee_enabled',$settings['service_fee_enabled'] ?? false))>
                </div>

            </div>

            <!-- MERCHANT -->

            <div class="panel setting-section" id="merchant">

                <div class="setting-heading">

                    <div class="setting-heading-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    <div>
                        <h3>Pengaturan Merchant</h3>
                        <p>Pengaturan pendaftaran dan operasional mitra toko.</p>
                    </div>

                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Pendaftaran merchant</strong>
                        <p>Izinkan pengguna mendaftar sebagai merchant baru.</p>
                    </div>

                    <input type="checkbox"
                           name="merchant_registration"
                           value="1"
                           @checked(old('merchant_registration',$settings['merchant_registration'] ?? true))>
                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Verifikasi merchant wajib</strong>
                        <p>Merchant harus disetujui Admin sebelum beroperasi.</p>
                    </div>

                    <input type="checkbox"
                           name="merchant_verification"
                           value="1"
                           @checked(old('merchant_verification',$settings['merchant_verification'] ?? true))>
                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Moderasi produk</strong>
                        <p>Produk merchant perlu diperiksa sebelum ditampilkan.</p>
                    </div>

                    <input type="checkbox"
                           name="product_moderation"
                           value="1"
                           @checked(old('product_moderation',$settings['product_moderation'] ?? false))>
                </div>

            </div>

            <!-- DRIVER -->

            <div class="panel setting-section" id="driver">

                <div class="setting-heading">

                    <div class="setting-heading-icon">
                        <i class="fa-solid fa-motorcycle"></i>
                    </div>

                    <div>
                        <h3>Pengaturan Driver</h3>
                        <p>Pengaturan pendaftaran dan layanan pengiriman.</p>
                    </div>

                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Pendaftaran driver</strong>
                        <p>Izinkan pengguna mendaftar menjadi driver.</p>
                    </div>

                    <input type="checkbox"
                           name="driver_registration"
                           value="1"
                           @checked(old('driver_registration',$settings['driver_registration'] ?? true))>
                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Verifikasi driver wajib</strong>
                        <p>Driver harus diverifikasi sebelum menerima pesanan.</p>
                    </div>

                    <input type="checkbox"
                           name="driver_verification"
                           value="1"
                           @checked(old('driver_verification',$settings['driver_verification'] ?? true))>
                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Pelacakan lokasi driver</strong>
                        <p>Aktifkan fitur lokasi driver ketika sistem pengiriman sudah terintegrasi.</p>
                    </div>

                    <input type="checkbox"
                           name="driver_tracking"
                           value="1"
                           @checked(old('driver_tracking',$settings['driver_tracking'] ?? false))>
                </div>

            </div>

            <!-- PESANAN -->

            <div class="panel setting-section" id="order">

                <div class="setting-heading">

                    <div class="setting-heading-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>

                    <div>
                        <h3>Pengaturan Pesanan</h3>
                        <p>Pengaturan alur pemesanan dan pembatalan.</p>
                    </div>

                </div>

                <div class="setting-grid">

                    <div class="setting-field">
                        <label>Batas Waktu Pembayaran (Menit)</label>

                        <input
                            type="number"
                            name="payment_expiry_minutes"
                            class="form-control"
                            min="1"
                            max="1440"
                            value="{{ old('payment_expiry_minutes',$settings['payment_expiry_minutes'] ?? 30) }}"
                        >
                    </div>

                    <div class="setting-field">
                        <label>Batas Pembatalan (Menit)</label>

                        <input
                            type="number"
                            name="cancellation_limit_minutes"
                            class="form-control"
                            min="0"
                            max="1440"
                            value="{{ old('cancellation_limit_minutes',$settings['cancellation_limit_minutes'] ?? 15) }}"
                        >
                    </div>

                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Izinkan pembatalan pelanggan</strong>
                        <p>Pelanggan dapat mengajukan pembatalan sesuai aturan pesanan.</p>
                    </div>

                    <input type="checkbox"
                           name="customer_cancellation"
                           value="1"
                           @checked(old('customer_cancellation',$settings['customer_cancellation'] ?? true))>
                </div>

            </div>

            <!-- NOTIFIKASI -->

            <div class="panel setting-section" id="notification">

                <div class="setting-heading">

                    <div class="setting-heading-icon">
                        <i class="fa-solid fa-bell"></i>
                    </div>

                    <div>
                        <h3>Pengaturan Notifikasi</h3>
                        <p>Konfigurasi pemberitahuan aktivitas platform.</p>
                    </div>

                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Notifikasi pendaftaran merchant</strong>
                        <p>Pemberitahuan ketika merchant baru mendaftar.</p>
                    </div>

                    <input type="checkbox"
                           name="notify_merchant_registration"
                           value="1"
                           @checked(old('notify_merchant_registration',$settings['notify_merchant_registration'] ?? true))>
                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Notifikasi pesanan baru</strong>
                        <p>Pemberitahuan aktivitas pesanan baru.</p>
                    </div>

                    <input type="checkbox"
                           name="notify_new_order"
                           value="1"
                           @checked(old('notify_new_order',$settings['notify_new_order'] ?? true))>
                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Notifikasi pembayaran</strong>
                        <p>Pemberitahuan ketika status pembayaran berubah.</p>
                    </div>

                    <input type="checkbox"
                           name="notify_payment"
                           value="1"
                           @checked(old('notify_payment',$settings['notify_payment'] ?? true))>
                </div>

            </div>

            <!-- KEAMANAN -->

            <div class="panel setting-section" id="security">

                <div class="setting-heading">

                    <div class="setting-heading-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div>
                        <h3>Pengaturan Keamanan</h3>
                        <p>Pengaturan keamanan dan perlindungan akun.</p>
                    </div>

                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Verifikasi email</strong>
                        <p>Wajibkan verifikasi email untuk akun baru.</p>
                    </div>

                    <input type="checkbox"
                           name="email_verification"
                           value="1"
                           @checked(old('email_verification',$settings['email_verification'] ?? false))>
                </div>

                <div class="setting-toggle">
                    <div>
                        <strong>Log aktivitas administrator</strong>
                        <p>Catat aktivitas penting yang dilakukan administrator.</p>
                    </div>

                    <input type="checkbox"
                           name="admin_activity_log"
                           value="1"
                           @checked(old('admin_activity_log',$settings['admin_activity_log'] ?? true))>
                </div>

            </div>

            <!-- MAINTENANCE -->

            <div class="panel setting-section" id="maintenance">

                <div class="setting-heading">

                    <div class="setting-heading-icon">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>

                    <div>
                        <h3>Maintenance Mode</h3>
                        <p>Pengaturan pemeliharaan sistem MEALORA.</p>
                    </div>

                </div>

                <div class="setting-danger">

                    <strong>
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        Perhatian: Maintenance Mode
                    </strong>

                    <p>
                        Jika diaktifkan, pengguna biasa dapat kehilangan akses
                        ke layanan MEALORA selama pemeliharaan. Pastikan akses
                        administrator tetap tersedia sebelum mengaktifkannya.
                    </p>

                </div>

                <div class="setting-toggle" style="margin-top:15px">

                    <div>
                        <strong>Aktifkan Maintenance Mode</strong>
                        <p>Menandai platform sedang dalam pemeliharaan.</p>
                    </div>

                    <input type="checkbox"
                           name="maintenance_mode"
                           value="1"
                           @checked(old('maintenance_mode',$settings['maintenance_mode'] ?? false))>

                </div>

                <div class="setting-field">
                    <label>Pesan Maintenance</label>

                    <textarea
                        name="maintenance_message"
                        class="form-control"
                        rows="3"
                        placeholder="MEALORA sedang melakukan pemeliharaan..."
                    >{{ old('maintenance_message',$settings['maintenance_message'] ?? 'MEALORA sedang melakukan pemeliharaan. Silakan kembali beberapa saat lagi.') }}</textarea>
                </div>

            </div>

            <!-- TOMBOL SIMPAN -->

            <div class="setting-save">

                <small>
                    <i class="fa-solid fa-shield-halved"></i>
                    Perubahan pengaturan harus disimpan untuk diterapkan.
                </small>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Semua Pengaturan
                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuLinks = document.querySelectorAll('.setting-menu a');

    menuLinks.forEach(function(link) {

        link.addEventListener('click', function() {

            menuLinks.forEach(function(item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

        });

    });

});
</script>

</div>

@endsection
