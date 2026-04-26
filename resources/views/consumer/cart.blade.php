@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">

    <h1 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <svg class="w-6 h-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
        </svg>
        Keranjang Saya
    </h1>

    @if(empty($cart))
        <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
            <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                </svg>
            </div>
            <p class="text-xl font-medium text-gray-700">Keranjang Masih Kosong</p>
            <p class="text-gray-400 text-sm mt-2">Tambahkan produk dari merchant terdekat</p>
            <a href="{{ route('consumer.home') }}"
               class="inline-block mt-4 bg-green-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-green-700">
                Cari Merchant
            </a>
        </div>
    @else

        <div class="space-y-5">
        @foreach($cart as $mid => $bucket)
            @php
                $merchantTotal = collect($bucket['items'])->sum(fn($i) => $i['product']['disc_price'] * $i['qty']);
                $merchantQty   = collect($bucket['items'])->sum('qty');
            @endphp

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                {{-- Header Merchant --}}
                <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                        </svg>
                        <span class="font-semibold text-gray-800 text-sm">{{ $bucket['merchant']['store_name'] }}</span>
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">{{ $merchantQty }} item</span>
                    </div>
                    <form method="POST" action="{{ route('consumer.cart.clearMerchant') }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="merchant_id" value="{{ $mid }}">
                        <button type="submit"
                            class="text-xs text-red-400 hover:text-red-600 hover:underline"
                            onclick="return confirm('Hapus semua produk dari {{ $bucket['merchant']['store_name'] }}?')">
                            Hapus Semua
                        </button>
                    </form>
                </div>

                {{-- Items --}}
                <div class="divide-y divide-gray-50">
                @foreach($bucket['items'] as $pid => $item)
                <div class="p-4">
                    <div class="flex gap-3 items-center">
                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                            @if($item['product']['photo'])
                            <img src="{{ strpos($item['product']['photo'], 'http') === 0 ? $item['product']['photo'] : asset_url($item['product']['photo']) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                    <svg class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">{{ $item['product']['name'] }}</p>
                            <p class="text-green-600 font-semibold text-sm">
                                Rp {{ number_format($item['product']['disc_price'], 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- Qty Controls --}}
                        <div class="flex items-center gap-2">
                            @if($item['qty'] > 1)
                            <form method="POST" action="{{ route('consumer.cart.update') }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="merchant_id" value="{{ $mid }}">
                                <input type="hidden" name="product_id" value="{{ $pid }}">
                                <input type="hidden" name="quantity" value="{{ $item['qty'] - 1 }}">
                                <button type="submit" class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 font-bold hover:bg-gray-200 flex items-center justify-center">−</button>
                            </form>
                            @else
                            <form method="POST" action="{{ route('consumer.cart.remove') }}">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="merchant_id" value="{{ $mid }}">
                                <input type="hidden" name="product_id" value="{{ $pid }}">
                                <button type="submit" class="w-8 h-8 rounded-full bg-red-50 text-red-500 hover:bg-red-100 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                </button>
                            </form>
                            @endif

                            <span class="w-8 text-center font-semibold text-gray-800">{{ $item['qty'] }}</span>

                            <form method="POST" action="{{ route('consumer.cart.add') }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $pid }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-8 h-8 rounded-full bg-green-100 text-green-600 font-bold hover:bg-green-200 flex items-center justify-center">+</button>
                            </form>
                        </div>
                    </div>

                    <div class="mt-2 pt-2 border-t border-gray-50 flex justify-between text-xs text-gray-400">
                        <span>{{ $item['qty'] }} × Rp {{ number_format($item['product']['disc_price'], 0, ',', '.') }}</span>
                        <span class="font-semibold text-gray-700">Rp {{ number_format($item['product']['disc_price'] * $item['qty'], 0, ',', '.') }}</span>
                    </div>
                </div>
                @endforeach
                </div>

                {{-- Footer per Merchant --}}
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500">Total {{ $bucket['merchant']['store_name'] }}</p>
                        <p class="font-bold text-green-600">Rp {{ number_format($merchantTotal, 0, ',', '.') }}</p>
                    </div>
                    <a href="{{ route('consumer.checkout.index', ['merchant_id' => $mid]) }}"
                       class="bg-green-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-green-700 transition">
                        Checkout →
                    </a>
                </div>

            </div>
        @endforeach
        </div>

        {{-- Total Global --}}
        @php
            $grandTotal = collect($cart)->sum(fn($b) => collect($b['items'])->sum(fn($i) => $i['product']['disc_price'] * $i['qty']));
        @endphp
        <div class="mt-5 bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex justify-between items-center">
                <span class="font-semibold text-gray-700">Total Semua Merchant</span>
                <span class="text-xl font-bold text-green-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>
            <p class="text-xs text-gray-400 mt-1">Checkout dilakukan per merchant</p>
        </div>

    @endif
</div>
@endsection
