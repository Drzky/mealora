
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123b70">

    <title>Daftar Akun — MEALORA</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            background: #f3f8ff;
            color: #294766;
        }

        .left {
            width: 42%;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            color: white;
            background: linear-gradient(
                145deg,
                #102e59 0%,
                #164c86 48%,
                #168de2 100%
            );
        }

        .left::before,
        .left::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .left::before {
            width: 420px;
            height: 420px;
            right: -150px;
            top: -130px;
            background: rgba(104,190,255,.14);
        }

        .left::after {
            width: 350px;
            height: 350px;
            left: -130px;
            bottom: -150px;
            background: rgba(74,197,235,.13);
        }

        .brand,
        .hero-content,
        .left-footer {
            position: relative;
            z-index: 1;
        }

        .brand {
            position: absolute;
            top: 43px;
            left: 60px;
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .brand span {
            color: #58d2f3;
        }

        .hero-content {
            max-width: 450px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            margin-bottom: 25px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 30px;
            background: rgba(255,255,255,.10);
            color: #d8efff;
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .left h1 {
            font-size: clamp(34px, 3.5vw, 46px);
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .left h1 span {
            color: #6bd9f5;
        }

        .left p {
            color: #d8edff;
            line-height: 1.9;
            font-size: 13px;
        }

        .hero-features {
            display: grid;
            gap: 12px;
            margin-top: 30px;
        }

        .hero-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e4f4ff;
            font-size: 12px;
        }

        .feature-check {
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(255,255,255,.15);
            color: #75e2fa;
        }

        .left-footer {
            position: absolute;
            bottom: 30px;
            left: 60px;
            color: #b9d8f1;
            font-size: 10px;
        }

        .right {
            flex: 1;
            min-width: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px;
        }

        .form-box {
            width: 100%;
            max-width: 480px;
            padding: 5px 0 25px;
            animation: fadeUp .6s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mobile-brand {
            display: none;
            color: #123b70;
            font-size: 27px;
            font-weight: 900;
            margin-bottom: 25px;
        }

        .mobile-brand span {
            color: #168de2;
        }

        .form-box h2 {
            color: #123b70;
            font-size: 29px;
            margin-bottom: 9px;
            font-weight: 800;
        }

        .subtitle {
            color: #8195a9;
            margin-bottom: 23px;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-error {
            color: #b42335;
            background: #fff0f1;
            border: 1px solid #ffd0d5;
        }

        .field {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #294766;
            font-size: 12px;
            font-weight: 700;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce9f5;
            border-radius: 10px;
            outline: none;
            background: white;
            color: #294766;
            font-size: 12px;
            transition: .2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #168de2;
            box-shadow: 0 0 0 3px rgba(22,141,226,.10);
        }

        input::placeholder,
        textarea::placeholder {
            color: #a5b4c3;
        }

        textarea {
            min-height: 85px;
            resize: vertical;
        }

        .account-options {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin: 12px 0 20px;
        }

        .account-option {
            display: block;
            padding: 16px;
            border: 1.5px solid #dce9f5;
            border-radius: 12px;
            background: white;
            cursor: pointer;
            text-align: center;
            transition: .2s;
        }

        .account-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
            width: 1px;
            height: 1px;
        }

        .account-option:has(input:checked) {
            border-color: #168de2;
            background: #eaf6ff;
            box-shadow: 0 5px 16px rgba(22,141,226,.10);
        }

        .account-icon {
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 9px;
            border-radius: 11px;
            background: #eaf4ff;
            color: #168de2;
            font-size: 18px;
        }

        .account-option strong {
            display: block;
            color: #123b70;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .account-option span {
            color: #8195a9;
            font-size: 10px;
        }

        .merchant-fields,
        .driver-fields {
            display: none;
            margin-top: 22px;
            padding: 20px;
            border: 1px solid #dce9f5;
            border-radius: 13px;
            background: #f7fbff;
        }

        .merchant-fields.active,
        .driver-fields.active {
            display: block;
            animation: fadeUp .3s ease;
        }

        .merchant-fields h3,
        .driver-fields h3 {
            color: #123b70;
            font-size: 16px;
            margin-bottom: 7px;
        }

        .section-note {
            color: #8195a9;
            font-size: 11px;
            line-height: 1.6;
            margin-bottom: 17px;
        }

        .merchant-fields .field:last-child,
        .driver-fields .field:last-child {
            margin-bottom: 0;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #168de2;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 11px;
            margin-top: 23px;
            background: linear-gradient(110deg, #123b70, #168de2);
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(22,141,226,.20);
            transition: .25s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(22,141,226,.30);
        }

        .login {
            text-align: center;
            margin-top: 23px;
            color: #8195a9;
            font-size: 12px;
        }

        .login a {
            color: #168de2;
            text-decoration: none;
            font-weight: 800;
        }

        .login a:hover {
            text-decoration: underline;
        }

        .bottom-note {
            margin-top: 30px;
            text-align: center;
            color: #a2b1bf;
            font-size: 10px;
        }

        @media(max-width: 900px) {
            .left {
                width: 38%;
                padding: 35px;
            }

            .brand,
            .left-footer {
                left: 35px;
            }

            .right {
                padding: 30px;
            }
        }

        @media(max-width: 650px) {
            body {
                display: block;
            }

            .left {
                display: none;
            }

            .right {
                min-height: 100vh;
                padding: 30px 22px;
            }

            .mobile-brand {
                display: block;
            }

            .form-box h2 {
                font-size: 26px;
            }
        }

        @media(max-width: 380px) {
            .account-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <section class="left">

        <div class="brand">MEAL<span>ORA.</span></div>

        <div class="hero-content">

            <div class="hero-label">
                JOIN THE MEALORA EXPERIENCE
            </div>

            <h1>
                Join the smarter<br>
                <span>food experience.</span>
            </h1>

            <p>
                Bergabung dengan MEALORA dan nikmati pengalaman
                kuliner yang lebih personal, praktis, dan cerdas.
                Mulai perjalanan kulinermu bersama kami!
            </p>

            <div class="hero-features">
                <div class="hero-feature">
                    <span class="feature-check">✓</span>
                    Pesan makanan dengan mudah.
                </div>

                <div class="hero-feature">
                    <span class="feature-check">✓</span>
                    Temukan berbagai pilihan merchant.
                </div>

                <div class="hero-feature">
                    <span class="feature-check">✓</span>
                    Kelola toko dan pesanan dalam satu platform.
                </div>
            </div>

        </div>

        <div class="left-footer">
            © {{ date('Y') }} MEALORA. All rights reserved.
        </div>

    </section>

    <section class="right">

        <div class="form-box">

            <div class="mobile-brand">
                MEAL<span>ORA.</span>
            </div>

            <h2>Daftar Akun</h2>

            <p class="subtitle">
                Pilih jenis akun dan mulai pengalamanmu bersama MEALORA.
            </p>

            @if($errors->any())
                <div class="alert alert-error">
                    <strong>Registrasi belum berhasil.</strong>

                    <ul style="padding-left:18px; margin-top:7px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label>Jenis Akun</label>

                <div class="account-options">

                    <label class="account-option">

                        <input
                            type="radio"
                            name="account_type"
                            value="customer"
                            {{ old('account_type', 'customer') === 'customer' ? 'checked' : '' }}
                            required
                        >

                        <div class="account-icon">🛍</div>

                        <strong>Customer</strong>

                        <span>Ingin membeli makanan</span>

                    </label>

                    <label class="account-option">

                        <input
                            type="radio"
                            name="account_type"
                            value="merchant"
                            {{ old('account_type') === 'merchant' ? 'checked' : '' }}
                            required
                        >

                        <div class="account-icon">🏪</div>

                        <strong>Merchant</strong>

                        <span>Ingin membuka toko</span>

                    </label>

                    <label class="account-option">

                        <input
                            type="radio"
                            name="account_type"
                            value="driver"
                            {{ old('account_type') === 'driver' ? 'checked' : '' }}
                            required
                        >

                        <div class="account-icon">🛵</div>

                        <strong>Driver</strong>

                        <span>Ingin mengantar pesanan</span>

                    </label>

                </div>

                <div class="field">
                    <label for="name">Nama Lengkap</label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="field">
                    <label for="email">Email Address</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email aktif"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="field">
                    <label for="phone">Nomor Telepon</label>

                    <input
                        id="phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Contoh: 081234567890"
                        autocomplete="tel"
                    >
                </div>

                <div class="field">
                    <label for="password">Password</label>

                    <div class="password-wrapper">

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Buat password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', this)"
                        >
                            Lihat
                        </button>

                    </div>
                </div>

                <div class="field">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password_confirmation', this)"
                        >
                            Lihat
                        </button>

                    </div>
                </div>

                {{-- INFORMASI TOKO MERCHANT --}}
                <div
                    id="merchantFields"
                    class="merchant-fields {{ old('account_type') === 'merchant' ? 'active' : '' }}"
                >

                    <h3>Informasi Toko</h3>

                    <p class="section-note">
                        Lengkapi informasi berikut untuk mendaftarkan
                        tokomu di MEALORA. Pendaftaran toko akan
                        melalui proses persetujuan Admin.
                    </p>

                    <div class="field">
                        <label for="store_name">Nama Toko</label>

                        <input
                            id="store_name"
                            type="text"
                            name="store_name"
                            value="{{ old('store_name') }}"
                            placeholder="Contoh: Dapur Nusantara"
                            maxlength="255"
                            {{ old('account_type') === 'merchant' ? 'required' : 'disabled' }}
                        >
                    </div>

                    <div class="field">
                        <label for="address">Alamat Toko</label>

                        <textarea
                            id="address"
                            name="address"
                            placeholder="Masukkan alamat lengkap toko"
                            maxlength="1000"
                            {{ old('account_type') === 'merchant' ? 'required' : 'disabled' }}
                        >{{ old('address') }}</textarea>
                    </div>

                    <div class="field">
                        <label for="city">Kota</label>

                        <input
                            id="city"
                            type="text"
                            name="city"
                            value="{{ old('city') }}"
                            placeholder="Contoh: Jakarta"
                            maxlength="100"
                            {{ old('account_type') === 'merchant' ? 'required' : 'disabled' }}
                        >
                    </div>

                </div>

                {{-- INFORMASI DRIVER --}}
                <div
                    id="driverFields"
                    class="driver-fields {{ old('account_type') === 'driver' ? 'active' : '' }}"
                >

                    <h3>Informasi Kendaraan Driver</h3>

                    <p class="section-note">
                        Lengkapi data kendaraan yang akan digunakan untuk
                        mengantar pesanan. Akun Driver akan diperiksa dan
                        disetujui oleh Admin sebelum dapat menerima pesanan.
                    </p>

                    <div class="field">
                        <label for="vehicle_type">Jenis Kendaraan</label>

                        <select
                            id="vehicle_type"
                            name="vehicle_type"
                            {{ old('account_type') === 'driver' ? 'required' : 'disabled' }}
                        >
                            <option value="">Pilih jenis kendaraan</option>
                            <option value="motorcycle" {{ old('vehicle_type') === 'motorcycle' ? 'selected' : '' }}>
                                Sepeda Motor
                            </option>
                            <option value="car" {{ old('vehicle_type') === 'car' ? 'selected' : '' }}>
                                Mobil
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="vehicle_number">Nomor Polisi Kendaraan</label>

                        <input
                            id="vehicle_number"
                            type="text"
                            name="vehicle_number"
                            value="{{ old('vehicle_number') }}"
                            placeholder="Contoh: B 1234 ABC"
                            maxlength="30"
                            autocomplete="off"
                            {{ old('account_type') === 'driver' ? 'required' : 'disabled' }}
                        >
                    </div>

                </div>

                <button type="submit" class="btn">
                    Daftar Sekarang →
                </button>

            </form>

            <div class="login">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk Sekarang</a>
            </div>

            <div class="bottom-note">
                Create your account · MEALORA Platform
            </div>

        </div>

    </section>

    <script>
        const accountOptions = document.querySelectorAll(
            'input[name="account_type"]'
        );

        const merchantFields = document.getElementById('merchantFields');
        const driverFields = document.getElementById('driverFields');

        const merchantInputs = merchantFields.querySelectorAll('input, textarea');
        const driverInputs = driverFields.querySelectorAll('input, select');
        const phoneInput = document.getElementById('phone');

        function updateAccountForm() {

            const selected = document.querySelector(
                'input[name="account_type"]:checked'
            );

            const accountType = selected?.value ?? 'customer';
            const isMerchant = accountType === 'merchant';
            const isDriver = accountType === 'driver';

            merchantFields.classList.toggle('active', isMerchant);
            driverFields.classList.toggle('active', isDriver);

            merchantInputs.forEach(input => {
                input.disabled = !isMerchant;
                input.required = isMerchant;
            });

            driverInputs.forEach(input => {
                input.disabled = !isDriver;
                input.required = isDriver;
            });

            phoneInput.required = isMerchant || isDriver;
        }

        accountOptions.forEach(option => {
            option.addEventListener(
                'change',
                updateAccountForm
            );
        });

        function togglePassword(id, button) {

            const input = document.getElementById(id);

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                button.textContent = 'Lihat';
            }
        }

        updateAccountForm();
    </script>

</body>
</html>
