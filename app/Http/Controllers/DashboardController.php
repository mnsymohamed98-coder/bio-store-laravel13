<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::where('user_id', Auth::id())->count();
        $categoriesCount = Category::count();
        $totalQuantity = Product::where('user_id', Auth::id())->sum('quantity');
        $latestProducts = Product::with('category')->where('user_id', Auth::id())->latest()->take(5)->get();
        $categoryStats = Category::withCount(['products' => fn ($query) => $query->where('user_id', Auth::id())])->orderBy('name')->get();
        $categoryChartLabels = $categoryStats->pluck('name')->values();
        $categoryChartValues = $categoryStats->pluck('products_count')->values();

        return view('admin.dashboard', compact(
            'productsCount',
            'categoriesCount',
            'totalQuantity',
            'latestProducts',
            'categoryChartLabels',
            'categoryChartValues'
        ));
    }
}
