<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
         'name',
        'address',
        'email',
        'number',
        'totalQty',
        'subTotal',
        'discount',
        'shipping_charge',
        'grandTotal',
        'delivery_status',
        'payment_method',
        'payment_number',
        'payment_status',
        'delivery_method',
    ];

//    protected $dates = ['created_at'];


    public function orderProduct()
    {
        return $this->hasMany('App\Models\OrderProduct','order_id');
    }

    public function user()
    {
        return $this->belongsTo('App\User','user_id');
    }
}
