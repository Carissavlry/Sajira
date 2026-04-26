@extends('layouts.admin')
@section('title', 'Monitor Pesanan')
@section('content')

{{-- Header + Search + Export --}}
<div class="flex flex-col gap-2 mb-5">
    {{-- Live Search --}}
    <div class="relative w-full">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
            </svg>
        </div>
        <input type="text" id="order-search"
            class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
            placeholder="Cari nomor order, nama pembeli, toko...">
    </div>

    <div class="flex items-center gap-2 flex-shrink-0">
        {{-- Filter Dropdown --}}
        <div class="relative">
            <button onclick="toggleOrderFilter()" id="order-filter-btn"
                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:border-green-400 hover:text-green-600 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z"/>
                </svg>
                <span>Filter</span>
                @if(request('deliv_mtd') || request('pay_mtd'))
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                @endif
                <svg class="w-3.5 h-3.5 text-gray-400 transition-transform" id="order-filter-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                </svg>
            </button>

            <div id="order-filter-dropdown" class="hidden absolute top-full left-0 mt-2 w-64 bg-white rounded-2xl shadow-lg border border-gray-100 z-30 p-4">
                <form method="GET" action="{{ route('admin.orders.index') }}">
                    <input type="hidden" name="status" value="{{ request('status', 'all') }}">
                    <div class="mb-4">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Metode Pengiriman</p>
                        <div class="space-y-1">
                            @foreach(['all' => 'Semua', 'takeaway' => 'Take-away', 'delivery' => 'Delivery'] as $val => $lbl)
                            <label class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="deliv_mtd" value="{{ $val }}"
                                    {{ request('deliv_mtd', 'all') === $val ? 'checked' : '' }}
                                    class="text-green-600 focus:ring-green-500">
                                <span class="text-sm text-gray-700">{{ $lbl }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-4">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Metode Pembayaran</p>
                        <div class="space-y-1">
                            @foreach(['all' => 'Semua', 'transfer' => 'Transfer Bank', 'cod' => 'COD', 'cash' => 'Bayar di Tempat'] as $val => $lbl)
                            <label class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="pay_mtd" value="{{ $val }}"
                                    {{ request('pay_mtd', 'all') === $val ? 'checked' : '' }}
                                    class="text-green-600 focus:ring-green-500">
                                <span class="text-sm text-gray-700">{{ $lbl }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.orders.index') }}"
                           class="flex-1 px-3 py-2 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold text-center hover:bg-gray-200 transition">Reset</a>
                        <button type="submit"
                            class="flex-1 px-3 py-2 bg-green-600 text-white rounded-xl text-xs font-semibold hover:bg-green-700 transition">Terapkan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Export CSV --}}
        <a href="{{ route('admin.orders.export') }}"
           class="flex items-center gap-2 px-4 py-2.5 bg-green-600 text-white rounded-xl text-sm font-semibold hover:bg-green-700 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            <span class="hidden sm:inline">Export CSV</span>
        </a>
    </div>
</div>

{{-- Tab Status --}}
<div class="flex gap-2 mb-5 overflow-x-auto pb-1 flex-nowrap" style="scrollbar-width:none;">
    @php
        $statusTabs = [
            'all'        => ['label' => 'Semua',     'count' => $summary['all'],        'color' => 'bg-gray-800 text-white'],
            'pending'    => ['label' => 'Menunggu',  'count' => $summary['pending'],    'color' => 'bg-yellow-500 text-white'],
            'paid'       => ['label' => 'Dibayar',   'count' => $summary['paid'],       'color' => 'bg-blue-500 text-white'],
            'processing' => ['label' => 'Diproses',  'count' => $summary['processing'], 'color' => 'bg-purple-500 text-white'],
            'shipped'    => ['label' => 'Dikirim',   'count' => $summary['shipped'],    'color' => 'bg-orange-500 text-white'],
            'completed'  => ['label' => 'Selesai',   'count' => $summary['completed'],  'color' => 'bg-green-600 text-white'],
            'cancelled'  => ['label' => 'Dibatalkan','count' => $summary['cancelled'],  'color' => 'bg-red-500 text-white'],
        ];
        $activeStatus = request('status', 'all');
    @endphp
    @foreach($statusTabs as $key => $tab)
    <a href="{{ route('admin.orders.index', array_merge(request()->except('status','page'), ['status' => $key])) }}"
       class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition flex-shrink-0
              {{ $activeStatus === $key ? $tab['color'] : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
        {{ $tab['label'] }}
        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold
                     {{ $activeStatus === $key ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-500' }}">
            {{ $tab['count'] }}
        </span>
    </a>
    @endforeach
</div>

{{-- Tabel Pesanan --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    {{-- Empty state live search --}}
    <div id="no-result-order" class="hidden py-16 text-center">
        <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
            </svg>
        </div>
        <p class="font-semibold text-gray-600">Tidak ada pesanan ditemukan</p>
        <p class="text-sm text-gray-400 mt-1">Coba kata kunci lain</p>
    </div>

    @if($orders->isEmpty())
        <div class="py-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                </svg>
            </div>
            <p class="font-semibold text-gray-600">Tidak ada pesanan ditemukan</p>
            <p class="text-sm text-gray-400 mt-1">Coba ubah filter</p>
        </div>
    @else

        {{-- ── MOBILE ──────────────────────────────────────── --}}
        <div class="md:hidden divide-y divide-gray-100">
            @foreach($orders as $order)
            @php
                $badge = match($order->status) {
                    'pending'    => 'bg-yellow-100 text-yellow-700',
                    'paid'       => 'bg-blue-100 text-blue-700',
                    'processing' => 'bg-purple-100 text-purple-700',
                    'shipped'    => 'bg-orange-100 text-orange-700',
                    'completed'  => 'bg-green-100 text-green-700',
                    'cancelled'  => 'bg-red-100 text-red-700',
                    default      => 'bg-gray-100 text-gray-600',
                };
                $label = match($order->status) {
                    'pending'    => 'Menunggu',
                    'paid'       => 'Dibayar',
                    'processing' => 'Diproses',
                    'shipped'    => 'Dikirim',
                    'completed'  => 'Selesai',
                    'cancelled'  => 'Dibatalkan',
                    default      => $order->status,
                };
            @endphp
            <div class="p-4 order-row"
                 data-search="{{ strtolower($order->order_number . ' ' . ($order->consumer->name ?? '') . ' ' . ($order->merchant->store_name ?? '')) }}">
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div>
                        {{-- Nomor order klik ke detail --}}
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="font-mono text-xs text-green-600 hover:underline font-semibold">
                            {{ $order->order_number }}
                        </a>
                        <p class="font-semibold text-gray-800 text-sm mt-0.5">{{ $order->consumer->name ?? '-' }}</p>
                        <p class="text-xs text-gray-500">{{ $order->merchant->store_name ?? '-' }}</p>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $badge }} flex-shrink-0">{{ $label }}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-gray-400">
                    <span>{{ $order->items->count() }} item · {{ $order->deliv_mtd === 'delivery' ? 'Delivery' : 'Take-away' }}</span>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-gray-700">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200 transition">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ── DESKTOP ─────────────────────────────────────── --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Order</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pembeli</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Toko</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengiriman</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pembayaran</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($orders as $order)
                    @php
                        $badge = match($order->status) {
                            'pending'    => 'bg-yellow-100 text-yellow-700',
                            'paid'       => 'bg-blue-100 text-blue-700',
                            'processing' => 'bg-purple-100 text-purple-700',
                            'shipped'    => 'bg-orange-100 text-orange-700',
                            'completed'  => 'bg-green-100 text-green-700',
                            'cancelled'  => 'bg-red-100 text-red-700',
                            default      => 'bg-gray-100 text-gray-600',
                        };
                        $label = match($order->status) {
                            'pending'    => 'Menunggu',
                            'paid'       => 'Dibayar',
                            'processing' => 'Diproses',
                            'shipped'    => 'Dikirim',
                            'completed'  => 'Selesai',
                            'cancelled'  => 'Dibatalkan',
                            default      => $order->status,
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 transition order-row"
                        data-search="{{ strtolower($order->order_number . ' ' . ($order->consumer->name ?? '') . ' ' . ($order->merchant->store_name ?? '')) }}">

                        {{-- Nomor order → klik ke halaman detail --}}
                        <td class="px-5 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="font-mono text-xs text-green-600 hover:underline font-semibold">
                                {{ $order->order_number }}
                            </a>
                        </td>

                        <td class="px-5 py-4">
                            <p class="font-medium text-gray-800">{{ $order->consumer->name ?? '-' }}</p>
                            <p class="text-xs text-gray-400">{{ $order->consumer->phone ?? '' }}</p>
                        </td>
                        <td class="px-5 py-4 font-medium text-gray-700">{{ $order->merchant->store_name ?? '-' }}</td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">{{ $label }}</span>
                        </td>
                        <td class="px-5 py-4 text-xs text-gray-600">
                            {{ $order->deliv_mtd === 'delivery' ? 'Delivery' : 'Take-away' }}
                        </td>
                        <td class="px-5 py-4 text-xs text-gray-600">
                            {{ match($order->pay_mtd) {
                                'transfer'       => 'Transfer',
                                'cod'            => 'COD',
                                'bayar_ditempat' => 'Bayar di Tempat',
                                default          => 'Bayar di Tempat'
                            } }}
                        </td>
                        <td class="px-5 py-4 font-bold text-gray-800">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4 text-xs text-gray-400">
                            {{ $order->created_at->format('d M Y') }}<br>
                            <span class="text-gray-300">{{ $order->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-green-50 hover:text-green-700 transition">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                </svg>
                                Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
            <p class="text-xs text-gray-400">
                Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
            </p>
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
// ── Pure client-side live search ──────────────────────────
document.getElementById('order-search').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    let visible = 0;

    document.querySelectorAll('.order-row').forEach(function(row) {
        const data = row.dataset.search || '';
        const show = !q || data.includes(q);
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    const noResult = document.getElementById('no-result-order');
    if (noResult) noResult.classList.toggle('hidden', visible > 0 || !q);
});

// ── Filter Dropdown ───────────────────────────────────────
function toggleOrderFilter() {
    const dd      = document.getElementById('order-filter-dropdown');
    const chevron = document.getElementById('order-filter-chevron');
    dd.classList.toggle('hidden');
    chevron.style.transform = dd.classList.contains('hidden') ? '' : 'rotate(180deg)';
}

document.addEventListener('click', function(e) {
    const btn = document.getElementById('order-filter-btn');
    const dd  = document.getElementById('order-filter-dropdown');
    if (btn && !btn.contains(e.target) && !dd.contains(e.target)) {
        dd.classList.add('hidden');
        document.getElementById('order-filter-chevron').style.transform = '';
    }
});
</script>
@endpush
