<?php

namespace App\Providers;

use App\Models\Shared\ProductVariant;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        Paginator::defaultView('global.components.pagination');

        Blade::anonymousComponentPath(resource_path('views/global/components'), 'global.components');
        Blade::anonymousComponentPath(resource_path('views/global/components'), 'global');
        Blade::anonymousComponentPath(resource_path('views/global/components'));

        View::composer('admin.layouts.admin', function ($view) {
            $outOfStockCount = 0;
            try {
                if (Schema::hasTable('product_variants')) {
                    $outOfStockCount = ProductVariant::where('stock', '<=', 0)->count();
                }
            } catch (\Throwable $e) {
                // Keep resilient if DB is not ready during migrations/setup
            }
            $view->with('adminOutOfStockCount', $outOfStockCount);
        });
    }
}
