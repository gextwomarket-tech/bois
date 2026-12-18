<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::query()
            ->active()
            ->where('is_featured', true)
            ->latest()
            ->limit(4)
            ->get();

        $newArrivals = Product::query()
            ->active()
            ->latest()
            ->limit(8)
            ->get();

        $categories = Category::query()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        $promotions = Product::query()
            ->active()
            ->whereNotNull('sale_price')
            ->whereColumn('sale_price', '<', 'price')
            ->latest()
            ->limit(4)
            ->get();

        $featuredCategory = $categories->firstWhere('slug', 'bois-de-chauffage') ?? $categories->first();

        return view('home', compact('featured', 'newArrivals', 'categories', 'promotions', 'featuredCategory'));
    }
}
