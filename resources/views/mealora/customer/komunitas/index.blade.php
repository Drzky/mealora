@extends('mealora.customer.layouts.app')

@section('title', 'Komunitas Kuliner')

@section('content')
@php
    /*
    |--------------------------------------------------------------------------
    | DATA TAMPILAN
    |--------------------------------------------------------------------------
    | Data berikut masih contoh untuk membangun UI.
    | Setelah desain disetujui, data voting dan patungan bisa dihubungkan
    | ke tabel/database Laravel.
    */
    $votingMenus = [
        [
            'id' => 1,
            'name' => 'Sei Sapi & Potatoes',
            'votes' => 60,
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600',
        ],
        [
            'id' => 2,
            'name' => 'Chicken Salad',
            'votes' => 30,
            'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
        ],
        [
            'id' => 3,
            'name' => 'Black Pepper Pizza',
            'votes' => 10,
            'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600',
        ],
    ];

    $patunganMenus = [
        [
            'id' => 1,
            'name' => 'Sei Sapi & Potatoes',
            'votes' => 60,
            'members' => 7,
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600',
        ],
        [
            'id' => 2,
            'name' => 'Chicken Salad',
            'votes' => 30,
            'members' => 4,
            'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
        ],
        [
            'id' => 3,
            'name' => 'Black Pepper Pizza',
            'votes' => 10,
            'members' => 1,
            'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600',
        ],
    ];
@endphp

<style>
    .mealora-community {
        --mc-blue: #2455d6;
        --mc-blue-dark: #173b83;
        --mc-navy: #172f59;
        --mc-text: #243653;
        --mc-muted: #77849a;
        --mc-border: #e8edf5;
        --mc-soft: #f5f7fb;
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 26px 28px 42px;
        color: var(--mc-text);
        font-family: 'Poppins', sans-serif;
    }

    .mealora-community * { box-sizing: border-box; }

    .mc-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .mc-heading-copy { min-width: 0; }

    .mc-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        color: var(--mc-blue);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .mc-heading h1 {
        margin: 0;
        color: #1e2d48;
        font-size: clamp(24px, 3vw, 32px);
        line-height: 1.25;
        font-weight: 900;
    }

    .mc-heading p {
        max-width: 650px;
        margin: 8px 0 0;
        color: var(--mc-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .mc-create-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex: 0 0 auto;
        padding: 12px 18px;
        border-radius: 11px;
        background: var(--mc-blue);
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 5px 14px rgba(36,85,214,.18);
        transition: .2s ease;
    }

    .mc-create-link:hover {
        background: #1946bb;
        color: #fff;
        transform: translateY(-1px);
    }

    .mc-tabs-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        padding: 7px;
        border: 1px solid var(--mc-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(31,55,93,.04);
    }

    .mc-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .mc-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-width: 150px;
        padding: 11px 18px;
        border: 0;
        border-radius: 10px;
        background: transparent;
        color: #65738b;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s ease;
    }

    .mc-tab.active {
        background: var(--mc-navy);
        color: #fff;
        box-shadow: 0 4px 10px rgba(23,47,89,.16);
    }

    .mc-tab-hint {
        padding: 0 12px;
        color: var(--mc-muted);
        font-size: 11px;
    }

    .mc-panel { display: none; }
    .mc-panel.active { display: block; }

    .mc-voting-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(260px, .8fr);
        gap: 20px;
        align-items: start;
    }

    .mc-main-card,
    .mc-side-card,
    .mc-patungan-card {
        border: 1px solid var(--mc-border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 5px 22px rgba(28,45,85,.045);
    }

    .mc-main-card { padding: 22px; }

    .mc-section-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
    }

    .mc-section-head h2 {
        margin: 0;
        color: #1e2d48;
        font-size: 17px;
        font-weight: 900;
    }

    .mc-section-head p {
        margin: 5px 0 0;
        color: var(--mc-muted);
        font-size: 11px;
    }

    .mc-live-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex: 0 0 auto;
        padding: 7px 10px;
        border-radius: 20px;
        background: #edf8f1;
        color: #27824c;
        font-size: 10px;
        font-weight: 800;
    }

    .mc-live-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #2ca65d;
    }

    .mc-menu-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .mc-menu-option {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        background: #fff;
        transition: .2s ease;
    }

    .mc-menu-option:hover {
        border-color: #b8cafa;
        box-shadow: 0 7px 18px rgba(36,85,214,.09);
        transform: translateY(-2px);
    }

    .mc-menu-option img {
        display: block;
        width: 100%;
        height: 145px;
        object-fit: cover;
        background: #eef1f6;
    }

    .mc-menu-body { padding: 13px; }

    .mc-menu-body h3 {
        min-height: 36px;
        margin: 0 0 10px;
        color: #233653;
        font-size: 12px;
        line-height: 1.5;
        font-weight: 900;
    }

    .mc-vote-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 7px;
        color: #62718a;
        font-size: 10px;
    }

    .mc-vote-meta strong {
        color: var(--mc-blue);
        font-size: 11px;
    }

    .mc-progress {
        width: 100%;
        height: 9px;
        overflow: hidden;
        border-radius: 20px;
        background: #e8e9ed;
    }

    .mc-progress span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #24477e, #6ba0ff);
    }

    .mc-vote-button {
        width: 100%;
        margin-top: 13px;
        padding: 9px 12px;
        border: 0;
        border-radius: 8px;
        background: var(--mc-blue);
        color: #fff;
        font-family: inherit;
        font-size: 10px;
        font-weight: 900;
        cursor: pointer;
        transition: .2s ease;
    }

    .mc-vote-button:hover { background: #1946bb; }
    .mc-vote-button:disabled { background: #8c9fc9; cursor: default; }

    .mc-voting-note {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-top: 17px;
        padding: 15px 17px;
        border: 1px solid #e5ebf5;
        border-radius: 12px;
        background: linear-gradient(100deg, #f2f6ff, #fff);
    }

    .mc-note-icon {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 50%;
        background: #e1ebff;
        color: var(--mc-blue);
        font-size: 18px;
    }

    .mc-voting-note strong {
        display: block;
        color: #233653;
        font-size: 11px;
        font-weight: 900;
    }

    .mc-voting-note span {
        display: block;
        margin-top: 4px;
        color: var(--mc-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .mc-side-card { padding: 20px; margin-bottom: 16px; }

    .mc-side-card h3 {
        margin: 0 0 14px;
        color: #233653;
        font-size: 13px;
        font-weight: 900;
    }

    .mc-side-card p {
        margin: 0;
        color: var(--mc-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .mc-stat-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #eff2f6;
        font-size: 11px;
    }

    .mc-stat-row:last-child { border-bottom: 0; padding-bottom: 0; }
    .mc-stat-row span { color: var(--mc-muted); }
    .mc-stat-row strong { color: var(--mc-blue); font-size: 13px; }

    .mc-tip {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 13px;
    }

    .mc-tip i {
        display: grid;
        place-items: center;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        border-radius: 8px;
        background: #edf2ff;
        color: var(--mc-blue);
    }

    .mc-tip strong {
        display: block;
        margin-bottom: 3px;
        color: #2a3a55;
        font-size: 10px;
    }

    .mc-tip span {
        display: block;
        color: var(--mc-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .mc-patungan-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        overflow: hidden;
        margin-bottom: 18px;
        padding: 22px 25px;
        border-radius: 16px;
        background: linear-gradient(110deg, #153879, #2860d5);
        color: #fff;
    }

    .mc-patungan-banner-copy { max-width: 650px; }

    .mc-patungan-banner small {
        display: block;
        margin-bottom: 7px;
        color: #cbdcff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .mc-patungan-banner h2 {
        margin: 0 0 6px;
        color: #fff;
        font-size: 20px;
        font-weight: 900;
    }

    .mc-patungan-banner p {
        margin: 0;
        color: #e2eaff;
        font-size: 11px;
        line-height: 1.7;
    }

    .mc-banner-illustration {
        display: grid;
        place-items: center;
        width: 90px;
        height: 90px;
        flex: 0 0 90px;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 22px;
        background: rgba(255,255,255,.13);
        font-size: 43px;
    }

    .mc-patungan-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(260px, .8fr);
        gap: 20px;
        align-items: start;
    }

    .mc-patungan-card { padding: 21px; }

    .mc-patungan-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .mc-patungan-title-icon {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #e8f1ff;
        color: var(--mc-blue);
        font-size: 17px;
    }

    .mc-patungan-title h3 {
        margin: 0;
        color: #233653;
        font-size: 14px;
        font-weight: 900;
    }

    .mc-patungan-title p {
        margin: 4px 0 0;
        color: var(--mc-muted);
        font-size: 10px;
    }

    .mc-patungan-list { display: grid; gap: 10px; }

    .mc-patungan-option {
        display: grid;
        grid-template-columns: 76px minmax(0, 1fr) auto;
        align-items: center;
        gap: 13px;
        padding: 10px;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        background: #fff;
        transition: .2s ease;
    }

    .mc-patungan-option.selected {
        border-color: #a9c1f7;
        background: #f1f5ff;
    }

    .mc-patungan-option img {
        width: 76px;
        height: 68px;
        border-radius: 9px;
        object-fit: cover;
    }

    .mc-patungan-option h4 {
        margin: 0 0 5px;
        color: #233653;
        font-size: 11px;
        font-weight: 900;
    }

    .mc-patungan-option p {
        margin: 0 0 7px;
        color: var(--mc-muted);
        font-size: 10px;
    }

    .mc-patungan-option .mc-progress { max-width: 260px; height: 7px; }

    .mc-select-button {
        min-width: 78px;
        padding: 8px 10px;
        border: 0;
        border-radius: 8px;
        background: var(--mc-blue);
        color: #fff;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .mc-patungan-option.selected .mc-select-button { background: #173b83; }

    .mc-patungan-summary {
        padding: 20px;
        border: 1px solid var(--mc-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 5px 22px rgba(28,45,85,.045);
    }

    .mc-patungan-summary h3 {
        margin: 0 0 15px;
        color: #233653;
        font-size: 13px;
        font-weight: 900;
    }

    .mc-summary-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #eff2f6;
    }

    .mc-summary-item:last-of-type { border-bottom: 0; }

    .mc-summary-icon {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border-radius: 10px;
        background: #edf2ff;
        color: var(--mc-blue);
        font-size: 15px;
    }

    .mc-summary-item span {
        display: block;
        color: var(--mc-muted);
        font-size: 10px;
    }

    .mc-summary-item strong {
        display: block;
        margin-top: 4px;
        color: #233653;
        font-size: 14px;
        font-weight: 900;
    }

    .mc-join-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        margin-top: 15px;
        padding: 12px 15px;
        border: 0;
        border-radius: 10px;
        background: var(--mc-blue);
        color: #fff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 900;
        cursor: pointer;
        transition: .2s ease;
    }

    .mc-join-button:hover { background: #1946bb; }

    @media (max-width: 1000px) {
        .mc-voting-layout,
        .mc-patungan-layout {
            grid-template-columns: 1fr;
        }
        .mc-menu-option img { height: 170px; }
    }

    @media (max-width: 700px) {
        .mealora-community { padding: 20px 14px 30px; }
        .mc-heading { align-items: flex-start; flex-direction: column; }
        .mc-create-link { width: 100%; }
        .mc-tabs-wrap { align-items: flex-start; flex-direction: column; }
        .mc-tabs { width: 100%; }
        .mc-tab { flex: 1; min-width: 0; }
        .mc-tab-hint { padding: 0 5px 4px; }
        .mc-menu-grid { grid-template-columns: 1fr; }
        .mc-menu-option { display: grid; grid-template-columns: 112px minmax(0,1fr); }
        .mc-menu-option img { width: 112px; height: 100%; min-height: 145px; }
        .mc-menu-body h3 { min-height: 0; }
        .mc-patungan-banner { padding: 18px; }
        .mc-banner-illustration { width: 65px; height: 65px; flex-basis: 65px; font-size: 32px; }
        .mc-patungan-option { grid-template-columns: 62px minmax(0,1fr); }
        .mc-patungan-option img { width: 62px; height: 62px; }
        .mc-select-button { grid-column: 2; justify-self: start; }
    }
</style>

<div class="mealora-community">
    <header class="mc-heading">
        <div class="mc-heading-copy">
            <div class="mc-eyebrow"><i class="fas fa-users"></i> MEALORA COMMUNITY</div>
            <h1>Komunitas Kuliner</h1>
            <p>Diskusikan menu favorit, tentukan pilihan makan bersama, dan nikmati pengalaman kuliner bareng komunitas MEALORA.</p>
        </div>

        <a href="{{ url('/komunitas/create') }}" class="mc-create-link">
            <i class="fas fa-plus"></i> Buat Postingan
        </a>
    </header>

    <div class="mc-tabs-wrap">
        <div class="mc-tabs" role="tablist" aria-label="Fitur komunitas">
            <button type="button" class="mc-tab active" data-community-tab="voting" role="tab" aria-selected="true">
                <i class="fas fa-poll"></i> Voting Menu
            </button>
            <button type="button" class="mc-tab" data-community-tab="patungan" role="tab" aria-selected="false">
                <i class="fas fa-hand-holding-usd"></i> Patungan
            </button>
        </div>
        <div class="mc-tab-hint">Pilih aktivitas komunitas yang ingin kamu ikuti.</div>
    </div>

    {{-- VOTING MENU --}}
    <section class="mc-panel active" id="mc-panel-voting" role="tabpanel">
        <div class="mc-voting-layout">
            <div class="mc-main-card">
                <div class="mc-section-head">
                    <div>
                        <h2>Makan Siang Apa Hari Ini?</h2>
                        <p>Pilih menu favoritmu dan ikut tentukan pilihan komunitas.</p>
                    </div>
                    <span class="mc-live-label"><span class="mc-live-dot"></span> Voting berlangsung</span>
                </div>

                <div class="mc-menu-grid">
                    @foreach($votingMenus as $menu)
                        <article class="mc-menu-option">
                            <img src="{{ $menu['image'] }}" alt="{{ $menu['name'] }}" loading="lazy">
                            <div class="mc-menu-body">
                                <h3>{{ $menu['name'] }}</h3>
                                <div class="mc-vote-meta">
                                    <span>Hasil sementara</span>
                                    <strong>{{ $menu['votes'] }}%</strong>
                                </div>
                                <div class="mc-progress">
                                    <span style="width: {{ $menu['votes'] }}%"></span>
                                </div>
                                <button type="button" class="mc-vote-button" data-vote-menu="{{ $menu['id'] }}">
                                    <i class="fas fa-check"></i> Pilih Menu
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mc-voting-note">
                    <div class="mc-note-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <strong>Voting ditutup dalam 1 jam</strong>
                        <span>Menu dengan suara terbanyak akan menjadi pilihan makan siang komunitas. Pemenang berkesempatan mendapatkan diskon 20%.</span>
                    </div>
                </div>
            </div>

            <aside>
                <section class="mc-side-card">
                    <h3><i class="fas fa-chart-bar" style="color:#2455d6"></i> Aktivitas Voting</h3>
                    <div class="mc-stat-row"><span>Menu tersedia</span><strong>{{ count($votingMenus) }}</strong></div>
                    <div class="mc-stat-row"><span>Total suara</span><strong>100</strong></div>
                    <div class="mc-stat-row"><span>Status</span><strong>Aktif</strong></div>
                </section>

                <section class="mc-side-card">
                    <h3><i class="fas fa-lightbulb" style="color:#2455d6"></i> Cara Ikut Voting</h3>
                    <div class="mc-tip">
                        <i class="fas fa-mouse-pointer"></i>
                        <div><strong>Pilih menu favorit</strong><span>Klik tombol Pilih Menu pada makanan yang kamu inginkan.</span></div>
                    </div>
                    <div class="mc-tip">
                        <i class="fas fa-users"></i>
                        <div><strong>Ajak komunitas</strong><span>Bagikan pilihanmu dan ajak teman ikut menentukan menu.</span></div>
                    </div>
                    <div class="mc-tip">
                        <i class="fas fa-trophy"></i>
                        <div><strong>Tunggu hasil voting</strong><span>Hasil akhir ditentukan dari suara komunitas.</span></div>
                    </div>
                </section>
            </aside>
        </div>
    </section>

    {{-- PATUNGAN --}}
    <section class="mc-panel" id="mc-panel-patungan" role="tabpanel">
        <div class="mc-patungan-banner">
            <div class="mc-patungan-banner-copy">
                <small>MEALORA GROUP ORDER</small>
                <h2>Yuk, Patungan Bareng!</h2>
                <p>Pilih menu favorit, kumpulkan pesanan teman, dan buat makan bersama jadi lebih praktis serta hemat.</p>
            </div>
            <div class="mc-banner-illustration"><i class="fas fa-utensils"></i></div>
        </div>

        <div class="mc-patungan-layout">
            <section class="mc-patungan-card">
                <div class="mc-patungan-title">
                    <div class="mc-patungan-title-icon"><i class="fas fa-users"></i></div>
                    <div>
                        <h3>Makan Siang Apa Hari Ini?</h3>
                        <p><i class="fas fa-user-friends"></i> 12 anggota komunitas bergabung</p>
                    </div>
                </div>

                <div class="mc-patungan-list">
                    @foreach($patunganMenus as $menu)
                        <article class="mc-patungan-option {{ $loop->first ? 'selected' : '' }}" data-patungan-option="{{ $menu['id'] }}">
                            <img src="{{ $menu['image'] }}" alt="{{ $menu['name'] }}" loading="lazy">
                            <div>
                                <h4>{{ $menu['name'] }}</h4>
                                <p>{{ $menu['votes'] }}% · {{ $menu['members'] }} suara</p>
                                <div class="mc-progress"><span style="width: {{ $menu['votes'] }}%"></span></div>
                            </div>
                            <button type="button" class="mc-select-button">
                                {{ $loop->first ? '✓ Dipilih' : 'Pilih Menu' }}
                            </button>
                        </article>
                    @endforeach
                </div>
            </section>

            <aside class="mc-patungan-summary">
                <h3>Informasi Patungan</h3>
                <div class="mc-summary-item">
                    <div class="mc-summary-icon"><i class="fas fa-wallet"></i></div>
                    <div><span>Estimasi patungan per orang</span><strong>Rp 35.000</strong></div>
                </div>
                <div class="mc-summary-item">
                    <div class="mc-summary-icon"><i class="far fa-calendar-alt"></i></div>
                    <div><span>Deadline voting</span><strong>2 hari lagi</strong></div>
                </div>
                <div class="mc-summary-item">
                    <div class="mc-summary-icon"><i class="fas fa-user-friends"></i></div>
                    <div><span>Anggota bergabung</span><strong>12 orang</strong></div>
                </div>
                <button type="button" class="mc-join-button" id="mcJoinPatungan">
                    <i class="fas fa-user-plus"></i> Gabung Patungan
                </button>
            </aside>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('[data-community-tab]');
    const panels = document.querySelectorAll('.mc-panel');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const target = tab.dataset.communityTab;

            tabs.forEach(function (item) {
                const active = item === tab;
                item.classList.toggle('active', active);
                item.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            panels.forEach(function (panel) {
                panel.classList.toggle('active', panel.id === 'mc-panel-' + target);
            });
        });
    });

    // Interaksi sementara untuk preview desain. Belum menyimpan vote ke database.
    document.querySelectorAll('[data-vote-menu]').forEach(function (button) {
        button.addEventListener('click', function () {
            document.querySelectorAll('[data-vote-menu]').forEach(function (item) {
                item.disabled = false;
                item.innerHTML = '<i class="fas fa-check"></i> Pilih Menu';
            });

            button.disabled = true;
            button.innerHTML = '<i class="fas fa-check-circle"></i> Pilihan Kamu';
        });
    });

    // Pilihan menu patungan sementara untuk preview desain.
    document.querySelectorAll('[data-patungan-option]').forEach(function (option) {
        const button = option.querySelector('.mc-select-button');

        button.addEventListener('click', function () {
            document.querySelectorAll('[data-patungan-option]').forEach(function (item) {
                item.classList.remove('selected');
                item.querySelector('.mc-select-button').textContent = 'Pilih Menu';
            });

            option.classList.add('selected');
            button.textContent = '✓ Dipilih';
        });
    });

    const joinButton = document.getElementById('mcJoinPatungan');
    if (joinButton) {
        joinButton.addEventListener('click', function () {
            alert('Fitur Gabung Patungan akan dihubungkan ke database pada tahap berikutnya.');
        });
    }
});
</script>
@endsection
