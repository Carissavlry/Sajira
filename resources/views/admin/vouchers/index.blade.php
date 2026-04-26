@extends('layouts.admin')
@section('title', 'Monitor Voucher')
@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['label' => 'Total Voucher',  'value' => $stats['total'],    'color' => 'text-gray-800',  'bg' => 'bg-gray-50'],
        ['label' => 'Aktif',          'value' => $stats['active'],   'color' => 'text-green-700', 'bg' => 'bg-green-50'],
        ['label' => 'Nonaktif',       'value' => $stats['inactive'], 'color' => 'text-yellow-700','bg' => 'bg-yellow-50'],
        ['label' => 'Expired',        'value' => $stats['expired'],  'color' => 'text-red-700',   'bg' => 'bg-red-50'],
    ] as $stat)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-400 font-medium mb-1">{{ $stat['label'] }}</p>
        <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Search --}}
<div class="flex items-center gap-3 mb-5">
    <div class="relative flex-1 max-w-sm">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
        </div>
        <input type="text" id="voucher-search"
            class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
            placeholder="Cari kode atau nama toko...">
    </div>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    @if($vouchers->isEmpty())
        <div class="py-16 text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/>
                </svg>
            </div>
            <p class="text-sm text-gray-400">Belum ada voucher</p>
        </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Merchant</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tipe & Nilai</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Min. Order</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Penggunaan</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Berlaku</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($vouchers as $voucher)
                @php
                    $isExpired = $voucher->valid_until && $voucher->valid_until->isPast();
                    $isFull    = $voucher->used_count >= $voucher->max_uses;
                @endphp
                <tr class="hover:bg-gray-50 transition voucher-row"
                    data-name="{{ strtolower($voucher->code . ' ' . ($voucher->merchant->store_name ?? '')) }}">
                    <td class="px-5 py-4">
                        <span class="font-mono font-bold text-green-700 bg-green-50 px-2.5 py-1 rounded-lg text-xs">
                            {{ $voucher->code }}
                        </span>
                        @if($voucher->description)
                            <p class="text-xs text-gray-400 mt-1">{{ Str::limit($voucher->description, 30) }}</p>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-medium text-gray-700 text-sm">{{ $voucher->merchant->store_name ?? '-' }}</p>
                        <p class="text-xs text-gray-400">{{ $voucher->merchant->user->email ?? '-' }}</p>
                    </td>
                    <td class="px-5 py-4">
                        @if($voucher->type === 'percent')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-bold">
                                {{ $voucher->value }}% OFF
                            </span>
                            @if($voucher->max_discount)
                                <p class="text-xs text-gray-400 mt-1">Maks Rp {{ number_format($voucher->max_discount, 0, ',', '.') }}</p>
                            @endif
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-purple-50 text-purple-700 rounded-lg text-xs font-bold">
                                Rp {{ number_format($voucher->value, 0, ',', '.') }}
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-sm text-gray-600">
                        Rp {{ number_format($voucher->min_order, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-100 rounded-full h-1.5 w-16">
                                <div class="bg-green-500 h-1.5 rounded-full"
                                     style="width: {{ min(($voucher->used_count / max($voucher->max_uses, 1)) * 100, 100) }}%">
                                </div>
                            </div>
                            <span class="text-xs text-gray-500 flex-shrink-0">
                                {{ $voucher->used_count }}/{{ $voucher->max_uses }}
                            </span>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-xs text-gray-500">
                        @if($voucher->valid_from)
                            {{ $voucher->valid_from->format('d M Y') }}
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                        <br>
                        @if($voucher->valid_until)
                            <span class="{{ $isExpired ? 'text-red-400' : 'text-gray-400' }}">
                                s/d {{ $voucher->valid_until->format('d M Y') }}
                            </span>
                        @else
                            <span class="text-gray-300">Tidak terbatas</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        @if($isExpired)
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-600">Expired</span>
                        @elseif($isFull)
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">Habis</span>
                        @elseif($voucher->is_active)
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Nonaktif</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
document.getElementById('voucher-search').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('.voucher-row').forEach(row => {
        row.style.display = (!q || row.dataset.name.includes(q)) ? '' : 'none';
    });
});
</script>
@endpush
