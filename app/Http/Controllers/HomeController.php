<?php

namespace App\Http\Controllers;

use App\Models\Home;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the homepage
     */
    public function index(): View
    {
        // Get first home record or create empty instance
        $home = Home::first() ?? new Home();
        
        // Get featured products (first 4, ordered)
        $featuredProducts = Product::with(['category', 'tag'])
            ->orderBy('order')
            ->take(4)
            ->get();
        
        // Get all tags for solutions section
        $tags = Tag::orderBy('order')->get();
        
        return view('pages.index', compact('home', 'featuredProducts', 'tags'));
    }
}
