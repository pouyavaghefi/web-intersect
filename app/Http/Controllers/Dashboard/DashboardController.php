<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $sliders = Slider::all();
        return view('dashboard', compact('products', 'sliders'));
    }

    public function orders()
    {
        // Load orders
        $orders = DB::table('orders')
            ->orderBy('ord_id', 'DESC')
            ->get();

        foreach ($orders as $order) {
            $order->details = DB::table('order_details')
                ->where('od_order_id', $order->ord_id)
                ->first();

            $order->items = DB::table('order_items')
                ->where('order_id', $order->ord_id)
                ->get();
        }

        // Load payments
        $payments = DB::table('payments')
            ->orderBy('pay_id', 'DESC')
            ->get();

        return view('dashboard-orders', compact('orders', 'payments'));
    }

}
