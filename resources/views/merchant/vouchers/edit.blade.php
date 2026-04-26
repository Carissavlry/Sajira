@extends('layouts.merchant')
@section('title', 'Edit Voucher')

@section('content')
<div class="max-w-xl mx-auto px-4 py-6">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('merchant.vouchers.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
            </svg>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Edit Voucher</h1>
    </div>

    <form method="POST" action="{{ route('merchant.vouchers.update', $voucher) }}" class="space-y-4">
        @csrf @method('PATCH')

        {{-- Kode (readonly saat edit) --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kode Voucher</label>
            <input type="text" value="{{ $voucher->code }}" disabled
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-mono uppercase bg-gray-50 text-gray-400 cursor-not-allowed">
            <p class="text-xs text-gray-400 mt-1">Kode voucher tidak dapat diubah setelah dibuat.</p>
        </div>

        {{-- Deskripsi --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi (Opsional)</label>
            <input type="text" name="description" value="{{ old('description', $voucher->description) }}"
                   placeholder="Contoh: Diskon akhir pekan"
                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
        </div>

        {{-- Tipe & Nilai --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 space-y-3">
            <label class="block text-sm font-semibold text-gray-700">Tipe Diskon <span class="text-red-500">*</span></label>
            <div class="flex gap-3">
                <label class="flex-1 flex items-center gap-2 border-2 rounded-xl px-4 py-3 cursor-pointer transition
                              {{ old('type', $voucher->type) === 'percent' ? 'border-green-400 bg-green-50' : 'border-gray-200' }}">
                    <input type="radio" name="type" value="percent" class="accent-green-600"
                           {{ old('type', $voucher->type) === 'percent' ? 'checked' : '' }}
                           onchange="toggleDiskonType(this.value)">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Persentase (%)</p>
                        <p class="text-xs text-gray-400">Misal: diskon 20%</p>
                    </div>
                </label>
                <label class="flex-1 flex items-center gap-2 border-2 rounded-xl px-4 py-3 cursor-pointer transition
                              {{ old('type', $voucher->type) === 'nominal' ? 'border-green-400 bg-green-50' : 'border-gray-200' }}">
                    <input type="radio" name="type" value="nominal" class="accent-green-600"
                           {{ old('type', $voucher->type) === 'nominal' ? 'checked' : '' }}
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
                    <input type="number" name="value" value="{{ old('value', $voucher->value) }}" min="1"
                           id="value-input"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
                    <span id="value-suffix" class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-400"></span>
                </div>
                @error('value')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Max Discount (hanya untuk percent) --}}
            <div id="max-discount-wrap">
                <label class="block text-sm font-medium text-gray-700 mb-1">Maksimal Diskon (Rp)</label>
                <input type="number" name="max_discount" value="{{ old('max_discount', $voucher->max_discount) }}" min="1"
                       placeholder="Kosongkan jika tidak ada batas"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
                <p class="text-xs text-gray-400 mt-1">Contoh: diskon 20% tapi maks. Rp 10.000</p>
            </div>
        </div>

        {{-- Min Order & Max Uses --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 space-y-3">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Minimum Order (Rp)</label>
                <input type="number" name="min_order" value="{{ old('min_order', $voucher->min_order) }}" min="0"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
                @error('min_order')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Maksimal Penggunaan <span class="text-red-500">*</span></label>
                <input type="number" name="max_uses" value="{{ old('max_uses', $voucher->max_uses) }}" min="{{ $voucher->used_count ?? 1 }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-400">
                <p class="text-xs text-gray-400 mt-1">Sudah dipakai: {{ $voucher->used_count }}x — tidak bisa diset lebih kecil dari jumlah pemakaian.</p>
                @error('max_uses')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Masa Berlaku --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 space-y-3">
            <label class="block text-sm font-semibold text-gray-700">Masa Berlaku (Opsional)</label>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Mulai</label>
                    <input type="date" name="valid_from"
                           value="{{ old('valid_from', $voucher->valid_from?->format('Y-m-d')) }}"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Berakhir</label>
                    <input type="date" name="valid_until"
                           value="{{ old('valid_until', $voucher->valid_until?->format('Y-m-d')) }}"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-green-400">
                </div>
            </div>
        </div>

        <button type="submit"
            class="w-full bg-green-600 text-white py-3 rounded-2xl font-semibold text-sm hover:bg-green-700 transition">
            Simpan Perubahan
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
// Init pakai tipe dari database
toggleDiskonType('{{ old("type", $voucher->type) }}');
</script>
@endpush
@endsection
