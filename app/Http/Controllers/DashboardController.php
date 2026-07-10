<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with analytics.
     */
    public function index()
    {
        $productCount  = Product::count();
        $categoryCount = Category::count();
        $totalRevenue  = Product::sum('price');

        $recentProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        // Category distribution: name => product count
        $categories = Category::withCount('products')->get();
        $categoryLabels = $categories->pluck('name')->toArray();
        $categoryCounts = $categories->pluck('products_count')->toArray();

        return view('dashboard', compact(
            'productCount',
            'categoryCount',
            'totalRevenue',
            'recentProducts',
            'categoryLabels',
            'categoryCounts'
        ));
    }
}
