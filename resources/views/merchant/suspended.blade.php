@extends('layouts.app')
@section('title', 'Toko Disuspend - Sajira')

@push('styles')
<style>
    body {
        min-height: 100vh;
        font-family: 'Manrope', sans-serif;
        background: #5a9e92 url('{{ asset("images/bg.png") }}') center / cover no-repeat;
        color: #1f2937;
    }

    body > nav {
        display: none !important;
    }

    main {
        padding-bottom: 0 !important;
    }

    .merchant-suspended-shell {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: clamp(16px, 3vh, 40px) clamp(16px, 4vw, 60px);
        position: relative;
        overflow: hidden;
    }

    .merchant-suspended-shell::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top, rgba(255, 255, 255, 0.24), transparent 42%);
        pointer-events: none;
    }

    .merchant-suspended-panel {
        position: relative;
        width: min(100%, 460px);
    }

    .merchant-suspended-card {
        border-radius: 28px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow:
            0 32px 72px rgba(8, 36, 28, 0.38),
            0 2px 0 rgba(255, 255, 255, 0.18) inset;
    }

    .merchant-suspended-hero {
        position: relative;
        overflow: hidden;
        padding: 32px 32px 28px;
        text-align: center;
        color: #fff;
        background:
            radial-gradient(circle at top center, rgba(255, 255, 255, 0.2), transparent 48%),
            linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
    }

    .merchant-suspended-hero::after {
        content: '';
        position: absolute;
        inset: auto -12% -52% auto;
        width: 220px;
        height: 220px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        filter: blur(4px);
        pointer-events: none;
    }

    .merchant-suspended-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.24);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
    }

    .merchant-suspended-icon svg {
        width: 40px;
        height: 40px;
        color: #fff;
    }

    .merchant-suspended-title {
        margin: 0;
        font-size: clamp(1.8rem, 3vw, 2.2rem);
        font-weight: 800;
        letter-spacing: -0.04em;
        line-height: 1.05;
    }

    .merchant-suspended-subtitle {
        margin: 10px auto 0;
        max-width: 360px;
        font-size: 0.98rem;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.88);
    }

    .merchant-suspended-body {
        padding: 30px 26px 28px;
    }

    .merchant-suspended-store {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        margin-bottom: 18px;
        border-radius: 22px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .merchant-suspended-store-thumb,
    .merchant-suspended-store-placeholder {
        width: 60px;
        height: 60px;
        flex-shrink: 0;
        border-radius: 18px;
    }

    .merchant-suspended-store-thumb {
        object-fit: cover;
        filter: grayscale(1);
    }

    .merchant-suspended-store-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e5e7eb;
        color: #9ca3af;
    }

    .merchant-suspended-store-placeholder svg {
        width: 28px;
        height: 28px;
    }

    .merchant-suspended-store-copy {
        min-width: 0;
        flex: 1;
    }

    .merchant-suspended-store-name {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
        color: #1f2937;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .merchant-suspended-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        padding: 7px 12px;
        border-radius: 999px;
        background: #fee2e2;
        color: #dc2626;
        font-size: 0.85rem;
        font-weight: 800;
        line-height: 1;
    }

    .merchant-suspended-pill svg {
        width: 15px;
        height: 15px;
    }

    .merchant-suspended-reason,
    .merchant-suspended-section,
    .merchant-suspended-help {
        border-radius: 22px;
        padding: 18px;
        margin-bottom: 18px;
    }

    .merchant-suspended-reason {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        background: #fff1f2;
        border: 1px solid #fecdd3;
    }

    .merchant-suspended-reason-icon,
    .merchant-suspended-help-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
    }

    .merchant-suspended-reason-icon {
        background: #ffe4e6;
        color: #ef4444;
    }

    .merchant-suspended-help-icon {
        background: #dbeafe;
        color: #2563eb;
    }

    .merchant-suspended-reason-icon svg,
    .merchant-suspended-help-icon svg {
        width: 22px;
        height: 22px;
    }

    .merchant-suspended-label {
        margin: 0 0 6px;
        font-size: 0.95rem;
        font-weight: 800;
    }

    .merchant-suspended-reason .merchant-suspended-label {
        color: #be123c;
    }

    .merchant-suspended-reason-text {
        margin: 0;
        font-size: 1rem;
        line-height: 1.65;
        color: #dc2626;
    }

    .merchant-suspended-section {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .merchant-suspended-section-title {
        margin: 0 0 16px;
        font-size: 0.78rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #475569;
    }

    .merchant-suspended-list {
        display: grid;
        gap: 12px;
    }

    .merchant-suspended-list-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .merchant-suspended-list-bullet {
        width: 26px;
        height: 26px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        margin-top: 1px;
    }

    .merchant-suspended-list-bullet svg {
        width: 14px;
        height: 14px;
    }

    .merchant-suspended-list-bullet.is-negative {
        background: #fee2e2;
        color: #ef4444;
    }

    .merchant-suspended-list-bullet.is-positive {
        background: #dcfce7;
        color: #16a34a;
    }

    .merchant-suspended-list-text {
        margin: 0;
        font-size: 1rem;
        line-height: 1.55;
        color: #475569;
    }

    .merchant-suspended-help {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 22px;
        background: linear-gradient(180deg, #eff6ff 0%, #dbeafe 100%);
        border: 1px solid #bfdbfe;
    }

    .merchant-suspended-help .merchant-suspended-label {
        color: #1d4ed8;
    }

    .merchant-suspended-help-text {
        margin: 0;
        font-size: 0.98rem;
        line-height: 1.65;
        color: #2563eb;
    }

    .merchant-suspended-logout {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px 20px;
        border: 0;
        border-radius: 20px;
        background: #1f2937;
        color: #fff;
        font-size: 0.97rem;
        font-weight: 700;
        transition: background 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
        box-shadow: 0 16px 30px rgba(15, 23, 42, 0.16);
    }

    .merchant-suspended-logout:hover {
        background: #111827;
        transform: translateY(-1px);
        box-shadow: 0 18px 34px rgba(15, 23, 42, 0.22);
    }

    .merchant-suspended-logout:focus-visible {
        outline: 3px solid rgba(37, 99, 235, 0.24);
        outline-offset: 3px;
    }

    .merchant-suspended-logout svg {
        width: 18px;
        height: 18px;
    }

    .merchant-suspended-footer {
        margin-top: 20px;
        text-align: center;
        font-size: 0.78rem;
        line-height: 1.5;
        color: rgba(255, 255, 255, 0.8);
        text-shadow: 0 1px 2px rgba(15, 41, 33, 0.2);
    }

    @media (max-width: 640px) {
        .merchant-suspended-shell {
            padding: 14px;
        }

        .merchant-suspended-card {
            border-radius: 24px;
        }

        .merchant-suspended-hero {
            padding: 28px 22px 24px;
        }

        .merchant-suspended-body {
            padding: 22px 18px 20px;
        }

        .merchant-suspended-store,
        .merchant-suspended-reason,
        .merchant-suspended-section,
        .merchant-suspended-help {
            border-radius: 20px;
        }

        .merchant-suspended-store-thumb,
        .merchant-suspended-store-placeholder {
            width: 54px;
            height: 54px;
            border-radius: 16px;
        }

        .merchant-suspended-reason-icon,
        .merchant-suspended-help-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
        }

        .merchant-suspended-reason-text,
        .merchant-suspended-list-text,
        .merchant-suspended-help-text {
            font-size: 0.94rem;
        }
    }
</style>
@endpush

@section('content')
@php($profile = auth()->user()->merchantProfile)

<div class="merchant-suspended-shell">
    <div class="merchant-suspended-panel">

        <div class="merchant-suspended-card">

            <div class="merchant-suspended-hero">
                <div class="merchant-suspended-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                    </svg>
                </div>
                <h1 class="merchant-suspended-title">Toko Disuspend</h1>
                <p class="merchant-suspended-subtitle">Akses toko Anda telah dinonaktifkan sementara oleh admin.</p>
            </div>

            <div class="merchant-suspended-body">

                <div class="merchant-suspended-store">
                    @if($profile->photo)
                        <img src="{{ asset_url($profile->photo) }}"
                             class="merchant-suspended-store-thumb"
                             alt="{{ $profile->store_name }}">
                    @else
                        <div class="merchant-suspended-store-placeholder">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/>
                            </svg>
                        </div>
                    @endif
                    <div class="merchant-suspended-store-copy">
                        <p class="merchant-suspended-store-name">{{ $profile->store_name }}</p>
                        <span class="merchant-suspended-pill">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                            Suspended
                        </span>
                    </div>
                </div>

                @if($profile->rejection_reason)
                <div class="merchant-suspended-reason">
                    <div class="merchant-suspended-reason-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="merchant-suspended-label">Alasan Suspend</p>
                        <p class="merchant-suspended-reason-text">{{ $profile->rejection_reason }}</p>
                    </div>
                </div>
                @endif

                <div class="merchant-suspended-section">
                    <p class="merchant-suspended-label merchant-suspended-section-title">Kondisi Saat Ini</p>
                    <div class="merchant-suspended-list">
                        @foreach([
                            ['negative' => true, 'text' => 'Toko tidak tampil di pencarian consumer'],
                            ['negative' => true, 'text' => 'Produk tidak bisa dipesan oleh consumer'],
                            ['negative' => false, 'text' => 'Data & riwayat pesanan tetap tersimpan'],
                            ['negative' => false, 'text' => 'Toko bisa diaktifkan kembali oleh admin'],
                        ] as $item)
                        <div class="merchant-suspended-list-item">
                            <div class="merchant-suspended-list-bullet {{ $item['negative'] ? 'is-negative' : 'is-positive' }}">
                                @if($item['negative'])
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                @else
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                @endif
                            </div>
                            <p class="merchant-suspended-list-text">{{ $item['text'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="merchant-suspended-help">
                    <div class="merchant-suspended-help-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="merchant-suspended-label">Butuh bantuan?</p>
                        <p class="merchant-suspended-help-text">Hubungi tim admin Sajira untuk informasi lebih lanjut mengenai status suspend toko Anda.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="merchant-suspended-logout">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25"/>
                        </svg>
                        Keluar dari Akun
                    </button>
                </form>

            </div>
        </div>

        <p class="merchant-suspended-footer">&copy; {{ date('Y') }} Sajira. Platform Jual Sisa Makanan.</p>
    </div>
</div>
@endsection
