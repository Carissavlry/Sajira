<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftarkan Toko - Sajira</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
</head>
<body class="bg-gray-50 min-h-screen" style="font-family: 'Manrope', sans-serif;">

<div class="max-w-2xl mx-auto px-4 py-8">

    <div class="text-center mb-6">
        <div class="flex items-center justify-center gap-2 mb-1">
            <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-1.5 3-4 5-4 8a4 4 0 008 0c0-3-2.5-5-4-8z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v10"/>
            </svg>
            <h1 class="text-3xl font-bold text-green-600">Sajira</h1>
        </div>
        <p class="text-gray-500 mt-1 text-sm">Daftarkan toko Anda</p>
    </div>

    <div class="bg-green-50 border border-green-200 rounded-2xl p-4 mb-6 flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z"/>
            </svg>
        </div>
        <div>
            <p class="font-semibold text-green-800">Selamat datang, {{ auth()->user()->name }}!</p>
            <p class="text-sm text-green-600">Lengkapi profil toko untuk mulai berjualan di Sajira.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
            <p class="text-sm font-medium text-red-700 mb-1">Mohon periksa kembali:</p>
            <ul class="list-disc list-inside text-sm text-red-600 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">Informasi Toko</h2>

        <form method="POST" action="{{ route('merchant.onboarding.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- ① Foto Toko --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto / Logo Toko</label>
                <div class="flex items-center gap-4">
                    <div id="photo-preview"
                        class="w-24 h-24 rounded-2xl bg-gray-100 flex items-center justify-center overflow-hidden border-2 border-dashed border-gray-300">
                        <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z"/>
                        </svg>
                    </div>
                    <div>
                        <input type="file" name="photo" id="photo-input" accept="image/*"
                               class="hidden" onchange="previewPhoto(this)">
                        <label for="photo-input"
                            class="cursor-pointer inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/>
                            </svg>
                            Pilih Foto
                        </label>
                        <p class="text-xs text-gray-400 mt-1.5">JPG, PNG, WebP • Maks 2MB</p>
                    </div>
                </div>
            </div>

            {{-- ② Nama Toko --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Toko <span class="text-red-500">*</span>
                </label>
                <input type="text" name="store_name" value="{{ old('store_name') }}" required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 @error('store_name') border-red-400 @enderror"
                    placeholder="Contoh: Warung Bu Siti, Kafe Berkah">
                @error('store_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ③ Kategori Bisnis --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Kategori Bisnis <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-2">
                    @php
                    $bizCategories = [
                        'fnb'         => ['<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5m12 9.75-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-1.5-.75M3 13.125C3 12.504 3.504 12 4.125 12h15.75c.621 0 1.125.504 1.125 1.125v6.75C21 20.496 20.496 21 19.875 21H4.125A1.125 1.125 0 013 19.875v-6.75z"/></svg>', 'F&B', 'Makanan & Minuman', false],
                        'grocery'     => ['<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>', 'Grocery', 'Food Retail / Sembako', false],
                        'fashion'     => ['<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>', 'Fashion', 'Coming Soon', true],
                        'beauty'      => ['<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/></svg>', 'Beauty', 'Coming Soon', true],
                        'home'        => ['<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>', 'Home', 'Coming Soon', true],
                        'electronics' => ['<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/></svg>', 'Electronics', 'Coming Soon', true],
                    ];
                    @endphp

                    @foreach($bizCategories as $key => [$icon, $name, $desc, $soon])
                        @if($soon)
                            <div class="border-2 border-dashed border-gray-200 rounded-xl p-3 opacity-50 cursor-not-allowed relative">
                                <div class="flex items-center gap-2">
                                    <span>{!! $icon !!}</span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-400">{{ $name }}</p>
                                        <p class="text-xs text-gray-300">{{ $desc }}</p>
                                    </div>
                                </div>
                                <span class="absolute top-1.5 right-1.5 bg-orange-400 text-white text-[10px] px-1.5 py-0.5 rounded-full font-semibold">Soon</span>
                            </div>
                        @else
                            <div class="border-2 rounded-xl p-3 cursor-pointer transition
                                        {{ old('business_category', 'fnb') === $key ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:border-gray-300' }}"
                                 id="biz-card-{{ $key }}"
                                 onclick="selectBizCategory('{{ $key }}')">
                                <input type="radio" name="business_category" value="{{ $key }}"
                                       class="hidden" {{ old('business_category', 'fnb') === $key ? 'checked' : '' }}>
                                <div class="flex items-center gap-2">
                                    <span>{!! $icon !!}</span>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-700">{{ $name }}</p>
                                        <p class="text-xs text-gray-400">{{ $desc }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
                @error('business_category')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ④ Deskripsi --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Toko</label>
                <textarea name="description" rows="3"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Ceritakan tentang toko Anda...">{{ old('description') }}</textarea>
            </div>

            {{-- ⑤ Peta Lokasi --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Lokasi Toko di Peta <span class="text-red-500">*</span>
                </label>
                <svg class="w-3.5 h-3.5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/></svg> Klik peta

                <button type="button" onclick="detectLocation()" id="gps-btn"
                    class="mb-3 flex items-center gap-2 bg-blue-50 text-blue-600 border border-blue-200 px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-blue-100 transition w-full justify-center">
                     <svg class="w-4 h-4 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg> Deteksi Lokasi Otomatis (GPS)
                </button>

                <div id="map" class="w-full h-64 rounded-xl border border-gray-300 z-0 mb-3"></div>

                <input type="hidden" name="latitude"  id="latitude"  value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                <div id="coords-display" class="text-xs text-gray-400 mb-2 {{ old('latitude') ? '' : 'hidden' }}">
                    📍 Koordinat: <span id="coords-text" class="font-mono text-gray-600">{{ old('latitude') }}, {{ old('longitude') }}</span>
                </div>

                @error('latitude')
                    <p class="text-red-500 text-xs mt-1">⚠️ Lokasi di peta wajib dipilih.</p>
                @enderror
            </div>

            {{-- ⑥ Alamat Otomatis --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Alamat Toko <span class="text-red-500">*</span>
                    <span class="text-xs font-normal text-green-600 ml-1">✨ Otomatis dari peta</span>
                </label>
                <textarea name="address" id="address-auto" rows="2" required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-green-50 @error('address') border-red-400 @enderror"
                    placeholder="Klik peta → alamat otomatis muncul di sini...">{{ old('address') }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Terisi otomatis dari peta. Bisa diedit jika kurang tepat.</p>
                @error('address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ⑦ Detail Alamat --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Detail / Patokan Alamat
                    <span class="text-xs font-normal text-gray-400">(Opsional)</span>
                </label>
                <input type="text" name="address_detail" value="{{ old('address_detail') }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Contoh: Pagar hitam, dekat Indomaret, lantai 2...">
                <p class="text-xs text-gray-400 mt-1">Patokan agar mudah ditemukan pembeli.</p>
            </div>

            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2"><svg class="w-4 h-4 inline-block mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Jam Operasional</label>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs text-gray-500 block mb-1">Jam Buka</label>
                        <input type="time" name="open_time" value="{{ old('open_time') }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500 block mb-1">Jam Tutup</label>
                        <input type="time" name="close_time" value="{{ old('close_time') }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                </div>
            </div>

            {{-- ⑨ Radius Delivery --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                     <svg class="w-4 h-4 inline-block mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg> Radius Delivery:
                    <span id="radius-value" class="text-green-600 font-bold">{{ old('delivery_radius', 5) }}</span> km
                </label>
                <input type="range" name="delivery_radius" min="1" max="20"
                    value="{{ old('delivery_radius', 5) }}"
                    class="w-full accent-green-600"
                    oninput="document.getElementById('radius-value').textContent = this.value">
                <div class="flex justify-between text-xs text-gray-400 mt-1">
                    <span>1 km</span>
                    <span>20 km</span>
                </div>
            </div>

            {{-- ⑩ Dokumen SIUP/NIB --}}
            <div class="mb-6 bg-gray-50 rounded-xl p-4 border border-gray-200">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <svg class="w-4 h-4 inline-block mr-1 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg> Dokumen SIUP/NIB
                    <span class="text-xs font-normal text-gray-400">(Opsional tapi disarankan)</span>
                </label>
                <input type="file" name="siup_nib" accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full text-sm text-gray-600 mt-1">
                <p class="text-xs text-gray-400 mt-1.5">PDF atau gambar • Maks 5MB • Membantu mempercepat verifikasi</p>
            </div>

            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-2xl transition text-base">
                <svg class="w-5 h-5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg> Daftarkan Toko Saya
            </button>

            <p class="text-center text-xs text-gray-400 mt-3">
                Dengan mendaftar, Anda menyetujui syarat & ketentuan Sajira
            </p>
        </form>
    </div>

    <div class="text-center mt-4">
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="text-sm text-gray-400 hover:text-red-500 transition">
                Keluar dari akun
            </button>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const map = L.map('map').setView([-7.5360, 112.2384], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    async function setMarker(lat, lng) {
        if (marker) map.removeLayer(marker);
        marker = L.marker([lat, lng], { draggable: true }).addTo(map);

        document.getElementById('latitude').value  = lat;
        document.getElementById('longitude').value = lng;
        document.getElementById('coords-text').textContent = lat.toFixed(6) + ', ' + lng.toFixed(6);
        document.getElementById('coords-display').classList.remove('hidden');

        await reverseGeocode(lat, lng);

        marker.on('dragend', async function(e) {
            const pos = e.target.getLatLng();
            document.getElementById('latitude').value  = pos.lat;
            document.getElementById('longitude').value = pos.lng;
            document.getElementById('coords-text').textContent = pos.lat.toFixed(6) + ', ' + pos.lng.toFixed(6);
            await reverseGeocode(pos.lat, pos.lng);
        });
    }

    async function reverseGeocode(lat, lng) {
        const field = document.getElementById('address-auto');
        field.value = '⏳ Mendapatkan alamat...';
        field.classList.add('opacity-60');
        try {
            const res = await fetch(
                `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`,
                { headers: { 'Accept-Language': 'id', 'User-Agent': 'SajiraApp/1.0' } }
            );
            const data = await res.json();
            field.value = data.display_name || '';
        } catch(e) {
            field.value = '';
            field.placeholder = 'Gagal mendapat alamat, isi manual...';
        } finally {
            field.classList.remove('opacity-60');
        }
    }

    map.on('click', function(e) {
        map.setView(e.latlng, 16);
        setMarker(e.latlng.lat, e.latlng.lng);
    });

    function detectLocation() {
        if (!navigator.geolocation) { alert('GPS tidak didukung.'); return; }
        const btn = document.getElementById('gps-btn');
        btn.innerHTML = '<svg class="w-4 h-4 inline-block mr-1 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg> Mendeteksi lokasi...';
        btn.disabled = true;

        navigator.geolocation.getCurrentPosition(
            function(pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                map.setView([lat, lng], 17);
                setMarker(lat, lng);
                btn.innerHTML = '<svg class="w-4 h-4 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg> Lokasi Terdeteksi!';
                btn.classList.replace('bg-blue-50', 'bg-green-50');
                btn.classList.replace('text-blue-600', 'text-green-600');
                btn.classList.replace('border-blue-200', 'border-green-200');
                setTimeout(() => {
                    btn.innerHTML = '<svg class="w-4 h-4 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg> Deteksi Lokasi Otomatis (GPS)';
                    btn.disabled = false;
                    btn.classList.replace('bg-green-50', 'bg-blue-50');
                    btn.classList.replace('text-green-600', 'text-blue-600');
                    btn.classList.replace('border-green-200', 'border-blue-200');
                }, 3000);
            },
            function() {
                alert('Gagal mendeteksi lokasi. Aktifkan izin lokasi.');
                btn.innerHTML = '📍 Deteksi Lokasi Otomatis (GPS)';
                btn.disabled = false;
            }
        );
    }

    function previewPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('photo-preview').innerHTML =
                    '<img src="' + e.target.result + '" class="w-full h-full object-cover">';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function selectBizCategory(key) {
        ['fnb', 'grocery'].forEach(k => {
            const card = document.getElementById('biz-card-' + k);
            if (card) {
                card.classList.remove('border-green-500', 'bg-green-50');
                card.classList.add('border-gray-200');
                card.querySelector('input[type=radio]').checked = false;
            }
        });
        const selected = document.getElementById('biz-card-' + key);
        if (selected) {
            selected.classList.add('border-green-500', 'bg-green-50');
            selected.classList.remove('border-gray-200');
            selected.querySelector('input[type=radio]').checked = true;
        }
    }

    @if(old('latitude') && old('longitude'))
        setMarker({{ old('latitude') }}, {{ old('longitude') }});
        map.setView([{{ old('latitude') }}, {{ old('longitude') }}], 15);
    @endif
</script>

</body>
</html>
