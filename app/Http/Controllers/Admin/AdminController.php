<?php

namespace App\Http\Controllers\Admin;
use App\Models\Order;
use App\Models\Product;
use \App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        /* MAIN DASHBOARD STATS */

        $totalUsers = User::where('role','!=','admin')->count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status','delivered')->sum('total_price');


        /* ORDER STATUS STATS */

        $deliveredOrders = Order::where('status','delivered')->count();
        $pendingOrders = Order::where('status','pending')->count();
        $processingOrders = Order::where('status','processing')->count();


        /* RECENT ORDERS */

        $recentOrders = Order::with('user')
                        ->latest()
                        ->take(5)
                        ->get();


        /* LOW STOCK PRODUCTS */

        $lowStockProducts = Product::where('stock','<=',5)
                            ->orderBy('stock')
                            ->take(5)
                            ->get();


        /* DAILY REVENUE */

        $dailyRevenue = Order::select(
            DB::raw("SUM(total_price) as revenue"),
            DB::raw("DATE(created_at) as date")
        )
        ->where('status','delivered')
        ->groupBy(DB::raw("DATE(created_at)"))
        ->orderBy(DB::raw("DATE(created_at)"))
        ->pluck('revenue','date');


        /* MONTHLY REVENUE */

        $monthlyRevenue = Order::select(
            DB::raw("SUM(total_price) as revenue"),
            DB::raw("DATE_FORMAT(created_at,'%b') as month")
        )
        ->where('status','delivered')
        ->groupBy(DB::raw("DATE_FORMAT(created_at,'%b')"))
        ->orderBy(DB::raw("MONTH(created_at)"))
        ->pluck('revenue','month');


        /* YEARLY REVENUE */

        $yearlyRevenue = Order::select(
            DB::raw("SUM(total_price) as revenue"),
            DB::raw("YEAR(created_at) as year")
        )
        ->where('status','delivered')
        ->groupBy(DB::raw("YEAR(created_at)"))
        ->orderBy(DB::raw("YEAR(created_at)"))
        ->pluck('revenue','year');


        return view('admin', compact(
            'totalUsers',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'deliveredOrders',
            'pendingOrders',
            'processingOrders',
            'recentOrders',
            'lowStockProducts',
            'dailyRevenue',
            'monthlyRevenue',
            'yearlyRevenue'
        ));
    }
}