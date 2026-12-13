
@extends('mealora.merchant.layouts.app')

@section('title', 'Status Verifikasi | MEALORA')
@section('page-title', 'Status Verifikasi Toko')
@section('page-subtitle', 'Pantau proses pemeriksaan dan persetujuan pendaftaran toko Anda.')

@section('content')

@php
    $status = strtolower($merchant->status ?? 'pending');

    $statusConfig = [
        'pending' => [
            'icon' => '⏳',
            'label' => 'MENUNGGU VERIFIKASI',
            'title' => 'Toko Kamu Sedang Ditinjau!',
            'description' => 'Terima kasih telah bergabung dengan MEALORA. Pendaftaran tokomu sudah kami terima dan sedang diperiksa oleh tim Admin.',
            'color' => 'warning',
            'step' => 2,
        ],
        'rejected' => [
            'icon' => '📋',
            'label' => 'PENDAFTARAN DITOLAK',
            'title' => 'Pendaftaran Belum Disetujui',
            'description' => 'Mohon maaf, pendaftaran toko kamu belum dapat disetujui. Periksa informasi penolakan di bawah atau hubungi tim MEALORA.',
            'color' => 'danger',
            'step' => 0,
        ],
        'active' => [
            'icon' => '🎉',
            'label' => 'TOKO TELAH DISETUJUI',
            'title' => 'Selamat! Toko Kamu Aktif',
            'description' => 'Pendaftaran tokomu telah disetujui. Sekarang kamu dapat mulai mengelola menu, menerima pesanan, dan mengembangkan bisnis bersama MEALORA.',
            'color' => 'success',
            'step' => 3,
        ],
    ];

    $config = $statusConfig[$status] ?? [
        'icon' => '📄',
        'label' => strtoupper(str_replace('_', ' ', $status)),
        'title' => 'Status Pendaftaran Toko',
        'description' => 'Status pendaftaran tokomu sedang diperbarui. Silakan periksa kembali secara berkala.',
        'color' => 'info',
        'step' => 1,
    ];

    $storeName = $merchant->store_name ?? 'Nama Toko Belum Diisi';
    $storeCity = $merchant->city ?? '-';
    $registeredAt = $merchant->created_at;
    $rejectionReason = $merchant->rejection_reason ?? null;

    $isActive = $status === 'active';
    $isRejected = $status === 'rejected';
@endphp

<div class="verification-page">

    {{-- PAGE INTRO --}}
    <div class="verification-intro">
        <div>
            <div class="intro-eyebrow">
                <span class="intro-dot"></span>
                MERCHANT ACCOUNT CENTER
            </div>
            <h2>Informasi Verifikasi Toko</h2>
            <p>
                Semua informasi mengenai proses pendaftaran dan status persetujuan toko
                MEALORA dapat kamu lihat melalui halaman ini.
            </p>
        </div>

        <div class="intro-decoration">
            <span>MEALORA</span>
            <small>SMART FOOD EXPERIENCE</small>
        </div>
    </div>

    {{-- MAIN STATUS CARD --}}
    <div class="verification-card">

        <div class="verification-card-top"></div>

        <div class="verification-content">

            <div class="status-illustration {{ $config['color'] }}">
                <span>{{ $config['icon'] }}</span>
                <div class="illustration-orbit orbit-one"></div>
                <div class="illustration-orbit orbit-two"></div>
            </div>

            <div class="status-label {{ $config['color'] }}">
                <span class="status-indicator"></span>
                {{ $config['label'] }}
            </div>

            <h1>{{ $config['title'] }}</h1>

            <p class="verification-description">
                {{ $config['description'] }}
            </p>

            {{-- STORE INFORMATION --}}
            <div class="store-information">

                <div class="store-information-header">
                    <div class="store-information-icon">🏪</div>
                    <div>
                        <strong>Informasi Toko Terdaftar</strong>
                        <small>Data toko yang telah kamu daftarkan</small>
                    </div>
                </div>

                <div class="store-information-grid">

                    <div class="store-information-item">
                        <span>Nama Toko</span>
                        <strong>{{ $storeName }}</strong>
                    </div>

                    <div class="store-information-item">
                        <span>Kota</span>
                        <strong>{{ $storeCity }}</strong>
                    </div>

                    <div class="store-information-item">
                        <span>Tanggal Pendaftaran</span>
                        <strong>
                            {{ $registeredAt ? $registeredAt->translatedFormat('d F Y') : '-' }}
                        </strong>
                    </div>

                    <div class="store-information-item">
                        <span>Status Toko</span>
                        <strong class="store-status-text {{ $config['color'] }}">
                            {{ $config['label'] }}
                        </strong>
                    </div>

                </div>

            </div>

            {{-- REJECTION INFORMATION --}}
            @if($isRejected)
                <div class="rejection-information">
                    <div class="rejection-icon">!</div>
                    <div>
                        <strong>Informasi Penolakan</strong>
                        <p>
                            {{ $rejectionReason ?: 'Belum ada keterangan penolakan yang ditampilkan. Silakan hubungi tim MEALORA untuk mendapatkan informasi lebih lanjut.' }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- VERIFICATION PROCESS --}}
            <div class="verification-process">

                <div class="process-heading">
                    <div>
                        <h3>Proses Verifikasi</h3>
                        <p>Tahapan pendaftaran merchant MEALORA</p>
                    </div>
                    <span class="process-count">
                        {{ $isRejected ? 'Perlu Perbaikan' : ($isActive ? 'Selesai' : 'Dalam Proses') }}
                    </span>
                </div>

                <div class="process-steps">

                    <div class="process-step completed">
                        <div class="process-step-icon">✓</div>
                        <div class="process-step-text">
                            <strong>Pendaftaran</strong>
                            <small>Data toko diterima</small>
                        </div>
                    </div>

                    <div class="process-connector {{ $config['step'] >= 2 ? 'completed' : '' }}"></div>

                    <div class="process-step {{ $config['step'] >= 2 ? 'completed' : ($isRejected ? 'rejected' : '') }}">
                        <div class="process-step-icon">
                            {{ $isRejected ? '!' : ($config['step'] >= 2 ? '✓' : '2') }}
                        </div>
                        <div class="process-step-text">
                            <strong>Pemeriksaan</strong>
                            <small>
                                {{ $isRejected ? 'Perlu ditinjau kembali' : ($isActive ? 'Telah diperiksa' : 'Menunggu pemeriksaan') }}
                            </small>
                        </div>
                    </div>

                    <div class="process-connector {{ $isActive ? 'completed' : '' }}"></div>

                    <div class="process-step {{ $isActive ? 'completed' : '' }}">
                        <div class="process-step-icon">
                            {{ $isActive ? '✓' : '3' }}
                        </div>
                        <div class="process-step-text">
                            <strong>Persetujuan</strong>
                            <small>{{ $isActive ? 'Toko disetujui' : 'Menunggu persetujuan' }}</small>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="verification-actions">

                @if($isActive)

                    <a href="{{ Route::has('merchant.dashboard') ? route('merchant.dashboard') : url('/merchant/dashboard') }}"
                       class="verification-button primary">
                        Buka Dashboard Merchant
                        <span>→</span>
                    </a>

                @elseif($isRejected)

                    @if(Route::has('merchant.profile.edit'))
                        <a href="{{ route('merchant.profile.edit') }}"
                           class="verification-button primary">
                            Periksa Profil Toko
                            <span>→</span>
                        </a>
                    @else
                        <a href="{{ Route::has('merchant.profile.index') ? route('merchant.profile.index') : url('/merchant') }}"
                           class="verification-button primary">
                            Lihat Profil Toko
                            <span>→</span>
                        </a>
                    @endif

                @else

                    <button type="button"
                            class="verification-button primary"
                            onclick="window.location.reload()">
                        Perbarui Status
                        <span>↻</span>
                    </button>

                @endif

                <div class="verification-help">
                    <span>ⓘ</span>
                    <p>
                        Membutuhkan bantuan?
                        <a href="mailto:support@mealora.id">Hubungi Tim MEALORA</a>
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- BOTTOM INFORMATION --}}
    <div class="verification-bottom">

        <div class="bottom-info-card">
            <div class="bottom-info-icon blue">🔒</div>
            <div>
                <strong>Keamanan Data</strong>
                <p>Informasi toko digunakan untuk keperluan administrasi dan verifikasi merchant.</p>
            </div>
        </div>

        <div class="bottom-info-card">
            <div class="bottom-info-icon green">✓</div>
            <div>
                <strong>Proses Terstruktur</strong>
                <p>Setiap pendaftaran akan melalui tahapan pemeriksaan sebelum toko diaktifkan.</p>
            </div>
        </div>

        <div class="bottom-info-card">
            <div class="bottom-info-icon orange">💬</div>
            <div>
                <strong>Bantuan Merchant</strong>
                <p>Tim MEALORA siap membantu apabila kamu mengalami kendala pendaftaran.</p>
            </div>
        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
    .verification-page {
        max-width: 1250px;
        margin: 0 auto;
    }

    .verification-intro {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        margin-bottom: 25px;
        padding: 25px 30px;
        border-radius: 18px;
        background: linear-gradient(110deg, #173B68, #246DB5, #398FE0);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .verification-intro::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        right: 100px;
        top: -170px;
        box-shadow: 0 0 0 35px rgba(255,255,255,.04),
                    0 0 0 70px rgba(255,255,255,.03);
    }

    .intro-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        color: #CBE8FF;
        margin-bottom: 10px;
    }

    .intro-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #70D5FF;
        box-shadow: 0 0 10px #70D5FF;
    }

    .verification-intro h2 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .verification-intro p {
        font-size: 12px;
        line-height: 1.7;
        color: #D9ECFF;
        max-width: 650px;
    }

    .intro-decoration {
        text-align: right;
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    .intro-decoration span {
        display: block;
        font-size: 23px;
        font-weight: 900;
        letter-spacing: 1px;
    }

    .intro-decoration small {
        display: block;
        font-size: 8px;
        letter-spacing: 2px;
        color: #CBE8FF;
        margin-top: 5px;
    }

    .verification-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(23,59,104,.07);
        border: 1px solid #E8EEF7;
    }

    .verification-card-top {
        height: 6px;
        background: linear-gradient(90deg, #173B68, #398FE0, #70D5FF);
    }

    .verification-content {
        max-width: 850px;
        margin: 0 auto;
        padding: 38px 45px 42px;
        text-align: center;
    }

    .status-illustration {
        width: 105px;
        height: 105px;
        margin: 0 auto 20px;
        border-radius: 30px;
        display: grid;
        place-items: center;
        position: relative;
        background: linear-gradient(145deg, #EAF4FF, #CDE7FF);
        box-shadow: 0 12px 30px rgba(57,143,224,.13);
    }

    .status-illustration > span {
        font-size: 44px;
        position: relative;
        z-index: 2;
    }

    .status-illustration.warning {
        background: linear-gradient(145deg, #FFF7E7, #FFE5AE);
    }

    .status-illustration.danger {
        background: linear-gradient(145deg, #FFF0F1, #FFD8DC);
    }

    .status-illustration.success {
        background: linear-gradient(145deg, #E7FAF0, #B9F0D0);
    }

    .illustration-orbit {
        position: absolute;
        border: 1px solid rgba(57,143,224,.18);
        border-radius: 50%;
        inset: -9px;
    }

    .orbit-two {
        inset: -17px;
        border-color: rgba(57,143,224,.10);
    }

    .status-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        margin-bottom: 15px;
        background: #EAF4FF;
        color: #246DB5;
    }

    .status-label.warning {
        background: #FFF3DC;
        color: #A66B00;
    }

    .status-label.danger {
        background: #FFF0F1;
        color: #C54E5A;
    }

    .status-label.success {
        background: #E7FAF0;
        color: #168653;
    }

    .status-label.info {
        background: #EAF4FF;
        color: #246DB5;
    }

    .status-indicator {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .verification-content h1 {
        font-size: 25px;
        line-height: 1.4;
        font-weight: 800;
        color: #173B68;
        margin-bottom: 10px;
    }

    .verification-description {
        max-width: 570px;
        margin: 0 auto 30px;
        color: #8494AA;
        font-size: 12px;
        line-height: 1.9;
    }

    .store-information {
        padding: 20px;
        background: #F6F9FE;
        border: 1px solid #E7EEF8;
        border-radius: 15px;
        text-align: left;
        margin-bottom: 27px;
    }

    .store-information-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 17px;
        border-bottom: 1px solid #E4ECF6;
        margin-bottom: 17px;
    }

    .store-information-icon {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        background: #E3F0FF;
        border-radius: 11px;
        font-size: 19px;
    }

    .store-information-header strong {
        display: block;
        color: #173B68;
        font-size: 12px;
        font-weight: 800;
    }

    .store-information-header small {
        display: block;
        color: #91A0B4;
        font-size: 10px;
        margin-top: 4px;
    }

    .store-information-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 35px;
    }

    .store-information-item span {
        display: block;
        color: #91A0B4;
        font-size: 10px;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .store-information-item strong {
        display: block;
        color: #29496E;
        font-size: 12px;
        font-weight: 800;
    }

    .store-status-text.warning { color: #A66B00; }
    .store-status-text.danger { color: #C54E5A; }
    .store-status-text.success { color: #168653; }
    .store-status-text.info { color: #246DB5; }

    .rejection-information {
        display: flex;
        gap: 13px;
        text-align: left;
        padding: 17px;
        margin-bottom: 27px;
        background: #FFF5F5;
        border: 1px solid #FFDCDD;
        border-radius: 13px;
    }

    .rejection-icon {
        flex-shrink: 0;
        width: 28px;
        height: 28px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #FCE0E2;
        color: #C54E5A;
        font-weight: 900;
    }

    .rejection-information strong {
        display: block;
        font-size: 12px;
        color: #B83E4C;
        margin-bottom: 6px;
    }

    .rejection-information p {
        font-size: 11px;
        color: #91666C;
        line-height: 1.7;
    }

    .verification-process {
        text-align: left;
        margin-bottom: 28px;
    }

    .process-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .process-heading h3 {
        color: #173B68;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .process-heading p {
        color: #91A0B4;
        font-size: 10px;
    }

    .process-count {
        padding: 7px 11px;
        background: #EAF4FF;
        color: #246DB5;
        border-radius: 8px;
        font-size: 9px;
        font-weight: 800;
    }

    .process-steps {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .process-step {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .process-step-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #EDF1F6;
        color: #91A0B4;
        font-size: 12px;
        font-weight: 800;
    }

    .process-step.completed .process-step-icon {
        background: #DDF5E9;
        color: #168653;
    }

    .process-step.rejected .process-step-icon {
        background: #FFE1E3;
        color: #C54E5A;
    }

    .process-step-text strong {
        display: block;
        color: #526783;
        font-size: 10px;
        white-space: nowrap;
    }

    .process-step-text small {
        display: block;
        color: #A1ADBD;
        font-size: 9px;
        margin-top: 4px;
        white-space: nowrap;
    }

    .process-connector {
        height: 2px;
        flex: 1;
        min-width: 20px;
        max-width: 65px;
        margin: 0 12px;
        background: #E3EAF3;
    }

    .process-connector.completed {
        background: #77CFA2;
    }

    .verification-actions {
        padding-top: 24px;
        border-top: 1px solid #EDF1F6;
    }

    .verification-button {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 13px;
        width: 100%;
        max-width: 360px;
        min-height: 46px;
        margin: 0 auto;
        padding: 13px 20px;
        border: none;
        border-radius: 11px;
        text-decoration: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        transition: .2s ease;
    }

    .verification-button.primary {
        background: linear-gradient(100deg, #173B68, #246DB5, #398FE0);
        color: white;
        box-shadow: 0 7px 18px rgba(36,109,181,.19);
    }

    .verification-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(36,109,181,.25);
    }

    .verification-button span {
        font-size: 16px;
    }

    .verification-help {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 17px;
        color: #91A0B4;
        font-size: 10px;
    }

    .verification-help p {
        margin: 0;
    }

    .verification-help a {
        color: #246DB5;
        font-weight: 800;
        text-decoration: none;
    }

    .verification-help a:hover {
        text-decoration: underline;
    }

    .verification-bottom {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-top: 20px;
    }

    .bottom-info-card {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px;
        background: white;
        border: 1px solid #E8EEF7;
        border-radius: 13px;
    }

    .bottom-info-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        font-size: 15px;
    }

    .bottom-info-icon.blue {
        background: #EAF4FF;
    }

    .bottom-info-icon.green {
        background: #E7FAF0;
    }

    .bottom-info-icon.orange {
        background: #FFF3DC;
    }

    .bottom-info-card strong {
        display: block;
        font-size: 10px;
        color: #29496E;
        margin-bottom: 5px;
    }

    .bottom-info-card p {
        font-size: 9px;
        line-height: 1.7;
        color: #91A0B4;
    }

    @media (max-width: 1100px) {
        .verification-content {
            padding-left: 25px;
            padding-right: 25px;
        }

        .verification-bottom {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
