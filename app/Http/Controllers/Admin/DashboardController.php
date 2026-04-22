<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Category;
use App\Models\Size;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalUsers = User::count();
        $activeProducts = Product::where('is_active', true)->count();
        $visibleProducts = Product::where('is_visible', true)->count();
        $totalSizes = Size::count();
        $usedSizes = Size::has('stocks')->count();
        
        // Ventas y datos financieros
        $totalSales = Sale::count();
        $totalRevenue = Sale::sum('total');
        $monthlySalesCount = Sale::where('created_at', '>=', Carbon::now()->startOfMonth())->count();
        $monthlyRevenue = Sale::where('created_at', '>=', Carbon::now()->startOfMonth())->sum('total');
        $todaySales = Sale::whereDate('created_at', Carbon::today())->count();
        $todayRevenue = Sale::whereDate('created_at', Carbon::today())->sum('total');

        
        // Productos con bajo stock
        $lowStockProducts = Product::with('stock.size')
            ->get()
            ->filter(function ($product) {
                foreach ($product->stock as $stock) {
                    if ($stock->isLowStock() !== 'ok') {
                        return true;
                    }
                }
                return false;
            })
            ->take(10);
        
        // Productos sin actualizar (últimos 30 días)
        $productsNotUpdated = Product::where('updated_at', '<', Carbon::now()->subDays(30))
            ->orderBy('updated_at', 'desc')
            ->take(10)
            ->get();
        
        // Productos recientemente creados
        $recentProducts = Product::orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Stock crítico (cantidad 0)
        $outOfStockCount = Product::with('stock')
            ->get()
            ->filter(function ($product) {
                foreach ($product->stock as $stock) {
                    if ($stock->quantity == 0) {
                        return true;
                    }
                }
                return false;
            })
            ->count();
        
        // Productos con mayor stock
        $topStockProducts = Product::with('stock')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'totalStock' => $product->totalStock(),
                    'price' => $product->price,
                ];
            })
            ->sortByDesc('totalStock')
            ->take(5)
            ->values();
        
        // Categorías más activas
        $activeCategories = Category::with('products')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'productCount' => $category->products()->count(),
                ];
            })
            ->sortByDesc('productCount')
            ->take(5)
            ->values();
        
        // Datos para gráficas (últimos 7 días)
        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $sales = Sale::whereDate('created_at', $date->toDateString())->sum('total');
            $last7Days->push([
                'date' => $date->format('D'),
                'sales' => $sales ?? 0,
            ]);
        }
        
        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'totalUsers' => $totalUsers,
            'totalSales' => $totalSales,
            'totalRevenue' => $totalRevenue,
            'monthlySalesCount' => $monthlySalesCount,
            'monthlyRevenue' => $monthlyRevenue,
            'lowStockProducts' => $lowStockProducts,
            'productsNotUpdated' => $productsNotUpdated,
            'recentProducts' => $recentProducts,
            'outOfStockCount' => $outOfStockCount,
            'topStockProducts' => $topStockProducts,
            'activeCategories' => $activeCategories,
            'last7Days' => $last7Days,
            'todaySales' => $todaySales,
            'todayRevenue' => $todayRevenue,
            'activeProducts' => $activeProducts,
            'visibleProducts' => $visibleProducts,
            'totalSizes' => $totalSizes,
            'usedSizes' => $usedSizes,
        ]);
    }
}
