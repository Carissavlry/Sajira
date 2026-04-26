@extends('layouts.admin')
@section('title', 'Detail Merchant')
@section('content')

{{-- Tombol Kembali --}}
<div class="mb-5">
    <a href="{{ route('admin.merchants.index') }}"
       class="inline-flex items-center gap-1.5 text-green-600 hover:underline text-sm font-medium">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
        </svg>
        Kembali ke Daftar Merchant
    </a>
</div>

{{-- Header Merchant --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
    <div class="flex flex-col sm:flex-row sm:items-start gap-4">

        {{-- Foto --}}
        @if($merchant->photo)
            <img src="{{ asset_url($merchant->photo) }}"
                 class="w-20 h-20 rounded-2xl object-cover flex-shrink-0">
        @else
            <div class="w-20 h-20 rounded-2xl bg-green-50 flex items-center justify-center flex-shrink-0">
                <svg class="w-10 h-10 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                </svg>
            </div>
        @endif

        {{-- Info Utama --}}
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-3 flex-wrap mb-1">
                <h2 class="text-xl font-bold text-gray-800">{{ $merchant->store_name }}</h2>
                @php
                    $statusBadge = match($merchant->status) {
                        'approved' => 'bg-green-100 text-green-700',
                        'pending'  => 'bg-yellow-100 text-yellow-700',
                        'rejected' => 'bg-red-100 text-red-700',
                        default    => 'bg-gray-100 text-gray-600',
                    };
                    $statusLabel = match($merchant->status) {
                        'approved' => 'Disetujui',
                        'pending'  => 'Menunggu Verifikasi',
                        'rejected' => 'Ditolak',
                        default    => $merchant->status,
                    };
                    $catBadge = [
                        'fnb'     => ['F&B',     'bg-orange-100 text-orange-700'],
                        'grocery' => ['Grocery', 'bg-blue-100 text-blue-700'],
                    ];
                    [$cLabel, $cClass] = $catBadge[$merchant->business_category] ?? ['Lainnya', 'bg-gray-100 text-gray-600'];
                @endphp
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusBadge }}">{{ $statusLabel }}</span>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $cClass }}">{{ $cLabel }}</span>
            </div>

            <p class="text-sm text-gray-600 font-medium">{{ $merchant->user->name }}
                <span class="text-gray-400 font-normal">· {{ $merchant->user->email }}</span>
            </p>
            <p class="text-xs text-gray-400 mt-1">{{ $merchant->address }}</p>

            {{-- Info operasional --}}
            <div class="flex flex-wrap gap-4 mt-3 text-xs text-gray-500">
                @if($merchant->open_time)
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    {{ $merchant->open_time }} – {{ $merchant->close_time ?? '?' }}
                </span>
                @endif
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    Radius {{ $merchant->delivery_radius ?? 5 }} km
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                    Daftar {{ $merchant->created_at->format('d M Y') }}
                </span>
            </div>

            {{-- Alasan penolakan --}}
            @if($merchant->status === 'rejected' && $merchant->rejection_reason)
            <div class="mt-3 bg-red-50 border border-red-100 rounded-xl px-4 py-3 flex items-start gap-2">
                <svg class="w-4 h-4 text-red-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                <div>
                    <p class="text-xs font-semibold text-red-600 mb-0.5">Alasan Penolakan</p>
                    <p class="text-xs text-red-500">{{ $merchant->rejection_reason }}</p>
                </div>
            </div>
            @endif
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex gap-2 flex-shrink-0 flex-wrap">
            @if($merchant->status !== 'approved')
            <form method="POST" action="{{ route('admin.merchants.approve', $merchant) }}">
                @csrf
                <button class="px-4 py-2 bg-green-600 text-white rounded-xl text-sm font-semibold hover:bg-green-700 transition">
                    Setujui
                </button>
            </form>
            @endif
            @if($merchant->status !== 'rejected')
            <button onclick="openRejectModal({{ $merchant->id }}, '{{ addslashes($merchant->store_name) }}')"
                class="px-4 py-2 bg-red-500 text-white rounded-xl text-sm font-semibold hover:bg-red-600 transition">
                Tolak
            </button>
            @endif
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-5">
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <p class="text-2xl font-bold text-blue-600">{{ $stats['total_orders'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Total Pesanan</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <p class="text-2xl font-bold text-green-600">{{ $stats['completed_orders'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Selesai</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <p class="text-2xl font-bold text-red-500">{{ $stats['cancelled_orders'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Dibatalkan</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <p class="text-2xl font-bold text-purple-600">
            {{ $stats['active_products'] }}<span class="text-base text-gray-400">/{{ $stats['total_products'] }}</span>
        </p>
        <p class="text-xs text-gray-400 mt-1">Produk Aktif</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <p class="text-base font-bold text-green-600">
            Rp {{ number_format($stats['total_revenue'] / 1000, 0, ',', '.') }}k
        </p>
        <p class="text-xs text-gray-400 mt-1">Total Pendapatan</p>
    </div>
</div>

{{-- Tabs --}}
<div class="flex gap-2 mb-5 flex-wrap">
    @php
        $merchantTabs = [
            'products'  => 'Produk (' . $stats['total_products'] . ')',
            'orders'    => 'Pesanan Terbaru',
            'reviews'   => 'Ulasan (' . $reviews->count() . ')',
            'dokumen'   => 'Dokumen Legal',
            'lokasi'    => 'Lokasi',
        ];
    @endphp
    @foreach($merchantTabs as $key => $label)
    <button onclick="showMerchantTab('{{ $key }}')" id="mtab-{{ $key }}"
        class="px-4 py-2 rounded-xl text-xs font-semibold transition
               {{ $key === 'products'
                   ? 'bg-green-600 text-white'
                   : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
        {{ $label }}
        @if($key === 'dokumen' && $merchant->siup_nib)
            <span class="ml-1 inline-block w-2 h-2 rounded-full bg-green-400"></span>
        @endif
    </button>
    @endforeach
</div>

{{-- TAB: PRODUK --}}
<div id="mcontent-products">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800 text-sm">Daftar Produk</h3>
        </div>
        @if($merchant->products->isEmpty())
            <div class="py-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                    </svg>
                </div>
                <p class="font-semibold text-gray-500 text-sm">Belum ada produk</p>
            </div>
        @else
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Produk</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga Asli</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga Diskon</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Metode</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($merchant->products as $product)
                        @php
                            $disc = $product->ori_price > 0
                                ? round((1 - $product->disc_price / $product->ori_price) * 100)
                                : 0;
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($product->photo)
                                        <img src="{{ asset_url($product->photo) }}" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25"/></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                                        @if($product->description)
                                            <p class="text-xs text-gray-400 mt-0.5">{{ Str::limit($product->description, 40) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-400 line-through">
                                Rp {{ number_format($product->ori_price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-green-600">Rp {{ number_format($product->disc_price, 0, ',', '.') }}</p>
                                @if($disc > 0)
                                    <span class="text-xs bg-red-100 text-red-600 px-1.5 py-0.5 rounded-full font-semibold">-{{ $disc }}%</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-500 capitalize">
                                {{ match($product->pickup_mtd) {
                                    'takeaway'  => 'Take-away',
                                    'delivery'  => 'Delivery',
                                    'both'      => 'Take-away & Delivery',
                                    default     => $product->pickup_mtd ?? '-'
                                } }}
                            </td>
                            <td class="px-5 py-4">
                                @if($product->is_active)
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Mobile --}}
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($merchant->products as $product)
                <div class="p-4 flex items-center gap-3">
                    @if($product->photo)
                        <img src="{{ asset_url($product->photo) }}" class="w-12 h-12 rounded-xl object-cover flex-shrink-0">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25"/></svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 text-sm">{{ $product->name }}</p>
                        <p class="text-xs text-green-600 font-bold mt-0.5">Rp {{ number_format($product->disc_price, 0, ',', '.') }}</p>
                    </div>
                    @if($product->is_active)
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold flex-shrink-0">Aktif</span>
                    @else
                        <span class="px-2 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-semibold flex-shrink-0">Nonaktif</span>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- TAB: PESANAN --}}
<div id="mcontent-orders" class="hidden">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800 text-sm">5 Pesanan Terbaru</h3>
        </div>
        @if($recentOrders->isEmpty())
            <div class="py-12 text-center">
                <p class="font-semibold text-gray-400 text-sm">Belum ada pesanan</p>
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
                        'paid'       => 'Dibayar',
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
                        <p class="text-sm font-medium text-gray-800">{{ $order->consumer->name ?? '-' }}</p>
                        <p class="text-xs text-gray-400">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <p class="text-sm font-bold text-gray-800 flex-shrink-0">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </p>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- TAB: ULASAN --}}
<div id="mcontent-reviews" class="hidden">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Rating Summary --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-800 text-sm mb-4">Ringkasan Rating</h3>
            <div class="text-center mb-5">
                <p class="text-5xl font-bold text-gray-800">{{ number_format($avgRating ?? 0, 1) }}</p>
                <div class="flex items-center justify-center gap-0.5 mt-2">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= round($avgRating ?? 0) ? 'text-yellow-400' : 'text-gray-200' }}"
                             fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    @endfor
                </div>
                <p class="text-xs text-gray-400 mt-1">{{ $reviews->count() }} ulasan</p>
            </div>
            <div class="space-y-2">
                @for($i = 5; $i >= 1; $i--)
                @php $cnt = $ratingDistribution[$i] ?? 0; $total = $reviews->count() ?: 1; $pct = round($cnt / $total * 100); @endphp
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500 w-4 text-right">{{ $i }}</span>
                    <svg class="w-3.5 h-3.5 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <div class="flex-1 bg-gray-100 rounded-full h-2 overflow-hidden">
                        <div class="h-full bg-yellow-400 rounded-full" style="width:{{ $pct }}%"></div>
                    </div>
                    <span class="text-xs text-gray-400 w-5">{{ $cnt }}</span>
                </div>
                @endfor
            </div>
        </div>

        {{-- Daftar Ulasan --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800 text-sm">Semua Ulasan</h3>
            </div>
            @if($reviews->isEmpty())
                <div class="py-12 text-center">
                    <p class="font-semibold text-gray-400 text-sm">Belum ada ulasan</p>
                </div>
            @else
                <div class="divide-y divide-gray-50 max-h-96 overflow-y-auto">
                    @foreach($reviews as $review)
                    <div class="px-5 py-4">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm flex-shrink-0">
                                {{ strtoupper(substr($review->consumer->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="font-semibold text-gray-800 text-sm">{{ $review->consumer->name ?? '-' }}</p>
                                    <div class="flex gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                @if($review->comment)
                                    <p class="text-sm text-gray-600">{{ $review->comment }}</p>
                                @endif
                                @if($review->merchant_reply)
                                    <div class="mt-2 pl-3 border-l-2 border-green-200">
                                        <p class="text-xs font-semibold text-green-700 mb-0.5">Balasan Toko</p>
                                        <p class="text-xs text-gray-500">{{ $review->merchant_reply }}</p>
                                    </div>
                                @endif
                                <p class="text-xs text-gray-400 mt-1.5">{{ $review->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- TAB: DOKUMEN LEGAL --}}
<div id="mcontent-dokumen" class="hidden">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-5">Dokumen Legalitas — SIUP / NIB</h3>

        @if($merchant->siup_nib)
            @php
                $ext = strtolower(pathinfo($merchant->siup_nib, PATHINFO_EXTENSION));
                $isPdf = $ext === 'pdf';
                $fileUrl = asset_url($merchant->siup_nib);
            @endphp

            <div class="border border-gray-200 rounded-2xl overflow-hidden">
                {{-- Preview --}}
                @if($isPdf)
                    <div class="bg-gray-50 p-4 flex flex-col items-center justify-center gap-3 min-h-48">
                        <div class="w-16 h-16 rounded-2xl bg-red-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-700">File PDF</p>
                        <p class="text-xs text-gray-400">Klik tombol di bawah untuk membuka dokumen</p>
                    </div>
                @else
                    <img src="{{ $fileUrl }}" class="w-full max-h-96 object-contain bg-gray-50">
                @endif

                {{-- Aksi --}}
                <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between gap-3 flex-wrap">
                    <div>
                        <p class="text-sm font-semibold text-gray-700">
                            {{ $isPdf ? 'Dokumen PDF' : 'Gambar Dokumen' }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            Diunggah {{ $merchant->created_at->format('d M Y') }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ $fileUrl }}" target="_blank"
                           class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-xl text-xs font-semibold hover:bg-blue-700 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                            Buka Dokumen
                        </a>
                        <a href="{{ $fileUrl }}" download
                           class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                            </svg>
                            Unduh
                        </a>
                    </div>
                </div>
            </div>

            {{-- Status verifikasi dokumen --}}
            <div class="mt-4 p-4 rounded-xl border
                {{ $merchant->status === 'approved' ? 'bg-green-50 border-green-200' : 'bg-yellow-50 border-yellow-200' }}">
                <div class="flex items-center gap-2">
                    @if($merchant->status === 'approved')
                        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <p class="text-sm font-semibold text-green-700">Dokumen telah diverifikasi</p>
                    @else
                        <svg class="w-5 h-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                        </svg>
                        <p class="text-sm font-semibold text-yellow-700">Dokumen menunggu verifikasi</p>
                    @endif
                </div>
            </div>

        @else
            <div class="py-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                    </svg>
                </div>
                <p class="font-semibold text-gray-500 text-sm">Merchant belum mengunggah dokumen</p>
                <p class="text-xs text-gray-400 mt-1">SIUP / NIB belum tersedia</p>
            </div>
        @endif
    </div>
</div>

{{-- TAB: LOKASI --}}
<div id="mcontent-lokasi" class="hidden">
    @if($merchant->latitude && $merchant->longitude)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800 text-sm">Lokasi Toko di Peta</h3>
            <span class="text-xs text-gray-400 font-mono">{{ $merchant->latitude }}, {{ $merchant->longitude }}</span>
        </div>
        <div id="admin-map" style="height: 400px"></div>
        <div class="px-5 py-3 bg-gray-50 border-t border-gray-100">
            <p class="text-xs text-gray-500">{{ $merchant->address }}</p>
        </div>
    </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 py-16 text-center">
            <p class="font-semibold text-gray-400 text-sm">Koordinat lokasi belum tersedia</p>
        </div>
    @endif
</div>

{{-- Modal Tolak --}}
<div id="reject-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 items-center justify-center p-4" style="display:none">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6" onclick="event.stopPropagation()">
        <div class="flex items-start gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Tolak Merchant</h3>
                <p class="text-sm text-gray-500 mt-0.5">Merchant: <span id="reject-merchant-name" class="font-semibold text-gray-700"></span></p>
            </div>
        </div>
        <form id="reject-form" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Alasan Penolakan <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <textarea name="rejection_reason" rows="3"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none"
                    placeholder="Contoh: Foto toko tidak jelas, dokumen tidak lengkap..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeRejectModal()"
                    class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">Batal</button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 bg-red-500 text-white rounded-xl text-sm font-semibold hover:bg-red-600 transition">Tolak Merchant</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Tab switching
function showMerchantTab(tab) {
    ['products','orders','reviews','dokumen','lokasi'].forEach(t => {
        document.getElementById('mcontent-' + t).classList.add('hidden');
        document.getElementById('mtab-' + t).className =
            'px-4 py-2 rounded-xl text-xs font-semibold transition bg-white border border-gray-200 text-gray-600 hover:bg-gray-50';
    });
    document.getElementById('mcontent-' + tab).classList.remove('hidden');
    document.getElementById('mtab-' + tab).className =
        'px-4 py-2 rounded-xl text-xs font-semibold transition bg-green-600 text-white';
}

// Reject modal
function openRejectModal(id, name) {
    document.getElementById('reject-merchant-name').textContent = name;
    document.getElementById('reject-form').action = '/admin/merchants/' + id + '/reject';
    document.getElementById('reject-modal').style.display = 'flex';
}
function closeRejectModal() {
    document.getElementById('reject-modal').style.display = 'none';
}
document.getElementById('reject-modal').addEventListener('click', function(e) {
    if (e.target === this) closeRejectModal();
});
</script>

@if($merchant->latitude && $merchant->longitude)
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.getElementById('mtab-lokasi').addEventListener('click', function() {
    setTimeout(function() {
        if (window._adminMapInit) return;
        window._adminMapInit = true;
        const map = L.map('admin-map').setView([{{ $merchant->latitude }}, {{ $merchant->longitude }}], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors', maxZoom: 19
        }).addTo(map);
        const redIcon = L.divIcon({
            html: '<div style="background:#ef4444;width:24px;height:24px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid white;box-shadow:0 2px 8px rgba(0,0,0,0.3)"></div>',
            className: '', iconAnchor: [12, 24]
        });
        L.marker([{{ $merchant->latitude }}, {{ $merchant->longitude }}], { icon: redIcon })
            .addTo(map)
            .bindPopup('<b>{{ addslashes($merchant->store_name) }}</b><br><small>{{ addslashes(Str::limit($merchant->address, 60)) }}</small>')
            .openPopup();
    }, 100);
});
</script>
@endif
@endpush
