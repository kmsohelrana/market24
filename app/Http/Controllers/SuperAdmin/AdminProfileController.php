<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class AdminProfileController extends Controller
{
    public function admin_profile(){

        $data = [
            'admin_profile'=>\Auth::user()
        ];

        return view("admin_layout.admin.profile.profile",$data);
    }

    public function admin_profile_update(Request $request){

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'image_url' => 'nullable|image',
        ]);

        $admin = \App\Admin::find($request->user_id);

        $admin->name = $request->name;
        $admin->email = $request->email;

        if($request->hasFile('image_url')) {

            $image=$request->file('image_url');
            $imageName = uniqid('admin_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/';
            $imgUrl = $directory . $imageName;
            \Image::make($image)->resize(220, 220)->save($imgUrl);

            $admin->image_url=$imageName;
        }

        $admin->update();

        \Session::put('alert-success',"Successfully Update.");

        return back();

    }

    public function admin_profile_password(Request $request){

        $request->validate([
            'old_password'=> 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $auth_user=\Auth::user();


        if(Hash::check($request->old_password, $auth_user->password)){

            $hashed_new_password = Hash::make($request->new_password);
            $auth_user->password = $hashed_new_password;
            $auth_user->save();

            \Session::put('alert-success',"Your password updated successfully!.");
            return back();

        }
        \Session::put('alert-warning',"Sorry! old password does not matched.");
        return back();
    }
}
