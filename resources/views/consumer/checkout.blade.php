@extends('layouts.app')
@section('title', 'Checkout')

@section('content')

<div class="max-w-2xl mx-auto px-4 py-6">

    <h1 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2"><svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg> Checkout</h1>

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-4 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @php
        $cartItems = $merchantCart['items'] ?? [];
        $total = collect($cartItems)->sum(fn($item) => $item['product']['disc_price'] * $item['qty']);
    @endphp

    <form method="POST" action="{{ route('consumer.checkout.store') }}" id="checkout-form">
        @csrf
        <input type="hidden" name="merchant_id" value="{{ $mid }}">
        <input type="hidden" id="merchant_lat" value="{{ $merchant->latitude }}">
        <input type="hidden" id="merchant_lng" value="{{ $merchant->longitude }}">
        <input type="hidden" id="merchant_radius" value="{{ $merchant->delivery_radius ?? 5 }}">
        {{-- Ringkasan Pesanan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
            <h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/></svg> {{ $merchant->store_name }}</h2>
            <div class="space-y-3">
                @foreach($cartItems as $pid => $item)
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-700">
                        {{ $item['product']['name'] }}
                        <span class="text-gray-400">={{ $item['qty'] }}</span>
                    </span>
                    <span class="font-medium">
                        Rp {{ number_format($item['product']['disc_price'] * $item['qty'], 0, ',', '.') }}
                    </span>
                </div>
                @endforeach
            </div>
            <div class="border-t border-gray-100 mt-3 pt-3 space-y-2">
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div id="discount-row" class="hidden flex justify-between items-center text-sm text-green-600">
                    <span>Diskon Voucher</span>
                    <span id="discount-amount">- Rp 0</span>
                </div>
                <div class="flex justify-between items-center pt-1 border-t border-gray-100">
                    <span class="font-semibold text-gray-800">Total Bayar</span>
                    <span class="text-xl font-bold text-green-600" id="final-total">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Metode Pengambilan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
            <h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg> Metode Pengambilan</h2>
            <div class="grid grid-cols-2 gap-3">
                <label id="label-takeaway" class="delivery-option border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-green-400 transition text-center {{ old('deliv_mtd') === 'takeaway' ? 'border-green-500 bg-green-50' : '' }}">
                <input type="radio" name="deliv_mtd" value="takeaway" class="hidden"
                    {{ old('deliv_mtd') === 'takeaway' ? 'checked' : '' }}>
                <div class="flex justify-center mb-2">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                        </svg>
                    </div>
                </div>
                <p class="font-medium text-sm">Take-away</p>
                <p class="text-xs text-gray-400">Ambil sendiri</p>
                <p class="text-xs text-green-600 font-medium mt-1" id="takeaway-distance"></p>
            </label>
            <label id="label-delivery" class="delivery-option border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-green-400 transition text-center {{ old('deliv_mtd') === 'delivery' ? 'border-green-500 bg-green-50' : '' }}">
                <input type="radio" name="deliv_mtd" value="delivery" class="hidden"
                    {{ old('deliv_mtd') === 'delivery' ? 'checked' : '' }}>
                <div class="flex justify-center mb-2">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                        </svg>
                    </div>
                </div>
                <p class="font-medium text-sm">Delivery</p>
                <p class="text-xs text-gray-400">Diantar ke alamat</p>
            </label>
            </div>
            @error('deliv_mtd')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror

            {{-- Alamat Delivery --}}
            <div id="delivery-address" class="mt-3 {{ old('deliv_mtd') === 'delivery' ? '' : 'hidden' }}">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengiriman</label>

                @if($addresses->isNotEmpty())
                {{-- Pilih dari alamat tersimpan --}}
                <div class="space-y-2 mb-3">
                    @foreach($addresses as $addr)
                    <label class="addr-option flex items-start gap-3 border-2 rounded-xl p-3 cursor-pointer transition
                        {{ $addr->is_default ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:border-green-300' }}">
                        <input type="radio" name="selected_address_id" value="{{ $addr->id }}"
                            class="mt-1 accent-green-600"
                            data-lat="{{ $addr->latitude }}"
                            data-lng="{{ $addr->longitude }}"
                            {{ $addr->is_default ? 'checked' : '' }}
                            onchange="fillAddress('{{ addslashes($addr->full_address ?? '') }}', '{{ $addr->latitude }}', '{{ $addr->longitude }}')">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-gray-800">{{ $addr->label ?? 'Alamat' }}</span>
                                @if($addr->is_default)
                                    <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Utama</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $addr->full_address ?? '-' }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
                @endif
                {{-- Distance Warning --}}
                <div id="distance-warning" class="hidden mb-3">
                    {{-- zona aman --}}
                    <div id="dist-ok" class="hidden flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <span id="dist-ok-text">Alamat dalam jangkauan pengiriman.</span>
                    </div>
                    {{-- zona jauh --}}
                    <div id="dist-warn" class="hidden flex items-center gap-2 bg-yellow-50 border border-yellow-300 text-yellow-800 rounded-xl px-4 py-3 text-sm">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                        </svg>
                        <span id="dist-warn-text">Alamat cukup jauh dari merchant. Pengiriman mungkin memakan waktu lebih lama.</span>
                    </div>
                    {{-- zona block --}}
                    <div id="dist-block" class="hidden flex items-center gap-2 bg-red-50 border border-red-300 text-red-700 rounded-xl px-4 py-3 text-sm">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                        </svg>
                        <span id="dist-block-text">Alamat terlalu jauh dari merchant. Delivery tidak tersedia untuk lokasi ini.</span>
                    </div>
                </div>
                {{-- Textarea alamat (auto-filled / manual) --}}
                <label class="block text-xs text-gray-500 mb-1">Detail Alamat Pengiriman</label>
                <textarea name="deliv_addr" id="deliv_addr_textarea" rows="2"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="Masukkan alamat lengkap pengiriman">{{ old('deliv_addr', $addresses->where('is_default', true)->first()?->full_address ?? '') }}</textarea>
                @error('deliv_addr')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Metode Pembayaran --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
            <h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg> Metode Pembayaran</h2>
            <div class="space-y-2" id="payment-options">
                <label class="payment-opt flex items-center gap-3 border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-green-400 transition {{ old('pay_mtd') === 'bayar_ditempat' ? 'border-green-500 bg-green-50' : '' }}" data-for="takeaway">
                    <input type="radio" name="pay_mtd" value="bayar_ditempat"
                           {{ old('pay_mtd') === 'bayar_ditempat' ? 'checked' : '' }}>
                    <div>
                        <p class="font-medium text-sm flex items-center gap-1.5"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125H15"/></svg> Bayar di Tempat</p>
                        <p class="text-xs text-gray-400">Bayar saat ambil pesanan</p>
                    </div>
                </label>
                <label class="payment-opt flex items-center gap-3 border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-green-400 transition {{ old('pay_mtd') === 'cod' ? 'border-green-500 bg-green-50' : '' }}" data-for="delivery">
                    <input type="radio" name="pay_mtd" value="cod"
                           {{ old('pay_mtd') === 'cod' ? 'checked' : '' }}>
                    <div>
                        <p class="font-medium text-sm flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                            </svg>
                            COD (Cash on Delivery)
                        </p>
                        <p class="text-xs text-gray-400">Bayar saat pesanan tiba</p>
                    </div>
                </label>
                <label class="payment-opt flex items-center gap-3 border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-green-400 transition {{ old('pay_mtd') === 'transfer' ? 'border-green-500 bg-green-50' : '' }}" data-for="both">
                    <input type="radio" name="pay_mtd" value="transfer"
                           {{ old('pay_mtd') === 'transfer' ? 'checked' : '' }}>
                    <div>
                        <p class="font-medium text-sm flex items-center gap-1.5"><svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg> Transfer Bank</p>
                        <p class="text-xs text-gray-400">Upload bukti setelah order</p>
                    </div>
                </label>
            </div>
            @error('pay_mtd')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Voucher --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
            <h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/>
                </svg>
                Voucher Diskon
            </h2>
            <div class="flex gap-2">
                <input type="text" id="voucher-input" placeholder="Masukkan kode voucher"
                    class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm uppercase focus:outline-none focus:border-green-400 font-mono tracking-wide"
                    oninput="this.value = this.value.toUpperCase()">
                <button type="button" onclick="applyVoucher()"
                        class="px-4 py-2.5 bg-green-600 text-white text-sm font-semibold rounded-xl hover:bg-green-700 transition">
                    Pakai
                </button>
            </div>
            <input type="hidden" name="voucher_code" id="voucher-code-hidden">

            {{-- Feedback voucher --}}
            <div id="voucher-feedback" class="hidden mt-3"></div>
        </div>

        {{-- Catatan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
            <h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg> Catatan (Opsional)</h2>
            <textarea name="notes" rows="2"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                placeholder="Contoh: tidak pakai sambal, tolong dibungkus rapi...">{{ old('notes') }}</textarea>
        </div>

        {{-- Submit --}}
        <button type="submit" id="submit-btn"
            class="w-full bg-green-600 text-white py-4 rounded-2xl font-bold text-lg hover:bg-green-700 transition">
            Pesan Sekarang
        </button>

    </form>
</div>

@push('scripts')
<script>
    // -- Voucher ------------------------------------------------
    const baseTotal = {{ $total }};
    const merchantId = '{{ $mid }}';
    let appliedDiscount = 0;

    function applyVoucher() {
        const code = document.getElementById('voucher-input').value.trim();
        const feedback = document.getElementById('voucher-feedback');

        if (!code) {
            showVoucherFeedback('error', 'Masukkan kode voucher terlebih dahulu.');
            return;
        }

        fetch('{{ route("consumer.voucher.check") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ code: code, merchant_id: merchantId, total: baseTotal })
        })
        .then(r => r.json())
        .then(data => {
            if (data.valid) {
                appliedDiscount = data.discount;
                document.getElementById('voucher-code-hidden').value = code;

                // Update UI total
                const finalTotal = Math.max(0, baseTotal - appliedDiscount);
                document.getElementById('discount-row').classList.remove('hidden');
                document.getElementById('discount-amount').textContent =
                    '- Rp ' + finalTotal < baseTotal
                    ? formatRp(appliedDiscount)
                    : formatRp(0);
                document.getElementById('discount-amount').textContent = '- Rp ' + formatRp(appliedDiscount);
                document.getElementById('final-total').textContent = 'Rp ' + formatRp(finalTotal);

                showVoucherFeedback('success', data.message);
            } else {
                // Reset diskon
                appliedDiscount = 0;
                document.getElementById('voucher-code-hidden').value = '';
                document.getElementById('discount-row').classList.add('hidden');
                document.getElementById('final-total').textContent = 'Rp ' + formatRp(baseTotal);
                showVoucherFeedback('error', data.message);
            }
        })
        .catch(() => showVoucherFeedback('error', 'Gagal menghubungi server. Coba lagi.'));
    }

    function showVoucherFeedback(type, msg) {
        const el = document.getElementById('voucher-feedback');
        el.classList.remove('hidden');
        if (type === 'success') {
            el.innerHTML = `<div class="flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <span>${msg}</span>
            </div>`;
        } else {
            el.innerHTML = `<div class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                <span>${msg}</span>
            </div>`;
        }
    }

    function formatRp(num) {
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    // -- Haversine ----------------------------------------------
    function haversine(lat1, lng1, lat2, lng2) {
        const R = 6371; // km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLng = (lng2 - lng1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2)
                + Math.cos(lat1 * Math.PI / 180)
                * Math.cos(lat2 * Math.PI / 180)
                * Math.sin(dLng/2) * Math.sin(dLng/2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    // -- Check jarak & tampilkan warning ------------------------
    function checkDistance(addrLat, addrLng) {
        const mLat   = parseFloat(document.getElementById('merchant_lat').value);
        const mLng   = parseFloat(document.getElementById('merchant_lng').value);
        const radius = parseFloat(document.getElementById('merchant_radius').value) || 5;

        const warnBox   = document.getElementById('distance-warning');
        const distOk    = document.getElementById('dist-ok');
        const distWarn  = document.getElementById('dist-warn');
        const distBlock = document.getElementById('dist-block');
        const submitBtn = document.getElementById('submit-btn');

        // Sembunyikan semua dulu
        [distOk, distWarn, distBlock].forEach(el => el.classList.add('hidden'));

        if (!addrLat || !addrLng || isNaN(mLat) || isNaN(mLng)) {
            warnBox.classList.add('hidden');
            return;
        }

        const isTakeaway = document.querySelector('input[name="deliv_mtd"]:checked')?.value === 'takeaway';
        const dist = haversine(mLat, mLng, addrLat, addrLng);
        const distText = dist < 1
            ? (dist * 1000).toFixed(0) + ' m'
            : dist.toFixed(1) + ' km';

        warnBox.classList.remove('hidden');

        if (dist <= radius) {
            // Zona aman
            distOk.classList.remove('hidden');
            const isTakeaway = document.querySelector('input[name="deliv_mtd"]:checked')?.value === 'takeaway';
            document.getElementById('dist-ok-text').textContent = isTakeaway
                ? `Jarak yang kamu tempuh ke merchant: ${distText}.`
                : `Alamat dalam jangkauan pengiriman (${distText} dari merchant, maks. ${radius} km).`;
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');

        } else if (dist <= radius + 5) {
            // Zona jauh � warning tapi boleh lanjut
            distWarn.classList.remove('hidden');
            document.getElementById('dist-warn-text').textContent = isTakeaway
                ? `Jarak yang kamu tempuh ke merchant: ${distText}. Cukup jauh, siapkan transportasi.`
                : `Alamat cukup jauh dari merchant (${distText}). Radius normal ${radius} km.`;
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');

        } else {
            // Zona terlalu jauh � block submit
            distBlock.classList.remove('hidden');
            document.getElementById('dist-block-text').textContent = isTakeaway
                ? `Jarak terlalu jauh (${distText}). Pertimbangkan alamat lain yang lebih dekat.`
                : `Alamat terlalu jauh (${distText} dari merchant, maks. ${radius + 5} km). Pilih alamat lain atau gunakan take-away.`;
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }

    // -- fillAddress: dipanggil saat user pilih alamat ----------
    function fillAddress(text, lat, lng) {
        const ta = document.getElementById('deliv_addr_textarea');
        if (ta) ta.value = text;

        // Update visual border
        document.querySelectorAll('.addr-option').forEach(function(el) {
            const radio = el.querySelector('input[type="radio"]');
            if (radio && radio.checked) {
                el.classList.add('border-green-500', 'bg-green-50');
                el.classList.remove('border-gray-200');
            } else {
                el.classList.remove('border-green-500', 'bg-green-50');
                el.classList.add('border-gray-200');
            }
        });

        // Cek jarak jika delivery aktif
        const delivMethod = document.querySelector('input[name="deliv_mtd"]:checked');
        if (delivMethod && (delivMethod.value === 'delivery' || delivMethod.value === 'takeaway')) {
            checkDistance(parseFloat(lat), parseFloat(lng));
        }
    }
document.addEventListener('DOMContentLoaded', function () {

    // ── Init: sembunyikan opsi yang tidak relevan saat load ──
    const currentDeliv = document.querySelector('input[name="deliv_mtd"]:checked');
    applyDeliveryMethod(currentDeliv ? currentDeliv.value : 'takeaway');

    // ── Klik label metode pengambilan ──
    document.querySelectorAll('.delivery-option').forEach(function (label) {
        label.addEventListener('click', function () {
            const radio = this.querySelector('input[type="radio"]');
            if (!radio) return;
            radio.checked = true;

            // Reset semua label
            document.querySelectorAll('.delivery-option').forEach(function (l) {
                l.classList.remove('border-green-500', 'bg-green-50');
                l.classList.add('border-gray-200');
            });
            // Aktifkan label yang dipilih
            this.classList.add('border-green-500', 'bg-green-50');
            this.classList.remove('border-gray-200');

            applyDeliveryMethod(radio.value);
        });
    });

    // ── Klik label metode pembayaran ──
    document.querySelectorAll('.payment-opt').forEach(function (label) {
        label.addEventListener('click', function () {
            document.querySelectorAll('.payment-opt').forEach(function (l) {
                l.classList.remove('border-green-500', 'bg-green-50');
                l.classList.add('border-gray-200');
            });
            this.classList.add('border-green-500', 'bg-green-50');
            this.classList.remove('border-gray-200');
        });
    });

    // ── Submit form — proteksi double submit yang benar ──
    const form = document.getElementById('checkout-form');
    const btn  = document.getElementById('submit-btn');

    form.addEventListener('submit', function (e) {

        // Validasi: metode pengambilan harus dipilih
        const delivMtd = form.querySelector('input[name="deliv_mtd"]:checked');
        if (!delivMtd) {
            e.preventDefault();
            alert('Pilih metode pengambilan terlebih dahulu.');
            return;
        }

        // Validasi: metode pembayaran harus dipilih
        const payMtd = form.querySelector('input[name="pay_mtd"]:checked');
        if (!payMtd) {
            e.preventDefault();
            alert('Pilih metode pembayaran terlebih dahulu.');
            return;
        }

        // Validasi: jika delivery, cek metode bayar yang visible
        if (delivMtd.value === 'delivery') {
            const delivAddr = form.querySelector('textarea[name="deliv_addr"]');
            if (delivAddr && !delivAddr.value.trim()) {
                e.preventDefault();
                alert('Masukkan alamat pengiriman terlebih dahulu.');
                return;
            }
        }

        // Semua valid — disable tombol SETELAH validasi lulus
        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin inline w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg> Memproses...';
        btn.classList.add('opacity-70', 'cursor-not-allowed');

        // Safety fallback: re-enable setelah 15 detik jika server error
        setTimeout(function () {
            btn.disabled = false;
            btn.textContent = 'Pesan Sekarang';
            btn.classList.remove('opacity-70', 'cursor-not-allowed');
        }, 15000);
    });

    // ── Fungsi apply metode pengiriman ──
    function applyDeliveryMethod(method) {
    const addrDiv = document.getElementById('delivery-address');

    if (addrDiv) {
        addrDiv.classList.toggle('hidden', method !== 'delivery' && method !== 'takeaway');

        if (method === 'delivery' || method === 'takeaway') {
            const checkedAddr = document.querySelector('input[name="selected_address_id"]:checked');
            if (checkedAddr) {
                const lat = checkedAddr.dataset.lat;
                const lng = checkedAddr.dataset.lng;
                checkDistance(parseFloat(lat), parseFloat(lng));
            }
        } else {
            document.getElementById('distance-warning')?.classList.add('hidden');
            const submitBtn = document.getElementById('submit-btn');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
    }

    // Filter opsi pembayaran
    document.querySelectorAll('.payment-opt').forEach(function (el) {
        const forAttr = el.dataset.for;
        const radio   = el.querySelector('input[type="radio"]');
        const visible = !method || forAttr === 'both' || forAttr === method;
        el.classList.toggle('hidden', !visible);
        if (!visible && radio) radio.checked = false;
    });
}
});
</script>
@endpush

@endsection


