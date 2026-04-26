@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('consumer.orders.index') }}"
           class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition flex-shrink-0">
            <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-lg font-bold text-gray-800">Detail Pesanan</h1>
            <p class="font-mono text-xs text-gray-400">{{ $order->order_number }}</p>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 mb-4 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 mb-4 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Status Badge --}}
    @php
        $statusConfig = match($order->status) {
            'pending'    => ['bg-yellow-100 text-yellow-700 border-yellow-200',  'Menunggu Konfirmasi'],
            'paid'       => ['bg-blue-100 text-blue-700 border-blue-200',        'Menunggu Verifikasi Transfer'],
            'processing' => ['bg-purple-100 text-purple-700 border-purple-200',  'Sedang Diproses'],
            'shipped'    => ['bg-orange-100 text-orange-700 border-orange-200',  'Sedang Dikirim'],
            'completed'  => ['bg-green-100 text-green-700 border-green-200',     'Selesai'],
            'cancelled'  => ['bg-red-100 text-red-700 border-red-200',           'Dibatalkan'],
            default      => ['bg-gray-100 text-gray-700 border-gray-200',        $order->status],
        };
        $isTransfer = $order->pay_mtd === 'transfer';
        $isTakeaway = $order->deliv_mtd === 'takeaway';
        $isCOD      = $order->pay_mtd === 'cod';
    @endphp

    {{-- Timeline Status --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
                </svg>
                Status Pesanan
            </h2>
            <span class="px-3 py-1.5 rounded-full text-xs font-semibold border {{ $statusConfig[0] }}">
                {{ $statusConfig[1] }}
            </span>
        </div>

        @if($order->isCancelled())
            <div class="bg-red-50 border border-red-100 rounded-2xl p-5 text-center">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </div>
                <p class="text-red-700 font-semibold">Pesanan Dibatalkan</p>
                @if($order->cancelled_at)
                    <p class="text-xs text-red-400 mt-1">{{ $order->cancelled_at->format('d M Y, H:i') }}</p>
                @endif
                @if($order->refund_status === 'pending')
                    <div class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/></svg>
                        Refund sedang diproses admin
                    </div>
                @endif
            </div>
        @else
            @php
                if ($isTransfer) {
                    $steps = [
                        ['key' => 'pending',    'label' => 'Pesanan Dibuat',          'desc' => 'Pesanan masuk ke sistem'],
                        ['key' => 'paid',       'label' => 'Pembayaran Dikonfirmasi', 'desc' => 'Transfer terverifikasi merchant'],
                        ['key' => 'processing', 'label' => 'Sedang Diproses',         'desc' => 'Merchant menyiapkan pesanan'],
                    ];
                    if (!$isTakeaway) {
                        $steps[] = ['key' => 'shipped', 'label' => 'Sedang Dikirim', 'desc' => 'Pesanan dalam perjalanan'];
                    }
                    $steps[] = ['key' => 'completed', 'label' => 'Selesai', 'desc' => 'Pesanan diterima'];
                } elseif ($isTakeaway) {
                    $steps = [
                        ['key' => 'pending',    'label' => 'Pesanan Dibuat',   'desc' => 'Pesanan masuk ke sistem'],
                        ['key' => 'processing', 'label' => 'Sedang Diproses',  'desc' => 'Merchant menyiapkan pesanan'],
                        ['key' => 'completed',  'label' => 'Selesai',          'desc' => 'Pesanan diambil & dibayar'],
                    ];
                } else {
                    $steps = [
                        ['key' => 'pending',    'label' => 'Pesanan Dibuat',   'desc' => 'Pesanan masuk ke sistem'],
                        ['key' => 'processing', 'label' => 'Sedang Diproses',  'desc' => 'Merchant menyiapkan pesanan'],
                        ['key' => 'shipped',    'label' => 'Sedang Dikirim',   'desc' => 'Pesanan dalam perjalanan'],
                        ['key' => 'completed',  'label' => 'Selesai',          'desc' => 'Pesanan diterima & dibayar COD'],
                    ];
                }
                $statusOrder = ['pending' => 0, 'paid' => 1, 'processing' => 2, 'shipped' => 3, 'completed' => 4];
                $currentIndex = $statusOrder[$order->status] ?? 0;
            @endphp

            <div class="space-y-0">
                @foreach($steps as $i => $step)
                @php
                    $globalIndex = $statusOrder[$step['key']] ?? $i;
                    $isDone      = $currentIndex >= $globalIndex;
                    $isCurrent   = $currentIndex === $globalIndex;
                @endphp
                <div class="flex items-start gap-4">
                    <div class="flex flex-col items-center flex-shrink-0">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center
                            {{ $isDone ? 'bg-green-500' : 'bg-gray-100' }}
                            {{ $isCurrent ? 'ring-4 ring-green-100' : '' }}">
                            @if($isDone)
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                </svg>
                            @else
                                <div class="w-2.5 h-2.5 rounded-full bg-gray-300"></div>
                            @endif
                        </div>
                        @if(!$loop->last)
                            <div class="w-0.5 h-8 mt-1 {{ $isDone ? 'bg-green-400' : 'bg-gray-200' }}"></div>
                        @endif
                    </div>
                    <div class="pb-4 pt-1.5 min-w-0 flex-1">
                        <p class="font-semibold text-sm {{ $isDone ? 'text-gray-800' : 'text-gray-400' }}">
                            {{ $step['label'] }}
                            @if($isCurrent && $order->status !== 'completed')
                                <span class="ml-1.5 inline-flex items-center gap-1 px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                    Sekarang
                                </span>
                            @endif
                        </p>
                        <p class="text-xs {{ $isDone ? 'text-gray-400' : 'text-gray-300' }} mt-0.5">{{ $step['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Info kontekstual --}}
            @if($order->status === 'processing' && $isTakeaway && !$isTransfer)
                <div class="mt-3 bg-blue-50 border border-blue-100 rounded-xl p-3 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/></svg>
                    <p class="text-sm text-blue-700">Silakan datang ke toko untuk mengambil pesanan dan melakukan pembayaran.</p>
                </div>
            @endif
            @if($order->status === 'processing' && !$isTakeaway && !$isTransfer)
                <div class="mt-3 bg-purple-50 border border-purple-100 rounded-xl p-3 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-purple-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/></svg>
                    <p class="text-sm text-purple-700">Pesanan sedang disiapkan, segera dikirim ke alamat kamu.</p>
                </div>
            @endif
            @if($order->status === 'shipped')
                <div class="mt-3 bg-orange-50 border border-orange-100 rounded-xl p-3 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-orange-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg>
                    <p class="text-sm text-orange-700">Pesanan dalam perjalanan. Siapkan uang tunai untuk pembayaran COD.</p>
                </div>
            @endif
        @endif
    </div>

    {{-- Info Merchant --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
        <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/>
            </svg>
            Merchant
        </h2>
        <p class="font-semibold text-gray-800">{{ $order->merchant->store_name }}</p>
        <p class="text-sm text-gray-500 mt-0.5">{{ $order->merchant->address }}</p>
    </div>

    {{-- Item Pesanan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
        <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
            </svg>
            Item Pesanan
        </h2>
        <div class="space-y-3">
            @foreach($order->items as $item)
            <div class="flex justify-between items-center">
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-sm text-gray-800">{{ $item->prod_name }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $item->quantity }} &times; Rp {{ number_format($item->price_order, 0, ',', '.') }}</p>
                </div>
                <p class="font-bold text-sm text-gray-800 flex-shrink-0 ml-3">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
            </div>
            @endforeach
        </div>
        <div class="border-t border-gray-100 mt-4 pt-3 space-y-2">
            @php
                $subtotal = $order->items->sum('subtotal');
            @endphp
            <div class="flex justify-between items-center text-sm text-gray-500">
                <span>Subtotal</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            @php $disc = (float)($order->discount_amount ?? 0); @endphp
            @if($disc > 0)
            <div class="flex justify-between items-center text-sm">
                <span class="text-green-600 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/>
                    </svg>
                    Diskon Voucher
                    @if($order->voucher)
                        <span class="font-mono text-xs bg-green-100 px-1.5 py-0.5 rounded-md">{{ $order->voucher->code }}</span>
                    @endif
                </span>
                <span class="text-green-600 font-semibold">- Rp {{ number_format($disc, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between items-center pt-1 border-t border-gray-100">
                <span class="font-semibold text-gray-700">Total Bayar</span>
                <span class="font-bold text-green-600 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Detail Pengiriman --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
        <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
            </svg>
            Detail Pengiriman
        </h2>
        <div class="space-y-2.5 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Metode</span>
                <span class="font-semibold text-gray-800 flex items-center gap-1.5">
                    @if($order->deliv_mtd === 'delivery')
                        <svg class="w-3.5 h-3.5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg>
                        Delivery
                    @else
                        <svg class="w-3.5 h-3.5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                        Take-away
                    @endif
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-500">Pembayaran</span>
                <span class="font-semibold text-gray-800">
                    {{ match($order->pay_mtd) {
                        'transfer'       => 'Transfer Bank',
                        'bayar_ditempat' => 'Bayar di Tempat',
                        'cod'            => 'COD',
                        default          => $order->pay_mtd,
                    } }}
                </span>
            </div>
            @if($order->deliv_addr)
            <div class="flex items-start justify-between gap-3">
                <span class="text-gray-500 flex-shrink-0">Alamat</span>
                <span class="font-semibold text-gray-800 text-right">{{ $order->deliv_addr }}</span>
            </div>
            @endif
            @if($order->notes)
            <div class="flex items-start justify-between gap-3">
                <span class="text-gray-500 flex-shrink-0">Catatan</span>
                <span class="font-semibold text-gray-800 text-right italic">{{ $order->notes }}</span>
            </div>
            @endif

            {{-- Pickup Deadline --}}
            @php
                $deadlines = $order->items->map(function($item) {
                    return optional($item->product)->pickup_deadline;
                })->filter()->unique();
            @endphp
            @if($deadlines->isNotEmpty())
            <div class="flex items-center justify-between mt-1">
                <span class="text-gray-500 flex-shrink-0">Batas Ambil</span>
                <span class="font-semibold text-orange-600 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                    </svg>
                    {{ \Carbon\Carbon::createFromFormat('H:i:s', $deadlines->first())->format('H:i') }} WIB
                </span>
            </div>
            @endif
        </div>
    </div>

    {{-- Upload Bukti Transfer --}}
    @if($order->pay_mtd === 'transfer' && !$order->isCancelled())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
        <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>
            </svg>
            Bukti Transfer
        </h2>
        @if($order->paymentProof)
            <div class="text-center mb-4">
                <img src="{{ asset_url($order->paymentProof->proof_photo) }}"
                     class="max-h-48 mx-auto rounded-xl border border-gray-200 mb-2">
                <p class="text-xs text-gray-400">{{ $order->paymentProof->uploaded_at->format('d M Y, H:i') }}</p>
            </div>
            @php
                $payBadge = match($order->paymentProof->payment_status) {
                    'pending'   => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                    'confirmed' => 'bg-green-100 text-green-700 border-green-200',
                    'rejected'  => 'bg-red-100 text-red-700 border-red-200',
                    default     => 'bg-gray-100 text-gray-700 border-gray-200',
                };
                $payLabel = match($order->paymentProof->payment_status) {
                    'pending'   => 'Menunggu Konfirmasi Merchant',
                    'confirmed' => 'Pembayaran Dikonfirmasi',
                    'rejected'  => 'Pembayaran Ditolak',
                    default     => $order->paymentProof->payment_status,
                };
            @endphp
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border {{ $payBadge }}">
                @if($order->paymentProof->payment_status === 'confirmed')
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                @elseif($order->paymentProof->payment_status === 'rejected')
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                @else
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/></svg>
                @endif
                {{ $payLabel }}
            </span>
            @if($order->paymentProof->payment_status === 'rejected' && $order->paymentProof->rejection_note)
                <div class="mt-3 bg-red-50 border border-red-100 rounded-xl p-3">
                    <p class="text-sm text-red-700">
                        <span class="font-semibold">Alasan ditolak:</span> {{ $order->paymentProof->rejection_note }}
                    </p>
                </div>
                <form method="POST" action="{{ route('consumer.orders.payment', $order) }}"
                      enctype="multipart/form-data" class="mt-3">
                    @csrf
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Upload Ulang Bukti Transfer</label>
                    <input type="file" name="proof_photo" accept="image/*" required
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition">
                        Upload Ulang
                    </button>
                </form>
            @endif
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-3 mb-4 flex items-start gap-2">
                <svg class="w-4 h-4 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                <p class="text-sm text-yellow-800">Segera upload bukti transfer untuk memproses pesanan kamu.</p>
            </div>
            <form method="POST" action="{{ route('consumer.orders.payment', $order) }}" enctype="multipart/form-data">
                @csrf
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Pilih Foto Bukti Transfer</label>
                <input type="file" name="proof_photo" accept="image/*" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-green-500">
                <button type="submit"
                    class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                    Upload Bukti Transfer
                </button>
            </form>
        @endif
    </div>
    @endif

    {{-- Tombol Chat --}}
    <div class="mb-4">
        <a href="{{ route('consumer.orders.chat', $order) }}"
           class="w-full flex items-center justify-center gap-2 bg-blue-500 text-white py-3 rounded-xl font-semibold hover:bg-blue-600 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
            </svg>
            Chat dengan Merchant
        </a>
    </div>

    {{-- Tombol Pesan Lagi --}}
    @if(in_array($order->status, ['completed', 'cancelled']))
    <div class="mb-4">
        <form method="POST" action="{{ route('consumer.orders.reorder', $order) }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                </svg>
                Pesan Lagi
            </button>
        </form>
    </div>
    @endif

    {{-- Tombol Cancel --}}
    @if($order->canCancel())
    <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-5 mb-4">
        <h2 class="font-bold text-gray-800 mb-2 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
            </svg>
            Batalkan Pesanan
        </h2>
        <p class="text-sm text-gray-500 mb-4">
            @if($order->isPaid())
                Pesanan sudah dibayar. Pembatalan akan memproses refund melalui admin.
            @else
                Pesanan belum diproses merchant. Kamu masih bisa membatalkan.
            @endif
        </p>
        <form method="POST" action="{{ route('consumer.orders.cancel', $order) }}">
            @csrf
            <button type="submit"
                onclick="return confirm('Yakin ingin membatalkan pesanan ini?')"
                class="w-full flex items-center justify-center gap-2 bg-red-500 text-white py-3 rounded-xl font-semibold hover:bg-red-600 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
                Batalkan Pesanan
            </button>
        </form>
    </div>
    @endif

    {{-- Form Review --}}
    @if($order->status === 'completed' && !$order->review)
    <div class="bg-white rounded-2xl shadow-sm border border-yellow-100 p-5 mb-4">
        <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4 text-yellow-500 fill-yellow-400" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/>
            </svg>
            Beri Ulasan
        </h2>
        <p class="text-sm text-gray-500 mb-4">Bagaimana pengalaman kamu dengan pesanan ini?</p>
        <form method="POST" action="{{ route('consumer.orders.review', $order) }}">
            @csrf
            {{-- Rating Bintang --}}
            <div class="flex gap-2 mb-4" id="star-container">
                @for($i = 1; $i <= 5; $i++)
                <label class="cursor-pointer">
                    <input type="radio" name="rating" value="{{ $i }}" class="hidden" required>
                    <svg class="w-9 h-9 star-icon text-gray-200 hover:text-yellow-400 transition cursor-pointer"
                         data-value="{{ $i }}"
                         fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/>
                    </svg>
                </label>
                @endfor
            </div>
            <textarea name="comment" rows="3"
                placeholder="Ceritakan pengalaman kamu... (opsional)"
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 resize-none mb-3"></textarea>
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 bg-yellow-500 text-white py-3 rounded-xl font-semibold hover:bg-yellow-600 transition">
                <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/>
                </svg>
                Kirim Ulasan
            </button>
        </form>
    </div>
    @endif

    {{-- Ulasan Sudah Dikirim --}}
    @if($order->status === 'completed' && $order->review)
    <div class="bg-white rounded-2xl shadow-sm border border-green-100 p-5 mb-4">
        <h2 class="font-bold text-gray-800 mb-3 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4 text-yellow-500 fill-yellow-400" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/>
            </svg>
            Ulasan Kamu
        </h2>
        <div class="flex items-center gap-1 mb-2">
            @for($i = 1; $i <= 5; $i++)
                <svg class="w-5 h-5 {{ $i <= $order->review->rating ? 'text-yellow-400 fill-yellow-400' : 'text-gray-200 fill-gray-200' }}"
                     viewBox="0 0 24 24">
                    <path d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/>
                </svg>
            @endfor
            <span class="text-sm font-semibold text-gray-700 ml-1">{{ $order->review->rating }}/5</span>
        </div>
        @if($order->review->comment)
            <p class="text-sm text-gray-600 bg-gray-50 rounded-xl px-4 py-3">{{ $order->review->comment }}</p>
        @endif
        <p class="text-xs text-gray-400 mt-2">{{ $order->review->created_at->format('d M Y, H:i') }}</p>

        {{-- Balasan merchant --}}
        @if($order->review->merchant_reply)
        <div class="mt-3 bg-green-50 border border-green-100 rounded-xl p-3">
            <p class="text-xs font-semibold text-green-700 mb-1">Balasan Merchant:</p>
            <p class="text-sm text-green-800">{{ $order->review->merchant_reply }}</p>
        </div>
        @endif
    </div>
    @endif

</div>

@push('scripts')
<script>
// ── Rating Interaktif ─────────────────────────────────────────
const stars = document.querySelectorAll('.star-icon');
let selectedRating = 0;

stars.forEach(function(star, idx) {
    star.addEventListener('mouseover', function() {
        stars.forEach(function(s, i) {
            s.style.color = i <= idx ? '#facc15' : '#e5e7eb';
        });
    });
    star.addEventListener('mouseout', function() {
        stars.forEach(function(s, i) {
            s.style.color = i < selectedRating ? '#facc15' : '#e5e7eb';
        });
    });
    star.addEventListener('click', function() {
        selectedRating = idx + 1;
        const radio = star.closest('label').querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
        stars.forEach(function(s, i) {
            s.style.color = i < selectedRating ? '#facc15' : '#e5e7eb';
        });
    });
});
</script>
@endpush

@endsection
