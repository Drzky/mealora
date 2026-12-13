
@props([
    'title' => 'Total Statistik',
    'value' => '0',
    'description' => null,
    'period' => null,

    // Icon: emoji atau karakter sederhana
    'icon' => '📊',

    // blue, green, orange, red, purple, cyan
    'color' => 'blue',

    // up, down, stable, none
    'trend' => 'none',

    'trendValue' => null,
    'trendLabel' => 'dibanding periode sebelumnya',

    // positive, negative, neutral
    'trendStatus' => null,

    // Optional progress bar
    'progress' => null,
    'progressLabel' => null,

    // Optional footer
    'footer' => null,

    // Optional link
    'href' => null,

    // Compact or normal
    'size' => 'normal',

    // Optional custom class
    'class' => '',
])

@php
    $allowedColors = [
        'blue',
        'green',
        'orange',
        'red',
        'purple',
        'cyan',
    ];

    $allowedTrends = [
        'up',
        'down',
        'stable',
        'none',
    ];

    $allowedStatuses = [
        'positive',
        'negative',
        'neutral',
    ];

    $color = in_array($color, $allowedColors, true)
        ? $color
        : 'blue';

    $trend = in_array($trend, $allowedTrends, true)
        ? $trend
        : 'none';

    $size = $size === 'compact'
        ? 'compact'
        : 'normal';

    $progressValue = is_numeric($progress)
        ? max(0, min(100, (float) $progress))
        : null;

    if ($trendStatus === null) {
        if ($trend === 'up') {
            $trendStatus = 'positive';
        } elseif ($trend === 'down') {
            $trendStatus = 'negative';
        } else {
            $trendStatus = 'neutral';
        }
    }

    if (!in_array($trendStatus, $allowedStatuses, true)) {
        $trendStatus = 'neutral';
    }

    $trendIcons = [
        'up' => '↗',
        'down' => '↘',
        'stable' => '→',
        'none' => '',
    ];

    $trendLabels = [
        'up' => 'Meningkat',
        'down' => 'Menurun',
        'stable' => 'Stabil',
        'none' => '',
    ];

    $cardAttributes = $attributes->class([
        'merchant-stat-card',
        'stat-color-' . $color,
        'stat-size-' . $size,
        'merchant-stat-card-link' => !empty($href),
        $class,
    ]);
@endphp


@if($href)
    <a href="{{ $href }}"
       {{ $cardAttributes }}
       style="text-decoration:none;">
@else
    <div {{ $cardAttributes }}>
@endif

    <div class="stat-card-top">

        <div class="stat-card-heading">
            <span class="stat-card-title">
                {{ $title }}
            </span>

            @if($period)
                <span class="stat-card-period">
                    {{ $period }}
                </span>
            @endif
        </div>

        <div class="stat-card-icon">
            @if($icon instanceof \Illuminate\Contracts\Support\Htmlable)
                {!! $icon !!}
            @else
                {{ $icon }}
            @endif
        </div>

    </div>


    <div class="stat-card-main">

        <div class="stat-card-value">
            {{ $value }}
        </div>

        @if($trend !== 'none' && $trendValue !== null)
            <div class="stat-card-trend stat-trend-{{ $trendStatus }}">

                <span class="stat-trend-icon">
                    {{ $trendIcons[$trend] }}
                </span>

                <strong>{{ $trendValue }}</strong>

                @if($trendLabels[$trend])
                    <span class="stat-trend-label">
                        {{ $trendLabels[$trend] }}
                    </span>
                @endif

            </div>
        @endif

    </div>


    @if($description)
        <p class="stat-card-description">
            {{ $description }}
        </p>
    @endif


    @if($progressValue !== null)
        <div class="stat-card-progress-section">

            <div class="stat-card-progress-info">

                <span>
                    {{ $progressLabel ?? 'Pencapaian' }}
                </span>

                <strong>
                    {{ number_format($progressValue, 0) }}%
                </strong>

            </div>

            <div class="stat-card-progress-track">
                <div class="stat-card-progress-fill"
                     style="width: {{ $progressValue }}%;">
                </div>
            </div>

        </div>
    @endif


    @if($footer)
        <div class="stat-card-footer">
            <span>{{ $footer }}</span>
        </div>
    @endif


    @if($slot->isNotEmpty())
        <div class="stat-card-custom-content">
            {{ $slot }}
        </div>
    @endif


@if($href)
    </a>
@else
    </div>
@endif


<style>
/* =========================================================
   MEALORA STAT CARD
   Royal Blue Dynamic 3D
========================================================= */

.merchant-stat-card {
    --stat-color: #398FE0;
    --stat-color-dark: #246DB5;
    --stat-color-light: #EAF4FF;
    --stat-shadow: rgba(57,143,224,.12);

    min-width: 0;
    min-height: 155px;
    position: relative;
    display: flex;
    flex-direction: column;
    padding: 19px 20px;
    overflow: hidden;
    background: linear-gradient(145deg, #FFFFFF 0%, #FBFDFF 100%);
    border: 1px solid #E9EFF7;
    border-radius: 17px;
    box-shadow:
        0 5px 15px rgba(28,66,112,.035),
        0 1px 3px rgba(28,66,112,.025);
    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
    box-sizing: border-box;
}

.merchant-stat-card::before {
    content: "";
    position: absolute;
    top: -45px;
    right: -40px;
    width: 120px;
    height: 120px;
    background: var(--stat-color-light);
    border-radius: 50%;
    opacity: .48;
    pointer-events: none;
}

.merchant-stat-card::after {
    content: "";
    position: absolute;
    bottom: -55px;
    left: 45%;
    width: 110px;
    height: 110px;
    background: var(--stat-color-light);
    border-radius: 50%;
    opacity: .2;
    pointer-events: none;
}

.merchant-stat-card:hover {
    transform: translateY(-4px);
    border-color: color-mix(in srgb, var(--stat-color) 25%, white);
    box-shadow:
        0 12px 28px var(--stat-shadow),
        0 4px 10px rgba(28,66,112,.045);
}

.merchant-stat-card-link {
    color: inherit;
    cursor: pointer;
}

.merchant-stat-card-link:hover {
    color: inherit;
}


/* COLOR VARIANTS */

.stat-color-blue {
    --stat-color: #398FE0;
    --stat-color-dark: #246DB5;
    --stat-color-light: #EAF4FF;
    --stat-shadow: rgba(57,143,224,.13);
}

.stat-color-green {
    --stat-color: #20B982;
    --stat-color-dark: #138D63;
    --stat-color-light: #E7F9F1;
    --stat-shadow: rgba(32,185,130,.13);
}

.stat-color-orange {
    --stat-color: #F29B38;
    --stat-color-dark: #D47A18;
    --stat-color-light: #FFF4E5;
    --stat-shadow: rgba(242,155,56,.13);
}

.stat-color-red {
    --stat-color: #EB6262;
    --stat-color-dark: #CF4141;
    --stat-color-light: #FFF0F0;
    --stat-shadow: rgba(235,98,98,.13);
}

.stat-color-purple {
    --stat-color: #8B70D8;
    --stat-color-dark: #6D50BA;
    --stat-color-light: #F2EDFF;
    --stat-shadow: rgba(139,112,216,.13);
}

.stat-color-cyan {
    --stat-color: #27AFC4;
    --stat-color-dark: #16889C;
    --stat-color-light: #E8F9FC;
    --stat-shadow: rgba(39,175,196,.13);
}


/* TOP SECTION */

.stat-card-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.stat-card-heading {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.stat-card-title {
    color: #687B94;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.4;
}

.stat-card-period {
    width: fit-content;
    padding: 4px 8px;
    color: var(--stat-color-dark);
    background: var(--stat-color-light);
    border-radius: 6px;
    font-size: 9px;
    font-weight: 700;
}

.stat-card-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    background: linear-gradient(
        145deg,
        var(--stat-color),
        var(--stat-color-dark)
    );
    border-radius: 12px;
    box-shadow:
        0 5px 12px var(--stat-shadow),
        inset 0 1px 1px rgba(255,255,255,.35);
    font-size: 19px;
}


/* VALUE */

.stat-card-main {
    position: relative;
    z-index: 1;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 9px;
    margin-top: 12px;
}

.stat-card-value {
    color: #173B68;
    font-size: 27px;
    line-height: 1.2;
    font-weight: 850;
    letter-spacing: -.9px;
    overflow-wrap: anywhere;
    font-variant-numeric: tabular-nums;
}

.stat-card-description {
    position: relative;
    z-index: 1;
    margin: 7px 0 0;
    color: #91A0B3;
    font-size: 10px;
    line-height: 1.5;
    font-weight: 500;
}


/* TREND */

.stat-card-trend {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 7px;
    border-radius: 7px;
    font-size: 9px;
    font-weight: 700;
}

.stat-trend-positive {
    color: #15966A;
    background: #E9F9F2;
}

.stat-trend-negative {
    color: #D94D4D;
    background: #FFF0F0;
}

.stat-trend-neutral {
    color: #75859B;
    background: #F1F4F8;
}

.stat-trend-icon {
    font-size: 12px;
    line-height: 1;
}

.stat-trend-label {
    color: inherit;
    opacity: .8;
    font-size: 8px;
    font-weight: 600;
}


/* PROGRESS */

.stat-card-progress-section {
    position: relative;
    z-index: 1;
    margin-top: 14px;
}

.stat-card-progress-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 7px;
    color: #8292A8;
    font-size: 9px;
    font-weight: 600;
}

.stat-card-progress-info strong {
    color: var(--stat-color-dark);
    font-size: 10px;
    font-weight: 800;
}

.stat-card-progress-track {
    width: 100%;
    height: 6px;
    overflow: hidden;
    background: var(--stat-color-light);
    border-radius: 20px;
}

.stat-card-progress-fill {
    height: 100%;
    background: linear-gradient(
        90deg,
        var(--stat-color),
        var(--stat-color-dark)
    );
    border-radius: 20px;
    box-shadow: 0 1px 4px var(--stat-shadow);
    transition: width .4s ease;
}


/* FOOTER */

.stat-card-footer {
    position: relative;
    z-index: 1;
    margin-top: auto;
    padding-top: 11px;
    color: #8A9AAF;
    font-size: 9px;
    font-weight: 600;
}

.stat-card-custom-content {
    position: relative;
    z-index: 1;
    margin-top: 10px;
}


/* COMPACT */

.stat-size-compact {
    min-height: 125px;
    padding: 15px 16px;
    border-radius: 14px;
}

.stat-size-compact .stat-card-icon {
    width: 34px;
    height: 34px;
    font-size: 16px;
    border-radius: 10px;
}

.stat-size-compact .stat-card-value {
    font-size: 23px;
}

.stat-size-compact .stat-card-main {
    margin-top: 9px;
}


/* FOCUS ACCESSIBILITY */

.merchant-stat-card:focus-visible {
    outline: 3px solid rgba(57,143,224,.35);
    outline-offset: 3px;
}


/* RESPONSIVE */

@media (max-width: 1200px) {
    .merchant-stat-card {
        padding: 16px;
    }

    .stat-card-value {
        font-size: 24px;
    }
}
</style>
