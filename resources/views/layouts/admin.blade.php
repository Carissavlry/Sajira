<!DOCTYPE html>
<html lang="id" id="html-root" style="background-color: #163832;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sajira Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media (max-width: 768px) {
            body { overflow-x: hidden; }
            .flex-1.flex.flex-col.md\:ml-64 { overflow-x: hidden; max-width: 100vw; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}">
    @stack('styles')
    <style>
        @keyframes slideDown {
            from { opacity:0; transform:translateY(-8px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .flash-notif { animation: slideDown .3s ease; }
    </style>
</head>
<body class="min-h-screen" style="font-family: Manrope, sans-serif; margin: 0; padding: 0; overflow-x: hidden;">
<div class="flex min-h-screen" style="background-color: #f8faf9;">
    <aside class="hidden md:flex flex-col w-64 bg-white shadow-sm border-r border-gray-200 fixed top-0 h-full z-30">
        <div class="p-6 border-b border-gray-100">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="sajira-mark !w-10 !h-10 !rounded-xl">
                    <span class="material-symbols-outlined">auto_awesome</span>
                </span>
                <div>
                    <p class="font-bold text-green-600 leading-none sajira-wordmark text-lg">Sajira</p>
                    <p class="text-xs text-gray-400">Admin Panel</p>
                </div>
            </a>
        </div>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[22px]">dashboard</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.merchants.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.merchants*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[22px]">storefront</span>
                <span>Verifikasi Merchant</span>
                @php $pendingCount = \App\Models\MerchantProfile::where('status','pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto bg-yellow-400 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.consumers.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.consumers*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[22px]">groups</span>
                <span>Data Consumer</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.categories*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[22px]">sell</span>
                <span>Kategori</span>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.orders*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                <span>Monitor Pesanan</span>
            </a>
            <a href="{{ route('admin.vouchers.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.vouchers*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[22px]">local_activity</span>
                <span>Monitor Voucher</span>
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <div class="flex items-center gap-3 mb-3 px-2">
                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 text-sm text-red-500 hover:bg-red-50 rounded-xl transition">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col md:ml-64">
        <header class="bg-white border-b border-gray-200 px-4 md:px-6 py-3 md:py-4 flex items-center justify-between sticky top-0 z-20">
            <div>
                <h1 class="text-base md:text-lg font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
                <p class="text-xs text-gray-400">Sajira Admin Panel</p>
            </div>
            <div class="flex items-center gap-2 md:gap-3">
                <button onclick="toggleDarkMode()"
                    class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200 transition">
                    <span id="dark-icon">ðŸŒ™</span>
                </button>
                @php $pendingCount = \App\Models\MerchantProfile::where('status','pending')->count(); @endphp
                @if($pendingCount > 0)
                    <a href="{{ route('admin.merchants.index') }}"
                       class="flex items-center gap-1.5 bg-yellow-50 border border-yellow-200 text-yellow-700 text-xs font-medium px-2 md:px-3 py-1.5 rounded-full hover:bg-yellow-100 transition">
                        <span class="material-symbols-outlined text-[16px]">warning</span>
                        <span>{{ $pendingCount }} pending</span>
                    </a>
                @endif
                <span class="text-xs text-gray-500 hidden md:block">{{ now()->format('d M Y') }}</span>
            </div>
        </header>

        {{-- Ã¢â€â‚¬Ã¢â€â‚¬ Flash Notifications (auto-dismiss 3 detik) Ã¢â€â‚¬Ã¢â€â‚¬ --}}
        @php
            $flashes = [
                'success'   => ['bg'=>'bg-green-50',  'border'=>'border-green-200',  'text'=>'text-green-700',  'icon'=>'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                'error'     => ['bg'=>'bg-red-50',    'border'=>'border-red-200',    'text'=>'text-red-700',    'icon'=>'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                'warning'   => ['bg'=>'bg-yellow-50', 'border'=>'border-yellow-200', 'text'=>'text-yellow-700', 'icon'=>'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z'],
                'info'      => ['bg'=>'bg-blue-50',   'border'=>'border-blue-200',   'text'=>'text-blue-700',   'icon'=>'M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z'],
                'suspended' => ['bg'=>'bg-red-50',    'border'=>'border-red-200',    'text'=>'text-red-700',    'icon'=>'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ];
        @endphp
        @foreach($flashes as $key => $s)
            @if(session($key))
            <div id="flash-{{ $key }}"
                 class="flash-notif mx-4 md:mx-6 mt-4 {{ $s['bg'] }} {{ $s['border'] }} {{ $s['text'] }} border text-sm px-4 py-3 rounded-xl flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}"/>
                    </svg>
                    <span>{{ session($key) }}</span>
                </div>
                <button onclick="dismissFlash('{{ $key }}')"
                    class="opacity-40 hover:opacity-100 transition flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @endif
        @endforeach
        <div class="md:hidden h-0" id="scroll-anchor"></div>
        <main class="flex-1 p-4 md:p-6 pb-24 md:pb-6">
            @yield('content')
        </main>
    </div>
</div>

{{-- Bottom Nav Mobile --}}
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-40 safe-area-pb" style="font-family: 'Manrope', sans-serif;">
    <div class="grid grid-cols-5 h-16">
        <a href="{{ route('admin.dashboard') }}"
           class="flex flex-col items-center justify-center gap-0.5 transition {{ request()->routeIs('admin.dashboard') ? 'text-green-600' : 'text-gray-400' }}">
            <span class="material-symbols-outlined text-[22px]">dashboard</span>
            <span class="text-[10px]">Dashboard</span>
        </a>
        <a href="{{ route('admin.merchants.index') }}"
           class="flex flex-col items-center justify-center gap-0.5 transition relative {{ request()->routeIs('admin.merchants*') ? 'text-green-600' : 'text-gray-400' }}">
            <span class="material-symbols-outlined text-[22px]">storefront</span>
            <span class="text-[10px]">Merchant</span>
            @if(isset($pendingCount) && $pendingCount > 0)
                <span class="absolute top-1 right-4 w-4 h-4 bg-yellow-400 text-white text-[9px] font-bold rounded-full flex items-center justify-center">
                    {{ $pendingCount }}
                </span>
            @endif
        </a>
        <a href="{{ route('admin.consumers.index') }}"
           class="flex flex-col items-center justify-center gap-0.5 transition relative {{ request()->routeIs('admin.consumers*') ? 'text-green-600' : 'text-gray-400' }}">
            <span class="material-symbols-outlined text-[22px]">groups</span>
            <span class="text-[10px]">Consumer</span>
        </a>
        <a href="{{ route('admin.categories.index') }}"
           class="flex flex-col items-center justify-center gap-0.5 transition {{ request()->routeIs('admin.categories*') ? 'text-green-600' : 'text-gray-400' }}">
            <span class="material-symbols-outlined text-[22px]">sell</span>
            <span class="text-[10px]">Kategori</span>
        </a>
        <button onclick="toggleMoreMenu()"
           class="flex flex-col items-center justify-center gap-0.5 transition {{ request()->routeIs('admin.orders*') ? 'text-green-600' : 'text-gray-400' }}"
           id="btn-more">
            <span class="material-symbols-outlined text-[22px]">more_horiz</span>
            <span class="text-[10px]">Lainnya</span>
        </button>
    </div>
</nav>

<div id="more-menu-overlay" class="md:hidden fixed inset-0 bg-black/40 z-50 hidden" onclick="toggleMoreMenu()"></div>
<div id="more-menu" class="md:hidden fixed bottom-0 left-0 right-0 bg-white rounded-t-2xl z-50 transform translate-y-full transition-transform duration-300 ease-out" style="font-family: 'Manrope', sans-serif;">
    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
        <p class="font-semibold text-gray-700 text-sm">Menu Lainnya</p>
        <button onclick="toggleMoreMenu()" class="text-gray-400 text-xl leading-none">&times;</button>
    </div>
    <div class="p-3 pb-8 space-y-1">
        <a href="{{ route('admin.orders.index') }}"
           onclick="toggleMoreMenu()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.orders*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <span class="material-symbols-outlined text-[22px]">receipt_long</span>
            <span>Monitor Pesanan</span>
        </a>
        <a href="{{ route('admin.vouchers.index') }}"
           onclick="toggleMoreMenu()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.vouchers*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <span class="material-symbols-outlined text-[22px]">local_activity</span>
            <span>Monitor Voucher</span>
        </a>
        <div class="border-t border-gray-100 my-2"></div>
        <div class="flex items-center gap-3 px-4 py-2">
            <div class="w-9 h-9 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold text-sm">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400">Administrator</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition">
                <span class="material-symbols-outlined text-[22px]">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>

<script>
// Ã¢â€â‚¬Ã¢â€â‚¬ Auto-dismiss flash 3 detik Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬
document.addEventListener('DOMContentLoaded', function () {
    ['success','error','warning','info','suspended'].forEach(function(key) {
        var el = document.getElementById('flash-' + key);
        if (!el) return;
        setTimeout(function() { dismissFlash(key); }, 3000);
    });
});

function dismissFlash(key) {
    var el = document.getElementById('flash-' + key);
    if (!el) return;
    el.style.transition = 'opacity .4s ease, transform .4s ease, max-height .5s ease, margin .5s ease, padding .5s ease';
    el.style.opacity    = '0';
    el.style.transform  = 'translateY(-8px)';
    el.style.maxHeight  = el.scrollHeight + 'px';
    requestAnimationFrame(function() {
        requestAnimationFrame(function() {
            el.style.maxHeight  = '0';
            el.style.marginTop  = '0';
            el.style.paddingTop = '0';
            el.style.paddingBottom = '0';
            el.style.overflow   = 'hidden';
        });
    });
    setTimeout(function() { if (el) el.remove(); }, 520);
}

// Ã¢â€â‚¬Ã¢â€â‚¬ Mobile bottom menu Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬
function toggleMoreMenu() {
    var overlay = document.getElementById('more-menu-overlay');
    var menu    = document.getElementById('more-menu');
    var isHidden = overlay.classList.contains('hidden');
    if (isHidden) {
        overlay.classList.remove('hidden');
        requestAnimationFrame(function() { menu.classList.remove('translate-y-full'); });
    } else {
        menu.classList.add('translate-y-full');
        setTimeout(function() { overlay.classList.add('hidden'); }, 300);
    }
}
// Reset scroll ke atas saat load halaman
window.addEventListener('load', function() {
    window.scrollTo(0, 0);
});
</script>
<script>
function applyDarkMode(dark) {
    const html = document.documentElement;
    const icon = document.getElementById('dark-icon');
    if (dark) {
        html.classList.add('dark');
        html.setAttribute('data-theme', 'dark');
        if (icon) icon.innerHTML = '<span class="material-symbols-outlined" style="font-size:18px;color:inherit">light_mode</span>';
    } else {
        html.classList.remove('dark');
        html.removeAttribute('data-theme');
        if (icon) icon.innerHTML = '<span class="material-symbols-outlined" style="font-size:18px;color:inherit">dark_mode</span>';
    }
}
function toggleDarkMode() {
    const isDark = document.getElementById('html-root').classList.contains('dark');
    localStorage.setItem('darkMode', !isDark ? '1' : '0');
    applyDarkMode(!isDark);
}
(function() {
    const saved = localStorage.getItem('darkMode');
    applyDarkMode(saved === '1');
})();
</script>
@stack('scripts')
</body>
</html>


















