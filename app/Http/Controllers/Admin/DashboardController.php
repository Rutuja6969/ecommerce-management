<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('payment_status', 'successful')
            ->sum('total_amount');

        $totalOrders = Order::count();

        $totalProducts = Product::count();

        $totalCustomers = Order::distinct()->count('user_id');

        $lowStockCount = ProductVariant::where('stock', '<=', 5)->count();

        $sales = Order::where('payment_status', 'successful')
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month')
            ->selectRaw('SUM(total_amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $orderStatuses = Order::select('order_status', DB::raw('COUNT(*) as total'))
            ->groupBy('order_status')
            ->get();

      $topProducts = DB::table('order_items')
    ->join('orders', 'orders.id', '=', 'order_items.order_id')
    ->whereNotIn('orders.order_status', ['cancelled', 'returned'])
    ->select(
        'order_items.product_id',
        'order_items.product_name',
        DB::raw('SUM(order_items.quantity) as total_quantity')
    )
    ->groupBy('order_items.product_id', 'order_items.product_name')
    ->orderByDesc('total_quantity')
    ->limit(5)
    ->get();
$topProducts = DB::table('order_items')
    ->join('orders', 'orders.id', '=', 'order_items.order_id')
    ->whereNotIn('orders.order_status', ['cancelled', 'returned'])
    ->select(
        'order_items.product_id',
        'order_items.product_name',
        DB::raw('SUM(order_items.quantity) as total_quantity')
    )
    ->groupBy('order_items.product_id', 'order_items.product_name')
    ->orderByDesc('total_quantity')
    ->limit(5)
    ->get();
        $lowStock = ProductVariant::where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentOrders = Order::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalProducts',
            'totalCustomers',
            'lowStockCount',
            'sales',
            'orderStatuses',
            'topProducts',
            'lowStock',
            'recentOrders'
        ));
    }
}