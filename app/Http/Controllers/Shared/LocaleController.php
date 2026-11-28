<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    /**
     * Switch application locale between English and Tamil.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (in_array($locale, ['en', 'ta'], true)) {
            session(['locale' => $locale]);
            Cookie::queue('locale', $locale, 525600); // 1 year

            if (auth('web')->check()) {
                $user = auth('web')->user();
                $user->locale = $locale;
                $user->save();
            }
        }

        return redirect()->back();
    }
}
