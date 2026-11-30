<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Offer;
use App\Models\Shared\Setting;
use App\Models\Site\Wishlist;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(Request $request): View
    {
        $query = Offer::active()->with([
            'product.variants',
            'product.primaryImage',
            'product.category',
        ]);

        // Search by offer title or product name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('badge_text', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%")
                         ->orWhere('sku', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by discount type
        if ($request->filled('type') && in_array($request->type, ['percentage', 'fixed'])) {
            $query->where('type', $request->type);
        }

        // Sorting
        $sort = $request->input('sort', 'featured');
        switch ($sort) {
            case 'discount_desc':
                $query->orderBy('calculated_discount', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('offer_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('offer_price', 'desc');
                break;
            case 'newest':
                $query->latest();
                break;
            case 'featured':
            default:
                $query->orderBy('sort_order', 'asc')->latest();
                break;
        }

        $perPage = in_array((int) $request->input('per_page'), [4, 8, 12, 16, 24]) 
            ? (int) $request->input('per_page') 
            : 8;

        $offers = $query->paginate($perPage)->withQueryString();
        $totalOffersCount = Offer::active()->count();

        $wishlistProductIds = auth()->check()
            ? Wishlist::where('user_id', auth()->id())->pluck('product_id')->toArray()
            : [];

        $seoTitle = Setting::get('seo_offers_title', 'Special Offers & Exclusive Harvest Deals | GGL Store');
        $seoDescription = Setting::get('seo_offers_description', 'Discover limited-time percentage discounts and flat price cuts on pure wood-pressed oils and natural farm harvests.');

        return view('site.offers.index', compact(
            'offers',
            'totalOffersCount',
            'wishlistProductIds',
            'seoTitle',
            'seoDescription'
        ));
    }
}
