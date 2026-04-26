{{-- Foto Produk --}}
<div class="mb-5">
    <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Produk</label>
    <div class="flex items-center gap-4">
        <div id="photo-preview" class="w-24 h-24 rounded-2xl bg-gray-100 flex items-center justify-center overflow-hidden border-2 border-dashed border-gray-200">
            @if(isset($product) && $product->photo)
                <img src="{{ asset_url($product->photo) }}" class="w-full h-full object-cover">
            @else
                <svg class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                </svg>
            @endif
        </div>
        <div>
            <input type="file" name="photo" id="photo-input" accept="image/*" class="hidden"
                   onchange="previewPhoto(this)">
            <label for="photo-input"
                   class="cursor-pointer inline-flex items-center gap-2 bg-gray-100 text-gray-600 px-4 py-2 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/>
                </svg>
                Pilih Foto
            </label>
            <p class="text-xs text-gray-400 mt-1.5">JPG, PNG, WebP &middot; Maks 2MB</p>
        </div>
    </div>
</div>

{{-- Nama Produk --}}
<div class="mb-4">
    <label class="block text-sm font-semibold text-gray-700 mb-1">
        Nama Produk <span class="text-red-500">*</span>
    </label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 @error('name') border-red-400 @enderror"
        placeholder="Contoh: Nasi Ayam Sisa" required>
    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

{{-- Deskripsi --}}
<div class="mb-4">
    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
    <textarea name="description" rows="3"
        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
        placeholder="Deskripsi produk, kondisi, isi, dll.">{{ old('description', $product->description ?? '') }}</textarea>
</div>

{{-- Kategori --}}
<div class="mb-4">
    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
    <select name="category_id"
        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
        <option value="">-- Pilih Kategori --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- Harga --}}
<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
            Harga Asli (Rp)
            <span class="text-xs text-gray-400 font-normal">opsional</span>
        </label>
        <input type="number" name="ori_price" id="ori_price"
            value="{{ old('ori_price', isset($product->ori_price) && $product->ori_price > 0 ? (int)$product->ori_price : '') }}"
            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
            placeholder="Contoh: 25000" min="0" oninput="hitungDiskon()">
        @error('ori_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
            Harga Diskon (Rp) <span class="text-red-500">*</span>
        </label>
        <input type="number" name="disc_price" id="disc_price"
            value="{{ old('disc_price', isset($product->disc_price) ? (int)$product->disc_price : '') }}"
            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 @error('disc_price') border-red-400 @enderror"
            placeholder="Contoh: 15000" min="0" required oninput="hitungDiskon()">
        @error('disc_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

{{-- Preview Diskon --}}
<div id="diskon-preview" class="mb-4 hidden">
    <span class="inline-flex items-center gap-1.5 text-xs font-semibold bg-red-100 text-red-600 px-3 py-1.5 rounded-full">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/>
        </svg>
        Diskon <span id="diskon-persen"></span>% dari harga asli
    </span>
</div>

{{-- Stok & Max per user --}}
<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
            Stok <span class="text-red-500">*</span>
        </label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}"
            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
            placeholder="0" min="0" required>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
            Maks per Konsumen
            <span class="text-xs text-gray-400 font-normal">opsional</span>
        </label>
        <input type="number" name="max_per_user"
            value="{{ old('max_per_user', $product->max_per_user ?? '') }}"
            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 @error('max_per_user') border-red-400 @enderror"
            placeholder="Contoh: 3" min="1">
        @error('max_per_user') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>
<p class="text-xs text-gray-400 -mt-3 mb-4 flex items-center gap-1">
    <svg class="w-3.5 h-3.5 text-blue-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
    </svg>
    Kosongkan jika pembelian tidak dibatasi per konsumen.
</p>

{{-- Waktu Tersedia --}}
<div class="mb-4">
    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
        Waktu Tersedia
        <span class="text-xs font-normal text-gray-400 ml-1">(WIB)</span>
    </label>

    @php
        $existingTime = old('avail_time', $product->avail_time ?? '');
        $timeFrom = '';
        $timeTo   = '';
        if ($existingTime) {
            $cleaned = str_replace(' WIB', '', $existingTime);
            $parts   = array_map('trim', explode('-', $cleaned));
            if (count($parts) === 2) {
                $timeFrom = str_replace('.', ':', trim($parts[0]));
                $timeTo   = str_replace('.', ':', trim($parts[1]));
            }
        }
    @endphp

    <input type="hidden" name="avail_time" id="avail_time_hidden" value="{{ $existingTime }}">

    <div class="flex items-center gap-3">
        {{-- Jam Mulai --}}
        <div class="flex-1">
            <label class="block text-xs text-gray-500 mb-1 font-medium">Mulai</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <input type="time" id="time_from" value="{{ $timeFrom }}"
                    class="w-full pl-9 pr-3 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                    onchange="updateAvailTime()">
            </div>
        </div>

        {{-- Separator --}}
        <div class="flex flex-col items-center pt-5">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3"/>
            </svg>
        </div>

        {{-- Jam Selesai --}}
        <div class="flex-1">
            <label class="block text-xs text-gray-500 mb-1 font-medium">Selesai</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <input type="time" id="time_to" value="{{ $timeTo }}"
                    class="w-full pl-9 pr-3 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                    onchange="updateAvailTime()">
            </div>
        </div>

        {{-- Badge WIB --}}
        <div class="pt-5">
            <span class="px-2.5 py-3 bg-green-50 border border-green-200 rounded-xl text-xs font-bold text-green-700">
                WIB
            </span>
        </div>
    </div>

    {{-- Preview hasil --}}
    <div id="avail_time_preview" class="mt-2 {{ $existingTime ? '' : 'hidden' }}">
        <div class="flex items-center gap-2 px-3 py-2 bg-green-50 border border-green-100 rounded-xl">
            <svg class="w-3.5 h-3.5 text-green-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
            <span class="text-xs font-semibold text-green-700">
                Produk tersedia: <span id="avail_time_display">{{ $existingTime }}</span>
            </span>
        </div>
    </div>

    {{-- Tombol Jam Cepat --}}
    <div class="mt-2">
        <p class="text-xs text-gray-400 mb-1.5">Pilih cepat:</p>
        <div class="flex flex-wrap gap-1.5">
            @foreach([
                ['06:00','10:00','Pagi (06-10)'],
                ['10:00','14:00','Siang (10-14)'],
                ['14:00','17:00','Sore (14-17)'],
                ['17:00','21:00','Malam (17-21)'],
                ['07:00','22:00','Seharian (07-22)'],
            ] as [$from, $to, $label])
            <button type="button"
                onclick="setQuickTime('{{ $from }}', '{{ $to }}')"
                class="px-2.5 py-1 text-[11px] font-semibold rounded-lg border border-gray-200 bg-white text-gray-600 hover:border-green-400 hover:text-green-600 hover:bg-green-50 transition">
                {{ $label }}
            </button>
            @endforeach
            <button type="button"
                onclick="clearAvailTime()"
                class="px-2.5 py-1 text-[11px] font-semibold rounded-lg border border-gray-200 bg-white text-gray-400 hover:border-red-300 hover:text-red-400 hover:bg-red-50 transition">
                Kosongkan
            </button>
        </div>
    </div>

    <p class="text-xs text-gray-400 mt-2 flex items-center gap-1">
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
        </svg>
        Waktu menggunakan zona WIB (UTC+7). Kosongkan jika produk tersedia sepanjang hari.
    </p>
</div>
{{-- Waktu Batas Pengambilan --}}
<div class="mb-4">
    <label class="block text-sm font-semibold text-gray-700 mb-1">
        Batas Waktu Pengambilan
        <span class="text-xs font-normal text-gray-400 ml-1">(WIB)</span>
    </label>
    <div class="relative max-w-xs">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
        </div>
        <input type="time" name="pickup_deadline" id="pickup_deadline"
            value="{{ old('pickup_deadline', isset($product->pickup_deadline) ? \Carbon\Carbon::parse($product->pickup_deadline)->format('H:i') : '') }}"
            class="w-full pl-9 pr-3 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent"
            onchange="updateDeadlinePreview()">
    </div>

    {{-- Preview deadline --}}
    <div id="deadline-preview" class="mt-2 {{ (isset($product->pickup_deadline) && $product->pickup_deadline) ? '' : 'hidden' }}">
        <div class="flex items-center gap-2 px-3 py-2 bg-orange-50 border border-orange-200 rounded-xl">
            <svg class="w-3.5 h-3.5 text-orange-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
            </svg>
            <span class="text-xs font-semibold text-orange-700">
                Batas pengambilan: <span id="deadline-display">
                    {{ isset($product->pickup_deadline) ? \Carbon\Carbon::parse($product->pickup_deadline)->format('H:i') . ' WIB' : '' }}
                </span>
            </span>
        </div>
    </div>

    {{-- Tombol cepat deadline --}}
    <div class="mt-2">
        <p class="text-xs text-gray-400 mb-1.5">Pilih cepat:</p>
        <div class="flex flex-wrap gap-1.5">
            @foreach(['12:00','14:00','17:00','19:00','21:00'] as $t)
            <button type="button"
                onclick="setDeadline('{{ $t }}')"
                class="px-2.5 py-1 text-[11px] font-semibold rounded-lg border border-gray-200 bg-white text-gray-600 hover:border-orange-400 hover:text-orange-600 hover:bg-orange-50 transition">
                {{ $t }} WIB
            </button>
            @endforeach
            <button type="button"
                onclick="clearDeadline()"
                class="px-2.5 py-1 text-[11px] font-semibold rounded-lg border border-gray-200 bg-white text-gray-400 hover:border-red-300 hover:text-red-400 hover:bg-red-50 transition">
                Kosongkan
            </button>
        </div>
    </div>

    <p class="text-xs text-gray-400 mt-2 flex items-center gap-1">
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
        </svg>
        Produk otomatis tidak aktif setelah jam ini. Kosongkan jika tidak ada batas waktu.
    </p>
</div>
{{-- Metode Pengambilan --}}
<div class="mb-4">
    <label class="block text-sm font-semibold text-gray-700 mb-2">
        Metode Pengambilan <span class="text-red-500">*</span>
    </label>
    @php
        $pickupOptions = [
            'takeaway' => ['label' => 'Take-away', 'desc' => 'Ambil sendiri'],
            'delivery' => ['label' => 'Delivery',  'desc' => 'Diantar'],
            'both'     => ['label' => 'Keduanya',  'desc' => 'Take-away & Delivery'],
        ];
    @endphp
    <div class="grid grid-cols-3 gap-2">
        @foreach($pickupOptions as $value => $config)
        <label id="pickup-label-{{ $value }}"
            class="flex flex-col items-center justify-center gap-1.5 border-2 rounded-xl p-3 cursor-pointer transition text-center
            {{ old('pickup_mtd', $product->pickup_mtd ?? '') === $value
                ? 'border-green-500 bg-green-50'
                : 'border-gray-200 hover:border-green-300' }}">
            <input type="radio" name="pickup_mtd" value="{{ $value }}" class="hidden"
                {{ old('pickup_mtd', $product->pickup_mtd ?? '') === $value ? 'checked' : '' }}
                onchange="updatePickupStyle(this)">
            @if($value === 'delivery')
                <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                </svg>
            @elseif($value === 'both')
                <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                </svg>
            @else
                <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                </svg>
            @endif
            <span class="text-xs font-semibold text-gray-700">{{ $config['label'] }}</span>
            <span class="text-[10px] text-gray-400">{{ $config['desc'] }}</span>
        </label>
        @endforeach
    </div>
    @error('pickup_mtd') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

@push('scripts')
<script>
// ── Waktu Tersedia WIB ──────────────────────────────────────
function updateAvailTime() {
    var from    = document.getElementById('time_from').value;
    var to      = document.getElementById('time_to').value;
    var hidden  = document.getElementById('avail_time_hidden');
    var preview = document.getElementById('avail_time_preview');
    var display = document.getElementById('avail_time_display');

    if (from && to) {
        var fromFmt = from.replace(':', '.');
        var toFmt   = to.replace(':', '.');
        var val     = fromFmt + ' - ' + toFmt + ' WIB';
        hidden.value        = val;
        display.textContent = val;
        preview.classList.remove('hidden');
    } else if (from) {
        hidden.value        = from.replace(':', '.') + ' WIB';
        display.textContent = hidden.value;
        preview.classList.remove('hidden');
    } else {
        hidden.value = '';
        preview.classList.add('hidden');
    }
}

function setQuickTime(from, to) {
    document.getElementById('time_from').value = from;
    document.getElementById('time_to').value   = to;
    updateAvailTime();
}

function clearAvailTime() {
    document.getElementById('time_from').value         = '';
    document.getElementById('time_to').value           = '';
    document.getElementById('avail_time_hidden').value = '';
    document.getElementById('avail_time_preview').classList.add('hidden');
}

// ── Hitung Diskon ────────────────────────────────────────────
function hitungDiskon() {
    var ori  = parseFloat(document.getElementById('ori_price').value)  || 0;
    var disc = parseFloat(document.getElementById('disc_price').value) || 0;
    var wrap = document.getElementById('diskon-preview');
    var span = document.getElementById('diskon-persen');

    if (ori > 0 && disc > 0 && ori > disc) {
        var pct = Math.round((ori - disc) / ori * 100);
        span.textContent = pct;
        wrap.classList.remove('hidden');
    } else {
        wrap.classList.add('hidden');
    }
}

// ── Metode Pengambilan ───────────────────────────────────────
function updatePickupStyle(radio) {
    ['takeaway', 'delivery', 'both'].forEach(function(val) {
        var lbl = document.getElementById('pickup-label-' + val);
        if (!lbl) return;
        lbl.classList.remove('border-green-500', 'bg-green-50');
        lbl.classList.add('border-gray-200');
    });
    var selected = document.getElementById('pickup-label-' + radio.value);
    if (selected) {
        selected.classList.add('border-green-500', 'bg-green-50');
        selected.classList.remove('border-gray-200');
    }
}

// ── Preview Foto ─────────────────────────────────────────────
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photo-preview').innerHTML =
                '<img src="' + e.target.result + '" class="w-full h-full object-cover">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
// ── Waktu Batas Pengambilan ──────────────────────────────────────
function updateDeadlinePreview() {
    var val     = document.getElementById('pickup_deadline').value;
    var preview = document.getElementById('deadline-preview');
    var display = document.getElementById('deadline-display');
    if (val) {
        display.textContent = val.replace(':', '.') + ' WIB';
        preview.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
    }
}

function setDeadline(time) {
    document.getElementById('pickup_deadline').value = time;
    updateDeadlinePreview();
}

function clearDeadline() {
    document.getElementById('pickup_deadline').value = '';
    document.getElementById('deadline-preview').classList.add('hidden');
}
// ── Init saat halaman load ───────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    var from = document.getElementById('time_from').value;
    var to   = document.getElementById('time_to').value;
    if (from || to) updateAvailTime();
    hitungDiskon();
});
</script>
@endpush
