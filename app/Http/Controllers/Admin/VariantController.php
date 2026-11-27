<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class VariantController extends Controller
{
    public function index() { return view("admin.products.variants"); }
}
