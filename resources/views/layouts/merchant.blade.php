<!DOCTYPE html>
<html lang="id" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Merchant') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="stylesheet" href="{{ asset('css/merchant-theme.css') }}">
@stack('styles')
</head>
<body class="bg-gray-50 transition-colors duration-300" style="font-family: 'Manrope', sans-serif;">

@php
    $merchant = auth()->user()->merchantProfile ?? null;

    // â”€â”€ Hitung pesanan pending aktual â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    $pendingOrders = $merchant
        ? \App\Models\Order::where('merch_pr_id', $merchant->id)
            ->whereIn('status', ['pending', 'paid'])
            ->count()
        : 0;

    // â”€â”€ Logic "sekali lihat" untuk badge pesanan â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    // Simpan jumlah pesanan terakhir yang "sudah dilihat" ke session
    $seenOrderCount = session('merchant_seen_order_count', 0);

    // Kalau merchant buka halaman orders â†’ tandai sebagai "sudah dilihat"
    if (request()->routeIs('merchant.orders*')) {
        session(['merchant_seen_order_count' => $pendingOrders]);
        $seenOrderCount = $pendingOrders;
    }

    // Badge muncul HANYA jika ada pesanan baru yang belum dilihat
    $showOrderBadge = $pendingOrders > $seenOrderCount;

    // â”€â”€ Ulasan belum dibalas â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    $unrepliedReviews = $merchant
        ? \App\Models\Review::where('merchant_profile_id', $merchant->id)
            ->whereNull('merchant_reply')
            ->count()
        : 0;

    // Logic "sekali lihat" untuk badge ulasan
    $seenReviewCount = session('merchant_seen_review_count', 0);
    if (request()->routeIs('merchant.reviews*')) {
        session(['merchant_seen_review_count' => $unrepliedReviews]);
        $seenReviewCount = $unrepliedReviews;
    }
    $showReviewBadge = $unrepliedReviews > $seenReviewCount;

    $onOrdersPage  = request()->routeIs('merchant.orders*');
    // â”€â”€ Unread chat dari consumer â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    $totalUnreadChats = $merchant
        ? \App\Models\Message::whereHas('order', function ($q) use ($merchant) {
            $q->where('merch_pr_id', $merchant->id);
          })
          ->where('sender_role', 'consumer')
          ->whereNull('read_at')
          ->count()
        : 0;
    $onReviewsPage = request()->routeIs('merchant.reviews*');
@endphp

<div class="flex min-h-screen">

    {{-- â•â• SIDEBAR DESKTOP â•â• --}}
    <aside class="hidden md:flex flex-col w-64 bg-white border-r border-gray-100 shadow-sm fixed h-full z-30">

        {{-- Logo --}}
        <div class="p-5 border-b border-gray-100">
            <a href="{{ route('merchant.dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-green-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800 leading-tight">Sajira</p>
                    <p class="text-xs text-gray-400 leading-tight">Merchant Panel</p>
                </div>
            </a>
            @if($merchant)
            <div class="mt-3 px-1">
                <p class="text-xs font-semibold text-gray-700 truncate">{{ $merchant->store_name }}</p>
                <span class="inline-flex items-center gap-1 mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-semibold
                    {{ $merchant->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $merchant->status === 'approved' ? 'bg-green-500' : 'bg-yellow-500' }}"></span>
                    {{ $merchant->status === 'approved' ? 'Aktif' : 'Pending' }}
                </span>
            </div>
            @endif
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 p-3 space-y-0.5 overflow-y-auto">

            {{-- Dashboard --}}
            <a href="{{ route('merchant.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm font-medium
                      {{ request()->routeIs('merchant.dashboard') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
                </svg>
                <span>Dashboard</span>
            </a>

            {{-- Pesanan --}}
            <a href="{{ route('merchant.orders.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm font-medium
                      {{ $onOrdersPage ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                </svg>
                <span class="flex-1">Pesanan Masuk</span>
                @if($showOrderBadge)
                    <span class="min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-bold bg-red-500 text-white flex items-center justify-center flex-shrink-0">
                        {{ $pendingOrders > 99 ? '99+' : $pendingOrders }}
                    </span>
                @endif
            </a>

            {{-- Produk --}}
            <a href="{{ route('merchant.products.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm font-medium
                      {{ request()->routeIs('merchant.products*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                </svg>
                <span>Produk Saya</span>
            </a>

            {{-- Ulasan --}}
            <a href="{{ route('merchant.reviews.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm font-medium
                      {{ $onReviewsPage ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/>
                </svg>
                <span class="flex-1">Ulasan</span>
                @if($showReviewBadge)
                    <span class="min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-bold bg-orange-400 text-white flex items-center justify-center flex-shrink-0">
                        {{ $unrepliedReviews > 99 ? '99+' : $unrepliedReviews }}
                    </span>
                @endif
            </a>

            {{-- Chat --}}
            <a href="{{ route('merchant.chats.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm font-medium
                      {{ request()->routeIs('merchant.chats*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
                </svg>
                <span class="flex-1">Chat</span>
                @if(isset($totalUnreadChats) && $totalUnreadChats > 0)
                    <span class="min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-bold bg-red-500 text-white flex items-center justify-center flex-shrink-0">
                        {{ $totalUnreadChats > 99 ? '99+' : $totalUnreadChats }}
                    </span>
                @endif
            </a>

            <div class="h-px bg-gray-100 my-2"></div>

            {{-- Profil Toko --}}
            <a href="{{ route('merchant.profile.edit') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm font-medium
                      {{ request()->routeIs('merchant.profile*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                </svg>
                <span>Profil Toko</span>
            </a>

            {{-- Voucher --}}
            <a href="{{ route('merchant.vouchers.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm font-medium    
                    {{ request()->routeIs('merchant.vouchers*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/>
                </svg>
                <span>Voucher</span>
            </a>

            {{-- Export Laporan --}}
            <a href="{{ route('merchant.export.orders') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-800">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                <span>Export Laporan</span>
            </a>

        </nav>

        {{-- Logout --}}
        <div class="p-3 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- â•â• MAIN CONTENT â•â• --}}
    <div class="flex-1 flex flex-col min-w-0 md:ml-64">

        {{-- Header --}}
        <header class="bg-white border-b border-gray-100 px-5 py-3.5 flex items-center justify-between gap-4 sticky top-0 z-20">
            <h1 class="text-base font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>

            <div class="flex items-center gap-3">

                {{-- Jam WIB real-time --}}
                <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-xl">
                    <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <span id="wib-clock" class="text-xs font-semibold text-gray-600 font-mono tabular-nums">--:--:--</span>
                    <span class="text-[10px] text-gray-400 font-medium">WIB</span>
                </div>

                {{-- Badge pesanan aktif (mobile, hanya jika ada order baru) --}}
                @if($showOrderBadge)
                <a href="{{ route('merchant.orders.index') }}"
                   class="relative flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-600 rounded-xl text-xs font-semibold hover:bg-red-100 transition md:hidden">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                    </svg>
                    {{ $pendingOrders }} pesanan baru
                </a>
                @endif

                {{-- Dark Mode Toggle --}}
                <button onclick="toggleDarkMode()"
                    class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200 transition">
                    <span id="dark-icon"><span class="material-symbols-outlined" style="font-size:18px;color:inherit">dark_mode</span></span>
                </button>

                {{-- User info --}}
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold text-xs flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="text-sm text-gray-600 hidden sm:block">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- Toast Notification --}}
        @if(session('success') || session('error'))
        <div id="toast-container" class="fixed top-5 right-5 z-50 space-y-2" style="min-width:280px;max-width:360px;">
            @if(session('success'))
            <div class="toast-item flex items-start gap-3 bg-white border border-green-200 shadow-lg rounded-2xl px-4 py-3">
                <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800">Berhasil</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ session('success') }}</p>
                </div>
                <button onclick="this.closest('.toast-item').remove()" class="text-gray-300 hover:text-gray-500 flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @endif
            @if(session('error'))
            <div class="toast-item flex items-start gap-3 bg-white border border-red-200 shadow-lg rounded-2xl px-4 py-3">
                <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800">Gagal</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ session('error') }}</p>
                </div>
                <button onclick="this.closest('.toast-item').remove()" class="text-gray-300 hover:text-gray-500 flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @endif
        </div>
        <script>
            setTimeout(function() {
                document.querySelectorAll('.toast-item').forEach(function(el) {
                    el.style.transition = 'opacity 0.4s';
                    el.style.opacity = '0';
                    setTimeout(function() { el.remove(); }, 400);
                });
            }, 3500);
        </script>
        @endif

        {{-- Main --}}
        <main class="flex-1 p-5 pb-24 md:pb-6 overflow-auto">
            @yield('content')
        </main>
    </div>
</div>

{{-- â•â• BOTTOM NAV MOBILE â•â• --}}
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-30 safe-area-pb" style="background: linear-gradient(135deg, #051F20 0%, #163832 50%, #235347 100%); border-top: 2px solid rgba(142,182,155,0.3); box-shadow: 0 -4px 24px rgba(5,31,32,0.3);">
    <div class="flex items-center justify-around px-2 py-2">

        {{-- Dashboard --}}
        <a href="{{ route('merchant.dashboard') }}"
           class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition
                  {{ request()->routeIs('merchant.dashboard') ? 'text-green-600' : 'text-gray-400' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                 stroke-width="{{ request()->routeIs('merchant.dashboard') ? '2.5' : '1.8' }}">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
            </svg>
            <span class="text-[10px] font-medium">Beranda</span>
        </a>

        {{-- Pesanan --}}
        <a href="{{ route('merchant.orders.index') }}"
           class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition relative
                  {{ $onOrdersPage ? 'text-green-600' : 'text-gray-400' }}">
            <div class="relative">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                     stroke-width="{{ $onOrdersPage ? '2.5' : '1.8' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                </svg>
                @if($showOrderBadge)
                    <span class="absolute -top-1.5 -right-1.5 min-w-[16px] h-4 px-1 rounded-full text-[9px] font-bold bg-red-500 text-white flex items-center justify-center">
                        {{ $pendingOrders > 9 ? '9+' : $pendingOrders }}
                    </span>
                @endif
            </div>
            <span class="text-[10px] font-medium">Pesanan</span>
        </a>

        {{-- Produk --}}
        <a href="{{ route('merchant.products.index') }}"
           class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition
                  {{ request()->routeIs('merchant.products*') ? 'text-green-600' : 'text-gray-400' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                 stroke-width="{{ request()->routeIs('merchant.products*') ? '2.5' : '1.8' }}">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
            </svg>
            <span class="text-[10px] font-medium">Produk</span>
        </a>

        {{-- Ulasan --}}
        <a href="{{ route('merchant.reviews.index') }}"
           class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition relative
                  {{ $onReviewsPage ? 'text-green-600' : 'text-gray-400' }}">
            <div class="relative">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                     stroke-width="{{ $onReviewsPage ? '2.5' : '1.8' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/>
                </svg>
                @if($showReviewBadge)
                    <span class="absolute -top-1.5 -right-1.5 min-w-[16px] h-4 px-1 rounded-full text-[9px] font-bold bg-orange-400 text-white flex items-center justify-center">
                        {{ $unrepliedReviews > 9 ? '9+' : $unrepliedReviews }}
                    </span>
                @endif
            </div>
            <span class="text-[10px] font-medium">Ulasan</span>
        </a>

        {{-- Profil --}}
        <a href="{{ route('merchant.profile.edit') }}"
           class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition
                  {{ request()->routeIs('merchant.profile*') ? 'text-green-600' : 'text-gray-400' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                 stroke-width="{{ request()->routeIs('merchant.profile*') ? '2.5' : '1.8' }}">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
            </svg>
            <span class="text-[10px] font-medium">Toko</span>
        </a>

        {{-- Lainnya --}}
        <button onclick="toggleMerchantMore()"
           class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition text-gray-400">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
            </svg>
            <span class="text-[10px] font-medium">Lainnya</span>
        </button>

    </div>
</nav>

{{-- More Menu Merchant --}}
<div id="merchant-more-overlay" class="md:hidden fixed inset-0 bg-black/40 z-50 hidden" onclick="toggleMerchantMore()"></div>
<div id="merchant-more-menu" class="md:hidden fixed bottom-0 left-0 right-0 bg-white rounded-t-2xl z-50 transform translate-y-full transition-transform duration-300 ease-out" style="font-family: 'Manrope', sans-serif;">
    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
        <p class="font-semibold text-gray-700 text-sm">Menu Lainnya</p>
        <button onclick="toggleMerchantMore()" class="text-gray-400 text-xl leading-none">&times;</button>
    </div>
    <div class="p-3 pb-8 space-y-1">
        <a href="{{ route('merchant.chats.index') }}"
           onclick="toggleMerchantMore()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('merchant.chats*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
            </svg>
            <span class="flex-1">Chat</span>
            @if($totalUnreadChats > 0)
                <span class="bg-red-500 text-white text-[10px] rounded-full min-w-[20px] h-5 flex items-center justify-center font-bold px-1">{{ $totalUnreadChats }}</span>
            @endif
        </a>
        <a href="{{ route('merchant.vouchers.index') }}"
           onclick="toggleMerchantMore()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('merchant.vouchers*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/>
            </svg>
            <span>Voucher</span>
        </a>
        <a href="{{ route('merchant.export.orders') }}"
           onclick="toggleMerchantMore()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition text-gray-700 hover:bg-gray-50">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            <span>Export Laporan</span>
        </a>
    </div>
</div>
<script>
function toggleMerchantMore() {
    var overlay = document.getElementById('merchant-more-overlay');
    var menu    = document.getElementById('merchant-more-menu');
    if (!overlay || !menu) return;
    var isHidden = overlay.classList.contains('hidden');
    if (isHidden) {
        overlay.classList.remove('hidden');
        requestAnimationFrame(function() { menu.classList.remove('translate-y-full'); });
    } else {
        menu.classList.add('translate-y-full');
        setTimeout(function() { overlay.classList.add('hidden'); }, 300);
    }
}
</script>

{{-- â”€â”€ Jam WIB Real-time â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ --}}
<script>
(function() {
    function updateWIBClock() {
        var el = document.getElementById('wib-clock');
        if (!el) return;
        // WIB = UTC+7
        var now = new Date();
        var utc = now.getTime() + (now.getTimezoneOffset() * 60000);
        var wib = new Date(utc + (7 * 3600000));

        var h = String(wib.getHours()).padStart(2, '0');
        var m = String(wib.getMinutes()).padStart(2, '0');
        var s = String(wib.getSeconds()).padStart(2, '0');
        el.textContent = h + ':' + m + ':' + s;
    }
    updateWIBClock();
    setInterval(updateWIBClock, 1000);
})();
</script>
<script>
function applyDarkMode(dark) {
    const html = document.getElementById('html-root');
    const icon = document.getElementById('dark-icon');
    if (dark) {
        html.classList.add('dark');
        if (icon) icon.innerHTML = '<span class="material-symbols-outlined" style="font-size:18px;color:inherit">light_mode</span>';
    } else {
        html.classList.remove('dark');
        if (icon) icon.innerHTML = '<span class="material-symbols-outlined" style="font-size:18px;color:inherit">dark_mode</span>';
    }
}
function toggleDarkMode() {
    const isDark = document.getElementById('html-root').classList.contains('dark');
    localStorage.setItem('darkMode', !isDark ? '1' : '0');
    applyDarkMode(!isDark);
}
(function() {
    const saved = localStorage.getItem('darkMode');
    applyDarkMode(saved === '1');
})();
</script>
@stack('scripts')
</body>
</html>








