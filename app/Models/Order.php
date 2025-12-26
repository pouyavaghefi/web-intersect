<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $table = 'orders';
    protected $guarded = [];

    public function user()
    {
        return DB::table('users')->where('id',$this->ord_creator_id)->first();
    }

    public function details()
    {
        return DB::table('order_details')->where('od_order_id',$this->id)->first();
    }

    public function items()
    {
        return DB::table('order_items')->where('order_id',$this->id)->first();
    }

    public function payment()
    {
        return DB::table('payments')->where('pay_ord_id',$this->id)->first();
    }
}
