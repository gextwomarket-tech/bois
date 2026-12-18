<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $activeProducts = Product::active()->count();
        $stockValue = Product::query()->selectRaw('COALESCE(SUM(price * stock_quantity), 0) as total')->value('total');
        $lowStockCount = Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count();
        $totalCategories = Category::count();

        $lowStockProducts = Product::query()
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->limit(6)
            ->get();

        $pendingOrders = Order::whereIn('status', ['pending', 'processing'])->count();
        $revenueToday = Order::whereDate('created_at', today())->where('payment_status', 'paid')->sum('total');

        $recentOrders = Order::query()->latest()->limit(5)->get();
        $recentActivity = ActivityLog::with('user')->latest('created_at')->limit(8)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'stockValue',
            'lowStockCount',
            'totalCategories',
            'lowStockProducts',
            'pendingOrders',
            'revenueToday',
            'recentOrders',
            'recentActivity'
        ));
    }
}
