<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
{
    //
    protected $fillable = ['user_name', 'phone', 'address', 'payslip_image', 'payment_id', 'order_code', 'user_id','totalAmt'];
}
