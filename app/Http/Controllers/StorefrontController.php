<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategory = $request->query('category_id');
        if (!is_string($selectedCategory) || !ctype_digit($selectedCategory) || !$categories->contains('id', (int) $selectedCategory)) {
            $selectedCategory = null;
        }

        $query = Product::with('category')->latest();
        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }
        $products = $query->paginate(6)->withQueryString()->fragment('products');

        return view('home.index', compact('categories', 'products', 'selectedCategory'));
    }
}
