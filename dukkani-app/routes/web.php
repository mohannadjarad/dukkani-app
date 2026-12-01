<?php

use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Auth\DemoLoginController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Dashboard\AnalyticsController;
use App\Http\Controllers\Dashboard\CustomerController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\NotificationController;
use App\Http\Controllers\Dashboard\OnboardingController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\PushSubscriptionController;
use App\Http\Controllers\Dashboard\SettingsController;
use App\Http\Controllers\Dashboard\UpgradeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\ImageProblemController;
use App\Http\Controllers\Storefront\OrderTrackingController;
use App\Http\Controllers\Storefront\ShopController;
use Illuminate\Support\Facades\Route;

// Public marketing pages. The landing screen is the first thing a visitor
// sees; signup, terms, and privacy all hang off it.
Route::get('/', [PageController::class, 'landing'])->name('home');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

Route::prefix('s/{store:slug}')->name('storefront.')->middleware('store.active')->group(function () {
    Route::get('/', [ShopController::class, 'home'])->name('home');
    Route::get('/menu', [ShopController::class, 'menu'])->name('menu');
    Route::get('/product/{product:slug}', [ShopController::class, 'product'])->name('product');

    // Beacons a product image that failed to load in the browser. Signed so it
    // can only report for a page we actually rendered.
    Route::post('/image-problem/{product:slug}', ImageProblemController::class)
        ->middleware(['signed', 'throttle:30,1'])
        ->name('image-problem');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{key}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{key}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    Route::get('/checkout/limit', [CheckoutController::class, 'limit'])->name('checkout.limit');
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->middleware('throttle:checkout')
        ->name('checkout.store');

    // Customers can come back to their orders with the phone used at checkout.
    Route::get('/track', [OrderTrackingController::class, 'lookup'])->name('track.lookup');
    Route::post('/track', [OrderTrackingController::class, 'find'])
        ->middleware('throttle:10,1')
        ->name('track.find');
});

Route::get('/orders/{order:public_token}', [OrderTrackingController::class, 'show'])->name('track.show');

Route::middleware(['self-serve', 'guest'])->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:register')
        ->name('register.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    // Recovery stays available even when self-serve is off, so existing
    // sellers can always get back into their account.
    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])
        ->middleware('throttle:forgot-password')
        ->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])
        ->middleware('throttle:reset-password')
        ->name('password.store');

    if (config('app.demo_mode')) {
        Route::post('/demo-login', DemoLoginController::class)->name('demo-login');
    }
});

Route::middleware('auth')->group(function () {
    // Non-blocking email verification: the notice and resend are available,
    // but no `verified` middleware guards the dashboard or the storefront.
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:verification-resend')
        ->name('verification.send');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/dashboard/upgrade', [UpgradeController::class, 'show'])->name('upgrade');

    // Onboarding: a multi-screen setup wizard shown right after signup. Each
    // screen is a plain form POST so the whole flow works without JavaScript.
    Route::get('/dashboard/welcome', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/dashboard/welcome/store', [OnboardingController::class, 'updateStore'])->name('onboarding.store');
    Route::post('/dashboard/welcome/location', [OnboardingController::class, 'updateLocation'])->name('onboarding.location');
    Route::post('/dashboard/welcome/product', [OnboardingController::class, 'storeProduct'])->name('onboarding.product');
    Route::post('/dashboard/welcome/shared', [OnboardingController::class, 'markShared'])->name('onboarding.shared');

    Route::get('/dashboard/analytics', AnalyticsController::class)
        ->name('analytics.index')
        ->middleware('plan.feature:analytics');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::prefix('dashboard/orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])->name('status');
        Route::patch('/{order}/notes', [OrderController::class, 'updateNotes'])->name('notes');
        Route::post('/{order}/messages', [OrderController::class, 'storeMessage'])->name('messages.store');
    });

    Route::post('/dashboard/notifications/read', [NotificationController::class, 'markAllRead'])->name('notifications.read');
    Route::post('/dashboard/notifications/{notification}', [NotificationController::class, 'markRead'])->name('notifications.open');

    // Web Push: one row per browser/device, so an owner can enable several.
    Route::prefix('push')->name('push.')->middleware('throttle:20,1')->group(function () {
        Route::post('/subscribe', [PushSubscriptionController::class, 'subscribe'])->name('subscribe');
        Route::post('/unsubscribe', [PushSubscriptionController::class, 'unsubscribe'])->name('unsubscribe');
        Route::post('/test', [PushSubscriptionController::class, 'test'])->name('test');
    });

    Route::prefix('dashboard/products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');

        Route::post('/categories', [ProductController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{category}', [ProductController::class, 'destroyCategory'])->name('categories.destroy');

        Route::get('/{product:id}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::patch('/{product:id}', [ProductController::class, 'update'])->name('update');
        Route::patch('/{product:id}/availability', [ProductController::class, 'toggle'])->name('availability');
        Route::delete('/{product:id}', [ProductController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('dashboard/customers')->name('customers.')->middleware('plan.feature:customers')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/{customer}', [CustomerController::class, 'show'])->name('show');
        Route::patch('/{customer}', [CustomerController::class, 'update'])->name('update');
    });

    Route::prefix('dashboard/settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::patch('/profile', [SettingsController::class, 'updateProfile'])->name('profile');
        Route::patch('/store', [SettingsController::class, 'updateStore'])->name('store');
        Route::patch('/hours', [SettingsController::class, 'updateHours'])->name('hours');
        Route::patch('/password', [SettingsController::class, 'updatePassword'])->name('password');
        Route::post('/blocked-dates', [SettingsController::class, 'storeBlockedDate'])->name('blocked.store');
        Route::delete('/blocked-dates/{blockedDate}', [SettingsController::class, 'destroyBlockedDate'])->name('blocked.destroy');
    });
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/stores', [AdminStoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/create', [AdminStoreController::class, 'create'])->name('stores.create');
    Route::post('/stores', [AdminStoreController::class, 'store'])->name('stores.store');
    Route::post('/stores/{store}/plan', [AdminStoreController::class, 'updatePlan'])->name('stores.plan');
    Route::post('/stores/{store}/extend', [AdminStoreController::class, 'extend'])->name('stores.extend');
    Route::post('/stores/{store}/override', [AdminStoreController::class, 'updateOverride'])->name('stores.override');
    Route::post('/stores/{store}/suspend', [AdminStoreController::class, 'suspend'])->name('stores.suspend');
    Route::post('/stores/{store}/activate', [AdminStoreController::class, 'activate'])->name('stores.activate');
});
