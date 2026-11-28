<?php

use App\Http\Controllers\Shared\LocaleController;
use App\Http\Controllers\Shared\PaymentWebhookController;
use App\Http\Controllers\Shared\SeoFeedController;
use App\Http\Controllers\Shared\UploadController;
use Illuminate\Support\Facades\Route;

// Shared routes
Route::get('/language/{locale}', [LocaleController::class, 'switch'])->name('global.locale.switch');
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('global.locale.legacy_switch');

// SEO Feeds
Route::get('/sitemap.xml', [SeoFeedController::class, 'sitemap'])->name('global.seo.sitemap');
Route::get('/robots.txt', [SeoFeedController::class, 'robots'])->name('global.seo.robots');

// Uploads (authenticated users or admins)
Route::post('/uploads', [UploadController::class, 'upload'])->name('global.upload');

// Webhooks
Route::post('/webhooks/razorpay', [PaymentWebhookController::class, 'handleRazorpay'])->name('global.webhooks.razorpay');
