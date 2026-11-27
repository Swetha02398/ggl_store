<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Shared\Category;
use App\Models\Shared\Page;
use App\Models\Shared\Product;
use App\Models\Shared\Setting;
use Illuminate\Http\Response;

class SeoFeedController extends Controller
{
    /**
     * Generate dynamic XML Sitemap.
     */
    public function sitemap(): Response
    {
        $urls = [];

        // 1. Static high-level routes
        $urls[] = [
            'loc' => url('/'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0',
        ];
        $urls[] = [
            'loc' => route('site.products.index'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '0.9',
        ];
        $urls[] = [
            'loc' => route('site.categories.index'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];
        $urls[] = [
            'loc' => route('site.contact'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ];

        // 2. Categories
        $categories = Category::where('is_active', true)->get();
        foreach ($categories as $cat) {
            $urls[] = [
                'loc' => route('site.category.show', $cat->slug),
                'lastmod' => $cat->updated_at->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // 3. Products
        $products = Product::where('status', 'published')->get();
        foreach ($products as $prod) {
            $urls[] = [
                'loc' => route('site.product.show', $prod->slug),
                'lastmod' => $prod->updated_at->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // 4. Static CMS Pages
        $pages = Page::where('is_active', true)->get();
        foreach ($pages as $p) {
            $urls[] = [
                'loc' => url('/' . $p->slug),
                'lastmod' => $p->updated_at->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ];
        }

        $xml = view('global.seo.sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Serve Dynamic Robots.txt directives.
     */
    public function robots(): Response
    {
        $defaultRobots = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /account/\nDisallow: /checkout/\n\nSitemap: " . url('/sitemap.xml');
        $content = Setting::get('robots_txt_content', $defaultRobots);

        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
