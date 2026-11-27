<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareSettings
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Share brand config defaults & dynamic logo overrides
        View::share('brandConfig', config('brand'));
        try {
            $logoDark = \App\Models\Shared\Setting::get('logo_dark', config('brand.logo_dark'));
            $logoLight = \App\Models\Shared\Setting::get('logo_light', config('brand.logo_light'));
            View::share('brandLogoDark', $logoDark);
            View::share('brandLogoLight', $logoLight);
        } catch (\Throwable $e) {
            View::share('brandLogoDark', config('brand.logo_dark'));
            View::share('brandLogoLight', config('brand.logo_light'));
        }

        // Share active cart count
        try {
            $cart = app(\App\Services\Site\CartService::class)->getCart();
            View::share('cartCount', $cart->items_count);
            View::share('miniCart', $cart);
        } catch (\Throwable $e) {
            View::share('cartCount', 0);
            View::share('miniCart', null);
        }

        // Share active wishlist count and product IDs
        try {
            $wishlistService = app(\App\Services\Site\WishlistService::class);
            View::share('wishlistCount', $wishlistService->count());
            View::share('wishlistProductIds', $wishlistService->getProductIds());
        } catch (\Throwable $e) {
            View::share('wishlistCount', 0);
            View::share('wishlistProductIds', []);
        }

        return $next($request);
    }
}
