<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function index(): View
    {
        $seo = [
            'home_title' => Setting::get('seo_home_title', 'Golden Green Leaf (GGL™) | Pure Farm Harvests & Oils of Tamil Nadu'),
            'home_description' => Setting::get('seo_home_description', 'Discover pure Nilgiri whole leaf teas, traditional cold-pressed wood chekku oils, raw wild forest honey, and organic millets from Tamil Nadu. Direct farm delivery at true MRP.'),
            'keywords' => Setting::get('seo_keywords', 'Golden Green Leaf, GGL, wood pressed groundnut oil, cold pressed sesame oil, nilgiri green tea, raw forest honey, Pudukkottai, Sree Karkuvel Agencies'),
            'og_image' => Setting::get('seo_og_image', config('brand.logo_dark')),
            'robots_content' => Setting::get('robots_txt_content', "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /account/\nDisallow: /checkout/\n\nSitemap: " . url('/sitemap.xml')),
        ];

        return view('admin.seo.index', compact('seo'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'home_title' => ['required', 'string', 'max:255'],
            'home_description' => ['required', 'string', 'max:500'],
            'keywords' => ['nullable', 'string', 'max:500'],
            'robots_content' => ['nullable', 'string'],
        ]);

        Setting::set('seo_home_title', $validated['home_title']);
        Setting::set('seo_home_description', $validated['home_description']);
        Setting::set('seo_keywords', $validated['keywords'] ?? '');
        Setting::set('robots_txt_content', $validated['robots_content'] ?? '');

        Setting::flushCache();

        return back()->with('success', 'Global SEO metadata and search engine directives updated.');
    }
}
