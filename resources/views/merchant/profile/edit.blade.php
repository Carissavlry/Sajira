@extends('layouts.merchant')
@section('title', 'Profil Toko')

@section('content')
<div class="max-w-2xl">
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center">
            <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
            </svg>
        </div>
        <div>
            <h2 class="text-lg font-bold text-gray-800">Edit Profil Toko</h2>
            <p class="text-xs text-gray-400">Perbarui informasi toko Anda</p>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
            @foreach($errors->all() as $error)
                <p class="text-sm text-red-600 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                    {{ $error }}
                </p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('merchant.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        {{-- 1. Foto Toko --}}
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-3">Foto Toko</label>
            <div class="flex items-center gap-4">
                <div id="photo-preview" class="w-24 h-24 rounded-2xl overflow-hidden bg-gray-100 flex items-center justify-center border-2 border-dashed border-gray-300 flex-shrink-0">
                    @if($merchant->photo)
                        <img src="{{ strpos($merchant->photo, chr(104).chr(116).chr(116).chr(112)) === 0 ? $merchant->photo : asset_url($merchant->photo) }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/>
                        </svg>
                    @endif
                </div>
                <div>
                    <input type="file" name="photo" id="photo-input" accept="image/*" class="hidden" onchange="previewPhoto(this)">
                    <label for="photo-input"
                        class="cursor-pointer inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z"/>
                        </svg>
                        Ganti Foto
                    </label>
                    <p class="text-xs text-gray-400 mt-1.5">JPG, PNG, WebP &bull; Maks 2MB</p>
                </div>
            </div>
        </div>

        {{-- Divider --}}
        <div class="border-t border-gray-100 my-5"></div>

        {{-- 2. Nama Toko --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Nama Toko <span class="text-red-500">*</span>
            </label>
            <input type="text" name="store_name" value="{{ old('store_name', $merchant->store_name) }}" required
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 @error('store_name') border-red-400 @enderror">
            @error('store_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- 3. Kategori Bisnis --}}
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Kategori Bisnis <span class="text-red-500">*</span>
            </label>
            @php
            $bizCategories = [
                'fnb'         => ['Makanan & Minuman',     'F&B',         false,
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5M9 8.25v-1.5M6 13.121v3.379A2.25 2.25 0 0 0 8.25 18.75h7.5A2.25 2.25 0 0 0 18 16.5v-3.379m-12 0h12"/>'],
                'grocery'     => ['Food Retail / Sembako', 'Grocery',     false,
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>'],
                'fashion'     => ['Fashion / Clothing',    'Fashion',     true,
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/>'],
                'beauty'      => ['Beauty & Personal Care','Beauty',      true,
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z"/>'],
                'home'        => ['Home & Lifestyle',      'Home',        true,
                    '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>'],
                'electronics' => ['Electronics',           'Electronics', true,
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>'],
            ];
            $currentCat = old('business_category', $merchant->business_category ?? 'fnb');
            @endphp
            <div class="grid grid-cols-2 gap-2">
                @foreach($bizCategories as $key => [$desc, $name, $soon, $svgPath])
                    @if($soon)
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-3 opacity-50 cursor-not-allowed relative">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">{!! $svgPath !!}</svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-400">{{ $name }}</p>
                                    <p class="text-xs text-gray-300">{{ $desc }}</p>
                                </div>
                            </div>
                            <span class="absolute top-1.5 right-1.5 bg-orange-400 text-white text-[10px] px-1.5 py-0.5 rounded-full font-semibold">Soon</span>
                        </div>
                    @else
                        <div class="border-2 rounded-xl p-3 cursor-pointer transition {{ $currentCat === $key ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:border-gray-300' }}"
                             id="biz-card-{{ $key }}"
                             onclick="selectBizCategory('{{ $key }}')">
                            <input type="radio" name="business_category" value="{{ $key }}"
                                   class="hidden" {{ $currentCat === $key ? 'checked' : '' }}>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg {{ $currentCat === $key ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center flex-shrink-0" id="biz-icon-{{ $key }}">
                                    <svg class="w-4 h-4 {{ $currentCat === $key ? 'text-green-600' : 'text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">{!! $svgPath !!}</svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-700">{{ $name }}</p>
                                    <p class="text-xs text-gray-400">{{ $desc }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- 4. Deskripsi --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi Toko</label>
            <textarea name="description" rows="3"
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Ceritakan tentang toko Anda...">{{ old('description', $merchant->description) }}</textarea>
        </div>

        <div class="border-t border-gray-100 my-5"></div>

        {{-- 5. Peta + GPS --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Lokasi Toko di Peta <span class="text-red-500">*</span>
            </label>
            <p class="text-xs text-gray-400 mb-2 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                Klik peta atau gunakan GPS — alamat terisi otomatis
            </p>

            <button type="button" onclick="detectGPS()" id="gps-btn"
                class="w-full flex items-center justify-center gap-2 bg-blue-50 text-blue-600 border border-blue-200 py-2.5 rounded-xl text-sm font-semibold mb-3 hover:bg-blue-100 transition">
                <svg class="w-4 h-4" id="gps-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                </svg>
                <span id="gps-label">Deteksi Lokasi Otomatis (GPS)</span>
            </button>

            <div id="edit-map" class="w-full h-64 rounded-xl border border-gray-200 z-0 mb-2"></div>

            <input type="hidden" name="latitude"  id="latitude"  value="{{ old('latitude', $merchant->latitude) }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $merchant->longitude) }}">

            <div class="flex items-center gap-1.5 text-xs text-gray-400 mt-1">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                Koordinat: <span id="coords-text" class="font-mono text-gray-500">{{ $merchant->latitude }}, {{ $merchant->longitude }}</span>
            </div>
        </div>

        {{-- 6. Alamat --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Alamat Toko <span class="text-red-500">*</span>
                <span class="text-xs font-normal text-green-600 ml-1 inline-flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z"/></svg>
                    Otomatis dari peta
                </span>
            </label>
            <textarea name="address" id="address-auto" rows="2" required
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-green-50">{{ old('address', $merchant->address) }}</textarea>
            <p class="text-xs text-gray-400 mt-1">Terisi otomatis dari peta. Bisa diedit jika kurang tepat.</p>
        </div>

        {{-- 7. Detail / Patokan --}}
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                Detail / Patokan Alamat
                <span class="text-xs font-normal text-gray-400">(Opsional)</span>
            </label>
            <input type="text" name="address_detail" value="{{ old('address_detail', $merchant->address_detail) }}"
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Contoh: Pagar hitam, dekat Indomaret, lantai 2...">
            <p class="text-xs text-gray-400 mt-1">Patokan agar mudah ditemukan pembeli.</p>
        </div>

        <div class="border-t border-gray-100 my-5"></div>

        {{-- 8. Jam Operasional --}}
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/>
                </svg>
                Jam Operasional
            </label>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs text-gray-500 block mb-1">Jam Buka</label>
                    <input type="time" name="open_time"
                        value="{{ old('open_time', $merchant->open_time ? \Illuminate\Support\Str::of($merchant->open_time)->substr(0, 5) : '') }}"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="text-xs text-gray-500 block mb-1">Jam Tutup</label>
                    <input type="time" name="close_time"
                        value="{{ old('close_time', $merchant->close_time ? \Illuminate\Support\Str::of($merchant->close_time)->substr(0, 5) : '') }}"
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
            </div>
        </div>

        {{-- 9. Radius Delivery --}}
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z"/>
                </svg>
                Radius Delivery:
                <span id="radius-val" class="text-green-600 font-bold">{{ old('delivery_radius', $merchant->delivery_radius) }}</span>
                <span class="font-normal text-gray-500">km</span>
            </label>
            <input type="range" name="delivery_radius" min="1" max="20"
                value="{{ old('delivery_radius', $merchant->delivery_radius) }}"
                class="w-full accent-green-600"
                oninput="document.getElementById('radius-val').textContent = this.value">
            <div class="flex justify-between text-xs text-gray-400 mt-1">
                <span>1 km</span><span>20 km</span>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="w-full flex items-center justify-center gap-2 bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
            Simpan Perubahan
        </button>
    </form>
</div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// ── Init Map ──────────────────────────────────────────────────
const editMap = L.map('edit-map').setView([{{ $merchant->latitude }}, {{ $merchant->longitude }}], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors', maxZoom: 19
}).addTo(editMap);

let editMarker = L.marker([{{ $merchant->latitude }}, {{ $merchant->longitude }}], { draggable: true }).addTo(editMap);

// ── Drag Marker ───────────────────────────────────────────────
editMarker.on('dragend', async function(e) {
    const pos = e.target.getLatLng();
    setCoords(pos.lat, pos.lng);
    await reverseGeocode(pos.lat, pos.lng);
});

// ── Klik Peta ─────────────────────────────────────────────────
editMap.on('click', async function(e) {
    editMap.setView(e.latlng, 17);
    editMarker.setLatLng(e.latlng);
    setCoords(e.latlng.lat, e.latlng.lng);
    await reverseGeocode(e.latlng.lat, e.latlng.lng);
});

function setCoords(lat, lng) {
    document.getElementById('latitude').value  = lat;
    document.getElementById('longitude').value = lng;
    document.getElementById('coords-text').textContent = lat.toFixed(6) + ', ' + lng.toFixed(6);
}

// ── Reverse Geocoding ─────────────────────────────────────────
async function reverseGeocode(lat, lng) {
    const field = document.getElementById('address-auto');
    field.value = 'Mendapatkan alamat...';
    field.classList.add('opacity-60');
    try {
        const res  = await fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng, {
            headers: { 'Accept-Language': 'id', 'User-Agent': 'SajiraApp/1.0' }
        });
        const data = await res.json();
        field.value = data.display_name || '';
    } catch(e) {
        field.placeholder = 'Gagal mendapat alamat, isi manual...';
    } finally {
        field.classList.remove('opacity-60');
    }
}

// ── GPS ───────────────────────────────────────────────────────
function detectGPS() {
    if (!navigator.geolocation) { alert('GPS tidak didukung.'); return; }
    const btn   = document.getElementById('gps-btn');
    const label = document.getElementById('gps-label');
    const icon  = document.getElementById('gps-icon');

    label.textContent = 'Mendeteksi lokasi...';
    btn.disabled = true;
    btn.classList.add('opacity-70');

    navigator.geolocation.getCurrentPosition(
        async function(pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            editMap.setView([lat, lng], 17);
            editMarker.setLatLng([lat, lng]);
            setCoords(lat, lng);
            await reverseGeocode(lat, lng);

            label.textContent = 'Lokasi Terdeteksi!';
            btn.classList.remove('opacity-70');
            btn.classList.replace('bg-blue-50',     'bg-green-50');
            btn.classList.replace('text-blue-600',  'text-green-700');
            btn.classList.replace('border-blue-200','border-green-300');

            setTimeout(function() {
                label.textContent = 'Deteksi Lokasi Otomatis (GPS)';
                btn.disabled = false;
                btn.classList.replace('bg-green-50',     'bg-blue-50');
                btn.classList.replace('text-green-700',  'text-blue-600');
                btn.classList.replace('border-green-300','border-blue-200');
            }, 3000);
        },
        function() {
            alert('Gagal deteksi lokasi. Aktifkan izin lokasi di browser.');
            label.textContent = 'Deteksi Lokasi Otomatis (GPS)';
            btn.disabled = false;
            btn.classList.remove('opacity-70');
        }
    );
}

// ── Preview Foto ──────────────────────────────────────────────
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photo-preview').innerHTML =
                '<img src="' + e.target.result + '" class="w-full h-full object-cover">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ── Kategori Bisnis ───────────────────────────────────────────
function selectBizCategory(key) {
    ['fnb', 'grocery'].forEach(function(k) {
        const card = document.getElementById('biz-card-' + k);
        const icon = document.getElementById('biz-icon-' + k);
        if (!card) return;
        card.classList.remove('border-green-500', 'bg-green-50');
        card.classList.add('border-gray-200');
        card.querySelector('input').checked = false;
        if (icon) {
            icon.classList.remove('bg-green-100');
            icon.classList.add('bg-gray-100');
            icon.querySelector('svg').classList.remove('text-green-600');
            icon.querySelector('svg').classList.add('text-gray-500');
        }
    });
    const sel  = document.getElementById('biz-card-' + key);
    const icon = document.getElementById('biz-icon-' + key);
    if (!sel) return;
    sel.classList.add('border-green-500', 'bg-green-50');
    sel.classList.remove('border-gray-200');
    sel.querySelector('input').checked = true;
    if (icon) {
        icon.classList.add('bg-green-100');
        icon.classList.remove('bg-gray-100');
        icon.querySelector('svg').classList.add('text-green-600');
        icon.querySelector('svg').classList.remove('text-gray-500');
    }
}
</script>
@endpush
@endsection
