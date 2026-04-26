@extends('layouts.merchant')
@section('title', 'Semua Ulasan')
@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-800">Semua Ulasan</h2>
        <p class="text-sm text-gray-500 mt-0.5">Ulasan dari pelanggan untuk toko kamu</p>
    </div>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <p class="text-3xl font-bold text-yellow-500">{{ $stats['avg'] ?: '-' }}</p>
        <div class="flex justify-center gap-0.5 my-1.5">
            @for($i = 1; $i <= 5; $i++)
                <svg class="w-4 h-4 {{ $i <= round($stats['avg']) ? 'text-yellow-400' : 'text-gray-200' }}"
                     fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            @endfor
        </div>
        <p class="text-xs text-gray-400">Rating Rata-rata</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <p class="text-3xl font-bold text-blue-600">{{ $stats['total'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Total Ulasan</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <p class="text-3xl font-bold text-green-600">{{ $stats['replied'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Sudah Dibalas</p>
    </div>
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 text-center">
        <p class="text-3xl font-bold {{ $stats['unreplied'] > 0 ? 'text-orange-500' : 'text-gray-400' }}">
            {{ $stats['unreplied'] }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Belum Dibalas</p>
    </div>
</div>

{{-- Distribusi Bintang --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <h3 class="font-semibold text-gray-800 text-sm mb-4">Distribusi Rating</h3>
    <div class="space-y-2">
        @for($i = 5; $i >= 1; $i--)
        @php $cnt = $stats['stars'][$i] ?? 0; $pct = $stats['total'] > 0 ? round($cnt / $stats['total'] * 100) : 0; @endphp
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-1 w-16 flex-shrink-0">
                <span class="text-xs font-semibold text-gray-600">{{ $i }}</span>
                <svg class="w-3.5 h-3.5 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            </div>
            <div class="flex-1 bg-gray-100 rounded-full h-2 overflow-hidden">
                <div class="h-full bg-yellow-400 rounded-full transition-all" style="width: {{ $pct }}%"></div>
            </div>
            <span class="text-xs text-gray-500 w-8 text-right">{{ $cnt }}</span>
        </div>
        @endfor
    </div>
</div>

{{-- Filter --}}
<div class="flex flex-wrap items-center gap-2 mb-5">
    {{-- Live Search --}}
    <div class="relative flex-1 max-w-xs">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
            </svg>
        </div>
        <input type="text" id="review-search"
            class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
            placeholder="Cari nama pembeli atau ulasan...">
    </div>

    {{-- Filter Bintang -- pakai SVG bukan emoji --}}
    @php
        $starFilters = [
            'all' => 'Semua',
            '5'   => '5',
            '4'   => '4',
            '3'   => '3',
            '2'   => '2',
            '1'   => '1',
        ];
    @endphp
    @foreach($starFilters as $val => $lbl)
    <a href="{{ route('merchant.reviews.index', array_merge(request()->except('rating','page'), ['rating' => $val])) }}"
       class="flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold transition
              {{ request('rating', 'all') === $val
                  ? 'bg-yellow-400 text-white shadow-sm'
                  : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
        @if($val !== 'all')
            <svg class="w-3 h-3 {{ request('rating', 'all') === $val ? 'text-white' : 'text-yellow-400' }}"
                 fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
        @endif
        {{ $lbl }}
    </a>
    @endforeach

    {{-- Divider --}}
    <div class="h-5 w-px bg-gray-200 mx-1"></div>

    {{-- Filter Status Balas --}}
    @foreach(['all' => 'Semua Status', 'unreplied' => 'Belum Dibalas', 'replied' => 'Sudah Dibalas'] as $val => $lbl)
    <a href="{{ route('merchant.reviews.index', array_merge(request()->except('filter','page'), ['filter' => $val])) }}"
       class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition
              {{ request('filter', 'all') === $val
                  ? 'bg-green-600 text-white shadow-sm'
                  : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
        {{ $lbl }}
        @if($val === 'unreplied' && $stats['unreplied'] > 0)
            <span class="bg-orange-400 text-white text-[9px] px-1.5 py-0.5 rounded-full font-bold">
                {{ $stats['unreplied'] }}
            </span>
        @endif
    </a>
    @endforeach
</div>

{{-- Daftar Ulasan --}}
@if($reviews->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 py-16 text-center">
        <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/>
            </svg>
        </div>
        <p class="font-semibold text-gray-600">Belum ada ulasan</p>
        <p class="text-sm text-gray-400 mt-1">Ulasan dari pelanggan akan tampil di sini</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($reviews as $review)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 review-card"
             data-search="{{ strtolower(($review->consumer->name ?? '') . ' ' . ($review->comment ?? '')) }}">

            {{-- Header Review --}}
            <div class="flex items-start gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr($review->consumer->name ?? 'U', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <p class="font-semibold text-gray-800 text-sm">{{ $review->consumer->name ?? '-' }}</p>
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}"
                                     fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            @endfor
                        </div>
                        @if($review->merchant_reply)
                            <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-[10px] font-semibold">Sudah Dibalas</span>
                        @else
                            <span class="px-2 py-0.5 bg-orange-100 text-orange-600 rounded-full text-[10px] font-semibold">Belum Dibalas</span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $review->created_at->locale('id')->isoFormat('D MMM YYYY') }}
                        @if($review->order)
                            &middot;
                            <a href="{{ route('merchant.orders.show', $review->order) }}"
                               class="text-green-600 hover:underline">
                                {{ $review->order->order_number }}
                            </a>
                        @endif
                    </p>
                </div>
            </div>

            {{-- Komentar --}}
            <div class="bg-gray-50 rounded-xl p-3 mb-3">
                @if($review->comment)
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $review->comment }}</p>
                @else
                    <p class="text-sm text-gray-400 italic">Tidak ada komentar</p>
                @endif
            </div>

            {{-- Balasan Merchant --}}
            @if($review->merchant_reply)
            <div class="ml-4 pl-4 border-l-2 border-green-200 mb-3">
                <div class="flex items-center justify-between mb-1">
                    <p class="text-xs font-semibold text-green-700">Balasan Toko</p>
                    <button type="button" onclick="toggleEditReply({{ $review->id }})"
                        class="text-xs text-gray-400 hover:text-gray-600 transition">Edit</button>
                </div>
                <p class="text-sm text-gray-600" id="reply-text-{{ $review->id }}">{{ $review->merchant_reply }}</p>

                {{-- Form Edit Balasan --}}
                <div id="edit-reply-{{ $review->id }}" class="hidden mt-2">
                    <form method="POST" action="{{ route('merchant.reviews.reply', $review) }}">
                        @csrf
                        <textarea name="merchant_reply" rows="2"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ $review->merchant_reply }}</textarea>
                        <div class="flex gap-2 mt-2">
                            <button type="button" onclick="toggleEditReply({{ $review->id }})"
                                class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-3 py-1.5 bg-green-600 text-white rounded-xl text-xs font-semibold hover:bg-green-700 transition">
                                Simpan
                            </button>
                        </div>
                    </form>
                    {{-- Form Hapus — TERPISAH dari form edit (nested form invalid HTML) --}}
                    <form method="POST" action="{{ route('merchant.reviews.deleteReply', $review) }}" class="mt-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-3 py-1.5 bg-red-50 text-red-500 border border-red-200 rounded-xl text-xs font-semibold hover:bg-red-100 transition"
                            onclick="return confirm('Hapus balasan ini?')">
                            Hapus Balasan
                        </button>
                    </form>
                </div>
            </div>
            @else
            {{-- Form Balas --}}
            <div class="ml-4">
                <button type="button" onclick="toggleReplyForm({{ $review->id }})"
                    class="flex items-center gap-1.5 text-xs font-semibold text-green-600 hover:text-green-700 transition">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3"/>
                    </svg>
                    Balas Ulasan
                </button>
                <div id="reply-form-{{ $review->id }}" class="hidden mt-3">
                    <form method="POST" action="{{ route('merchant.reviews.reply', $review) }}">
                        @csrf
                        <textarea name="merchant_reply" rows="2"
                            class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 resize-none"
                            placeholder="Tulis balasan untuk ulasan ini..."></textarea>
                        <div class="flex gap-2 mt-2">
                            <button type="button" onclick="toggleReplyForm({{ $review->id }})"
                                class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-3 py-1.5 bg-green-600 text-white rounded-xl text-xs font-semibold hover:bg-green-700 transition">
                                Kirim Balasan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

        </div>
        @endforeach
    </div>

    <div class="mt-5">
        {{ $reviews->links() }}
    </div>
@endif

@endsection

@push('scripts')
<script>
document.getElementById('review-search').addEventListener('input', function() {
    var q = this.value.toLowerCase().trim();
    document.querySelectorAll('.review-card').forEach(function(card) {
        var data = card.dataset.search || '';
        card.style.display = (!q || data.includes(q)) ? '' : 'none';
    });
});

function toggleReplyForm(id) {
    var form = document.getElementById('reply-form-' + id);
    if (form) form.classList.toggle('hidden');
}

function toggleEditReply(id) {
    var form = document.getElementById('edit-reply-' + id);
    if (form) form.classList.toggle('hidden');
}
</script>
@endpush
