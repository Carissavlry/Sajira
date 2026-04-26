@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('content')

<div class="mb-5">
    <a href="{{ route('admin.orders.index') }}"
       class="inline-flex items-center gap-1.5 text-green-600 hover:underline text-sm font-medium">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
        </svg>
        Kembali ke Monitor Pesanan
    </a>
</div>

@php
    $statusBadge = match($order->status) {
        'pending'    => ['bg-yellow-100 text-yellow-700', 'Menunggu'],
        'paid'       => ['bg-blue-100 text-blue-700',     'Dibayar'],
        'processing' => ['bg-purple-100 text-purple-700', 'Diproses'],
        'shipped'    => ['bg-orange-100 text-orange-700', 'Sedang Dikirim'],
        'completed'  => ['bg-green-100 text-green-700',   'Selesai'],
        'cancelled'  => ['bg-red-100 text-red-700',       'Dibatalkan'],
        default      => ['bg-gray-100 text-gray-600',     $order->status],
    };
    $proof = $order->paymentProof;
@endphp

{{-- Header Order --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-1 flex-wrap">
                <h2 class="text-lg font-bold text-gray-800 font-mono">{{ $order->order_number }}</h2>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusBadge[0] }}">
                    {{ $statusBadge[1] }}
                </span>
                {{-- Info saja, tidak ada tombol aksi --}}
                @if($proof && $proof->isPending() && $order->pay_mtd === 'transfer')
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                        </svg>
                        Menunggu Verifikasi Merchant
                    </span>
                @endif
            </div>
            <p class="text-sm text-gray-500">
                Dipesan {{ $order->created_at->locale('id')->isoFormat('dddd, D MMMM YYYY · HH:mm') }}
            </p>
        </div>
        {{-- Info read-only: tidak ada tombol aksi di sini --}}
        <div class="flex-shrink-0">
            <span class="text-xs text-gray-400 bg-gray-100 px-3 py-1.5 rounded-xl font-medium flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                </svg>
                Mode Monitoring
            </span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Kolom Kiri (2/3) --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Item Pesanan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800 text-sm">Item Pesanan</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $order->items->count() }} produk</p>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($order->items as $item)
                <div class="px-5 py-4 flex items-center gap-4">
                    @if(isset($item->product) && $item->product && $item->product->photo)
                        <img src="{{ asset_url($item->product->photo) }}"
                             class="w-14 h-14 rounded-xl object-cover flex-shrink-0">
                    @else
                        <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5"/>
                            </svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800">{{ $item->prod_name ?? '-' }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            Rp {{ number_format($item->price_order, 0, ',', '.') }} × {{ $item->quantity }}
                        </p>
                    </div>
                    <p class="font-bold text-gray-800 flex-shrink-0">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </p>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-gray-400 text-sm">Tidak ada item</div>
                @endforelse
            </div>
            <div class="px-5 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-gray-700">Total Pembayaran</span>
                    <span class="text-lg font-bold text-green-600">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Bukti Transfer (READ ONLY - admin hanya monitoring) --}}
        @if($order->pay_mtd === 'transfer')
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-gray-800 text-sm">Bukti Transfer</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Diverifikasi oleh Merchant</p>
                </div>
                @if($proof)
                    @if($proof->isPending())
                        <span class="px-2.5 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold">
                            Menunggu Verifikasi
                        </span>
                    @elseif($proof->isConfirmed())
                        <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                            </svg>
                            Terverifikasi oleh Merchant
                        </span>
                    @elseif($proof->isRejected())
                        <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                            Ditolak oleh Merchant
                        </span>
                    @endif
                @else
                    <span class="px-2.5 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-semibold">
                        Belum Diupload
                    </span>
                @endif
            </div>
            <div class="p-5">
                @if($proof && $proof->proof_photo)
                    <div class="relative inline-block mb-4">
                        <img src="{{ asset_url($proof->proof_photo) }}"
                             alt="Bukti Transfer"
                             class="max-w-full max-h-72 rounded-xl border border-gray-200 object-contain cursor-pointer hover:opacity-90 transition"
                             onclick="openImageModal(this.src)">
                        <a href="{{ asset_url($proof->proof_photo) }}" target="_blank"
                           class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm px-2.5 py-1 rounded-lg text-xs font-semibold text-gray-700 hover:bg-white transition flex items-center gap-1 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                            </svg>
                            Buka Asli
                        </a>
                    </div>

                    @if($proof->isConfirmed() && $proof->verified_at)
                    <div class="bg-green-50 border border-green-100 rounded-xl p-3 text-xs text-green-700">
                        <p class="font-semibold flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                            </svg>
                            Dikonfirmasi oleh Merchant
                        </p>
                        <p class="mt-0.5 text-green-600">{{ $proof->verified_at->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</p>
                    </div>
                    @elseif($proof->isRejected())
                    <div class="bg-red-50 border border-red-100 rounded-xl p-3 text-xs text-red-700">
                        <p class="font-semibold flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                            Ditolak oleh Merchant
                        </p>
                        @if($proof->rejection_note)
                            <p class="mt-1 text-red-600">Alasan: {{ $proof->rejection_note }}</p>
                        @endif
                        @if($proof->verified_at)
                            <p class="mt-0.5 text-red-400">{{ $proof->verified_at->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</p>
                        @endif
                    </div>
                    @endif

                    {{-- INFO BOX: Admin tidak bisa aksi, hanya monitoring --}}
                    @if($proof->isPending())
                    <div class="mt-4 bg-blue-50 border border-blue-100 rounded-xl p-3 flex items-start gap-2">
                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                        </svg>
                        <p class="text-xs text-blue-700">
                            <span class="font-semibold">Verifikasi dilakukan oleh Merchant.</span>
                            Admin hanya memantau status pembayaran. Merchant akan mengkonfirmasi atau menolak bukti transfer ini.
                        </p>
                    </div>
                    @endif

                @else
                    <div class="py-8 text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-2 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                        </svg>
                        <p class="text-sm font-medium">Bukti transfer belum diupload</p>
                        <p class="text-xs mt-1">Consumer belum mengunggah bukti pembayaran</p>
                    </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Timeline Status --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800 text-sm">Timeline Status</h3>
            </div>
            <div class="p-5">
                @php
                    $timeline = [
                        ['status' => 'pending',    'label' => 'Pesanan Dibuat',           'desc' => 'Order masuk ke sistem'],
                        ['status' => 'paid',       'label' => 'Bukti Transfer Diupload',  'desc' => 'Consumer upload bukti bayar'],
                        ['status' => 'processing', 'label' => 'Pembayaran Dikonfirmasi',  'desc' => 'Merchant verifikasi pembayaran'],
                        ['status' => 'shipped',    'label' => 'Sedang Diproses/Dikirim', 'desc' => 'Merchant memproses pesanan'],
                        ['status' => 'completed',  'label' => 'Pesanan Selesai',          'desc' => 'Order selesai'],
                    ];
                    $statusOrder = ['pending', 'paid', 'processing', 'shipped', 'completed'];
                    $currentIdx  = array_search($order->status, $statusOrder);
                @endphp

                @if($order->status === 'cancelled')
                    <div class="flex items-center gap-3 p-4 bg-red-50 rounded-xl border border-red-100">
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-red-700 text-sm">Pesanan Dibatalkan</p>
                            @if($order->cancelled_at)
                                <p class="text-xs text-red-400 mt-0.5">
                                    {{ $order->cancelled_at->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="space-y-0">
                        @foreach($timeline as $idx => $step)
                        @php
                            $isDone    = $currentIdx !== false && $idx <= $currentIdx;
                            $isCurrent = $currentIdx !== false && $idx === $currentIdx;
                            $isLast    = $idx === count($timeline) - 1;
                        @endphp
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center flex-shrink-0">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center
                                    {{ $isCurrent ? 'bg-green-500' : ($isDone ? 'bg-green-100' : 'bg-gray-100') }}">
                                    @if($isCurrent)
                                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                        </svg>
                                    @elseif($isDone)
                                        <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                        </svg>
                                    @else
                                        <span class="w-2.5 h-2.5 rounded-full bg-gray-300"></span>
                                    @endif
                                </div>
                                @if(!$isLast)
                                    <div class="w-0.5 flex-1 min-h-8 {{ $isDone && !$isCurrent ? 'bg-green-200' : 'bg-gray-100' }} my-1"></div>
                                @endif
                            </div>
                            <div class="pb-6 {{ $isLast ? 'pb-0' : '' }} pt-0.5">
                                <p class="text-sm font-semibold {{ $isDone ? 'text-gray-800' : 'text-gray-400' }}">
                                    {{ $step['label'] }}
                                </p>
                                <p class="text-xs {{ $isCurrent ? 'text-green-600 font-medium' : 'text-gray-400' }} mt-0.5">
                                    {{ $isCurrent ? 'Status saat ini' : $step['desc'] }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- Kolom Kanan (1/3) --}}
    <div class="space-y-5">

        {{-- Info Pembeli --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-800 text-sm mb-4">Info Pembeli</h3>
            <div class="flex items-center gap-3 mb-4">
                @if($order->consumer && $order->consumer->photo)
                    <img src="{{ Storage::url($order->consumer->photo) }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                @else
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm flex-shrink-0">
                        {{ strtoupper(substr($order->consumer->name ?? 'U', 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="font-semibold text-gray-800 text-sm">{{ $order->consumer->name ?? '-' }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ $order->consumer->email ?? '-' }}</p>
                </div>
            </div>
            <div class="text-sm space-y-0">
                <div class="flex justify-between py-2.5 border-t border-gray-50">
                    <span class="text-gray-500">No. HP</span>
                    <span class="font-medium text-gray-700">{{ $order->consumer->phone ?? '-' }}</span>
                </div>
                @if($order->consumer)
                <div class="flex justify-between py-2.5 border-t border-gray-50">
                    <span class="text-gray-500">Profil</span>
                    <a href="{{ route('admin.consumers.show', $order->consumer) }}"
                       class="text-green-600 hover:underline text-xs font-semibold">Lihat Detail →</a>
                </div>
                @endif
            </div>
        </div>

        {{-- Info Toko --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-800 text-sm mb-4">Info Toko</h3>
            <div class="flex items-center gap-3 mb-4">
                @if($order->merchant && $order->merchant->photo)
                    <img src="{{ asset_url($order->merchant->photo) }}"
                         class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                @else
                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/>
                        </svg>
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="font-semibold text-gray-800 text-sm">{{ $order->merchant->store_name ?? '-' }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ $order->merchant->address ?? '' }}</p>
                </div>
            </div>
            @if($order->merchant)
            <a href="{{ route('admin.merchants.show', $order->merchant) }}"
               class="block w-full text-center px-3 py-2 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                Lihat Detail Toko
            </a>
            @endif
        </div>

        {{-- Pengiriman & Pembayaran --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-800 text-sm mb-4">Pengiriman & Pembayaran</h3>
            <div class="text-sm space-y-0">
                <div class="flex items-center justify-between py-2.5 border-t border-gray-50">
                    <span class="text-gray-500">Pengiriman</span>
                    <span class="font-semibold text-gray-800">
                        {{ $order->deliv_mtd === 'delivery' ? 'Delivery' : 'Take-away' }}
                    </span>
                </div>
                <div class="flex items-center justify-between py-2.5 border-t border-gray-50">
                    <span class="text-gray-500">Pembayaran</span>
                    <span class="font-semibold text-gray-800">
                        {{ match($order->pay_mtd) {
                            'transfer'       => 'Transfer Bank',
                            'cod'            => 'COD',
                            'bayar_ditempat' => 'Bayar di Tempat',
                            default          => $order->pay_mtd,
                        } }}
                    </span>
                </div>
                @if($order->deliv_mtd === 'delivery' && $order->deliv_addr)
                <div class="py-2.5 border-t border-gray-50">
                    <p class="text-gray-500 mb-1">Alamat Pengiriman</p>
                    <p class="text-gray-700 text-xs leading-relaxed">{{ $order->deliv_addr }}</p>
                </div>
                @endif
                @if($order->notes)
                <div class="py-2.5 border-t border-gray-50">
                    <p class="text-gray-500 mb-1">Catatan</p>
                    <p class="text-gray-700 text-xs leading-relaxed">{{ $order->notes }}</p>
                </div>
                @endif
                <div class="flex items-center justify-between py-2.5 border-t border-gray-50">
                    <span class="text-gray-500">Total</span>
                    <span class="font-bold text-green-600 text-base">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Waktu --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-800 text-sm mb-4">Waktu</h3>
            <div class="text-sm space-y-0">
                <div class="py-2.5 border-t border-gray-50">
                    <p class="text-gray-500 text-xs">Dibuat</p>
                    <p class="font-medium text-gray-800 mt-0.5">
                        {{ $order->created_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}
                    </p>
                </div>
                @if($proof && $proof->uploaded_at)
                <div class="py-2.5 border-t border-gray-50">
                    <p class="text-gray-500 text-xs">Bukti Diupload</p>
                    <p class="font-medium text-gray-800 mt-0.5">
                        {{ $proof->uploaded_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}
                    </p>
                </div>
                @endif
                @if($order->pay_verified_at)
                <div class="py-2.5 border-t border-gray-50">
                    <p class="text-gray-500 text-xs">Pembayaran Dikonfirmasi</p>
                    <p class="font-medium text-green-600 mt-0.5">
                        {{ $order->pay_verified_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}
                    </p>
                </div>
                @endif
                @if($order->cancelled_at)
                <div class="py-2.5 border-t border-gray-50">
                    <p class="text-gray-500 text-xs">Dibatalkan</p>
                    <p class="font-medium text-red-600 mt-0.5">
                        {{ $order->cancelled_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}
                    </p>
                </div>
                @endif
            </div>
        </div>

    </div>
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
</script>
@endpush
