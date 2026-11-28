<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['en', 'ta'];
        $locale = null;

        // 1. Check ?lang query parameter
        if ($request->has('lang') && in_array($request->query('lang'), $supported, true)) {
            $locale = (string) $request->query('lang');
            session(['locale' => $locale]);
            Cookie::queue('locale', $locale, 525600); // 1 year
            if (auth('web')->check()) {
                $user = auth('web')->user();
                if ($user->locale !== $locale) {
                    $user->locale = $locale;
                    $user->save();
                }
            }
        }
        // 2. Check session
        elseif (session()->has('locale') && in_array(session('locale'), $supported, true)) {
            $locale = session('locale');
        }
        // 3. Check authenticated customer's saved locale
        elseif (auth('web')->check() && auth('web')->user()->locale && in_array(auth('web')->user()->locale, $supported, true)) {
            $locale = auth('web')->user()->locale;
            session(['locale' => $locale]);
            Cookie::queue('locale', $locale, 525600);
        }
        // 4. Check long-lived cookie
        elseif ($request->hasCookie('locale') && in_array($request->cookie('locale'), $supported, true)) {
            $locale = (string) $request->cookie('locale');
            session(['locale' => $locale]);
        }
        // 5. Default fallback
        else {
            $locale = config('app.locale', 'en');
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        $response = $next($request);

        return $response;
    }
}
