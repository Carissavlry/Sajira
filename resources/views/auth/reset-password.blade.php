<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sajira</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --green-dark: #0d5c44;
            --green-mid: #1a7a57;
            --green-light: #63b08d;
            --text-dark: #31464a;
            --text-soft: #72838d;
            --line: #d8e2e0;
            --danger: #c94f4f;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--text-dark);
            background: #5a9e92;
            background-image: url('{{ asset("images/bg.png") }}');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .page-shell {
            width: 100%;
            max-width: 448px;
        }

        .brand-lockup {
            text-align: center;
            margin-bottom: 22px;
        }

        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-name {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.05em;
            color: #ffffff;
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.18);
        }

        .brand-tagline {
            margin-top: 8px;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            letter-spacing: 0.01em;
        }

        .card {
            position: relative;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow:
                0 28px 60px rgba(9, 39, 33, 0.28),
                0 10px 26px rgba(0, 0, 0, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.45);
            padding: 30px 28px 26px;
            backdrop-filter: blur(16px);
        }

        .card::before {
            content: '';
            position: absolute;
            inset: -24% auto auto -14%;
            width: 180px;
            height: 180px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(99, 176, 141, 0.22) 0%, rgba(99, 176, 141, 0) 70%);
            pointer-events: none;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 999px;
            background: #f5faf8;
            border: 1px solid #e2ece8;
            color: var(--green-dark);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 18px;
            position: relative;
            z-index: 1;
        }

        .eyebrow .material-symbols-outlined {
            font-size: 17px;
            font-variation-settings: 'FILL' 1, 'wght' 600, 'GRAD' 0, 'opsz' 24;
        }

        .title {
            position: relative;
            z-index: 1;
            font-size: 29px;
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -0.06em;
            margin-bottom: 10px;
            color: #24383d;
        }

        .description {
            position: relative;
            z-index: 1;
            color: var(--text-soft);
            font-size: 14px;
            line-height: 1.75;
            margin-bottom: 22px;
        }

        .panel {
            position: relative;
            z-index: 1;
            padding: 16px;
            border-radius: 18px;
            background: linear-gradient(180deg, rgba(248, 251, 250, 0.96), rgba(244, 248, 247, 0.94));
            border: 1px solid #e7efec;
            margin-bottom: 18px;
        }

        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #58706e;
            margin-bottom: 10px;
        }

        .input-wrap {
            position: relative;
            isolation: isolate;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #86a29f;
            font-size: 18px;
            pointer-events: none;
            z-index: 2;
        }

        .with-toggle {
            padding-right: 54px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 24px;
            height: 24px;
            border: 0;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            color: #8a9ba6;
            cursor: pointer;
            transition: color .2s;
            z-index: 2;
        }

        .toggle-password:hover {
            color: var(--green-mid);
        }

        .toggle-password svg { width: 16px; height: 16px; }
        .toggle-password .icon-show { display: block; }
        .toggle-password .icon-hide { display: none; }
        .toggle-password.is-visible .icon-show { display: none; }
        .toggle-password.is-visible .icon-hide { display: block; }
        .toggle-password.is-visible { color: var(--green-mid); }

        .form-control {
            width: 100%;
            height: 54px;
            border-radius: 16px;
            border: 1.5px solid var(--line);
            background: #ffffff;
            padding: 0 16px 0 46px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            box-shadow: 0 6px 18px rgba(14, 48, 38, 0.05);
            transition: border-color .2s, box-shadow .2s, transform .2s;
        }

        .form-control::placeholder { color: #9aacb4; font-weight: 500; }

        .form-control:focus {
            outline: none;
            border-color: #7dc0a7;
            box-shadow: 0 0 0 4px rgba(125, 192, 167, 0.16);
            transform: translateY(-1px);
        }

        .form-control.is-invalid {
            border-color: rgba(201, 79, 79, 0.5);
            box-shadow: 0 0 0 4px rgba(201, 79, 79, 0.10);
        }

        .field-error {
            margin-top: 10px;
            color: var(--danger);
            font-size: 12px;
            font-weight: 700;
        }

        .field-stack {
            margin-bottom: 14px;
        }

        .btn-submit {
            width: 100%;
            height: 52px;
            border: 0;
            border-radius: 16px;
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            background: linear-gradient(100deg, var(--green-light) 0%, var(--green-dark) 100%);
            box-shadow: 0 16px 30px rgba(13, 92, 68, 0.25);
            transition: transform .18s, box-shadow .18s, filter .18s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba(13, 92, 68, 0.32);
            filter: brightness(0.98);
        }

        .assist-note {
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.92);
            font-weight: 600;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.14);
        }

        @media (max-width: 520px) {
            .card {
                padding: 24px 20px 22px;
                border-radius: 22px;
            }

            .title {
                font-size: 25px;
            }

            .panel {
                padding: 14px;
            }
        }
    </style>
</head>
<body>
<div class="page-shell">
    <div class="brand-lockup">
        <a href="{{ route('login') }}" class="brand-link">
            <span class="sajira-mark">
                <span class="material-symbols-outlined">auto_awesome</span>
            </span>
            <span class="brand-name">Sajira</span>
        </a>
        <p class="brand-tagline">Buat password baru untuk kembali mengakses akunmu</p>
    </div>

    <div class="card">
        <div class="eyebrow">
            <span class="material-symbols-outlined">lock_reset</span>
            Atur Ulang Password
        </div>

        <h1 class="title">Satu langkah lagi untuk masuk kembali.</h1>
        <p class="description">
            Buat password baru yang aman untuk akun Sajira Anda. Gunakan kombinasi yang kuat
            agar akun tetap terlindungi.
        </p>

        <div class="panel">
            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="field-stack">
                    <label class="field-label" for="email">Email</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon">alternate_email</span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $request->email) }}"
                            required
                            autofocus
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="email@gmail.com"
                        >
                    </div>
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field-stack">
                    <label class="field-label" for="password">Password Baru</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon">password</span>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            class="form-control with-toggle @error('password') is-invalid @enderror"
                            placeholder="Minimal 8 karakter"
                        >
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
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field-stack" style="margin-bottom: 18px;">
                    <label class="field-label" for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon">verified_user</span>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            class="form-control with-toggle"
                            placeholder="Ulangi password baru"
                        >
                        <button type="button" class="toggle-password" data-target="password_confirmation" aria-label="Tampilkan konfirmasi password" aria-pressed="false">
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
                </div>

                <button type="submit" class="btn-submit">Reset Password</button>
            </form>
        </div>
    </div>

    <p class="assist-note">Pastikan password baru mudah Anda ingat, tapi tetap sulit ditebak orang lain.</p>
</div>

<script>
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.toggle-password');
        if (!button) return;

        const input = document.getElementById(button.dataset.target);
        if (!input) return;

        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.classList.toggle('is-visible', visible);
        button.setAttribute('aria-pressed', String(visible));
    });
</script>
</body>
</html>
