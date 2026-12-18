<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /** Page d'atterrissage publicitaire : hero compact, étapes, catalogue filtrable, FAQ. */
    public function index(Request $request)
    {
        $products = Product::query()
            ->active()
            ->with('category')
            ->catalogFilter($request)
            ->paginate(12)
            ->withQueryString()
            ->fragment('catalogue');

        $categories = Category::query()->orderBy('name')->get();

        return view('landing.index', compact('products', 'categories'));
    }
}
