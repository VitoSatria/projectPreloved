<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        $listings = Listing::with(['category', 'seller'])
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('categories', 'listings'));
    }
}