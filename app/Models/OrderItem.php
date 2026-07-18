<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    //
    protected $fillable = ['id', 'order_id', 'product_id', 'user_id', 'order_code', 'totalAmt', 'status', 'count'];
}
