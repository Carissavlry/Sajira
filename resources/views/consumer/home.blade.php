@extends('layouts.app')
@push('styles')
<style>
    main { overflow-x: hidden; max-width: 100%; }
</style>
@endpush
@section('title', 'Beranda')

@php
$merchantsData = isset($merchants) ? $merchants->map(function($m) {
    return [
        'id'           => $m->id,
        'name'         => $m->store_name,
        'address'      => $m->address,
        'lat'          => $m->latitude,
        'lng'          => $m->longitude,
        'distance'     => $m->distance ?? null,
        'photo'        => $m->photo ? (strpos($m->photo, 'http') === 0 ? $m->photo : asset_url($m->photo)) : null,
        'products'     => $m->products_count ?? 0,
        'open_time'    => $m->open_time,
        'close_time'   => $m->close_time,
        'url'          => route('consumer.merchants.show', $m),
        'maps_url'     => $m->maps_url ?? null,
        'rating'       => $m->rating ?? 0,
        'review_count' => $m->review_count ?? 0,
    ];
})->values()->toArray() : [];
@endphp
@section('content')
@php
    $addresses = auth()->user()->addresses()->orderBy('is_default','desc')->get();
    $active    = $addresses->firstWhere('is_default', true) ?? $addresses->first();
    $curRadius = (int) request('radius', 5);
@endphp

<div class="max-w-2xl mx-auto px-4 py-6 overflow-x-hidden">

    {{-- Greeting --}}
    <div>
        <p class="text-sm text-gray-500">Halo, {{ auth()->user()->name }}</p>
        <h1 class="text-3xl font-bold text-gray-900 mt-1">Cari Makanan Sajira</h1>
        <p class="text-sm text-gray-600 mt-2">
            Temukan merchant terdekat dari alamat aktifmu dan lihat lokasinya langsung di peta.
        </p>
    </div>

    {{-- Alamat Aktif --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-12 h-12 rounded-2xl bg-green-100 text-green-700 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                    </svg>
                </div>
                <div>
                    @if($active)
                        <p class="text-sm text-gray-500">Alamat Aktif</p>
                        <p class="font-semibold text-gray-900 mt-1" id="active-address-label">{{ $active->label }}</p>
                        <p class="text-sm text-gray-600 mt-1 leading-relaxed" id="active-address-text">{{ Str::limit($active->full_address, 90) }}</p>
                    @else
                        <p class="text-sm text-gray-500">Alamat Aktif</p>
                        <p class="font-semibold text-red-600 mt-1" id="active-address-label">Belum ada alamat</p>
                        <p class="text-sm text-gray-600 mt-1" id="active-address-text">
                            Tambahkan alamat terlebih dahulu agar pencarian merchant bisa digunakan.
                        </p>
                    @endif
                </div>
            </div>
            <button type="button" onclick="toggleAddressPicker()"
                class="shrink-0 px-4 py-2 rounded-xl border border-green-200 text-green-700 text-sm font-medium hover:bg-green-50 transition">
                Ganti
            </button>
        </div>

        <div id="address-picker" class="hidden mt-4 space-y-3">
            @forelse($addresses as $addr)
                <button type="button"
                    onclick="selectAddress({{ $addr->id }}, '{{ addslashes($addr->label) }}', '{{ addslashes(Str::limit($addr->full_address, 90)) }}', {{ $addr->latitude }}, {{ $addr->longitude }})"
                    class="w-full text-left border {{ $addr->is_default ? 'border-green-300 bg-green-50' : 'border-gray-200 bg-gray-50 hover:bg-gray-100' }} rounded-2xl p-4 transition">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $addr->label }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $addr->full_address }}</p>
                        </div>
                        @if($addr->is_default)
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-green-100 text-green-700">Utama</span>
                        @endif
                    </div>
                </button>
            @empty
                <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-4 text-sm text-gray-600">
                    Kamu belum punya alamat tersimpan.
                </div>
            @endforelse
            <a href="{{ route('consumer.addresses.index') }}"
               class="inline-flex items-center justify-center w-full px-4 py-3 rounded-2xl bg-green-600 text-white font-medium hover:bg-green-700 transition">
                Tambah Alamat Baru
            </a>
        </div>
    </div>

    {{-- Hidden Form --}}
    <form method="GET" action="{{ route('consumer.search') }}" id="search-form">
        <input type="hidden" name="latitude" id="search-lat"
               value="{{ request('latitude') ?? ($addresses->firstWhere('is_default', true)?->latitude ?? $addresses->first()?->latitude) }}">
        <input type="hidden" name="longitude" id="search-lng"
               value="{{ request('longitude') ?? ($addresses->firstWhere('is_default', true)?->longitude ?? $addresses->first()?->longitude) }}">
        <input type="hidden" name="radius" id="search-radius" value="{{ $curRadius }}">
    </form>

    {{-- Cari Merchant + Radius Slider --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Temukan Merchant Terdekat</h2>
        <p class="text-sm text-gray-600 mt-1">
            Gunakan alamat aktif untuk mencari merchant Sajira di sekitarmu.
        </p>

        {{-- Instruksi --}}
        <div class="mt-3 bg-green-50 border border-green-100 rounded-xl px-4 py-3 flex items-start gap-3">
            <div class="flex-shrink-0 w-5 h-5 rounded-full bg-green-600 flex items-center justify-center mt-0.5">
                <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                </svg>
            </div>
            <div class="text-xs text-green-800 leading-relaxed">
                <span class="font-bold">Cara pakai:</span> Geser slider radius → klik
                <span class="font-bold">Cari Merchant Terdekat</span> → hasil muncul di bawah.
                Radius yang kamu pilih juga berlaku di halaman <span class="font-bold">Browse</span>.
            </div>
        </div>

        {{-- Radius Slider --}}
        <div class="mt-4">
            <div class="flex items-center justify-between mb-3">
                <label class="text-sm font-medium text-gray-700">Radius Pencarian</label>
                <span class="text-sm font-bold text-green-700 bg-green-100 px-3 py-1 rounded-full" id="radius-label">
                    {{ $curRadius }} km
                </span>
            </div>
            <input type="range" id="radius-slider" min="1" max="10" step="1"
                   value="{{ $curRadius }}" oninput="updateRadius(this.value)" class="w-full">
            <div class="flex justify-between text-xs text-gray-400 mt-2">
                <span>1 km</span>
                <span>5 km</span>
                <span>10 km</span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 mt-4">
            <button type="button" onclick="toggleMap()" id="btn-toggle-map"
                class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl border border-gray-300 bg-white text-gray-700 font-semibold text-sm hover:bg-gray-50 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                </svg>
                <span id="map-btn-text">Tampilkan Peta</span>
            </button>
            <a href="{{ route('consumer.merchants.allmap') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl border border-gray-300 bg-white text-gray-700 font-semibold text-sm hover:bg-gray-50 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253" />
                </svg>
                <span>Lihat Semua Merchant</span>
            </a>
        </div>
        <div class="mt-3">
            <button type="button" onclick="doSearch()"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-green-600 hover:bg-green-700 text-white font-semibold text-sm transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                <span>Cari Merchant Terdekat</span>
            </button>
        </div>
    </div>

    {{-- Peta --}}
    <div id="map-container" class="hidden">
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Peta Merchant</h2>
                    <p class="text-sm text-gray-500 mt-1">Lihat lokasi merchant dan posisimu secara langsung.</p>
                </div>
                <button type="button" onclick="centerToMyLocation()"
                    class="px-4 py-2 rounded-xl border border-green-200 text-green-700 text-sm font-medium hover:bg-green-50 transition">
                    Lokasi Saya
                </button>
            </div>
            <div id="main-map" class="w-full" style="height: 380px;"></div>
            <div id="map-info-panel" class="hidden px-5 py-4 border-t border-gray-100 bg-gray-50">
                <div id="map-info-content"></div>
            </div>
        </div>
    </div>

    {{-- Hasil Pencarian --}}
    @isset($merchants)
        @if($merchants->isEmpty())
            <div class="rounded-3xl bg-gradient-to-br from-green-500 to-emerald-600 text-white p-8 shadow-sm">
                <p class="text-sm font-medium text-white/80">Hasil Pencarian</p>
                <h2 class="text-2xl font-bold mt-2">Belum ada merchant dalam radius {{ $curRadius }} km</h2>
                <p class="text-sm text-white/85 mt-3">
                    Coba geser slider radius lebih jauh atau ganti alamat aktif.
                </p>
            </div>
        @else
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Merchant Terdekat</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Dalam radius {{ $curRadius }} km dari alamat aktif</p>
                    </div>
                    <span class="text-sm text-green-700 font-medium bg-green-100 px-3 py-1 rounded-full">
                        {{ $merchants->count() }} ditemukan
                    </span>
                </div>

                @foreach($merchants as $merchant)
                    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden bg-gray-100 flex items-center justify-center flex-shrink-0">
                                @if($merchant->photo)
                                <img src="{{ (strpos($merchant->photo, "http") === 0) ? $merchant->photo : asset_url($merchant->photo) }}"         alt="{{ $merchant->store_name }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                                    <div>
                                        <h3 class="font-semibold text-gray-900 text-lg">{{ $merchant->store_name }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">{{ $merchant->address }}</p>
                                    </div>
                                    <span class="text-sm font-semibold px-3 py-1 rounded-full bg-green-100 text-green-700 whitespace-nowrap">
                                        {{ $merchant->distance }} km
                                    </span>
                                </div>
                                <div class="flex flex-wrap gap-2 mt-3 text-xs">
                                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700">
                                        {{ $merchant->products_count }} produk
                                    </span>
                                    @if($merchant->open_time)
                                        <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700">
                                            {{ date('H:i', strtotime($merchant->open_time)) }} - {{ date('H:i', strtotime($merchant->close_time)) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex flex-wrap gap-2 mt-4">
                                    <a href="{{ route('consumer.merchants.show', $merchant) }}"
                                       class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-green-600 text-white text-sm font-medium hover:bg-green-700 transition">
                                        Lihat Toko
                                    </a>
                                    <button type="button"
                                        onclick="focusMerchant({{ $merchant->latitude }}, {{ $merchant->longitude }}, '{{ addslashes($merchant->store_name) }}', '{{ addslashes($merchant->address) }}', '{{ $merchant->distance }}', '{{ addslashes($merchant->photo ? (strpos($merchant->photo, 'http') === 0 ? $merchant->photo : asset_url($merchant->photo)) : '') }}', '{{ route('consumer.merchants.show', $merchant) }}', {{ $merchant->products_count ?? 0 }}, '{{ $merchant->open_time }}', '{{ $merchant->close_time }}')"
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-gray-200 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                                        Fokus ke Peta
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endisset

    {{-- State awal (belum search) --}}
    @unless(isset($merchants))
        @if($addresses->isEmpty())
            <div class="rounded-3xl bg-gradient-to-br from-green-500 to-emerald-600 text-white p-8 shadow-sm text-center">
                <h2 class="text-2xl font-bold">Tambahkan alamat dulu</h2>
                <p class="text-sm text-white/90 mt-3">
                    Sistem butuh satu alamat aktif untuk menghitung merchant terdekat dari lokasimu.
                </p>
                <a href="{{ route('consumer.addresses.index') }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-green-700 font-semibold mt-5 hover:bg-green-50 transition">
                    Tambah Alamat
                </a>
            </div>
        @else
            <div class="rounded-3xl bg-gradient-to-br from-green-500 to-emerald-600 text-white p-8 shadow-sm text-center">
                <h2 class="text-2xl font-bold">Siap mencari merchant</h2>
                <p class="text-sm text-white/90 mt-3">
                    Geser slider radius lalu tekan tombol cari untuk menemukan merchant Sajira terdekat.
                </p>
                <button type="button" onclick="doSearch()"
                    class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-green-700 font-semibold mt-5 hover:bg-green-50 transition">
                    Mulai Pencarian
                </button>
            </div>
        @endif
    @endunless

</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const merchants    = @json($merchantsData);
const defaultLat   = {{ $addresses->firstWhere('is_default', true)?->latitude ?? $addresses->first()?->latitude ?? -7.5360 }};
const defaultLng   = {{ $addresses->firstWhere('is_default', true)?->longitude ?? $addresses->first()?->longitude ?? 112.2384 }};

let map             = null;
let mapInitialized  = false;
let merchantMarkers = [];

// Ã¢â€â‚¬Ã¢â€â‚¬ Radius Slider Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬
function updateRadius(val) {
    document.getElementById('radius-label').textContent = val + ' km';
    document.getElementById('search-radius').value = val;
    const slider = document.getElementById('radius-slider');
    const min    = parseInt(slider.min);
    const max    = parseInt(slider.max);
    const pct    = ((val - min) / (max - min)) * 100;
    slider.style.background =
        `linear-gradient(to right, #16a34a 0%, #16a34a ${pct}%, #e5e7eb ${pct}%, #e5e7eb 100%)`;
    showToast('Radius diubah ke ' + val + ' km', 'info');
}

// Ã¢â€â‚¬Ã¢â€â‚¬ Search Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬
function doSearch() {
    const lat = document.getElementById('search-lat').value;
    const lng = document.getElementById('search-lng').value;

    if (!lat || !lng) {
        showToast('Tambahkan alamat terlebih dahulu!', 'warning');
        setTimeout(function() {
            window.location.href = '{{ route("consumer.addresses.index") }}';
        }, 1500);
        return;
    }

    const radius = document.getElementById('search-radius').value;
    showToast('Mencari merchant dalam radius ' + radius + ' km...', 'info');
    setTimeout(function() {
        document.getElementById('search-form').submit();
    }, 600);
}

// Ã¢â€â‚¬Ã¢â€â‚¬ Address Picker Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬
function toggleAddressPicker() {
    const picker = document.getElementById('address-picker');
    const isHidden = picker.classList.contains('hidden');
    picker.classList.toggle('hidden');
    if (isHidden) {
        showToast('Pilih alamat aktif', 'info');
    }
}

function selectAddress(id, label, text, lat, lng) {
    document.getElementById('active-address-label').textContent = label;
    document.getElementById('active-address-text').textContent  = text;
    document.getElementById('search-lat').value = lat;
    document.getElementById('search-lng').value = lng;
    document.getElementById('address-picker').classList.add('hidden');
    showToast('Alamat aktif diganti ke: ' + label, 'success');
}

// Ã¢â€â‚¬Ã¢â€â‚¬ Map Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬
function initMap() {
    if (mapInitialized) return;
    mapInitialized = true;

    map = L.map('main-map').setView([-7.5360, 112.2384], 9);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: 'Ã‚Â© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19
    }).addTo(map);

    if (defaultLat && defaultLng) {
        const userIcon = L.divIcon({
            html: '<div style="background:#16a34a;width:18px;height:18px;border-radius:50%;border:3px solid white;box-shadow:0 2px 8px rgba(0,0,0,0.4)"></div>',
            className: '', iconAnchor: [9, 9]
        });
        L.marker([defaultLat, defaultLng], { icon: userIcon })
            .addTo(map)
            .bindPopup('<b style="color:#16a34a;font-size:13px">Lokasi Anda</b>');
    }

    if (merchants.length > 0) {
        addMerchantMarkers();
        var bounds = merchants
            .filter(function(m) { return m.lat && m.lng; })
            .map(function(m) { return [m.lat, m.lng]; });
        if (defaultLat) bounds.push([defaultLat, defaultLng]);
        if (bounds.length > 0) map.fitBounds(bounds, { padding: [40, 40] });
    } else if (defaultLat) {
        map.setView([defaultLat, defaultLng], 13);
    }
}

function addMerchantMarkers() {
    merchantMarkers.forEach(function(m) { map.removeLayer(m); });
    merchantMarkers = [];
    merchants.forEach(function(m) {
        if (!m.lat || !m.lng) return;

        const redIcon = L.divIcon({
            html: '<div style="background:#ef4444;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid white;box-shadow:0 3px 10px rgba(0,0,0,0.3)"></div>',
            className: '', iconAnchor: [15, 30]
        });

        const marker = L.marker([m.lat, m.lng], { icon: redIcon }).addTo(map);

        // Ã¢â€â‚¬Ã¢â€â‚¬ Hover popup mirip Google Maps Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬
        const stars = generateStars(m.rating);
        const popupHtml =
        '<div style="min-width:220px;font-family:sans-serif">'
        +(m.photo ? '<img src="'+m.photo+'" style="width:100%;height:110px;object-fit:cover;border-radius:8px 8px 0 0;margin-bottom:8px;display:block">' : '')
        +'<div style="padding:0 4px">'
        +'<div style="font-weight:700;font-size:14px;color:#111827;margin-bottom:4px">'+(m.name||'')+'</div>'
            +(m.rating > 0
                ? '<div style="display:flex;align-items:center;gap:5px;margin-bottom:4px">'
                  +'<span style="font-weight:700;font-size:13px;color:#111827">'+m.rating+'</span>'
                  +'<span style="color:#f59e0b;font-size:13px">'+stars+'</span>'
                  +'<span style="font-size:11px;color:#6b7280">('+m.review_count+' ulasan)</span>'
                  +'</div>'
                : '')
            +'<div style="font-size:11px;color:#6b7280;margin-bottom:6px">'+(m.address||'')+'</div>'
            +(m.open_time ? '<div style="font-size:11px;color:#16a34a;font-weight:600">Buka: '+m.open_time+' - '+m.close_time+'</div>' : '')
            +'</div></div>';

        marker.bindPopup(popupHtml, {
            maxWidth: 260,
            className: 'sajira-popup'
        });

        // Hover Ã¢â€ â€™ buka popup
        marker.on('mouseover', function() { this.openPopup(); });
        marker.on('mouseout',  function() { this.closePopup(); });

        // Klik Ã¢â€ â€™ buka Google Maps
        marker.on('click', function() {
            const url = m.maps_url || ('https://www.google.com/maps/search/?api=1&query='+m.lat+','+m.lng);
            window.open(url, '_blank');
            showPanel(m);
        });

        merchantMarkers.push(marker);
    });
}

function generateStars(rating) {
    let stars = '';
    const full = Math.floor(rating);
    for (let i = 0; i < 5; i++) {
        stars += i < full ? '★' : '☆';
    }
    return stars;
}

function showPanel(m) {
    const panel   = document.getElementById('map-info-panel');
    const content = document.getElementById('map-info-content');
    const photo   = m.photo
        ? '<img src="'+m.photo+'" style="width:100%;height:100%;object-fit:cover">'
        : '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center"><svg style="width:28px;height:28px;color:#9ca3af" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/></svg></div>';

    const stars = generateStars(m.rating);
    const ratingHtml = m.rating > 0
        ? '<div style="display:flex;align-items:center;gap:5px;margin-bottom:8px">'
          +'<span style="font-weight:700;font-size:13px;color:#111827">'+m.rating+'</span>'
          +'<span style="color:#f59e0b;font-size:14px">'+stars+'</span>'
          +'<span style="font-size:11px;color:#6b7280">('+m.review_count+' ulasan)</span>'
          +'</div>'
        : '';

    const mapsBtn = m.maps_url
        ? '<a href="'+m.maps_url+'" target="_blank" style="background:#1d4ed8;color:white;font-size:12px;padding:8px 14px;border-radius:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:5px"><svg style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>Google Maps</a>'
        : '';
    const link = (m.url && m.url !== '#')
        ? '<a href="'+m.url+'" style="background:#16a34a;color:white;font-size:12px;padding:8px 14px;border-radius:12px;font-weight:700;text-decoration:none;display:inline-block">Lihat Toko</a>'
        : '';

    content.innerHTML =
        '<div style="display:flex;gap:14px;align-items:flex-start">'
        +'<div style="width:64px;height:64px;border-radius:16px;overflow:hidden;background:#f3f4f6;border:1px solid #e5e7eb;flex-shrink:0">'+photo+'</div>'
        +'<div style="flex:1;min-width:0">'
        +'<p style="font-weight:700;color:#111827;margin:0 0 4px;font-size:16px">'+(m.name||'')+'</p>'
        +'<p style="font-size:12px;color:#6b7280;margin:0 0 6px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">'+(m.address||'')+'</p>'
        + ratingHtml
        +'<div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px">'
        +(m.distance ? '<span style="font-size:12px;background:#dcfce7;color:#15803d;padding:4px 10px;border-radius:999px;font-weight:700">'+m.distance+' km</span>' : '')
        +(m.products ? '<span style="font-size:12px;background:#f3f4f6;color:#374151;padding:4px 10px;border-radius:999px">'+m.products+' produk</span>' : '')
        +(m.open_time ? '<span style="font-size:12px;background:#f3f4f6;color:#374151;padding:4px 10px;border-radius:999px">'+m.open_time+' - '+m.close_time+'</span>' : '')
        +'</div>'
        +'<div style="display:flex;gap:8px;flex-wrap:wrap">'+link+mapsBtn+'</div>'
        +'</div></div>';

    panel.classList.remove('hidden');
    map.setView([m.lat, m.lng], 16);
}


function focusMerchant(lat, lng, name, address, distance, photo, url, products, open_time, close_time) {
    const container = document.getElementById('map-container');
    const m = { lat, lng, name, address, distance, url: url||'#', photo: photo||null, products: products||null, open_time: open_time||null, close_time: close_time||null, rating:0, review_count:0, maps_url:null };
    if (container.classList.contains('hidden')) {
        toggleMap();
        setTimeout(function() { map.setView([lat,lng],17); showPanel(m); }, 350);
    } else {
        map.setView([lat,lng],17);
        showPanel(m);
    }
    showToast('Menampilkan lokasi ' + name, 'info');
}

function centerToMyLocation() {
    if (defaultLat && defaultLng) {
        map.setView([defaultLat, defaultLng], 15);
        showToast('Peta dipusatkan ke lokasi Anda', 'success');
    } else if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(pos) {
            map.setView([pos.coords.latitude, pos.coords.longitude], 15);
            showToast('Lokasi terdeteksi', 'success');
        });
    }
}

function toggleMap() {
    const container = document.getElementById('map-container');
    const btnText   = document.getElementById('map-btn-text');
    if (container.classList.contains('hidden')) {
        container.classList.remove('hidden');
        btnText.textContent = 'Sembunyikan Peta';
        setTimeout(function() { initMap(); map.invalidateSize(); }, 100);
        showToast('Peta ditampilkan', 'info');
    } else {
        container.classList.add('hidden');
        btnText.textContent = 'Tampilkan Peta';
        document.getElementById('map-info-panel').classList.add('hidden');
        showToast('Peta disembunyikan', 'info');
    }
}

// Init slider warna saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('radius-slider');
    if (slider) {
        const min = parseInt(slider.min);
        const max = parseInt(slider.max);
        const val = parseInt(slider.value);
        const pct = ((val - min) / (max - min)) * 100;
        slider.style.background =
            `linear-gradient(to right, #16a34a 0%, #16a34a ${pct}%, #e5e7eb ${pct}%, #e5e7eb 100%)`;
    }
});

</script>

<style>
.sajira-popup .leaflet-popup-content-wrapper {
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    padding: 4px;
}
.sajira-popup .leaflet-popup-tip {
    background: white;
}
#radius-slider {
    -webkit-appearance: none;
    appearance: none;
    width: 100%;
    height: 6px;
    border-radius: 999px;
    outline: none;
    cursor: pointer;
    border: none;
}
#radius-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #16a34a;
    box-shadow: 0 2px 8px rgba(22,163,74,0.35);
    cursor: pointer;
    transition: box-shadow 0.2s, transform 0.2s;
}
#radius-slider::-webkit-slider-thumb:hover {
    box-shadow: 0 0 0 6px rgba(22,163,74,0.15);
    transform: scale(1.1);
}
#radius-slider::-moz-range-thumb {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #ffffff;
    border: 3px solid #16a34a;
    box-shadow: 0 2px 8px rgba(22,163,74,0.35);
    cursor: pointer;
}
#radius-slider::-moz-range-progress {
    background: #16a34a;
    height: 6px;
    border-radius: 999px;
}
.leaflet-tooltip-custom {
    background: rgba(0,0,0,0.75);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
.leaflet-tooltip-custom::before {
    border-top-color: rgba(0,0,0,0.75);
}
.leaflet-top,
.leaflet-bottom {
    z-index: 400 !important;
}
.leaflet-pane {
    z-index: 300 !important;
}
</style>
@endpush

