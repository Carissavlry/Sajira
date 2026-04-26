<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Sajira</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --green-dark: #0d5c44;
            --green-mid: #1a7a57;
            --green-light: #63b08d;
            --green-soft: #e7f4ef;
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

        .alert-success {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 16px;
            border-radius: 16px;
            padding: 14px 15px;
            background: rgba(99, 176, 141, 0.12);
            border: 1px solid rgba(99, 176, 141, 0.28);
            color: #0f6958;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.6;
        }

        .alert-success .material-symbols-outlined {
            font-size: 18px;
            margin-top: 1px;
            font-variation-settings: 'FILL' 1, 'wght' 650, 'GRAD' 0, 'opsz' 24;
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

        .meta-row {
            display: flex;
            justify-content: center;
            margin-top: 18px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green-mid);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .back-link .material-symbols-outlined {
            font-size: 18px;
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
        <p class="brand-tagline">Akses aman untuk reset password akunmu</p>
    </div>

    <div class="card">
        <div class="eyebrow">
            <span class="material-symbols-outlined">mark_email_read</span>
            Pemulihan Akun
        </div>

        <h1 class="title">Lupa password bukan akhir cerita.</h1>
        <p class="description">
            Masukkan email Gmail yang terdaftar dan kami akan mengirimkan link reset password
            dengan tampilan yang aman, cepat, dan mudah dibuka dari inbox Anda.
        </p>

        @if(session('status'))
            <div class="alert-success">
                <span class="material-symbols-outlined">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <div class="panel">
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <label class="field-label" for="email">Email Gmail</label>
                <div class="input-wrap">
                    <span class="material-symbols-outlined input-icon">alternate_email</span>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="email@gmail.com"
                        class="form-control @error('email') is-invalid @enderror"
                    >
                </div>
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror

                <div style="margin-top: 16px;">
                    <button type="submit" class="btn-submit">Kirim Reset Password</button>
                </div>
            </form>
        </div>

        <div class="meta-row">
            <a href="{{ route('login') }}" class="back-link">
                <span class="material-symbols-outlined">arrow_back</span>
                Kembali ke Login
            </a>
        </div>
    </div>

    <p class="assist-note">Jika email belum masuk, periksa folder spam atau promotions di Gmail.</p>
</div>
</body>
</html>
