@extends('layouts.merchant')
@section('title', 'Kelola Voucher')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-800">🎟️ Kelola Voucher</h1>
            <p class="text-sm text-gray-400 mt-0.5">Buat dan kelola voucher diskon untuk pelangganmu</p>
        </div>
        <a href="{{ route('merchant.vouchers.create') }}"
           class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-green-700 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Buat Voucher
        </a>
    </div>

    @if($vouchers->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
            <p class="text-5xl mb-3">🎟️</p>
            <p class="font-semibold text-gray-700">Belum ada voucher</p>
            <p class="text-sm text-gray-400 mt-1">Buat voucher diskon untuk menarik lebih banyak pelanggan.</p>
            <a href="{{ route('merchant.vouchers.create') }}"
               class="inline-block mt-4 bg-green-600 text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-green-700 transition">
                Buat Voucher Pertama
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($vouchers as $voucher)
            @php
                $isExpired = $voucher->valid_until && now()->gt($voucher->valid_until);
                $isFull    = $voucher->used_count >= $voucher->max_uses;
            @endphp
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-bold text-gray-800 text-base tracking-wide font-mono">{{ $voucher->code }}</span>
                            @if(!$voucher->is_active)
                                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Nonaktif</span>
                            @elseif($isExpired)
                                <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded-full">Expired</span>
                            @elseif($isFull)
                                <span class="text-xs bg-orange-100 text-orange-600 px-2 py-0.5 rounded-full">Kuota Habis</span>
                            @else
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Aktif</span>
                            @endif
                        </div>

                        @if($voucher->description)
                            <p class="text-xs text-gray-500 mt-1">{{ $voucher->description }}</p>
                        @endif

                        <div class="flex flex-wrap gap-3 mt-2">
                            <span class="text-sm font-semibold text-green-600">
                                @if($voucher->type === 'percent')
                                    Diskon {{ $voucher->value }}%
                                    @if($voucher->max_discount)
                                        (maks. Rp {{ number_format($voucher->max_discount, 0, ',', '.') }})
                                    @endif
                                @else
                                    Diskon Rp {{ number_format($voucher->value, 0, ',', '.') }}
                                @endif
                            </span>
                            @if($voucher->min_order > 0)
                                <span class="text-xs text-gray-500">Min. order Rp {{ number_format($voucher->min_order, 0, ',', '.') }}</span>
                            @endif
                            <span class="text-xs text-gray-500">{{ $voucher->used_count }}/{{ $voucher->max_uses }} dipakai</span>
                            @if($voucher->valid_from)
                                <span class="text-xs text-gray-500">Mulai {{ $voucher->valid_from->format('d M Y') }}</span>
                            @endif
                            @if($voucher->valid_until)
                                <span class="text-xs text-gray-500">Berlaku s/d {{ $voucher->valid_until->format('d M Y') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 flex-shrink-0">
                        {{-- Edit --}}
                        <a href="{{ route('merchant.vouchers.edit', $voucher) }}"
                        class="text-xs px-3 py-1.5 rounded-lg border border-blue-200 text-blue-600 hover:bg-blue-50 font-medium transition">
                            Edit
                        </a>
                        {{-- Toggle --}}
                        <form method="POST" action="{{ route('merchant.vouchers.toggle', $voucher) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="text-xs px-3 py-1.5 rounded-lg border font-medium transition
                                       {{ $voucher->is_active ? 'border-gray-200 text-gray-500 hover:bg-gray-50' : 'border-green-200 text-green-600 hover:bg-green-50' }}">
                                {{ $voucher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        {{-- Hapus --}}
                        <form method="POST" action="{{ route('merchant.vouchers.destroy', $voucher) }}"
                              onsubmit="return confirm('Hapus voucher {{ $voucher->code }}?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="text-xs px-3 py-1.5 rounded-lg border border-red-200 text-red-500 hover:bg-red-50 font-medium transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
