<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PartnerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:partner-list');
        $this->middleware('permission:partner-create', ['only' => ['create','store']]);
        $this->middleware('permission:partner-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:partner-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.partner.{$link}";

    }

    public function index()
    {
        $data = [
          'partners'=>\App\Partner::orderBy('id','desc')->get(),
        ];
        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
            'model'=>new \App\Partner(),
        ];
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'image_url' => 'required|image',
        ]);

        $image=$request->file('image_url');
        $imageName = uniqid('partner_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
        $directory = 'uploads/images/';
        $imgUrl = $directory . $imageName;
        \Image::make($image)->resize(150, 150)->save($imgUrl);

        $partner = new \App\Partner();
        $partner->image_url=$imageName;
        $partner->save();
        \Session::put('alert-success',"Successfully Insert.");
        return back();
    }

    public function show($id)
    {
        //
    }

    public function edit(\App\Partner $partner)
    {
        $data = [
            'model'=>$partner,
        ];
        return view($this->path('create'),$data);
    }

    public function update(Request $request, \App\Partner $partner)
    {
        $validatedData = $request->validate([
            'image_url' => 'image',
        ]);

        if($request->hasFile('image_url')) {

            $image=$request->file('image_url');
            $imageName = uniqid('partner_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/';
            $imgUrl = $directory . $imageName;
            \Image::make($image)->resize(150, 150)->save($imgUrl);

            if(file_exists('uploads/images/'.$partner->image_url))
            {
                unlink('uploads/images/'.$partner->image_url);
            }

            $partner->image_url=$imageName;
        }
        $partner->save();
        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('partner.index');
    }

    public function destroy(\App\Partner $partner)
    {
        if(file_exists('uploads/images/'.$partner->image_url))
        {
            unlink('uploads/images/'.$partner->image_url);
        }

        $partner->delete();
        \Session::put('alert-success',"Successfully Delete.");
        return back();
    }

    public function in_active(\App\Partner $in_active){

        $in_active->status = 'in active';
        $in_active->update();
        \Session::put('alert-success',"Successfully In Active.");
        return back();

    }
    public function active(\App\Partner $active){

        $active->status = 'active';
        $active->update();
        \Session::put('alert-success',"Successfully Active.");
        return back();

    }
}
