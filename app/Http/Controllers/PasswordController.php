<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordCheck;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PasswordController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(PasswordCheck $request){

        $userInfo = User::where('id', Auth::user()->id)->first();

//        return response()->json($userInfo->password);

            $existingPassword = $userInfo->password;
            if (password_verify($request->exist_password, $existingPassword)) {
                $userInfo->update([
                    'password'=>bcrypt($request->password)
                ]);
                session()->flash('status','Your password has been changed');
                return redirect()->back();

//                return redirect('/teacher/home');
            } else {

                session()->flash('status','Your Current Password is invalid');

                return redirect()->back();
//                return redirect('/teacher/home')->with('message', 'Your Current Password is invalid ');
            }

    }
}
