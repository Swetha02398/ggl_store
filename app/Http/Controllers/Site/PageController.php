<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $page = Page::where('slug', 'about-us')->first();
        return view('site.pages.about', compact('page'));
    }

    public function privacy(): View
    {
        $page = Page::where('slug', 'privacy-policy')->first();
        return view('site.pages.privacy', compact('page'));
    }

    public function terms(): View
    {
        $page = Page::where('slug', 'terms-and-conditions')->first();
        return view('site.pages.terms', compact('page'));
    }

    public function shippingReturn(): View
    {
        $page = Page::where('slug', 'shipping-and-returns')->first();
        return view('site.pages.shipping-return', compact('page'));
    }

    public function refund(): View
    {
        $page = Page::where('slug', 'refund-policy')->first() 
            ?? Page::where('slug', 'shipping-and-returns')->first();
        return view('site.pages.refund', compact('page'));
    }

    public function shipping(): View
    {
        $page = Page::where('slug', 'shipping-policy')->first() 
            ?? Page::where('slug', 'shipping-and-returns')->first();
        return view('site.pages.shipping', compact('page'));
    }
}
