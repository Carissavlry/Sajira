@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

{{-- â•â•â• FILTER RENTANG WAKTU â•â•â• --}}
<form method="GET" action="{{ route('admin.dashboard') }}" class="mb-6" id="range-form">
    <div class="flex flex-wrap items-center gap-2">
    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider mr-1 hidden sm:inline">Periode:</span>

        @php
            $ranges = ['7' => '7 Hari', '30' => '30 Hari', 'month' => 'Bulan Ini', 'custom' => 'Kustom'];
        @endphp

        @foreach($ranges as $val => $label)
        <button type="button"
            onclick="setRange('{{ $val }}')"
            data-range="{{ $val }}"
            class="range-btn relative flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-all border border-gray-200 bg-white text-gray-600">
            {{ $label }}
        </button>
        @endforeach

        <input type="hidden" name="range" id="range-input" value="{{ $range }}">

        {{-- Custom Date Picker --}}
        <div id="custom-dates" class="{{ $range === 'custom' ? 'flex' : 'hidden' }} items-center gap-2 flex-wrap">
            <input type="date" name="date_from"
                value="{{ $range === 'custom' && $dateFrom ? $dateFrom->format('Y-m-d') : '' }}"
                class="border border-gray-200 rounded-xl px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-green-500">
            <span class="text-gray-400 text-xs">&ndash;</span>
            <input type="date" name="date_to"
                value="{{ $range === 'custom' && $dateTo ? $dateTo->format('Y-m-d') : '' }}"
                class="border border-gray-200 rounded-xl px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-green-500">
            <button type="submit"
                class="px-3 py-1.5 bg-green-600 text-white rounded-xl text-xs font-semibold hover:bg-green-700 transition">
                Terapkan
            </button>
        </div>

        {{-- Label Periode Aktif --}}
        <span class="text-xs text-gray-500 bg-gray-100 px-2.5 py-1 rounded-lg font-medium ml-1 flex items-center gap-1.5 w-full sm:w-auto mt-1 sm:mt-0">
            <svg class="w-3 h-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
            </svg>
            {{ $dateFrom->format('d M Y') }} &ndash; {{ $dateTo->format('d M Y') }}
        </span>
    </div>
</form>

{{-- â•â•â• STATS UTAMA â•â•â• --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-6">
    <div class="bg-white rounded-2xl p-4 md:p-5 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-gray-500 font-medium">Merchant Aktif</p>
            <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl md:text-3xl font-bold text-green-600">{{ $stats['total_merchants'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Toko terverifikasi</p>
    </div>

    <div class="bg-white rounded-2xl p-4 md:p-5 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-gray-500 font-medium">Total Consumer</p>
            <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl md:text-3xl font-bold text-blue-600">{{ $stats['total_consumers'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Pengguna terdaftar</p>
    </div>

    <div class="bg-white rounded-2xl p-4 md:p-5 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-gray-500 font-medium">Menunggu Verifikasi</p>
            <div class="w-9 h-9 rounded-xl bg-yellow-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl md:text-3xl font-bold text-yellow-500">{{ $stats['pending_merchants'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Perlu ditinjau</p>
    </div>

    <div class="bg-white rounded-2xl p-4 md:p-5 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs text-gray-500 font-medium">Pesanan Hari Ini</p>
            <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl md:text-3xl font-bold text-purple-600">{{ $stats['total_orders_today'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $stats['total_orders_this_week'] }} pesanan minggu ini</p>
    </div>
</div>

{{-- â•â•â• REVENUE CARDS â•â•â• --}}
<div class="grid grid-cols-2 gap-3 md:gap-4 mb-6">
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-4 md:p-5 text-white">
        <p class="text-xs text-green-100 font-medium mb-1">Pendapatan Hari Ini</p>
        <p class="text-xl md:text-2xl font-bold">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
        <p class="text-xs text-green-200 mt-1">Dari pesanan selesai</p>
    </div>
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-4 md:p-5 text-white">
        <p class="text-xs text-blue-100 font-medium mb-1">Pendapatan Bulan Ini</p>
        <p class="text-xl md:text-2xl font-bold">Rp {{ number_format($stats['revenue_this_month'], 0, ',', '.') }}</p>
        <p class="text-xs text-blue-200 mt-1">{{ now()->locale('id')->isoFormat('MMMM YYYY') }}</p>
    </div>
</div>

{{-- â•â•â• ANALYTICS DALAM RENTANG â•â•â• --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-400 mb-1">Total Pesanan</p>
        <p class="text-2xl font-bold text-gray-800">{{ $stats['orders_in_range'] }}</p>
        <p class="text-xs text-gray-400 mt-1">dalam periode ini</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-400 mb-1">Total Pendapatan</p>
        <p class="text-lg font-bold text-green-600">Rp {{ number_format($stats['revenue_in_range']/1000, 0, ',', '.') }}k</p>
        <p class="text-xs text-gray-400 mt-1">pesanan selesai</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-400 mb-1">Tingkat Konversi</p>
        <p class="text-2xl font-bold text-blue-600">{{ $conversionRate }}%</p>
        <div class="mt-2 bg-gray-100 rounded-full h-1.5 overflow-hidden">
            <div class="h-full bg-blue-500 rounded-full" style="width:{{ min($conversionRate,100) }}%"></div>
        </div>
        <p class="text-xs text-gray-400 mt-1">selesai / total order</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-400 mb-1">Tingkat Batal</p>
        <p class="text-2xl font-bold text-red-500">{{ $cancellationRate }}%</p>
        <div class="mt-2 bg-gray-100 rounded-full h-1.5 overflow-hidden">
            <div class="h-full bg-red-400 rounded-full" style="width:{{ min($cancellationRate,100) }}%"></div>
        </div>
        <p class="text-xs text-gray-400 mt-1">batal / total order</p>
    </div>
</div>

{{-- â•â•â• ALERT PENDING â•â•â• --}}
@if($stats['pending_merchants'] > 0)
<div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-yellow-100 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
            </svg>
        </div>
        <div>
            <p class="font-semibold text-yellow-800 text-sm">{{ $stats['pending_merchants'] }} merchant menunggu verifikasi</p>
            <p class="text-xs text-yellow-600">Segera tinjau agar merchant bisa mulai berjualan.</p>
        </div>
    </div>
    <a href="{{ route('admin.merchants.index') }}"
       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition text-center whitespace-nowrap">
        Tinjau Sekarang
    </a>
</div>
@endif

{{-- â•â•â• GRAFIK â•â•â• --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

    {{-- Grafik Transaksi --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between mb-3">
            <div>
                <h3 class="font-semibold text-gray-800 text-sm">Transaksi per Hari</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $dateFrom->format('d M') }} &ndash; {{ $dateTo->format('d M Y') }}</p>
                <p class="text-xs text-gray-400 mt-1.5 leading-relaxed">
                    Menampilkan <span class="font-semibold text-gray-600">jumlah pesanan masuk setiap hari</span>
                    dalam periode ini. Gunakan untuk melihat hari paling ramai dan tren transaksi.
                </p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0 ml-3">
                <div class="flex items-center gap-1.5 bg-green-50 border border-green-100 px-2 py-1 rounded-lg">
                    <span class="w-2.5 h-2.5 rounded-sm bg-green-600 flex-shrink-0 inline-block"></span>
                    <span class="text-[10px] font-semibold text-green-700">Jml Pesanan</span>
                </div>
                <div class="w-8 h-8 rounded-xl bg-purple-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div style="position:relative; height:220px; width:100%; overflow:hidden;">
            <canvas id="transactionChart" style="position:absolute;top:0;left:0;width:100%;height:100%;"></canvas>
        </div>
    </div>

    {{-- Status Pesanan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="mb-3">
            <h3 class="font-semibold text-gray-800 text-sm">Status Pesanan</h3>
            <p class="text-xs text-gray-400 mt-0.5">Distribusi status dalam periode ini</p>
            <p class="text-xs text-gray-400 mt-1.5 leading-relaxed">
                Perbandingan <span class="font-semibold text-gray-600">jumlah pesanan per status</span>
                &ndash; selesai, diproses, dibatalkan, dll.
            </p>
        </div>
        <div class="grid grid-cols-2 gap-2 mb-3">
            <div class="bg-green-50 rounded-xl p-2.5 text-center">
                <p class="text-xl font-bold text-green-600">{{ $stats['completed_in_range'] }}</p>
                <p class="text-[10px] text-green-500 font-semibold mt-0.5">Selesai</p>
            </div>
            <div class="bg-red-50 rounded-xl p-2.5 text-center">
                <p class="text-xl font-bold text-red-500">{{ $stats['cancelled_in_range'] }}</p>
                <p class="text-[10px] text-red-400 font-semibold mt-0.5">Dibatalkan</p>
            </div>
        </div>
        <div style="position:relative; height:180px; width:100%; overflow:hidden;">
            <canvas id="statusChart" style="position:absolute;top:0;left:0;width:100%;height:100%;"></canvas>
        </div>
    </div>
</div>

{{-- â•â•â• TOP MERCHANT + REVENUE BREAKDOWN + PESANAN TERBARU â•â•â• --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

    {{-- Top Merchant --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="p-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800 text-sm">Top Merchant</h3>
            <p class="text-xs text-gray-400 mt-0.5">Terbanyak pesanan selesai dalam periode ini</p>
        </div>
        @if($topMerchants->isEmpty())
            <div class="py-8 text-center text-gray-400 text-sm">Belum ada data</div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($topMerchants as $i => $m)
                <div class="px-4 py-3 flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0
                        {{ $i === 0 ? 'bg-yellow-100 text-yellow-700' : ($i === 1 ? 'bg-gray-100 text-gray-600' : 'bg-orange-100 text-orange-600') }}">
                        {{ $i + 1 }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 truncate">{{ $m->store_name }}</p>
                        <p class="text-xs text-gray-400">{{ $m->total_orders }} pesanan selesai</p>
                    </div>
                    <p class="text-xs font-bold text-green-600 flex-shrink-0">
                        Rp {{ number_format($m->total_revenue/1000, 0, ',', '.') }}k
                    </p>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Revenue Breakdown --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="p-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800 text-sm">Revenue per Merchant</h3>
            <p class="text-xs text-gray-400 mt-0.5">Top 5 pendapatan terbesar dalam periode ini</p>
        </div>
        @if($revenueBreakdown->isEmpty())
            <div class="py-8 text-center text-gray-400 text-sm">Belum ada data</div>
        @else
            @php $maxRevenue = $revenueBreakdown->max('total_revenue') ?: 1; @endphp
            <div class="p-4 space-y-3">
                @foreach($revenueBreakdown as $item)
                @php $pct = round($item->total_revenue / $maxRevenue * 100); @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-medium text-gray-700 truncate max-w-32">{{ $item->store_name }}</span>
                        <span class="text-xs font-bold text-green-600">Rp {{ number_format($item->total_revenue/1000, 0, ',', '.') }}k</span>
                    </div>
                    <div class="bg-gray-100 rounded-full h-2 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-green-400 to-green-600 rounded-full"
                             style="width:{{ $pct }}%"></div>
                    </div>
                    <p class="text-[10px] text-gray-300 mt-0.5">{{ $item->total_orders }} pesanan Â· {{ $pct }}% dari terbesar</p>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Pesanan Terbaru --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800 text-sm">Pesanan Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-green-600 hover:underline font-medium">Lihat semua</a>
        </div>
        @if($recentOrders->isEmpty())
            <div class="py-8 text-center text-gray-400 text-sm">Belum ada pesanan</div>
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
                        'pending'    => 'Menunggu', 'paid'       => 'Dibayar',
                        'processing' => 'Diproses', 'shipped'    => 'Dikirim',
                        'completed'  => 'Selesai',  'cancelled'  => 'Dibatalkan',
                        default      => $order->status,
                    };
                @endphp
                <div class="px-4 py-3 flex items-center gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-1.5 mb-0.5">
                            <span class="text-xs font-mono text-gray-400">{{ Str::limit($order->order_number, 12) }}</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $badge }}">{{ $label }}</span>
                        </div>
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $order->consumer->name ?? '-' }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $order->merchant->store_name ?? '-' }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm font-bold text-gray-800">Rp {{ number_format($order->total_price/1000, 0, ',', '.') }}k</p>
                        <p class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// â”€â”€ Aktifkan tombol periode saat halaman load â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
(function () {
    var activeRange = '{{ $range }}';
    document.querySelectorAll('.range-btn').forEach(function (btn) {
        var val = btn.getAttribute('data-range');
        if (val === activeRange) {
            btn.style.background    = '#16a34a';
            btn.style.color         = '#ffffff';
            btn.style.borderColor   = '#16a34a';
            btn.style.boxShadow     = '0 0 0 3px rgba(22,163,74,0.25)';
            // dot indikator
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

// â”€â”€ Grafik Transaksi â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
var chartData = @json($transactionChart);
new Chart(document.getElementById('transactionChart'), {
    type: 'bar',
    data: {
        labels: chartData.map(function(d){ return d.date; }),
        datasets: [{
            label: 'Jumlah Pesanan',
            data: chartData.map(function(d){ return d.orders; }),
            backgroundColor: 'rgba(34,197,94,0.18)',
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
            tooltip: {
                backgroundColor: '#1f2937',
                titleColor: '#f9fafb',
                bodyColor: '#d1d5db',
                padding: 10,
                callbacks: {
                    title: function(ctx){ return 'Tanggal: ' + ctx[0].label; },
                    label: function(ctx){ return '  Pesanan masuk: ' + ctx.parsed.y + ' order'; }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: { display: true, text: 'Jumlah Pesanan (order)', font: { size: 10 }, color: '#9ca3af' },
                ticks: { stepSize: 1, font: { size: 10 }, color: '#9ca3af' },
                grid: { color: 'rgba(0,0,0,0.04)' }
            },
            x: {
                title: { display: true, text: 'Tanggal', font: { size: 10 }, color: '#9ca3af' },
                ticks: { font: { size: 10 }, color: '#9ca3af', maxRotation: 45 },
                grid: { display: false }
            }
        }
    }
});

// â”€â”€ Grafik Status â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
var statusData = @json($statusChart);
var statusLabels = {
    pending: 'Menunggu', paid: 'Dibayar', processing: 'Diproses',
    shipped: 'Dikirim',  completed: 'Selesai', cancelled: 'Dibatalkan'
};
var statusColors = {
    pending: '#fbbf24', paid: '#60a5fa', processing: '#a78bfa',
    shipped: '#fb923c', completed: '#4ade80', cancelled: '#f87171'
};
var sKeys = Object.keys(statusData);
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: sKeys.map(function(k){ return statusLabels[k] || k; }),
        datasets: [{
            data: sKeys.map(function(k){ return statusData[k]; }),
            backgroundColor: sKeys.map(function(k){ return statusColors[k] || '#d1d5db'; }),
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { font: { size: 10 }, padding: 8, usePointStyle: true, color: '#6b7280' }
            },
            tooltip: {
                backgroundColor: '#1f2937',
                callbacks: {
                    label: function(ctx){ return '  ' + ctx.label + ': ' + ctx.parsed + ' pesanan'; }
                }
            }
        }
    }
});

// â”€â”€ Filter Rentang â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function setRange(val) {
    document.querySelectorAll('.range-btn').forEach(function (btn) {
        var bval = btn.getAttribute('data-range');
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

    document.getElementById('range-input').value = val;
    var customDiv = document.getElementById('custom-dates');
    if (val === 'custom') {
        customDiv.classList.remove('hidden');
        customDiv.classList.add('flex');
    } else {
        customDiv.classList.add('hidden');
        customDiv.classList.remove('flex');
        document.getElementById('range-form').submit();
    }
}
</script>
@endpush
