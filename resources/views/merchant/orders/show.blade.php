@extends('layouts.merchant')
@section('title', 'Detail Pesanan')

@section('content')

<div class="mb-5">
    <a href="{{ route('merchant.orders.index') }}"
       class="inline-flex items-center gap-1.5 text-green-600 hover:underline text-sm font-medium">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
        </svg>
        Kembali ke Daftar Pesanan
    </a>
</div>

<div class="max-w-2xl space-y-4">

    {{-- ═══ HEADER ═══ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="font-mono text-xs text-gray-400 mb-1">{{ $order->order_number }}</p>
                <p class="text-lg font-bold text-gray-800">{{ $order->consumer->name }}</p>
                <p class="text-sm text-gray-500 mt-0.5">{{ $order->consumer->email }}</p>
                @if($order->consumer->phone)
                    <p class="text-sm text-gray-500">{{ $order->consumer->phone }}</p>
                @endif
                <p class="text-xs text-gray-400 mt-2">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            @php
                $statusConfig = match($order->status) {
                    'pending'    => ['bg-yellow-100 text-yellow-700',  'Menunggu'],
                    'paid'       => ['bg-blue-100 text-blue-700',      'Dibayar'],
                    'processing' => ['bg-purple-100 text-purple-700',  'Diproses'],
                    'shipped'    => ['bg-orange-100 text-orange-700',  'Dikirim'],
                    'completed'  => ['bg-green-100 text-green-700',    'Selesai'],
                    'cancelled'  => ['bg-red-100 text-red-700',        'Dibatalkan'],
                    default      => ['bg-gray-100 text-gray-700',      $order->status],
                };
            @endphp
            <span class="px-3 py-1.5 rounded-full text-xs font-semibold flex-shrink-0 {{ $statusConfig[0] }}">
                {{ $statusConfig[1] }}
            </span>
        </div>
    </div>

    {{-- ═══ ITEM PESANAN ═══ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 text-sm mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
            </svg>
            Item Pesanan
        </h3>
        <div class="space-y-2.5">
            @foreach($order->items as $item)
            <div class="flex justify-between items-center text-sm">
                <div class="flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center text-[10px] font-bold text-green-700 flex-shrink-0">
                        {{ $item->quantity }}
                    </span>
                    <span class="text-gray-700">{{ $item->prod_name }}</span>
                </div>
                <span class="font-semibold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        <div class="border-t border-gray-100 mt-4 pt-4 space-y-2">
            @php $subtotal = $order->items->sum('subtotal'); @endphp
            @if(($order->discount_amount ?? 0) > 0)
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185z"/>
                    </svg>
                    Diskon Voucher
                    @if($order->voucher)
                        <span class="bg-green-100 text-green-700 text-xs px-1.5 py-0.5 rounded font-mono">{{ $order->voucher->code }}</span>
                    @endif
                </span>
                <span class="text-green-600 font-semibold">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between items-center">
                <span class="text-sm font-semibold text-gray-600">Total Pembayaran</span>
                <span class="text-base font-bold text-green-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- ═══ INFO PENGIRIMAN ═══ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 text-sm mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
            </svg>
            Info Pengiriman & Pembayaran
        </h3>
        <div class="space-y-3 text-sm">
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-gray-500">Metode Pengambilan</span>
                <span class="font-medium text-gray-800">
                    {{ $order->deliv_mtd === 'delivery' ? 'Delivery' : 'Take-away' }}
                </span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-gray-500">Metode Pembayaran</span>
                <span class="font-medium text-gray-800">
                    {{ match($order->pay_mtd) {
                        'transfer'       => 'Transfer Bank',
                        'bayar_ditempat' => 'Bayar di Tempat',
                        'cod'            => 'COD (Bayar saat terima)',
                        default          => $order->pay_mtd,
                    } }}
                </span>
            </div>
            @if($order->deliv_addr)
            <div class="flex justify-between py-2 border-b border-gray-50">
                <span class="text-gray-500 flex-shrink-0">Alamat Pengiriman</span>
                <span class="font-medium text-gray-800 text-right max-w-xs">{{ $order->deliv_addr }}</span>
            </div>
            @endif
            @if($order->notes)
            <div class="flex justify-between py-2">
                <span class="text-gray-500 flex-shrink-0">Catatan</span>
                <span class="italic text-gray-600 text-right max-w-xs">{{ $order->notes }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Tombol Chat --}}
    <a href="{{ route('merchant.orders.chat', $order) }}"
       class="w-full flex items-center justify-center gap-2 bg-blue-500 text-white py-3 rounded-xl font-semibold hover:bg-blue-600 transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
        </svg>
        Chat dengan Consumer
    </a>

    {{-- ═══ KONFIRMASI PESANAN (pending, non-transfer) ═══ --}}
    @if($order->status === 'pending' && $order->pay_mtd !== 'transfer')
    <div class="bg-white rounded-2xl shadow-sm border border-yellow-200 p-5">
        <div class="flex items-start gap-3 mb-4">
            <div class="w-9 h-9 rounded-xl bg-yellow-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 text-sm">Konfirmasi Pesanan</h3>
                <p class="text-xs text-gray-500 mt-0.5">
                    Pesanan dengan metode
                    <strong>{{ $order->pay_mtd === 'cod' ? 'COD' : 'Bayar di Tempat' }}</strong>
                    menunggu konfirmasi Anda.
                </p>
            </div>
        </div>
        <form method="POST" action="{{ route('merchant.orders.confirmOrder', $order) }}" class="mb-3">
            @csrf
            <button type="submit"
                onclick="return confirm('Konfirmasi dan terima pesanan ini?')"
                class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                Terima Pesanan
            </button>
        </form>
        <button onclick="toggleRejectForm()"
            class="w-full bg-red-50 text-red-600 border border-red-200 py-3 rounded-xl font-semibold text-sm hover:bg-red-100 transition flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
            </svg>
            Tolak Pesanan
        </button>
        <div id="reject-order-form" class="hidden mt-3">
            <form method="POST" action="{{ route('merchant.orders.rejectOrder', $order) }}">
                @csrf
                <textarea name="rejection_note" rows="3"
                    placeholder="Alasan penolakan (wajib diisi)..."
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none"
                    required></textarea>
                <div class="flex gap-2 mt-2">
                    <button type="submit"
                        class="flex-1 bg-red-500 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-red-600 transition">
                        Kirim Penolakan
                    </button>
                    <button type="button" onclick="toggleRejectForm()"
                        class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- ═══ BUKTI TRANSFER ═══ --}}
    @if($order->pay_mtd === 'transfer')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 text-sm mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>
            </svg>
            Bukti Transfer
        </h3>
        @if($order->paymentProof)
            <div class="mb-4">
                <img src="{{ asset_url($order->paymentProof->proof_photo) }}"
                    class="w-full max-h-56 object-contain rounded-xl border border-gray-200 bg-gray-50 cursor-pointer"
                    onclick="openImageModal(this.src)">
                <p class="text-xs text-gray-400 mt-2">
                    Diunggah: {{ $order->paymentProof->uploaded_at->format('d M Y, H:i') }}
                </p>
            </div>
            @php
                $payBadge = match($order->paymentProof->payment_status) {
                    'pending'   => 'bg-yellow-100 text-yellow-700',
                    'confirmed' => 'bg-green-100 text-green-700',
                    'rejected'  => 'bg-red-100 text-red-700',
                    default     => 'bg-gray-100 text-gray-600',
                };
                $payLabel = match($order->paymentProof->payment_status) {
                    'pending'   => 'Menunggu Verifikasi',
                    'confirmed' => 'Pembayaran Dikonfirmasi',
                    'rejected'  => 'Pembayaran Ditolak',
                    default     => $order->paymentProof->payment_status,
                };
            @endphp
            <span class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $payBadge }}">
                {{ $payLabel }}
            </span>
            @if($order->paymentProof->payment_status === 'rejected' && $order->paymentProof->rejection_note)
                <div class="mt-3 bg-red-50 border border-red-100 rounded-xl px-4 py-3">
                    <p class="text-xs font-semibold text-red-600 mb-0.5">Alasan Penolakan</p>
                    <p class="text-sm text-red-500">{{ $order->paymentProof->rejection_note }}</p>
                </div>
            @endif
            @if($order->paymentProof->payment_status === 'pending')
                <form method="POST" action="{{ route('merchant.orders.confirmPayment', $order) }}" class="mt-4">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('Konfirmasi pembayaran ini?')"
                        class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        Konfirmasi Pembayaran
                    </button>
                </form>
                <button onclick="togglePayRejectForm()"
                    class="mt-2 w-full bg-red-50 text-red-600 border border-red-200 py-3 rounded-xl font-semibold text-sm hover:bg-red-100 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                    Tolak Pembayaran
                </button>
                <div id="pay-reject-form" class="hidden mt-3">
                    <form method="POST" action="{{ route('merchant.orders.rejectPayment', $order) }}">
                        @csrf
                        <textarea name="rejection_note" rows="3"
                            placeholder="Alasan penolakan (wajib diisi)..."
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none"
                            required></textarea>
                        <div class="flex gap-2 mt-2">
                            <button type="submit"
                                class="flex-1 bg-red-500 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-red-600 transition">
                                Kirim Penolakan
                            </button>
                            <button type="button" onclick="togglePayRejectForm()"
                                class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            @endif
            @if($order->paymentProof->payment_status === 'confirmed')
                <p class="mt-2 text-xs text-gray-400">
                    Dikonfirmasi: {{ $order->paymentProof->verified_at->format('d M Y, H:i') }}
                </p>
            @endif
        @else
            <div class="py-8 text-center">
                <div class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-400">Consumer belum mengunggah bukti transfer.</p>
            </div>
        @endif
    </div>
    @endif

    {{-- ═══ UPDATE STATUS ═══ --}}
    @if(!in_array($order->status, ['completed', 'cancelled', 'pending']))
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 text-sm mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
            </svg>
            Update Status Pesanan
        </h3>
        <form method="POST" action="{{ route('merchant.orders.updateStatus', $order) }}">
            @csrf
            @method('PATCH')
            @if($order->status === 'paid')
                <input type="hidden" name="status" value="processing">
                <button class="w-full bg-purple-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-purple-700 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1 0 12.728 0M12 3v9"/>
                    </svg>
                    Mulai Proses Pesanan
                </button>
            @elseif($order->status === 'processing')
                @if($order->deliv_mtd === 'takeaway')
                    <input type="hidden" name="status" value="completed">
                    <button class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        Tandai Selesai — Sudah Diambil
                    </button>
                @else
                    <input type="hidden" name="status" value="shipped">
                    <button class="w-full bg-orange-500 text-white py-3 rounded-xl font-semibold text-sm hover:bg-orange-600 transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                        </svg>
                        Tandai Sedang Dikirim
                    </button>
                @endif
            @elseif($order->status === 'shipped')
                <input type="hidden" name="status" value="completed">
                <button class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    Tandai Selesai — Sudah Diterima
                </button>
            @endif
        </form>
    </div>
    @endif

    {{-- ═══ ULASAN CONSUMER ═══ --}}
    @if($order->status === 'completed' && $order->review)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 text-sm mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
            Ulasan dari Consumer
        </h3>
        <div class="flex items-center gap-1 mb-3">
            @for($i = 1; $i <= 5; $i++)
                <svg class="w-5 h-5 {{ $i <= $order->review->rating ? 'text-yellow-400' : 'text-gray-200' }}"
                     fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            @endfor
            <span class="ml-1 text-sm font-semibold text-gray-700">{{ $order->review->rating }}/5</span>
        </div>
        @if($order->review->comment)
            <p class="text-sm text-gray-700 bg-gray-50 rounded-xl p-3 mb-3 leading-relaxed italic">
                "{{ $order->review->comment }}"
            </p>
        @else
            <p class="text-sm text-gray-400 italic mb-3">Consumer tidak meninggalkan komentar.</p>
        @endif
        <p class="text-xs text-gray-400 mb-4">
            {{ $order->review->created_at?->diffForHumans() ?? '-' }} oleh
            <span class="font-medium text-gray-600">{{ $order->consumer->name }}</span>
        </p>

        @if($order->review->hasReply())
            <div class="bg-green-50 border border-green-100 rounded-xl p-4 mb-3">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-green-700 uppercase tracking-wide">Balasan Anda</span>
                    <span class="text-xs text-gray-400">{{ $order->review->replied_at?->diffForHumans() ?? '-' }}</span>
                </div>
                <p class="text-sm text-gray-700">{{ $order->review->merchant_reply }}</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="toggleEditReply()"
                    class="text-xs text-gray-500 hover:text-gray-700 underline underline-offset-2">
                    Edit balasan
                </button>
                <form method="POST" action="{{ route('merchant.reviews.deleteReply', $order->review) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus balasan ini?')"
                        class="text-xs text-red-400 hover:text-red-600 underline underline-offset-2">
                        Hapus balasan
                    </button>
                </form>
            </div>
            <div id="edit-reply-form" class="hidden mt-3">
                <form method="POST" action="{{ route('merchant.reviews.reply', $order->review) }}">
                    @csrf
                    <textarea name="merchant_reply" rows="3"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 resize-none"
                        placeholder="Tulis balasan baru..." maxlength="500"
                        required>{{ $order->review->merchant_reply }}</textarea>
                    <div class="flex gap-2 mt-2">
                        <button type="submit"
                            class="flex-1 bg-green-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-green-700 transition">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="toggleEditReply()"
                            class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        @else
            <button onclick="toggleReplyForm()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-green-200 text-green-700 text-sm font-medium hover:bg-green-50 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 0 1 8 8v2M3 10l6 6m-6-6 6-6"/>
                </svg>
                Balas Ulasan
            </button>
            <div id="reply-form" class="hidden mt-3">
                <form method="POST" action="{{ route('merchant.reviews.reply', $order->review) }}">
                    @csrf
                    <textarea name="merchant_reply" rows="3" id="reply-textarea"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 resize-none"
                        placeholder="Tulis balasan... (maks 500 karakter)"
                        maxlength="500" required></textarea>
                    <p class="text-xs text-gray-400 mt-1 text-right"><span id="reply-count">0</span>/500</p>
                    <div class="flex gap-2 mt-2">
                        <button type="submit"
                            class="flex-1 bg-green-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-green-700 transition">
                            Kirim Balasan
                        </button>
                        <button type="button" onclick="toggleReplyForm()"
                            class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
    @elseif($order->status === 'completed' && !$order->review)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 flex items-center gap-3 text-gray-400">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/>
        </svg>
        <p class="text-sm">Consumer belum memberikan ulasan untuk pesanan ini.</p>
    </div>
    @endif

</div>

{{-- Modal Preview Gambar --}}
<div id="image-modal" class="fixed inset-0 bg-black/80 z-50 items-center justify-center p-4" style="display:none">
    <div class="relative max-w-2xl w-full">
        <button onclick="closeImageModal()"
            class="absolute -top-10 right-0 text-white/80 hover:text-white text-sm font-semibold flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
            </svg>
            Tutup
        </button>
        <img id="modal-image" src="" class="w-full rounded-2xl object-contain max-h-[80vh]">
    </div>
</div>

@endsection

@push('scripts')
<script>
function toggleRejectForm() {
    var el = document.getElementById('reject-order-form');
    el.classList.toggle('hidden');
}
function togglePayRejectForm() {
    var el = document.getElementById('pay-reject-form');
    el.classList.toggle('hidden');
}
function toggleReplyForm() {
    var el = document.getElementById('reply-form');
    el.classList.toggle('hidden');
}
function toggleEditReply() {
    var el = document.getElementById('edit-reply-form');
    if (el) el.classList.toggle('hidden');
}
function openImageModal(src) {
    document.getElementById('modal-image').src = src;
    document.getElementById('image-modal').style.display = 'flex';
}
function closeImageModal() {
    document.getElementById('image-modal').style.display = 'none';
}
document.getElementById('image-modal').addEventListener('click', function(e) {
    if (e.target === this) closeImageModal();
});
var replyTextarea = document.getElementById('reply-textarea');
var replyCounter  = document.getElementById('reply-count');
if (replyTextarea && replyCounter) {
    replyTextarea.addEventListener('input', function() {
        replyCounter.textContent = this.value.length;
    });
}
</script>
@endpush
