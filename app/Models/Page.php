<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable=['page_title','slug','image_url','title','short_description','long_description','conclusion'];
}
