
@extends('mealora.admin.layouts.app')

@section('title', 'Detail Verifikasi Merchant')
@section('page-title', 'Pemeriksaan Merchant')

@section('content')

<div class="verify-detail-page">

<style>
/* MEALORA SKY POP 3D — MERCHANT VERIFICATION DETAIL */
.verify-detail-page{--vd-ink:#18345f;position:relative;isolation:isolate;padding:3px 2px 28px;color:var(--vd-ink)}
.verify-detail-page:before,.verify-detail-page:after{content:"";position:absolute;z-index:-1;border-radius:50%;pointer-events:none}
.verify-detail-page:before{width:195px;height:195px;right:-45px;top:115px;background:radial-gradient(circle at 35% 30%,#e7fbff,#c9eaff 48%,#ded8ff 77%,transparent 78%);animation:vdFloat 8s ease-in-out infinite}
.verify-detail-page:after{width:135px;height:135px;left:-45px;bottom:110px;background:radial-gradient(circle,#fff,#e5dcff 55%,#d5f4ff 80%,transparent 81%);animation:vdFloat 7s ease-in-out infinite reverse}
.verify-detail-page .verify-detail-hero{position:relative;overflow:hidden;padding:33px;border-radius:27px;color:#fff;background:linear-gradient(118deg,#173b83,#287fe0 53%,#69d1f5);box-shadow:0 20px 42px rgba(43,112,205,.24),inset 0 1px 0 rgba(255,255,255,.3);margin-bottom:24px}
.verify-detail-page .verify-detail-hero:after{content:"✦";position:absolute;right:17%;bottom:15px;font-size:43px;color:rgba(255,255,255,.35);animation:vdTwinkle 4s ease-in-out infinite}
.verify-detail-page .verify-detail-hero h1{position:relative;font-size:clamp(23px,3vw,29px);font-weight:900;letter-spacing:-.7px;margin:0 0 9px;text-shadow:0 4px 12px rgba(12,43,99,.2)}
.verify-detail-page .verify-detail-hero p{position:relative;color:#e5f5ff;font-size:12px;line-height:1.8;margin:0;max-width:600px}
.verify-detail-page .verify-detail-orb{position:absolute;width:135px;height:135px;right:12%;top:18px;border:1px solid rgba(255,255,255,.4);border-radius:35px;background:linear-gradient(145deg,rgba(255,255,255,.3),rgba(255,255,255,.05));box-shadow:inset 0 2px 12px rgba(255,255,255,.25),0 18px 35px rgba(14,54,125,.18);backdrop-filter:blur(8px);transform:rotate(28deg);animation:vdCube 8s ease-in-out infinite}
.verify-detail-page .panel{position:relative;padding:23px;border:1px solid rgba(220,235,255,.95);border-radius:23px;background:linear-gradient(145deg,rgba(255,255,255,.98),rgba(246,250,255,.95));box-shadow:0 14px 35px rgba(42,91,157,.085),inset 0 1px 0 #fff;margin-bottom:20px;overflow:hidden}
.verify-detail-page .verify-store-profile{display:flex;align-items:center;gap:16px;flex-wrap:wrap;padding:19px;border-radius:19px;background:linear-gradient(120deg,#f0f7ff,#f2efff 70%,#effbff);border:1px solid #e1ebff;margin-bottom:23px;box-shadow:0 8px 20px rgba(67,119,190,.06)}
.verify-detail-page .verify-store-logo{width:78px;height:78px;flex-shrink:0;display:grid;place-items:center;border-radius:21px;background:linear-gradient(145deg,#287ee8,#62c9ff 65%,#a99af4);color:#fff;font-size:25px;font-weight:900;overflow:hidden;box-shadow:0 10px 19px rgba(40,126,232,.22),inset 0 2px 4px rgba(255,255,255,.3);transform:rotate(-3deg)}
.verify-detail-page .verify-store-logo img{width:100%;height:100%;object-fit:cover}
.verify-detail-page .verify-store-name{color:#234a7e;font-size:19px;font-weight:900;letter-spacing:-.3px}
.verify-detail-page .verify-store-sub{color:#8295b1;font-size:10px;margin-top:5px}
.verify-detail-page .verify-info-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}
.verify-detail-page .verify-info{padding:16px;border:1px solid #e6eefb;background:linear-gradient(145deg,#fff,#f7faff);border-radius:15px;box-shadow:0 5px 13px rgba(55,103,164,.035);transition:transform .22s,box-shadow .22s}
.verify-detail-page .verify-info:hover{transform:translateY(-3px);box-shadow:0 10px 19px rgba(55,103,164,.09)}
.verify-detail-page .verify-info label{display:block;font-size:9px;color:#8b9bb3;font-weight:800;margin-bottom:8px}
.verify-detail-page .verify-info strong{display:block;font-size:11px;color:#315782;overflow-wrap:anywhere;line-height:1.65}
.verify-detail-page .verify-section-title{display:flex;align-items:center;gap:9px;font-size:12px;font-weight:900;color:#234a7e;margin:3px 0 16px}
.verify-detail-page .verify-section-title i{width:29px;height:29px;display:grid;place-items:center;border-radius:10px;color:#fff!important;background:linear-gradient(135deg,#3988ec,#6ccff3);box-shadow:0 5px 12px rgba(52,127,232,.2)}
.verify-detail-page .verify-decision{padding:20px;border-radius:18px;background:linear-gradient(120deg,#f1f7ff,#f3f0ff);border:1px solid #e1ebfb}
.verify-detail-page .verify-decision h4{font-size:13px;font-weight:900;color:#234a7e;margin:0 0 8px}
.verify-detail-page .verify-decision p{color:#8295b1;font-size:10px;line-height:1.7;margin-bottom:15px}
.verify-detail-page .verify-decision textarea{width:100%;border:1px solid #dce9fb;border-radius:13px;padding:13px;background:#fff;font-size:11px;color:#315782;outline:none;resize:vertical;transition:.22s}
.verify-detail-page .verify-decision textarea:focus{border-color:#58a6f1;box-shadow:0 0 0 4px rgba(83,169,239,.13)}
.verify-detail-page .verify-action-buttons{display:flex;gap:10px;flex-wrap:wrap;margin-top:17px}
.verify-detail-page .verify-approved,.verify-detail-page .verify-rejected{padding:17px;border-radius:15px;font-size:10px;line-height:1.7;box-shadow:0 7px 16px rgba(40,90,150,.05)}
.verify-detail-page .verify-approved{background:linear-gradient(120deg,#e9f9f1,#f2fff8);border:1px solid #c9efdc;color:#21875e}
.verify-detail-page .verify-rejected{background:linear-gradient(120deg,#fff1f3,#fff8fa);border:1px solid #ffdae1;color:#c6536b}
.verify-detail-page .btn{border-radius:12px;font-size:10px;font-weight:850;transition:transform .22s,box-shadow .22s}
.verify-detail-page .btn:hover{transform:translateY(-3px);box-shadow:0 9px 18px rgba(48,112,190,.15)}
.verify-detail-page .btn-primary{background:linear-gradient(110deg,#246fe0,#399fea,#63c9ed);border:0;box-shadow:0 8px 17px rgba(44,123,222,.2)}
.verify-detail-page .btn-secondary{background:linear-gradient(110deg,#edf4ff,#f3f0ff);border:1px solid #dce8fb;color:#41658f}
.verify-detail-page .alert{border-radius:14px}
@keyframes vdFloat{0%,100%{transform:translateY(0)}50%{transform:translate(8px,-16px)}}
@keyframes vdCube{0%,100%{transform:translateY(0) rotate(28deg)}50%{transform:translateY(-14px) rotate(40deg)}}
@keyframes vdTwinkle{0%,100%{transform:scale(.9) rotate(0);opacity:.45}50%{transform:scale(1.15) rotate(18deg);opacity:.9}}
@media(max-width:650px){.verify-detail-page .verify-info-grid{grid-template-columns:1fr}.verify-detail-page .verify-detail-hero{padding:25px 22px}.verify-detail-page .panel{padding:18px}.verify-detail-page .verify-store-name{font-size:16px}}
@media(prefers-reduced-motion:reduce){.verify-detail-page:before,.verify-detail-page:after,.verify-detail-page .verify-detail-orb,.verify-detail-page .verify-detail-hero:after{animation:none!important}.verify-detail-page *{transition:none!important}}
</style>

<!-- HERO -->

<div class="verify-detail-hero">

    <div class="verify-detail-orb"></div>

    <div style="position:relative;z-index:2">

        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:10px">
            MEALORA MERCHANT REVIEW
        </div>

        <h1>Merchant Verification Detail 🔍</h1>

        <p>
            Tinjau kelengkapan informasi merchant sebelum
            memberikan persetujuan untuk bergabung dengan MEALORA.
        </p>

    </div>

</div>

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom:18px">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger" style="margin-bottom:18px">
        <ul style="margin:0;padding-left:20px">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- PROFIL TOKO -->

<div class="panel">

    <div class="verify-store-profile">

        <div class="verify-store-logo">

            @if($merchant->logo)
                <img src="{{ asset('storage/'.$merchant->logo) }}" alt="Logo {{ $merchant->store_name }}">
            @else
                {{ strtoupper(substr($merchant->store_name ?? 'M',0,1)) }}
            @endif

        </div>

        <div style="flex:1;min-width:170px">

            <div class="verify-store-name">
                {{ $merchant->store_name }}
            </div>

            <div class="verify-store-sub">
                {{ $merchant->city ?? 'Kota belum diisi' }}
                · Merchant ID #{{ $merchant->id }}
            </div>

            <div style="margin-top:10px">

                @if($merchant->status === 'pending')
                    <span class="status status-pending">Menunggu Verifikasi</span>
                @elseif($merchant->status === 'active')
                    <span class="status status-active">Disetujui</span>
                @elseif($merchant->status === 'rejected')
                    <span class="status status-rejected">Ditolak</span>
                @else
                    <span class="status status-default">{{ ucfirst($merchant->status) }}</span>
                @endif

            </div>

        </div>

    </div>

    <!-- INFORMASI TOKO -->

    <div class="verify-section-title">
        <i class="fa-solid fa-store" style="color:#287ee8"></i>
        Informasi Toko
    </div>

    <div class="verify-info-grid">

        <div class="verify-info">
            <label>Nama Toko</label>
            <strong>{{ $merchant->store_name }}</strong>
        </div>

        <div class="verify-info">
            <label>Slug Toko</label>
            <strong>{{ $merchant->slug }}</strong>
        </div>

        <div class="verify-info">
            <label>Kategori / Jenis Usaha</label>
            <strong>{{ $merchant->description ? 'Informasi deskripsi tersedia' : 'Belum ada informasi deskripsi' }}</strong>
        </div>

        <div class="verify-info">
            <label>Nomor Telepon Toko</label>
            <strong>{{ $merchant->phone ?? '-' }}</strong>
        </div>

        <div class="verify-info">
            <label>Kota</label>
            <strong>{{ $merchant->city ?? '-' }}</strong>
        </div>

        <div class="verify-info">
            <label>Alamat Lengkap</label>
            <strong>{{ $merchant->address ?? '-' }}</strong>
        </div>

        <div class="verify-info">
            <label>Jam Buka</label>
            <strong>
                {{ $merchant->opening_time ? \Illuminate\Support\Carbon::parse($merchant->opening_time)->format('H:i') : '-' }}
            </strong>
        </div>

        <div class="verify-info">
            <label>Jam Tutup</label>
            <strong>
                {{ $merchant->closing_time ? \Illuminate\Support\Carbon::parse($merchant->closing_time)->format('H:i') : '-' }}
            </strong>
        </div>

        <div class="verify-info">
            <label>Status Operasional</label>
            <strong>{{ $merchant->is_open ? 'Sedang Dibuka' : 'Sedang Tutup' }}</strong>
        </div>

        <div class="verify-info">
            <label>Tanggal Pendaftaran</label>
            <strong>{{ $merchant->created_at?->format('d F Y H:i') ?? '-' }}</strong>
        </div>

    </div>

    @if($merchant->description)

        <div style="margin-top:17px">

            <div class="verify-section-title">
                Deskripsi Toko
            </div>

            <div style="padding:15px;background:#f9fbff;border:1px solid #edf2fa;border-radius:13px;color:#52749c;font-size:10px;line-height:1.8">
                {{ $merchant->description }}
            </div>

        </div>

    @endif

</div>

<!-- INFORMASI PEMILIK -->

<div class="panel">

    <div class="verify-section-title">
        <i class="fa-solid fa-user" style="color:#287ee8"></i>
        Informasi Pemilik Akun
    </div>

    <div class="verify-info-grid">

        <div class="verify-info">
            <label>Nama Pemilik</label>
            <strong>{{ $merchant->user->name ?? '-' }}</strong>
        </div>

        <div class="verify-info">
            <label>Email Pemilik</label>
            <strong>{{ $merchant->user->email ?? '-' }}</strong>
        </div>

        <div class="verify-info">
            <label>Nomor Telepon Akun</label>
            <strong>{{ $merchant->user->phone ?? '-' }}</strong>
        </div>

        <div class="verify-info">
            <label>Status Akun</label>
            <strong>
                {{ isset($merchant->user) ? ($merchant->user->is_active ? 'Aktif' : 'Nonaktif') : '-' }}
            </strong>
        </div>

    </div>

</div>

<!-- GAMBAR BANNER -->

@if($merchant->banner)

    <div class="panel">

        <div class="verify-section-title">
            <i class="fa-solid fa-image" style="color:#287ee8"></i>
            Banner Toko
        </div>

        <img
            src="{{ asset('storage/'.$merchant->banner) }}"
            alt="Banner {{ $merchant->store_name }}"
            style="width:100%;max-height:260px;object-fit:cover;border-radius:14px"
        >

    </div>

@endif

<!-- KEPUTUSAN VERIFIKASI -->

<div class="panel">

    <div class="verify-section-title">
        <i class="fa-solid fa-clipboard-check" style="color:#287ee8"></i>
        Keputusan Verifikasi
    </div>

    @if($merchant->status === 'pending')

        <div class="verify-decision">

            <h4>Apakah merchant ini layak bergabung?</h4>

            <p>
                Pastikan informasi toko dan pemilik telah diperiksa.
                Persetujuan akan mengubah status merchant menjadi aktif.
            </p>

            <div class="verify-action-buttons">

                <form action="{{ route('admin.verifikasi.approve',$merchant->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menyetujui merchant ini?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-circle-check"></i>
                        Setujui Merchant
                    </button>

                </form>

                <button type="button"
                        class="btn btn-secondary"
                        onclick="document.getElementById('rejectForm').style.display='block';this.style.display='none'">

                    <i class="fa-solid fa-circle-xmark"></i>
                    Tolak Pendaftaran

                </button>

            </div>

            <form
                id="rejectForm"
                action="{{ route('admin.verifikasi.reject',$merchant->id) }}"
                method="POST"
                style="display:none;margin-top:20px"
            >

                @csrf
                @method('PATCH')

                <label style="display:block;color:#315782;font-size:10px;font-weight:800;margin-bottom:9px">
                    Alasan Penolakan
                </label>

                <textarea
                    name="rejection_reason"
                    rows="4"
                    required
                    minlength="5"
                    maxlength="1000"
                    placeholder="Jelaskan alasan penolakan agar calon merchant mengetahui bagian yang perlu diperbaiki..."
                ></textarea>

                <div style="display:flex;gap:9px;flex-wrap:wrap;margin-top:12px">

                    <button type="submit" class="btn btn-primary"
                            style="background:linear-gradient(100deg,#d94c69,#f27b91)"
                            onclick="return confirm('Yakin ingin menolak pendaftaran merchant ini?')">

                        <i class="fa-solid fa-ban"></i>
                        Konfirmasi Penolakan

                    </button>

                    <button type="button"
                            class="btn btn-secondary"
                            onclick="document.getElementById('rejectForm').style.display='none'">

                        Batal

                    </button>

                </div>

            </form>

        </div>

    @elseif($merchant->status === 'active')

        <div class="verify-approved">

            <i class="fa-solid fa-circle-check"></i>

            <strong>Merchant telah disetujui.</strong>

            <p style="margin:5px 0 0">
                Merchant ini telah memiliki status aktif dan dapat mengikuti operasional MEALORA sesuai aturan platform.
            </p>

        </div>

    @elseif($merchant->status === 'rejected')

        <div class="verify-rejected">

            <i class="fa-solid fa-circle-xmark"></i>

            <strong>Pendaftaran merchant ditolak.</strong>

            <p style="margin:5px 0 0">
                Merchant ini memiliki status penolakan.
            </p>

        </div>

    @endif

</div>

<!-- NAVIGASI -->

<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:15px">

    <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Verifikasi
    </a>

    <a href="{{ route('admin.merchants.show',$merchant->id) }}" class="btn btn-primary">
        <i class="fa-solid fa-store"></i>
        Profil Merchant
    </a>

</div>

</div>

@endsection
