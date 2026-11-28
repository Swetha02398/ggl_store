<?php

namespace App\Services\Site;

use App\Models\Shared\Product;
use Illuminate\Support\Facades\Cache;

class HomeService
{
    public const CACHE_KEY = 'home_collection_showcase';
    public const CACHE_TTL = 600; // 10 minutes

    /**
     * Build the three collections for the homepage "Our Collections" section:
     * bestSellers, newArrivals, and trending (featured).
     * Each limited to 4 active products, in-stock first, eager-loaded.
     */
    public function getCollectionShowcase(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            $eagerLoads = [
                'primaryImage',
                'images',
                'defaultVariant',
                'variants',
                'category',
            ];

            // Order by in-stock first, then newest/created_at
            $stockOrderSql = '(SELECT COALESCE(SUM(stock), 0) FROM product_variants WHERE product_variants.product_id = products.id) > 0 DESC';

            $bestSellers = Product::active()
                ->where('is_best_seller', true)
                ->with($eagerLoads)
                ->orderByRaw($stockOrderSql)
                ->orderByDesc('created_at')
                ->take(4)
                ->get();

            $newArrivals = Product::active()
                ->where('is_new', true)
                ->with($eagerLoads)
                ->orderByRaw($stockOrderSql)
                ->orderByDesc('created_at')
                ->take(4)
                ->get();

            $trending = Product::active()
                ->where('is_featured', true)
                ->with($eagerLoads)
                ->orderByRaw($stockOrderSql)
                ->orderByDesc('created_at')
                ->take(4)
                ->get();

            // Backfill gracefully up to 4 if any collection has fewer than 4 flagged products
            if ($bestSellers->count() < 4) {
                $exclude = $bestSellers->pluck('id')->all();
                $more = Product::active()->whereNotIn('id', $exclude)->with($eagerLoads)->orderByRaw($stockOrderSql)->latest()->take(4 - $bestSellers->count())->get();
                $bestSellers = $bestSellers->concat($more);
            }
            if ($newArrivals->count() < 4) {
                $exclude = $newArrivals->pluck('id')->all();
                $more = Product::active()->whereNotIn('id', $exclude)->with($eagerLoads)->orderByRaw($stockOrderSql)->latest()->take(4 - $newArrivals->count())->get();
                $newArrivals = $newArrivals->concat($more);
            }
            if ($trending->count() < 4) {
                $exclude = $trending->pluck('id')->all();
                $more = Product::active()->whereNotIn('id', $exclude)->with($eagerLoads)->orderByRaw($stockOrderSql)->latest()->take(4 - $trending->count())->get();
                $trending = $trending->concat($more);
            }

            return [
                'bestSellers' => $bestSellers,
                'newArrivals' => $newArrivals,
                'trending' => $trending,
                'featured' => $trending,
            ];
        });
    }

    /**
     * Clear the cached collection showcase when products, variants, stock, or flags change.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
