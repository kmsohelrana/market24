<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{

    protected $fillable = [
        'user_id',
        'service_type',
        'product_name',
        'product_details',
        'product_image',
        'product_url',
        'product_audio',
        'product_video',
        'pick_country',
        'drop_country',
        'pick_email',
        'pick_address',
        'pick_contact',
        'pick_date',
        'drop_name',
        'drop_email',
        'drop_address',
        'drop_contact',
        'additional_details',
        'status',
    ];

    protected $casts = [
        'drop_date' => 'datetime',
    ];


    public function user(){
        return $this->belongsTo('App\User','user_id');
    }





}
