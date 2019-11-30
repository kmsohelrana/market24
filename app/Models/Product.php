<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
       'subcategory_id',
        'brand_id',
        'category_id',
        'name',
        'slug',
        'description',
        'active',
        'stock_quantity',
        'price',
        'unlimited',
        'product_sku',
        'product_image',
        'discount_price',
        'reward_points',
    ];



    public function productImage()
    {
        return $this->hasMany('App\Models\ProductImage','product_id');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category','category_id');
    }

    public function brand()
    {
        return $this->belongsTo('App\Models\Brand','brand_id');
    }

    public function subcategory()
    {
        return $this->belongsTo('App\Models\SubCategory','subcategory_id');
    }

}
