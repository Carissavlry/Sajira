@extends('layouts.admin')
@section('title', 'Verifikasi Merchant')
@section('content')

@php
$categories = [
    'all'         => ['label' => 'Semua',                  'soon' => false, 'color' => 'text-green-600',  'bg' => 'bg-green-50'],
    'fnb'         => ['label' => 'F&B',                    'soon' => false, 'color' => 'text-orange-600', 'bg' => 'bg-orange-50'],
    'grocery'     => ['label' => 'Grocery / Food Retail',  'soon' => false, 'color' => 'text-blue-600',   'bg' => 'bg-blue-50'],
    'fashion'     => ['label' => 'Fashion / Clothing',     'soon' => true,  'color' => 'text-pink-600',   'bg' => 'bg-pink-50'],
    'beauty'      => ['label' => 'Beauty & Personal Care', 'soon' => true,  'color' => 'text-purple-600', 'bg' => 'bg-purple-50'],
    'home'        => ['label' => 'Home & Lifestyle',       'soon' => true,  'color' => 'text-yellow-600', 'bg' => 'bg-yellow-50'],
    'electronics' => ['label' => 'Electronics',            'soon' => true,  'color' => 'text-cyan-600',   'bg' => 'bg-cyan-50'],
];
$catBadge = [
    'fnb'     => ['label' => 'F&B',     'class' => 'bg-orange-100 text-orange-700'],
    'grocery' => ['label' => 'Grocery', 'class' => 'bg-blue-100 text-blue-700'],
];
$catIcons = [
    'all'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/></svg>',
    'fnb'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5M9 8.25v-1.5M6 13.121v3.379A2.25 2.25 0 0 0 8.25 18.75h7.5A2.25 2.25 0 0 0 18 16.5v-3.379m-12 0h12"/></svg>',
    'grocery'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>',
    'fashion'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/></svg>',
    'beauty'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z"/></svg>',
    'home'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>',
    'electronics' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/></svg>',
];
@endphp

{{-- Header: Search + Filter --}}
<div class="mb-5">
    <div class="flex items-center gap-2 mb-2">
        <div class="relative flex-1 min-w-0">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            </div>
            <input type="text" id="merchant-search"
                class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Cari nama toko atau pemilik...">
        </div>
        <div class="relative flex-shrink-0">
            <button onclick="toggleFilterDropdown()" id="filter-btn"
                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:border-green-400 hover:text-green-600 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z"/></svg>
                <span id="filter-label">{{ $category !== 'all' ? $categories[$category]['label'] : 'Kategori' }}</span>
                @if($category !== 'all')
                    <span class="w-2 h-2 rounded-full bg-green-500 flex-shrink-0"></span>
                @endif
                <svg class="w-3.5 h-3.5 text-gray-400 transition-transform" id="filter-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
            </button>
            <div id="filter-dropdown"
                class="hidden absolute top-full left-0 mt-2 w-64 bg-white rounded-2xl shadow-lg border border-gray-100 z-30 overflow-hidden">
                {{-- isi dropdown tetap sama --}}
                <div class="px-4 py-3 border-b border-gray-50">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori Bisnis</p>
                </div>
                <div class="p-2">
                    @foreach($categories as $key => $cat)
                    @php
                        $count = $key === 'all'
                            ? \App\Models\MerchantProfile::count()
                            : \App\Models\MerchantProfile::where('business_category', $key)->count();
                        $isActive = $category === $key;
                    @endphp
                    @if($cat['soon'])
                        <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl cursor-not-allowed opacity-40">
                            <div class="w-8 h-8 rounded-lg {{ $cat['bg'] }} flex items-center justify-center {{ $cat['color'] }} flex-shrink-0">{!! $catIcons[$key] !!}</div>
                            <span class="text-sm text-gray-400 flex-1">{{ $cat['label'] }}</span>
                            <span class="text-[10px] bg-orange-100 text-orange-500 px-1.5 py-0.5 rounded-full font-bold">Soon</span>
                        </div>
                    @else
                        <a href="{{ route('admin.merchants.index', ['category' => $key]) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isActive ? 'bg-green-50' : 'hover:bg-gray-50' }}">
                            <div class="w-8 h-8 rounded-lg {{ $cat['bg'] }} flex items-center justify-center {{ $cat['color'] }} flex-shrink-0">{!! $catIcons[$key] !!}</div>
                            <span class="text-sm font-medium flex-1 {{ $isActive ? 'text-green-700' : 'text-gray-700' }}">{{ $cat['label'] }}</span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $isActive ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $count }}</span>
                            @if($isActive)
                                <svg class="w-4 h-4 text-green-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            @endif
                        </a>
                    @endif
                    @endforeach
                </div>
                @if($category !== 'all')
                <div class="px-3 pb-3">
                    <a href="{{ route('admin.merchants.index') }}"
                       class="flex items-center justify-center gap-2 w-full px-3 py-2 bg-gray-100 text-gray-500 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        Reset Filter
                    </a>
                </div>
                @endif
            </div>
        </div>
        <a href="{{ route('admin.merchants.export') }}"
           class="inline-flex items-center gap-1.5 px-3 py-2.5 bg-green-600 text-white text-sm font-semibold rounded-xl hover:bg-green-700 transition flex-shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            <span class="hidden sm:inline">Export CSV</span>
        </a>
    </div>
</div>
{{-- Tabs Status --}}
<div class="flex gap-2 mb-5 overflow-x-auto pb-1" style="scrollbar-width:none; -webkit-overflow-scrolling:touch;">
    @php
        $tabs = [
            'pending'   => ['label' => 'Menunggu Verifikasi', 'count' => $pending->total(),   'activeClass' => 'bg-yellow-500 text-white shadow-sm shadow-yellow-200'],
            'approved'  => ['label' => 'Disetujui',           'count' => $approved->total(),  'activeClass' => 'bg-green-600 text-white shadow-sm shadow-green-200'],
            'rejected'  => ['label' => 'Ditolak',             'count' => $rejected->total(),  'activeClass' => 'bg-red-500 text-white shadow-sm shadow-red-200'],
            'suspended' => ['label' => 'Disuspend',           'count' => $suspended->total(), 'activeClass' => 'bg-gray-700 text-white shadow-sm'],
        ];
        $idleClass = 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50';
    @endphp
    @foreach($tabs as $key => $tab)
    <button onclick="showTab('{{ $key }}')" id="tab-{{ $key }}"
    class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold transition-all flex-shrink-0
               {{ $key === 'pending' ? $tab['activeClass'] : $idleClass }}">
        <span>{{ $tab['label'] }}</span>
        <span id="badge-{{ $key }}"
            class="min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-bold flex items-center justify-center
                {{ $key === 'pending' ? 'bg-white/30 text-white' : 'bg-gray-100 text-gray-500' }}">
            {{ $tab['count'] }}
        </span>
    </button>
    @endforeach
</div>

{{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     TAB: PENDING
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
<div id="content-pending">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($pending->isEmpty())
            <div class="py-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-green-50 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </div>
                <p class="font-semibold text-gray-700">Tidak ada merchant pending</p>
                <p class="text-sm text-gray-400 mt-1">Semua merchant sudah ditinjau</p>
            </div>
        @else
            {{-- Desktop --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Toko</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pemilik</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Buka</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Daftar</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($pending as $merchant)
                        @php [$cLabel, $cClass] = isset($catBadge[$merchant->business_category]) ? [$catBadge[$merchant->business_category]['label'], $catBadge[$merchant->business_category]['class']] : ['Lainnya', 'bg-gray-100 text-gray-600']; @endphp
                        <tr class="hover:bg-gray-50 transition merchant-row" data-name="{{ strtolower($merchant->store_name . ' ' . $merchant->user->name) }}">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($merchant->photo)
                                        <img src="{{ asset_url($merchant->photo) }}" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $merchant->store_name }}</p>
                                        @if($merchant->description)
                                            <p class="text-xs text-gray-400 mt-0.5">{{ Str::limit($merchant->description, 35) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-700">{{ $merchant->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $merchant->user->email }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $cClass }}">{{ $cLabel }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-500">{{ $merchant->open_time ?? '-' }} - {{ $merchant->close_time ?? '-' }}</td>
                            <td class="px-5 py-4 text-xs text-gray-400">
                                {{ $merchant->created_at->format('d M Y') }}<br>
                                <span class="text-gray-300">{{ $merchant->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.merchants.show', $merchant) }}" class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">Detail</a>
                                    <form method="POST" action="{{ route('admin.merchants.approve', $merchant) }}">
                                        @csrf
                                        <button class="px-3 py-1.5 bg-green-600 text-white rounded-xl text-xs font-semibold hover:bg-green-700 transition">Setujui</button>
                                    </form>
                                    <button onclick="openRejectModal({{ $merchant->id }}, '{{ addslashes($merchant->store_name) }}')"
                                        class="px-3 py-1.5 bg-red-500 text-white rounded-xl text-xs font-semibold hover:bg-red-600 transition">Tolak</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Mobile --}}
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($pending as $merchant)
                @php [$cLabel, $cClass] = isset($catBadge[$merchant->business_category]) ? [$catBadge[$merchant->business_category]['label'], $catBadge[$merchant->business_category]['class']] : ['Lainnya', 'bg-gray-100 text-gray-600']; @endphp
                <div class="p-4 merchant-row" data-name="{{ strtolower($merchant->store_name . ' ' . $merchant->user->name) }}">
                    <div class="flex items-start gap-3 mb-3">
                        @if($merchant->photo)
                            <img src="{{ asset_url($merchant->photo) }}" class="w-12 h-12 rounded-xl object-cover flex-shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/></svg>
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 text-sm">{{ $merchant->store_name }}</p>
                            <p class="text-xs text-gray-500">{{ $merchant->user->name }}</p>
                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-xs font-semibold {{ $cClass }}">{{ $cLabel }}</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.merchants.show', $merchant) }}" class="flex-1 px-3 py-2 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold text-center">Detail</a>
                        <form method="POST" action="{{ route('admin.merchants.approve', $merchant) }}" class="flex-1">
                            @csrf
                            <button class="w-full px-3 py-2 bg-green-600 text-white rounded-xl text-xs font-semibold">Setujui</button>
                        </form>
                        <button onclick="openRejectModal({{ $merchant->id }}, '{{ addslashes($merchant->store_name) }}')"
                            class="flex-1 px-3 py-2 bg-red-500 text-white rounded-xl text-xs font-semibold">Tolak</button>
                    </div>
                </div>
                @endforeach
            </div>
            @if($pending->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex justify-center">
                {{ $pending->appends(['tab' => 'pending'])->links() }}
            </div>
            @endif
        @endif
    </div>
</div>

{{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     TAB: APPROVED
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
<div id="content-approved" class="hidden">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($approved->isEmpty())
            <div class="py-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/></svg>
                </div>
                <p class="font-semibold text-gray-500">Belum ada merchant disetujui</p>
            </div>
        @else
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Toko</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pemilik</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Buka</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($approved as $merchant)
                        @php [$cLabel, $cClass] = isset($catBadge[$merchant->business_category]) ? [$catBadge[$merchant->business_category]['label'], $catBadge[$merchant->business_category]['class']] : ['Lainnya', 'bg-gray-100 text-gray-600']; @endphp
                        <tr class="hover:bg-gray-50 transition merchant-row" data-name="{{ strtolower($merchant->store_name . ' ' . $merchant->user->name) }}">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($merchant->photo)
                                        <img src="{{ asset_url($merchant->photo) }}" class="w-10 h-10 rounded-xl object-cover">
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/></svg>
                                        </div>
                                    @endif
                                    <p class="font-semibold text-gray-800">{{ $merchant->store_name }}</p>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-700">{{ $merchant->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $merchant->user->email }}</p>
                            </td>
                            <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $cClass }}">{{ $cLabel }}</span></td>
                            <td class="px-5 py-4 text-xs text-gray-500">{{ $merchant->open_time ?? '-' }} - {{ $merchant->close_time ?? '-' }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.merchants.show', $merchant) }}"
                                       class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">Detail</a>
                                    <button onclick="openSuspendMerchantModal({{ $merchant->id }}, '{{ addslashes($merchant->store_name) }}')"
                                        class="px-3 py-1.5 bg-red-100 text-red-600 rounded-xl text-xs font-semibold hover:bg-red-200 transition flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                        Suspend
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($approved as $merchant)
                @php [$cLabel, $cClass] = isset($catBadge[$merchant->business_category]) ? [$catBadge[$merchant->business_category]['label'], $catBadge[$merchant->business_category]['class']] : ['Lainnya', 'bg-gray-100 text-gray-600']; @endphp
                <div class="p-4 flex items-center gap-3 merchant-row" data-name="{{ strtolower($merchant->store_name . ' ' . $merchant->user->name) }}">
                    @if($merchant->photo)
                        <img src="{{ asset_url($merchant->photo) }}" class="w-11 h-11 rounded-xl object-cover flex-shrink-0">
                    @else
                        <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21"/></svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 text-sm">{{ $merchant->store_name }}</p>
                        <p class="text-xs text-gray-500">{{ $merchant->user->name }}</p>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <a href="{{ route('admin.merchants.show', $merchant) }}" class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold">Detail</a>
                        <button onclick="openSuspendMerchantModal({{ $merchant->id }}, '{{ addslashes($merchant->store_name) }}')"
                            class="px-3 py-1.5 bg-red-100 text-red-600 rounded-xl text-xs font-semibold">Suspend</button>
                    </div>
                </div>
                @endforeach
            </div>
            @if($approved->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex justify-center">
                {{ $approved->appends(['tab' => 'approved'])->links() }}
            </div>
            @endif
        @endif
    </div>
</div>

{{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     TAB: REJECTED
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
<div id="content-rejected" class="hidden">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($rejected->isEmpty())
            <div class="py-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </div>
                <p class="font-semibold text-gray-500">Tidak ada merchant ditolak</p>
            </div>
        @else
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Toko</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pemilik</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Alasan Penolakan</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ditolak</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($rejected as $merchant)
                        @php [$cLabel, $cClass] = isset($catBadge[$merchant->business_category]) ? [$catBadge[$merchant->business_category]['label'], $catBadge[$merchant->business_category]['class']] : ['Lainnya', 'bg-gray-100 text-gray-600']; @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($merchant->photo)
                                    <img src="{{ asset_url($merchant->photo) }}" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/></svg>
                                    </div>
                                @endif
                                <p class="font-semibold text-gray-800">{{ $merchant->store_name }}</p>
                            </div>
                        </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-700">{{ $merchant->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $merchant->user->email }}</p>
                            </td>
                            <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $cClass }}">{{ $cLabel }}</span></td>
                            <td class="px-5 py-4 text-xs text-gray-500 max-w-xs">
                                @if($merchant->rejection_reason)
                                    <span class="inline-flex items-start gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-red-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                                        {{ $merchant->rejection_reason }}
                                    </span>
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-400">{{ $merchant->updated_at->format('d M Y') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.merchants.show', $merchant) }}" class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">Detail</a>
                                    <form method="POST" action="{{ route('admin.merchants.approve', $merchant) }}">
                                        @csrf
                                        <button class="px-3 py-1.5 bg-green-600 text-white rounded-xl text-xs font-semibold hover:bg-green-700 transition">Setujui Ulang</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Mobile Rejected --}}
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($rejected as $merchant)
                @php [$cLabel, $cClass] = isset($catBadge[$merchant->business_category]) ? [$catBadge[$merchant->business_category]['label'], $catBadge[$merchant->business_category]['class']] : ['Lainnya', 'bg-gray-100 text-gray-600']; @endphp
                <div class="p-4">
                    <div class="flex items-start gap-3 mb-3">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 text-sm">{{ $merchant->store_name }}</p>
                            <p class="text-xs text-gray-500">{{ $merchant->user->name }}</p>
                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-xs font-semibold {{ $cClass }}">{{ $cLabel }}</span>
                        </div>
                        <span class="text-xs text-gray-400 flex-shrink-0">{{ $merchant->updated_at->format('d M Y') }}</span>
                    </div>
                    @if($merchant->rejection_reason)
                    <div class="mb-3 p-2.5 bg-red-50 rounded-xl">
                        <p class="text-xs text-red-600">{{ $merchant->rejection_reason }}</p>
                    </div>
                    @endif
                    <div class="flex gap-2">
                        <a href="{{ route('admin.merchants.show', $merchant) }}" class="flex-1 px-3 py-2 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold text-center">Detail</a>
                        <form method="POST" action="{{ route('admin.merchants.approve', $merchant) }}" class="flex-1">
                            @csrf
                            <button class="w-full px-3 py-2 bg-green-600 text-white rounded-xl text-xs font-semibold">Setujui Ulang</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @if($rejected->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex justify-center">
                {{ $rejected->appends(['tab' => 'rejected'])->links() }}
            </div>
            @endif
        @endif
    </div>
</div>

{{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     TAB: SUSPENDED
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
<div id="content-suspended" class="hidden">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($suspended->isEmpty())
            <div class="py-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <p class="font-semibold text-gray-500">Tidak ada merchant disuspend</p>
            </div>
        @else
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Toko</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pemilik</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Alasan Suspend</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($suspended as $merchant)
                        @php [$cLabel, $cClass] = isset($catBadge[$merchant->business_category]) ? [$catBadge[$merchant->business_category]['label'], $catBadge[$merchant->business_category]['class']] : ['Lainnya', 'bg-gray-100 text-gray-600']; @endphp
                        <tr class="hover:bg-gray-50 transition opacity-75 merchant-row" data-name="{{ strtolower($merchant->store_name . ' ' . $merchant->user->name) }}">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($merchant->photo)
                                        <img src="{{ asset_url($merchant->photo) }}" class="w-10 h-10 rounded-xl object-cover grayscale">
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-gray-700">{{ $merchant->store_name }}</p>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full text-[10px] font-bold mt-0.5">
                                            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                            Suspended
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-700">{{ $merchant->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $merchant->user->email }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $cClass }}">{{ $cLabel }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs text-gray-500 max-w-xs">
                                @if($merchant->rejection_reason)
                                    <span class="inline-flex items-start gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                                        {{ $merchant->rejection_reason }}
                                    </span>
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.merchants.show', $merchant) }}"
                                       class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">Detail</a>
                                    <form method="POST" action="{{ route('admin.merchants.unsuspend', $merchant) }}">
                                        @csrf
                                        <button onclick="return confirm('Aktifkan kembali toko {{ addslashes($merchant->store_name) }}?')"
                                            class="px-3 py-1.5 bg-green-100 text-green-700 rounded-xl text-xs font-semibold hover:bg-green-200 transition flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                            Aktifkan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Mobile Suspended --}}
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($suspended as $merchant)
                <div class="p-4 flex items-center gap-3 opacity-75 merchant-row" data-name="{{ strtolower($merchant->store_name . ' ' . $merchant->user->name) }}">
                    @if($merchant->photo)
                        <img src="{{ asset_url($merchant->photo) }}" class="w-11 h-11 rounded-xl object-cover flex-shrink-0 grayscale">
                    @else
                        <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21"/></svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-700 text-sm">{{ $merchant->store_name }}</p>
                        <p class="text-xs text-gray-500">{{ $merchant->user->name }}</p>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full text-[10px] font-bold mt-0.5">Suspended</span>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <a href="{{ route('admin.merchants.show', $merchant) }}" class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold">Detail</a>
                        <form method="POST" action="{{ route('admin.merchants.unsuspend', $merchant) }}">
                            @csrf
                            <button onclick="return confirm('Aktifkan kembali toko {{ addslashes($merchant->store_name) }}?')"
                                class="px-3 py-1.5 bg-green-100 text-green-700 rounded-xl text-xs font-semibold">Aktifkan</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @if($suspended->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex justify-center">
                {{ $suspended->appends(['tab' => 'suspended'])->links() }}
            </div>
            @endif
        @endif
    </div>
</div>

{{-- Modal Tolak --}}
<div id="reject-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 items-center justify-center p-4" style="display:none">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6" onclick="event.stopPropagation()">
        <div class="flex items-start gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Tolak Merchant</h3>
                <p class="text-sm text-gray-500 mt-0.5">Merchant: <span id="reject-merchant-name" class="font-semibold text-gray-700"></span></p>
            </div>
        </div>
        <form id="reject-form" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Alasan Penolakan <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <textarea name="rejection_reason" rows="3"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent resize-none"
                    placeholder="Contoh: Foto toko tidak jelas, dokumen tidak lengkap..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeRejectModal()"
                    class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">Batal</button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 bg-red-500 text-white rounded-xl text-sm font-semibold hover:bg-red-600 transition">Tolak Merchant</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Suspend Merchant --}}
<div id="suspend-merchant-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 items-center justify-center p-4" style="display:none">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6" onclick="event.stopPropagation()">
        <div class="flex items-start gap-3 mb-5">
            <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-800">Suspend Toko Merchant</h3>
                <p class="text-sm text-gray-500 mt-0.5">Toko: <span id="suspend-merchant-name" class="font-semibold text-gray-700"></span></p>
            </div>
        </div>
        <div class="bg-red-50 border border-red-100 rounded-xl p-3 mb-5">
            <p class="text-xs text-red-700 font-semibold mb-1">Dampak suspend toko:</p>
            <ul class="text-xs text-red-600 space-y-0.5 list-disc list-inside">
                <li>Toko tidak tampil di pencarian consumer</li>
                <li>Produk toko tidak bisa dipesan</li>
                <li>Data & riwayat pesanan tetap tersimpan</li>
                <li>Toko bisa diaktifkan kembali kapan saja</li>
            </ul>
        </div>
        <form id="suspend-merchant-form" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Alasan Suspend <span class="text-red-500">*</span>
                    <span class="text-gray-400 font-normal">(wajib diisi)</span>
                </label>
                <select id="suspend-merchant-select"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 mb-2"
                    onchange="handleMerchantReasonSelect(this)">
                    <option value="">-- Pilih alasan --</option>
                    <option value="Menjual produk yang tidak sesuai atau kadaluarsa">Produk tidak sesuai / kadaluarsa</option>
                    <option value="Laporan penipuan dari consumer">Laporan penipuan dari consumer</option>
                    <option value="Melanggar ketentuan platform Sajira">Melanggar ketentuan platform</option>
                    <option value="Tidak responsif terhadap pesanan consumer">Tidak responsif terhadap pesanan</option>
                    <option value="other">Lainnya (tulis manual)...</option>
                </select>
                <textarea id="suspend-merchant-text" rows="3"
                    class="hidden w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none"
                    placeholder="Jelaskan alasan suspend secara detail..."></textarea>
                <p id="suspend-merchant-error" class="hidden text-xs text-red-500 mt-1">Alasan suspend wajib diisi.</p>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeSuspendMerchantModal()"
                    class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">
                    Batal
                </button>
                <button type="button" onclick="submitSuspendMerchant()"
                    class="flex-1 px-4 py-2.5 bg-red-500 text-white rounded-xl text-sm font-semibold hover:bg-red-600 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    Suspend Toko
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// â”€â”€ Tab switching â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
const tabCfg = {
    pending:   { active: 'bg-yellow-500 text-white shadow-sm shadow-yellow-200', badge: 'bg-white/30 text-white' },
    approved:  { active: 'bg-green-600 text-white shadow-sm shadow-green-200',  badge: 'bg-white/30 text-white' },
    rejected:  { active: 'bg-red-500 text-white shadow-sm shadow-red-200',      badge: 'bg-white/30 text-white' },
    suspended: { active: 'bg-gray-700 text-white shadow-sm',                    badge: 'bg-white/30 text-white' },
};
const idle = 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50';
function showTab(tab) {
    history.replaceState(null, '', '?tab=' + tab);
    ['pending','approved','rejected','suspended'].forEach(t => {
        document.getElementById('content-' + t).classList.add('hidden');
        const btn = document.getElementById('tab-' + t);
        const bdg = document.getElementById('badge-' + t);
        btn.className = 'flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold transition-all ' + idle;
        bdg.className = 'min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-bold flex items-center justify-center bg-gray-100 text-gray-500';
    });
    document.getElementById('content-' + tab).classList.remove('hidden');
    const activeBtn = document.getElementById('tab-' + tab);
    activeBtn.className = 'flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold transition-all ' + tabCfg[tab].active;
    document.getElementById('badge-' + tab).className = 'min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-bold flex items-center justify-center bg-white/30 text-white';
}

// â”€â”€ Filter Dropdown â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function toggleFilterDropdown() {
    const dd = document.getElementById('filter-dropdown');
    const ch = document.getElementById('filter-chevron');
    dd.classList.toggle('hidden');
    ch.style.transform = dd.classList.contains('hidden') ? '' : 'rotate(180deg)';
}
document.addEventListener('click', function(e) {
    const btn = document.getElementById('filter-btn');
    const dd  = document.getElementById('filter-dropdown');
    if (!btn.contains(e.target) && !dd.contains(e.target)) {
        dd.classList.add('hidden');
        document.getElementById('filter-chevron').style.transform = '';
    }
});

// â”€â”€ Live Search â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
document.getElementById('merchant-search').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('.merchant-row').forEach(row => {
        const name = row.dataset.name || '';
        row.style.display = (!q || name.includes(q)) ? '' : 'none';
    });
});

// â”€â”€ Reject Modal â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function openRejectModal(id, name) {
    document.getElementById('reject-merchant-name').textContent = name;
    document.getElementById('reject-form').action = '/admin/merchants/' + id + '/reject';
    document.getElementById('reject-modal').style.display = 'flex';
}
function closeRejectModal() {
    document.getElementById('reject-modal').style.display = 'none';
}
document.getElementById('reject-modal').addEventListener('click', function(e) {
    if (e.target === this) closeRejectModal();
});

// â”€â”€ Suspend Merchant Modal â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function openSuspendMerchantModal(id, name) {
    document.getElementById('suspend-merchant-name').textContent = name;
    document.getElementById('suspend-merchant-form').action = '/admin/merchants/' + id + '/suspend';
    document.getElementById('suspend-merchant-select').value = '';
    document.getElementById('suspend-merchant-text').value = '';
    document.getElementById('suspend-merchant-text').classList.add('hidden');
    document.getElementById('suspend-merchant-error').classList.add('hidden');
    document.getElementById('suspend-merchant-modal').style.display = 'flex';
}
function closeSuspendMerchantModal() {
    document.getElementById('suspend-merchant-modal').style.display = 'none';
}
document.getElementById('suspend-merchant-modal').addEventListener('click', function(e) {
    if (e.target === this) closeSuspendMerchantModal();
});
function handleMerchantReasonSelect(select) {
    const textarea = document.getElementById('suspend-merchant-text');
    if (select.value === 'other') {
        textarea.classList.remove('hidden');
        textarea.focus();
    } else {
        textarea.classList.add('hidden');
        textarea.value = '';
    }
    document.getElementById('suspend-merchant-error').classList.add('hidden');
}
function submitSuspendMerchant() {
    const select   = document.getElementById('suspend-merchant-select');
    const textarea = document.getElementById('suspend-merchant-text');
    const errEl    = document.getElementById('suspend-merchant-error');
    const form     = document.getElementById('suspend-merchant-form');

    let reason = select.value === 'other' ? textarea.value.trim() : select.value.trim();

    if (!reason) {
        errEl.classList.remove('hidden');
        return;
    }

    let hidden = form.querySelector('input[name="suspension_reason"]');
    if (!hidden) {
        hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'suspension_reason';
        form.appendChild(hidden);
    }
    hidden.value = reason;
    form.submit();
}
// Auto-open tab dari URL
const urlTab = new URLSearchParams(window.location.search).get('tab');
if (urlTab && ['pending','approved','rejected','suspended'].includes(urlTab)) {
    showTab(urlTab);
}
</script>
@endpush




