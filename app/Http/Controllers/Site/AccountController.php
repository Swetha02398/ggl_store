<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function profile() { return view("site.account.profile"); }
    public function updateProfile(Request $request) { return back()->with("success", "Profile updated."); }
}
