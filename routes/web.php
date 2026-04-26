<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Consumer\FavoriteController;

// ── OAuth Choose Role ─────────────────────────────────────────────────────────
Route::get('/oauth/choose-role', function () {
    if (!session('oauth_pending')) {
        return view('landing.index');
    }
    return view('auth.oauth-choose-role');
})->name('oauth.choose-role');

Route::post('/oauth/choose-role', function () {
    $pending = session('oauth_pending');
    if (!$pending) return view('landing.index');

    $role = request()->validate(['role' => 'required|in:consumer,merchant'])['role'];

    $user = \App\Models\User::create([
        'name'              => $pending['name'],
        'email'             => $pending['email'],
        'password'          => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(32)),
        'role'              => $role,
        'photo'             => $pending['photo'],
        'oauth_prov'        => $pending['provider'],
        'oauth_id'          => $pending['id'],
        'email_verified_at' => now(),
    ]);

    session()->forget('oauth_pending');
    \Illuminate\Support\Facades\Auth::login($user, true);

    return match($role) {
        'merchant' => redirect()->route('merchant.onboarding')
                        ->with('success', 'Akun merchant berhasil dibuat! Lengkapi profil toko Anda.'),
        default    => redirect()->route('consumer.home')
                        ->with('success', 'Selamat datang di Sajira!'),
    };
})->name('oauth.choose-role.store');

// ── Halaman Utama ─────────────────────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return match(auth()->user()->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'merchant' => redirect()->route('merchant.dashboard'),
            default    => redirect()->route('consumer.home'),
        };
    }
    return view('landing.index');
});

// ── OAuth Socialite ───────────────────────────────────────────────────────────
Route::get('/auth/{provider}/redirect', [SocialiteController::class, 'redirect'])
    ->name('auth.redirect');
Route::get('/auth/{provider}/callback', [SocialiteController::class, 'callback'])
    ->name('auth.callback');

// ── Auth Routes (Breeze) ──────────────────────────────────────────────────────
require __DIR__.'/auth.php';

// ══════════════════════════════════════════════════════════════════════════════
// ADMIN ROUTES
// ══════════════════════════════════════════════════════════════════════════════
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'role:admin'])
    ->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard');

    // Merchant
    Route::get('/merchants', [\App\Http\Controllers\Admin\MerchantController::class, 'index'])
        ->name('merchants.index');
    Route::get('/merchants/{merchant}', [\App\Http\Controllers\Admin\MerchantController::class, 'show'])
        ->name('merchants.show');
    Route::post('/merchants/{merchant}/approve',   [\App\Http\Controllers\Admin\MerchantController::class, 'approve'])
        ->name('merchants.approve');
    Route::post('/merchants/{merchant}/reject',    [\App\Http\Controllers\Admin\MerchantController::class, 'reject'])
        ->name('merchants.reject');
    Route::post('/merchants/{merchant}/suspend',   [\App\Http\Controllers\Admin\MerchantController::class, 'suspend'])
        ->name('merchants.suspend');
    Route::post('/merchants/{merchant}/unsuspend', [\App\Http\Controllers\Admin\MerchantController::class, 'unsuspend'])
        ->name('merchants.unsuspend');
    Route::get('/merchants/export/csv', [\App\Http\Controllers\Admin\MerchantController::class, 'exportCsv'])->name('merchants.export');

    // Consumer
    Route::get('/consumers', [\App\Http\Controllers\Admin\ConsumerController::class, 'index'])
        ->name('consumers.index');
    Route::get('/consumers/export/csv', [\App\Http\Controllers\Admin\ConsumerController::class, 'exportCsv'])
        ->name('consumers.export');
    Route::get('/consumers/{user}', [\App\Http\Controllers\Admin\ConsumerController::class, 'show'])
        ->name('consumers.show');
    Route::post('/consumers/{user}/suspend', [\App\Http\Controllers\Admin\ConsumerController::class, 'suspend'])
        ->name('consumers.suspend');
    Route::post('/consumers/{user}/unsuspend', [\App\Http\Controllers\Admin\ConsumerController::class, 'unsuspend'])
        ->name('consumers.unsuspend');

    // Kategori
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Voucher
    Route::get('/vouchers', [\App\Http\Controllers\Admin\VoucherController::class, 'index'])
        ->name('vouchers.index');

    // Pesanan
    Route::get('/orders/export/csv', [\App\Http\Controllers\Admin\OrderMonitorController::class, 'exportCsv'])
        ->name('orders.export');
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderMonitorController::class, 'index'])
        ->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Admin\OrderMonitorController::class, 'show'])
        ->name('orders.show');
    Route::post('/orders/{order}/verify-payment', [\App\Http\Controllers\Admin\OrderMonitorController::class, 'verifyPayment'])
        ->name('orders.verify-payment');
    Route::post('/orders/{order}/reject-payment', [\App\Http\Controllers\Admin\OrderMonitorController::class, 'rejectPayment'])
        ->name('orders.reject-payment');
});

// ══════════════════════════════════════════════════════════════════════════════
// MERCHANT ROUTES
// ══════════════════════════════════════════════════════════════════════════════
Route::prefix('merchant')
    ->name('merchant.')
    ->middleware(['auth', 'verified', 'role:merchant'])
    ->group(function () {

    // Halaman publik (tidak butuh merchant.status)
    Route::get('/onboarding', [\App\Http\Controllers\Merchant\OnboardingController::class, 'index'])
        ->name('onboarding');
    Route::post('/onboarding', [\App\Http\Controllers\Merchant\OnboardingController::class, 'store'])
        ->name('onboarding.store');
    Route::get('/pending', [\App\Http\Controllers\Merchant\OnboardingController::class, 'pending'])
        ->name('pending');

    // Halaman suspended — khusus merchant yg disuspend
    Route::get('/suspended', function () {
        $profile = auth()->user()->merchantProfile;
        // Kalau tidak suspended, redirect ke dashboard
        if (!$profile || !$profile->isSuspended()) {
            return redirect()->route('merchant.dashboard');
        }
        return view('merchant.suspended');
    })->name('suspended');

    // Semua route yang butuh status approved
    Route::middleware('merchant.status')->group(function () {

        // Chat
        Route::get('/orders/{order}/chat', [\App\Http\Controllers\Merchant\ChatController::class, 'show'])->name('orders.chat');
        Route::post('/orders/{order}/chat', [\App\Http\Controllers\Merchant\ChatController::class, 'send'])->name('orders.chat.send');
        Route::get('/orders/{order}/chat/poll', [\App\Http\Controllers\Merchant\ChatController::class, 'poll'])->name('orders.chat.poll');
        Route::get('/chats', [\App\Http\Controllers\Merchant\ChatController::class, 'index'])->name('chats.index');

        // Vouchers
        Route::get('/vouchers', [\App\Http\Controllers\Merchant\VoucherController::class, 'index'])->name('vouchers.index');
        Route::get('/vouchers/create', [\App\Http\Controllers\Merchant\VoucherController::class, 'create'])->name('vouchers.create');
        Route::post('/vouchers', [\App\Http\Controllers\Merchant\VoucherController::class, 'store'])->name('vouchers.store');
        Route::delete('/vouchers/{voucher}', [\App\Http\Controllers\Merchant\VoucherController::class, 'destroy'])->name('vouchers.destroy');
        Route::patch('/vouchers/{voucher}/toggle', [\App\Http\Controllers\Merchant\VoucherController::class, 'toggle'])->name('vouchers.toggle');
        Route::get('/vouchers/{voucher}/edit', [\App\Http\Controllers\Merchant\VoucherController::class, 'edit'])->name('vouchers.edit');
        Route::patch('/vouchers/{voucher}', [\App\Http\Controllers\Merchant\VoucherController::class, 'update'])->name('vouchers.update');

        Route::get('/dashboard', [\App\Http\Controllers\Merchant\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('products', \App\Http\Controllers\Merchant\ProductController::class);
        Route::patch('/products/{product}/toggle', [\App\Http\Controllers\Merchant\ProductController::class, 'toggle'])
            ->name('products.toggle');

        Route::get('/orders', [\App\Http\Controllers\Merchant\OrderController::class, 'index'])
            ->name('orders.index');
        Route::get('/orders/{order}', [\App\Http\Controllers\Merchant\OrderController::class, 'show'])
            ->name('orders.show');
        Route::patch('/orders/{order}/status', [\App\Http\Controllers\Merchant\OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');
        Route::post('/orders/{order}/confirm-order', [\App\Http\Controllers\Merchant\OrderController::class, 'confirmOrder'])
            ->name('orders.confirmOrder');
        Route::post('/orders/{order}/reject-order', [\App\Http\Controllers\Merchant\OrderController::class, 'rejectOrder'])
            ->name('orders.rejectOrder');
        Route::post('/orders/{order}/confirm-payment', [\App\Http\Controllers\Merchant\OrderController::class, 'confirmPayment'])
            ->name('orders.confirmPayment');
        Route::post('/orders/{order}/reject-payment', [\App\Http\Controllers\Merchant\OrderController::class, 'rejectPayment'])
            ->name('orders.rejectPayment');
        Route::get('/reviews', [\App\Http\Controllers\Merchant\ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{review}/reply', [\App\Http\Controllers\Merchant\ReviewController::class, 'reply'])
            ->name('reviews.reply');
        Route::delete('/reviews/{review}/reply', [\App\Http\Controllers\Merchant\ReviewController::class, 'deleteReply'])
            ->name('reviews.deleteReply');

        Route::get('/profile', [\App\Http\Controllers\Merchant\ProfileController::class, 'edit'])
            ->name('profile.edit');
        Route::patch('/profile', [\App\Http\Controllers\Merchant\ProfileController::class, 'update'])
            ->name('profile.update');

        Route::get('/export/orders', [\App\Http\Controllers\Merchant\ExportController::class, 'orders'])
            ->name('export.orders');
    });
});

// ══════════════════════════════════════════════════════════════════════════════
// CONSUMER ROUTES
// ══════════════════════════════════════════════════════════════════════════════
Route::prefix('consumer')
    ->name('consumer.')
    ->middleware(['auth', 'verified', 'role:consumer', 'suspended'])
    ->group(function () {

    Route::get('/home', [\App\Http\Controllers\Consumer\HomeController::class, 'index'])
        ->name('home');
    Route::get('/search', [\App\Http\Controllers\Consumer\HomeController::class, 'search'])
        ->name('search');
    Route::get('/merchants/all-map', [\App\Http\Controllers\Consumer\HomeController::class, 'allMerchantsMap'])
    ->name('merchants.allmap');

    Route::get('/addresses', [\App\Http\Controllers\Consumer\AddressController::class, 'index'])
        ->name('addresses.index');
    Route::post('/addresses', [\App\Http\Controllers\Consumer\AddressController::class, 'store'])
        ->name('addresses.store');
    Route::patch('/addresses/{address}/default', [\App\Http\Controllers\Consumer\AddressController::class, 'setDefault'])
        ->name('addresses.setDefault');
    Route::delete('/addresses/{address}', [\App\Http\Controllers\Consumer\AddressController::class, 'destroy'])
        ->name('addresses.destroy');
    Route::get('/reverse-geocode', [\App\Http\Controllers\Consumer\AddressController::class, 'reverseGeocode'])
        ->name('reverseGeocode');

    Route::get('/merchants/{merchant}', [\App\Http\Controllers\Consumer\MerchantController::class, 'show'])
        ->name('merchants.show');
    Route::get('/products/{product}', [\App\Http\Controllers\Consumer\ProductController::class, 'show'])
        ->name('products.show');

    Route::get('/browse', [\App\Http\Controllers\Consumer\BrowseController::class, 'index'])
        ->name('browse');

    Route::get('/cart', [\App\Http\Controllers\Consumer\CartController::class, 'index'])
        ->name('cart.index');
    Route::post('/cart/add', [\App\Http\Controllers\Consumer\CartController::class, 'add'])
        ->name('cart.add');
    Route::patch('/cart/update', [\App\Http\Controllers\Consumer\CartController::class, 'update'])
        ->name('cart.update');
    Route::delete('/cart/remove', [\App\Http\Controllers\Consumer\CartController::class, 'remove'])
        ->name('cart.remove');
    Route::delete('/cart/clear', [\App\Http\Controllers\Consumer\CartController::class, 'clear'])
        ->name('cart.clear');

    Route::get('/checkout', [\App\Http\Controllers\Consumer\CheckoutController::class, 'index'])
        ->name('checkout.index');
    Route::post('/checkout', [\App\Http\Controllers\Consumer\CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::post('/orders/{order}/payment', [\App\Http\Controllers\Consumer\PaymentController::class, 'upload'])
        ->name('orders.payment');
    Route::get('/orders', [\App\Http\Controllers\Consumer\OrderController::class, 'index'])
        ->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Consumer\OrderController::class, 'show'])
        ->name('orders.show');
    Route::post('/orders/{order}/cancel', [\App\Http\Controllers\Consumer\OrderController::class, 'cancel'])
        ->name('orders.cancel');
    Route::post('orders/{order}/reorder', [\App\Http\Controllers\Consumer\OrderController::class, 'reorder'])->name('orders.reorder');

    Route::get('/profile', [\App\Http\Controllers\Consumer\ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\Consumer\ProfileController::class, 'update'])
        ->name('profile.update');
    
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{merchant}', [\App\Http\Controllers\Consumer\FavoriteController::class, 'toggle'])
        ->name('favorites.toggle');

    Route::post('/orders/{order}/review', [\App\Http\Controllers\Consumer\ReviewController::class, 'store'])
        ->name('orders.review');

    Route::delete('/cart/clear-merchant', [\App\Http\Controllers\Consumer\CartController::class, 'clearMerchant'])
        ->name('cart.clearMerchant');

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\Consumer\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\Consumer\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::get('/notifications/unread-count', [\App\Http\Controllers\Consumer\NotificationController::class, 'unreadCount'])->name('notifications.unread');

    Route::post('/voucher/check', [\App\Http\Controllers\Consumer\VoucherController::class, 'check'])
    ->name('voucher.check');

    // Chat
    Route::get('/orders/{order}/chat', [\App\Http\Controllers\Consumer\ChatController::class, 'show'])->name('orders.chat');
    Route::post('/orders/{order}/chat', [\App\Http\Controllers\Consumer\ChatController::class, 'send'])->name('orders.chat.send');
    Route::get('/orders/{order}/chat/poll', [\App\Http\Controllers\Consumer\ChatController::class, 'poll'])->name('orders.chat.poll');

    });
