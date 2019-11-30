<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;

class UserDetailsController extends Controller
{
    protected function path(string $link){

        return "front_layout.user_profile.{$link}";

    }

    public function user_profile(){

        return view($this->path('index'));

    }

    public function user_profile_edit($row){



        return view($this->path('edit'));
    }
}
