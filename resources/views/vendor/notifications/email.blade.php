<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Notifikasi Sajira' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f0f4f3;
            padding: 40px 16px;
            color: #2d3e36;
        }

        .wrapper {
            max-width: 560px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
        }

        .header-logo {
            display: inline-block;
            background: linear-gradient(135deg, #0f6958, #63b08d);
            border-radius: 16px;
            padding: 14px 28px;
        }

        .header-logo span {
            font-size: 26px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 1px;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(15, 105, 88, 0.10);
        }

        .card-top {
            background: linear-gradient(135deg, #0f6958 0%, #1a8a75 50%, #63b08d 100%);
            padding: 36px 40px 32px;
            text-align: center;
        }

        .card-top-icon {
            width: 64px;
            height: 64px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .card-top h1 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .card-top p {
            color: rgba(255,255,255,0.85);
            font-size: 14px;
            line-height: 1.6;
        }

        .card-body {
            padding: 36px 40px;
        }

        .greeting {
            font-size: 16px;
            color: #2d3e36;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .message {
            font-size: 14px;
            color: #5a6b63;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .btn-wrap {
            text-align: center;
            margin-bottom: 28px;
        }

        .btn-cta {
            display: inline-block;
            background: linear-gradient(97deg, #63b08d 0%, #0f6958 100%);
            color: #ffffff !important;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            padding: 16px 40px;
            border-radius: 12px;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 20px rgba(15, 105, 88, 0.30);
        }

        .info-box {
            background: #f0f9f5;
            border: 1px solid #c6e8da;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
        }

        .info-box p {
            font-size: 13px;
            color: #2d6b52;
            line-height: 1.7;
        }

        .url-fallback {
            margin-bottom: 24px;
        }

        .url-fallback p {
            font-size: 13px;
            color: #7a8c85;
            margin-bottom: 8px;
            line-height: 1.6;
        }

        .url-box {
            background: #f5f7f6;
            border: 1px solid #dde5e2;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 12px;
            color: #0f6958;
            word-break: break-all;
            line-height: 1.6;
        }

        .footer {
            text-align: center;
            padding: 24px 40px 32px;
            border-top: 1px solid #f0f4f3;
        }

        .footer p {
            font-size: 12px;
            color: #9aada7;
            line-height: 1.8;
        }

        .footer strong {
            color: #0f6958;
        }

        .subcopy {
            padding: 0 40px 32px;
        }

        .subcopy p {
            font-size: 12px;
            color: #9aada7;
            line-height: 1.7;
        }

        table { width: 100%; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <div class="header-logo">
            <span>Sajira</span>
        </div>
    </div>

    <div class="card">
        <div class="card-top">
            <div class="card-top-icon">
                @if(str_contains(strtolower($subject ?? ''), 'verif'))
                    <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                    </svg>
                @elseif(str_contains(strtolower($subject ?? ''), 'password') || str_contains(strtolower($subject ?? ''), 'reset'))
                    <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25z"/>
                    </svg>
                @else
                    <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                    </svg>
                @endif
            </div>
            <h1>{{ $subject ?? 'Notifikasi dari Sajira' }}</h1>
            <p>Platform Jual Sisa Makanan Berkualitas</p>
        </div>

        <div class="card-body">
            @isset($greeting)
                <p class="greeting">{{ $greeting }}</p>
            @else
                <p class="greeting">Halo!</p>
            @endisset

            @foreach ($introLines as $line)
                <p class="message">{{ $line }}</p>
            @endforeach

            @isset($actionText)
                <div class="btn-wrap">
                    <a href="{{ $actionUrl }}" class="btn-cta">{{ $actionText }}</a>
                </div>

                <div class="info-box">
                    <p>
                        Demi keamanan akun Anda, gunakan tombol di atas secepatnya.
                        Jika link sudah kedaluwarsa, Anda bisa meminta email baru dari halaman aplikasi.
                    </p>
                </div>
            @endisset

            @foreach ($outroLines as $line)
                <p class="message">{{ $line }}</p>
            @endforeach
        </div>

        @isset($actionText)
            <div class="subcopy">
                <div class="url-fallback">
                    <p>Jika tombol tidak berfungsi, copy dan buka link berikut di browser Anda:</p>
                    <div class="url-box">{{ $actionUrl }}</div>
                </div>
            </div>
        @endisset

        <div class="footer">
            <p>
                Email ini dikirim otomatis oleh <strong>Sajira</strong>.<br>
                Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.<br><br>
                &copy; {{ date('Y') }} Sajira - Platform Jual Sisa Makanan
            </p>
        </div>
    </div>
</div>
</body>
</html>
