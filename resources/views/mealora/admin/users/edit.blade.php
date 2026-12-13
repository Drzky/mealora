
@extends('mealora.admin.layouts.app')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')

<div class="user-edit-page">

<style>
/* =========================================================
   MEALORA SKY POP 3D — USER EDIT PAGE
   Scoped styles: tidak mengubah layout halaman Admin lain.
   ========================================================= */
.user-edit-page{
    --ue-ink:#18345f;--ue-muted:#7186a6;--ue-blue:#347fe8;
    --ue-sky:#63c9f4;--ue-lav:#a99af5;--ue-line:#e5efff;
    position:relative;isolation:isolate;padding:4px 2px 28px;
    color:var(--ue-ink);
}
.user-edit-page:before,.user-edit-page:after{
    content:"";position:absolute;z-index:-1;border-radius:50%;pointer-events:none;
    filter:blur(1px);opacity:.7;
}
.user-edit-page:before{
    width:190px;height:190px;right:-34px;top:115px;
    background:radial-gradient(circle at 35% 30%,#e7faff 0,#c7eaff 42%,#d9d3ff 75%,transparent 76%);
    animation:ueFloat 8s ease-in-out infinite;
}
.user-edit-page:after{
    width:130px;height:130px;left:-38px;bottom:70px;
    background:radial-gradient(circle at 35% 30%,#fff 0,#e5dcff 48%,#d5f3ff 78%,transparent 79%);
    animation:ueFloat 7s ease-in-out infinite reverse;
}
.user-edit-page .user-edit-hero{
    position:relative;overflow:hidden;padding:32px 34px;border-radius:27px;
    color:#fff;background:linear-gradient(118deg,#173b83 0%,#287fe0 52%,#69d1f5 100%);
    box-shadow:0 20px 42px rgba(43,112,205,.24),inset 0 1px 0 rgba(255,255,255,.3);
    margin-bottom:25px;transform-style:preserve-3d;
}
.user-edit-page .user-edit-hero:before{
    content:"";position:absolute;width:240px;height:240px;right:9%;top:-150px;
    border:30px solid rgba(255,255,255,.14);border-radius:50%;
    box-shadow:0 0 0 20px rgba(255,255,255,.05),0 0 0 45px rgba(255,255,255,.035);
}
.user-edit-page .user-edit-hero:after{
    content:"✦";position:absolute;right:17%;bottom:15px;font-size:42px;
    color:rgba(255,255,255,.35);text-shadow:0 8px 18px rgba(13,44,105,.2);
    animation:ueTwinkle 3.8s ease-in-out infinite;
}
.user-edit-page .user-edit-hero h1{
    position:relative;font-size:clamp(23px,3vw,30px);font-weight:900;
    letter-spacing:-.7px;margin:0 0 9px;text-shadow:0 4px 12px rgba(12,43,99,.2);
}
.user-edit-page .user-edit-hero p{
    position:relative;max-width:520px;color:#e5f5ff;font-size:12px;line-height:1.8;margin:0;
}
.user-edit-page .user-edit-orb{
    position:absolute;width:125px;height:125px;right:12%;top:30px;border-radius:36px;
    transform:rotate(28deg);background:linear-gradient(145deg,rgba(255,255,255,.32),rgba(255,255,255,.06));
    border:1px solid rgba(255,255,255,.42);box-shadow:inset 0 2px 12px rgba(255,255,255,.3),0 18px 35px rgba(14,54,125,.2);
    backdrop-filter:blur(8px);animation:ueCube 8s ease-in-out infinite;
}
.user-edit-page .user-edit-form{
    position:relative;max-width:900px;padding:27px;border-radius:25px;
    border:1px solid rgba(220,235,255,.95);
    background:linear-gradient(145deg,rgba(255,255,255,.98),rgba(246,250,255,.94));
    box-shadow:0 17px 42px rgba(42,91,157,.10),inset 0 1px 0 #fff;
    overflow:hidden;
}
.user-edit-page .user-edit-form:before{
    content:"";position:absolute;right:-65px;top:-75px;width:180px;height:180px;
    border-radius:50%;background:linear-gradient(135deg,rgba(108,205,248,.12),rgba(172,155,255,.13));
    pointer-events:none;
}
.user-edit-page .user-edit-form .panel-title{
    color:#234b82;font-size:17px;font-weight:900;letter-spacing:-.3px;
}
.user-edit-page .user-edit-grid{
    display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px;
}
.user-edit-page .form-group{margin-bottom:19px;min-width:0}
.user-edit-page label{
    display:block;color:#34577f;font-size:11px;font-weight:850;margin-bottom:9px;
}
.user-edit-page .form-control{
    width:100%;min-height:45px;padding:12px 14px;border-radius:13px;
    color:#24466f;background:linear-gradient(180deg,#fff,#f7faff);
    border:1px solid #dce9fb;box-shadow:inset 0 2px 4px rgba(39,91,155,.025),0 3px 9px rgba(50,103,170,.035);
    outline:none;transition:border-color .22s,box-shadow .22s,transform .22s,background .22s;
}
.user-edit-page .form-control:focus{
    border-color:#69b8f4;background:#fff;box-shadow:0 0 0 4px rgba(83,169,239,.14),0 8px 18px rgba(52,127,232,.09);
    transform:translateY(-1px);
}
.user-edit-page .form-control:disabled{
    color:#8294ad;background:#edf3fb;cursor:not-allowed;
}
.user-edit-page select.form-control{cursor:pointer}
.user-edit-page .user-edit-hint{
    display:block;color:#879bb7;font-size:10px;line-height:1.6;margin-top:7px;
}
.user-edit-page .user-edit-identity{
    display:flex;align-items:center;gap:14px;padding:16px 18px;margin-bottom:24px;
    border:1px solid #e3edff;border-radius:18px;
    background:linear-gradient(115deg,#f0f7ff,#f4f1ff 65%,#effbff);
    box-shadow:0 8px 20px rgba(67,119,190,.07);
}
.user-edit-page .user-edit-avatar{
    flex:0 0 52px;width:52px;height:52px;border-radius:17px;display:grid;place-items:center;
    color:white;font-size:20px;font-weight:900;
    background:linear-gradient(145deg,#2876e5,#65d0f4 65%,#a99bf4);
    box-shadow:0 9px 17px rgba(48,124,220,.27),inset 0 2px 3px rgba(255,255,255,.4);
    transform:rotate(-5deg);animation:ueBob 4s ease-in-out infinite;
}
.user-edit-page .user-edit-section-label{
    display:flex;align-items:center;gap:9px;margin:26px 0 16px;
    color:#3279cf;font-size:11px;font-weight:900;letter-spacing:.7px;
}
.user-edit-page .user-edit-section-label i{
    width:29px;height:29px;display:grid;place-items:center;border-radius:10px;
    color:#fff;background:linear-gradient(135deg,#3988ec,#6ccff3);
    box-shadow:0 5px 12px rgba(52,127,232,.22);
}
.user-edit-page .user-edit-preview{
    padding:18px;margin-top:22px;border:1px solid #dfebff;border-radius:19px;
    background:linear-gradient(120deg,#f2f8ff,#f2efff 70%,#effbff);
    box-shadow:inset 0 1px 0 #fff,0 8px 18px rgba(63,111,180,.06);
}
.user-edit-page .user-edit-preview-avatar{
    width:45px;height:45px;display:grid;place-items:center;border-radius:15px;color:white;
    background:linear-gradient(145deg,#287ee8,#57c5ff 65%,#a99bf4);
    box-shadow:0 7px 14px rgba(40,126,232,.22);animation:ueBob 4.5s ease-in-out infinite;
}
.user-edit-page .user-edit-actions{
    display:flex;gap:11px;flex-wrap:wrap;margin-top:25px;
}
.user-edit-page .user-edit-actions .btn{
    display:inline-flex;align-items:center;justify-content:center;gap:9px;
    min-height:43px;padding:11px 18px;border:0;border-radius:13px;font-size:11px;font-weight:850;
    text-decoration:none;transition:transform .22s,box-shadow .22s,filter .22s;
}
.user-edit-page .user-edit-actions .btn:hover{
    transform:translateY(-3px) scale(1.02);filter:saturate(1.08);
}
.user-edit-page .user-edit-actions .btn-primary{
    color:#fff;background:linear-gradient(110deg,#246fe0,#399fea,#63c9ed);
    box-shadow:0 9px 19px rgba(44,123,222,.25),inset 0 1px 0 rgba(255,255,255,.3);
}
.user-edit-page .user-edit-actions .btn-secondary{
    color:#41658f;background:linear-gradient(110deg,#edf4ff,#f3f0ff);
    border:1px solid #dce8fb;box-shadow:0 6px 14px rgba(61,103,158,.08);
}
.user-edit-page .user-edit-error{
    display:block;color:#dc536c;font-size:10px;margin-top:7px;
}
@keyframes ueFloat{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(8px,-16px,0)}}
@keyframes ueCube{0%,100%{transform:translateY(0) rotate(28deg)}50%{transform:translateY(-13px) rotate(39deg)}}
@keyframes ueBob{0%,100%{transform:translateY(0) rotate(-5deg)}50%{transform:translateY(-5px) rotate(2deg)}}
@keyframes ueTwinkle{0%,100%{transform:scale(.9) rotate(0);opacity:.45}50%{transform:scale(1.15) rotate(18deg);opacity:.9}}
@media(max-width:650px){
    .user-edit-page .user-edit-hero{padding:25px 22px}
    .user-edit-page .user-edit-orb{right:3%;width:85px;height:85px}
    .user-edit-page .user-edit-form{padding:19px}
    .user-edit-page .user-edit-grid{grid-template-columns:1fr;gap:0}
    .user-edit-page .user-edit-actions .btn{flex:1 1 100%}
}
@media(prefers-reduced-motion:reduce){
    .user-edit-page:before,.user-edit-page:after,.user-edit-page .user-edit-orb,
    .user-edit-page .user-edit-avatar,.user-edit-page .user-edit-preview-avatar,
    .user-edit-page .user-edit-hero:after{animation:none!important}
    .user-edit-page *{scroll-behavior:auto!important;transition:none!important}
}
</style>

<!-- HERO -->

<div class="user-edit-hero">

    <div class="user-edit-orb"></div>

    <div style="position:relative;z-index:2">

        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:10px">
            MEALORA USER MANAGEMENT
        </div>

        <h1>Edit User Profile ✨</h1>

        <p>
            Perbarui informasi pengguna dan pengaturan akun
            dalam ekosistem MEALORA.
        </p>

    </div>

</div>

<div class="panel user-edit-form">

    <div style="margin-bottom:23px">

        <div class="panel-title" style="margin-bottom:6px">
            Formulir Pengguna
        </div>

        <p style="font-size:10px;color:#8b9bb3">
            Pastikan seluruh informasi yang diperbarui sudah benar.
        </p>

    </div>

    <!-- IDENTITAS PENGGUNA -->

    <div class="user-edit-identity">

        <div class="user-edit-avatar">
            {{ strtoupper(substr($user->name ?? 'U',0,1)) }}
        </div>

        <div>
            <div style="font-size:12px;font-weight:800;color:#234a7e">
                {{ $user->name }}
            </div>

            <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                ID Pengguna #{{ $user->id }}
            </div>
        </div>

    </div>

    <form action="{{ route('admin.users.update',$user->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="user-edit-section-label"><i class="fa-solid fa-user"></i> INFORMASI DASAR</div>

        <div class="user-edit-grid">

            <div class="form-group">

                <label for="name">
                    Nama Lengkap <span style="color:#e76c83">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="{{ old('name',$user->name) }}"
                    maxlength="255"
                    required
                >

                @error('name')
                    <span class="user-edit-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="phone">
                    Nomor Telepon
                </label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone',$user->phone) }}"
                    maxlength="30"
                    placeholder="08xxxxxxxxxx"
                >

                @error('phone')
                    <span class="user-edit-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

        </div>

        <div class="form-group">

            <label for="email">
                Email <span style="color:#e76c83">*</span>
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="{{ old('email',$user->email) }}"
                maxlength="255"
                required
            >

            @error('email')
                <span class="user-edit-error">
                    {{ $message }}
                </span>
            @enderror

        </div>

        <div class="user-edit-section-label"><i class="fa-solid fa-shield-halved"></i> PENGATURAN AKUN</div>

        <div class="user-edit-grid">

            <div class="form-group">

                <label for="role">
                    Jenis Pengguna
                </label>

                @if(auth()->id() === $user->id)

                    <input type="hidden" name="role" value="{{ $user->role }}">

                    <input
                        type="text"
                        class="form-control"
                        value="{{ ucfirst($user->role) }} (Akun sendiri)"
                        disabled
                    >

                    <span class="user-edit-hint">
                        Role akun yang sedang digunakan tidak dapat diubah dari halaman ini.
                    </span>

                @else

                    <select id="role" name="role" class="form-control" required>

                        <option value="customer" @selected(old('role',$user->role)==='customer')>
                            Customer
                        </option>

                        <option value="merchant" @selected(old('role',$user->role)==='merchant')>
                            Merchant
                        </option>

                        <option value="driver" @selected(old('role',$user->role)==='driver')>
                            Driver
                        </option>

                        <option value="admin" @selected(old('role',$user->role)==='admin')>
                            Admin
                        </option>

                    </select>

                @endif

                @error('role')
                    <span class="user-edit-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="is_active">
                    Status Akun
                </label>

                @if(auth()->id() === $user->id)

                    <input type="hidden" name="is_active" value="1">

                    <input
                        type="text"
                        class="form-control"
                        value="Aktif (Akun sendiri)"
                        disabled
                    >

                    <span class="user-edit-hint">
                        Status akun sendiri tidak dapat dinonaktifkan melalui halaman ini.
                    </span>

                @else

                    <select id="is_active" name="is_active" class="form-control" required>

                        <option value="1" @selected((string)old('is_active',$user->is_active)==='1')>
                            Aktif
                        </option>

                        <option value="0" @selected((string)old('is_active',$user->is_active)==='0')>
                            Nonaktif
                        </option>

                    </select>

                @endif

                @error('is_active')
                    <span class="user-edit-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

        </div>

        <div class="user-edit-preview">

            <div style="font-size:9px;font-weight:800;letter-spacing:1px;color:#8a9fbb;margin-bottom:10px">
                USER ACCOUNT
            </div>

            <div style="display:flex;align-items:center;gap:12px">

                <div class="user-edit-preview-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div>
                    <div style="font-size:12px;font-weight:800;color:#234a7e">
                        {{ $user->name }}
                    </div>

                    <div style="font-size:9px;color:#8b9bb3;margin-top:4px">
                        {{ $user->email }}
                    </div>
                </div>

            </div>

        </div>

        <div class="user-edit-actions">

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.users.show',$user->id) }}"
               class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

        </div>

    </form>

</div>

</div>

@endsection
