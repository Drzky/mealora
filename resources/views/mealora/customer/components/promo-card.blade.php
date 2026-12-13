
@props([
    'promo',
])

@php
    $promoName = $promo->name
        ?? $promo->title
        ?? 'Promo Spesial MEALORA';

    $promoDescription = $promo->description
        ?? 'Nikmati penawaran spesial untuk pesanan makanan favoritmu.';

    $promoCode = $promo->code ?? null;

    $promoType = strtolower($promo->type ?? 'discount');

    $promoValue = $promo->value ?? null;

    $promoMinimum = $promo->minimum_purchase ?? null;

    $promoExpiry = $promo->end_date ?? $promo->valid_until ?? null;

    $promoUrl = $promo->url ?? url('/promo');

    $promoColors = [
        'discount' => 'discount',
        'percentage' => 'discount',
        'free_delivery' => 'delivery',
        'free_ongkir' => 'delivery',
        'cashback' => 'cashback',
        'special' => 'special',
    ];

    $promoStyle = $promoColors[$promoType] ?? 'discount';
@endphp

<article class="mealora-promo-card promo-{{ $promoStyle }}">

    {{-- DECORATIVE BACKGROUND --}}
    <div class="promo-decoration promo-decoration-one"></div>
    <div class="promo-decoration promo-decoration-two"></div>

    <div class="promo-card-content">

        {{-- PROMO LABEL --}}
        <div class="promo-top">

            <span class="promo-label">
                <i class="fa-solid fa-tag"></i>
                PROMO SPESIAL
            </span>

            <div class="promo-icon">
                @switch($promoStyle)
                    @case('delivery')
                        <i class="fa-solid fa-motorcycle"></i>
                        @break

                    @case('cashback')
                        <i class="fa-solid fa-wallet"></i>
                        @break

                    @case('special')
                        <i class="fa-solid fa-gift"></i>
                        @break

                    @default
                        <i class="fa-solid fa-percent"></i>
                @endswitch
            </div>

        </div>


        {{-- PROMO TITLE --}}
        <h3 class="promo-title">
            {{ $promoName }}
        </h3>

        <p class="promo-description">
            {{ $promoDescription }}
        </p>


        {{-- PROMO VALUE --}}
        @if($promoValue !== null)
            <div class="promo-value">

                @if(in_array($promoType, ['percentage']))
                    Diskon {{ $promoValue }}%
                @elseif(in_array($promoType, ['free_delivery', 'free_ongkir']))
                    Gratis Ongkir
                @elseif($promoType === 'cashback')
                    Cashback Rp{{ number_format((float) $promoValue, 0, ',', '.') }}
                @elseif(is_numeric($promoValue))
                    Potongan Rp{{ number_format((float) $promoValue, 0, ',', '.') }}
                @else
                    {{ $promoValue }}
                @endif

            </div>
        @endif


        {{-- MINIMUM PURCHASE --}}
        @if($promoMinimum)
            <div class="promo-minimum">
                Min. transaksi Rp{{ number_format((float) $promoMinimum, 0, ',', '.') }}
            </div>
        @endif


        {{-- PROMO CODE --}}
        @if($promoCode)
            <div class="promo-code-wrapper">

                <div class="promo-code">
                    <span>KODE PROMO</span>
                    <strong>{{ $promoCode }}</strong>
                </div>

                <button
                    type="button"
                    class="promo-copy-button"
                    data-promo-code="{{ $promoCode }}"
                    onclick="copyMealoraPromo(this)"
                    aria-label="Salin kode promo"
                >
                    <i class="fa-regular fa-copy"></i>
                    Salin
                </button>

            </div>
        @endif


        {{-- EXPIRY --}}
        @if($promoExpiry)
            <div class="promo-expiry">
                <i class="fa-regular fa-clock"></i>
                Berlaku sampai
                {{ \Carbon\Carbon::parse($promoExpiry)->translatedFormat('d M Y') }}
            </div>
        @endif


        {{-- ACTION --}}
        <a href="{{ $promoUrl }}" class="promo-action">
            Gunakan Promo
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>

</article>


<style>

/* =========================================================
   MEALORA PROMO CARD
========================================================= */

.mealora-promo-card {
    position: relative;
    min-width: 0;
    overflow: hidden;

    border-radius: 17px;

    color: #FFFFFF;

    box-shadow: 0 8px 22px rgba(32,55,110,.10);

    transition: transform .25s ease, box-shadow .25s ease;
}

.mealora-promo-card:hover {
    transform: translateY(-4px);

    box-shadow: 0 14px 28px rgba(32,55,110,.16);
}


/* =========================================================
   PROMO THEMES
========================================================= */

.promo-discount {
    background: linear-gradient(130deg, #2455D6, #173EA9);
}

.promo-delivery {
    background: linear-gradient(130deg, #119C83, #08745F);
}

.promo-cashback {
    background: linear-gradient(130deg, #E58B32, #CA5B20);
}

.promo-special {
    background: linear-gradient(130deg, #7856C8, #50349D);
}


/* =========================================================
   DECORATION
========================================================= */

.promo-decoration {
    position: absolute;

    border-radius: 50%;

    pointer-events: none;

    background: rgba(255,255,255,.09);
}

.promo-decoration-one {
    width: 190px;
    height: 190px;

    top: -100px;
    right: -45px;
}

.promo-decoration-two {
    width: 115px;
    height: 115px;

    bottom: -65px;
    right: 70px;

    background: rgba(255,255,255,.06);
}

.promo-card-content {
    position: relative;
    z-index: 1;

    padding: 20px;
}


/* =========================================================
   TOP SECTION
========================================================= */

.promo-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.promo-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    padding: 7px 10px;

    border: 1px solid rgba(255,255,255,.20);
    border-radius: 7px;

    color: #FFFFFF;
    background: rgba(255,255,255,.13);

    font-size: 9px;
    font-weight: 800;
    letter-spacing: .7px;
}

.promo-icon {
    width: 39px;
    height: 39px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    color: #FFFFFF;
    background: rgba(255,255,255,.16);

    font-size: 17px;
}


/* =========================================================
   PROMO TEXT
========================================================= */

.promo-title {
    margin-top: 19px;

    color: #FFFFFF;

    font-family: 'Poppins', sans-serif;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.4;
}

.promo-description {
    margin-top: 7px;

    max-width: 300px;

    color: rgba(255,255,255,.83);

    font-size: 11px;
    line-height: 1.7;
}

.promo-value {
    display: inline-block;

    margin-top: 15px;
    padding: 8px 12px;

    border-radius: 8px;

    color: #FFFFFF;
    background: rgba(255,255,255,.17);

    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.promo-minimum {
    margin-top: 8px;

    color: rgba(255,255,255,.80);

    font-size: 10px;
}


/* =========================================================
   PROMO CODE
========================================================= */

.promo-code-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;

    margin-top: 17px;
    padding: 11px 12px;

    border: 1px dashed rgba(255,255,255,.55);
    border-radius: 10px;

    background: rgba(255,255,255,.10);
}

.promo-code {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.promo-code span {
    color: rgba(255,255,255,.75);

    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1px;
}

.promo-code strong {
    color: #FFFFFF;

    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    letter-spacing: 1.5px;
}

.promo-copy-button {
    display: flex;
    align-items: center;
    gap: 6px;

    padding: 8px 11px;

    border: none;
    border-radius: 7px;

    color: #2455D6;
    background: #FFFFFF;

    font-size: 10px;
    font-weight: 800;

    cursor: pointer;
    transition: .2s;
}

.promo-copy-button:hover {
    background: #EEF3FF;
}


/* =========================================================
   EXPIRY
========================================================= */

.promo-expiry {
    display: flex;
    align-items: center;
    gap: 6px;

    margin-top: 12px;

    color: rgba(255,255,255,.82);

    font-size: 9px;
}


/* =========================================================
   ACTION BUTTON
========================================================= */

.promo-action {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    width: 100%;

    margin-top: 17px;
    padding: 11px 14px;

    border-radius: 9px;

    color: #2455D6;
    background: #FFFFFF;

    font-size: 11px;
    font-weight: 800;

    transition: .2s;
}

.promo-action:hover {
    color: #173EA9;
    background: #EEF3FF;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .promo-card-content {
        padding: 16px;
    }

    .promo-title {
        font-size: 15px;
    }

}

</style>


<script>
function copyMealoraPromo(button) {
    const code = button.dataset.promoCode;

    if (!code) return;

    const originalContent = button.innerHTML;

    const showCopied = () => {
        button.innerHTML = '<i class="fa-solid fa-check"></i> Tersalin';

        setTimeout(() => {
            button.innerHTML = originalContent;
        }, 1800);
    };

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(code)
            .then(showCopied)
            .catch(() => fallbackCopyPromo(code, showCopied));
    } else {
        fallbackCopyPromo(code, showCopied);
    }
}

function fallbackCopyPromo(code, callback) {
    const input = document.createElement('textarea');

    input.value = code;
    input.style.position = 'fixed';
    input.style.opacity = '0';

    document.body.appendChild(input);
    input.select();

    try {
        if (document.execCommand('copy')) {
            callback();
        }
    } finally {
        document.body.removeChild(input);
    }
}
</script>
