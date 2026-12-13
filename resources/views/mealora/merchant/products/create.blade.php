
@extends('mealora.merchant.layouts.app')

@section('title', 'Tambah Menu | MEALORA')
@section('page-title', 'Tambah Menu Baru')
@section('page-subtitle', 'Tambahkan produk makanan atau minuman ke toko MEALORA.')

@section('content')

@php
    $categoryOptions = ['Makanan', 'Minuman', 'Snack', 'Dessert'];
    $selectedCategory = old('category');
@endphp

<div class="create-product-page">

    {{-- PAGE INTRO --}}
    <div class="create-product-hero">
        <div class="hero-content">
            <div class="hero-eyebrow">
                <span></span>
                PRODUCT MANAGEMENT
            </div>

            <h2>Tambahkan Menu Baru</h2>

            <p>
                Lengkapi informasi produk agar pelanggan dapat menemukan
                dan memesan menu dari tokomu.
            </p>
        </div>

        <div class="hero-decoration">
            <div class="hero-decoration-circle">
                <span>🍽️</span>
            </div>
            <div class="hero-decoration-small">MEALORA</div>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="create-alert">
            <div class="create-alert-icon">!</div>
            <div>
                <strong>Periksa kembali data produk</strong>
                <p>Ada beberapa informasi yang belum sesuai.</p>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="create-alert">
            <div class="create-alert-icon">!</div>
            <div>
                <strong>Produk belum dapat disimpan</strong>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- FORM CARD --}}
    <section class="create-form-card">

        <div class="form-card-heading">
            <div class="form-heading-icon">▦</div>
            <div>
                <h3>Informasi Produk</h3>
                <p>Masukkan informasi produk dengan lengkap dan benar.</p>
            </div>
        </div>

        <form
            action="{{ route('merchant.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
            id="createProductForm"
        >
            @csrf

            {{-- SECTION 1: BASIC INFORMATION --}}
            <div class="form-section">

                <div class="form-section-heading">
                    <span class="section-number">01</span>
                    <div>
                        <h4>Informasi Dasar</h4>
                        <p>Nama dan deskripsi produk yang akan ditampilkan.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">
                        Nama Produk <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Mie Ayam Spesial"
                        maxlength="255"
                        required
                    >

                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    <small class="field-help">
                        Gunakan nama yang jelas dan mudah dikenali pelanggan.
                    </small>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Produk</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Jelaskan bahan, rasa, ukuran, atau keunggulan produk..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    <small class="field-help">
                        Deskripsi yang informatif membantu pelanggan memahami produk.
                    </small>
                </div>

            </div>

            <div class="form-divider"></div>

            {{-- SECTION 2: PRICE AND STOCK --}}
            <div class="form-section">

                <div class="form-section-heading">
                    <span class="section-number">02</span>
                    <div>
                        <h4>Harga dan Persediaan</h4>
                        <p>Atur harga jual dan jumlah stok produk.</p>
                    </div>
                </div>

                <div class="form-grid-two">

                    <div class="form-group">
                        <label for="price">
                            Harga Produk <span class="required">*</span>
                        </label>

                        <div class="input-with-prefix">
                            <span>Rp</span>
                            <input
                                type="number"
                                id="price"
                                name="price"
                                min="0"
                                step="1"
                                value="{{ old('price') }}"
                                placeholder="15000"
                                required
                            >
                        </div>

                        @error('price')
                            <small class="field-error">{{ $message }}</small>
                        @enderror

                        <small class="field-help">
                            Masukkan harga dalam rupiah tanpa tanda titik.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="stock">
                            Jumlah Stok <span class="required">*</span>
                        </label>

                        <div class="input-with-suffix">
                            <input
                                type="number"
                                id="stock"
                                name="stock"
                                min="0"
                                step="1"
                                value="{{ old('stock', 0) }}"
                                placeholder="0"
                                required
                            >
                            <span>Unit</span>
                        </div>

                        @error('stock')
                            <small class="field-error">{{ $message }}</small>
                        @enderror

                        <small class="field-help">
                            Masukkan jumlah produk yang tersedia.
                        </small>
                    </div>

                </div>

            </div>

            <div class="form-divider"></div>

            {{-- SECTION 3: CATEGORY --}}
            <div class="form-section">

                <div class="form-section-heading">
                    <span class="section-number">03</span>
                    <div>
                        <h4>Kategori Produk</h4>
                        <p>Pilih kategori yang sesuai dengan produk.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="category">
                        Kategori <span class="required">*</span>
                    </label>

                    <select id="category" name="category" required>
                        <option value="">Pilih kategori produk</option>

                        @foreach($categoryOptions as $category)
                            <option
                                value="{{ $category }}"
                                @selected($selectedCategory === $category)
                            >
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    @error('category')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    <small class="field-help">
                        Kategori digunakan untuk mengelompokkan produk di toko.
                    </small>
                </div>

            </div>

            <div class="form-divider"></div>

            {{-- SECTION 4: PRODUCT IMAGE --}}
            <div class="form-section">

                <div class="form-section-heading">
                    <span class="section-number">04</span>
                    <div>
                        <h4>Foto Produk</h4>
                        <p>Tambahkan foto agar tampilan produk lebih menarik.</p>
                    </div>
                </div>

                <div class="image-upload-layout">

                    <div class="image-preview-box" id="imagePreviewBox">
                        <div class="image-preview-placeholder" id="imagePlaceholder">
                            <span>🍽️</span>
                            <strong>Preview Foto</strong>
                            <small>Foto produk akan tampil di sini</small>
                        </div>

                        <img
                            src=""
                            alt="Preview produk"
                            id="imagePreview"
                            style="display:none;"
                        >
                    </div>

                    <div class="image-upload-content">
                        <label for="image" class="upload-label">
                            Pilih Foto Produk
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >

                        @error('image')
                            <small class="field-error">{{ $message }}</small>
                        @enderror

                        <div class="upload-guidelines">
                            <strong>Ketentuan foto:</strong>
                            <ul>
                                <li>Format JPG, JPEG, PNG, atau WEBP.</li>
                                <li>Ukuran maksimal 2 MB.</li>
                                <li>Gunakan foto produk yang jelas.</li>
                                <li>Disarankan menggunakan foto persegi.</li>
                            </ul>
                        </div>

                        <button
                            type="button"
                            class="remove-image-button"
                            id="removeImageButton"
                            style="display:none;"
                        >
                            Hapus Foto
                        </button>
                    </div>

                </div>

            </div>

            <div class="form-divider"></div>

            {{-- SECTION 5: AVAILABILITY --}}
            <div class="form-section">

                <div class="form-section-heading">
                    <span class="section-number">05</span>
                    <div>
                        <h4>Pengaturan Produk</h4>
                        <p>Atur apakah produk dapat dipesan pelanggan.</p>
                    </div>
                </div>

                <div class="availability-setting">

                    <div class="availability-setting-text">
                        <div class="availability-setting-icon">✓</div>
                        <div>
                            <strong>Produk tersedia untuk dipesan</strong>
                            <p>
                                Aktifkan agar produk dapat ditampilkan sebagai
                                produk yang tersedia di toko.
                            </p>
                        </div>
                    </div>

                    <label class="switch">
                        <input
                            type="checkbox"
                            name="is_available"
                            value="1"
                            id="is_available"
                            @checked((bool) old('is_available', true))
                        >
                        <span class="switch-slider"></span>
                    </label>

                </div>

                <small class="field-help availability-help">
                    Produk dengan stok 0 tetap tidak dapat dipesan meskipun status ini aktif.
                </small>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="form-actions">

                <a
                    href="{{ route('merchant.products.index') }}"
                    class="btn-cancel"
                >
                    <span>←</span>
                    Kembali
                </a>

                <button
                    type="submit"
                    class="btn-save-product"
                    id="saveProductButton"
                >
                    <span>✓</span>
                    Simpan Produk
                </button>

            </div>

        </form>

    </section>

    {{-- BOTTOM NOTE --}}
    <div class="create-product-note">
        <div class="note-icon">ⓘ</div>
        <div>
            <strong>Periksa kembali sebelum menyimpan</strong>
            <p>
                Pastikan nama produk, harga, kategori, stok, dan foto sudah benar.
                Informasi tersebut akan digunakan dalam katalog menu MEALORA.
            </p>
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    .create-product-page {
        max-width: 1250px;
        margin: 0 auto;
    }

    /* HERO */
    .create-product-hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        min-height: 150px;
        padding: 25px 30px;
        margin-bottom: 22px;
        border-radius: 18px;
        color: white;
        background: linear-gradient(110deg, #173B68, #246DB5, #398FE0);
        position: relative;
        overflow: hidden;
    }

    .create-product-hero::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: 100px;
        top: -170px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 50%;
        box-shadow: 0 0 0 35px rgba(255,255,255,.04),
                    0 0 0 70px rgba(255,255,255,.025);
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #CBE8FF;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
    }

    .hero-eyebrow span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #70D5FF;
        box-shadow: 0 0 10px #70D5FF;
    }

    .create-product-hero h2 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .create-product-hero p {
        max-width: 600px;
        color: #D9ECFF;
        font-size: 11px;
        line-height: 1.7;
    }

    .hero-decoration {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
        text-align: center;
    }

    .hero-decoration-circle {
        width: 78px;
        height: 78px;
        display: grid;
        place-items: center;
        margin: 0 auto 7px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 24px;
        background: rgba(255,255,255,.15);
        box-shadow: 0 8px 25px rgba(12,40,75,.12);
        backdrop-filter: blur(8px);
    }

    .hero-decoration-circle span {
        font-size: 36px;
    }

    .hero-decoration-small {
        color: #D9ECFF;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    /* ALERT */
    .create-alert {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 16px;
        margin-bottom: 20px;
        border: 1px solid #FFDCDD;
        border-radius: 12px;
        background: #FFF3F4;
        color: #B83E4C;
    }

    .create-alert-icon {
        width: 27px;
        height: 27px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #FFE0E3;
        font-weight: 900;
    }

    .create-alert strong {
        display: block;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .create-alert p,
    .create-alert li {
        font-size: 10px;
        line-height: 1.7;
    }

    .create-alert ul {
        padding-left: 17px;
        margin-top: 5px;
    }

    /* FORM CARD */
    .create-form-card {
        padding: 28px 32px;
        background: white;
        border: 1px solid #E8EEF7;
        border-radius: 17px;
        box-shadow: 0 7px 24px rgba(23,59,104,.045);
    }

    .form-card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 23px;
        border-bottom: 1px solid #EDF1F6;
    }

    .form-heading-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 13px;
        background: #EAF4FF;
        color: #246DB5;
        font-size: 22px;
    }

    .form-card-heading h3 {
        color: #173B68;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .form-card-heading p {
        color: #91A0B4;
        font-size: 10px;
    }

    /* FORM SECTIONS */
    .form-section {
        padding: 24px 0;
    }

    .form-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .section-number {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 10px;
        background: #EAF4FF;
        color: #246DB5;
        font-size: 11px;
        font-weight: 900;
    }

    .form-section-heading h4 {
        color: #29496E;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .form-section-heading p {
        color: #91A0B4;
        font-size: 9px;
    }

    .form-divider {
        height: 1px;
        background: #EDF1F6;
    }

    /* INPUTS */
    .form-group {
        margin-bottom: 19px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-group label,
    .upload-label {
        display: block;
        color: #29496E;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .required {
        color: #D94B5A;
    }

    .form-group input:not([type="checkbox"]):not([type="file"]),
    .form-group textarea,
    .form-group select {
        width: 100%;
        min-height: 44px;
        padding: 12px 14px;
        border: 1px solid #E1EAF4;
        border-radius: 9px;
        outline: none;
        background: #FBFCFE;
        color: #29496E;
        font-family: inherit;
        font-size: 11px;
        transition: .2s;
    }

    .form-group textarea {
        min-height: 115px;
        resize: vertical;
        line-height: 1.7;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #398FE0;
        background: white;
        box-shadow: 0 0 0 3px rgba(57,143,224,.09);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #A5B1C0;
    }

    .form-grid-two {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .input-with-prefix,
    .input-with-suffix {
        display: flex;
        align-items: center;
        min-height: 44px;
        overflow: hidden;
        border: 1px solid #E1EAF4;
        border-radius: 9px;
        background: #FBFCFE;
        transition: .2s;
    }

    .input-with-prefix:focus-within,
    .input-with-suffix:focus-within {
        border-color: #398FE0;
        background: white;
        box-shadow: 0 0 0 3px rgba(57,143,224,.09);
    }

    .input-with-prefix > span,
    .input-with-suffix > span {
        padding: 0 13px;
        color: #7189A3;
        font-size: 11px;
        font-weight: 800;
    }

    .input-with-prefix input,
    .input-with-suffix input {
        width: 100%;
        min-width: 0;
        height: 43px;
        padding: 0 12px;
        border: none;
        outline: none;
        background: transparent;
        color: #29496E;
        font-family: inherit;
        font-size: 11px;
    }

    .input-with-prefix input:focus,
    .input-with-suffix input:focus {
        box-shadow: none;
    }

    .field-help {
        display: block;
        margin-top: 7px;
        color: #91A0B4;
        font-size: 9px;
        line-height: 1.6;
    }

    .field-error {
        display: block;
        margin-top: 7px;
        color: #D94B5A;
        font-size: 10px;
        font-weight: 600;
    }

    /* IMAGE UPLOAD */
    .image-upload-layout {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        gap: 23px;
        align-items: start;
    }

    .image-preview-box {
        height: 190px;
        overflow: hidden;
        display: grid;
        place-items: center;
        border: 1px dashed #BFD8F0;
        border-radius: 13px;
        background: linear-gradient(145deg, #F3F8FE, #EAF4FF);
    }

    .image-preview-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 7px;
        color: #398FE0;
        text-align: center;
    }

    .image-preview-placeholder span {
        font-size: 37px;
    }

    .image-preview-placeholder strong {
        font-size: 10px;
    }

    .image-preview-placeholder small {
        color: #91A0B4;
        font-size: 8px;
    }

    #imagePreview {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-upload-content {
        min-width: 0;
    }

    .image-upload-content input[type="file"] {
        display: block;
        width: 100%;
        padding: 9px;
        border: 1px solid #E1EAF4;
        border-radius: 9px;
        background: #FBFCFE;
        color: #7189A3;
        font-family: inherit;
        font-size: 10px;
    }

    .image-upload-content input[type="file"]::file-selector-button {
        margin-right: 10px;
        padding: 8px 12px;
        border: none;
        border-radius: 7px;
        background: #EAF4FF;
        color: #246DB5;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .upload-guidelines {
        padding: 13px;
        margin-top: 13px;
        border-radius: 9px;
        background: #F6F9FE;
    }

    .upload-guidelines strong {
        color: #526783;
        font-size: 10px;
    }

    .upload-guidelines ul {
        padding-left: 16px;
        margin-top: 7px;
        color: #91A0B4;
        font-size: 9px;
        line-height: 1.9;
    }

    .remove-image-button {
        margin-top: 11px;
        padding: 8px 12px;
        border: 1px solid #FFDCDD;
        border-radius: 7px;
        background: #FFF0F1;
        color: #C54E5A;
        font-size: 9px;
        font-weight: 800;
        cursor: pointer;
    }

    /* AVAILABILITY */
    .availability-setting {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 17px;
        border: 1px solid #DCEAF8;
        border-radius: 12px;
        background: #F7FAFE;
    }

    .availability-setting-text {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .availability-setting-icon {
        width: 37px;
        height: 37px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 10px;
        background: #E7FAF0;
        color: #168653;
        font-size: 17px;
        font-weight: 900;
    }

    .availability-setting-text strong {
        display: block;
        color: #29496E;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .availability-setting-text p {
        max-width: 500px;
        color: #91A0B4;
        font-size: 9px;
        line-height: 1.6;
    }

    .availability-help {
        margin-top: 9px;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 43px;
        height: 24px;
        flex-shrink: 0;
    }

    .switch input {
        width: 0;
        height: 0;
        opacity: 0;
    }

    .switch-slider {
        position: absolute;
        inset: 0;
        border-radius: 30px;
        background: #C9D4E1;
        cursor: pointer;
        transition: .25s;
    }

    .switch-slider::before {
        content: "";
        position: absolute;
        width: 18px;
        height: 18px;
        left: 3px;
        top: 3px;
        border-radius: 50%;
        background: white;
        box-shadow: 0 2px 5px rgba(0,0,0,.12);
        transition: .25s;
    }

    .switch input:checked + .switch-slider {
        background: #398FE0;
    }

    .switch input:checked + .switch-slider::before {
        transform: translateX(19px);
    }

    /* ACTIONS */
    .form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 11px;
        padding-top: 23px;
        border-top: 1px solid #EDF1F6;
    }

    .btn-cancel,
    .btn-save-product {
        min-height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 0 19px;
        border: none;
        border-radius: 9px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cancel {
        background: #EDF3F9;
        color: #71849B;
    }

    .btn-cancel:hover {
        background: #E1EAF4;
    }

    .btn-save-product {
        min-width: 155px;
        color: white;
        background: linear-gradient(100deg, #246DB5, #398FE0);
        box-shadow: 0 6px 15px rgba(36,109,181,.17);
    }

    .btn-save-product:hover {
        transform: translateY(-2px);
        box-shadow: 0 9px 20px rgba(36,109,181,.23);
    }

    .btn-save-product:disabled {
        opacity: .65;
        cursor: not-allowed;
        transform: none;
    }

    /* NOTE */
    .create-product-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        margin-top: 18px;
        border: 1px solid #D5E8FA;
        border-radius: 11px;
        background: #EAF4FF;
    }

    .note-icon {
        color: #246DB5;
        font-size: 18px;
        font-weight: 800;
    }

    .create-product-note strong {
        display: block;
        color: #246DB5;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .create-product-note p {
        color: #6482A2;
        font-size: 9px;
        line-height: 1.7;
    }

    /* DESKTOP WIDTH ADJUSTMENT */
    @media (max-width: 1100px) {
        .create-form-card {
            padding: 24px;
        }

        .image-upload-layout {
            grid-template-columns: 180px minmax(0, 1fr);
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const imagePlaceholder = document.getElementById('imagePlaceholder');
        const removeImageButton = document.getElementById('removeImageButton');
        const form = document.getElementById('createProductForm');
        const saveButton = document.getElementById('saveProductButton');

        let previewUrl = null;

        if (imageInput) {
            imageInput.addEventListener('change', function () {
                const file = this.files && this.files[0];

                if (!file) {
                    clearPreview();
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                    this.value = '';
                    clearPreview();
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran foto maksimal 2 MB.');
                    this.value = '';
                    clearPreview();
                    return;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(file);

                imagePreview.src = previewUrl;
                imagePreview.style.display = 'block';
                imagePlaceholder.style.display = 'none';
                removeImageButton.style.display = 'inline-flex';
            });
        }

        function clearPreview() {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            imagePreview.src = '';
            imagePreview.style.display = 'none';
            imagePlaceholder.style.display = 'flex';
            removeImageButton.style.display = 'none';
        }

        if (removeImageButton) {
            removeImageButton.addEventListener('click', function () {
                imageInput.value = '';
                clearPreview();
            });
        }

        if (form && saveButton) {
            form.addEventListener('submit', function () {
                if (!form.checkValidity()) {
                    return;
                }

                saveButton.disabled = true;
                saveButton.innerHTML = '<span>...</span> Menyimpan Produk';
            });
        }
    });
</script>
@endpush
