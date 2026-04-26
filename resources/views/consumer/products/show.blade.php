@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">

    {{-- Tombol Kembali --}}
    <a href="{{ url()->previous() !== url()->current() && !str_contains(url()->previous(), '/merchant') ? url()->previous() : route('consumer.browse') }}"
        class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-green-600 mb-4 transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
        </svg>
        Kembali
    </a>

    {{-- Foto Produk --}}
    <div class="rounded-2xl overflow-hidden bg-gray-100 mb-4" style="height:220px">
        @if($product->photo)
            <img src="{{ strpos($product->photo, 'http') === 0 ? $product->photo : asset_url($product->photo) }}"
                 class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-300">
                <svg class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif
    </div>

    {{-- Info Produk --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-4">

        {{-- Badge metode --}}
        <div class="flex flex-wrap gap-2 mb-3">
            @if($product->pickup_mtd === 'takeaway')
                <span class="inline-flex items-center gap-1 text-xs bg-green-50 text-green-700 border border-green-200 px-3 py-1 rounded-full font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                    </svg>
                    Take-away
                </span>
            @elseif($product->pickup_mtd === 'delivery')
                <span class="inline-flex items-center gap-1 text-xs bg-orange-50 text-orange-700 border border-orange-200 px-3 py-1 rounded-full font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                    </svg>
                    Delivery
                </span>
            @else
                <span class="inline-flex items-center gap-1 text-xs bg-green-50 text-green-700 border border-green-200 px-3 py-1 rounded-full font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                    </svg>
                    Take-away
                </span>
                <span class="inline-flex items-center gap-1 text-xs bg-orange-50 text-orange-700 border border-orange-200 px-3 py-1 rounded-full font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                    </svg>
                    Delivery
                </span>
            @endif
            @if($product->avail_time)
                @php
                    $cleaned  = str_replace([' WIB','WIB'], '', $product->avail_time);
                    $parts    = array_map('trim', explode('-', $cleaned));
                    $nowWib   = \Carbon\Carbon::now('Asia/Jakarta');
                    $isActive = true;
                    if (count($parts) === 2) {
                        $from     = \Carbon\Carbon::createFromFormat('H:i', str_replace('.',':', $parts[0]), 'Asia/Jakarta');
                        $to       = \Carbon\Carbon::createFromFormat('H:i', str_replace('.',':', $parts[1]), 'Asia/Jakarta');
                        $isActive = $nowWib->between($from, $to);
                    }
                @endphp
                <span class="inline-flex items-center gap-1 text-xs px-3 py-1 rounded-full font-medium
                    {{ $isActive ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-100 text-gray-400' }}">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/>
                    </svg>
                    {{ $product->avail_time }}
                </span>
            @endif
            @if($product->pickup_deadline)
                @php
                    $deadline   = \Carbon\Carbon::createFromFormat('H:i:s', $product->pickup_deadline, 'Asia/Jakarta');
                    $deadlinePast = \Carbon\Carbon::now('Asia/Jakarta')->gt($deadline);
                @endphp
                <span class="inline-flex items-center gap-1 text-xs px-3 py-1 rounded-full font-medium
                    {{ $deadlinePast ? 'bg-red-100 text-red-600' : 'bg-orange-50 text-orange-700 border border-orange-200' }}">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                    </svg>
                    {{ $deadlinePast ? 'Lewat batas pengambilan' : 'Ambil sebelum ' . $deadline->format('H:i') . ' WIB' }}
                </span>
            @endif
        </div>

        <h1 class="text-xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>

        {{-- Harga --}}
        <div class="flex items-baseline gap-2 mb-3">
            <span class="text-2xl font-bold text-green-600">Rp {{ number_format($product->disc_price, 0, ',', '.') }}</span>
            @if($product->ori_price && $product->ori_price > $product->disc_price)
                <span class="text-sm text-gray-400 line-through">Rp {{ number_format($product->ori_price, 0, ',', '.') }}</span>
                <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded-full font-semibold">
                    -{{ round((($product->ori_price - $product->disc_price) / $product->ori_price) * 100) }}%
                </span>
            @endif
        </div>

        {{-- Stok --}}
        @php $stok = $product->stock ?? 0; @endphp
        <div class="flex items-center gap-1.5 mb-3">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
            </svg>
            @if($stok <= 0)
                <span class="text-sm font-semibold text-red-500">Stok Habis</span>
            @elseif($stok <= 5)
                <span class="text-sm font-semibold text-orange-500">Sisa {{ $stok }} stok</span>
            @else
                <span class="text-sm text-gray-500">Stok: <span class="font-semibold text-gray-700">{{ $stok }}</span></span>
            @endif
        </div>

        {{-- Deskripsi --}}
        @if($product->description)
            <p class="text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-3">{{ $product->description }}</p>
        @endif
    </div>

    {{-- Info Merchant --}}
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-4">
        <a href="{{ route('consumer.merchants.show', $product->merchant) }}"
           class="flex items-center gap-3 hover:opacity-80 transition">
            <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center overflow-hidden flex-shrink-0">
                @if($product->merchant->photo)
                    <img src="{{ strpos($product->merchant->photo, 'http') === 0 ? $product->merchant->photo : asset_url($product->merchant->photo) }}" class="w-full h-full object-cover">
                @else
                    <span class="text-green-600 font-bold text-sm">{{ strtoupper(substr($product->merchant->store_name, 0, 1)) }}</span>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-800 text-sm">{{ $product->merchant->store_name }}</p>
                <p class="text-xs text-gray-400 truncate">{{ $product->merchant->address }}</p>
            </div>
            <div class="flex items-center gap-1 text-green-600 text-sm font-medium flex-shrink-0">
                Lihat Toko
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </div>
        </a>
    </div>

    {{-- Tombol Tambah ke Keranjang --}}
    @php
        $isTimeBlocked   = !$product->isAvailableNow();
        $timeBlockReason = $product->getUnavailableReason();
    @endphp
    @if($product->stock > 0 && !$isTimeBlocked)
        <button type="button" id="btn-add-cart"
            onclick="addToCartDetail({{ $product->id }})"
            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3.5 rounded-2xl transition flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
            </svg>
            Tambah ke Keranjang
        </button>
    @elseif($isTimeBlocked)
        <div class="w-full bg-red-50 border border-red-200 text-red-600 font-semibold py-3.5 rounded-2xl flex items-center justify-center gap-2 text-sm">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
            </svg>
            {{ $timeBlockReason }}
        </div>
    @else
        <button disabled class="w-full bg-gray-100 text-gray-400 font-semibold py-3.5 rounded-2xl cursor-not-allowed flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
            </svg>
            Stok Habis
        </button>
    @endif

</div>

@push('scripts')
<script>
function addToCartDetail(productId) {
    var btn = document.getElementById('btn-add-cart');
    var originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Menambahkan...';
    fetch('{{ route("consumer.cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ product_id: productId, quantity: 1 })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            if (typeof window.updateCartBadge === 'function') window.updateCartBadge(data.total_items);
            btn.innerHTML = '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg> Ditambahkan!';
            btn.classList.replace('bg-green-600', 'bg-green-500');
            setTimeout(function() {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
                btn.classList.replace('bg-green-500', 'bg-green-600');
            }, 1500);
        } else {
            showToast(data.error || 'Gagal menambah produk.', 'error');
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        }
    })
    .catch(function() {
        showToast('Gagal menambah produk.', 'error');
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    });
}
</script>
@endpush
@endsection
