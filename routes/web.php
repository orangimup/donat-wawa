<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\StoreStatusController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NotificationSettingsController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\DeliveryAreaController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StoreSettingController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/store-status', StoreStatusController::class)->middleware('throttle:60,1')->name('store-status');
Route::get('/menu/{menu_item}', [ProductController::class, 'show'])->name('product.show');
Route::get('/menu/{menu_item}/reviews', [ProductController::class, 'reviews'])->name('product.reviews');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::get('/checkout/regions', [CheckoutController::class, 'regions'])->middleware('throttle:120,1')->name('checkout.regions');
Route::post('/checkout/quote', [CheckoutController::class, 'quote'])->middleware('throttle:30,1')->name('checkout.quote');
Route::get('/checkout/sync-basket', [CheckoutController::class, 'syncBasket'])->name('checkout.sync-basket');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::post('/midtrans/notification', MidtransNotificationController::class)->name('midtrans.notification');
Route::post('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

Route::middleware('guest')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
    Route::get('/forgot-password', fn () => redirect()->route('home')->withInput(['intent' => 'forgot']))->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:10,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/checkout/orders', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/create-snap-token', [CheckoutController::class, 'createSnapToken'])->name('checkout.snap-token');
    Route::post('/checkout/orders/{code}/sync', [CheckoutController::class, 'syncPayment'])->name('checkout.sync-payment');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])->name('notifications.open');

    Route::get('/settings/notifications', [NotificationSettingsController::class, 'show'])->name('settings.notifications');
    Route::post('/settings/notifications', [NotificationSettingsController::class, 'update'])->name('settings.notifications.update');

    Route::get('/settings/orders', [OrderHistoryController::class, 'index'])->name('settings.orders');
    Route::get('/settings/orders/{order}', [OrderHistoryController::class, 'show'])->whereNumber('order')->name('settings.orders.show');
    Route::get('/settings/orders/{order}/receipt', [OrderHistoryController::class, 'receipt'])->whereNumber('order')->name('settings.orders.receipt');
    Route::post('/settings/orders/{order}/cancel', [OrderHistoryController::class, 'cancel'])->whereNumber('order')->name('settings.orders.cancel');
    Route::get('/settings/orders/{order}/review', [OrderHistoryController::class, 'review'])->whereNumber('order')->name('settings.orders.review');
    Route::post('/settings/orders/{order}/review', [OrderHistoryController::class, 'storeReview'])->whereNumber('order')->middleware('throttle:10,1')->name('settings.orders.review.store');
    Route::post('/settings/orders/{order}/complete', [OrderHistoryController::class, 'complete'])->whereNumber('order')->name('settings.orders.complete');
    Route::get('/settings/orders/{order}/refund', [OrderHistoryController::class, 'refund'])->whereNumber('order')->name('settings.orders.refund');
    Route::post('/settings/orders/{order}/refund', [OrderHistoryController::class, 'storeRefund'])->whereNumber('order')->middleware('throttle:10,1')->name('settings.orders.refund.store');
    Route::get('/settings/orders/{order}/refund/bank', [OrderHistoryController::class, 'bank'])->whereNumber('order')->name('settings.orders.refund.bank');
    Route::post('/settings/orders/{order}/refund/bank', [OrderHistoryController::class, 'storeBank'])->whereNumber('order')->middleware('throttle:10,1')->name('settings.orders.refund.bank.store');

    Route::get('/settings/languages', [LanguageController::class, 'show'])->name('settings.languages');
    Route::post('/settings/languages', [LanguageController::class, 'update'])->name('settings.languages.update');
});


Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/report', [ReportController::class, 'download'])->name('report.download');
    Route::post('/report/transactions', [ReportController::class, 'transactions'])->name('report.transactions');
    Route::post('/report/refunds', [ReportController::class, 'refunds'])->name('report.refunds');

    Route::resource('menu-items', MenuItemController::class);
    Route::get('/menu-items', [MenuItemController::class, 'index'])->name('menu-items.index');
    Route::post('/menu-items', [MenuItemController::class, 'store'])->name('menu-items.store');
    Route::put('/menu-items/{menuItem}', [MenuItemController::class, 'update'])->name('menu-items.update');
    Route::delete('/menu-items/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu-items.destroy');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order')->name('orders.show');
    Route::post('/orders/{order}/confirm', [OrderController::class, 'confirm'])->whereNumber('order')->name('orders.confirm');
    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->whereNumber('order')->name('orders.status');

    Route::get('/notifications', [OrderController::class, 'notifications'])->name('notifications');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->whereNumber('transaction')->name('transactions.show');

    Route::get('/delivery-fees', [DeliveryAreaController::class, 'index'])->name('delivery-area');
    Route::post('/delivery-fees', [DeliveryAreaController::class, 'store'])->name('delivery-area.store');
    Route::put('/delivery-fees/{area}', [DeliveryAreaController::class, 'update'])->whereNumber('area')->name('delivery-area.update');
    Route::delete('/delivery-fees/{area}', [DeliveryAreaController::class, 'destroy'])->whereNumber('area')->name('delivery-area.destroy');

    Route::get('/refunds', [RefundController::class, 'index'])->name('refund');
    Route::get('/refunds/{refund}', [RefundController::class, 'show'])->whereNumber('refund')->name('refund.show');
    Route::post('/refunds/{refund}/finalize', [RefundController::class, 'finalize'])->whereNumber('refund')->name('refund.finalize');

    Route::get('/users', [UserController::class, 'index'])->name('user');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('user.show');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('user.update');

    Route::get('/reviews', [ReviewController::class, 'index'])->name('review');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->whereNumber('review')->name('review.destroy');
    Route::get('/store-settings', [StoreSettingController::class, 'edit'])->name('store-settings');
    Route::put('/store-settings', [StoreSettingController::class, 'update'])->name('store-settings.update');
});