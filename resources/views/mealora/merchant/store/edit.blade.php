
@extends('mealora.merchant.layouts.app')

@section('title', 'Pengaturan Toko')
@section('page-title', 'Pengaturan Toko')
@section('page-subtitle', 'Kelola informasi dan operasional toko MEALORA Anda.')

@section('content')

@php
    $merchant = $merchant ?? auth()->user()?->merchant;

    $logoUrl = $merchant?->logo
        ? asset('storage/' . $merchant->logo)
        : null;

    $bannerUrl = $merchant?->banner
        ? asset('storage/' . $merchant->banner)
        : null;

    $openingTime = $merchant?->opening_time
        ? \Illuminate\Support\Carbon::parse($merchant->opening_time)->format('H:i')
        : '';

    $closingTime = $merchant?->closing_time
        ? \Illuminate\Support\Carbon::parse($merchant->closing_time)->format('H:i')
        : '';
@endphp

{{-- HEADER --}}
<div class="page-header">
    <div>
        <h1 class="page-title">Pengaturan Toko</h1>
        <p class="page-description">
            Atur identitas, informasi, dan jam operasional toko Anda.
        </p>
    </div>

    <div class="page-actions">
        <a href="{{ route('merchant.profile.index') }}" class="btn btn-secondary">
            <icon name="arrow-left" />
            Kembali ke Profil
        </a>
    </div>
</div>

{{-- INFORMASI --}}
<div class="store-info-alert">
    <div class="store-alert-icon">
        <icon name="info" />
    </div>
    <div>
        <strong>Pengaturan Informasi Toko</strong>
        <p>
            Informasi yang Anda perbarui akan digunakan sebagai identitas
            toko dan ditampilkan kepada pelanggan MEALORA.
        </p>
    </div>
</div>

<form
    action="{{ route('merchant.store.update') }}"
    method="POST"
    enctype="multipart/form-data"
    id="storeSettingsForm"
>
    @csrf
    @method('PUT')

    {{-- IDENTITAS TOKO --}}
    <div class="merchant-card store-form-card">

        <div class="store-form-heading">
            <div class="store-heading-icon">
                <icon name="store" />
            </div>
            <div>
                <h2>Identitas Toko</h2>
                <p>Atur nama dan deskripsi toko Anda.</p>
            </div>
        </div>

        <div class="form-group">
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

        <div class="form-group">
            <label for="description" class="form-label">
                Deskripsi Toko
            </label>

            <textarea
                name="description"
                id="description"
                rows="4"
                class="form-control textarea-control @error('description') is-invalid @enderror"
                placeholder="Ceritakan tentang toko, produk, dan keunggulan Anda..."
            >{{ old('description', $merchant?->description) }}</textarea>

            @error('description')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

    </div>

    {{-- LOGO DAN BANNER --}}
    <div class="merchant-card store-form-card">

        <div class="store-form-heading">
            <div class="store-heading-icon">
                <icon name="image" />
            </div>
            <div>
                <h2>Foto dan Identitas Visual</h2>
                <p>Atur logo dan banner untuk mempercantik tampilan toko.</p>
            </div>
        </div>

        {{-- LOGO --}}
        <div class="upload-section">
            <div class="upload-preview logo-preview">
                <img
                    id="logoPreview"
                    src="{{ $logoUrl ?? '' }}"
                    alt="Logo toko"
                    class="{{ $logoUrl ? '' : 'hidden' }}"
                >

                <div
                    id="logoPlaceholder"
                    class="{{ $logoUrl ? 'hidden' : '' }} preview-placeholder"
                >
                    <icon name="store" size="2xl" />
                    <span>Logo Toko</span>
                </div>
            </div>

            <div class="upload-description">
                <h3>Logo Toko</h3>
                <p>
                    Gunakan logo yang mudah dikenali oleh pelanggan.
                    Disarankan menggunakan gambar persegi.
                </p>

                <label for="logo" class="btn btn-secondary upload-label">
                    <icon name="upload" />
                    Unggah Logo
                </label>

                <input
                    type="file"
                    name="logo"
                    id="logo"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="hidden"
                >

                <small>JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>

                <span id="logoFileName" class="file-name"></span>

                @error('logo')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="upload-divider"></div>

        {{-- BANNER --}}
        <div class="banner-preview-wrapper">
            <img
                id="bannerPreview"
                src="{{ $bannerUrl ?? '' }}"
                alt="Banner toko"
                class="{{ $bannerUrl ? '' : 'hidden' }}"
            >

            <div
                id="bannerPlaceholder"
                class="{{ $bannerUrl ? 'hidden' : '' }} banner-placeholder"
            >
                <icon name="image" size="2xl" />
                <span>Banner Toko</span>
            </div>
        </div>

        <div class="banner-upload-content">
            <div>
                <h3>Banner Toko</h3>
                <p>
                    Gunakan gambar horizontal yang menggambarkan identitas
                    atau suasana toko Anda.
                </p>
            </div>

            <div>
                <label for="banner" class="btn btn-secondary upload-label">
                    <icon name="upload" />
                    Unggah Banner
                </label>

                <input
                    type="file"
                    name="banner"
                    id="banner"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="hidden"
                >

                <small>JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                <span id="bannerFileName" class="file-name"></span>

                @error('banner')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

    </div>

    {{-- KONTAK DAN ALAMAT --}}
    <div class="merchant-card store-form-card">

        <div class="store-form-heading">
            <div class="store-heading-icon">
                <icon name="map-pin" />
            </div>
            <div>
                <h2>Kontak dan Lokasi</h2>
                <p>Informasi kontak dan lokasi fisik toko Anda.</p>
            </div>
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label for="phone" class="form-label">
                    Nomor Telepon Toko
                </label>

                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $merchant?->phone) }}"
                    placeholder="Contoh: 081234567890"
                    maxlength="20"
                >

                @error('phone')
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
                    placeholder="Masukkan kota"
                    maxlength="100"
                    required
                >

                @error('city')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full-width">
                <label for="address" class="form-label">
                    Alamat Lengkap <span class="required">*</span>
                </label>

                <textarea
                    name="address"
                    id="address"
                    rows="3"
                    class="form-control textarea-control @error('address') is-invalid @enderror"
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
    <div class="merchant-card store-form-card">

        <div class="store-form-heading">
            <div class="store-heading-icon">
                <icon name="clock" />
            </div>
            <div>
                <h2>Jam Operasional</h2>
                <p>Atur waktu pelayanan toko setiap harinya.</p>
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
                Jam operasional digunakan sebagai informasi bagi pelanggan.
                Pastikan waktu yang dimasukkan sesuai dengan jadwal toko.
            </p>
        </div>
    </div>

    {{-- STATUS TOKO --}}
    <div class="merchant-card store-form-card">

        <div class="store-form-heading">
            <div class="store-heading-icon">
                <icon name="power" />
            </div>
            <div>
                <h2>Status Operasional Toko</h2>
                <p>Atur apakah toko menerima pesanan saat ini.</p>
            </div>
        </div>

        <label class="store-toggle-card" for="is_open">
            <div class="store-toggle-information">
                <div class="toggle-icon">
                    <icon name="store" />
                </div>

                <div>
                    <strong>Aktifkan Penerimaan Pesanan</strong>
                    <p>
                        Jika diaktifkan, toko dapat ditampilkan sebagai
                        toko yang sedang buka.
                    </p>
                </div>
            </div>

            <div class="toggle-control">
                <input
                    type="checkbox"
                    name="is_open"
                    id="is_open"
                    value="1"
                    {{ old('is_open', $merchant?->is_open) ? 'checked' : '' }}
                >

                <span class="toggle-slider"></span>
            </div>
        </label>

        <div class="store-status-note">
            <icon name="shield-check" />
            <p>
                Pengaturan buka/tutup toko berbeda dari status verifikasi
                merchant. Toko yang belum terverifikasi tetap mengikuti
                ketentuan akses sistem MEALORA.
            </p>
        </div>
    </div>

    {{-- KOORDINAT LOKASI --}}
    <div class="merchant-card store-form-card">

        <div class="store-form-heading">
            <div class="store-heading-icon">
                <icon name="map" />
            </div>
            <div>
                <h2>Koordinat Lokasi</h2>
                <p>Informasi koordinat geografis toko (opsional).</p>
            </div>
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label for="latitude" class="form-label">
                    Latitude
                </label>

                <input
                    type="number"
                    name="latitude"
                    id="latitude"
                    class="form-control @error('latitude') is-invalid @enderror"
                    value="{{ old('latitude', $merchant?->latitude) }}"
                    placeholder="-6.2000000"
                    step="any"
                    min="-90"
                    max="90"
                >

                @error('latitude')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="longitude" class="form-label">
                    Longitude
                </label>

                <input
                    type="number"
                    name="longitude"
                    id="longitude"
                    class="form-control @error('longitude') is-invalid @enderror"
                    value="{{ old('longitude', $merchant?->longitude) }}"
                    placeholder="106.8166667"
                    step="any"
                    min="-180"
                    max="180"
                >

                @error('longitude')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="operational-note">
            <icon name="info" />
            <p>
                Koordinat dapat digunakan untuk membantu menentukan lokasi
                toko. Kosongkan jika belum memiliki informasi koordinat.
            </p>
        </div>
    </div>

    {{-- TOMBOL SIMPAN --}}
    <div class="store-form-actions">
        <div>
            <h3>Simpan Pengaturan Toko</h3>
            <p>Periksa kembali perubahan sebelum menyimpan.</p>
        </div>

        <div class="action-buttons">
            <a
                href="{{ route('merchant.profile.index') }}"
                class="btn btn-secondary"
            >
                Batal
            </a>

            <button type="submit" class="btn btn-primary" id="saveStoreButton">
                <icon name="save" />
                Simpan Perubahan
            </button>
        </div>
    </div>

</form>

@endsection

@push('styles')
<style>
    .store-info-alert {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px 20px;
        margin-bottom: 22px;
        border: 1px solid #CFE5FB;
        border-radius: 13px;
        background: #EFF7FF;
    }

    .store-alert-icon {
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

    .store-info-alert strong {
        display: block;
        margin-bottom: 5px;
        color: #245789;
        font-size: 13px;
    }

    .store-info-alert p {
        margin: 0;
        color: #64809B;
        font-size: 11px;
        line-height: 1.6;
    }

    .store-form-card {
        padding: 24px;
        margin-bottom: 22px;
    }

    .store-form-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 18px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--border);
    }

    .store-heading-icon {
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

    .store-form-heading h2 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
    }

    .store-form-heading p {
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
        margin-bottom: 20px;
    }

    .form-grid .form-group {
        margin-bottom: 0;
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

    .field-error {
        display: block;
        margin-top: 7px;
        color: var(--danger);
        font-size: 11px;
    }

    .is-invalid {
        border-color: var(--danger) !important;
    }

    .upload-section {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 18px;
        border: 1px dashed var(--border);
        border-radius: 13px;
        background: #FAFCFF;
    }

    .upload-preview {
        width: 120px;
        height: 120px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 14px;
        background: var(--primary-light);
    }

    .upload-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .preview-placeholder {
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

    .upload-description {
        min-width: 0;
    }

    .upload-description h3,
    .banner-upload-content h3 {
        margin-bottom: 7px;
        color: var(--navy);
        font-size: 13px;
        font-weight: 800;
    }

    .upload-description p,
    .banner-upload-content p {
        margin-bottom: 12px;
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .upload-label {
        cursor: pointer;
    }

    .upload-description small,
    .banner-upload-content small {
        display: block;
        margin-top: 8px;
        color: var(--text-muted);
        font-size: 10px;
    }

    .file-name {
        display: block;
        margin-top: 7px;
        color: var(--success);
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .upload-divider {
        height: 1px;
        margin: 23px 0;
        background: var(--border);
    }

    .banner-preview-wrapper {
        width: 100%;
        height: 190px;
        overflow: hidden;
        border-radius: 13px;
        background: var(--primary-light);
    }

    .banner-preview-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .banner-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: var(--primary-dark);
        font-size: 12px;
        font-weight: 800;
        background: linear-gradient(135deg, #EAF4FF, #D5E9FC);
    }

    .banner-upload-content {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        padding-top: 16px;
    }

    .operational-note,
    .store-status-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        margin-top: 20px;
        border-radius: 10px;
        color: #82621D;
        background: #FFF8E9;
    }

    .operational-note p,
    .store-status-note p {
        margin: 0;
        font-size: 11px;
        line-height: 1.6;
    }

    .store-toggle-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 13px;
        cursor: pointer;
    }

    .store-toggle-information {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .toggle-icon {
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

    .store-toggle-information strong {
        display: block;
        margin-bottom: 5px;
        color: var(--navy);
        font-size: 12px;
    }

    .store-toggle-information p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .toggle-control {
        position: relative;
        width: 48px;
        height: 27px;
        flex-shrink: 0;
    }

    .toggle-control input {
        width: 0;
        height: 0;
        opacity: 0;
    }

    .toggle-slider {
        position: absolute;
        inset: 0;
        border-radius: 30px;
        background: #CCD5E0;
        transition: .2s;
        cursor: pointer;
    }

    .toggle-slider::before {
        content: "";
        position: absolute;
        width: 19px;
        height: 19px;
        left: 4px;
        top: 4px;
        border-radius: 50%;
        background: white;
        transition: .2s;
    }

    .toggle-control input:checked + .toggle-slider {
        background: var(--primary);
    }

    .toggle-control input:checked + .toggle-slider::before {
        transform: translateX(21px);
    }

    .toggle-control input:focus-visible + .toggle-slider {
        outline: 3px solid rgba(57,143,224,.25);
    }

    .store-form-actions {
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

    .store-form-actions h3 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 14px;
        font-weight: 800;
    }

    .store-form-actions p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .hidden {
        display: none !important;
    }

    @media (max-width: 700px) {
        .store-form-card {
            padding: 17px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .full-width {
            grid-column: auto;
        }

        .upload-section {
            align-items: flex-start;
            flex-direction: column;
        }

        .banner-upload-content {
            flex-direction: column;
        }

        .store-toggle-card {
            align-items: flex-start;
        }

        .store-form-actions {
            align-items: stretch;
            flex-direction: column;
            padding: 18px;
        }

        .action-buttons {
            width: 100%;
        }

        .action-buttons .btn {
            flex: 1;
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        function setupImagePreview(inputId, previewId, placeholderId, fileNameId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            const placeholder = document.getElementById(placeholderId);
            const fileName = document.getElementById(fileNameId);

            if (!input || !preview || !placeholder) {
                return;
            }

            let previewUrl = null;

            input.addEventListener('change', function () {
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
                    alert('Format gambar harus JPG, PNG, atau WEBP.');
                    this.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 2 MB.');
                    this.value = '';
                    return;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(file);

                preview.src = previewUrl;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');

                if (fileName) {
                    fileName.textContent = file.name;
                }
            });
        }

        setupImagePreview(
            'logo',
            'logoPreview',
            'logoPlaceholder',
            'logoFileName'
        );

        setupImagePreview(
            'banner',
            'bannerPreview',
            'bannerPlaceholder',
            'bannerFileName'
        );

        const form = document.getElementById('storeSettingsForm');
        const saveButton = document.getElementById('saveStoreButton');

        if (form && saveButton) {
            form.addEventListener('submit', function () {
                saveButton.disabled = true;
                saveButton.textContent = 'Menyimpan...';
            });
        }

    });
</script>
@endpush
