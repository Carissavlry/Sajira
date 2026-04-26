@extends('layouts.merchant')
@section('title', 'Pesanan Masuk')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-lg font-bold text-gray-800">Pesanan Masuk</h2>
        <p class="text-xs text-gray-400 mt-0.5">Kelola semua pesanan dari konsumen</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('merchant.export.orders', ['format' => 'csv']) }}"
           class="flex items-center gap-1.5 px-3 py-2 bg-white border border-gray-200 rounded-xl text-xs font-semibold text-gray-600 hover:border-green-400 hover:text-green-600 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            CSV
        </a>
        <a href="{{ route('merchant.export.orders', ['format' => 'pdf']) }}"
           class="flex items-center gap-1.5 px-3 py-2 bg-red-50 border border-red-200 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-100 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
            </svg>
            PDF
        </a>
    </div>
</div>

{{-- Search + Tab Filter --}}
<div class="flex flex-col sm:flex-row gap-3 mb-5">

    {{-- Search --}}
    <div class="relative flex-1 max-w-xs">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
            </svg>
        </div>
        <input type="text" id="order-search"
            class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
            placeholder="Cari nama atau nomor order...">
    </div>

    {{-- Tab Status --}}
    {{-- 
        ALUR STATUS SAJIRA:
        COD/Bayar di Tempat : pending → processing → completed (takeaway) / shipped → completed (delivery)
        Transfer            : pending → paid → processing → completed (takeaway) / shipped → completed (delivery)
        
        Tab "Perlu Aksi" = pending + paid (keduanya butuh tindakan merchant)
        Tab "Dikirim"    = hanya relevan untuk delivery
    --}}
    @php
        $needAction = $summary['pending'] + $summary['paid']; // gabungan yg butuh aksi
        $statusList = [
            'all'        => ['label' => 'Semua',       'count' => $summary['all'],        'color' => 'bg-gray-800 text-white border-gray-800'],
            'perlu_aksi' => ['label' => 'Perlu Aksi',  'count' => $needAction,            'color' => 'bg-yellow-500 text-white border-yellow-500'],
            'processing' => ['label' => 'Diproses',    'count' => $summary['processing'], 'color' => 'bg-purple-500 text-white border-purple-500'],
            'shipped'    => ['label' => 'Dikirim',     'count' => $summary['shipped'],    'color' => 'bg-orange-500 text-white border-orange-500'],
            'completed'  => ['label' => 'Selesai',     'count' => $summary['completed'],  'color' => 'bg-green-600 text-white border-green-600'],
            'cancelled'  => ['label' => 'Dibatalkan',  'count' => $summary['cancelled'],  'color' => 'bg-red-400 text-white border-red-400'],
        ];
        $activeStatus = request('status', 'all');
    @endphp

    <div class="flex flex-wrap gap-2">
        @foreach($statusList as $val => $cfg)
        @php
            // "perlu_aksi" di URL = filter pending+paid sekaligus
            $href = match($val) {
                'all'        => route('merchant.orders.index'),
                'perlu_aksi' => route('merchant.orders.index', ['status' => 'perlu_aksi']),
                default      => route('merchant.orders.index', ['status' => $val]),
            };
            $isActive = $activeStatus === $val || ($val === 'all' && $activeStatus === 'all');
        @endphp
        <a href="{{ $href }}"
           class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-all border
                  {{ $isActive ? $cfg['color'] : 'bg-white border-gray-200 text-gray-600 hover:border-green-400 hover:text-green-600' }}">
            {{ $cfg['label'] }}
            @if($cfg['count'] > 0)
            <span class="min-w-[18px] h-[18px] px-1 rounded-full text-[10px] font-bold flex items-center justify-center
                {{ $isActive ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-500' }}">
                {{ $cfg['count'] }}
            </span>
            @endif
        </a>
        @endforeach
    </div>
</div>

{{-- Empty State --}}
@if($orders->isEmpty())
    <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
        <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
            </svg>
        </div>
        <p class="font-semibold text-gray-500">Belum ada pesanan</p>
        <p class="text-xs text-gray-400 mt-1">Pesanan akan muncul di sini saat konsumen memesan</p>
    </div>

@else
    {{-- Empty state live search --}}
    <div id="no-result" class="hidden bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
        <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
            </svg>
        </div>
        <p class="font-semibold text-gray-500">Pesanan tidak ditemukan</p>
        <p class="text-xs text-gray-400 mt-1">Coba kata kunci lain</p>
    </div>

    <div class="space-y-3" id="order-list">
        @foreach($orders as $order)
        @php
            $statusConfig = match($order->status) {
                'pending'    => ['bg-yellow-100 text-yellow-700',  'Menunggu'],
                'paid'       => ['bg-blue-100 text-blue-700',      'Perlu Verifikasi Transfer'],
                'processing' => ['bg-purple-100 text-purple-700',  'Diproses'],
                'shipped'    => ['bg-orange-100 text-orange-700',  'Dikirim'],
                'completed'  => ['bg-green-100 text-green-700',    'Selesai'],
                'cancelled'  => ['bg-red-100 text-red-700',        'Dibatalkan'],
                default      => ['bg-gray-100 text-gray-700',      $order->status],
            };
            $payLabel = match($order->pay_mtd) {
                'transfer'       => 'Transfer',
                'bayar_ditempat' => 'Bayar di Tempat',
                'cod'            => 'COD',
                default          => $order->pay_mtd,
            };
        @endphp
        <a href="{{ route('merchant.orders.show', $order) }}"
           class="order-item block bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:border-green-300 hover:shadow-md transition-all"
           data-search="{{ strtolower($order->order_number . ' ' . $order->consumer->name) }}">

            <div class="flex items-start justify-between gap-3 mb-3">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 mb-0.5 flex-wrap">
                        <span class="font-mono text-xs text-gray-400">{{ $order->order_number }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusConfig[0] }}">
                            {{ $statusConfig[1] }}
                        </span>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm">{{ $order->consumer->name }}</p>
                    <div class="flex flex-wrap items-center gap-2 mt-1">
                        <span class="inline-flex items-center gap-1 text-xs text-gray-400">
                            @if($order->deliv_mtd === 'delivery')
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                                </svg>
                                Delivery
                            @else
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                                </svg>
                                Take-away
                            @endif
                        </span>
                        <span class="text-gray-300">&middot;</span>
                        <span class="inline-flex items-center gap-1 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>
                            </svg>
                            {{ $payLabel }}
                        </span>
                        <span class="text-gray-300">&middot;</span>
                        <span class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="font-bold text-green-600 text-sm">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $order->items->count() }} item</p>
                </div>
            </div>

            {{-- Item preview --}}
            <div class="bg-gray-50 rounded-xl px-3 py-2.5 mb-3">
                @foreach($order->items->take(2) as $item)
                <div class="flex justify-between items-center py-0.5">
                    <p class="text-xs text-gray-600">
                        {{ $item->prod_name }}
                        <span class="text-gray-400">&times; {{ $item->quantity }}</span>
                    </p>
                    <p class="text-xs text-gray-500">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
                @endforeach
                @if($order->items->count() > 2)
                    <p class="text-xs text-gray-400 mt-1">+{{ $order->items->count() - 2 }} item lainnya</p>
                @endif
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between">
                @if($order->status === 'pending' && $order->pay_mtd !== 'transfer')
                    <span class="text-xs text-yellow-600 font-semibold flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/>
                        </svg>
                        Menunggu konfirmasi Anda
                    </span>
                @elseif($order->status === 'paid' && $order->pay_mtd === 'transfer')
                    <span class="text-xs text-blue-600 font-semibold flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>
                        </svg>
                        Bukti transfer perlu diverifikasi
                    </span>
                @elseif($order->status === 'processing' && $order->deliv_mtd === 'takeaway')
                    <span class="text-xs text-purple-600 font-semibold flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                        </svg>
                        Siap ambil &mdash; tandai selesai saat diambil
                    </span>
                @elseif($order->status === 'processing' && $order->deliv_mtd === 'delivery')
                    <span class="text-xs text-purple-600 font-semibold flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                        </svg>
                        Diproses &mdash; tandai dikirim saat berangkat
                    </span>
                @elseif($order->status === 'shipped')
                    <span class="text-xs text-orange-600 font-semibold flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/>
                        </svg>
                        Sedang dikirim ke consumer
                    </span>
                @elseif($order->pay_mtd === 'transfer' && $order->status === 'pending' && !$order->paymentProof)
                    <span class="text-xs text-gray-400">Menunggu bukti transfer dari consumer</span>
                @else
                    <span class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</span>
                @endif

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-50 text-green-700 rounded-xl text-xs font-semibold flex-shrink-0">
                    Lihat Detail
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                    </svg>
                </span>
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@endif

@endsection

@push('scripts')
<script>
document.getElementById('order-search').addEventListener('input', function () {
    var q = this.value.toLowerCase().trim();
    var visible = 0;
    document.querySelectorAll('.order-item').forEach(function (el) {
        var search = el.getAttribute('data-search') || '';
        var show = !q || search.includes(q);
        el.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    var noResult = document.getElementById('no-result');
    if (noResult) noResult.classList.toggle('hidden', visible > 0 || !q);
});
</script>
@endpush
