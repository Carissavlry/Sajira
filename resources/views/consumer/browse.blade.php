@extends('layouts.app')
@section('title', 'Browse Produk')
@push('styles')
<style>
    main { overflow-x: hidden; }
</style>
@endpush
@section('content')
<div class="max-w-2xl mx-auto px-4 py-6 overflow-x-hidden">

    {{-- Header --}}
    <div class="mb-5">
        <h1 class="text-xl font-bold text-gray-800">Browse Produk Sajira</h1>
        <p class="text-sm text-gray-400 mt-0.5">Temukan makanan Sajira terbaik di sekitarmu</p>
    </div>

    {{-- Banner Lokasi --}}
    @if(!$hasLocation)
    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl px-4 py-3 mb-4 flex items-start gap-3">
        <span class="flex-shrink-0 w-5 h-5 text-yellow-600">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
        </span>
        <div>
            <p class="text-sm font-semibold text-yellow-800">Alamat belum diatur</p>
            <p class="text-xs text-yellow-700 mt-0.5">Produk ditampilkan tanpa filter jarak.
                <a href="{{ route('consumer.addresses.index') }}" class="underline font-medium">Tambah alamat</a>
                untuk melihat produk terdekat saja.
            </p>
        </div>
    </div>
    @else
    <div class="bg-green-50 border border-green-200 rounded-2xl px-4 py-3 mb-4 flex items-center gap-2">
        <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
        <p class="text-xs text-green-700">
            Menampilkan produk dari merchant dalam radius <strong>{{ $radius }} km</strong> dari alamat aktifmu.
        </p>
    </div>
    @endif

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('consumer.browse') }}" id="filter-form">
        <div class="flex gap-2 mb-4">
            <div class="flex-1 bg-white border border-gray-200 rounded-2xl px-4 py-3 flex items-center gap-2 shadow-sm">
                <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 1 0 5.197 5.197a7.5 7.5 0 0 0 10.606 10.606z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari produk atau nama toko..."
                       class="flex-1 outline-none text-sm text-gray-700 bg-transparent">
                @if(request('search'))
                    <a href="{{ route('consumer.browse', array_merge(request()->except('search', 'page'))) }}"
                       class="text-gray-400 hover:text-red-500 transition text-xs">?</a>
                @endif
            </div>
            <button type="submit"
                class="bg-green-600 text-white px-5 rounded-2xl font-medium text-sm hover:bg-green-700 transition shadow-sm">
                Cari
            </button>
        </div>

        {{-- Hidden inputs --}}
        <input type="hidden" name="category" id="h-category" value="{{ request('category') }}">
        <input type="hidden" name="pickup"   id="h-pickup"   value="{{ request('pickup') }}">
        <input type="hidden" name="sort"     id="h-sort"     value="{{ request('sort', 'nearest') }}">
    </form>

    {{-- Filter Chip Kategori --}}
    <div class="flex gap-2 overflow-x-auto pb-2 mb-4 scrollbar-hide">
        <button onclick="setFilter('category', '')"
            class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium transition
                   {{ !request('category') ? 'bg-green-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            Semua
        </button>
        @foreach($categories as $cat)
        <button onclick="setFilter('category', '{{ $cat->id }}')"
            class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-medium transition
                   {{ request('category') == $cat->id ? 'bg-green-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            {{ $cat->name }}
            @if($cat->products_count > 0)
                <span class="text-xs {{ request('category') == $cat->id ? 'text-green-200' : 'text-gray-400' }}">
                    ({{ $cat->products_count }})
                </span>
            @endif
        </button>
        @endforeach
    </div>

    {{-- Filter Row: Pickup + Sort --}}
    <div class="flex gap-2 mb-5 overflow-x-auto pb-1 scrollbar-hide">

        {{-- Pickup Filter --}}
        <div class="flex gap-1.5 flex-shrink-0">
            <button onclick="setFilter('pickup', '')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium transition
                    {{ !request('pickup') ? 'bg-gray-800 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
                </svg>
                Takeaway & Delivery
            </button>
            <button onclick="setFilter('pickup', 'takeaway')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium transition
                    {{ request('pickup') === 'takeaway' ? 'bg-gray-800 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                </svg>
                Take-away
            </button>
            <button onclick="setFilter('pickup', 'delivery')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium transition
                    {{ request('pickup') === 'delivery' ? 'bg-gray-800 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                </svg>
                Delivery
            </button>
        </div>

        <div class="w-px bg-gray-200 flex-shrink-0"></div>

        {{-- Sort --}}
        <div class="flex gap-1.5 flex-shrink-0">
            <button onclick="setFilter('sort', 'nearest')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium transition
                    {{ request('sort', 'nearest') === 'nearest' ? 'bg-green-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                </svg>
                Terdekat
            </button>
            <button onclick="setFilter('sort', 'latest')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium transition
                    {{ request('sort', 'nearest') === 'latest' ? 'bg-green-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                Terbaru
            </button>
            <button onclick="setFilter('sort', 'price_asc')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium transition
                    {{ request('sort', 'nearest') === 'price_asc' ? 'bg-green-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/>
                </svg>
                Termurah
            </button>
            <button onclick="setFilter('sort', 'price_desc')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium transition
                    {{ request('sort', 'nearest') === 'price_desc' ? 'bg-green-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6 9 12.75l4.286-4.286a11.948 11.948 0 0 1 4.306 6.43l.776 2.898m0 0 3.182-5.511m-3.182 5.51-5.511-3.181"/>
                </svg>
                Termahal
            </button>
            <button onclick="setFilter('sort', 'discount')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium transition
                    {{ request('sort', 'nearest') === 'discount' ? 'bg-green-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/>
                </svg>
                Diskon
            </button>
        </div>
    </div>

    {{-- Result Info --}}
    @if(request('search') || request('category') || request('pickup'))
    <div class="flex items-center justify-between mb-3">
        <p class="text-sm text-gray-500">
            <span class="font-semibold text-gray-800">{{ $products->total() }}</span> produk ditemukan
            @if(request('search'))
                untuk "<span class="text-green-600 font-medium">{{ request('search') }}</span>"
            @endif
        </p>
        <a href="{{ route('consumer.browse') }}"
           class="text-xs text-red-500 hover:underline font-medium">
            Reset Filter
        </a>
    </div>
    @endif

    {{-- Produk Grid --}}
    @if($products->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
            <div class="flex justify-center mb-3"><svg class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg></div>
            <p class="font-semibold text-gray-700">Tidak ada produk ditemukan</p>
            <p class="text-sm text-gray-400 mt-1">
                @if($hasLocation)
                    Belum ada produk dari merchant dalam radius {{ $radius }} km.
                @else
                    Coba ubah filter atau kata kunci pencarian.
                @endif
            </p>
            <a href="{{ route('consumer.browse') }}"
               class="inline-block mt-4 bg-green-600 text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-green-700 transition">
                Lihat Semua Produk
            </a>
        </div>
    @else
        <div class="grid grid-cols-2 gap-3">
            @foreach($products as $product)
            @php
                $diskon = $product->ori_price > 0
                    ? round((($product->ori_price - $product->disc_price) / $product->ori_price) * 100)
                    : 0;
                $isLowStock      = $product->stock > 0 && $product->stock <= 5;
                $isSoldOut       = $product->stock <= 0;
                $jarak           = $product->distance ?? null;
                $isTimeBlocked   = !$product->isAvailableNow();
                $timeBlockReason = $product->getUnavailableReason();
                $isUnavailable   = $isSoldOut || $isTimeBlocked;
            @endphp

            <a href="{{ route('consumer.products.show', $product) }}"
               class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition block {{ $isSoldOut ? 'opacity-70' : '' }}">

                {{-- Foto --}}
                <div class="h-32 bg-gray-100 relative overflow-hidden">
                    @if($product->photo)
                        <img src="{{ (strpos($product->photo ?? "", "http") === 0) ? $product->photo : asset_url($product->photo) }}"
                             class="w-full h-full object-cover"
                             alt="{{ $product->name }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center"><svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                    @endif

                    {{-- Badge Diskon --}}
                    @if($diskon >= 10)
                        <div class="absolute top-2 left-2">
                            <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                -{{ $diskon }}%
                            </span>
                        </div>
                    @endif

                    {{-- Badge Stok Habis --}}
                    @if($isSoldOut)
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <span class="bg-black/70 text-white text-xs font-bold px-3 py-1 rounded-full">
                                Habis
                            </span>
                        </div>
                    @elseif($isLowStock)
                        <div class="absolute bottom-2 right-2">
                            <span class="bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                <svg class="w-3 h-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008Z"/></svg> Sisa {{ $product->stock }}
                            </span>
                        </div>
                    @endif

                    {{-- Badge Metode --}}
                    <div class="absolute top-2 right-2 flex flex-col items-end gap-1">
                        @if($product->pickup_mtd === 'takeaway' || $product->pickup_mtd === 'both')
                            <span style="background:rgba(0,0,0,0.6);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:999px;display:inline-flex;align-items:center;gap:4px;line-height:1.4;">
                                <svg style="width:11px;height:11px;stroke:#fff;fill:none;stroke-width:2;flex-shrink:0;" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                                </svg>
                                Take-away
                            </span>
                        @endif
                        @if($product->pickup_mtd === 'delivery' || $product->pickup_mtd === 'both')
                            <span style="background:rgba(0,0,0,0.6);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:999px;display:inline-flex;align-items:center;gap:4px;line-height:1.4;">
                                <svg style="width:11px;height:11px;stroke:#fff;fill:none;stroke-width:2;flex-shrink:0;" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                                </svg>
                                Delivery
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Info --}}
                <div class="p-3">
                    <p class="font-semibold text-gray-800 text-sm truncate">{{ $product->name }}</p>

                    {{-- Merchant + Jarak --}}
                    <div class="flex items-center justify-between mt-0.5">
                        <p class="text-xs text-gray-400 truncate flex-1">{{ $product->merchant->store_name }}</p>
                        @if($jarak !== null)
                            <span class="text-xs font-medium text-green-600 flex-shrink-0 ml-1 bg-green-50 px-1.5 py-0.5 rounded-full">
                                <svg class="w-3 h-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg> {{ $jarak }} km
                            </span>
                        @endif
                    </div>

                    {{-- Harga --}}
                    <div class="mt-2">
                        <p class="text-green-600 font-bold text-sm">
                            Rp {{ number_format($product->disc_price, 0, ',', '.') }}
                        </p>
                        @if($product->ori_price > $product->disc_price)
                            <p class="text-xs text-gray-400 line-through">
                                Rp {{ number_format($product->ori_price, 0, ',', '.') }}
                            </p>
                        @endif
                    </div>

                    {{-- Tombol Tambah ke Keranjang --}}
                    @if(!$isUnavailable)
                    <form method="POST" action="{{ route('consumer.cart.add') }}" class="mt-2"
                          onclick="event.stopPropagation(); event.preventDefault(); addToCart({{ $product->id }}, this)">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit"
                            class="w-full bg-green-600 text-white py-1.5 rounded-xl text-xs font-semibold hover:bg-green-700 transition">
                            + Tambah ke Keranjang
                        </button>
                    </form>
                    @elseif($isTimeBlocked)
                    <div class="mt-2 w-full bg-red-50 border border-red-200 text-red-500 py-1.5 rounded-xl text-xs font-medium text-center">
                        <svg class="w-3 h-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                        {{ $isSoldOut ? 'Habis' : 'Tdk Tersedia' }}
                    </div>
                    @else
                    <div class="mt-2 w-full bg-gray-100 text-gray-400 py-1.5 rounded-xl text-xs font-medium text-center">
                        Stok Habis
                    </div>
                    @endif
                </div>
            </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
function setFilter(key, value) {
    document.getElementById('h-' + key).value = value;
    document.getElementById('filter-form').submit();
}

async function addToCart(productId, form) {
    const btn = form.querySelector('button[type=submit]');
    const original = btn.textContent;
    btn.textContent = '...';
    btn.disabled = true;

    try {
        const res = await fetch('{{ route("consumer.cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        });

        if (res.ok) {
            const data = await res.json();
            btn.textContent = '✓ Ditambahkan!';
            btn.classList.replace('bg-green-600', 'bg-green-500');
            // Update cart badge real-time
            if (data.total_items !== undefined && typeof window.updateCartBadge === 'function') {
                window.updateCartBadge(data.total_items);
            }
            setTimeout(function() {
                btn.textContent = original;
                btn.disabled = false;
                btn.classList.replace('bg-green-500', 'bg-green-600');
            }, 1500);
        } else {
            btn.textContent = original;
            btn.disabled = false;
            form.submit();
        }
    } catch(e) {
        btn.textContent = original;
        btn.disabled = false;
        form.submit();
    }
}
</script>
@endpush
