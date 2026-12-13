
@extends('mealora.merchant.layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')
@section('page-subtitle', 'Lihat informasi lengkap produk yang tersedia di toko MEALORA.')

@section('content')

@php
    $imageUrl = $product->image
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($product->image)
        : null;

    $isAvailable = (bool) $product->is_available;
    $stock = (int) ($product->stock ?? 0);

    if ($stock <= 0) {
        $stockLabel = 'Stok Habis';
        $stockClass = 'stock-empty';
    } elseif ($stock <= 5) {
        $stockLabel = 'Stok Menipis';
        $stockClass = 'stock-low';
    } else {
        $stockLabel = 'Stok Tersedia';
        $stockClass = 'stock-good';
    }
@endphp

<div class="page-header">
    <div>
        <h2 class="page-title">Detail Produk</h2>
        <p class="page-description">
            Informasi lengkap mengenai produk yang terdaftar di toko kamu.
        </p>
    </div>

    <div class="page-actions">
        <a href="{{ route('merchant.products.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

        <a href="{{ route('merchant.products.edit', $product->id) }}" class="btn btn-primary">
            <i class="fa-solid fa-pen-to-square"></i>
            Edit Produk
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        <i class="fa-solid fa-circle-exclamation"></i>
        {{ session('error') }}
    </div>
@endif

<div class="product-detail-grid">

    {{-- KOLOM KIRI: FOTO DAN INFORMASI PRODUK --}}
    <div class="product-main-column">

        <section class="merchant-card product-image-card">
            <div class="product-image-wrapper">
                @if ($imageUrl)
                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $product->name }}"
                        class="product-main-image"
                    >
                @else
                    <div class="product-no-image">
                        <i class="fa-solid fa-image"></i>
                        <span>Foto produk belum tersedia</span>
                    </div>
                @endif

                <div class="image-overlay-label">
                    <i class="fa-solid fa-camera"></i>
                    Foto Produk
                </div>
            </div>
        </section>

        <section class="merchant-card product-information-card">
            <div class="merchant-card-header">
                <div>
                    <h3>Informasi Produk</h3>
                    <p>Detail identitas dan informasi menu.</p>
                </div>
            </div>

            <div class="product-information-body">

                <div class="information-item">
                    <span class="information-label">Nama Produk</span>
                    <strong class="information-value product-name">
                        {{ $product->name }}
                    </strong>
                </div>

                <div class="information-item">
                    <span class="information-label">Kategori</span>
                    <span class="category-label">
                        <i class="fa-solid fa-tags"></i>
                        {{ $product->category ?: 'Belum dikategorikan' }}
                    </span>
                </div>

                <div class="information-item">
                    <span class="information-label">Harga Produk</span>
                    <strong class="product-price">
                        Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="information-item information-description">
                    <span class="information-label">Deskripsi Produk</span>

                    @if ($product->description)
                        <p>{{ $product->description }}</p>
                    @else
                        <p class="empty-description">
                            Belum ada deskripsi untuk produk ini.
                        </p>
                    @endif
                </div>

            </div>
        </section>

    </div>

    {{-- KOLOM KANAN: STATUS DAN STOK --}}
    <div class="product-side-column">

        <section class="merchant-card product-status-card">
            <div class="merchant-card-header">
                <div>
                    <h3>Status Produk</h3>
                    <p>Status penjualan menu saat ini.</p>
                </div>
            </div>

            <div class="status-content">
                <div class="status-icon {{ $isAvailable ? 'status-icon-active' : 'status-icon-inactive' }}">
                    <i class="fa-solid {{ $isAvailable ? 'fa-circle-check' : 'fa-circle-pause' }}"></i>
                </div>

                <div>
                    <span class="information-label">Ketersediaan</span>

                    <strong class="status-title">
                        {{ $isAvailable ? 'Produk Aktif' : 'Produk Nonaktif' }}
                    </strong>

                    <p class="status-description">
                        {{ $isAvailable
                            ? 'Produk ditandai tersedia untuk dipesan pelanggan.'
                            : 'Produk sedang tidak tersedia untuk dipesan pelanggan.'
                        }}
                    </p>
                </div>
            </div>

            <div class="status-divider"></div>

            <div class="status-detail-row">
                <span>Status Menu</span>

                <span class="detail-status {{ $isAvailable ? 'detail-active' : 'detail-inactive' }}">
                    {{ $isAvailable ? 'Tersedia' : 'Tidak Tersedia' }}
                </span>
            </div>
        </section>

        <section class="merchant-card stock-card">
            <div class="merchant-card-header">
                <div>
                    <h3>Informasi Stok</h3>
                    <p>Jumlah persediaan produk saat ini.</p>
                </div>
            </div>

            <div class="stock-content">
                <span class="stock-number">
                    {{ number_format($stock, 0, ',', '.') }}
                </span>

                <span class="stock-unit">Unit tersedia</span>

                <span class="stock-indicator {{ $stockClass }}">
                    <span class="stock-dot"></span>
                    {{ $stockLabel }}
                </span>
            </div>

            <div class="stock-progress-track">
                <div
                    class="stock-progress-bar {{ $stockClass }}"
                    style="width: {{ $stock <= 0 ? 0 : ($stock <= 5 ? 20 : 100) }}%;"
                ></div>
            </div>

            <p class="stock-note">
                @if ($stock <= 0)
                    Stok produk sudah habis. Perbarui stok sebelum produk dijual kembali.
                @elseif ($stock <= 5)
                    Stok produk mulai menipis. Pertimbangkan untuk menambah persediaan.
                @else
                    Persediaan produk masih tersedia.
                @endif
            </p>
        </section>

        <section class="merchant-card product-date-card">
            <div class="merchant-card-header">
                <div>
                    <h3>Riwayat Produk</h3>
                    <p>Informasi waktu pencatatan produk.</p>
                </div>
            </div>

            <div class="date-information">
                <div class="date-icon">
                    <i class="fa-solid fa-calendar-plus"></i>
                </div>

                <div>
                    <span class="information-label">Tanggal Ditambahkan</span>
                    <strong>
                        {{ $product->created_at
                            ? $product->created_at->translatedFormat('d F Y')
                            : '-'
                        }}
                    </strong>

                    @if ($product->created_at)
                        <small>{{ $product->created_at->format('H:i') }} WIB</small>
                    @endif
                </div>
            </div>

            <div class="date-information">
                <div class="date-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <div>
                    <span class="information-label">Terakhir Diperbarui</span>
                    <strong>
                        {{ $product->updated_at
                            ? $product->updated_at->translatedFormat('d F Y')
                            : '-'
                        }}
                    </strong>

                    @if ($product->updated_at)
                        <small>{{ $product->updated_at->format('H:i') }} WIB</small>
                    @endif
                </div>
            </div>
        </section>

    </div>
</div>

{{-- AKSI PRODUK --}}
<section class="merchant-card product-action-card">
    <div class="product-action-info">
        <div class="action-icon">
            <i class="fa-solid fa-gear"></i>
        </div>

        <div>
            <h3>Kelola Produk</h3>
            <p>
                Perbarui informasi produk atau hapus menu jika sudah tidak dijual.
            </p>
        </div>
    </div>

    <div class="product-action-buttons">
        <a
            href="{{ route('merchant.products.edit', $product->id) }}"
            class="btn btn-primary"
        >
            <i class="fa-solid fa-pen-to-square"></i>
            Edit Produk
        </a>

        <form
            action="{{ route('merchant.products.destroy', $product->id) }}"
            method="POST"
            id="deleteProductForm"
        >
            @csrf
            @method('DELETE')

            <button type="button" class="btn btn-danger" id="deleteProductButton">
                <i class="fa-solid fa-trash"></i>
                Hapus Produk
            </button>
        </form>
    </div>
</section>

@endsection

@push('styles')
<style>
    .product-detail-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(300px, .85fr);
        gap: 22px;
        align-items: start;
        margin-bottom: 22px;
    }

    .product-main-column,
    .product-side-column {
        display: grid;
        gap: 22px;
        min-width: 0;
    }

    .product-image-card {
        overflow: hidden;
        padding: 0;
    }

    .product-image-wrapper {
        position: relative;
        min-height: 320px;
        background: linear-gradient(135deg, #EAF4FF, #D8EAFE);
    }

    .product-main-image {
        display: block;
        width: 100%;
        height: 390px;
        object-fit: cover;
    }

    .product-no-image {
        min-height: 320px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 14px;
        color: var(--text-muted);
    }

    .product-no-image i {
        font-size: 55px;
        color: var(--primary);
    }

    .product-no-image span {
        font-size: 13px;
        font-weight: 600;
    }

    .image-overlay-label {
        position: absolute;
        left: 18px;
        bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        color: #fff;
        background: rgba(23, 59, 104, .85);
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        backdrop-filter: blur(8px);
    }

    .product-information-card,
    .product-status-card,
    .stock-card,
    .product-date-card {
        overflow: hidden;
    }

    .product-information-card .merchant-card-header,
    .product-status-card .merchant-card-header,
    .stock-card .merchant-card-header,
    .product-date-card .merchant-card-header {
        padding: 21px 23px;
        border-bottom: 1px solid var(--border);
    }

    .merchant-card-header h3 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 15px;
        font-weight: 800;
    }

    .merchant-card-header p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
    }

    .product-information-body {
        padding: 8px 23px 20px;
    }

    .information-item {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding: 17px 0;
        border-bottom: 1px solid var(--border);
    }

    .information-item:last-child {
        border-bottom: none;
    }

    .information-label {
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .information-value {
        color: var(--navy);
        font-size: 14px;
    }

    .product-name {
        font-size: 18px;
        font-weight: 800;
    }

    .category-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: fit-content;
        padding: 7px 11px;
        border-radius: 8px;
        color: var(--primary-dark);
        background: var(--primary-light);
        font-size: 11px;
        font-weight: 700;
    }

    .product-price {
        color: var(--primary-dark);
        font-size: 22px;
        font-weight: 900;
    }

    .information-description p {
        margin: 0;
        color: var(--text);
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .information-description .empty-description {
        color: var(--text-muted);
        font-style: italic;
    }

    .status-content {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 22px;
    }

    .status-icon {
        width: 45px;
        height: 45px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 13px;
        font-size: 19px;
    }

    .status-icon-active {
        color: var(--success);
        background: rgba(34, 197, 94, .12);
    }

    .status-icon-inactive {
        color: var(--danger);
        background: rgba(239, 68, 68, .10);
    }

    .status-title {
        display: block;
        margin: 6px 0;
        color: var(--navy);
        font-size: 15px;
        font-weight: 800;
    }

    .status-description {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .status-divider {
        height: 1px;
        margin: 0 22px;
        background: var(--border);
    }

    .status-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 17px 22px;
        color: var(--text-muted);
        font-size: 11px;
    }

    .detail-status {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .detail-active {
        color: var(--success);
        background: rgba(34, 197, 94, .12);
    }

    .detail-inactive {
        color: var(--danger);
        background: rgba(239, 68, 68, .10);
    }

    .stock-content {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 22px 22px 12px;
    }

    .stock-number {
        color: var(--navy);
        font-size: 37px;
        font-weight: 900;
        line-height: 1.2;
    }

    .stock-unit {
        margin-top: 5px;
        color: var(--text-muted);
        font-size: 11px;
    }

    .stock-indicator {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 15px;
        font-size: 11px;
        font-weight: 800;
    }

    .stock-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .stock-good {
        color: var(--success);
    }

    .stock-low {
        color: var(--warning);
    }

    .stock-empty {
        color: var(--danger);
    }

    .stock-progress-track {
        height: 7px;
        margin: 0 22px;
        overflow: hidden;
        border-radius: 20px;
        background: var(--border);
    }

    .stock-progress-bar {
        height: 100%;
        border-radius: inherit;
    }

    .stock-progress-bar.stock-good {
        background: var(--success);
    }

    .stock-progress-bar.stock-low {
        background: var(--warning);
    }

    .stock-progress-bar.stock-empty {
        background: var(--danger);
    }

    .stock-note {
        margin: 13px 22px 21px;
        color: var(--text-muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .date-information {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 19px 22px;
        border-bottom: 1px solid var(--border);
    }

    .date-information:last-child {
        border-bottom: none;
    }

    .date-icon {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 11px;
        color: var(--primary);
        background: var(--primary-light);
    }

    .date-information strong {
        display: block;
        margin-top: 5px;
        color: var(--navy);
        font-size: 12px;
    }

    .date-information small {
        display: block;
        margin-top: 4px;
        color: var(--text-muted);
        font-size: 10px;
    }

    .product-action-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 22px;
        padding: 23px;
        margin-bottom: 30px;
    }

    .product-action-info {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .action-icon {
        width: 45px;
        height: 45px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 13px;
        color: var(--primary);
        background: var(--primary-light);
        font-size: 17px;
    }

    .product-action-info h3 {
        margin: 0 0 6px;
        color: var(--navy);
        font-size: 14px;
        font-weight: 800;
    }

    .product-action-info p {
        margin: 0;
        color: var(--text-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .product-action-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .product-action-buttons form {
        margin: 0;
    }

    .btn-danger {
        color: #fff;
        background: var(--danger);
        border: 1px solid var(--danger);
    }

    .btn-danger:hover {
        filter: brightness(.94);
    }

    @media (max-width: 1150px) {
        .product-detail-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .product-side-column {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }

        .product-date-card {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 700px) {
        .product-side-column {
            grid-template-columns: 1fr;
        }

        .product-date-card {
            grid-column: auto;
        }

        .product-main-image {
            height: 280px;
        }

        .product-action-card {
            flex-direction: column;
            align-items: stretch;
        }

        .product-action-buttons {
            flex-direction: column;
            align-items: stretch;
        }

        .product-action-buttons .btn {
            width: 100%;
            justify-content: center;
        }

        .product-information-body {
            padding-left: 17px;
            padding-right: 17px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButton = document.getElementById('deleteProductButton');
    const deleteForm = document.getElementById('deleteProductForm');

    if (deleteButton && deleteForm) {
        deleteButton.addEventListener('click', function () {
            const productName = @json($product->name);

            const confirmation = confirm(
                'Apakah kamu yakin ingin menghapus produk "' +
                productName +
                '"?\n\nProduk yang dihapus tidak dapat dikembalikan.'
            );

            if (confirmation) {
                deleteButton.disabled = true;
                deleteButton.innerHTML =
                    '<i class="fa-solid fa-spinner fa-spin"></i> Menghapus...';

                deleteForm.submit();
            }
        });
    }
});
</script>
@endpush
