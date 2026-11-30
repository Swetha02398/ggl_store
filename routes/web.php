<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes Loader
|--------------------------------------------------------------------------
|
| As per system architecture, routes/web.php only loads the three modular
| route definition files (global.php, site.php, and admin.php).
|
*/

// Global / Shared routes (webhooks, uploads, locale)
Route::middleware(['web', \App\Http\Middleware\SetLocale::class, \App\Http\Middleware\ShareSettings::class])
    ->group(base_path('routes/global.php'));

// Storefront Site routes
Route::middleware(['web', \App\Http\Middleware\SetLocale::class, \App\Http\Middleware\ShareSettings::class])
    ->name('site.')
    ->group(base_path('routes/site.php'));

// Fallback login named route alias
Route::get('/login-redirect', fn () => redirect()->route('site.login'))->name('login');

// Admin Panel routes
Route::middleware(['web', \App\Http\Middleware\SetLocale::class, \App\Http\Middleware\ShareSettings::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(base_path('routes/admin.php'));
