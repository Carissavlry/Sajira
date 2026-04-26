@extends('layouts.app')
@section('title', $merchant->store_name)

@php
    $cart      = session('cart', []);
    $mid       = $merchant->id;
    $merchCart = $cart[$mid] ?? [];
    $cartItems = $merchCart['items'] ?? [];
    $cartQty   = collect($cartItems)->sum('qty');
    $cartTotal = collect($cartItems)->sum(fn($i) => $i['product']['disc_price'] * $i['qty']);
@endphp

@section('content')
{{-- Padding bawah supaya konten tidak ketutup sticky bar --}}
<div class="max-w-2xl mx-auto px-4 py-6 pb-32">

    {{-- Header Merchant --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="h-40 bg-gradient-to-r from-green-400 to-emerald-500 relative">
            @if($merchant->photo)
                <img src="{{ (strpos($merchant->photo, "http") === 0) ? $merchant->photo : asset_url($merchant->photo) }}" class="w-full h-full object-cover opacity-80">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('consumer.home') }}"
            class="absolute top-4 left-4 bg-white/80 backdrop-blur-sm text-gray-700 p-2 rounded-full hover:bg-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            </a>
        </div>

        <div class="p-5">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h1 class="text-xl font-bold text-gray-800">{{ $merchant->store_name }}</h1>
                    @php $avg = $merchant->averageRating(); $total = $merchant->totalReviews(); @endphp
                    @if($total > 0)
                        <div class="flex items-center gap-1.5 mt-1">
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($avg))
                                    {{-- Bintang penuh --}}
                                    <svg class="w-4 h-4 text-yellow-400" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                @elseif($i == ceil($avg) && ($avg - floor($avg)) >= 0.5)
                                    {{-- Bintang setengah --}}
                                    <svg class="w-4 h-4 text-yellow-400" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77V2z"/>
                                        <path d="M12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2" fill="none" stroke="currentColor" stroke-width="1.5" opacity="0.3"/>
                                    </svg>
                                @else
                                    {{-- Bintang kosong --}}
                                    <svg class="w-4 h-4 text-gray-300" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                @endif
                            @endfor
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ $avg }}</span>
                        <span class="text-xs text-gray-500">({{ $total }} ulasan)</span>
                    </div>
                    @endif
                    @if($distance !== null)
                        <p class="text-green-600 font-medium text-sm mt-1"><svg class="w-3.5 h-3.5 inline mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg> {{ $distance }} km dari Anda</p>
                    @endif
                </div>
                @php $isFav = $merchant->isFavoritedBy(auth()->id()); @endphp
                <form method="POST" action="{{ route('consumer.favorites.toggle', $merchant) }}">
                    @csrf
                    <button type="submit" class="p-2 text-2xl transition {!! $isFav ? 'text-red-500' : 'text-gray-300 hover:text-red-400' !!}">
                        {!! $isFav ? '<svg class="w-5 h-5 fill-red-500" viewBox="0 0 24 24"><path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z"/></svg>' : '<svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>' !!}
                    </button>
                </form>
            </div>

            @if($merchant->description)
                <p class="text-gray-500 text-sm mt-2">{{ $merchant->description }}</p>
            @endif

            <div class="flex flex-wrap gap-2 mt-3">
                <span class="bg-gray-100 text-gray-600 text-xs px-3 py-1 rounded-full">
                    <svg class="w-3 h-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg> {{ $merchant->address }}
                </span>
                @if($merchant->open_time && $merchant->close_time)
                    <span class="bg-green-50 text-green-700 text-xs px-3 py-1 rounded-full">
                        <svg class="w-3.5 h-3.5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                        {{ date('H:i', strtotime($merchant->open_time)) }} - {{ date('H:i', strtotime($merchant->close_time)) }}
                    </span>
                @endif
                <span class="bg-blue-50 text-blue-700 text-xs px-3 py-1 rounded-full">
                    <svg class="w-3 h-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg> Delivery {{ $merchant->delivery_radius }} km
                </span>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('info'))
        <div class="bg-blue-50 border border-blue-200 text-blue-700 rounded-xl px-4 py-3 mb-4 text-sm">
            {{ session('info') }}
        </div>
    @endif

    {{-- Daftar Produk --}}
    <h2 class="font-semibold text-gray-800 mb-3">Produk Tersedia ({{ $products->count() }})</h2>

    @if($products->isEmpty())
        <div class="flex justify-center mb-2"><svg class="w-14 h-14 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg></div>
            <p class="text-4xl mb-2">??</p>
            <p class="text-gray-500">Tidak ada produk tersedia saat ini.</p>
        </div>
    @else
        <div class="space-y-3" id="product-list">
            @foreach($products as $product)
            @php
                $qtyInCart       = $cartItems[$product->id]['qty'] ?? 0;
                $isSoldOut       = $product->stock <= 0;
                $isTimeBlocked   = !$product->isAvailableNow();
                $timeBlockReason = $product->getUnavailableReason();
                $isUnavailable   = $isSoldOut || $isTimeBlocked;
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex gap-4 p-4">
                    <div class="w-24 h-24 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0 relative">
                        @if($product->photo)
                            <img src="{{ (strpos($product->photo ?? "", "http") === 0) ? $product->photo : asset_url($product->photo) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center"><svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                        @endif
                        @if($isSoldOut)
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                <span class="text-white text-xs font-bold">Habis</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-800">{{ $product->name }}</h3>
                        @if($product->description)
                            <p class="text-xs text-gray-400 mt-0.5 line-clamp-2">{{ $product->description }}</p>
                        @endif
                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                            @if($product->avail_time)
                                @php
                                    $cleaned = str_replace([' WIB','WIB'], '', $product->avail_time);
                                    $parts   = array_map('trim', explode('-', $cleaned));
                                    $now     = \Carbon\Carbon::now('Asia/Jakarta');
                                    $isActive = true;
                                    if (count($parts) === 2) {
                                        $from = \Carbon\Carbon::createFromFormat('H:i', str_replace('.',':', $parts[0]), 'Asia/Jakarta');
                                        $to   = \Carbon\Carbon::createFromFormat('H:i', str_replace('.',':', $parts[1]), 'Asia/Jakarta');
                                        $isActive = $now->between($from, $to);
                                    }
                                @endphp
                                <span class="text-xs px-2 py-0.5 rounded-full
                                    {{ $isActive ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                    <svg class="w-3 h-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                    {{ $product->avail_time }}
                                </span>
                            @endif
                            @if($product->pickup_deadline)
                                @php
                                    $deadline = \Carbon\Carbon::createFromFormat('H:i:s', $product->pickup_deadline, 'Asia/Jakarta');
                                    $isPast   = \Carbon\Carbon::now('Asia/Jakarta')->gt($deadline);
                                @endphp
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                                    {{ $isPast ? 'bg-red-100 text-red-600' : 'bg-orange-100 text-orange-600' }}">
                                    <svg class="w-3 h-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                                    {{ $isPast ? 'Lewat batas' : 'Ambil sebelum ' . $deadline->format('H:i') . ' WIB' }}
                                </span>
                            @endif
                            @if($isTimeBlocked && $timeBlockReason)
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-600 w-full mt-0.5">
                                    <svg class="w-3 h-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    {{ $timeBlockReason }}
                                </span>
                            @endif
                            <span class="text-xs {{ $product->stock > 0 ? 'text-green-600' : 'text-red-500' }}">
                                <svg class="w-3 h-3 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                                {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Habis' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between mt-2">
                            <div>
                                <p class="text-green-600 font-bold text-lg">
                                    Rp {{ number_format($product->disc_price, 0, ',', '.') }}
                                </p>
                                @if($product->ori_price && $product->ori_price > $product->disc_price)
                                    <p class="text-xs text-gray-400 line-through">
                                        Rp {{ number_format($product->ori_price, 0, ',', '.') }}
                                    </p>
                                @endif
                            </div>

                            {{-- QTY CONTROL (seperti ShopeeFood) --}}
                            @if(!$isUnavailable)
                                <div class="flex items-center gap-2" id="qty-control-{{ $product->id }}">
                                    @if($qtyInCart > 0)
                                        {{-- Sudah ada di cart ? tampilkan - qty + --}}
                                        <div class="flex items-center gap-2">
                                            <form method="POST" action="{{ $qtyInCart > 1 ? route('consumer.cart.update') : route('consumer.cart.remove') }}">
                                                @csrf
                                                @method($qtyInCart > 1 ? 'PATCH' : 'DELETE')
                                                <input type="hidden" name="merchant_id" value="{{ $mid }}">
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                @if($qtyInCart > 1)
                                                    <input type="hidden" name="quantity" value="{{ $qtyInCart - 1 }}">
                                                @endif
                                                <button type="submit"
                                                    class="w-8 h-8 rounded-full bg-green-100 text-green-700 font-bold hover:bg-green-200 flex items-center justify-center text-lg">
                                                    -
                                                </button>
                                            </form>
                                            <span class="w-6 text-center font-bold text-gray-800 text-sm">{{ $qtyInCart }}</span>
                                            <button type="button"
                                                onclick="addToCart({{ $product->id }}, this)"
                                                class="w-8 h-8 rounded-full bg-green-600 text-white font-bold hover:bg-green-700 flex items-center justify-center text-xl">
                                                +
                                            </button>
                                        </div>
                                    @else
                                        {{-- Belum ada di cart ? tombol + saja --}}
                                        <form method="POST" action="{{ route('consumer.cart.add') }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit"
                                                class="w-8 h-8 rounded-full bg-green-600 text-white font-bold hover:bg-green-700 flex items-center justify-center text-xl">
                                                +
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @else
                                <span class="bg-gray-100 text-gray-400 px-3 py-2 rounded-xl text-xs text-center">
                                    {{ $isSoldOut ? 'Habis' : 'Tdk Tersedia' }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    {{-- Ulasan --}}
    @if($reviews->count() > 0)
    <div class="mt-6">
        <h2 class="font-semibold text-gray-800 mb-3"><svg class="w-4 h-4 fill-yellow-400 inline" viewBox="0 0 24 24"><path d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/></svg> Ulasan ({{ $reviews->count() }})</h2>
        <div class="space-y-3">
            @foreach($reviews as $review)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                <div class="flex items-center justify-between mb-2">
                    <p class="font-medium text-gray-800 text-sm">{{ $review->consumer->name }}</p>
                    <div class="flex items-center gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        @endfor
                    </div>
                </div>
                @if($review->comment)
                    <p class="text-sm text-gray-500">{{ $review->comment }}</p>
                @endif
                <p class="text-xs text-gray-300 mt-1">{{ $review->created_at->format('d M Y') }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

{{-- ----------------------------------------------------------- --}}
{{-- STICKY CART BAR � Seperti ShopeeFood                       --}}
{{-- ----------------------------------------------------------- --}}
@if($cartQty > 0)
<div id="sticky-cart-bar"
     class="fixed bottom-0 left-0 right-0 z-50 flex justify-center pointer-events-none"
     style="padding-bottom: calc(env(safe-area-inset-bottom) + 64px);">
    <div class="w-full max-w-2xl px-4 pb-4 pointer-events-auto">
        <a href="{{ route('consumer.checkout.index', ['merchant_id' => $mid]) }}"
           class="flex items-center justify-between bg-green-600 hover:bg-green-700 text-white px-5 py-4 rounded-2xl shadow-2xl transition w-full"
           id="sticky-cart-link">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <span class="material-symbols-outlined text-[24px]">shopping_cart</span>
                    <span class="absolute -top-1 -right-1 bg-white text-green-700 font-bold text-[10px] w-5 h-5 rounded-full flex items-center justify-center border border-green-200"
                          id="sticky-qty">{{ $cartQty }}</span>
                </div>
                <span class="font-semibold text-sm">Lihat Keranjang</span>
            </div>
            <span class="font-bold text-sm" id="sticky-total">
                Rp {{ number_format($cartTotal, 0, ',', '.') }}
            </span>
        </a>
    </div>
</div>
@else
{{-- Bar tersembunyi, muncul via JS saat tambah produk --}}
<div id="sticky-cart-bar"
     class="fixed bottom-0 left-0 right-0 z-50 flex justify-center pointer-events-none hidden"
     style="padding-bottom: env(safe-area-inset-bottom);">
    <div class="w-full max-w-2xl px-4 pb-4 pointer-events-auto">
        <a href="{{ route('consumer.checkout.index', ['merchant_id' => $mid]) }}"
           class="flex items-center justify-between bg-green-600 hover:bg-green-700 text-white px-5 py-4 rounded-2xl shadow-2xl transition w-full"
           id="sticky-cart-link">
            <div class="flex items-center gap-3">
                <span class="bg-white text-green-700 font-bold text-sm w-7 h-7 rounded-full flex items-center justify-center" id="sticky-qty">0</span>
                <span class="font-semibold text-sm">Lihat Keranjang</span>
            </div>
            <span class="font-bold text-sm" id="sticky-total">Rp 0</span>
        </a>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
// -- AJAX Add to Cart ------------------------------------------
function addToCart(productId, btn) {
    btn.disabled = true;

    fetch('{{ route("consumer.cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: JSON.stringify({ product_id: productId, quantity: 1 })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
        localCart[productId] = (localCart[productId] || 0) + 1;
        var newQty = localCart[productId];

        var qtyNum = document.getElementById('qty-num-' + productId);
        if (qtyNum) {
            // Sudah ada kontrol qty � update angka langsung
            qtyNum.textContent = newQty;
            btn.disabled = false;
        } else {
            // Pertama kali tambah � rebuild kontrol qty
            updateQtyControl(productId, newQty);
            // btn lama (tombol + awal) sudah diganti, tidak perlu re-enable
        }

        updateStickyBar();
        if (window.updateCartBadge) window.updateCartBadge(data.total_items);
        showToast(data.message, 'success');
    } else {
        showToast(data.error || 'Gagal menambah produk.', 'error');
        btn.disabled = false;
    }
    })
    .catch(function() {
        showToast('Gagal menambah produk.', 'error');
        btn.disabled = false;
        btn.textContent = '+';
    });
}

// -- Update tampilan kontrol qty per produk --------------------
function updateQtyControl(productId, qty) {
    var wrapper = document.getElementById('qty-control-' + productId);
    if (!wrapper) return;

    wrapper.innerHTML =
        '<div class="flex items-center gap-2">'
        + '<button type="button" '
        + 'onclick="decreaseCart(' + productId + ', this)" '
        + 'class="w-8 h-8 rounded-full bg-green-100 text-green-700 font-bold hover:bg-green-200 flex items-center justify-center text-lg">\u2212</button>'
        + '<span class="w-6 text-center font-bold text-gray-800 text-sm" id="qty-num-' + productId + '">' + qty + '</span>'
        + '<button type="button" '
        + 'onclick="addToCart(' + productId + ', this)" '
        + 'class="w-8 h-8 rounded-full bg-green-600 text-white font-bold hover:bg-green-700 flex items-center justify-center text-lg">+</button>'
        + '</div>';
}

// -- Kurangi qty via AJAX --------------------------------------
function decreaseCart(productId, btn) {
    btn.disabled = true;
    var currentQty = localCart[productId] || 0;
    var newQty = currentQty - 1;

    var url    = newQty > 0 ? '{{ route("consumer.cart.update") }}' : '{{ route("consumer.cart.remove") }}';
    var method = 'POST';
    var body   = newQty > 0
        ? { _method: 'PATCH', product_id: productId, merchant_id: {{ $mid }}, quantity: newQty }
        : { _method: 'DELETE', product_id: productId, merchant_id: {{ $mid }} };
        
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: JSON.stringify(body)
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            if (newQty > 0) {
                localCart[productId] = newQty;
            } else {
                delete localCart[productId];
            }

            updateStickyBar();

            if (window.updateCartBadge) {
                window.updateCartBadge(data.total_items);
            }

            if (newQty > 0) {
                updateQtyControl(productId, newQty);
            } else {
                var wrapper = document.getElementById('qty-control-' + productId);
                if (wrapper) {
                    wrapper.innerHTML =
                        '<button type="button" onclick="addToCart(' + productId + ', this)" '
                        + 'class="w-8 h-8 rounded-full bg-green-600 text-white font-bold hover:bg-green-700 flex items-center justify-center text-xl">+</button>';
                }
            }
        } else {
            showToast(data.error || 'Gagal memperbarui keranjang.', 'error');
            btn.disabled = false;
        }
    })
    .catch(function() {
        showToast('Gagal memperbarui keranjang.', 'error');
        btn.disabled = false;
    });
}
// Data produk untuk hitung total di sticky bar
const productPrices = {
    @foreach($products as $p)
    {{ $p->id }}: {{ $p->disc_price }},
    @endforeach
};

// State cart lokal (dari session)
let localCart = {
    @foreach($cartItems as $pid => $item)
    {{ $pid }}: {{ $item['qty'] }},
    @endforeach
};

function formatRupiah(num) {
    return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function updateStickyBar() {
    let totalQty   = 0;
    let totalPrice = 0;
    for (const [pid, qty] of Object.entries(localCart)) {
        totalQty   += qty;
        totalPrice += (productPrices[pid] || 0) * qty;
    }

    const bar      = document.getElementById('sticky-cart-bar');
    const qtyEl    = document.getElementById('sticky-qty');
    const totalEl  = document.getElementById('sticky-total');

    if (totalQty > 0) {
        bar.classList.remove('hidden');
        if (qtyEl)   qtyEl.textContent   = totalQty;
        if (totalEl) totalEl.textContent = formatRupiah(totalPrice);
    } else {
        bar.classList.add('hidden');
    }
}
</script>
@endpush

