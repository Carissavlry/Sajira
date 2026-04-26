@auth
<nav class="hidden md:flex bg-white shadow-sm border-b border-gray-100 px-6 py-3 items-center justify-between sticky top-0 z-40" style="font-family: 'Manrope', sans-serif;">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-xl font-bold text-green-600 sajira-wordmark">
        <span class="sajira-mark !w-10 !h-10 !rounded-xl">
            <span class="material-symbols-outlined">auto_awesome</span>
        </span>
        <span>Sajira</span>
    </a>

    <div class="flex items-center gap-1">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.merchants.index') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.merchants*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">storefront</span>
                <span>Merchant</span>
            </a>
            <a href="{{ route('admin.consumers.index') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.consumers*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">groups</span>
                <span>Consumer</span>
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.categories*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">sell</span>
                <span>Kategori</span>
            </a>
            <a href="{{ route('admin.orders.index') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.orders*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                <span>Pesanan</span>
            </a>
        @elseif(auth()->user()->isMerchant())
            <a href="{{ route('merchant.dashboard') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('merchant.dashboard') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('merchant.products.index') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('merchant.products*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                <span>Produk</span>
            </a>
            <a href="{{ route('merchant.orders.index') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('merchant.orders*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">package_2</span>
                <span>Pesanan</span>
            </a>
            <a href="{{ route('merchant.profile.edit') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('merchant.profile*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">store</span>
                <span>Profil Toko</span>
            </a>
        @else
            <a href="{{ route('consumer.addresses.index') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('consumer.addresses*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">location_on</span>
                <span>Alamat</span>
            </a>
            <a href="{{ route('consumer.home') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('consumer.home') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">home</span>
                <span>Beranda</span>
            </a>
            <a href="{{ route('consumer.browse') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('consumer.browse') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">travel_explore</span>
                <span>Browse</span>
            </a>
            <a href="{{ route('consumer.cart.index') }}"
            class="relative inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('consumer.cart*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                <span>Keranjang</span>
                <span id="nav-cart-badge" class="absolute -top-1 -right-1 bg-green-500 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] items-center justify-center px-1 border-2 border-white hidden"></span>
            </a>
            <a href="{{ route('consumer.orders.index') }}"
            class="relative inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('consumer.orders*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                <span>Pesanan</span>
                @php
                    $pendingOrdersCount = \App\Models\Order::where('consumer_id', auth()->id())
                        ->whereIn('status', ['pending', 'paid', 'processing', 'shipped'])
                        ->count();
                @endphp
                @if(!request()->routeIs('consumer.orders*') && $pendingOrdersCount > 0)
                    <span id="nav-orders-badge" class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] rounded-full min-w-[18px] h-[18px] flex items-center justify-center font-bold px-1 border-2 border-white">
                        {{ $pendingOrdersCount }}
                    </span>
                @else
                    <span id="nav-orders-badge" class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] rounded-full min-w-[18px] h-[18px] items-center justify-center font-bold px-1 border-2 border-white hidden">0</span>
                @endif
            </a>
            <a href="{{ route('consumer.favorites.index') }}"
            class="relative inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('consumer.favorites*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">favorite</span>
                <span>Favorit</span>
            </a>
            <a href="{{ route('consumer.profile.edit') }}"
               class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('consumer.profile*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-outlined text-[20px]">person</span>
                <span>Profil</span>
            </a>
        @endif
        {{-- Notification Bell --}}
        @php
            $unreadCount = auth()->user()->unreadNotificationsCount();
        @endphp
        <a href="{{ route('consumer.notifications.index') }}"
        class="relative inline-flex items-center justify-center w-9 h-9 rounded-lg text-gray-500 hover:bg-gray-100 transition"
        title="Notifikasi">
            <span class="material-symbols-outlined text-[20px]">notifications</span>
            @if($unreadCount > 0)
                <span id="notif-badge" class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center px-1 border-2 border-white">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            @else
                <span id="notif-badge" class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] flex items-center justify-center px-1 border-2 border-white hidden">0</span>
            @endif
        </a>
        {{-- Dark Mode Toggle --}}
        <button onclick="toggleDarkMode()" id="dark-toggle"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-gray-500 hover:bg-gray-100 transition"
            title="Toggle Dark Mode">
            <span class="material-symbols-outlined text-[20px]" id="dark-icon">dark_mode</span>
        </button>

        <div class="w-px h-5 bg-gray-200 mx-2"></div>

        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center font-bold text-green-700 text-sm">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <span class="text-sm text-gray-600 hidden lg:block max-w-24 truncate">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-1.5 text-sm text-red-500 hover:text-red-700 hover:bg-red-50 px-2 py-1 rounded-lg transition font-medium">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</nav>
@else
<nav class="hidden md:flex bg-white shadow-sm border-b border-gray-100 px-6 py-3 items-center justify-between sticky top-0 z-40" style="font-family: 'Manrope', sans-serif;">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-xl font-bold text-green-600 sajira-wordmark">
        <span class="sajira-mark !w-10 !h-10 !rounded-xl">
            <span class="material-symbols-outlined">auto_awesome</span>
        </span>
        <span>Sajira</span>
    </a>
    <div class="flex items-center gap-3">
        <a href="{{ route('login') }}"
           class="text-sm font-medium text-gray-600 hover:text-green-600 px-3 py-2 rounded-lg hover:bg-gray-50 transition">
            Masuk
        </a>
        <a href="{{ route('register') }}"
           class="text-sm font-medium bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700 transition">
            Daftar
        </a>
    </div>
</nav>
@endauth
