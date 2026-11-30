<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PromoSectionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\TrackingController;
use App\Http\Controllers\Admin\VariantController;
use App\Http\Controllers\Admin\VideoAdController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

// Admin Authentication (Guest)
Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');

    // Forgot Password & OTP Flow
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgot-password');
    Route::post('/send-otp', [AuthController::class, 'sendOtp'])->middleware('throttle:5,1')->name('send-otp');
    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtpForm'])->name('verify-otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('verify-otp.submit');
    Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('reset-password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('reset-password.submit');
});

// Protected Admin Panel
Route::middleware(['auth:admin', EnsureAdmin::class])->group(function () {
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Admin Profile & System Utilities
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/clear-cache', [ProfileController::class, 'clearCache'])->name('cache.clear');

    // Categories CRUD
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/categories/{id}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');

    // Products CRUD
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::delete('/products/{productId}/images/{imageId}', [ProductController::class, 'deleteImage'])->name('products.images.delete');
    Route::post('/products/{productId}/images/{imageId}/primary', [ProductController::class, 'setPrimaryImage'])->name('products.images.primary');

    // Variants & Stock Management
    Route::get('/variants', [VariantController::class, 'index'])->name('variants.index');
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::post('/stock/update', [StockController::class, 'update'])->name('stock.update');
    Route::post('/stock/threshold', [StockController::class, 'updateThreshold'])->name('stock.threshold');

    // Orders & Tracking
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.status.update');
    Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/orders/{id}/print', [OrderController::class, 'printSlip'])->name('orders.print');
    Route::post('/orders/{id}/tracking', [TrackingController::class, 'update'])->name('tracking.update');

    // Shipping Charges & Delivery Settings
    Route::get('/shipping', [ShippingController::class, 'index'])->name('shipping.index');
    Route::post('/shipping', [ShippingController::class, 'update'])->name('shipping.update');

    // Customers & Marketing
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
    Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
    Route::post('/customers/{id}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::get('/coupons', [CouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [CouponController::class, 'store'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [CouponController::class, 'update'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])->name('coupons.destroy');
    Route::post('/coupons/{id}/toggle-status', [CouponController::class, 'toggleStatus'])->name('coupons.toggle-status');

    // Offers & Product Discounts CRUD
    Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
    Route::post('/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::put('/offers/{id}', [OfferController::class, 'update'])->name('offers.update');
    Route::delete('/offers/{id}', [OfferController::class, 'destroy'])->name('offers.destroy');
    Route::post('/offers/{id}/toggle-status', [OfferController::class, 'toggleStatus'])->name('offers.toggle-status');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');

    // Content & Settings
    Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
    Route::post('/banners', [BannerController::class, 'store'])->name('banners.store');
    Route::put('/banners/{id}', [BannerController::class, 'update'])->name('banners.update');
    Route::delete('/banners/{id}', [BannerController::class, 'destroy'])->name('banners.destroy');
    Route::post('/banners/{id}/toggle-status', [BannerController::class, 'toggleStatus'])->name('banners.toggle-status');

    // Video & GIF Ads CRUD
    Route::get('/video-ads', [VideoAdController::class, 'index'])->name('video-ads.index');
    Route::post('/video-ads', [VideoAdController::class, 'store'])->name('video-ads.store');
    Route::put('/video-ads/{id}', [VideoAdController::class, 'update'])->name('video-ads.update');
    Route::delete('/video-ads/{id}', [VideoAdController::class, 'destroy'])->name('video-ads.destroy');
    Route::post('/video-ads/{id}/toggle', [VideoAdController::class, 'toggleStatus'])->name('video-ads.toggle');

    Route::get('/promo-sections', [PromoSectionController::class, 'index'])->name('promo-sections.index');
    Route::get('/promo-sections/create', [PromoSectionController::class, 'create'])->name('promo-sections.create');
    Route::post('/promo-sections', [PromoSectionController::class, 'store'])->name('promo-sections.store');
    Route::get('/promo-sections/{id}/edit', [PromoSectionController::class, 'edit'])->name('promo-sections.edit');
    Route::put('/promo-sections/{id}', [PromoSectionController::class, 'update'])->name('promo-sections.update');
    Route::delete('/promo-sections/{id}', [PromoSectionController::class, 'destroy'])->name('promo-sections.destroy');
    Route::post('/promo-sections/video', [PromoSectionController::class, 'updateVideo'])->name('promo-sections.video');
    Route::post('/promo-sections/video/remove-file', [PromoSectionController::class, 'removeVideoFile'])->name('promo-sections.video.remove-file');
    Route::post('/promo-sections/video/remove-poster', [PromoSectionController::class, 'removePosterFile'])->name('promo-sections.video.remove-poster');

    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('/pages/{id}/edit', [PageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{id}', [PageController::class, 'update'])->name('pages.update');

    Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
    Route::post('/seo', [SeoController::class, 'update'])->name('seo.update');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-sms', [SettingController::class, 'testSms'])->name('settings.test-sms');
    Route::post('/settings/test-email', [SettingController::class, 'testEmail'])->name('settings.test-email');

    Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::put('/enquiries/{id}/read', [EnquiryController::class, 'markRead'])->name('enquiries.read');
    Route::delete('/enquiries/{id}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');
});
