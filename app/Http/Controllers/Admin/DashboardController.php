<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'categories' => Category::count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'inventory_value' => Product::sum(DB::raw('price * stock')),
        ];

        $recent = Product::with('images')->latest()->take(6)->get();
        $lowStock = Product::where('stock', '<=', 5)->orderBy('stock')->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recent', 'lowStock'));
    }
}
