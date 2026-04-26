@auth
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50" style="background: linear-gradient(135deg, #051F20 0%, #163832 50%, #235347 100%) !important; border-top: 2px solid rgba(142,182,155,0.3); box-shadow: 0 -4px 24px rgba(5,31,32,0.3); font-family: Manrope, sans-serif;">
    <div class="grid items-center py-2
        {{ auth()->user()->isAdmin() ? 'grid-cols-4' : (auth()->user()->isMerchant() ? 'grid-cols-5' : 'grid-cols-6') }}">

        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.dashboard') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.merchants.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.merchants*') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">storefront</span>
                <span>Merchant</span>
            </a>
            <a href="{{ route('admin.consumers.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.consumers*') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">groups</span>
                <span>Consumer</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.orders*') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                <span>Pesanan</span>
            </a>

        @elseif(auth()->user()->isMerchant())
            <a href="{{ route('merchant.dashboard') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('merchant.dashboard') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('merchant.products.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('merchant.products*') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">inventory_2</span>
                <span>Produk</span>
            </a>
            <a href="{{ route('merchant.orders.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('merchant.orders*') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">package_2</span>
                <span>Pesanan</span>
            </a>
            <a href="{{ route('merchant.profile.edit') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('merchant.profile*') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">store</span>
                <span>Toko</span>
            </a>
            <button onclick="toggleMerchantMore()" class="flex flex-col items-center text-xs text-gray-500">
                <span class="material-symbols-outlined text-[22px]">more_horiz</span>
                <span>Lainnya</span>
            </button>

        @else
            <a href="{{ route('consumer.home') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('consumer.home') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">home</span>
                <span>Beranda</span>
            </a>
            <a href="{{ route('consumer.browse') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('consumer.browse') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">travel_explore</span>
                <span>Browse</span>
            </a>
            <a href="{{ route('consumer.cart.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('consumer.cart*') ? 'text-green-600' : 'text-gray-500' }} relative">
                <span class="material-symbols-outlined text-[22px]">shopping_cart</span>
                <span id="bottom-cart-badge" class="absolute -top-1 right-1 bg-green-500 text-white text-[10px] font-bold rounded-full min-w-[16px] h-4 items-center justify-center px-0.5 border-2 border-white hidden"></span>
                <span>Keranjang</span>
            </a>
            <a href="{{ route('consumer.orders.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('consumer.orders*') ? 'text-green-600' : 'text-gray-500' }} relative">
                <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                @php
                    $pendingOrdersCount = \App\Models\Order::where('consumer_id', auth()->id())
                        ->whereIn('status', ['pending', 'paid', 'processing', 'shipped'])
                        ->count();
                @endphp
                @if(!request()->routeIs('consumer.orders*') && $pendingOrdersCount > 0)
                    <span class="absolute -top-1 right-1 bg-red-500 text-white text-[10px] rounded-full min-w-[16px] h-4 flex items-center justify-center font-bold px-0.5">{{ $pendingOrdersCount }}</span>
                @endif
                <span>Pesanan</span>
            </a>
            <a href="{{ route('consumer.profile.edit') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('consumer.profile*') ? 'text-green-600' : 'text-gray-500' }}">
                <span class="material-symbols-outlined text-[22px]">person</span>
                <span>Profil</span>
            </a>
            <button onclick="toggleConsumerMore()" class="flex flex-col items-center text-xs" style="color: rgba(218,241,222,0.7);">
                <span class="material-symbols-outlined text-[22px]">more_horiz</span>
                <span>Lainnya</span>
            </button>
        @endif
    </div>
</nav>

{{-- More Menu Merchant --}}
@if(auth()->user()->isMerchant())
<div id="merchant-more-overlay" class="md:hidden fixed inset-0 bg-black/40 z-50 hidden" onclick="toggleMerchantMore()"></div>
<div id="merchant-more-menu" class="md:hidden fixed bottom-0 left-0 right-0 bg-white rounded-t-2xl z-50 transform translate-y-full transition-transform duration-300 ease-out" style="font-family: 'Manrope', sans-serif;">
    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
        <p class="font-semibold text-gray-700 text-sm">Menu Lainnya</p>
        <button onclick="toggleMerchantMore()" class="text-gray-400 text-xl leading-none">&times;</button>
    </div>
    <div class="p-3 pb-8 space-y-1">
        <a href="{{ route('merchant.reviews.index') }}"
           onclick="toggleMerchantMore()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('merchant.reviews*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <span class="material-symbols-outlined text-[22px]">star</span>
            <span>Ulasan</span>
        </a>
        <a href="{{ route('merchant.chat.index') }}"
           onclick="toggleMerchantMore()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('merchant.chat*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <span class="material-symbols-outlined text-[22px]">chat</span>
            <span>Chat</span>
        </a>
        <a href="{{ route('merchant.vouchers.index') }}"
           onclick="toggleMerchantMore()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('merchant.vouchers*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <span class="material-symbols-outlined text-[22px]">confirmation_number</span>
            <span>Voucher</span>
        </a>
        <a href="{{ route('merchant.exports.index') }}"
           onclick="toggleMerchantMore()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('merchant.exports*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <span class="material-symbols-outlined text-[22px]">download</span>
            <span>Export Laporan</span>
        </a>
    </div>
</div>
<script>
function toggleMerchantMore() {
    var overlay = document.getElementById('merchant-more-overlay');
    var menu    = document.getElementById('merchant-more-menu');
    if (!overlay || !menu) return;
    var isHidden = overlay.classList.contains('hidden');
    if (isHidden) {
        overlay.classList.remove('hidden');
        requestAnimationFrame(function() { menu.classList.remove('translate-y-full'); });
    } else {
        menu.classList.add('translate-y-full');
        setTimeout(function() { overlay.classList.add('hidden'); }, 300);
    }
}
</script>
@endif

{{-- More Menu Consumer --}}
@if(!auth()->user()->isAdmin() && !auth()->user()->isMerchant())
<div id="consumer-more-overlay" class="md:hidden fixed inset-0 bg-black/40 z-50 hidden" onclick="toggleConsumerMore()"></div>
<div id="consumer-more-menu" class="md:hidden fixed bottom-0 left-0 right-0 bg-white rounded-t-2xl z-50 transform translate-y-full transition-transform duration-300 ease-out" style="font-family: 'Manrope', sans-serif;">
    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
        <p class="font-semibold text-gray-700 text-sm">Menu Lainnya</p>
        <button onclick="toggleConsumerMore()" class="text-gray-400 text-xl leading-none">&times;</button>
    </div>
    <div class="p-3 pb-8 space-y-1">
        <a href="{{ route('consumer.addresses.index') }}"
           onclick="toggleConsumerMore()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('consumer.addresses*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <span class="material-symbols-outlined text-[22px]">location_on</span>
            <span>Alamat</span>
        </a>
        <a href="{{ route('consumer.favorites.index') }}"
           onclick="toggleConsumerMore()"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('consumer.favorites*') ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50' }}">
            <span class="material-symbols-outlined text-[22px]">favorite</span>
            <span>Favorit</span>
        </a>
    </div>
</div>
<script>
function toggleConsumerMore() {
    var overlay = document.getElementById('consumer-more-overlay');
    var menu    = document.getElementById('consumer-more-menu');
    if (!overlay || !menu) return;
    var isHidden = overlay.classList.contains('hidden');
    if (isHidden) {
        overlay.classList.remove('hidden');
        requestAnimationFrame(function() { menu.classList.remove('translate-y-full'); });
    } else {
        menu.classList.add('translate-y-full');
        setTimeout(function() { overlay.classList.add('hidden'); }, 300);
    }
}
</script>
@endif
@endauth







