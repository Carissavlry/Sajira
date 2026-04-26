<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sajira - Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --green-dark:  #0d5c44;
            --green-mid:   #1a7a57;
            --green-light: #63b08d;
            --accent:      #7dc0a7;
            --text-dark:   #3a4a52;
            --text-soft:   #7d8b97;
            --line:        #d7dee3;
            --line-focus:  #7dc0a7;
            --error:       #c22626;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--text-dark);
            background: #5a9e92;
            background-image: url('{{ asset("images/bg.png") }}');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        /* ── PAGE WRAPPER ── */
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(16px, 3vh, 40px) clamp(16px, 4vw, 60px);
        }

        /* ── CARD CANVAS ── */
        .login-canvas {
            position: relative;
            width: min(960px, 92vw);
            border-radius: 20px;
            overflow: hidden;
            box-shadow:
                0 32px 72px rgba(8, 36, 28, 0.40),
                0 2px 0 rgba(255,255,255,0.18) inset;
        }

        /* Left illustration image */
        .stage-image {
            display: block;
            width: 100%;
            height: auto;
            user-select: none;
            -webkit-user-drag: none;
        }

        /* ── FORM PANEL (floating right) ── */
        .login-form {
            position: absolute;
            top: 50%;
            right: 4.2%;
            transform: translateY(-50%);
            width: min(350px, 35.5%);
            padding: 8px 0;
        }

        /* Title */
        .login-title {
            font-family: 'Manrope', sans-serif;
            text-align: center;
            font-size: clamp(26px, 2.7vw, 38px);
            letter-spacing: -0.06em;
            color: var(--text-dark);
            font-weight: 800;
            margin-bottom: 2px;
        }

        .login-title-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 6px 0 4px;
        }
        .login-title-bar span {
            display: block;
            height: 1.5px;
            width: 44px;
            background: var(--line);
            border-radius: 99px;
        }
        .login-title-bar em {
            font-style: normal;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-soft);
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        .login-subtitle {
            margin-bottom: 12px;
            text-align: center;
            font-size: clamp(11px, 0.85vw, 13px);
            font-weight: 500;
            color: var(--text-soft);
        }

        /* Alerts */
        .auth-status {
            margin-bottom: 9px;
            padding: 8px 12px;
            border-radius: 10px;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            color: #0f654e;
            background: rgba(73, 168, 126, 0.14);
        }
        .auth-error {
            margin-bottom: 9px;
            padding: 8px 12px;
            border-radius: 10px;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            color: #c22626;
            background: rgba(194, 38, 38, 0.08);
        }

        /* Fields */
        .form-field { margin-bottom: 8px; }
        .input-wrap { position: relative; isolation: isolate; }

        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            width: 16px;
            height: 16px;
            transform: translateY(-50%);
            color: #8a9ba6;
            pointer-events: none;
            z-index: 2;
        }

        .form-control {
            width: 100%;
            height: 45px;
            border-radius: 11px;
            border: 1.5px solid var(--line);
            background: rgba(255,255,255,0.82);
            color: #3a4a52;
            font-size: 13px;
            font-family: 'Manrope', sans-serif;
            font-weight: 600;
            padding: 0 14px 0 42px;
            outline: none;
            box-shadow: 0 3px 10px rgba(15, 35, 45, 0.06);
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control::placeholder { color: #9aabb6; font-weight: 500; }
        .form-control:focus {
            border-color: var(--line-focus);
            box-shadow: 0 0 0 3px rgba(93,174,143,0.18);
            background: rgba(255,255,255,0.95);
        }
        .form-control.has-toggle { padding-right: 44px; }
        .form-control.is-invalid {
            border-color: #e9a5a5;
            box-shadow: 0 0 0 3px rgba(194,38,38,0.1);
        }

        /* Toggle password */
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            width: 24px;
            height: 24px;
            transform: translateY(-50%);
            border: 0;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #8a9ba6;
            background: transparent;
            cursor: pointer;
            transition: color 0.2s;
            z-index: 2;
        }
        .toggle-password svg { width: 16px; height: 16px; }
        .toggle-password .icon-show { display: block; }
        .toggle-password .icon-hide { display: none; }
        .toggle-password.is-visible .icon-show { display: none; }
        .toggle-password.is-visible .icon-hide { display: block; }
        .toggle-password.is-visible { color: var(--green-mid); }

        .field-error {
            margin-top: 4px;
            color: var(--error);
            font-size: 10.5px;
            font-weight: 700;
        }

        /* Inline row */
        .inline-row {
            margin: 3px 0 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .checkbox-wrap {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #5c6b74;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
        }
        .checkbox-wrap input {
            appearance: none;
            width: 16px; height: 16px;
            border-radius: 4px;
            border: 1.5px solid #8ea0ac;
            background: #f6f9f8;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            transition: background 0.2s, border-color 0.2s;
        }
        .checkbox-wrap input:checked { border-color: var(--green-mid); background: var(--green-mid); }
        .checkbox-wrap input:checked::after {
            content: '';
            position: absolute;
            top: 2px; left: 4px;
            width: 7px; height: 4px;
            border-left: 2px solid #fff;
            border-bottom: 2px solid #fff;
            transform: rotate(-45deg);
        }

        .inline-link {
            color: var(--green-dark);
            font-size: 12px;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        /* Primary button */
        .btn-primary {
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 11px;
            color: #fff;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2.4px;
            font-family: 'Manrope', sans-serif;
            font-size: 12.5px;
            font-weight: 800;
            background: linear-gradient(100deg, var(--green-light) 0%, var(--green-dark) 100%);
            box-shadow: 0 10px 28px rgba(13, 92, 68, 0.32);
            transition: transform 0.18s, filter 0.18s, box-shadow 0.18s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 36px rgba(13, 92, 68, 0.40);
        }
        .btn-primary:active { transform: translateY(0); }

        /* Divider */
        .divider {
            margin: 10px 0 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #98a8b2;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--line);
        }

        /* OAuth */
        .oauth-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .btn-oauth {
            height: 41px;
            border-radius: 11px;
            border: 1.5px solid var(--line);
            background: rgba(255,255,255,0.90);
            color: #4a5860;
            font-size: 12px;
            font-family: 'Manrope', sans-serif;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            transition: transform 0.18s, border-color 0.18s, box-shadow 0.18s;
        }
        .btn-oauth:hover {
            transform: translateY(-1px);
            border-color: #b0c4cc;
            box-shadow: 0 6px 18px rgba(0,0,0,0.09);
        }

        /* Footnote */
        .auth-footnote {
            margin-top: 10px;
            text-align: center;
            color: #6e7f8a;
            font-size: 12px;
            font-weight: 500;
        }
        .auth-footnote a {
            color: var(--green-dark);
            font-weight: 800;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .sr-only {
            position: absolute; width: 1px; height: 1px;
            padding: 0; margin: -1px; overflow: hidden;
            clip: rect(0,0,0,0); border: 0; white-space: nowrap;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .login-canvas { width: min(820px, 96vw); }
            .login-form {
                right: 2.5%;
                width: min(320px, 41%);
                padding: 16px 12px;
                background: rgba(255,255,255,0.91);
                backdrop-filter: blur(6px);
                border-radius: 16px;
            }
            .login-title { font-size: 28px; }
        }

        @media (max-width: 620px) {
            .login-page { padding: 14px; }
            .login-canvas {
                width: 96vw;
                min-height: 620px;
                background-image: url('{{ asset("images/bg.png") }}');
                background-size: cover;
                background-position: center;
            }
            .stage-image { display: none; }
            .login-form {
                left: 50%; right: auto;
                top: 50%;
                transform: translate(-50%, -50%);
                width: calc(100% - 28px);
                max-width: 380px;
                padding: 20px 16px;
                background: rgba(255,255,255,0.93);
                backdrop-filter: blur(10px);
                border-radius: 18px;
            }
            .login-title { font-size: 25px; }
            .form-control { height: 44px; }
            .btn-primary { height: 45px; }
        }
    </style>
</head>
@php($errors = $errors ?? new \Illuminate\Support\ViewErrorBag)
<body>
    <main class="login-page">
        <div class="login-canvas">

            {{-- Left: illustration (desktop/tablet) --}}
            <img class="stage-image"
                 src="{{ asset('images/login.png') }}"
                 alt=""
                 loading="eager"
                 decoding="async">

            {{-- Right: form panel --}}
            <section class="login-form">

                <h1 class="login-title">LOGIN</h1>
                <div class="login-title-bar">
                    <span></span>
                    <em>Welcome to the Application</em>
                    <span></span>
                </div>
                <p class="login-subtitle">Selamat datang kembali! Masuk ke akunmu.</p>

                @if(session('success'))
                    <div class="auth-status">{{ session('success') }}</div>
                @endif
                @if(session('status'))
                    <div class="auth-status">{{ session('status') }}</div>
                @endif
                @if(session('error'))
                    <div class="auth-error">{{ session('error') }}</div>
                @endif
                @if(isset($errors) && $errors->any())
                    <div class="auth-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="form-field">
                        <label class="sr-only" for="email">Email</label>
                        <div class="input-wrap">
                            <svg class="input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                            </svg>
                            <input id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   type="email" name="email"
                                   value="{{ old('email') }}"
                                   placeholder="Alamat Email"
                                   autocomplete="username"
                                   required autofocus>
                        </div>
                        @error('email')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-field">
                        <label class="sr-only" for="password">Password</label>
                        <div class="input-wrap">
                            <svg class="input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V7.875a4.5 4.5 0 1 0-9 0V10.5m11.25 0h-13.5A1.125 1.125 0 0 0 4.125 11.625v7.125A1.125 1.125 0 0 0 5.25 19.875h13.5a1.125 1.125 0 0 0 1.125-1.125v-7.125A1.125 1.125 0 0 0 18.75 10.5Z"/>
                            </svg>
                            <input id="password"
                                   class="form-control has-toggle @error('password') is-invalid @enderror"
                                   type="password" name="password"
                                   placeholder="Password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button" class="toggle-password" data-target="password" aria-label="Tampilkan password" aria-pressed="false">
                                <svg class="icon-show" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1 1 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.01 9.963 7.178a1 1 0 0 1 0 .644C20.573 16.49 16.638 19.5 12 19.5c-4.64 0-8.577-3.01-9.964-7.178Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                </svg>
                                <svg class="icon-hide" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.58 10.58a2 2 0 1 0 2.83 2.83"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.09A10.94 10.94 0 0 1 12 4.91c4.64 0 8.58 3.01 9.96 7.18-.5 1.5-1.33 2.86-2.41 3.96M6.23 6.23C4.57 7.47 3.3 9.2 2.04 12.09c1.39 4.17 5.32 7.18 9.96 7.18 1.76 0 3.41-.43 4.86-1.18"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Remember + Forgot --}}
                    <div class="inline-row">
                        <label class="checkbox-wrap">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat Saya</span>
                        </label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="inline-link">Lupa Password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-primary">LOGIN</button>
                </form>

                <div class="divider"><span>ATAU</span></div>

                <div class="oauth-row">
                    <a href="{{ route('auth.redirect', 'google') }}" class="btn-oauth">
                        <svg width="18" height="18" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a6 6 0 0 1-2.21 3.31v2.77h3.57a10.95 10.95 0 0 0 3.28-8.09Z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77a6.5 6.5 0 0 1-3.71 1.06 6.53 6.53 0 0 1-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23Z"/>
                            <path fill="#FBBC05" d="M5.84 14.09a6.5 6.5 0 0 1 0-4.18V7.07H2.18A10.98 10.98 0 0 0 1 12c0 1.78.43 3.45 1.18 4.93l2.85-2.22.81-.62Z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15A10.9 10.9 0 0 0 12 1C7.7 1 3.99 3.47 2.18 7.07l3.66 2.84A6.53 6.53 0 0 1 12 5.38Z"/>
                        </svg>
                        <span>Masuk dengan Google</span>
                    </a>
                </div>

                <p class="auth-footnote">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
                </p>

            </section>
        </div>
    </main>

    <script>
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.toggle-password');
            if (!btn) return;
            const field = document.getElementById(btn.dataset.target);
            if (!field) return;
            const show = field.type === 'password';
            field.type = show ? 'text' : 'password';
            btn.classList.toggle('is-visible', show);
            btn.setAttribute('aria-pressed', show);
        });
    </script>
</body>
</html>
