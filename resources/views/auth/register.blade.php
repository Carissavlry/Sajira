<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sajira - Daftar</title>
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

        .register-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(16px, 3vh, 40px) clamp(16px, 4vw, 60px);
        }

        .register-canvas {
            position: relative;
            width: min(960px, 92vw);
            border-radius: 20px;
            overflow: hidden;
            box-shadow:
                0 32px 72px rgba(8, 36, 28, 0.40),
                0 2px 0 rgba(255,255,255,0.18) inset;
        }

        .stage-image {
            display: block;
            width: 100%;
            height: auto;
            user-select: none;
            -webkit-user-drag: none;
        }

        .register-form {
            position: absolute;
            top: 50%;
            right: 4.1%;
            transform: translateY(-50%);
            width: min(352px, 35.8%);
            padding: 8px 0;
        }

        .register-title {
            font-family: 'Manrope', sans-serif;
            text-align: center;
            font-size: clamp(25px, 2.6vw, 36px);
            letter-spacing: 3px;
            color: var(--text-dark);
            font-weight: 900;
            margin-bottom: 2px;
        }

        .register-title-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 5px 0 3px;
        }
        .register-title-bar span {
            display: block;
            height: 1.5px;
            width: 40px;
            background: var(--line);
            border-radius: 99px;
        }
        .register-title-bar em {
            font-style: normal;
            font-size: 10px;
            font-weight: 600;
            color: var(--text-soft);
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        .register-subtitle {
            margin-bottom: 9px;
            text-align: center;
            font-size: clamp(10px, 0.8vw, 12px);
            font-weight: 500;
            color: var(--text-soft);
        }

        .role-label-text {
            display: block;
            text-align: center;
            font-size: 9.5px;
            font-weight: 800;
            color: #8a9ba6;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .role-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px;
            margin-bottom: 9px;
        }

        .role-card { position: relative; cursor: pointer; }
        .role-card input[type="radio"] {
            position: absolute;
            opacity: 0; width: 0; height: 0;
        }

        .role-card-inner {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 10px;
            border: 1.5px solid var(--line);
            background: rgba(255,255,255,0.80);
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s, transform 0.18s;
            user-select: none;
            min-height: 50px;
        }

        .role-card-inner:hover {
            border-color: var(--accent);
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(13,92,68,0.12);
        }

        .role-card input:checked ~ .role-card-inner {
            border-color: var(--green-mid);
            background: rgba(26,122,87,0.07);
            box-shadow: 0 0 0 2.5px rgba(26,122,87,0.15);
        }

        .role-icon-wrap {
            width: 31px;
            height: 31px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.2s;
        }
        .role-icon-wrap.consumer-icon {
            background: rgba(99,176,141,0.14);
            color: var(--green-mid);
        }
        .role-icon-wrap.merchant-icon {
            background: rgba(13,92,68,0.11);
            color: var(--green-dark);
        }
        .role-card input:checked ~ .role-card-inner .consumer-icon {
            background: rgba(26,122,87,0.20);
        }
        .role-card input:checked ~ .role-card-inner .merchant-icon {
            background: rgba(13,92,68,0.18);
        }
        .role-icon-wrap svg { width: 17px; height: 17px; }

        .role-text { flex: 1; min-width: 0; }
        .role-name {
            font-family: 'Manrope', sans-serif;
            font-size: 11px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: 0.3px;
            line-height: 1.2;
        }
        .role-desc {
            font-size: 8.8px;
            font-weight: 500;
            color: var(--text-soft);
            line-height: 1.3;
            margin-top: 2px;
        }

        .role-check {
            position: absolute;
            top: 6px; right: 7px;
            width: 14px; height: 14px;
            border-radius: 50%;
            background: var(--green-mid);
            display: none;
            align-items: center;
            justify-content: center;
        }
        .role-check svg { width: 7px; height: 7px; color: #fff; stroke-width: 3.5; }
        .role-card input:checked ~ .role-card-inner .role-check { display: flex; }

        .auth-error {
            margin-bottom: 8px;
            padding: 7px 11px;
            border-radius: 10px;
            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: #c22626;
            background: rgba(194,38,38,0.08);
        }

        .auth-success {
            margin-bottom: 8px;
            padding: 7px 11px;
            border-radius: 10px;
            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: #0d5c44;
            background: rgba(13,92,68,0.08);
        }

        .form-field { margin-bottom: 7px; }
        .input-wrap { position: relative; isolation: isolate; }

        .input-icon {
            position: absolute;
            left: 12px; top: 50%;
            width: 15px; height: 15px;
            transform: translateY(-50%);
            color: #8a9ba6;
            pointer-events: none;
            z-index: 2;
        }

        .form-control {
            width: 100%;
            height: 42px;
            border-radius: 10px;
            border: 1.5px solid var(--line);
            background: rgba(255,255,255,0.82);
            color: #3a4a52;
            font-size: 12px;
            font-family: 'Manrope', sans-serif;
            font-weight: 600;
            padding: 0 13px 0 39px;
            outline: none;
            box-shadow: 0 3px 10px rgba(15,35,45,0.06);
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control::placeholder { color: #9aabb6; font-weight: 500; }
        .form-control:focus {
            border-color: var(--line-focus);
            box-shadow: 0 0 0 3px rgba(93,174,143,0.18);
            background: rgba(255,255,255,0.96);
        }
        .form-control.has-toggle { padding-right: 41px; }
        .form-control.is-invalid {
            border-color: #e9a5a5;
            box-shadow: 0 0 0 3px rgba(194,38,38,0.1);
        }

        .toggle-password {
            position: absolute;
            right: 9px; top: 50%;
            width: 22px; height: 22px;
            transform: translateY(-50%);
            border: 0; padding: 0;
            display: inline-flex; align-items: center; justify-content: center;
            color: #8a9ba6;
            background: transparent;
            cursor: pointer;
            transition: color 0.2s;
            z-index: 2;
        }
        .toggle-password svg { width: 15px; height: 15px; }
        .toggle-password .icon-show { display: block; }
        .toggle-password .icon-hide { display: none; }
        .toggle-password.is-visible .icon-show { display: none; }
        .toggle-password.is-visible .icon-hide { display: block; }
        .toggle-password.is-visible { color: var(--green-mid); }

        .field-error {
            margin-top: 4px;
            color: var(--error);
            font-size: 10px;
            font-weight: 700;
        }

        .btn-primary {
            width: 100%;
            height: 43px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2.2px;
            font-family: 'Manrope', sans-serif;
            font-size: 11.5px;
            font-weight: 800;
            background: linear-gradient(100deg, var(--green-light) 0%, var(--green-dark) 100%);
            box-shadow: 0 10px 26px rgba(13,92,68,0.32);
            transition: transform 0.18s, box-shadow 0.18s;
            margin-top: 2px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 34px rgba(13,92,68,0.40);
        }
        .btn-primary:active { transform: translateY(0); }

        .divider {
            margin: 8px 0 7px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #98a8b2;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1;
            height: 1px; background: var(--line);
        }

        .oauth-row { display: grid; grid-template-columns: 1fr; gap: 8px; }

        .btn-oauth {
            width: 100%;
            height: 39px;
            border-radius: 10px;
            border: 1.5px solid var(--line);
            background: rgba(255,255,255,0.90);
            color: #4a5860;
            font-size: 11.5px;
            font-family: 'Manrope', sans-serif;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center; justify-content: center;
            gap: 9px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            transition: transform 0.18s, border-color 0.18s, box-shadow 0.18s;
            cursor: pointer;
        }
        .btn-oauth:hover {
            transform: translateY(-1px);
            border-color: #b0c4cc;
            box-shadow: 0 6px 18px rgba(0,0,0,0.09);
        }

        .auth-footnote {
            margin-top: 8px;
            text-align: center;
            color: #6e7f8a;
            font-size: 11.5px;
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

        @media (max-width: 900px) {
            .register-canvas { width: min(820px, 96vw); }
            .register-form {
                right: 2%;
                width: min(330px, 41.5%);
                padding: 16px 12px;
                background: rgba(255,255,255,0.92);
                backdrop-filter: blur(6px);
                border-radius: 16px;
            }
            .register-title { font-size: 28px; }
        }

        @media (max-width: 620px) {
            .register-page { padding: 14px; }
            .register-canvas {
                width: 96vw;
                min-height: 620px;
                background-image: url('{{ asset("images/bg.png") }}');
                background-size: cover;
                background-position: center;
            }
            .stage-image { display: none; }
            .register-form {
                left: 50%; right: auto; top: 50%;
                transform: translate(-50%, -50%);
                width: calc(100% - 28px);
                max-width: 380px;
                padding: 18px 15px;
                background: rgba(255,255,255,0.94);
                backdrop-filter: blur(10px);
                border-radius: 18px;
            }
            .register-title { font-size: 24px; }
            .form-control { height: 42px; }
            .btn-primary { height: 43px; }
        }
    </style>
</head>
<body>
    <main class="register-page">
        <div class="register-canvas">

            <img class="stage-image"
                 src="{{ asset('images/regist.png') }}"
                 alt=""
                 loading="eager"
                 decoding="async">

            <section class="register-form">

                <h1 class="register-title">DAFTAR</h1>
                <div class="register-title-bar">
                    <span></span>
                    <em>Welcome to the Application</em>
                    <span></span>
                </div>
                <p class="register-subtitle">Buat akunmu dan mulai hemat hari ini.</p>

                @if($errors->any())
                    <div class="auth-error">{{ $errors->first() }}</div>
                @endif

                @if(session('success'))
                    <div class="auth-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- PILIH ROLE --}}
                    <span class="role-label-text">Daftar sebagai</span>
                    <div class="role-grid">

                        {{-- Consumer --}}
                        <label class="role-card">
                            <input type="radio" name="role" value="consumer" id="role-consumer"
                                   {{ old('role', 'consumer') === 'consumer' ? 'checked' : '' }}
                                   required>
                            <div class="role-card-inner">
                                <div class="role-check">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div class="role-icon-wrap consumer-icon">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                                    </svg>
                                </div>
                                <div class="role-text">
                                    <div class="role-name">Consumer</div>
                                    <div class="role-desc">Beli makanan Sajira dengan harga hemat</div>
                                </div>
                            </div>
                        </label>

                        {{-- Merchant --}}
                        <label class="role-card">
                            <input type="radio" name="role" value="merchant" id="role-merchant"
                                   {{ old('role') === 'merchant' ? 'checked' : '' }}
                                   required>
                            <div class="role-card-inner">
                                <div class="role-check">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div class="role-icon-wrap merchant-icon">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                                    </svg>
                                </div>
                                <div class="role-text">
                                    <div class="role-name">Merchant</div>
                                    <div class="role-desc">Jual sisa produksi & kurangi food waste</div>
                                </div>
                            </div>
                        </label>

                    </div>
                    @error('role')<p class="field-error" style="margin-top:-7px;margin-bottom:8px;">{{ $message }}</p>@enderror

                    {{-- Nama --}}
                    <div class="form-field">
                        <label class="sr-only" for="name">Nama Lengkap</label>
                        <div class="input-wrap">
                            <svg class="input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                            </svg>
                            <input id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   type="text" name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Nama Lengkap"
                                   autocomplete="name"
                                   required autofocus>
                        </div>
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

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
                                   autocomplete="email"
                                   required>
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
                                   autocomplete="new-password"
                                   required>
                            <button type="button" class="toggle-password" data-target="password" aria-label="Tampilkan password">
                                <svg class="icon-show" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1 1 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.01 9.963 7.178a1 1 0 0 1 0 .644C20.573 16.49 16.638 19.5 12 19.5c-4.64 0-8.577-3.01-9.964-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                <svg class="icon-hide" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18"/><path stroke-linecap="round" stroke-linejoin="round" d="M10.58 10.58a2 2 0 1 0 2.83 2.83"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.09A10.94 10.94 0 0 1 12 4.91c4.64 0 8.58 3.01 9.96 7.18-.5 1.5-1.33 2.86-2.41 3.96M6.23 6.23C4.57 7.47 3.3 9.2 2.04 12.09c1.39 4.17 5.32 7.18 9.96 7.18 1.76 0 3.41-.43 4.86-1.18"/></svg>
                            </button>
                        </div>
                        @error('password')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="form-field">
                        <label class="sr-only" for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-wrap">
                            <svg class="input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                            </svg>
                            <input id="password_confirmation"
                                   class="form-control has-toggle"
                                   type="password" name="password_confirmation"
                                   placeholder="Konfirmasi Password"
                                   autocomplete="new-password"
                                   required>
                            <button type="button" class="toggle-password" data-target="password_confirmation" aria-label="Tampilkan konfirmasi password">
                                <svg class="icon-show" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1 1 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.01 9.963 7.178a1 1 0 0 1 0 .644C20.573 16.49 16.638 19.5 12 19.5c-4.64 0-8.577-3.01-9.964-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                <svg class="icon-hide" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18"/><path stroke-linecap="round" stroke-linejoin="round" d="M10.58 10.58a2 2 0 1 0 2.83 2.83"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.09A10.94 10.94 0 0 1 12 4.91c4.64 0 8.58 3.01 9.96 7.18-.5 1.5-1.33 2.86-2.41 3.96M6.23 6.23C4.57 7.47 3.3 9.2 2.04 12.09c1.39 4.17 5.32 7.18 9.96 7.18 1.76 0 3.41-.43 4.86-1.18"/></svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">DAFTAR SEKARANG</button>
                </form>

                <div class="divider"><span>ATAU</span></div>

                {{-- Google OAuth — membawa role yang dipilih --}}
                <div class="oauth-row">
                    <form id="google-register-form" method="GET" action="{{ route('auth.redirect', 'google') }}">
                        <input type="hidden" name="role" id="google-role-input" value="consumer">
                        <button type="submit" class="btn-oauth">
                            <svg width="17" height="17" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a6 6 0 0 1-2.21 3.31v2.77h3.57a10.95 10.95 0 0 0 3.28-8.09Z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77a6.5 6.5 0 0 1-3.71 1.06 6.53 6.53 0 0 1-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23Z"/>
                                <path fill="#FBBC05" d="M5.84 14.09a6.5 6.5 0 0 1 0-4.18V7.07H2.18A10.98 10.98 0 0 0 1 12c0 1.78.43 3.45 1.18 4.93l2.85-2.22.81-.62Z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15A10.9 10.9 0 0 0 12 1C7.7 1 3.99 3.47 2.18 7.07l3.66 2.84A6.53 6.53 0 0 1 12 5.38Z"/>
                            </svg>
                            <span>Daftar dengan Google</span>
                        </button>
                    </form>
                </div>

                <p class="auth-footnote">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </p>

            </section>
        </div>
    </main>

    <script>
        // Toggle password visibility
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

        // Sync role yang dipilih ke form Google OAuth
        document.querySelectorAll('input[name="role"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.getElementById('google-role-input').value = this.value;
            });
        });
    </script>
</body>
</html>
