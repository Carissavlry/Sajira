@extends('layouts.merchant')
@section('title', 'Buat Voucher')

@section('content')
<div class="max-w-xl mx-auto px-4 py-6">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('merchant.vouchers.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
            </svg>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Buat Voucher Baru</h1>
    </div>

    <form method="POST" action="{{ route('merchant.vouchers.store') }}" class="space-y-4">
        @csrf

        {{-- Kode --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Voucher <span class="text-red-500">*</span></label>
            <input type="text" name="code" value="{{ old('code') }}"
                   placeholder="Contoh: HEMAT20"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-mono uppercase focus:outline-none focus:border-green-400"
                   oninput="this.value = this.value.toUpperCase()">
            <p class="text-xs text-gray-400 mt-1">Hanya huruf kapital, angka, strip (-) dan underscore (_)</p>
            @error('code')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Deskripsi --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi (Opsional)</label>
            <input type="text" name="description" value="{{ old('description') }}"
                   placeholder="Contoh: Diskon akhir pekan"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
        </div>

        {{-- Tipe & Nilai --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 space-y-3">
            <label class="block text-sm font-semibold text-gray-700">Tipe Diskon <span class="text-red-500">*</span></label>
            <div class="flex gap-3">
                <label class="flex-1 flex items-center gap-2 border-2 rounded-xl px-4 py-3 cursor-pointer transition
                              {{ old('type') === 'percent' ? 'border-green-400 bg-green-50' : 'border-gray-200' }}">
                    <input type="radio" name="type" value="percent" class="accent-green-600"
                           {{ old('type', 'percent') === 'percent' ? 'checked' : '' }}
                           onchange="toggleDiskonType(this.value)">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Persentase (%)</p>
                        <p class="text-xs text-gray-400">Misal: diskon 20%</p>
                    </div>
                </label>
                <label class="flex-1 flex items-center gap-2 border-2 rounded-xl px-4 py-3 cursor-pointer transition
                              {{ old('type') === 'nominal' ? 'border-green-400 bg-green-50' : 'border-gray-200' }}">
                    <input type="radio" name="type" value="nominal" class="accent-green-600"
                           {{ old('type') === 'nominal' ? 'checked' : '' }}
                           onchange="toggleDiskonType(this.value)">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Nominal (Rp)</p>
                        <p class="text-xs text-gray-400">Misal: diskon Rp 5.000</p>
                    </div>
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span id="value-prefix" class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-400"></span>
                    <input type="number" name="value" value="{{ old('value') }}" min="1"
                           id="value-input"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
                    <span id="value-suffix" class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-400">%</span>
                </div>
                @error('value')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Max Discount (hanya untuk percent) --}}
            <div id="max-discount-wrap">
                <label class="block text-sm font-medium text-gray-700 mb-1">Maksimal Diskon (Rp)</label>
                <input type="number" name="max_discount" value="{{ old('max_discount') }}" min="1"
                       placeholder="Kosongkan jika tidak ada batas"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
                <p class="text-xs text-gray-400 mt-1">Contoh: diskon 20% tapi maks. Rp 10.000</p>
            </div>
        </div>

        {{-- Min Order & Max Uses --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 space-y-3">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Minimum Order (Rp)</label>
                <input type="number" name="min_order" value="{{ old('min_order', 0) }}" min="0"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
                @error('min_order')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Maksimal Penggunaan <span class="text-red-500">*</span></label>
                <input type="number" name="max_uses" value="{{ old('max_uses', 1) }}" min="1"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
                @error('max_uses')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Masa Berlaku --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 space-y-3">
            <label class="block text-sm font-semibold text-gray-700">Masa Berlaku (Opsional)</label>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Mulai</label>
                    <input type="date" name="valid_from" value="{{ old('valid_from') }}"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Berakhir</label>
                    <input type="date" name="valid_until" value="{{ old('valid_until') }}"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
            </div>
        </div>

        <button type="submit"
            class="w-full bg-green-600 text-white py-3 rounded-2xl font-semibold text-sm hover:bg-green-700 transition">
            Buat Voucher
        </button>
    </form>
</div>

@push('scripts')
<script>
function toggleDiskonType(type) {
    const suffix = document.getElementById('value-suffix');
    const maxWrap = document.getElementById('max-discount-wrap');
    if (type === 'percent') {
        suffix.textContent = '%';
        maxWrap.classList.remove('hidden');
    } else {
        suffix.textContent = 'Rp';
        maxWrap.classList.add('hidden');
    }
}
// Init
toggleDiskonType('{{ old("type", "percent") }}');
</script>
@endpush
@endsection
