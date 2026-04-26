@extends('layouts.app')
@section('title', 'Merchant Favorit')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <div class="w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center">
            <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
            </svg>
        </div>
        <div>
            <h1 class="text-xl font-bold text-gray-800">Merchant Favorit</h1>
            <p class="text-xs text-gray-400">{{ $favorites->count() }} merchant disimpan</p>
        </div>
    </div>

    @if($favorites->isEmpty())
        {{-- Empty State --}}
        <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
            <div class="w-16 h-16 rounded-2xl bg-red-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-300" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/>
                </svg>
            </div>
            <p class="text-lg font-semibold text-gray-700 mb-1">Belum Ada Favorit</p>
            <p class="text-gray-400 text-sm mb-5">Tambahkan merchant favoritmu dari halaman detail merchant.</p>
            <a href="{{ route('consumer.home') }}"
               class="inline-flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition text-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
                Cari Merchant
            </a>
        </div>

    @else
        <div class="space-y-3">
            @foreach($favorites as $fav)
            @php $m = $fav->merchant; @endphp
            @if(!$m) @continue @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex items-center gap-4 p-4">

                {{-- Foto Merchant --}}
                <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                    @if($m->photo)
                        <img src="{{ strpos($m->photo, 'http') === 0 ? $m->photo : asset_url($m->photo) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- Info Merchant --}}
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 truncate">{{ $m->store_name }}</p>
                    <p class="text-xs text-gray-400 truncate mt-0.5">{{ Str::limit($m->address, 50) }}</p>

                    {{-- Rating --}}
                    @php $avg = $m->averageRating(); $total = $m->totalReviews(); @endphp
                    @if($total > 0)
                    <div class="flex items-center gap-1 mt-1">
                        <span class="text-yellow-400 text-xs">
                            @for($i = 1; $i <= 5; $i++){{ $i <= round($avg) ? '★' : '☆' }}@endfor
                        </span>
                        <span class="text-xs text-gray-500">{{ $avg }} ({{ $total }})</span>
                    </div>
                    @endif

                    {{-- Produk aktif --}}
                    <p class="text-xs text-green-600 mt-1 font-medium">
                        {{ $m->products_count ?? 0 }} produk tersedia
                    </p>
                </div>

                {{-- Action --}}
                <div class="flex flex-col items-end gap-2 flex-shrink-0">
                    <a href="{{ route('consumer.merchants.show', $m) }}"
                       class="text-xs bg-green-600 text-white px-3 py-2 rounded-xl font-medium hover:bg-green-700 transition">
                        Lihat
                    </a>
                    <form method="POST" action="{{ route('consumer.favorites.toggle', $m) }}">
                        @csrf
                        <button type="submit"
                            class="text-xs text-red-400 hover:text-red-600 transition px-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
