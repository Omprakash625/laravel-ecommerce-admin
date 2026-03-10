<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        // FILTER BY STATUS
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // FILTER BY USER
        if ($request->user) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user . '%');
            });
        }

        // FILTER BY PRODUCT
        if ($request->product) {
            $query->whereHas('items.product', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->product . '%');
            });
        }

        // SORTING
        if ($request->sort == 'price_asc') {
            $query->orderBy('total_price', 'asc');
        } elseif ($request->sort == 'price_desc') {
            $query->orderBy('total_price', 'desc');
        } elseif ($request->sort == 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $orders = $query->paginate(10)->withQueryString();

        /* ORDER STATS */
        $totalOrders = Order::count();
        $deliveredOrders = Order::where('status','delivered')->count();
        $pendingOrders = Order::where('status','pending')->count();
        $processingOrders = Order::where('status','processing')->count();
        $totalRevenue = Order::where('status','delivered')->sum('total_price');

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'deliveredOrders',
            'pendingOrders',
            'processingOrders',
            'totalRevenue'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated');
    }
}
