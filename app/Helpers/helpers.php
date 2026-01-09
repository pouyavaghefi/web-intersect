<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

if (! function_exists('owns')) {
    function owns($productId) {
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.ord_id')
            ->where('orders.ord_creator_id', Auth::id())
            ->where('order_items.product_id', $productId)
            ->exists();
    }
}
