
@extends('mealora.merchant.layouts.app')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu')
@section('page-subtitle', 'Perbarui informasi produk yang tersedia di toko MEALORA.')

@section('content')

@php
    $currentImage = $product->image
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($product->image)
        : null;

    $categories = ['Makanan', 'Minuman', 'Snack', 'Dessert'];
@endphp

<div class="page-header">
    <div>
        <h2 class="page-title">Edit Informasi Produk</h2>
        <p class="page-description">
            Perbarui detail menu agar informasi produk di toko selalu akurat.
        </p>
    </div>

    <div class="page-actions">
        <a href="{{ route('merchant.products.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Daftar Menu
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <div>
            <strong>Data belum berhasil disimpan.</strong>
            <p>Silakan periksa kembali bagian berikut:</p>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="merchant-card product-edit-card">
    <div class="merchant-card-header">
        <div>
            <h3>Edit Produk</h3>
            <p>Ubah informasi produk sesuai kebutuhan toko kamu.</p>
        </div>

        <span class="status-badge status-info">
            <i class="fa-solid fa-pen-to-square"></i>
            Mode Edit
        </span>
    </div>

    <form
        action="{{ route('merchant.products.update', $product->id) }}"
        method="POST"
        enctype="multipart/form-data"
        id="editProductForm"
    >
        @csrf
        @method('PUT')

        <div class="form-section">
            <div class="form-section-heading">
                <div class="section-icon">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <div>
                    <h4>Informasi Produk</h4>
                    <p>Informasi dasar mengenai menu yang dijual.</p>
                </div>
            </div>

            <div class="form-group">
                <label for="name" class="form-label">
                    Nama Produk <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $product->name) }}"
                    placeholder="Contoh: Nasi Goreng Spesial"
                    maxlength="255"
                    required
                >

                @error('name')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">
                    Deskripsi Produk
                </label>

                <textarea
                    id="description"
                    name="description"
                    class="form-control @error('description') is-invalid @enderror"
                    rows="5"
                    placeholder="Jelaskan bahan, rasa, ukuran, atau keunggulan produk..."
                >{{ old('description', $product->description) }}</textarea>

                @error('description')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price" class="form-label">
                        Harga Produk (Rp) <span class="required">*</span>
                    </label>

                    <div class="input-with-prefix">
                        <span>Rp</span>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price', $product->price) }}"
                            placeholder="15000"
                            min="0"
                            step="1"
                            required
                        >
                    </div>

                    @error('price')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stock" class="form-label">
                        Stok Produk <span class="required">*</span>
                    </label>

                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        class="form-control @error('stock') is-invalid @enderror"
                        value="{{ old('stock', $product->stock) }}"
                        placeholder="Contoh: 50"
                        min="0"
                        step="1"
                        required
                    >

                    @error('stock')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="category" class="form-label">
                    Kategori Produk <span class="required">*</span>
                </label>

                <select
                    id="category"
                    name="category"
                    class="form-control @error('category') is-invalid @enderror"
                    required
                >
                    <option value="">Pilih kategori produk</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category }}"
                            @selected(old('category', $product->category) === $category)
                        >
                            {{ $category }}
                        </option>
                    @endforeach

                    @if (
                        $product->category &&
                        !in_array($product->category, $categories)
                    )
                        <option
                            value="{{ $product->category }}"
                            @selected(old('category', $product->category) === $product->category)
                        >
                            {{ $product->category }} (Kategori saat ini)
                        </option>
                    @endif
                </select>

                @error('category')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-divider"></div>

        <div class="form-section">
            <div class="form-section-heading">
                <div class="section-icon">
                    <i class="fa-solid fa-image"></i>
                </div>
                <div>
                    <h4>Foto Produk</h4>
                    <p>Kelola gambar yang ditampilkan kepada pelanggan.</p>
                </div>
            </div>

            <div class="image-edit-wrapper">
                <div class="current-product-image">
                    <label class="form-label">Foto Saat Ini</label>

                    @if ($currentImage)
                        <img
                            src="{{ $currentImage }}"
                            alt="{{ $product->name }}"
                            id="currentImagePreview"
                        >
                    @else
                        <div class="image-placeholder">
                            <i class="fa-solid fa-image"></i>
                            <span>Belum ada foto</span>
                        </div>
                    @endif
                </div>

                <div class="image-upload-area">
                    <label for="image" class="form-label">
                        Ganti Foto Produk
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        class="form-control @error('image') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <small class="form-hint">
                        Pilih foto baru hanya jika ingin mengganti foto lama.
                        Format yang didukung: JPG, JPEG, PNG, dan WEBP.
                    </small>

                    @error('image')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    <div id="newImagePreviewWrapper" class="new-image-preview" hidden>
                        <span class="preview-label">Pratinjau Foto Baru</span>
                        <img src="" alt="Pratinjau foto produk baru" id="newImagePreview">
                        <button type="button" id="removeNewImage" class="btn btn-secondary btn-sm">
                            <i class="fa-solid fa-xmark"></i>
                            Batalkan Foto Baru
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-divider"></div>

        <div class="form-section">
            <div class="form-section-heading">
                <div class="section-icon">
                    <i class="fa-solid fa-toggle-on"></i>
                </div>
                <div>
                    <h4>Status Produk</h4>
                    <p>Atur apakah produk dapat dipesan oleh pelanggan.</p>
                </div>
            </div>

            <label class="availability-option" for="is_available">
                <input
                    type="checkbox"
                    id="is_available"
                    name="is_available"
                    value="1"
                    @checked((bool) old('is_available', $product->is_available))
                >

                <span class="availability-custom"></span>

                <span class="availability-text">
                    <strong>Produk tersedia untuk dipesan</strong>
                    <small>
                        Aktifkan pilihan ini agar produk dapat ditampilkan
                        sebagai menu yang tersedia.
                    </small>
                </span>
            </label>

            @error('is_available')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-footer">
            <a
                href="{{ route('merchant.products.index') }}"
                class="btn btn-secondary"
            >
                Batal
            </a>

            <button type="submit" class="btn btn-primary" id="saveProductButton">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection

@push('styles')
<style>
    .product-edit-card {
        max-width: 1050px;
        margin-bottom: 30px;
        overflow: hidden;
    }

    .product-edit-card .merchant-card-header {
        padding: 24px 28px;
        border-bottom: 1px solid var(--border);
    }

    .product-edit-card .merchant-card-header h3 {
        margin: 0 0 6px;
        font-size: 17px;
        font-weight: 800;
        color: var(--navy);
    }

    .product-edit-card .merchant-card-header p {
        margin: 0;
        color: var(--text-muted);
        font-size: 12px;
    }

    .product-edit-card form {
        padding: 28px;
    }

    .form-section {
        margin-bottom: 10px;
    }

    .form-section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 25px;
    }

    .form-section-heading h4 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 15px;
        font-weight: 800;
    }

    .form-section-heading p {
        margin: 0;
        color: var(--text-muted);
        font-size: 12px;
    }

    .section-icon {
        width: 43px;
        height: 43px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        color: var(--primary);
        background: var(--primary-light);
        font-size: 17px;
        flex-shrink: 0;
    }

    .required {
        color: var(--danger);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .input-with-prefix {
        display: flex;
        align-items: center;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fff;
        overflow: hidden;
    }

    .input-with-prefix span {
        padding: 0 14px;
        color: var(--text-muted);
        font-size: 13px;
        font-weight: 700;
        border-right: 1px solid var(--border);
    }

    .input-with-prefix .form-control {
        border: 0;
        box-shadow: none;
    }

    .input-with-prefix:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(57, 143, 224, .12);
    }

    .form-divider {
        height: 1px;
        background: var(--border);
        margin: 28px 0;
    }

    .image-edit-wrapper {
        display: grid;
        grid-template-columns: 190px 1fr;
        gap: 28px;
        align-items: start;
    }

    .current-product-image img {
        display: block;
        width: 170px;
        height: 140px;
        object-fit: cover;
        border-radius: 13px;
        border: 1px solid var(--border);
        background: var(--primary-light);
    }

    .image-placeholder {
        width: 170px;
        height: 140px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: 1px dashed var(--border);
        border-radius: 13px;
        color: var(--text-muted);
        background: var(--background);
        font-size: 12px;
    }

    .image-placeholder i {
        font-size: 30px;
        color: var(--primary);
    }

    .form-hint {
        display: block;
        margin-top: 9px;
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .field-error {
        display: block;
        margin-top: 6px;
        color: var(--danger);
        font-size: 11px;
    }

    .form-control.is-invalid {
        border-color: var(--danger);
    }

    .new-image-preview {
        margin-top: 18px;
        padding: 14px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--background);
    }

    .new-image-preview[hidden] {
        display: none;
    }

    .preview-label {
        display: block;
        margin-bottom: 10px;
        color: var(--navy);
        font-size: 12px;
        font-weight: 700;
    }

    .new-image-preview img {
        display: block;
        width: 170px;
        height: 130px;
        margin-bottom: 12px;
        border-radius: 10px;
        object-fit: cover;
    }

    .availability-option {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        border: 1px solid var(--border);
        border-radius: 13px;
        background: var(--background);
        cursor: pointer;
    }

    .availability-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .availability-custom {
        width: 21px;
        height: 21px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border: 2px solid #B8C7D8;
        border-radius: 6px;
        background: #fff;
    }

    .availability-option input:checked + .availability-custom {
        border-color: var(--primary);
        background: var(--primary);
    }

    .availability-option input:checked + .availability-custom::after {
        content: '✓';
        color: #fff;
        font-size: 13px;
        font-weight: 800;
    }

    .availability-text {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .availability-text strong {
        color: var(--navy);
        font-size: 13px;
    }

    .availability-text small {
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid var(--border);
    }

    .form-footer .btn {
        min-width: 145px;
        justify-content: center;
    }

    .btn-sm {
        padding: 8px 12px;
        font-size: 11px;
    }

    @media (max-width: 1100px) {
        .product-edit-card form {
            padding: 22px;
        }
    }

    @media (max-width: 700px) {
        .form-row,
        .image-edit-wrapper {
            grid-template-columns: 1fr;
        }

        .form-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .form-footer .btn {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('image');
    const previewWrapper = document.getElementById('newImagePreviewWrapper');
    const previewImage = document.getElementById('newImagePreview');
    const removeButton = document.getElementById('removeNewImage');
    const form = document.getElementById('editProductForm');
    const saveButton = document.getElementById('saveProductButton');

    let previewUrl = null;

    imageInput.addEventListener('change', function () {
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
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            this.value = '';
            previewWrapper.hidden = true;
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            previewWrapper.hidden = true;
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);
        previewImage.src = previewUrl;
        previewWrapper.hidden = false;
    });

    removeButton.addEventListener('click', function () {
        imageInput.value = '';
        previewImage.src = '';
        previewWrapper.hidden = true;

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
    });

    form.addEventListener('submit', function () {
        saveButton.disabled = true;
        saveButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
    });
});
</script>
@endpush
