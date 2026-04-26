@extends('layouts.app')
@section('title', 'Alamat Saya')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-5">
        <div class="w-9 h-9 rounded-xl bg-green-100 text-green-700 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
            </svg>
        </div>
        <h1 class="text-xl font-bold text-gray-800">Alamat Saya</h1>
    </div>

    {{-- Daftar Alamat --}}
    @forelse($addresses as $addr)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-3 flex items-start gap-3">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0
            {{ $addr->label === 'Rumah' ? 'bg-green-100 text-green-700' : ($addr->label === 'Kantor' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700') }}">
            @if($addr->label === 'Rumah')
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                </svg>
            @elseif($addr->label === 'Kantor')
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                </svg>
            @else
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                </svg>
            @endif
        </div>
        <div class="flex-1">
            <div class="flex items-center gap-2 flex-wrap">
                <p class="font-semibold text-gray-800">{{ $addr->label }}</p>
                @if($addr->is_default)
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full font-medium">Utama</span>
                @endif
            </div>
            <p class="text-sm text-gray-500 mt-0.5 line-clamp-2">{{ $addr->full_address }}</p>
            @if($addr->address_detail)
                <p class="text-xs text-gray-400 mt-0.5">{{ $addr->address_detail }}</p>
            @endif
            <div class="flex gap-3 mt-2">
                @unless($addr->is_default)
                <form method="POST" action="{{ route('consumer.addresses.setDefault', $addr) }}">
                    @csrf @method('PATCH')
                    <button class="text-xs text-green-600 hover:underline font-medium">Jadikan Utama</button>
                </form>
                @endunless
                <form method="POST" action="{{ route('consumer.addresses.destroy', $addr) }}">
                    @csrf @method('DELETE')
                    <button class="text-xs text-red-500 hover:underline"
                        onclick="return confirm('Hapus alamat ini?')">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-gray-50 rounded-2xl p-8 text-center text-gray-400 mb-4">
        <div class="w-12 h-12 rounded-2xl bg-gray-200 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
            </svg>
        </div>
        <p class="font-medium">Belum ada alamat tersimpan</p>
    </div>
    @endforelse

    {{-- Form Tambah Alamat --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mt-4">
        <h2 class="font-semibold text-gray-800 mb-5">+ Tambah Alamat Baru</h2>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-4">
                @foreach($errors->all() as $error)
                    <p class="text-sm text-red-600">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('consumer.addresses.store') }}">
            @csrf

            {{-- Label --}}
            <div class="mb-5">
                <p class="text-sm font-medium text-gray-700 mb-2">Label Alamat</p>
                <div class="flex gap-2 flex-wrap mb-2">
                    <div id="label-card-Rumah" onclick="selectLabel('Rumah')"
                        class="border-2 border-green-500 bg-green-50 rounded-xl px-4 py-2 cursor-pointer text-sm font-medium hover:border-green-400 transition flex items-center gap-2">
                        <input type="radio" name="label" value="Rumah" class="hidden" checked>
                        <svg class="w-4 h-4 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                        </svg>
                        Rumah
                    </div>
                    <div id="label-card-Kantor" onclick="selectLabel('Kantor')"
                        class="border-2 border-gray-200 rounded-xl px-4 py-2 cursor-pointer text-sm font-medium hover:border-green-400 transition flex items-center gap-2">
                        <input type="radio" name="label" value="Kantor" class="hidden">
                        <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                        </svg>
                        Kantor
                    </div>
                    <div id="label-card-Lainnya" onclick="selectLabel('Lainnya')"
                        class="border-2 border-gray-200 rounded-xl px-4 py-2 cursor-pointer text-sm font-medium hover:border-green-400 transition flex items-center gap-2">
                        <input type="radio" name="label" value="Lainnya" class="hidden">
                        <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                        </svg>
                        Lainnya
                    </div>
                </div>
                <div id="custom-label-box" class="hidden">
                    <input type="text" id="custom-label-input"
                        placeholder="Tulis nama label... (contoh: Kost, Apartemen, Gym)"
                        maxlength="30"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                        oninput="updateCustomLabel(this.value)">
                    <p class="text-xs text-gray-400 mt-1">Tulis nama sesuai keinginan, maks 30 karakter</p>
                </div>
            </div>

            {{-- Peta --}}
            <div class="mb-4">
                <p class="text-sm font-medium text-gray-700 mb-1">
                    Pilih Lokasi di Peta <span class="text-red-500">*</span>
                </p>
                <p class="text-xs text-gray-400 mb-2">Klik peta atau gunakan GPS — alamat terisi otomatis</p>

                <button type="button" onclick="detectGPS()" id="gps-btn"
                    class="w-full flex items-center justify-center gap-2 bg-blue-50 text-blue-600 border border-blue-200 py-2.5 rounded-xl text-sm font-medium mb-3 hover:bg-blue-100 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                    </svg>
                    Deteksi Lokasi Otomatis (GPS)
                </button>

                <div id="addr-map" class="w-full h-64 rounded-xl border border-gray-200 z-0 mb-2"></div>
                <input type="hidden" name="latitude"  id="lat-input"  value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="lng-input"  value="{{ old('longitude') }}">
                <div id="coords-display" class="text-xs text-gray-400 mb-1 {{ old('latitude') ? '' : 'hidden' }}">
                    Koordinat: <span id="coords-text" class="font-mono">{{ old('latitude') }}, {{ old('longitude') }}</span>
                </div>
                @error('latitude')
                    <p class="text-red-500 text-xs mt-1">Lokasi di peta wajib dipilih.</p>
                @enderror
            </div>

            {{-- Alamat Otomatis --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Alamat Lengkap <span class="text-red-500">*</span>
                    <span class="text-xs font-normal text-green-600 ml-1">Otomatis dari peta</span>
                </label>
                <textarea name="full_address" id="address-auto" rows="2" required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-green-50"
                    placeholder="Klik peta → alamat otomatis muncul di sini...">{{ old('full_address') }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Terisi otomatis dari peta. Bisa diedit jika kurang tepat.</p>
                @error('full_address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Detail / Patokan --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Detail / Patokan Alamat
                    <span class="text-xs font-normal text-gray-400">(Opsional)</span>
                </label>
                <input type="text" name="address_detail" value="{{ old('address_detail') }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Contoh: Pagar hitam, dekat Indomaret, lantai 2, blok A no 5...">
                <p class="text-xs text-gray-400 mt-1">Patokan agar kurir mudah menemukan lokasi Anda.</p>
            </div>

            {{-- Jadikan Utama --}}
            <div class="mb-5 flex items-center gap-2">
                <input type="checkbox" name="is_default" id="is-default" value="1"
                       class="w-4 h-4 accent-green-600 rounded"
                       {{ $addresses->isEmpty() ? 'checked' : '' }}>
                <label for="is-default" class="text-sm text-gray-600">Jadikan alamat utama</label>
            </div>

            <button type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z"/>
                </svg>
                Simpan Alamat
            </button>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const addrMap = L.map('addr-map').setView([-7.5360, 112.2384], 11);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors', maxZoom: 19
}).addTo(addrMap);

let addrMarker = null;

async function setPin(lat, lng) {
    if (addrMarker) addrMap.removeLayer(addrMarker);
    addrMarker = L.marker([lat, lng], { draggable: true }).addTo(addrMap);
    document.getElementById('lat-input').value  = lat;
    document.getElementById('lng-input').value  = lng;
    document.getElementById('coords-text').textContent = parseFloat(lat).toFixed(6) + ', ' + parseFloat(lng).toFixed(6);
    document.getElementById('coords-display').classList.remove('hidden');
    await reverseGeocode(lat, lng);
    addrMarker.on('dragend', async function(e) {
        const pos = e.target.getLatLng();
        document.getElementById('lat-input').value  = pos.lat;
        document.getElementById('lng-input').value  = pos.lng;
        document.getElementById('coords-text').textContent = pos.lat.toFixed(6) + ', ' + pos.lng.toFixed(6);
        await reverseGeocode(pos.lat, pos.lng);
    });
}

async function reverseGeocode(lat, lng) {
    const field = document.getElementById('address-auto');
    field.value = 'Mendapatkan alamat...';
    field.classList.add('opacity-60');
    try {
        const res  = await fetch('/consumer/reverse-geocode?lat=' + lat + '&lng=' + lng);
        const data = await res.json();
        field.value = data.address || '';
    } catch(e) {
        field.value = '';
        field.placeholder = 'Gagal mendapat alamat, isi manual...';
    } finally {
        field.classList.remove('opacity-60');
    }
}

addrMap.on('click', function(e) {
    addrMap.setView(e.latlng, 17);
    setPin(e.latlng.lat, e.latlng.lng);
});

function detectGPS() {
    if (!navigator.geolocation) { alert('GPS tidak didukung.'); return; }
    const btn = document.getElementById('gps-btn');
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Mendeteksi lokasi...';
    btn.disabled = true;
    navigator.geolocation.getCurrentPosition(
        function(pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            addrMap.setView([lat, lng], 17);
            setPin(lat, lng);
            btn.innerHTML = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Lokasi Terdeteksi!';
            btn.classList.replace('bg-blue-50','bg-green-50');
            btn.classList.replace('text-blue-600','text-green-700');
            btn.classList.replace('border-blue-200','border-green-300');
            setTimeout(function() {
                btn.innerHTML = originalHTML;
                btn.disabled  = false;
                btn.classList.replace('bg-green-50','bg-blue-50');
                btn.classList.replace('text-green-700','text-blue-600');
                btn.classList.replace('border-green-300','border-blue-200');
            }, 3000);
        },
        function() {
            alert('Gagal deteksi lokasi. Aktifkan izin lokasi di browser.');
            btn.innerHTML = originalHTML;
            btn.disabled  = false;
        }
    );
}

function selectLabel(lbl) {
    ['Rumah', 'Kantor', 'Lainnya'].forEach(function(l) {
        const card = document.getElementById('label-card-' + l);
        if (!card) return;
        card.classList.remove('border-green-500', 'bg-green-50');
        card.classList.add('border-gray-200');
        card.querySelector('input').checked = false;
    });
    const sel = document.getElementById('label-card-' + lbl);
    if (!sel) return;
    sel.classList.add('border-green-500', 'bg-green-50');
    sel.classList.remove('border-gray-200');
    sel.querySelector('input').checked = true;
    const customBox = document.getElementById('custom-label-box');
    if (lbl === 'Lainnya') {
        customBox.classList.remove('hidden');
        document.getElementById('custom-label-input').focus();
        const customVal = document.getElementById('custom-label-input').value;
        sel.querySelector('input').value = customVal || 'Lainnya';
    } else {
        customBox.classList.add('hidden');
        document.getElementById('custom-label-input').value = '';
        sel.querySelector('input').value = lbl;
    }
}

function updateCustomLabel(val) {
    const input = document.querySelector('#label-card-Lainnya input');
    if (input) input.value = val.trim() || 'Lainnya';
}

@if(old('latitude') && old('longitude'))
    setPin({{ old('latitude') }}, {{ old('longitude') }});
    addrMap.setView([{{ old('latitude') }}, {{ old('longitude') }}], 15);
@endif
</script>
@endpush
@endsection
