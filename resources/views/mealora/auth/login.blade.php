
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123b70">

    <title>Login — MEALORA</title>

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
            width: 47%;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 65px;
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
            background: rgba(104, 190, 255, .14);
            box-shadow: 0 0 100px rgba(104, 190, 255, .15);
        }

        .left::after {
            width: 350px;
            height: 350px;
            left: -130px;
            bottom: -150px;
            background: rgba(74, 197, 235, .13);
        }

        .brand,
        .hero-content,
        .left-footer {
            position: relative;
            z-index: 1;
        }

        .brand {
            position: absolute;
            top: 45px;
            left: 65px;
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .brand span {
            color: #58d2f3;
        }

        .hero-content {
            max-width: 500px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            margin-bottom: 25px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 30px;
            background: rgba(255,255,255,.10);
            color: #d8efff;
            font-size: 11px;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .hero-label::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #54dbb0;
            box-shadow: 0 0 10px #54dbb0;
        }

        .left h1 {
            font-size: clamp(35px, 4vw, 52px);
            line-height: 1.17;
            margin-bottom: 22px;
            letter-spacing: -1.5px;
        }

        .left h1 span {
            color: #6bd9f5;
        }

        .left p {
            max-width: 420px;
            color: #d4e9fb;
            line-height: 1.9;
            font-size: 14px;
        }

        .hero-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 35px;
        }

        .hero-feature {
            padding: 10px 13px;
            border-radius: 10px;
            background: rgba(255,255,255,.10);
            border: 1px solid rgba(255,255,255,.12);
            font-size: 11px;
            color: #e6f5ff;
        }

        .left-footer {
            position: absolute;
            bottom: 35px;
            left: 65px;
            color: #b9d8f1;
            font-size: 10px;
        }

        .right {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .form-box {
            width: 100%;
            max-width: 410px;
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
            margin-bottom: 35px;
        }

        .mobile-brand span {
            color: #168de2;
        }

        .welcome {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            margin-bottom: 22px;
            background: linear-gradient(135deg, #d9edff, #b9ddff);
            color: #1768ad;
            font-size: 24px;
        }

        .form-box h2 {
            color: #123b70;
            font-size: 30px;
            margin-bottom: 9px;
            font-weight: 800;
        }

        .subtitle {
            color: #8195a9;
            margin-bottom: 27px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-success {
            color: #146c43;
            background: #e4f7ed;
            border: 1px solid #bce9d0;
        }

        .alert-error {
            color: #b42335;
            background: #fff0f1;
            border: 1px solid #ffd0d5;
        }

        .field {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #294766;
            font-size: 12px;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 15px;
            border: 1px solid #dce9f5;
            border-radius: 11px;
            outline: none;
            background: white;
            color: #294766;
            font-size: 13px;
            transition: .2s;
        }

        input:focus {
            border-color: #168de2;
            box-shadow: 0 0 0 3px rgba(22,141,226,.10);
        }

        input::placeholder {
            color: #a5b4c3;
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
            right: 14px;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #168de2;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 4px 0 22px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #8195a9;
            font-size: 11px;
            cursor: pointer;
        }

        .remember input {
            width: 15px;
            height: 15px;
            accent-color: #168de2;
        }

        .forgot {
            color: #168de2;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(110deg, #123b70, #168de2);
            color: white;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(22,141,226,.20);
            transition: .25s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(22,141,226,.30);
        }

        .register {
            text-align: center;
            margin-top: 27px;
            color: #8195a9;
            font-size: 12px;
        }

        .register a {
            color: #168de2;
            text-decoration: none;
            font-weight: 800;
        }

        .register a:hover,
        .forgot:hover {
            text-decoration: underline;
        }

        .bottom-note {
            margin-top: 40px;
            text-align: center;
            color: #a2b1bf;
            font-size: 10px;
        }

        @media(max-width: 850px) {
            .left {
                width: 40%;
                padding: 35px;
            }

            .brand {
                left: 35px;
            }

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
                padding: 35px 25px;
            }

            .mobile-brand {
                display: block;
            }

            .form-box h2 {
                font-size: 27px;
            }

            .bottom-note {
                margin-top: 30px;
            }
        }
    </style>
</head>

<body>

    <section class="left">

        <div class="brand">MEAL<span>ORA.</span></div>

        <div class="hero-content">

            <div class="hero-label">
                YOUR SMART FOOD EXPERIENCE
            </div>

            <h1>
                Your food,<br>
                your <span>experience.</span>
            </h1>

            <p>
                Temukan pengalaman kuliner yang lebih personal,
                cerdas, dan menyenangkan bersama MEALORA.
                Nikmati kemudahan memesan makanan dalam satu platform.
            </p>

            <div class="hero-features">
                <div class="hero-feature">✦ Smart Food Ordering</div>
                <div class="hero-feature">✦ Trusted Merchant</div>
                <div class="hero-feature">✦ Easy Experience</div>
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

            <div class="welcome">✦</div>

            <h2>Welcome Back!</h2>

            <p class="subtitle">
                Masuk ke akun MEALORA kamu dan lanjutkan pengalaman kulinermu.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-success">
                    {{ session('info') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email Address</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email kamu"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="field">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="form-options">

                    <label class="remember">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >
                        Ingat saya
                    </label>

                    @if(Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="forgot"
                        >
                            Lupa password?
                        </a>
                    @endif

                </div>

                <button type="submit" class="btn">
                    Masuk ke MEALORA →
                </button>

            </form>

            <div class="register">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar Sekarang</a>
            </div>

            <div class="bottom-note">
                Secure login · MEALORA Platform
            </div>

        </div>

    </section>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>
</html>
