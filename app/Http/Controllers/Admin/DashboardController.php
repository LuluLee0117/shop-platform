<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * 取得儀表板統計資料
     */
    public function index()
    {
        // 基本統計
        $stats = [
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalOrders' => Order::where('status', '!=', 'cancelled')->count(),
            'totalUsers' => User::count(),
            // 營業額只計算已完成和已出貨的訂單，不計算已取消的
            'totalRevenue' => Order::whereIn('status', ['completed', 'shipped'])->sum('total'),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'processingOrders' => Order::where('status', 'processing')->count(),
        ];

        // 今日統計 (排除已取消)
        $today = Carbon::today();
        $stats['todayOrders'] = Order::whereDate('created_at', $today)
            ->where('status', '!=', 'cancelled')
            ->count();
        // 今日營業額只計算已完成的訂單
        $stats['todaySales'] = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total');
        $stats['newUsers'] = User::whereDate('created_at', $today)->count();

        // 本月統計 (排除已取消)
        $stats['monthlyOrders'] = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'cancelled')
            ->count();
        $stats['monthlySales'] = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', 'completed')
            ->sum('total');

        // 庫存不足的商品數量
        $stats['lowStock'] = Product::where('stock_quantity', '<', 10)->count();

        return response()->json([
            'success' => true,
            ...$stats,
        ]);
    }

    /**
     * 取得近期訂單
     */
    public function recentOrders()
    {
        $orders = Order::with(['user', 'items.product'])
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }

    /**
     * 取得銷售趨勢（過去 30 天）
     */
    public function salesTrend()
    {
        $days = 30;
        $startDate = Carbon::now()->subDays($days);

        $sales = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as orders_count'),
                DB::raw('SUM(total) as revenue')
            )
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'sales' => $sales,
        ]);
    }

    /**
     * 取得熱銷商品
     */
    public function topProducts()
    {
        $products = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'products.id',
                'products.name',
                'products.price',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.price')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'products' => $products,
        ]);
    }

    /**
     * 取得訂單狀態分佈
     */
    public function orderStatusDistribution()
    {
        $distribution = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        return response()->json([
            'success' => true,
            'distribution' => $distribution,
        ]);
    }
}
