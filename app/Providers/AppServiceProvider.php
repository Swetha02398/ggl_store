<?php

namespace App\Providers;

use App\Models\Shared\ProductVariant;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!app()->runningInConsole() && request()) {
            $isHttps = (request()->header('x-forwarded-proto') === 'https') ||
                (request()->server('HTTP_X_FORWARDED_PROTO') === 'https') ||
                (str_contains(request()->header('host') ?? '', 'trycloudflare.com')) ||
                (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');

            if ($isHttps) {
                URL::forceScheme('https');
            }
            if (request()->getHost()) {
                $scheme = $isHttps ? 'https' : request()->getScheme();
                $rootUrl = $scheme . '://' . request()->getHttpHost() . request()->getBaseUrl();
                URL::forceRootUrl($rootUrl);
                config(['app.url' => $rootUrl]);
                if (config('app.asset_url')) {
                    $assetRoot = $rootUrl . '/public';
                    URL::useAssetOrigin($assetRoot);
                    config(['app.asset_url' => $assetRoot]);
                }
            }
        }

        Paginator::defaultView('global.components.pagination');

        Password::defaults(function () {
            return Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols();
        });

        Blade::anonymousComponentPath(resource_path('views/global/components'), 'global.components');
        Blade::anonymousComponentPath(resource_path('views/global/components'), 'global');
        Blade::anonymousComponentPath(resource_path('views/global/components'));

        View::composer('admin.layouts.admin', function ($view) {
            $outOfStockCount = 0;
            $pendingOrdersCount = 0;
            $recentNewOrders = collect();
            try {
                if (Schema::hasTable('product_variants')) {
                    $outOfStockCount = ProductVariant::where('stock', '<=', 0)->count();
                }
                if (Schema::hasTable('orders')) {
                    $pendingOrdersCount = \App\Models\Shared\Order::whereIn('status', ['Confirmed', 'Packed'])->count();
                    $recentNewOrders = \App\Models\Shared\Order::latest()->take(6)->get();
                }
            } catch (\Throwable $e) {
                // Keep resilient if DB is not ready during migrations/setup
            }
            $view->with('adminOutOfStockCount', $outOfStockCount);
            $view->with('adminPendingOrdersCount', $pendingOrdersCount);
            $view->with('adminRecentNewOrders', $recentNewOrders);
        });

        View::composer('site.components.floating-ad-widget', function ($view) {
            if (!array_key_exists('floatingVideoAds', $view->getData())) {
                $floatingVideoAds = collect();
                try {
                    if (Schema::hasTable('video_ads')) {
                        $floatingVideoAds = \App\Models\Shared\VideoAd::active()
                            ->whereIn('placement', ['floating_corner', 'both'])
                            ->get();
                    }
                } catch (\Throwable $e) {
                    // Keep resilient if DB is not ready during migrations/setup
                }
                $view->with('floatingVideoAds', $floatingVideoAds);
            }
        });
    }
}
