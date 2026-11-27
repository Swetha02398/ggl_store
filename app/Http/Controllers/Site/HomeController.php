<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Banner;
use App\Models\Shared\Category;
use App\Models\Shared\Product;
use App\Models\Shared\PromoSection;
use App\Models\Shared\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // 1. Hero Banners
        $banners = Banner::active()->get();

        // 2. Categories with caching
        $categories = Cache::remember('storefront_categories_showcase', 3600, function () {
            return Category::where('is_active', true)
                ->whereNull('parent_id')
                ->withCount('products')
                ->orderBy('sort_order', 'asc')
                ->get();
        });

        // 3. Showcase Collections
        $featuredProducts = Product::active()
            ->where('is_featured', true)
            ->with(['variants', 'primaryImage', 'category'])
            ->take(8)
            ->get();

        $bestSellers = Product::active()
            ->where('is_best_seller', true)
            ->with(['variants', 'primaryImage', 'category'])
            ->take(8)
            ->get();

        $newArrivals = Product::active()
            ->where('is_new', true)
            ->with(['variants', 'primaryImage', 'category'])
            ->take(8)
            ->get();

        // 4. Promo sections & Video
        $promoSections = PromoSection::active()->get();
        $promoVideo = [
            'url' => Setting::get('promo_video_url', 'https://www.youtube.com/embed/ScMzIvxBSi4'),
            'title' => Setting::get('promo_video_title', 'The Journey of Pure Leaves & Traditional Oils'),
        ];

        return view('site.home.index', compact(
            'banners',
            'categories',
            'featuredProducts',
            'bestSellers',
            'newArrivals',
            'promoSections',
            'promoVideo'
        ));
    }
}
