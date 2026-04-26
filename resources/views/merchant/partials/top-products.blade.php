@if($topProducts->isEmpty())
    <div class="flex flex-col items-center justify-center py-8 text-center">
        <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/>
            </svg>
        </div>
        <p class="text-sm font-semibold text-gray-500">Belum ada produk terjual</p>
        <p class="text-xs text-gray-400 mt-0.5">Data muncul setelah ada pesanan selesai</p>
    </div>
@else
    <div class="space-y-3">
        @foreach($topProducts as $i => $product)
        @php
            $maxQty = $topProducts->max('total_qty') ?: 1;
            $pct    = round($product->total_qty / $maxQty * 100);
            $medal  = match($i) {
                0 => 'bg-yellow-100 text-yellow-700',
                1 => 'bg-gray-200 text-gray-600',
                2 => 'bg-orange-100 text-orange-600',
                default => 'bg-gray-100 text-gray-500',
            };
        @endphp
        <div class="flex items-center gap-3">
            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 {{ $medal }}">
                {{ $i + 1 }}
            </span>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-800 truncate">{{ $product->prod_name }}</p>
                <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1 overflow-hidden">
                    <div class="bg-green-500 h-1.5 rounded-full transition-all"
                         style="width: {{ $pct }}%"></div>
                </div>
            </div>
            <div class="text-right flex-shrink-0">
                <p class="text-xs font-bold text-gray-800">{{ $product->total_qty }} terjual</p>
                <p class="text-xs text-gray-400">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</p>
            </div>
        </div>
        @endforeach
    </div>
@endif
