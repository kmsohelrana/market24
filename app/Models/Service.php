<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'servicecategory_id',
        'name',
        'slug',
        'description',
        'short_description',
        'image_url',
    ];

    public function serviceCategory(){
        return $this->belongsTo('App\Models\ServiceCategory','servicecategory_id');
    }



}
