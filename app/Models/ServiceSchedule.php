<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceSchedule extends Model
{
    public function user(){
        return $this->belongsTo('App\User','user_id');
    }

    public function service(){
        return $this->belongsTo('App\Models\Service','service_id');
    }

    public function serviceCategory(){
        return $this->belongsTo('App\Models\ServiceCategory','servicecategory_id');
    }
}
