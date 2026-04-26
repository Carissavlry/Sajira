<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sajira - Verifikasi Email</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            background-color: #6bb2a3;
            background-image: url('{{ asset('images/bg.png') }}');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 48px 40px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 26px 56px rgba(9, 39, 33, 0.28), 0 2px 0 rgba(255,255,255,0.2) inset;
            text-align: center;
        }

        .icon-wrap {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e8f5f0, #c6e8da);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .icon-wrap svg {
            width: 36px;
            height: 36px;
            color: #0f6958;
        }

        .brand {
            font-family: 'Manrope', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: #1a3a32;
            letter-spacing: -0.05em;
            margin-bottom: 6px;
        }

        .title {
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: #2d4a42;
            margin-bottom: 12px;
            letter-spacing: -0.04em;
        }

        .desc {
            font-size: 14px;
            color: #6b7c75;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .desc strong {
            color: #0f6958;
            font-weight: 700;
        }

        .alert-success {
            background: rgba(73, 168, 126, 0.12);
            border: 1px solid rgba(73, 168, 126, 0.3);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #0f654e;
            margin-bottom: 20px;
        }

        .btn-primary {
            width: 100%;
            height: 52px;
            border: 0;
            border-radius: 12px;
            color: #ffffff;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 800;
            background: linear-gradient(97deg, #63b08d 0%, #0f6958 100%);
            box-shadow: 0 12px 24px rgba(16, 88, 70, 0.24);
            transition: transform 0.2s ease, filter 0.2s ease;
            margin-bottom: 12px;
        }

        .btn-primary:hover { transform: translateY(-1px); filter: brightness(0.97); }

        .btn-logout {
            width: 100%;
            height: 44px;
            border: 1.5px solid #d7dee3;
            border-radius: 12px;
            background: transparent;
            color: #6b7c75;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Manrope', sans-serif;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s;
        }

        .btn-logout:hover { border-color: #a0b5ad; color: #3d524a; }

        .divider {
            margin: 16px 0;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #9aada7;
            font-size: 12px;
            font-weight: 600;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #dde5e2;
        }

        .hint {
            margin-top: 20px;
            font-size: 12px;
            color: #9aada7;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-wrap">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
            </svg>
        </div>

        <p class="brand">Sajira</p>
        <h1 class="title">Verifikasi Email Anda</h1>

        <p class="desc">
            Terima kasih sudah mendaftar. Kami telah mengirimkan link verifikasi ke
            <strong>{{ auth()->user()->email }}</strong>.
            Silakan cek inbox Gmail atau folder spam Anda.
        </p>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @elseif(session('status') == 'verification-link-sent')
            <div class="alert-success">
                Link verifikasi baru telah dikirim ke email Anda.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <div class="divider">atau</div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                Keluar & Gunakan Akun Lain
            </button>
        </form>

        <p class="hint">
            Setelah klik link di email, Anda akan otomatis masuk ke aplikasi.<br>
            Email tidak datang? Cek folder <strong>Spam</strong> atau klik tombol di atas.
        </p>
    </div>
</body>
</html>
