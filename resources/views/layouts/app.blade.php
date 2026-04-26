<!DOCTYPE html>
<html lang="id" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Platform Jual Sisa Makanan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media (max-width: 768px) {
            .max-w-2xl { max-width: 100% !important; }
            main { overflow-x: hidden !important; }
        }
         * { box-sizing: border-box; }
         body { max-width: 100vw; overflow-x: hidden; }
         main { max-width: 100%; }
        
    </style>
    <link rel="stylesheet" href="{{ asset('css/consumer-theme.css') }}">
@stack('styles')
    <style>
        .toast-wrap {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            width: max-content;
            max-width: calc(100vw - 32px);
            pointer-events: none;
        }
        .toast {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 14px;
            font-size: 13.5px;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12), 0 2px 6px rgba(0,0,0,0.08);
            pointer-events: auto;
            animation: toastIn 0.3s cubic-bezier(.21,1.02,.73,1) forwards;
            max-width: 420px;
        }
        .toast.toast-success { background:#fff; border:1.5px solid #bbf7d0; color:#15803d; }
        .toast.toast-error   { background:#fff; border:1.5px solid #fecaca; color:#b91c1c; }
        .toast.toast-info    { background:#fff; border:1.5px solid #bfdbfe; color:#1d4ed8; }
        .toast.toast-warning { background:#fff; border:1.5px solid #fde68a; color:#b45309; }
        .toast-icon {
            width: 20px; height: 20px;
            flex-shrink: 0; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .toast-success .toast-icon { background:#dcfce7; color:#16a34a; }
        .toast-error   .toast-icon { background:#fee2e2; color:#dc2626; }
        .toast-info    .toast-icon { background:#dbeafe; color:#2563eb; }
        .toast-warning .toast-icon { background:#fef3c7; color:#d97706; }
        .toast-icon svg { width:12px; height:12px; }
        .toast-close {
            margin-left: 6px; cursor: pointer; opacity: 0.5;
            background: none; border: none; padding: 0;
            display: flex; align-items: center; color: inherit;
            transition: opacity .15s;
        }
        .toast-close:hover { opacity: 1; }
        .toast-close svg { width:14px; height:14px; }
        @keyframes toastIn {
            from { opacity:0; transform:translateY(-12px) scale(0.95); }
            to   { opacity:1; transform:translateY(0) scale(1); }
        }
        @keyframes toastOut {
            from { opacity:1; transform:translateY(0) scale(1); }
            to   { opacity:0; transform:translateY(-8px) scale(0.95); }
        }
    </style>
    {{-- NProgress Loading Bar --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css"/>
    <style>
        #nprogress .bar {
            background: #16a34a !important;
            height: 3px !important;
        }
        #nprogress .peg {
            box-shadow: 0 0 10px #16a34a, 0 0 5px #16a34a !important;
        }
        #nprogress .spinner-icon {
            display: none !important;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans overflow-x-hidden">

    @include('layouts.navbar')

    {{-- Mobile Header (hanya muncul di mobile) --}}
    @auth
    @if(!auth()->user()->isAdmin() && !auth()->user()->isMerchant())
    <div class="md:hidden fixed top-0 left-0 right-0 z-40 bg-white border-b border-gray-100 px-3 py-2 flex items-center justify-between shadow-sm" style="font-family: 'Manrope', sans-serif;">
        <a href="{{ url('/') }}" class="text-lg font-bold text-green-600">Sajira</a>
        <div class="flex items-center gap-1 flex-shrink-0">
            {{-- Notif Bell --}}
            <a href="{{ route('consumer.notifications.index') }}"
                class="relative w-9 h-9 flex items-center justify-center rounded-xl text-gray-500 hover:bg-gray-100 transition">
                <span class="material-symbols-outlined text-[22px]">notifications</span>
                <span id="notif-badge-mobile" class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] font-bold rounded-full min-w-[16px] h-4 items-center justify-center px-0.5 border-2 border-white hidden"></span>
            </a>
            {{-- Dark Mode Toggle --}}
            <button onclick="toggleDarkMode()"
                class="w-9 h-9 flex items-center justify-center rounded-xl text-gray-500 hover:bg-gray-100 transition">
                <span class="material-symbols-outlined text-[22px]" id="dark-icon-mobile">dark_mode</span>
            </button>
        </div>
    </div>
    {{-- Spacer biar konten tidak ketutup header --}}
    <div class="md:hidden h-14"></div>
    @endif
    @endauth

    {{-- Toast Container --}}
    <div class="toast-wrap" id="toast-container">

        @if(session('success'))
        <div class="toast toast-success" id="toast-success">
            <div class="toast-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <span>{{ session('success') }}</span>
            <button class="toast-close" onclick="closeToast('toast-success')">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="toast toast-error" id="toast-error">
            <div class="toast-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <span>{{ session('error') }}</span>
            <button class="toast-close" onclick="closeToast('toast-error')">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

        @if(session('info'))
        <div class="toast toast-info" id="toast-info">
            <div class="toast-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                </svg>
            </div>
            <span>{{ session('info') }}</span>
            <button class="toast-close" onclick="closeToast('toast-info')">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

        @if(session('warning'))
        <div class="toast toast-warning" id="toast-warning">
            <div class="toast-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
            </div>
            <span>{{ session('warning') }}</span>
            <button class="toast-close" onclick="closeToast('toast-warning')">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

    </div>

    <main class="pb-20 md:pb-6">
        @yield('content')
    </main>

    @include('layouts.bottom-nav')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.js"></script>
    <script>
    NProgress.configure({ minimum: 0.08, speed: 150, trickleSpeed: 50, showSpinner: false });
    window.addEventListener('load', function() { NProgress.done(); });
    window.addEventListener('beforeunload', function() { NProgress.start(); });
    </script>

    @stack('scripts')

    <script>
        // â”€â”€ Toast Functions â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        document.addEventListener('DOMContentLoaded', function() {
            ['toast-success','toast-error','toast-info','toast-warning'].forEach(function(id) {
                const el = document.getElementById(id);
                if (el) setTimeout(function() { closeToast(id); }, 4000);
            });
        });

        function closeToast(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.style.animation = 'toastOut 0.25s ease forwards';
            setTimeout(function() { el.remove(); }, 250);
        }

        function showToast(message, type) {
            type = type || 'success';
            const icons = {
                success: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>',
                error:   '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>',
                info:    '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>',
                warning: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>',
            };
            const id  = 'toast-js-' + Date.now();
            const div = document.createElement('div');
            div.id        = id;
            div.className = 'toast toast-' + type;
            div.innerHTML =
                '<div class="toast-icon">' + icons[type] + '</div>'
                + '<span>' + message + '</span>'
                + '<button class="toast-close" onclick="closeToast(\'' + id + '\')">'
                + '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>'
                + '</button>';
            const container = document.getElementById('toast-container');
            if (container) {
                container.appendChild(div);
                setTimeout(function() { closeToast(id); }, 4000);
            }
        }

        // â”€â”€ Badge Helper â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        function updateBadge(ids, count, hide) {
            ids.forEach(function(id) {
                var el = document.getElementById(id);
                if (!el) return;
                if (hide || count <= 0) {
                    el.classList.add('hidden');
                    el.classList.remove('flex');
                } else {
                    el.textContent = count;
                    el.classList.remove('hidden');
                    el.classList.add('flex');
                }
            });
        }

        // â”€â”€ Cart Badge â€” pure localStorage â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        window.updateCartBadge = function(totalItems) {
            var ids = ['nav-cart-badge', 'bottom-cart-badge'];
            if (totalItems > 0) {
                localStorage.setItem('cart_badge', totalItems);
            } else {
                localStorage.removeItem('cart_badge');
            }
            ids.forEach(function(id) {
                var el = document.getElementById(id);
                if (!el) return;
                if (totalItems > 0) {
                    el.textContent = totalItems;
                    el.classList.remove('hidden');
                    el.classList.add('flex');
                } else {
                    el.classList.add('hidden');
                    el.classList.remove('flex');
                }
            });
        };

        // â”€â”€ Init badge saat halaman load â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        document.addEventListener('DOMContentLoaded', function() {
            var onCartPage = window.location.pathname.includes('/cart');

            if (onCartPage) {
                // Buka halaman cart â†’ hapus badge permanen
                localStorage.removeItem('cart_badge');
                ['nav-cart-badge', 'bottom-cart-badge'].forEach(function(id) {
                    var el = document.getElementById(id);
                    if (!el) return;
                    el.classList.add('hidden');
                    el.classList.remove('flex');
                });
                return;
            }

            // Halaman lain â†’ baca dari localStorage, tampilkan kalau ada
            var saved = localStorage.getItem('cart_badge');
            if (saved && parseInt(saved) > 0) {
                ['nav-cart-badge', 'bottom-cart-badge'].forEach(function(id) {
                    var el = document.getElementById(id);
                    if (!el) return;
                    el.textContent = saved;
                    el.classList.remove('hidden');
                    el.classList.add('flex');
                });
            }
        });

        // â”€â”€ Orders Badge: update dari luar jika diperlukan â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        window.updateOrdersBadge = function(count) {
            var onOrdersPage = window.location.pathname.includes('/orders');
            updateBadge(['nav-orders-badge', 'bottom-orders-badge'], count, onOrdersPage);
        };

        document.addEventListener('DOMContentLoaded', function() {
            var path = window.location.pathname;

            // â”€â”€ Hilangkan cart badge saat di halaman keranjang â”€â”€â”€â”€â”€â”€â”€
            if (path.includes('/cart')) {
                updateBadge(['nav-cart-badge', 'bottom-cart-badge'], 0, true);
            }

            // â”€â”€ Hilangkan orders badge saat di halaman pesanan â”€â”€â”€â”€â”€â”€â”€
            if (path.includes('/orders')) {
                updateBadge(['nav-orders-badge', 'bottom-orders-badge'], 0, true);
            }

            // â”€â”€ Intercept klik link ke /cart â†’ langsung hilangkan badge
            document.querySelectorAll('a[href*="/cart"]').forEach(function(link) {
                link.addEventListener('click', function() {
                    updateBadge(['nav-cart-badge', 'bottom-cart-badge'], 0, true);
                });
            });

            // â”€â”€ Intercept klik link ke /orders â†’ langsung hilangkan badge
            document.querySelectorAll('a[href*="/orders"]').forEach(function(link) {
                link.addEventListener('click', function() {
                    updateBadge(['nav-orders-badge', 'bottom-orders-badge'], 0, true);
                });
            });
        });

        // â”€â”€ Dark Mode â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        function applyDarkMode(dark) {
            const html = document.getElementById('html-root');
            const icon = document.getElementById('dark-icon');
            const iconMobile = document.getElementById('dark-icon-mobile');
            if (dark) {
                html.classList.add('dark');
                if (icon) icon.textContent = 'light_mode';
                if (iconMobile) iconMobile.textContent = 'light_mode';
            } else {
                html.classList.remove('dark');
                if (icon) icon.textContent = 'dark_mode';
                if (iconMobile) iconMobile.textContent = 'dark_mode';
            }
        }

        function toggleDarkMode() {
            const isDark = document.getElementById('html-root').classList.contains('dark');
            localStorage.setItem('darkMode', !isDark ? '1' : '0');
            applyDarkMode(!isDark);
        }

        // Init saat halaman load
        (function() {
            const saved = localStorage.getItem('darkMode');
            applyDarkMode(saved === '1');
        })();

        // â”€â”€ Notification Badge Polling â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        @auth
        @if(auth()->user()->role === 'consumer')
        function fetchUnreadCount() {
            fetch('{{ route("consumer.notifications.unread") }}', {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            })
            .then(r => r.json())
            .then(data => {
                const badge = document.getElementById('notif-badge');
                if (!badge) return;
                if (data.count > 0) {
                    badge.textContent = data.count > 9 ? '9+' : data.count;
                    badge.classList.remove('hidden');
                    badge.classList.add('flex');
                } else {
                    badge.classList.add('hidden');
                    badge.classList.remove('flex');
                }
            })
            .catch(() => {});
        }

        // Polling setiap 30 detik
        setInterval(fetchUnreadCount, 10000);
        @endif
        @endauth

    </script>
    @stack('scripts')
</body>
</html>


