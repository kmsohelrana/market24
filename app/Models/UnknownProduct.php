<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnknownProduct extends Model
{
    protected $fillable = [
        'user_id',
        'product_name',
        'product_image',
        'description',
        'product_price',
        'product_quantity',
        'contact_number',
        'email',
        'address',
        'zip',
        'district',
        'delivery_status',
        'payment_method',
        'payment_number',
        'payment_status',
        'delivery_method',
        'admin_id',
    ];

    public function user()
    {
        return $this->belongsTo('App\User','user_id');
    }
}
