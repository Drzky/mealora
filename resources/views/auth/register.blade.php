<x-guest-layout>
    <style>
        /* =====================================================
           MEALORA AUTH — SKY POP 3D
           Visual only: no database, route, or validation changes
        ====================================================== */

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 18%, rgba(111, 205, 255, .25), transparent 27%),
                radial-gradient(circle at 88% 78%, rgba(190, 174, 255, .25), transparent 30%),
                linear-gradient(135deg, #eaf5ff 0%, #f2f0ff 52%, #e9f8ff 100%) !important;
            background-attachment: fixed !important;
        }

        .mealora-register-page {
            width: 100%;
            max-width: 1060px;
            margin: 0 auto;
            padding: 26px 18px;
            color: #244675;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .mealora-register-layout {
            display: grid;
            grid-template-columns: minmax(220px, .82fr) minmax(340px, 1fr);
            align-items: center;
            gap: 30px;
        }

        /* Left visual panel: deliberately minimal text */
        .mealora-welcome {
            position: relative;
            min-height: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 38px 28px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.78);
            border-radius: 30px;
            background:
                radial-gradient(circle at 78% 20%, rgba(255,255,255,.36), transparent 23%),
                linear-gradient(145deg, #2868c9 0%, #438ee8 53%, #8a9aee 100%);
            box-shadow: 0 10px 0 rgba(53,101,184,.14), 0 24px 48px rgba(48,89,157,.20);
            color: #fff;
            isolation: isolate;
            animation: mealoraPanelFloat 6s ease-in-out infinite;
        }

        .mealora-welcome::before,
        .mealora-welcome::after {
            content: "";
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            pointer-events: none;
        }

        .mealora-welcome::before {
            width: 260px;
            height: 260px;
            top: -105px;
            right: -90px;
            background: rgba(255,255,255,.13);
            box-shadow: 0 0 0 22px rgba(255,255,255,.06), 0 0 0 48px rgba(255,255,255,.035);
        }

        .mealora-welcome::after {
            width: 190px;
            height: 190px;
            bottom: -95px;
            left: -65px;
            background: rgba(143,229,255,.20);
        }

        .mealora-welcome-brand {
            font-size: 31px;
            line-height: 1;
            font-weight: 950;
            letter-spacing: -1.5px;
            text-shadow: 0 4px 0 rgba(20,57,122,.15);
        }

        .mealora-welcome-brand span { color: #a9edff; }

        .mealora-welcome-tag {
            margin-top: 7px;
            color: rgba(255,255,255,.78);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 2.7px;
        }

        .mealora-food-orbit {
            position: relative;
            width: 190px;
            height: 190px;
            display: grid;
            place-items: center;
            margin: 38px auto 28px;
            border: 1px solid rgba(255,255,255,.32);
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,.25), rgba(255,255,255,.05) 68%);
            box-shadow: inset 0 0 30px rgba(255,255,255,.14), 0 18px 32px rgba(20,55,120,.16);
            animation: mealoraOrbitFloat 5s ease-in-out infinite;
        }

        .mealora-food-orbit::before,
        .mealora-food-orbit::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 50%;
        }

        .mealora-food-orbit::before { inset: 13px; }
        .mealora-food-orbit::after { inset: -12px; border-style: dashed; opacity: .55; }

        .mealora-food-emoji {
            font-size: 90px;
            filter: drop-shadow(0 15px 10px rgba(20,49,105,.25));
            transform: translateZ(25px);
        }

        .mealora-welcome-copy {
            max-width: 280px;
            margin: 0 auto;
            text-align: center;
        }

        .mealora-welcome-copy h2 {
            margin: 0 0 8px;
            color: #fff;
            font-size: clamp(20px, 2.5vw, 27px);
            line-height: 1.15;
            font-weight: 900;
            letter-spacing: -.6px;
        }

        .mealora-welcome-copy p {
            margin: 0;
            color: rgba(255,255,255,.82);
            font-size: 11px;
            line-height: 1.6;
        }

        .mealora-sparkle {
            position: absolute;
            color: rgba(255,255,255,.8);
            font-size: 22px;
            animation: mealoraTwinkle 3.5s ease-in-out infinite;
        }
        .mealora-sparkle.one { top: 28%; left: 12%; }
        .mealora-sparkle.two { right: 12%; bottom: 25%; animation-delay: -1.4s; }
        .mealora-sparkle.three { top: 13%; right: 22%; font-size: 14px; animation-delay: -.7s; }

        /* Register card */
        .mealora-register-card {
            position: relative;
            overflow: hidden;
            padding: 34px 36px;
            border: 1px solid rgba(255,255,255,.96);
            border-radius: 30px;
            background: linear-gradient(145deg, rgba(255,255,255,.98), rgba(240,247,255,.96));
            box-shadow: 0 10px 0 rgba(108,151,220,.13), 0 24px 48px rgba(56,94,165,.16);
            transform-style: preserve-3d;
            animation: mealoraCardFloat 5.5s ease-in-out infinite;
        }

        .mealora-register-card::before {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            top: -120px;
            right: -65px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(110,202,255,.20), rgba(177,158,255,.22));
            pointer-events: none;
        }

        .mealora-register-content { position: relative; z-index: 1; }

        .mealora-card-heading { margin-bottom: 24px; }

        .mealora-card-heading h1 {
            margin: 0;
            color: #244b88;
            font-size: 25px;
            line-height: 1.15;
            font-weight: 950;
            letter-spacing: -.8px;
        }

        .mealora-card-heading p {
            margin: 7px 0 0;
            color: #8799b6;
            font-size: 11px;
            line-height: 1.5;
        }

        .mealora-field { margin-bottom: 16px; }

        .mealora-label {
            display: block;
            margin-bottom: 7px;
            color: #385b89;
            font-size: 11px;
            font-weight: 850;
        }

        .mealora-input-wrap { position: relative; }

        .mealora-input {
            display: block;
            width: 100%;
            height: 47px;
            padding: 0 14px;
            border: 1.5px solid #e0eafa;
            border-radius: 14px;
            outline: none;
            color: #294d80;
            background: rgba(255,255,255,.94);
            font-size: 12px;
            box-shadow: 0 4px 0 rgba(103,150,222,.07);
            transition: border-color .22s ease, box-shadow .22s ease, transform .22s ease;
        }

        .mealora-input::placeholder { color: #a9b8ce; }

        .mealora-input:focus {
            border-color: #70adf2;
            background: #fff;
            box-shadow: 0 4px 0 rgba(80,145,225,.12), 0 0 0 4px rgba(91,163,245,.12);
            transform: translateY(-2px);
        }

        .mealora-input.has-toggle { padding-right: 66px; }

        .mealora-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            padding: 5px 7px;
            border: 0;
            border-radius: 8px;
            color: #5482bd;
            background: #edf5ff;
            font-size: 10px;
            font-weight: 850;
            cursor: pointer;
        }

        .mealora-toggle:hover { background: #e1efff; }

        .mealora-error {
            display: block;
            margin-top: 6px;
            color: #dc6382;
            font-size: 10px;
            font-weight: 650;
        }

        .mealora-register-button {
            width: 100%;
            min-height: 49px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 22px;
            border: 0;
            border-radius: 15px;
            color: #fff;
            background: linear-gradient(110deg, #2868df, #438ff5 60%, #69c9f5);
            box-shadow: 0 6px 0 #2455b5, 0 12px 20px rgba(49,111,218,.23);
            font-size: 12px;
            font-weight: 900;
            letter-spacing: .25px;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }

        .mealora-register-button:hover {
            transform: translateY(-3px);
            filter: saturate(1.08);
            box-shadow: 0 9px 0 #2455b5, 0 16px 25px rgba(49,111,218,.27);
        }

        .mealora-register-button:active {
            transform: translateY(3px);
            box-shadow: 0 2px 0 #2455b5;
        }

        .mealora-login-link {
            margin-top: 21px;
            padding-top: 17px;
            border-top: 1px solid #e9eff9;
            color: #8799b5;
            text-align: center;
            font-size: 11px;
        }

        .mealora-login-link a {
            color: #3478dc;
            font-weight: 900;
            text-decoration: none;
        }

        .mealora-login-link a:hover { color: #725ce0; text-decoration: underline; }

        @keyframes mealoraPanelFloat {
            0%, 100% { transform: translateY(0) rotateY(0); }
            50% { transform: translateY(-5px) rotateY(-1deg); }
        }

        @keyframes mealoraCardFloat {
            0%, 100% { transform: translateY(0) rotateY(0); }
            50% { transform: translateY(-4px) rotateY(1deg); }
        }

        @keyframes mealoraOrbitFloat {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-8px) rotate(3deg); }
        }

        @keyframes mealoraTwinkle {
            0%, 100% { opacity: .45; transform: scale(.85) rotate(0); }
            50% { opacity: 1; transform: scale(1.15) rotate(18deg); }
        }

        @media (max-width: 760px) {
            .mealora-register-page { max-width: 520px; padding: 18px 14px; }
            .mealora-register-layout { grid-template-columns: 1fr; gap: 16px; }
            .mealora-welcome {
                min-height: 0;
                padding: 22px 20px;
                border-radius: 23px;
                animation: none;
            }
            .mealora-welcome-brand { font-size: 25px; }
            .mealora-food-orbit { width: 105px; height: 105px; margin: 17px auto 14px; }
            .mealora-food-emoji { font-size: 53px; }
            .mealora-welcome-copy h2 { font-size: 19px; }
            .mealora-welcome-copy p { font-size: 10px; }
            .mealora-register-card { padding: 27px 22px; border-radius: 24px; }
        }

        @media (max-width: 420px) {
            .mealora-register-page { padding: 12px 10px; }
            .mealora-welcome { padding: 18px 16px; }
            .mealora-register-card { padding: 23px 17px; }
            .mealora-card-heading h1 { font-size: 22px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .mealora-welcome, .mealora-register-card, .mealora-food-orbit, .mealora-sparkle {
                animation: none !important;
            }
            .mealora-input, .mealora-register-button { transition: none !important; }
        }
    </style>

    <div class="mealora-register-page">
        <div class="mealora-register-layout">

            <!-- LEFT: compact brand panel, minimal copy -->
            <aside class="mealora-welcome">
                <div class="mealora-welcome-brand">MEAL<span>ORA.</span></div>
                <div class="mealora-welcome-tag">SMART FOOD EXPERIENCE</div>

                <span class="mealora-sparkle one">✦</span>
                <span class="mealora-sparkle two">✧</span>
                <span class="mealora-sparkle three">✦</span>

                <div class="mealora-food-orbit" aria-hidden="true">
                    <div class="mealora-food-emoji">🥗</div>
                </div>

                <div class="mealora-welcome-copy">
                    <h2>Good food, good mood.</h2>
                    <p>Temukan makanan favoritmu dengan lebih mudah.</p>
                </div>
            </aside>

            <!-- RIGHT: registration form -->
            <section class="mealora-register-card">
                <div class="mealora-register-content">
                    <div class="mealora-card-heading">
                        <h1>Buat Akun</h1>
                        <p>Isi data singkat untuk mulai bergabung.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- NAME -->
                        <div class="mealora-field">
                            <label for="name" class="mealora-label">Nama Lengkap</label>
                            <input
                                id="name"
                                class="mealora-input"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                autofocus
                                autocomplete="name"
                            >
                            @if($errors->get('name'))
                                <span class="mealora-error">{{ $errors->first('name') }}</span>
                            @endif
                        </div>

                        <!-- EMAIL -->
                        <div class="mealora-field">
                            <label for="email" class="mealora-label">Email</label>
                            <input
                                id="email"
                                class="mealora-input"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                required
                                autocomplete="username"
                            >
                            @if($errors->get('email'))
                                <span class="mealora-error">{{ $errors->first('email') }}</span>
                            @endif
                        </div>

                        <!-- PASSWORD -->
                        <div class="mealora-field">
                            <label for="password" class="mealora-label">Password</label>
                            <div class="mealora-input-wrap">
                                <input
                                    id="password"
                                    class="mealora-input has-toggle"
                                    type="password"
                                    name="password"
                                    placeholder="Buat password"
                                    required
                                    autocomplete="new-password"
                                >
                                <button type="button" class="mealora-toggle" data-password-toggle="password">Lihat</button>
                            </div>
                            @if($errors->get('password'))
                                <span class="mealora-error">{{ $errors->first('password') }}</span>
                            @endif
                        </div>

                        <!-- CONFIRM PASSWORD -->
                        <div class="mealora-field">
                            <label for="password_confirmation" class="mealora-label">Konfirmasi Password</label>
                            <div class="mealora-input-wrap">
                                <input
                                    id="password_confirmation"
                                    class="mealora-input has-toggle"
                                    type="password"
                                    name="password_confirmation"
                                    placeholder="Ulangi password"
                                    required
                                    autocomplete="new-password"
                                >
                                <button type="button" class="mealora-toggle" data-password-toggle="password_confirmation">Lihat</button>
                            </div>
                            @if($errors->get('password_confirmation'))
                                <span class="mealora-error">{{ $errors->first('password_confirmation') }}</span>
                            @endif
                        </div>

                        <button type="submit" class="mealora-register-button">
                            Daftar Sekarang <span aria-hidden="true">→</span>
                        </button>
                    </form>

                    <div class="mealora-login-link">
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Login di sini</a>
                    </div>
                </div>
            </section>

        </div>
    </div>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function(button) {
            button.addEventListener('click', function() {
                const inputId = this.getAttribute('data-password-toggle');
                const input = document.getElementById(inputId);

                if (!input) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                this.textContent = isPassword ? 'Sembunyi' : 'Lihat';
            });
        });
    </script>
</x-guest-layout>
