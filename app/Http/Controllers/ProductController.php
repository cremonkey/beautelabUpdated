<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display products listing
     */
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'tag']);
        
        // Filter by category if provided
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Filter by tag if provided
        if ($request->has('tag')) {
            $query->whereHas('tag', function($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }
        
        $products = $query->orderBy('order')->get();
        $categories = Category::all();
        $tags = Tag::orderBy('order')->get();
        
        return view('pages.products', compact('products', 'categories', 'tags'));
    }
    
    /**
     * Display product details
     */
    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'tag'])
            ->firstOrFail();
        
        // Get related products (same category, exclude current)
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderBy('order')
            ->take(4)
            ->get();
        
        return view('pages.product-details', compact('product', 'relatedProducts'));
    }
}
