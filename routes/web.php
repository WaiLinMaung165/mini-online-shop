<?php

// use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactViewController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExchangeRateController;
use App\Http\Controllers\Admin\OrderStatusController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserBlogController;
use App\Http\Controllers\WishlistController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

// Shop Home Page
Route::get('/', function () {
    if (Auth::check()) {
        /** @var User $user */
        $user = Auth::user();

        if ($user->can('access-admin')) {
            return redirect()->route('admin.dashboard');
        }
    }
    return app(ShopController::class)->index(request());
})->name('shop.index');

Route::get('locale/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'my'])) {
        Session::put('locale', $lang);
    }
    return redirect()->back();
})->name('locale.change');

Route::post('/settings/exchange-rate', [ExchangeRateController::class, 'update'])->name('admin.settings.exchange-rate.update');

Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/shop/{product}', [ShopController::class, 'show'])->name('shop.show');
Route::resource('cart', CartController::class)->except(['create', 'edit', 'show']);
Route::resource('wishlist', WishlistController::class);
Route::post('/cart/coupon/apply', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/blogs', [UserBlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{slug}', [UserBlogController::class, 'show'])->name('blogs.show');
Route::post('/currency/{currency}', [CurrencyController::class, 'switch'])->name('currency.switch');

// Admin Dashboard Route
Route::middleware(['auth', 'permission:access-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('users', UserController::class);

    Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
    Route::post('admin/products/import', [ProductController::class, 'import'])->name('products.import');
    Route::resource('products', ProductController::class);

    Route::resource('payment_methods', PaymentMethodController::class);

    Route::get('/orders/export-excel', [OrderStatusController::class, 'exportExcel'])->name('orders.exportExcel');
    Route::resource('orders', OrderStatusController::class);

    Route::resource('coupons', CouponController::class);

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [AdminReportController::class, 'exportExcel'])->name('reports.export');

    Route::get('/contacts', [ContactViewController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [ContactViewController::class, 'show'])->name('contacts.show');
    Route::patch('/contacts/{contact}/mark-read', [ContactViewController::class, 'markAsRead'])->name('contacts.mark-read');
    Route::patch('/contacts/{contact}/toggle-read', [ContactViewController::class, 'toggleRead'])->name('contacts.toggle-read');
    Route::delete('/contacts/{contact}', [ContactViewController::class, 'destroy'])->name('contacts.destroy');

    Route::resource('blogs', BlogController::class)->except(['show']);
    Route::post('/currency/update-rate', [CurrencyController::class, 'updateRate'])->name('currency.updateRate');
});

// Customer Dashboard Route
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/shop/index', function () {
        return view('shop.index');
    })->name('customer.dashboard');

    Route::get('checkout/stripe/success', [CheckoutController::class, 'stripeSuccess'])->name('checkout.success');
    Route::get('checkout/stripe/cancel', [CheckoutController::class, 'stripeCancel'])->name('checkout.cancel');
    Route::resource('checkout', CheckoutController::class);

    Route::resource('payment-methods', PaymentMethodController::class);
    Route::resource('orders', OrderController::class);

    Route::post('/orders/{order}/received', [OrderController::class, 'markAsCompleted'])->name('order.received');
    Route::get('/orders/{order}/invoiced', [OrderController::class, 'downloadInvoice'])->name('order.invoice');

    Route::post('/products/{product}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::post('/products/{product}/rate', [RatingController::class, 'store'])->name('products.rate');
});

// AUTH ROUTES
require __DIR__ . '/auth.php';
