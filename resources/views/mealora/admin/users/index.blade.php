@extends('mealora.admin.layouts.app')

@section('title', 'Data Pengguna')
@section('page-title', 'Data Pengguna')

@section('content')

<style>
/* ==========================================================
   MEALORA • SKY POP 3D
   A bolder, playful premium visual refresh.
   View-only: no database, route, or controller changes.
   ========================================================== */

.users-page {
    --ink: #203e68;
    --muted: #8297b7;
    --blue: #397ce5;
    --blue-deep: #2455b3;
    --cyan: #7edcf1;
    --lavender: #b9a9f5;
    --line: #e5edfb;
    color: var(--ink);
    position: relative;
    isolation: isolate;
    padding: 2px 1px 20px;
}
.users-page, .users-page * { box-sizing: border-box; }

/* Soft atmospheric background behind the page sections */
.users-page::before,
.users-page::after {
    content: "";
    position: absolute;
    z-index: -1;
    pointer-events: none;
    border-radius: 50%;
    filter: blur(2px);
}
.users-page::before {
    width: 280px; height: 280px;
    top: 80px; right: -95px;
    background: radial-gradient(circle, rgba(124,190,255,.16), rgba(124,190,255,0) 70%);
}
.users-page::after {
    width: 240px; height: 240px;
    top: 440px; left: -115px;
    background: radial-gradient(circle, rgba(183,169,248,.13), rgba(183,169,248,0) 70%);
}

/* HERO */
.users-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: 238px;
    padding: 32px 34px;
    margin-bottom: 23px;
    border: 1px solid rgba(255,255,255,.68);
    border-radius: 28px;
    color: #fff;
    background:
        radial-gradient(ellipse at 78% 0%, rgba(255,255,255,.34), transparent 28%),
        radial-gradient(ellipse at 100% 100%, rgba(157,230,255,.35), transparent 36%),
        linear-gradient(116deg, #214caa 0%, #3478d9 43%, #69bce9 76%, #a6d9f2 100%);
    box-shadow:
        0 22px 48px rgba(45,99,180,.24),
        0 5px 12px rgba(53,112,195,.12),
        inset 0 1px 0 rgba(255,255,255,.55);
}
.users-hero::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 310px; height: 310px;
    right: 2%; top: -190px;
    border-radius: 50%;
    background: linear-gradient(145deg, rgba(255,255,255,.35), rgba(255,255,255,.02));
    border: 1px solid rgba(255,255,255,.28);
    box-shadow: inset -18px -20px 35px rgba(22,69,147,.10), 0 22px 42px rgba(22,69,147,.10);
    animation: heroOrb 9s ease-in-out infinite;
}
.users-hero::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 145px; height: 145px;
    right: 30%; bottom: -104px;
    border-radius: 42px;
    transform: rotate(35deg);
    background: linear-gradient(145deg, rgba(255,255,255,.28), rgba(211,241,255,.05));
    border: 1px solid rgba(255,255,255,.36);
    box-shadow: 12px 18px 30px rgba(21,69,147,.12), inset 1px 1px 0 rgba(255,255,255,.42);
    animation: cubeFloat 7s ease-in-out infinite;
}
.users-hero-inner { position: relative; z-index: 2; max-width: 610px; }
.users-kicker {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 7px 11px; margin-bottom: 15px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 30px;
    background: rgba(255,255,255,.13);
    color: #eaf7ff; font-size: 9px; font-weight: 900; letter-spacing: 1.7px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.22);
    backdrop-filter: blur(8px);
}
.users-kicker i { color: #c9fff0; font-size: 10px; }
.users-hero h1 {
    margin: 0 0 10px; color: #fff;
    font-size: clamp(25px, 3.3vw, 34px);
    line-height: 1.12; letter-spacing: -1px; font-weight: 900;
    text-shadow: 0 5px 18px rgba(20,57,123,.22);
}
.users-hero p {
    max-width: 495px; margin: 0;
    color: rgba(245,251,255,.92); font-size: 11px; line-height: 1.9;
}
.hero-orbit {
    position: absolute; z-index: 1;
    width: 160px; height: 160px; right: 11%; top: 50%;
    transform: translateY(-50%) rotate(-12deg);
    border-radius: 44px;
    border: 1px solid rgba(255,255,255,.40);
    background: linear-gradient(145deg, rgba(255,255,255,.30), rgba(255,255,255,.06));
    box-shadow: 18px 24px 40px rgba(17,60,133,.22), inset 2px 2px 0 rgba(255,255,255,.45), inset -8px -10px 18px rgba(39,100,177,.10);
    backdrop-filter: blur(12px);
    animation: mascotWobble 6s ease-in-out infinite;
}
.hero-orbit::before {
    content: "✦";
    position: absolute; inset: 0; display: grid; place-items: center;
    color: #fff; font-size: 76px; font-weight: 300;
    text-shadow: 0 7px 18px rgba(22,62,133,.28);
}
.hero-orbit::after {
    content: "";
    position: absolute; width: 32px; height: 32px; top: -13px; right: -12px;
    border-radius: 50%;
    background: linear-gradient(145deg, #fff, #b8edff);
    box-shadow: 0 8px 18px rgba(20,69,142,.25), inset -3px -4px 6px rgba(63,142,211,.18);
}

/* STATS */
.users-stat-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 15px; margin-bottom: 22px;
    perspective: 1100px;
}
.users-stat {
    --accent: #5e9dec;
    position: relative; overflow: hidden;
    min-height: 126px; padding: 18px 19px;
    border: 1px solid rgba(223,235,251,.95);
    border-radius: 20px;
    background: linear-gradient(145deg, #fff 0%, #f7faff 58%, #eef6ff 100%);
    box-shadow: 0 10px 22px rgba(47,91,151,.075), inset 0 1px 0 #fff, inset 0 -2px 0 rgba(102,160,229,.035);
    transform-style: preserve-3d;
    transition: transform .32s cubic-bezier(.2,.8,.2,1), box-shadow .32s ease, border-color .32s ease;
}
.users-stat:nth-child(2) { --accent: #65c9d9; }
.users-stat:nth-child(3) { --accent: #9d91e8; }
.users-stat:nth-child(4) { --accent: #69b6d8; }
.users-stat:nth-child(5) { --accent: #b19ae9; }
.users-stat:nth-child(6) { --accent: #65c9a7; }
.users-stat::before {
    content: ""; position: absolute; left: 0; top: 18px; bottom: 18px; width: 4px;
    border-radius: 0 6px 6px 0; background: linear-gradient(180deg, var(--accent), rgba(255,255,255,.2));
    box-shadow: 0 0 12px color-mix(in srgb, var(--accent) 35%, transparent);
}
.users-stat::after {
    content: ""; position: absolute; width: 115px; height: 115px; right: -43px; bottom: -60px;
    border-radius: 50%; background: radial-gradient(circle, color-mix(in srgb, var(--accent) 22%, white), transparent 70%);
}
.users-stat:hover {
    transform: translateY(-7px) rotateX(3deg) rotateY(-2deg);
    border-color: color-mix(in srgb, var(--accent) 38%, white);
    box-shadow: 0 19px 32px rgba(49,103,180,.15), inset 0 1px 0 #fff;
}
.users-stat-label { color: #8297b5; font-size: 9px; font-weight: 900; letter-spacing: .8px; }
.users-stat-value {
    margin-top: 10px; color: #285a9f;
    font-size: 29px; line-height: 1; font-weight: 900; letter-spacing: -1px;
    text-shadow: 0 3px 9px rgba(52,111,187,.10);
}
.users-stat-note { margin-top: 8px; color: #96a8c0; font-size: 9px; }

/* PANELS */
.users-page .panel {
    position: relative; padding: 21px; margin-bottom: 20px;
    border: 1px solid rgba(224,236,251,.96);
    border-radius: 22px;
    background: linear-gradient(145deg, rgba(255,255,255,.94), rgba(249,252,255,.88));
    box-shadow: 0 12px 28px rgba(47,91,145,.075), inset 0 1px 0 rgba(255,255,255,.95);
    backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
}
.users-filter {
    display: grid;
    grid-template-columns: minmax(190px,2fr) repeat(2,minmax(135px,1fr)) auto auto;
    gap: 11px; align-items: end;
}
.users-filter label {
    display: block; margin-bottom: 7px;
    color: #7189aa; font-size: 10px; font-weight: 850;
}
.users-filter .form-control {
    width: 100%; min-height: 41px;
    border: 1px solid #e1ebf8; border-radius: 12px;
    background: linear-gradient(180deg,#fff,#f8fbff);
    color: #35577f; font-size: 11px;
    box-shadow: inset 0 2px 4px rgba(39,84,145,.025);
    transition: border-color .2s ease, box-shadow .2s ease;
}
.users-filter .form-control:focus {
    border-color: #8dbcf5; outline: 0;
    box-shadow: 0 0 0 4px rgba(92,157,239,.13), 0 5px 12px rgba(49,103,180,.07);
}
.users-page .btn { border-radius: 12px; transition: transform .2s ease, box-shadow .2s ease; }
.users-page .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(49,103,180,.14); }

/* TABLE */
.users-table-wrap {
    display: block; width: 100%; max-width: 100%;
    overflow-x: auto; overflow-y: hidden;
    border: 1px solid #e9f0fb; border-radius: 15px;
    background: rgba(255,255,255,.75);
    -webkit-overflow-scrolling: touch;
}
.users-table { width: 100%; min-width: 780px; border-collapse: separate; border-spacing: 0; }
.users-table th {
    padding: 15px 13px;
    border-bottom: 1px solid #e6eef9;
    background: linear-gradient(180deg,#f5f9ff,#edf5ff);
    color: #7890b1; text-align: left; font-size: 9px; font-weight: 900;
    text-transform: uppercase; letter-spacing: .7px; white-space: nowrap;
}
.users-table td {
    padding: 14px 13px; border-bottom: 1px solid #edf2fa;
    color: #557294; font-size: 10px; vertical-align: middle;
    background: rgba(255,255,255,.78); transition: background .2s ease;
}
.users-table tbody tr:hover td { background: #f5faff; }
.users-table tbody tr:last-child td { border-bottom: 0; }
.users-name { color: #294f80; font-size: 11px; font-weight: 900; }
.users-email { margin-top: 4px; color: #91a2ba; font-size: 9px; overflow-wrap: anywhere; }

.users-role, .users-status {
    display: inline-flex; align-items: center; justify-content: center;
    padding: 6px 10px; border-radius: 30px; font-size: 9px; font-weight: 900; white-space: nowrap;
}
.role-admin { background: #f0ebff; color: #795cc4; }
.role-merchant { background: #e9f3ff; color: #347bd1; }
.role-driver { background: #fff4e4; color: #b77b24; }
.role-customer { background: #eff3f8; color: #74859b; }
.users-status.active { background: #e5f8f1; color: #15966d; }
.users-status.inactive { background: #fff0f2; color: #d35d76; }

.users-actions { display: flex; align-items: center; gap: 7px; white-space: nowrap; }
.users-actions form { display: inline-flex; margin: 0; }
.users-actions .btn {
    display: inline-flex; flex: 0 0 35px; align-items: center; justify-content: center;
    width: 35px; height: 35px; min-width: 35px; padding: 0;
    border: 1px solid #e6effb; border-radius: 12px;
    background: linear-gradient(145deg,#fff,#edf5ff);
    color: #3978c3; box-shadow: 0 5px 10px rgba(49,95,157,.08);
}
.users-actions .btn:hover { transform: translateY(-3px) rotate(-3deg); box-shadow: 0 10px 16px rgba(49,95,157,.16); }
.users-actions .btn-delete { color: #e05d76 !important; }
.users-empty { padding: 40px 12px !important; color: #8b9db6 !important; text-align: center; }
.users-empty i { display: block; margin-bottom: 10px; color: #9fc6f3; font-size: 30px; }

.users-alert {
    padding: 13px 16px; margin-bottom: 15px; border-radius: 13px; font-size: 11px;
    box-shadow: 0 6px 16px rgba(39,88,145,.06);
}
.users-alert.success { background: #e8f8f1; color: #16865f; }
.users-alert.error { background: #fff0f2; color: #c64d66; }

.users-pagination { width: 100%; max-width: 100%; overflow-x: auto; margin-top: 18px; color: #6e86a7; font-size: 11px; }
.users-pagination nav { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
.users-pagination svg { display: inline-block !important; width: 16px !important; height: 16px !important; max-width: 16px !important; max-height: 16px !important; vertical-align: middle; }
.users-pagination a, .users-pagination span { font-size: 11px !important; line-height: 1.4 !important; }

/* MOTION */
@keyframes heroOrb {
    0%,100% { transform: translate3d(0,0,0) scale(1); }
    50% { transform: translate3d(-14px,17px,0) scale(1.04); }
}
@keyframes cubeFloat {
    0%,100% { transform: translate3d(0,0,0) rotate(35deg); }
    50% { transform: translate3d(0,-16px,0) rotate(47deg); }
}
@keyframes mascotWobble {
    0%,100% { transform: translateY(-50%) rotate(-12deg) translateX(0); }
    25% { transform: translateY(calc(-50% - 8px)) rotate(-5deg) translateX(4px); }
    50% { transform: translateY(-50%) rotate(8deg) translateX(0); }
    75% { transform: translateY(calc(-50% + 6px)) rotate(1deg) translateX(-4px); }
}

@media (max-width: 900px) {
    .users-stat-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
    .users-filter { grid-template-columns: repeat(2,minmax(0,1fr)); }
    .users-filter .search-field { grid-column: 1 / -1; }
}
@media (max-width: 600px) {
    .users-hero { min-height: 205px; padding: 24px 21px; }
    .users-hero h1 { font-size: 25px; }
    .users-hero p { max-width: 75%; }
    .hero-orbit { right: -28px; transform: translateY(-50%) scale(.72); opacity: .7; }
    .users-stat-grid { gap: 10px; }
    .users-stat { min-height: 110px; padding: 14px; }
    .users-stat-value { font-size: 24px; }
    .users-page .panel { padding: 14px; }
    .users-filter { grid-template-columns: 1fr; }
    .users-filter .search-field { grid-column: auto; }
    .users-pagination nav { justify-content: center; }
}
@media (prefers-reduced-motion: reduce) {
    .users-hero::before, .users-hero::after, .hero-orbit { animation: none !important; }
    .users-stat, .users-page .btn, .users-actions .btn { transition: none !important; }
}
</style>

<div class="users-page">

    <section class="users-hero">
        <div class="users-hero-inner">
            <div class="users-kicker"><i class="fa-solid fa-sparkles"></i> MEALORA ADMINISTRATION</div>
            <h1>Manajemen Data Pengguna</h1>
            <p>Semua akun MEALORA dalam satu ruang kendali. Pantau pengguna, kelola akses, dan jaga ekosistem tetap berjalan dengan rapi.</p>
        </div>
        <div class="hero-orbit" aria-hidden="true"></div>
    </section>

    @if(session('success'))
        <div class="users-alert success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="users-alert error">
            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="users-alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="users-stat-grid">
        <div class="users-stat">
            <div class="users-stat-label">TOTAL PENGGUNA</div>
            <div class="users-stat-value">{{ number_format($totalUsers) }}</div>
            <div class="users-stat-note">Seluruh akun terdaftar</div>
        </div>
        <div class="users-stat">
            <div class="users-stat-label">CUSTOMER</div>
            <div class="users-stat-value">{{ number_format($totalCustomers) }}</div>
            <div class="users-stat-note">Akun pelanggan</div>
        </div>
        <div class="users-stat">
            <div class="users-stat-label">MITRA</div>
            <div class="users-stat-value">{{ number_format($totalMerchants) }}</div>
            <div class="users-stat-note">Akun merchant</div>
        </div>
        <div class="users-stat">
            <div class="users-stat-label">DRIVER</div>
            <div class="users-stat-value">{{ number_format($totalDrivers) }}</div>
            <div class="users-stat-note">Akun pengemudi</div>
        </div>
        <div class="users-stat">
            <div class="users-stat-label">ADMIN</div>
            <div class="users-stat-value">{{ number_format($totalAdmins) }}</div>
            <div class="users-stat-note">Administrator</div>
        </div>
        <div class="users-stat">
            <div class="users-stat-label">AKUN AKTIF</div>
            <div class="users-stat-value">{{ number_format($activeUsers) }}</div>
            <div class="users-stat-note">{{ number_format($inactiveUsers) }} akun tidak aktif</div>
        </div>
    </section>

    <section class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:17px">
            <div>
                <div class="panel-title" style="margin-bottom:5px">Daftar Pengguna</div>
                <div style="font-size:10px;color:#8b9db6">Cari, filter, lihat detail, edit, atau hapus akun pengguna.</div>
            </div>
            <span class="status status-default">{{ $users->total() }} data ditemukan</span>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="users-filter">
            <div class="search-field">
                <label for="search">Cari Pengguna</label>
                <input id="search" type="text" name="search" class="form-control"
                       value="{{ request('search') }}" placeholder="Nama, email, atau nomor telepon...">
            </div>

            <div>
                <label for="role">Role</label>
                <select id="role" name="role" class="form-control">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="merchant" @selected(request('role') === 'merchant')>Mitra</option>
                    <option value="driver" @selected(request('role') === 'driver')>Driver</option>
                    <option value="customer" @selected(request('role') === 'customer')>Customer</option>
                </select>
            </div>

            <div>
                <label for="status">Status Akun</label>
                <select id="status" name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i> Filter
            </button>

            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </section>

    <section class="panel">
        <div class="users-table-wrap">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Telepon</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        @php
                            $roleLabels = [
                                'admin' => 'Admin',
                                'merchant' => 'Mitra',
                                'driver' => 'Driver',
                                'customer' => 'Customer',
                            ];
                            $roleClass = 'role-' . $user->role;
                        @endphp
                        <tr>
                            <td>
                                <div class="users-name">{{ $user->name }}</div>
                                <div class="users-email">{{ $user->email }}</div>
                            </td>
                            <td>{{ $user->phone ?: '-' }}</td>
                            <td>
                                <span class="users-role {{ $roleClass }}">
                                    {{ $roleLabels[$user->role] ?? ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="users-status active">Aktif</span>
                                @else
                                    <span class="users-status inactive">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
                            <td>
                                <div class="users-actions">
                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                       class="btn btn-secondary" title="Detail" aria-label="Detail pengguna">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                       class="btn btn-secondary" title="Edit" aria-label="Edit pengguna">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->name) }} secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-secondary btn-delete"
                                                    title="Hapus akun" aria-label="Hapus akun">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="users-empty">
                                <i class="fa-solid fa-users"></i>
                                Tidak ada data pengguna yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="users-pagination">
                {{ $users->links() }}
            </div>
        @endif
    </section>

</div>

@endsection
