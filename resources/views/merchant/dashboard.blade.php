@extends('layouts.merchant')
@section('title', 'Dashboard')
@section('content')

{{-- Alert Pesanan Aktif --}}
@php
    $pendingCount = \App\Models\Order::where('merch_pr_id', $merchant->id)
        ->whereIn('status', ['pending', 'paid'])
        ->count();
@endphp
@if($pendingCount > 0)
<a href="{{ route('merchant.orders.index', ['status' => 'pending']) }}"
   class="flex items-center justify-between gap-3 bg-red-50 border border-red-200 rounded-2xl p-4 mb-5 hover:bg-red-100 transition group">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0 animate-pulse">
            <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
            </svg>
        </div>
        <div>
            <p class="font-bold text-red-800 text-sm">{{ $pendingCount }} pesanan membutuhkan perhatian!</p>
            <p class="text-xs text-red-600 mt-0.5">Segera konfirmasi atau proses pesanan yang masuk</p>
        </div>
    </div>
    <svg class="w-5 h-5 text-red-400 group-hover:translate-x-1 transition-transform flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
    </svg>
</a>
@endif

{{-- Header Toko --}}
<div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-5 md:p-6 text-white mb-6">
    <div class="flex items-start justify-between gap-4">
        <div class="flex-1 min-w-0">
            <p class="text-green-100 text-xs font-medium mb-0.5">Selamat datang kembali,</p>
            <h2 class="text-lg md:text-xl font-bold truncate">{{ auth()->user()->name }}</h2>
            <p class="text-green-200 text-sm mt-0.5 truncate">{{ $merchant->store_name }}</p>
        </div>
        <div class="flex-shrink-0">
            @if($merchant->photo)
                <img src="{{ asset_url($merchant->photo) }}" class="w-14 h-14 rounded-2xl object-cover border-2 border-white/30">
            @else
                <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center">
                    <svg class="w-7 h-7 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                    </svg>
                </div>
            @endif
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-2 mt-4">
        <span class="flex items-center gap-1.5 text-xs bg-white/20 px-2.5 py-1.5 rounded-full">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            {{ $merchant->open_time ? date('H:i', strtotime($merchant->open_time)) : '-' }} &ndash; {{ $merchant->close_time ? date('H:i', strtotime($merchant->close_time)) : '-' }}
        </span>
        <span class="flex items-center gap-1.5 text-xs bg-white/20 px-2.5 py-1.5 rounded-full">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
            Radius {{ $merchant->delivery_radius }} km
        </span>
        <span class="flex items-center gap-1.5 text-xs bg-white/20 px-2.5 py-1.5 rounded-full">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            Terverifikasi
        </span>
        @if($stats['avg_rating'] > 0)
        <span class="flex items-center gap-1.5 text-xs bg-white/20 px-2.5 py-1.5 rounded-full">
            <svg class="w-3.5 h-3.5 fill-yellow-300 stroke-yellow-300" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/></svg>
            {{ $stats['avg_rating'] }} ({{ $stats['total_reviews'] }} ulasan)
        </span>
        @endif
    </div>
</div>

{{-- Stats Cards (All-time) --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500 font-medium">Pesanan Hari Ini</p>
            <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-green-600">{{ $stats['orders_today'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5">pesanan masuk hari ini</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500 font-medium">Pesanan Aktif</p>
            <div class="w-8 h-8 rounded-xl bg-orange-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-orange-500">{{ $stats['orders_pending'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5">perlu ditindaklanjuti</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500 font-medium">Pendapatan Hari Ini</p>
            <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
        </div>
        <p class="text-lg font-bold text-blue-600">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-0.5">dari pesanan selesai</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500 font-medium">Produk Aktif</p>
            <div class="w-8 h-8 rounded-xl bg-purple-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-purple-600">{{ $stats['total_products'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5">produk tersedia</p>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500 font-medium">Total Pesanan Selesai</p>
            <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-green-700">{{ $stats['orders_total'] }}</p>
        <p class="text-xs text-gray-400 mt-0.5">sepanjang waktu</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500 font-medium">Total Pendapatan</p>
            <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/></svg>
            </div>
        </div>
        <p class="text-base font-bold text-blue-700">Rp {{ number_format($stats['revenue_total'], 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-0.5">semua pesanan selesai</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500 font-medium">Tingkat Konversi</p>
            <div class="w-8 h-8 rounded-xl bg-teal-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-teal-600">{{ $stats['conversion_rate'] }}%</p>
        <p class="text-xs text-gray-400 mt-0.5">pesanan jadi selesai</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-gray-500 font-medium">Rating Toko</p>
            <div class="w-8 h-8 rounded-xl bg-yellow-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-yellow-500 fill-yellow-400" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-yellow-500">{{ $stats['avg_rating'] > 0 ? $stats['avg_rating'] : '-' }}</p>
        <p class="text-xs text-gray-400 mt-0.5">{{ $stats['total_reviews'] }} ulasan masuk</p>
    </div>
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
    <a href="{{ route('merchant.products.create') }}" class="bg-green-50 border border-green-200 rounded-2xl p-4 text-center hover:bg-green-100 transition group">
        <div class="w-10 h-10 rounded-xl bg-green-600 flex items-center justify-center mx-auto mb-2 group-hover:bg-green-700 transition">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        </div>
        <p class="text-sm font-semibold text-green-700">Tambah Produk</p>
    </a>
    <a href="{{ route('merchant.orders.index') }}" class="bg-orange-50 border border-orange-200 rounded-2xl p-4 text-center hover:bg-orange-100 transition group">
        <div class="w-10 h-10 rounded-xl bg-orange-500 flex items-center justify-center mx-auto mb-2 group-hover:bg-orange-600 transition">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/></svg>
        </div>
        <p class="text-sm font-semibold text-orange-700">Kelola Pesanan</p>
        @if($stats['orders_pending'] > 0)
            <span class="inline-block mt-1 px-2 py-0.5 bg-orange-500 text-white text-[10px] font-bold rounded-full">{{ $stats['orders_pending'] }} aktif</span>
        @endif
    </a>
    <a href="{{ route('merchant.reviews.index') }}" class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 text-center hover:bg-yellow-100 transition group">
        <div class="w-10 h-10 rounded-xl bg-yellow-500 flex items-center justify-center mx-auto mb-2 group-hover:bg-yellow-600 transition">
            <svg class="w-5 h-5 text-white fill-white" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/></svg>
        </div>
        <p class="text-sm font-semibold text-yellow-700">Ulasan</p>
        @if($stats['total_reviews'] > 0)
            <span class="inline-block mt-1 px-2 py-0.5 bg-yellow-500 text-white text-[10px] font-bold rounded-full">{{ $stats['total_reviews'] }} ulasan</span>
        @endif
    </a>
    <a href="{{ route('merchant.export.orders', ['format' => 'csv']) }}" class="bg-purple-50 border border-purple-200 rounded-2xl p-4 text-center hover:bg-purple-100 transition group">
        <div class="w-10 h-10 rounded-xl bg-purple-600 flex items-center justify-center mx-auto mb-2 group-hover:bg-purple-700 transition">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
        </div>
        <p class="text-sm font-semibold text-purple-700">Export CSV</p>
    </a>
</div>

{{-- ══════════════════════════════════════
     ANALYTICS SECTION — Filter Periode
══════════════════════════════════════ --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">

    {{-- Header + Filter Periode --}}
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-5">
        <div>
            <h3 class="font-bold text-gray-800">Analytics Toko</h3>
            <p class="text-xs text-gray-400 mt-0.5" id="period-label-text">{{ $periodLabel }}</p>
        </div>

        {{-- Tombol Periode — persis seperti admin --}}
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider mr-1">Periode:</span>
            @php
                $periods = [
                    '7d'         => '7 Hari',
                    '30d'        => '30 Hari',
                    'month'      => 'Bulan Ini',
                    'last_month' => 'Bulan Lalu',
                    'year'       => 'Tahun Ini',
                    'custom'     => 'Kustom',
                ];
            @endphp
            @foreach($periods as $val => $label)
            <button type="button"
                onclick="setPeriod('{{ $val }}')"
                data-period="{{ $val }}"
                class="period-btn relative flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-all border">
                {{ $label }}
            </button>
            @endforeach

            {{-- Label tanggal aktif --}}
            <span class="text-xs text-gray-500 bg-gray-100 px-2.5 py-1 rounded-lg font-medium flex items-center gap-1.5">
                <svg class="w-3 h-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                </svg>
                <span id="period-date-label">{{ $periodLabel }}</span>
            </span>
        </div>
    </div>

    {{-- Custom Date Range --}}
    <div id="custom-date-range" class="{{ $period === 'custom' ? '' : 'hidden' }} flex flex-wrap items-center gap-3 mb-5 p-4 bg-gray-50 rounded-xl">
        <div class="flex items-center gap-2">
            <label class="text-xs font-semibold text-gray-600">Dari:</label>
            <input type="date" id="date-from" value="{{ $dateFrom ?? now()->subDays(6)->format('Y-m-d') }}"
                class="border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        <div class="flex items-center gap-2">
            <label class="text-xs font-semibold text-gray-600">Sampai:</label>
            <input type="date" id="date-to" value="{{ $dateTo ?? now()->format('Y-m-d') }}"
                class="border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        <button onclick="applyCustomDate()"
            class="px-4 py-2 bg-green-600 text-white rounded-xl text-xs font-semibold hover:bg-green-700 transition">
            Terapkan
        </button>
    </div>

    {{-- Stats Periode --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="bg-green-50 border border-green-100 rounded-2xl p-4">
            <p class="text-xs text-green-600 font-semibold mb-1">Pendapatan Periode</p>
            <p class="text-lg font-bold text-green-700" id="stat-revenue">Rp {{ number_format($periodStats['revenue'], 0, ',', '.') }}</p>
            <p class="text-xs text-green-500 mt-0.5">pesanan selesai</p>
        </div>
        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4">
            <p class="text-xs text-blue-600 font-semibold mb-1">Total Pesanan</p>
            <p class="text-lg font-bold text-blue-700" id="stat-orders">{{ $periodStats['orders'] }}</p>
            <p class="text-xs text-blue-500 mt-0.5">masuk periode ini</p>
        </div>
        <div class="bg-purple-50 border border-purple-100 rounded-2xl p-4">
            <p class="text-xs text-purple-600 font-semibold mb-1">Pesanan Selesai</p>
            <p class="text-lg font-bold text-purple-700" id="stat-completed">{{ $periodStats['completed'] }}</p>
            <p class="text-xs text-purple-500 mt-0.5">berhasil diselesaikan</p>
        </div>
        <div class="bg-red-50 border border-red-100 rounded-2xl p-4">
            <p class="text-xs text-red-500 font-semibold mb-1">Tingkat Batal</p>
            <p class="text-lg font-bold text-red-600" id="stat-cancel-rate">{{ $periodStats['cancel_rate'] }}%</p>
            <p class="text-xs text-red-400 mt-0.5">dari total pesanan</p>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-gray-50 rounded-2xl p-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h4 class="font-semibold text-gray-800 text-sm">Pendapatan</h4>
                    <p class="text-xs text-gray-400">Pesanan berstatus Selesai</p>
                </div>
                <span class="flex items-center gap-1.5 text-xs text-gray-400">
                    <span class="w-3 h-3 rounded-sm bg-green-500 inline-block"></span> Pendapatan
                </span>
            </div>
            <div style="position:relative; height:160px; width:100%;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="bg-gray-50 rounded-2xl p-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h4 class="font-semibold text-gray-800 text-sm">Jumlah Pesanan</h4>
                    <p class="text-xs text-gray-400">Semua kecuali dibatalkan</p>
                </div>
                <span class="flex items-center gap-1.5 text-xs text-gray-400">
                    <span class="w-3 h-3 rounded-full bg-orange-500 inline-block"></span> Pesanan
                </span>
            </div>
            <div style="position:relative; height:160px; width:100%;">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Status & Top Produk --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-gray-50 rounded-2xl p-4">
            <h4 class="font-semibold text-gray-800 text-sm mb-3">Distribusi Status Pesanan</h4>
            <div id="status-empty" class="{{ count($statusChart) === 0 ? '' : 'hidden' }} flex flex-col items-center justify-center h-40 text-gray-400 text-sm gap-2">
                <svg class="w-8 h-8 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108"/></svg>
                Belum ada data pesanan
            </div>
            <div id="status-chart-wrap" class="{{ count($statusChart) === 0 ? 'hidden' : '' }}">
                <div style="position:relative; height:180px; width:100%;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 rounded-2xl p-4">
            <h4 class="font-semibold text-gray-800 text-sm mb-3">Top 5 Produk Terlaris</h4>
            <div id="top-products-wrap">
                @include('merchant.partials.top-products', ['topProducts' => $topProducts])
            </div>
        </div>
    </div>
</div>

{{-- Pesanan Terbaru --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800 text-sm">Pesanan Terbaru</h3>
        <a href="{{ route('merchant.orders.index') }}" class="text-xs text-green-600 hover:underline font-medium">Lihat semua</a>
    </div>
    @if($recentOrders->isEmpty())
        <div class="py-12 text-center">
            <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
            </div>
            <p class="font-semibold text-gray-500 text-sm">Belum ada pesanan masuk</p>
        </div>
    @else
        <div class="divide-y divide-gray-50">
            @foreach($recentOrders as $order)
            @php
                $badge = match($order->status) {
                    'pending'    => 'bg-yellow-100 text-yellow-700',
                    'paid'       => 'bg-blue-100 text-blue-700',
                    'processing' => 'bg-purple-100 text-purple-700',
                    'shipped'    => 'bg-orange-100 text-orange-700',
                    'completed'  => 'bg-green-100 text-green-700',
                    'cancelled'  => 'bg-red-100 text-red-700',
                    default      => 'bg-gray-100 text-gray-600',
                };
                $label = match($order->status) {
                    'pending'    => 'Menunggu',
                    'paid'       => 'Perlu Verifikasi',
                    'processing' => 'Diproses',
                    'shipped'    => 'Dikirim',
                    'completed'  => 'Selesai',
                    'cancelled'  => 'Dibatalkan',
                    default      => $order->status,
                };
            @endphp
            <div class="px-5 py-4 flex items-center gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="font-mono text-xs text-gray-400">{{ $order->order_number }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{ $label }}</span>
                    </div>
                    <p class="text-sm font-semibold text-gray-800">{{ $order->consumer->name ?? '-' }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $order->deliv_mtd === 'delivery' ? 'Delivery' : 'Take-away' }}
                        &middot; {{ $order->items->count() }} item
                    </p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
var revenueData   = @json($revenueChart);
var statusData    = @json($statusChart);
var currentPeriod = '{{ $period }}';

var revenueChartInst = null;
var ordersChartInst  = null;
var statusChartInst  = null;

// ── Inisialisasi tombol aktif saat page load (JS DOM murni) ──
(function() {
    document.querySelectorAll('.period-btn').forEach(function(btn) {
        var val = btn.getAttribute('data-period');
        if (val === currentPeriod) {
            btn.style.background  = '#16a34a';
            btn.style.color       = '#ffffff';
            btn.style.borderColor = '#16a34a';
            btn.style.boxShadow   = '0 0 0 3px rgba(22,163,74,0.25)';
            var dot = document.createElement('span');
            dot.style.cssText = 'position:absolute;top:-5px;right:-5px;width:10px;height:10px;background:#15803d;border-radius:50%;border:2px solid #fff;display:block;';
            btn.appendChild(dot);
        } else {
            btn.style.background  = '#ffffff';
            btn.style.color       = '#4b5563';
            btn.style.borderColor = '#e5e7eb';
            btn.style.boxShadow   = 'none';
        }
    });
})();

// ── setPeriod ─────────────────────────────────────────────────
function setPeriod(val) {
    currentPeriod = val;

    document.querySelectorAll('.period-btn').forEach(function(btn) {
        var bval = btn.getAttribute('data-period');
        var existingDot = btn.querySelector('span[style]');
        if (bval === val) {
            btn.style.background  = '#16a34a';
            btn.style.color       = '#ffffff';
            btn.style.borderColor = '#16a34a';
            btn.style.boxShadow   = '0 0 0 3px rgba(22,163,74,0.25)';
            if (!existingDot) {
                var dot = document.createElement('span');
                dot.style.cssText = 'position:absolute;top:-5px;right:-5px;width:10px;height:10px;background:#15803d;border-radius:50%;border:2px solid #fff;display:block;';
                btn.appendChild(dot);
            }
        } else {
            btn.style.background  = '#ffffff';
            btn.style.color       = '#4b5563';
            btn.style.borderColor = '#e5e7eb';
            btn.style.boxShadow   = 'none';
            if (existingDot) existingDot.remove();
        }
    });

    var customRange = document.getElementById('custom-date-range');
    if (val === 'custom') {
        customRange.classList.remove('hidden');
    } else {
        customRange.classList.add('hidden');
        fetchAnalytics(val, null, null);
    }
}

function applyCustomDate() {
    var from = document.getElementById('date-from').value;
    var to   = document.getElementById('date-to').value;
    if (!from || !to) { alert('Pilih tanggal mulai dan selesai.'); return; }
    fetchAnalytics('custom', from, to);
}

// ── fetchAnalytics via AJAX ───────────────────────────────────
function fetchAnalytics(period, dateFrom, dateTo) {
    var labelEl = document.getElementById('period-date-label');
    if (labelEl) labelEl.textContent = 'Memuat...';

    var url = '{{ route("merchant.dashboard") }}?period=' + period;
    if (dateFrom) url += '&date_from=' + dateFrom;
    if (dateTo)   url += '&date_to='   + dateTo;

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (labelEl) labelEl.textContent = data.periodLabel;
            var labelText = document.getElementById('period-label-text');
            if (labelText) labelText.textContent = data.periodLabel;

            // Update stats
            document.getElementById('stat-revenue').textContent     = 'Rp ' + Number(data.periodStats.revenue).toLocaleString('id-ID');
            document.getElementById('stat-orders').textContent       = data.periodStats.orders;
            document.getElementById('stat-completed').textContent    = data.periodStats.completed;
            document.getElementById('stat-cancel-rate').textContent  = data.periodStats.cancel_rate + '%';

            initCharts(data.revenueChart);
            initStatusChart(data.statusChart);
            updateTopProducts(data.topProducts);
        })
        .catch(function() {
            if (labelEl) labelEl.textContent = 'Gagal memuat data.';
        });
}

// ── Init Charts ───────────────────────────────────────────────
function initCharts(data) {
    if (revenueChartInst) revenueChartInst.destroy();
    if (ordersChartInst)  ordersChartInst.destroy();

    revenueChartInst = new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: data.map(function(d) { return d.date; }),
            datasets: [{
                label: 'Pendapatan',
                data: data.map(function(d) { return d.revenue; }),
                backgroundColor: 'rgba(34,197,94,0.15)',
                borderColor: '#16a34a',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: function(ctx) { return 'Rp ' + ctx.parsed.y.toLocaleString('id-ID'); } }}
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: {
                        maxTicksLimit: 6,
                        callback: function(v) {
                            if (v >= 1000000) return 'Rp ' + (v/1000000).toFixed(1) + 'jt';
                            if (v >= 1000)    return 'Rp ' + (v/1000).toFixed(0) + 'rb';
                            if (v === 0)      return 'Rp 0';
                            return '';
                        },
                        font: { size: 11 }
                    }
                },
                x: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });

    ordersChartInst = new Chart(document.getElementById('ordersChart'), {
        type: 'line',
        data: {
            labels: data.map(function(d) { return d.date; }),
            datasets: [{
                label: 'Pesanan',
                data: data.map(function(d) { return d.orders; }),
                borderColor: '#f97316',
                backgroundColor: 'rgba(249,115,22,0.08)',
                borderWidth: 2.5,
                pointBackgroundColor: '#f97316',
                pointRadius: 4,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, font: { size: 11 }, callback: function(v) { return Number.isInteger(v) ? v : ''; } },
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                x: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });
}

function initStatusChart(sData) {
    if (statusChartInst) statusChartInst.destroy();
    var sKeys = Object.keys(sData);
    if (sKeys.length === 0) {
        document.getElementById('status-empty').classList.remove('hidden');
        document.getElementById('status-chart-wrap').classList.add('hidden');
        return;
    }
    document.getElementById('status-empty').classList.add('hidden');
    document.getElementById('status-chart-wrap').classList.remove('hidden');

    var statusLabels = { pending:'Menunggu', paid:'Perlu Verifikasi', processing:'Diproses', shipped:'Dikirim', completed:'Selesai', cancelled:'Dibatalkan' };
    var statusColors = { pending:'#fbbf24', paid:'#60a5fa', processing:'#a78bfa', shipped:'#fb923c', completed:'#4ade80', cancelled:'#f87171' };

    statusChartInst = new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: sKeys.map(function(k) { return statusLabels[k] || k; }),
            datasets: [{
                data: sKeys.map(function(k) { return sData[k]; }),
                backgroundColor: sKeys.map(function(k) { return statusColors[k] || '#e5e7eb'; }),
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12, usePointStyle: true }},
                tooltip: { callbacks: { label: function(ctx) { return ' ' + ctx.label + ': ' + ctx.parsed + ' pesanan'; } }}
            }
        }
    });
}

function updateTopProducts(products) {
    var wrap = document.getElementById('top-products-wrap');
    if (!products || products.length === 0) {
        wrap.innerHTML = '<div class="flex flex-col items-center justify-center h-40 text-gray-400 text-sm gap-2"><svg class="w-8 h-8 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25"/></svg>Belum ada produk terjual</div>';
        return;
    }
    var colors     = ['bg-yellow-400','bg-gray-400','bg-orange-400','bg-blue-400','bg-purple-400'];
    var textColors = ['text-yellow-700','text-gray-600','text-orange-600','text-blue-600','text-purple-600'];
    var bgColors   = ['bg-yellow-100','bg-gray-100','bg-orange-100','bg-blue-100','bg-purple-100'];
    var maxQty = Math.max.apply(null, products.map(function(p) { return p.total_qty; }).concat([1]));

    var html = '<div class="space-y-3">';
    products.forEach(function(p, i) {
        var pct = Math.round(p.total_qty / maxQty * 100);
        html += '<div class="flex items-center gap-3">' +
            '<span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 ' + (bgColors[i]||'bg-gray-100') + ' ' + (textColors[i]||'text-gray-500') + '">' + (i+1) + '</span>' +
            '<div class="flex-1 min-w-0">' +
                '<p class="text-sm font-semibold text-gray-800 truncate">' + p.prod_name + '</p>' +
                '<div class="w-full bg-gray-200 rounded-full h-1.5 mt-1.5 overflow-hidden">' +
                    '<div class="' + (colors[i]||'bg-green-500') + ' h-1.5 rounded-full" style="width:' + pct + '%"></div>' +
                '</div>' +
            '</div>' +
            '<div class="text-right flex-shrink-0">' +
                '<p class="text-sm font-bold text-gray-800">' + p.total_qty + 'x</p>' +
                '<p class="text-xs text-gray-400">Rp ' + Number(p.total_revenue).toLocaleString('id-ID') + '</p>' +
            '</div>' +
        '</div>';
    });
    html += '</div>';
    wrap.innerHTML = html;
}

// ── Init saat halaman load ────────────────────────────────────
initCharts(revenueData);
initStatusChart(statusData);
</script>
@endpush
