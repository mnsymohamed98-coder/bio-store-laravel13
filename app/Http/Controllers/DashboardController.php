<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();
        $categoriesCount = Category::count();
        $totalQuantity = Product::sum('quantity');
        $latestProducts = Product::with('category')->latest()->take(5)->get();
        $categoryStats = Category::withCount('products')->orderBy('name')->get();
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
