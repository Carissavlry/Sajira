<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Peran - Sajira</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --green-dark:  #0d5c44;
            --green-mid:   #1a7a57;
            --green-light: #63b08d;
            --line:        #d7dee3;
            --line-focus:  #7dc0a7;
            --text-dark:   #3a4a52;
            --text-soft:   #7d8b97;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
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

        .card-wrap {
            width: 100%;
            max-width: 420px;
        }

        /* ── Logo ── */
        .logo-area {
            text-align: center;
            margin-bottom: 24px;
        }
        .logo-area a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .logo-leaf {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--green-light), var(--green-dark));
            display: flex; align-items: center; justify-content: center;
        }
        .logo-leaf svg { width: 20px; height: 20px; color: #fff; }
        .logo-name {
            font-family: 'Manrope', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.04em;
            text-shadow: 0 1px 6px rgba(0,0,0,0.20);
        }
        .logo-tagline {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.90);
            margin-top: 6px;
            font-weight: 600;
            text-shadow: 0 1px 4px rgba(0,0,0,0.25);
        }

        /* ── Main card ── */
        .main-card {
            background: #fff;
            border-radius: 20px;
            box-shadow:
                0 24px 56px rgba(9, 39, 33, 0.32),
                0 8px 20px rgba(0,0,0,0.12),
                0 2px 0 rgba(255,255,255,0.25) inset;
            padding: 28px 28px 24px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* ── User pill ── */
        .user-pill {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            background: #f6faf8;
            border: 1px solid var(--line);
            border-radius: 14px;
            margin-bottom: 20px;
        }
        .user-pill img {
            width: 42px; height: 42px;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.10);
            object-fit: cover;
            flex-shrink: 0;
        }
        .user-pill-avatar {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--green-light), var(--green-dark));
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 16px;
            color: #fff;
        }
        .user-pill-name {
            font-weight: 700;
            font-size: 13.5px;
            color: var(--text-dark);
            line-height: 1.2;
        }
        .user-pill-email {
            font-size: 11.5px;
            color: var(--text-soft);
            margin-top: 2px;
        }

        /* ── Heading ── */
        .heading {
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 4px;
            letter-spacing: -0.04em;
        }
        .subheading {
            font-size: 13px;
            color: var(--text-soft);
            margin-bottom: 18px;
            font-weight: 500;
        }

        /* ── Role grid ── */
        .role-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 18px;
        }

        .role-card { position: relative; cursor: pointer; }
        .role-card input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }

        .role-card-inner {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 13px;
            border: 1.5px solid var(--line);
            background: rgba(248,251,250,0.9);
            transition: border-color .2s, background .2s, box-shadow .2s, transform .18s;
            user-select: none;
            min-height: 58px;
        }
        .role-card-inner:hover {
            border-color: var(--line-focus);
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(13,92,68,0.10);
        }
        .role-card input:checked ~ .role-card-inner {
            border-color: var(--green-mid);
            background: rgba(26,122,87,0.06);
            box-shadow: 0 0 0 2.5px rgba(26,122,87,0.14);
        }

        /* Icon pill */
        .role-icon-wrap {
            width: 36px; height: 36px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            transition: background .2s;
        }
        .role-icon-wrap.ci { background: rgba(99,176,141,0.13); color: var(--green-mid); }
        .role-icon-wrap.mi { background: rgba(13,92,68,0.10); color: var(--green-dark); }
        .role-card input:checked ~ .role-card-inner .ci { background: rgba(26,122,87,0.20); }
        .role-card input:checked ~ .role-card-inner .mi { background: rgba(13,92,68,0.18); }
        .role-icon-wrap svg { width: 20px; height: 20px; }

        .role-text { flex: 1; min-width: 0; }
        .role-name {
            font-family: 'Manrope', sans-serif;
            font-size: 12.5px; font-weight: 800;
            color: var(--text-dark); line-height: 1.2;
        }
        .role-desc { font-size: 10px; font-weight: 500; color: var(--text-soft); margin-top: 2px; }

        /* Checkmark badge */
        .role-check {
            position: absolute; top: 6px; right: 7px;
            width: 16px; height: 16px;
            border-radius: 50%; background: var(--green-mid);
            display: none; align-items: center; justify-content: center;
        }
        .role-check svg { width: 9px; height: 9px; color: #fff; stroke-width: 3.5; }
        .role-card input:checked ~ .role-card-inner .role-check { display: flex; }

        /* ── Submit button ── */
        .btn-submit {
            width: 100%; height: 48px;
            border: 0; border-radius: 13px;
            color: #fff; cursor: pointer;
            text-transform: uppercase; letter-spacing: 2.5px;
            font-family: 'Manrope', sans-serif;
            font-size: 13px; font-weight: 800;
            background: linear-gradient(100deg, var(--green-light) 0%, var(--green-dark) 100%);
            box-shadow: 0 10px 26px rgba(13,92,68,0.28);
            transition: transform .18s, box-shadow .18s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 15px 34px rgba(13,92,68,0.36); }
        .btn-submit:active { transform: translateY(0); }
    </style>
</head>
<body>
<div class="card-wrap">

    {{-- Logo --}}
    <div class="logo-area">
        <a href="/">
            <div class="logo-leaf">
                <span class="material-symbols-outlined">auto_awesome</span>
            </div>
            <span class="logo-name">Sajira</span>
        </a>
        <p class="logo-tagline">Platform Jual Sisa Makanan</p>
    </div>

    {{-- Main card --}}
    <div class="main-card">

        @php $pending = session('oauth_pending'); @endphp

        {{-- User pill --}}
        <div class="user-pill">
            @if(!empty($pending['photo']))
                <img src="{{ $pending['photo'] }}" alt="{{ $pending['name'] }}">
            @else
                <div class="user-pill-avatar">{{ strtoupper(substr($pending['name'] ?? 'U', 0, 1)) }}</div>
            @endif
            <div>
                <div class="user-pill-name">{{ $pending['name'] ?? '' }}</div>
                <div class="user-pill-email">{{ $pending['email'] ?? '' }}</div>
            </div>
        </div>

        <p class="heading">Satu langkah lagi! 👋</p>
        <p class="subheading">Kamu pertama kali masuk. Pilih peranmu di Sajira:</p>

        <form method="POST" action="{{ route('oauth.choose-role.store') }}">
            @csrf

            <div class="role-grid">

                {{-- Consumer --}}
                <label class="role-card">
                    <input type="radio" name="role" value="consumer" id="role-consumer" checked>
                    <div class="role-card-inner">
                        <div class="role-check">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        {{-- Heroicons: shopping-bag --}}
                        <div class="role-icon-wrap ci">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                            </svg>
                        </div>
                        <div class="role-text">
                            <div class="role-name">Consumer</div>
                            <div class="role-desc">Beli makanan Sajira harga hemat</div>
                        </div>
                    </div>
                </label>

                {{-- Merchant --}}
                <label class="role-card">
                    <input type="radio" name="role" value="merchant" id="role-merchant">
                    <div class="role-card-inner">
                        <div class="role-check">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        {{-- Heroicons: building-storefront --}}
                        <div class="role-icon-wrap mi">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                            </svg>
                        </div>
                        <div class="role-text">
                            <div class="role-name">Merchant</div>
                            <div class="role-desc">Jual sisa produksi restoran</div>
                        </div>
                    </div>
                </label>

            </div>

            <button type="submit" class="btn-submit">Lanjutkan →</button>
        </form>
    </div>
</div>
</body>
</html>
