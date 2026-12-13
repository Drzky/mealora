
@extends('mealora.merchant.layouts.app')

@section('title', 'Edit Profil Merchant')
@section('page-title', 'Edit Profil')
@section('page-subtitle', 'Perbarui informasi pribadi dan identitas toko Anda.')

@section('content')

@php
    $user = auth()->user();
    $merchant = $merchant ?? $user?->merchant;

    $storeLogo = $merchant?->logo
        ? asset('storage/' . $merchant->logo)
        : null;

    $openingTime = $merchant?->opening_time
        ? \Illuminate\Support\Carbon::parse($merchant->opening_time)->format('H:i')
        : '';

    $closingTime = $merchant?->closing_time
        ? \Illuminate\Support\Carbon::parse($merchant->closing_time)->format('H:i')
        : '';
@endphp

{{-- HEADER HALAMAN --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Profil Merchant</h1>
        <p class="page-description">
            Perbarui informasi pemilik dan data toko MEALORA Anda.
        </p>
    </div>

    <div class="page-actions">
        @if(Route::has('merchant.profile.index'))
            <a href="{{ route('merchant.profile.index') }}" class="btn btn-secondary">
                <icon name="arrow-left" />
                Kembali ke Profil
            </a>
        @endif
    </div>
</div>

{{-- INFORMASI PANDUAN --}}
<div class="profile-info-alert">
    <div class="alert-icon">
        <icon name="info" />
    </div>

    <div>
        <strong>Periksa kembali informasi Anda</strong>
        <p>
            Pastikan seluruh informasi yang dimasukkan benar dan sesuai
            dengan identitas pemilik serta kondisi toko sebenarnya.
        </p>
    </div>
</div>

<form
    action="{{ route('merchant.profile.update') }}"
    method="POST"
    enctype="multipart/form-data"
    id="profileEditForm"
>
    @csrf
    @method('PUT')

    {{-- INFORMASI PEMILIK --}}
    <div class="merchant-card form-section">

        <div class="form-section-header">
            <div class="form-section-icon">
                <icon name="user-round" />
            </div>

            <div>
                <h2>Informasi Pemilik</h2>
                <p>Informasi pribadi akun merchant Anda.</p>
            </div>
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label for="name" class="form-label">
                    Nama Lengkap <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user?->name) }}"
                    placeholder="Masukkan nama lengkap"
                    maxlength="255"
                    required
                >

                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">
                    Nomor Telepon Pemilik
                </label>

                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $user?->phone) }}"
                    placeholder="Contoh: 081234567890"
                    maxlength="20"
                >

                @error('phone')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="email" class="form-label">
                    Email Akun
                </label>

                <input
                    type="email"
                    id="email"
                    class="form-control readonly-input"
                    value="{{ $user?->email }}"
                    readonly
                >

                <small class="field-hint">
                    Email akun tidak diubah melalui halaman ini.
                </small>
            </div>

        </div>
    </div>

    {{-- INFORMASI TOKO --}}
    <div class="merchant-card form-section">

        <div class="form-section-header">
            <div class="form-section-icon">
                <icon name="store" />
            </div>

            <div>
                <h2>Informasi Toko</h2>
                <p>Perbarui identitas dan informasi usaha Anda.</p>
            </div>
        </div>

        {{-- LOGO TOKO --}}
        <div class="logo-upload-section">

            <div class="logo-preview-wrapper">
                <img
                    id="logoPreview"
                    src="{{ $storeLogo ?? '' }}"
                    alt="Preview logo toko"
                    class="{{ $storeLogo ? '' : 'hidden' }}"
                >

                <div
                    id="logoPlaceholder"
                    class="logo-placeholder {{ $storeLogo ? 'hidden' : '' }}"
                >
                    <icon name="store" size="2xl" />
                    <span>Logo Toko</span>
                </div>
            </div>

            <div class="logo-upload-content">
                <label for="logo" class="form-label">
                    Logo Toko
                </label>

                <p>
                    Unggah logo toko yang akan digunakan sebagai identitas
                    merchant di MEALORA.
                </p>

                <label for="logo" class="btn btn-secondary upload-button">
                    <icon name="upload" />
                    Pilih Logo
                </label>

                <input
                    type="file"
                    name="logo"
                    id="logo"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="hidden"
                >

                <small class="field-hint">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>

                @error('logo')
                    <span class="field-error">{{ $message }}</span>
                @enderror

                <span id="logoFileName" class="file-name"></span>
            </div>
        </div>

        <div class="form-grid">

            <div class="form-group full-width">
                <label for="store_name" class="form-label">
                    Nama Toko <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="store_name"
                    id="store_name"
                    class="form-control @error('store_name') is-invalid @enderror"
                    value="{{ old('store_name', $merchant?->store_name) }}"
                    placeholder="Masukkan nama toko"
                    maxlength="255"
                    required
                >

                @error('store_name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="description" class="form-label">
                    Deskripsi Toko
                </label>

                <textarea
                    name="description"
                    id="description"
                    class="form-control textarea-control @error('description') is-invalid @enderror"
                    rows="4"
                    placeholder="Ceritakan secara singkat tentang toko Anda..."
                >{{ old('description', $merchant?->description) }}</textarea>

                @error('description')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="merchant_phone" class="form-label">
                    Nomor Telepon Toko
                </label>

                <input
                    type="tel"
                    name="merchant_phone"
                    id="merchant_phone"
                    class="form-control @error('merchant_phone') is-invalid @enderror"
                    value="{{ old('merchant_phone', $merchant?->phone) }}"
                    placeholder="Nomor telepon toko"
                    maxlength="20"
                >

                @error('merchant_phone')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="city" class="form-label">
                    Kota <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="city"
                    id="city"
                    class="form-control @error('city') is-invalid @enderror"
                    value="{{ old('city', $merchant?->city) }}"
                    placeholder="Contoh: Jakarta"
                    maxlength="100"
                    required
                >

                @error('city')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="address" class="form-label">
                    Alamat Lengkap Toko <span class="required">*</span>
                </label>

                <textarea
                    name="address"
                    id="address"
                    class="form-control textarea-control @error('address') is-invalid @enderror"
                    rows="3"
                    placeholder="Masukkan alamat lengkap toko"
                    required
                >{{ old('address', $merchant?->address) }}</textarea>

                @error('address')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

        </div>
    </div>

    {{-- JAM OPERASIONAL --}}
    <div class="merchant-card form-section">

        <div class="form-section-header">
            <div class="form-section-icon">
                <icon name="clock" />
            </div>

            <div>
                <h2>Jam Operasional</h2>
                <p>Atur waktu operasional toko Anda.</p>
            </div>
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label for="opening_time" class="form-label">
                    Jam Buka
                </label>

                <input
                    type="time"
                    name="opening_time"
                    id="opening_time"
                    class="form-control @error('opening_time') is-invalid @enderror"
                    value="{{ old('opening_time', $openingTime) }}"
                >

                @error('opening_time')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="closing_time" class="form-label">
                    Jam Tutup
                </label>

                <input
                    type="time"
                    name="closing_time"
                    id="closing_time"
                    class="form-control @error('closing_time') is-invalid @enderror"
                    value="{{ old('closing_time', $closingTime) }}"
                >

                @error('closing_time')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="operational-note">
            <icon name="lightbulb" />
            <p>
                Atur jam operasional sesuai jadwal pelayanan toko.
                Pengaturan ini akan digunakan sebagai informasi bagi pelanggan.
            </p>
        </div>
    </div>

    {{-- TOMBOL AKSI --}}
    <div class="form-action-card">
        <div>
            <h3>Simpan Perubahan Profil?</h3>
            <p>Pastikan data yang dimasukkan sudah benar sebelum disimpan.</p>
        </div>

        <div class="form-action-buttons">
            <a
                href="{{ route('merchant.profile.index') }}"
                class="btn btn-secondary"
            >
                Batal
            </a>

            <button type="submit" class="btn btn-primary" id="saveProfileButton">
                <icon name="save" />
                Simpan Perubahan
            </button>
        </div>
    </div>

</form>

@endsection

@push('styles')
<style>
    .profile-info-alert {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px 20px;
        margin-bottom: 22px;
        border: 1px solid #CFE5FB;
        border-radius: 13px;
        background: #EFF7FF;
    }

    .alert-icon {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #246DB5;
        background: #DCEEFF;
    }

    .profile-info-alert strong {
        display: block;
        margin-bottom: 5px;
        color: #245789;
        font-size: 13px;
    }

    .profile-info-alert p {
        margin: 0;
        color: #64809B;
        font-size: 11px;
        line-height: 1.6;
    }

    .form-section {
        padding: 24px;
        margin-bottom: 22px;
    }

    .form-section-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 19px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--border);
    }

    .form-section-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: var(--primary-dark);
        background: var(--primary-light);
    }

    .form-section-header h2 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
    }

    .form-section-header p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        min-width: 0;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .required {
        color: var(--danger);
    }

    .textarea-control {
        min-height: 95px;
        resize: vertical;
        line-height: 1.6;
    }

    .readonly-input {
        background: #F1F4F8 !important;
        color: var(--text-muted) !important;
        cursor: not-allowed;
    }

    .field-hint {
        display: block;
        margin-top: 7px;
        color: var(--text-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .field-error {
        display: block;
        margin-top: 7px;
        color: var(--danger);
        font-size: 11px;
    }

    .is-invalid {
        border-color: var(--danger) !important;
    }

    .logo-upload-section {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 18px;
        margin-bottom: 25px;
        border: 1px dashed var(--border);
        border-radius: 13px;
        background: #FAFCFF;
    }

    .logo-preview-wrapper {
        width: 120px;
        height: 120px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 14px;
        background: var(--primary-light);
    }

    .logo-preview-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .logo-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: var(--primary-dark);
        font-size: 11px;
        font-weight: 800;
    }

    .logo-upload-content {
        min-width: 0;
    }

    .logo-upload-content p {
        margin: 6px 0 12px;
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .upload-button {
        cursor: pointer;
    }

    .hidden {
        display: none !important;
    }

    .file-name {
        display: block;
        margin-top: 8px;
        color: var(--success);
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .operational-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        margin-top: 20px;
        border-radius: 10px;
        color: #82621D;
        background: #FFF8E9;
    }

    .operational-note p {
        margin: 0;
        font-size: 11px;
        line-height: 1.6;
    }

    .form-action-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 22px 24px;
        margin-bottom: 25px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: var(--surface);
    }

    .form-action-card h3 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 14px;
        font-weight: 800;
    }

    .form-action-card p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
    }

    .form-action-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    @media (max-width: 700px) {
        .form-section {
            padding: 17px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .full-width {
            grid-column: auto;
        }

        .logo-upload-section {
            align-items: flex-start;
            flex-direction: column;
        }

        .form-action-card {
            align-items: stretch;
            flex-direction: column;
            padding: 18px;
        }

        .form-action-buttons {
            width: 100%;
        }

        .form-action-buttons .btn {
            flex: 1;
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const logoInput = document.getElementById('logo');
        const logoPreview = document.getElementById('logoPreview');
        const logoPlaceholder = document.getElementById('logoPlaceholder');
        const logoFileName = document.getElementById('logoFileName');
        const form = document.getElementById('profileEditForm');
        const saveButton = document.getElementById('saveProfileButton');

        let previewUrl = null;

        if (logoInput) {
            logoInput.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) {
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    alert('Format logo harus JPG, PNG, atau WEBP.');
                    this.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran logo maksimal 2 MB.');
                    this.value = '';
                    return;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(file);

                logoPreview.src = previewUrl;
                logoPreview.classList.remove('hidden');
                logoPlaceholder.classList.add('hidden');

                logoFileName.textContent = file.name;
            });
        }

        if (form && saveButton) {
            form.addEventListener('submit', function () {
                saveButton.disabled = true;
                saveButton.innerHTML = 'Menyimpan...';
            });
        }
    });
</script>
@endpush
