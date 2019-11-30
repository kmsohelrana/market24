<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Negotiation extends Model
{
//    protected $fillable = [
//        'user_id',
//        'organization_name',
//        'organization_email',
//        'organization_address',
//        'organization_contact',
//        'contact_name',
//        'contact_email',
//        'contact_address',
//        'contact_number',
//        'project_name',
//        'project_details',
//        'total_amount',
//        'start_date',
//        'end_date',
//        'delivery_details',
//        'note',
//    ];

protected $fillable=['user_id','negotiate_topices','negotiate_details'];

    protected $casts = [
        'negotiate_date' => 'datetime',
    ];

    public function user(){
        return $this->belongsTo('App\User','user_id');
    }


}
