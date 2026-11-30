<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Banner;
use App\Models\Shared\Category;
use App\Models\Shared\Coupon;
use App\Models\Shared\Offer;
use App\Models\Shared\Product;
use App\Models\Shared\PromoSection;
use App\Models\Shared\Setting;
use App\Models\Shared\VideoAd;
use App\Services\Site\HomeService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    protected HomeService $homeService;

    public function __construct(HomeService $homeService)
    {
        $this->homeService = $homeService;
    }

    public function index(): View
    {
        // 1. Hero Banners
        $banners = Banner::active()->get();

        // 2. Categories with caching
        $categories = Cache::remember('storefront_categories_showcase', 3600, function () {
            return Category::where('is_active', true)
                ->whereNull('parent_id')
                ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order', 'asc')->orderBy('name', 'asc')])
                ->withCount('products')
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->take(10)
                ->get();
        });

        // 3. Showcase Collections (Our Collections: bestSellers, newArrivals, trending)
        $collectionShowcase = $this->homeService->getCollectionShowcase();
        $bestSellers = $collectionShowcase['bestSellers'];
        $newArrivals = $collectionShowcase['newArrivals'];
        $trendingProducts = $collectionShowcase['trending'] ?? $collectionShowcase['featured'];
        $featuredProducts = $collectionShowcase['featured'];

        $activeOffers = Offer::active()
            ->with(['product.variants', 'product.primaryImage', 'product.category'])
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->get();

        $offerProducts = Product::active()
            ->where(function ($q) {
                $q->where('is_offer', true)
                  ->orWhereHas('activeOffer');
            })
            ->with(['variants', 'primaryImage', 'category', 'activeOffer'])
            ->take(8)
            ->get();

        $totalProductsCount = Product::active()->count();

        // 4. Video & GIF Advertisements
        $videoAds = VideoAd::active()->get();
        $featuredVideoAds = $videoAds->filter(fn ($ad) => in_array($ad->placement, ['home_featured', 'both']));
        $floatingVideoAds = $videoAds->filter(fn ($ad) => in_array($ad->placement, ['floating_corner', 'both']));

        // 5. Promo sections, Coupons & Video Banner
        $promoSections = PromoSection::active()->get();

        $coupons = Coupon::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->orderBy('min_order_value', 'asc')
            ->get();

        $videoFile = Setting::get('promo_video_file');
        $videoUrl = Setting::get('promo_video_url', 'https://www.youtube.com/embed/2GwQtQT3yAA');
        $hasUploadedVideo = !empty($videoFile) && file_exists(public_path($videoFile));
        $videoSrc = $hasUploadedVideo ? asset($videoFile) : $videoUrl;

        $isVideoTag = $hasUploadedVideo;
        if (!$isVideoTag && !empty($videoSrc)) {
            $parsedPath = parse_url($videoSrc, PHP_URL_PATH) ?? '';
            $ext = strtolower(pathinfo($parsedPath, PATHINFO_EXTENSION));
            if (in_array($ext, ['mp4', 'webm', 'ogg', 'mov', 'm4v'])) {
                $isVideoTag = true;
            }
        }

        $promoVideo = [
            'enabled' => (bool) Setting::get('promo_video_enabled', true),
            'is_video_tag' => $isVideoTag,
            'has_uploaded_file' => $hasUploadedVideo,
            'video_src' => $videoSrc,
            'url' => $videoUrl,
            'file' => $videoFile,
            'poster' => Setting::get('promo_video_poster') ? asset(Setting::get('promo_video_poster')) : null,
            'title' => Setting::get('promo_video_title', 'Traditional Wood Pressed Chekku Oil Extraction'),
            'title_ta' => Setting::get('promo_video_title_ta', 'பாரம்பரிய மரச்செக்கு எண்ணெய் தயாரிப்பு முறை'),
            'badge' => Setting::get('promo_video_badge', 'Behind the Harvest'),
            'badge_ta' => Setting::get('promo_video_badge_ta', 'பாரம்பரிய தயாரிப்பு'),
            'subtitle' => Setting::get('promo_video_subtitle', 'Discover our traditional wood chekku oil mills and organic leaf estates in Tamil Nadu.'),
            'subtitle_ta' => Setting::get('promo_video_subtitle_ta', 'தமிழ்நாட்டில் உள்ள எங்கள் பாரம்பரிய மரச்செக்கு ஆலைகள் மற்றும் இயற்கை எஸ்டேட்களைக் கண்டறியுங்கள்.'),
            'link' => Setting::get('promo_video_link'),
            'button_text' => Setting::get('promo_video_button_text', 'Shop Pure Products'),
            'button_text_ta' => Setting::get('promo_video_button_text_ta', 'பொருட்களைப் பார்க்க'),
            'autoplay' => (bool) Setting::get('promo_video_autoplay', false),
            'loop' => (bool) Setting::get('promo_video_loop', true),
            'muted' => (bool) Setting::get('promo_video_muted', true),
            'controls' => (bool) Setting::get('promo_video_controls', true),
        ];

        return view('site.home.index', compact(
            'banners',
            'categories',
            'featuredProducts',
            'trendingProducts',
            'bestSellers',
            'newArrivals',
            'offerProducts',
            'activeOffers',
            'collectionShowcase',
            'totalProductsCount',
            'promoSections',
            'coupons',
            'promoVideo',
            'videoAds',
            'featuredVideoAds',
            'floatingVideoAds'
        ));
    }
}
