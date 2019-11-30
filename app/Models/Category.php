<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name','slug','details','active'

    ];

    public function subCategory()
    {
        return $this->hasMany('App\Models\SubCategory','category_id');
    }
}
