<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        if (in_array($locale, ["en", "ta"])) {
            session(["locale" => $locale]);
        }
        return redirect()->back();
    }
}
