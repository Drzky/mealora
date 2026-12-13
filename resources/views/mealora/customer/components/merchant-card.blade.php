
@props([
    'merchant',
])

@php
    $merchantName = $merchant->store_name
        ?? $merchant->name
        ?? 'Merchant MEALORA';

    $merchantImage = $merchant->image
        ?? $merchant->logo
        ?? $merchant->cover_image
        ?? null;

    $merchantAddress = $merchant->address
        ?? $merchant->store_address
        ?? 'Alamat belum tersedia';

    $merchantSlug = $merchant->slug ?? $merchant->id;

    $merchantUrl = url('/merchants/' . $merchantSlug);

    // Status buka/tutup hanya ditampilkan jika tersedia di data.
    $isOpen = $merchant->is_open ?? null;
@endphp

<article class="mealora-merchant-card">

    {{-- MERCHANT IMAGE --}}
    <a href="{{ $merchantUrl }}" class="merchant-image-wrapper">

        @if($merchantImage)
            <img
                src="{{ preg_match('/^https?:\/\//', $merchantImage)
                    ? $merchantImage
                    : asset('storage/' . $merchantImage) }}"
                alt="{{ $merchantName }}"
                class="merchant-image"
                loading="lazy"
            >
        @else
            <div class="merchant-image-placeholder">
                <i class="fa-solid fa-store"></i>
                <span>MEALORA MERCHANT</span>
            </div>
        @endif

        <span class="merchant-image-overlay"></span>

        @if($isOpen !== null)
            <span class="merchant-status {{ $isOpen ? 'merchant-open' : 'merchant-closed' }}">
                <span class="status-dot"></span>
                {{ $isOpen ? 'Buka Sekarang' : 'Tutup' }}
            </span>
        @endif

    </a>


    {{-- MERCHANT INFORMATION --}}
    <div class="merchant-information">

        <div class="merchant-heading">

            <div class="merchant-title-wrapper">
                <a href="{{ $merchantUrl }}">
                    <h3 class="merchant-name">
                        {{ $merchantName }}
                    </h3>
                </a>

                @if($merchant->category ?? false)
                    <span class="merchant-category">
                        {{ $merchant->category }}
                    </span>
                @endif
            </div>

            <div class="merchant-icon">
                <i class="fa-solid fa-store"></i>
            </div>

        </div>


        {{-- ADDRESS --}}
        <div class="merchant-address">
            <i class="fa-solid fa-location-dot"></i>
            <span>{{ $merchantAddress }}</span>
        </div>


        {{-- OPTIONAL DESCRIPTION --}}
        @if($merchant->description ?? false)
            <p class="merchant-description">
                {{ $merchant->description }}
            </p>
        @endif


        {{-- MERCHANT ACTION --}}
        <div class="merchant-card-footer">

            <div class="merchant-delivery-info">
                <i class="fa-solid fa-motorcycle"></i>
                <span>Pesan dan antar</span>
            </div>

            <a href="{{ $merchantUrl }}" class="merchant-menu-button">
                Lihat Menu
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</article>


<style>

/* =========================================================
   MEALORA MERCHANT CARD
========================================================= */

.mealora-merchant-card {
    min-width: 0;
    overflow: hidden;

    background: #FFFFFF;
    border: 1px solid #E9EDF5;
    border-radius: 17px;

    box-shadow: 0 3px 15px rgba(32,55,110,.045);

    transition: all .28s ease;
}

.mealora-merchant-card:hover {
    transform: translateY(-5px);

    border-color: #D9E3FA;

    box-shadow: 0 12px 30px rgba(32,55,110,.10);
}


/* =========================================================
   MERCHANT IMAGE
========================================================= */

.merchant-image-wrapper {
    display: block;

    position: relative;
    height: 175px;

    overflow: hidden;

    background: #EEF3FF;
}

.merchant-image {
    width: 100%;
    height: 100%;

    object-fit: cover;

    transition: transform .45s ease;
}

.mealora-merchant-card:hover .merchant-image {
    transform: scale(1.06);
}

.merchant-image-placeholder {
    width: 100%;
    height: 100%;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;

    color: #7895D9;

    background: linear-gradient(
        135deg,
        #EAF0FF,
        #F8FAFF
    );
}

.merchant-image-placeholder i {
    font-size: 40px;
}

.merchant-image-placeholder span {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.merchant-image-overlay {
    position: absolute;
    inset: 0;

    pointer-events: none;

    background: linear-gradient(
        to top,
        rgba(16,30,65,.20),
        transparent 55%
    );
}


/* =========================================================
   MERCHANT STATUS
========================================================= */

.merchant-status {
    position: absolute;
    top: 12px;
    left: 12px;

    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 7px 11px;

    border-radius: 8px;

    font-size: 9px;
    font-weight: 800;

    backdrop-filter: blur(8px);
}

.merchant-open {
    color: #147A4B;
    background: rgba(232,250,240,.96);
}

.merchant-closed {
    color: #C03945;
    background: rgba(255,237,239,.96);
}

.status-dot {
    width: 7px;
    height: 7px;

    border-radius: 50%;
    background: currentColor;
}


/* =========================================================
   MERCHANT INFORMATION
========================================================= */

.merchant-information {
    padding: 15px;
}

.merchant-heading {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}

.merchant-title-wrapper {
    min-width: 0;
}

.merchant-name {
    overflow: hidden;
    text-overflow: ellipsis;

    color: #202B45;

    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.5;

    transition: .2s;
}

.merchant-heading a:hover .merchant-name {
    color: #2455D6;
}

.merchant-category {
    display: inline-block;

    margin-top: 5px;

    padding: 5px 9px;

    border-radius: 6px;

    color: #2455D6;
    background: #EEF3FF;

    font-size: 9px;
    font-weight: 700;
}

.merchant-icon {
    width: 34px;
    height: 34px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 10px;

    color: #2455D6;
    background: #EEF3FF;

    font-size: 13px;
}


/* =========================================================
   ADDRESS
========================================================= */

.merchant-address {
    display: flex;
    align-items: flex-start;
    gap: 7px;

    margin-top: 13px;

    color: #8B97AB;

    font-size: 10px;
    line-height: 1.6;
}

.merchant-address i {
    margin-top: 2px;

    color: #F29B38;
    font-size: 11px;
}

.merchant-address span {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;

    overflow: hidden;
}


/* =========================================================
   DESCRIPTION
========================================================= */

.merchant-description {
    margin-top: 9px;

    color: #8B97AB;

    font-size: 10px;
    line-height: 1.6;

    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;

    overflow: hidden;
}


/* =========================================================
   FOOTER
========================================================= */

.merchant-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;

    margin-top: 15px;
    padding-top: 12px;

    border-top: 1px solid #F0F2F7;
}

.merchant-delivery-info {
    display: flex;
    align-items: center;
    gap: 6px;

    color: #8995AA;

    font-size: 9px;
    font-weight: 600;
}

.merchant-delivery-info i {
    color: #2455D6;
}

.merchant-menu-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    padding: 9px 12px;

    border-radius: 8px;

    color: #FFFFFF;
    background: #2455D6;

    font-size: 10px;
    font-weight: 800;

    transition: .2s;
}

.merchant-menu-button:hover {
    color: #FFFFFF;
    background: #173EA9;

    box-shadow: 0 4px 12px rgba(36,85,214,.18);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .merchant-image-wrapper {
        height: 150px;
    }

    .merchant-information {
        padding: 12px;
    }

    .merchant-name {
        font-size: 12px;
    }

}

@media (max-width: 420px) {

    .merchant-image-wrapper {
        height: 130px;
    }

    .merchant-card-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .merchant-menu-button {
        width: 100%;
    }

}

</style>
