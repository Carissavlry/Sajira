@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center">
            <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
            </svg>
        </div>
        <div>
            <h1 class="text-xl font-bold text-gray-800">Pesanan Saya</h1>
            <p class="text-xs text-gray-400">Riwayat & status pesanan kamu</p>
        </div>
    </div>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('consumer.orders.index') }}" class="mb-4">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
            </svg>
            <input type="text" name="search" value="{{ $search ?? '' }}"
                placeholder="Cari nomor pesanan atau nama merchant..."
                class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white">
            @if(!empty($search))
            <a href="{{ route('consumer.orders.index', ['tab' => $tab]) }}"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </a>
            @endif
        </div>
    </form>

    {{-- Tab Filter Status --}}
    <div class="flex gap-2 overflow-x-auto pb-1 mb-5 scrollbar-hide">
        @php
            $tabs = [
                'all'       => ['label' => 'Semua',     'count' => $counts['all']],
                'active'    => ['label' => 'Aktif',      'count' => $counts['active']],
                'completed' => ['label' => 'Selesai',    'count' => $counts['completed']],
                'cancelled' => ['label' => 'Dibatalkan', 'count' => $counts['cancelled']],
            ];
        @endphp

        @foreach($tabs as $key => $cfg)
        <a href="{{ route('consumer.orders.index', ['tab' => $key]) }}"
        class="flex-shrink-0 flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium transition
                {{ $tab === $key
                    ? 'bg-green-600 text-white shadow-sm'
                    : 'bg-white text-gray-500 border border-gray-200 hover:border-green-300 hover:text-green-600' }}">
            {{ $cfg['label'] }}
            @if($cfg['count'] > 0)
                <span class="text-xs px-1.5 py-0.5 rounded-full font-semibold
                    {{ $tab === $key ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500' }}">
                    {{ $cfg['count'] }}
                </span>
            @endif
        </a>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
            <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
            </div>
            <p class="text-lg font-semibold text-gray-700 mb-1">Belum Ada Pesanan</p>
            <p class="text-gray-400 text-sm mb-5">Yuk pesan makanan Sajira di sekitar kamu!</p>
            <a href="{{ route('consumer.home') }}"
               class="inline-flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
                Cari Merchant
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($orders as $order)
            @php
                // Tentukan label status yang informatif
                if ($order->status === 'pending') {
                    if ($order->pay_mtd === 'transfer') {
                        $hasProof = $order->paymentProof;
                        if (!$hasProof) {
                            $statusLabel = 'Belum Upload Bukti';
                            $statusClass = 'bg-orange-100 text-orange-700';
                        } elseif ($hasProof->payment_status === 'rejected') {
                            $statusLabel = 'Bukti Ditolak';
                            $statusClass = 'bg-red-100 text-red-700';
                        } else {
                            $statusLabel = 'Menunggu Konfirmasi';
                            $statusClass = 'bg-yellow-100 text-yellow-700';
                        }
                    } else {
                        $statusLabel = 'Menunggu Diproses';
                        $statusClass = 'bg-yellow-100 text-yellow-700';
                    }
                } else {
                    [$statusClass, $statusLabel] = match($order->status) {
                        'paid'        => ['bg-blue-100 text-blue-700', 'Menunggu Verifikasi'],
                        'processing'  => ['bg-purple-100 text-purple-700', 'Diproses'],
                        'shipped'     => ['bg-orange-100 text-orange-700', 'Dikirim'],
                        'completed'   => ['bg-green-100 text-green-700', 'Selesai'],
                        'cancelled'   => ['bg-red-100 text-red-700', 'Dibatalkan'],
                        default       => ['bg-gray-100 text-gray-700', $order->status],
                    };
                }
                $payLabel = match($order->pay_mtd) {
                    'transfer'      => 'Transfer',
                    'bayar_ditempat'=> 'Bayar di Tempat',
                    'cod'           => 'COD',
                    default         => $order->pay_mtd,
                };
            @endphp
            <a href="{{ route('consumer.orders.show', $order) }}"
               class="block bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:border-green-300 hover:shadow-md transition-all">

                {{-- Header Row --}}
                <div class="flex items-start justify-between mb-3">
                    <div class="min-w-0 flex-1">
                        <p class="font-mono text-xs text-gray-400">{{ $order->order_number }}</p>
                        <p class="font-bold text-gray-800 mt-0.5 truncate">{{ $order->merchant->store_name }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold flex-shrink-0 ml-2 {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                {{-- Info Row --}}
                <div class="flex items-center gap-3 text-xs text-gray-400 mb-3">
                    <span class="inline-flex items-center gap-1">
                        @if($order->deliv_mtd === 'delivery')
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg>
                            Delivery
                        @else
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                            Take-away
                        @endif
                    </span>
                    <span class="text-gray-200">&middot;</span>
                    <span>{{ $order->items->count() }} item</span>
                    <span class="text-gray-200">&middot;</span>
                    <span>{{ $payLabel }}</span>
                </div>

                {{-- Footer Row --}}
                <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                    <span class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</span>
                    <span class="font-bold text-green-600 text-sm">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
        <div class="mt-5">
            {{ $orders->links() }}
        </div>
        @endif
    @endif
</div>
@push('scripts')
<script>
    const searchInput = document.querySelector('input[name="search"]');
    let searchTimer;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            this.closest('form').submit();
        }, 400);
    });
</script>
@endpush
@endsection
