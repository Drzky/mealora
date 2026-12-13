
@extends('mealora.customer.layouts.app')

@section('title', 'Profil Saya')

@section('content')

@php
    $customer = auth()->user();

    $initials = collect(explode(' ', trim($customer->name ?? 'Customer')))
        ->filter()
        ->take(2)
        ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');

    $avatar = $customer->profile_photo ?? $customer->avatar ?? null;
@endphp

<style>
    .profile-page {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 45px;
    }

    .profile-heading {
        margin-bottom: 25px;
    }

    .profile-heading h1 {
        font-family: 'Poppins', sans-serif;
        color: #202B45;
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .profile-heading p {
        color: #8490A5;
        font-size: 14px;
        margin: 0;
    }

    .profile-layout {
        display: grid;
        grid-template-columns: 285px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    .profile-sidebar,
    .profile-content-card {
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 17px;
        box-shadow: 0 5px 22px rgba(28, 45, 85, .035);
    }

    .profile-sidebar {
        padding: 24px 18px;
    }

    .profile-user {
        text-align: center;
        padding-bottom: 22px;
        border-bottom: 1px solid #F0F2F7;
        margin-bottom: 19px;
    }

    .profile-avatar {
        width: 95px;
        height: 95px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2455D6, #6388EB);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 30px;
        font-weight: 900;
        margin: 0 auto 14px;
        overflow: hidden;
        border: 5px solid #EEF3FF;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-user h3 {
        font-size: 15px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 5px;
    }

    .profile-user p {
        color: #8490A5;
        font-size: 11px;
        margin: 0;
        word-break: break-word;
    }

    .profile-role {
        display: inline-block;
        background: #EEF3FF;
        color: #2455D6;
        font-size: 10px;
        font-weight: 800;
        padding: 6px 12px;
        border-radius: 20px;
        margin-top: 11px;
    }

    .profile-menu {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .profile-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 13px;
        border-radius: 10px;
        color: #64728D;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .profile-menu a i {
        width: 18px;
        font-size: 15px;
    }

    .profile-menu a:hover,
    .profile-menu a.active {
        background: #EEF3FF;
        color: #2455D6;
    }

    .profile-menu .logout-link {
        color: #E45B65;
        margin-top: 8px;
    }

    .profile-menu .logout-link:hover {
        background: #FFF0F0;
        color: #D94A55;
    }

    .profile-content {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .profile-content-card {
        padding: 25px;
    }

    .profile-card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-bottom: 18px;
        border-bottom: 1px solid #F0F2F7;
        margin-bottom: 22px;
    }

    .profile-card-heading h3 {
        font-size: 16px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 4px;
    }

    .profile-card-heading p {
        color: #8490A5;
        font-size: 11px;
        margin: 0;
    }

    .profile-card-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .profile-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 17px;
    }

    .profile-form-group {
        margin-bottom: 17px;
    }

    .profile-form-group.full {
        grid-column: 1 / -1;
    }

    .profile-form-group label {
        display: block;
        color: #46516A;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .profile-form-group label span {
        color: #E45B65;
    }

    .profile-input {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #E4E9F2;
        border-radius: 10px;
        padding: 12px 13px;
        font-size: 13px;
        color: #202B45;
        outline: none;
        background: #fff;
        transition: .2s;
    }

    .profile-input:focus {
        border-color: #2455D6;
        box-shadow: 0 0 0 3px rgba(36, 85, 214, .08);
    }

    .profile-input:disabled,
    .profile-input[readonly] {
        background: #F7F9FD;
        color: #8490A5;
        cursor: not-allowed;
    }

    textarea.profile-input {
        resize: vertical;
        min-height: 95px;
    }

    .profile-save-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        background: #2455D6;
        color: #fff;
        border: 0;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .profile-save-button:hover {
        background: #173EA9;
        transform: translateY(-1px);
    }

    .profile-avatar-upload {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 23px;
    }

    .upload-preview {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .upload-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .upload-controls {
        min-width: 0;
    }

    .upload-controls strong {
        display: block;
        color: #202B45;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .upload-controls p {
        color: #8490A5;
        font-size: 11px;
        line-height: 1.6;
        margin-bottom: 10px;
    }

    .upload-button {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #EEF3FF;
        color: #2455D6;
        padding: 9px 13px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .upload-button input {
        display: none;
    }

    .profile-alert {
        padding: 13px 15px;
        border-radius: 10px;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .profile-alert.success {
        color: #168A55;
        background: #EAF8F1;
    }

    .profile-alert.error {
        color: #D94A55;
        background: #FFF0F0;
    }

    .profile-error {
        color: #D94A55;
        display: block;
        font-size: 10px;
        margin-top: 6px;
    }

    .account-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #F0F2F7;
    }

    .account-info:last-child {
        border-bottom: 0;
    }

    .account-info span {
        color: #8490A5;
        font-size: 12px;
    }

    .account-info strong {
        color: #202B45;
        font-size: 12px;
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .verified-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #169653;
        background: #EAF8F1;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    @media(max-width: 850px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }

        .profile-sidebar {
            padding: 18px;
        }

        .profile-menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
    }

    @media(max-width: 600px) {
        .profile-heading h1 {
            font-size: 22px;
        }

        .profile-content-card {
            padding: 17px;
        }

        .profile-form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .profile-form-group.full {
            grid-column: auto;
        }

        .profile-menu {
            grid-template-columns: 1fr 1fr;
        }

        .profile-menu a {
            font-size: 11px;
            padding: 10px 8px;
        }

        .profile-avatar-upload {
            align-items: flex-start;
            gap: 13px;
        }

        .upload-preview {
            width: 70px;
            height: 70px;
        }
    }
</style>

<div class="profile-page">

    <div class="profile-heading">
        <h1>Profil Saya</h1>
        <p>Kelola informasi pribadi dan pengaturan akun MEALORA milikmu.</p>
    </div>

    <div class="profile-layout">

        {{-- SIDEBAR PROFIL --}}
        <aside class="profile-sidebar">

            <div class="profile-user">

                <div class="profile-avatar">
                    @if($avatar)
                        <img src="{{ asset('storage/' . $avatar) }}" alt="Foto Profil">
                    @else
                        {{ $initials ?: 'C' }}
                    @endif
                </div>

                <h3>{{ $customer->name }}</h3>
                <p>{{ $customer->email }}</p>

                <span class="profile-role">
                    <i class="fas fa-user"></i>
                    Customer MEALORA
                </span>

            </div>

            <nav class="profile-menu">

                <a href="#personal-data" class="active">
                    <i class="fas fa-user-edit"></i>
                    Data Pribadi
                </a>

                <a href="#profile-photo">
                    <i class="fas fa-camera"></i>
                    Foto Profil
                </a>

                <a href="#delivery-address">
                    <i class="fas fa-map-marker-alt"></i>
                    Alamat
                </a>

                <a href="#account-information">
                    <i class="fas fa-shield-alt"></i>
                    Informasi Akun
                </a>

                <a href="{{ url('/my-orders') }}">
                    <i class="fas fa-receipt"></i>
                    Riwayat Pesanan
                </a>

                <a href="{{ url('/notifications') }}">
                    <i class="fas fa-bell"></i>
                    Notifikasi
                </a>

                <a href="{{ route('logout') }}"
                   class="logout-link"
                   onclick="event.preventDefault(); document.getElementById('profileLogoutForm').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    Keluar Akun
                </a>

                <form id="profileLogoutForm"
                      action="{{ route('logout') }}"
                      method="POST"
                      style="display:none;">
                    @csrf
                </form>

            </nav>

        </aside>

        {{-- KONTEN PROFIL --}}
        <div class="profile-content">

            @if(session('success'))
                <div class="profile-alert success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="profile-alert error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="profile-alert error">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul style="margin:8px 0 0;padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FOTO PROFIL --}}
            <section class="profile-content-card" id="profile-photo">

                <div class="profile-card-heading">
                    <div>
                        <h3>Foto Profil</h3>
                        <p>Gunakan foto agar akunmu lebih mudah dikenali.</p>
                    </div>

                    <div class="profile-card-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>

                <form action="{{ url('/profile/photo') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="profile-avatar-upload">

                        <div class="upload-preview" id="avatarPreview">
                            @if($avatar)
                                <img src="{{ asset('storage/' . $avatar) }}" alt="Foto Profil">
                            @else
                                <i class="fas fa-user"></i>
                            @endif
                        </div>

                        <div class="upload-controls">
                            <strong>Unggah foto profil</strong>

                            <p>
                                Format JPG, JPEG, atau PNG.
                                Ukuran maksimal mengikuti validasi server.
                            </p>

                            <label class="upload-button">
                                <i class="fas fa-upload"></i>
                                Pilih Foto

                                <input type="file"
                                       name="profile_photo"
                                       id="profilePhotoInput"
                                       accept="image/jpeg,image/png,image/jpg"
                                       required>
                            </label>

                            @error('profile_photo')
                                <span class="profile-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <button type="submit" class="profile-save-button">
                        <i class="fas fa-save"></i>
                        Simpan Foto Profil
                    </button>

                </form>

            </section>

            {{-- DATA PRIBADI --}}
            <section class="profile-content-card" id="personal-data">

                <div class="profile-card-heading">
                    <div>
                        <h3>Informasi Pribadi</h3>
                        <p>Pastikan informasi akunmu selalu terbaru.</p>
                    </div>

                    <div class="profile-card-icon">
                        <i class="fas fa-user-edit"></i>
                    </div>
                </div>

                <form action="{{ url('/profile') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="profile-form-grid">

                        <div class="profile-form-group">
                            <label for="name">
                                Nama Lengkap <span>*</span>
                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="profile-input"
                                   value="{{ old('name', $customer->name) }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>

                            @error('name')
                                <span class="profile-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="profile-form-group">
                            <label for="email">
                                Email <span>*</span>
                            </label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="profile-input"
                                   value="{{ old('email', $customer->email) }}"
                                   placeholder="nama@email.com"
                                   required>

                            @error('email')
                                <span class="profile-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="profile-form-group">
                            <label for="phone">
                                Nomor Telepon
                            </label>

                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   class="profile-input"
                                   value="{{ old('phone', $customer->phone ?? '') }}"
                                   placeholder="Contoh: 081234567890">

                            @error('phone')
                                <span class="profile-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <button type="submit" class="profile-save-button">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>

                </form>

            </section>

            {{-- ALAMAT PENGIRIMAN --}}
            <section class="profile-content-card" id="delivery-address">

                <div class="profile-card-heading">
                    <div>
                        <h3>Alamat Pengiriman</h3>
                        <p>Alamat utama untuk menerima pesanan makanan.</p>
                    </div>

                    <div class="profile-card-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                </div>

                <form action="{{ url('/profile/address') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="profile-form-group">
                        <label for="address">
                            Alamat Lengkap
                        </label>

                        <textarea name="address"
                                  id="address"
                                  class="profile-input"
                                  placeholder="Masukkan alamat lengkap, jalan, nomor rumah, RT/RW, kelurahan, kecamatan, dan kota...">{{ old('address', $customer->address ?? '') }}</textarea>

                        @error('address')
                            <span class="profile-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="profile-save-button">
                        <i class="fas fa-map-marked-alt"></i>
                        Simpan Alamat
                    </button>

                </form>

            </section>

            {{-- INFORMASI AKUN --}}
            <section class="profile-content-card" id="account-information">

                <div class="profile-card-heading">
                    <div>
                        <h3>Informasi Akun</h3>
                        <p>Informasi dasar mengenai akun MEALORA.</p>
                    </div>

                    <div class="profile-card-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>

                <div class="account-info">
                    <span>Status Akun</span>
                    <strong>
                        <span class="verified-badge">
                            <i class="fas fa-check-circle"></i>
                            Aktif
                        </span>
                    </strong>
                </div>

                <div class="account-info">
                    <span>Jenis Akun</span>
                    <strong>Customer</strong>
                </div>

                <div class="account-info">
                    <span>Bergabung Sejak</span>
                    <strong>
                        {{ $customer->created_at
                            ? $customer->created_at->format('d F Y')
                            : '-' }}
                    </strong>
                </div>

                <div class="account-info">
                    <span>Email</span>
                    <strong>{{ $customer->email }}</strong>
                </div>

            </section>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const photoInput = document.getElementById('profilePhotoInput');
    const preview = document.getElementById('avatarPreview');

    if (photoInput && preview) {
        photoInput.addEventListener('change', function (event) {

            const file = event.target.files[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar.');
                photoInput.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                preview.innerHTML = '';

                const image = document.createElement('img');
                image.src = e.target.result;
                image.alt = 'Preview foto profil';

                preview.appendChild(image);
            };

            reader.readAsDataURL(file);
        });
    }

    document.querySelectorAll('.profile-menu a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function () {
            document.querySelectorAll('.profile-menu a').forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');
        });
    });

});
</script>

@endsection
