@extends('layouts.merchant')
@section('title', 'Produk Saya')
@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-lg font-bold text-gray-800">Produk Saya</h2>
        <p class="text-xs text-gray-400 mt-0.5">Kelola produk surplus toko Anda</p>
    </div>
    <a href="{{ route('merchant.products.create') }}"
       class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-green-700 transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Produk
    </a>
</div>

@if($products->isEmpty())
    <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
        <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
            </svg>
        </div>
        <p class="font-semibold text-gray-600 mb-1">Belum ada produk</p>
        <p class="text-sm text-gray-400 mb-5">Tambahkan produk surplus pertama toko Anda!</p>
        <a href="{{ route('merchant.products.create') }}"
           class="inline-flex items-center gap-2 bg-green-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-green-700 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Produk Pertama
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($products as $product)
        @php
            $pickupLabel = match($product->pickup_mtd) {
                'takeaway' => 'Take-away',
                'delivery' => 'Delivery',
                'both'     => 'Keduanya',
                default    => 'Pickup',
            };
        @endphp
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden {{ $product->trashed() ? 'opacity-50' : '' }}">
            {{-- Gambar Produk --}}
            <div class="relative h-44 bg-gray-100">
                @if($product->photo)
                    <img src="{{ asset_url($product->photo) }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
                        </svg>
                    </div>
                @endif

                {{-- Badge Status --}}
                <div class="absolute top-2 right-2">
                    @if($product->trashed())
                        <span class="px-2 py-1 bg-gray-800 text-white text-xs font-semibold rounded-full">Dihapus</span>
                    @elseif(!$product->is_active)
                        <span class="px-2 py-1 bg-red-500 text-white text-xs font-semibold rounded-full">Nonaktif</span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-500 text-white text-xs font-semibold rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-white/80"></span>
                            Aktif
                        </span>
                    @endif
                </div>

                {{-- Badge Metode --}}
                <div class="absolute top-2 left-2">
                    <span class="inline-flex items-center gap-1 bg-black/50 text-white text-xs px-2 py-1 rounded-full font-medium">
                        @if($product->pickup_mtd === 'delivery')
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                            </svg>
                        @elseif($product->pickup_mtd === 'both')
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                            </svg>
                        @else
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                            </svg>
                        @endif
                        {{ $pickupLabel }}
                    </span>
                </div>
            </div>

            {{-- Info Produk --}}
            <div class="p-4">
                <h3 class="font-semibold text-gray-800 truncate text-sm">{{ $product->name }}</h3>

                <div class="flex items-center gap-2 mt-1">
                    <p class="text-green-600 font-bold">
                        Rp {{ number_format($product->disc_price, 0, ',', '.') }}
                    </p>
                    @if($product->ori_price > $product->disc_price)
                        <p class="text-xs text-gray-400 line-through">
                            Rp {{ number_format($product->ori_price, 0, ',', '.') }}
                        </p>
                        @php $diskon = round((($product->ori_price - $product->disc_price) / $product->ori_price) * 100); @endphp
                        <span class="text-[10px] font-bold bg-red-100 text-red-600 px-1.5 py-0.5 rounded">-{{ $diskon }}%</span>
                    @endif
                </div>

                <div class="flex items-center gap-3 mt-2 text-xs text-gray-400">
                    <span class="inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5"/>
                        </svg>
                        Stok: {{ $product->stock }}
                    </span>
                    @if($product->avail_time)
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                            {{ $product->avail_time }}
                        </span>
                    @endif
                </div>

                {{-- Tombol Aksi --}}
                @unless($product->trashed())
                <div class="flex gap-2 mt-3">
                    {{-- Edit --}}
                    <a href="{{ route('merchant.products.edit', $product) }}"
                       class="flex-1 inline-flex items-center justify-center gap-1.5 bg-gray-100 text-gray-600 py-2 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                        </svg>
                        Edit
                    </a>

                    {{-- Toggle Aktif/Nonaktif --}}
                    <form method="POST" action="{{ route('merchant.products.toggle', $product) }}" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-1.5 py-2 rounded-xl text-xs font-semibold transition
                                   {{ $product->is_active
                                       ? 'bg-yellow-50 text-yellow-600 hover:bg-yellow-100'
                                       : 'bg-green-50 text-green-600 hover:bg-green-100' }}">
                            @if($product->is_active)
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25v13.5m-7.5-13.5v13.5"/>
                                </svg>
                                Nonaktifkan
                            @else
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z"/>
                                </svg>
                                Aktifkan
                            @endif
                        </button>
                    </form>

                    {{-- Hapus --}}
                    <form method="POST" action="{{ route('merchant.products.destroy', $product) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center justify-center px-3 py-2 rounded-xl text-xs bg-red-50 text-red-500 hover:bg-red-100 transition"
                            onclick="return confirm('Hapus produk {{ addslashes($product->name) }}?')">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                            </svg>
                        </button>
                    </form>
                </div>
                @endunless
            </div>
        </div>
        @endforeach
    </div>
@endif

@endsection
