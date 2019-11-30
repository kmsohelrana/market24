<?php

namespace App\Http\Controllers\SuperAdmin;

use App\AboutUs;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AboutUsController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:aboutus-list');
        $this->middleware('permission:aboutus-create', ['only' => ['create','store']]);
        $this->middleware('permission:aboutus-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:aboutus-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.about-us.{$link}";

    }

    public function index()
    {
        $data = [
          'aboutUs'=>\App\AboutUs::get(),
        ];
//        dd($data);
        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
            'model'=>new \App\AboutUs(),
        ];
//        dd($data);
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'first_title' => 'required',
            'last_title' => 'nullable',
            'description' => 'required',
            'image_url' => 'image',
        ]);

        $data = $request->except(['_token']);

        $about=AboutUs::first();

        if (empty($about)){
            if($request->hasFile('image_url')) {
                $data['image_url'] = $this->uploadImage($data['image_url']);
            }
            AboutUs::create($data);
            \Session::put('alert-success',"Successfully Created");

            return back();

        }

        $about->first_title= $data['first_title'];
        $about->last_title= $data['last_title'];
        $about->description= $data['description'];
        if($request->hasFile('image_url')) {
            $data['image_url'] = $this->uploadImage($data['image_url']);
        }

        $about->save();



        \Session::put('alert-success',"Successfully Created");

        return back();




    }

    public function show($id)
    {
        //
    }

    public function edit(\App\AboutUs $aboutUs)
    {
        $data = [
            'model'=>$aboutUs,
        ];
        return view($this->path('create'),$data);
    }

    public function update(Request $request, \App\AboutUs $aboutUs)
    {
        $validatedData = $request->validate([
            'first_title' => 'required',
            'last_title' => 'nullable',
            'description' => 'required',
            'image_url' => 'image',
        ]);

        if($request->hasFile('image_url')) {

            $image=$request->file('image_url');
            $imageName = uniqid('about_us_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/';
            $imgUrl = $directory . $imageName;
            \Image::make($image)->resize(570, 400)->save($imgUrl);

            /*if(file_exists('uploads/images/'.$aboutUs->image_url))
            {
                unlink('uploads/images/'.$aboutUs->image_url);
            }*/

            $aboutUs->image_url=$imageName;
        }

        $aboutUs->first_title = $request->first_title;
        $aboutUs->last_title = $request->last_title;
        $aboutUs->description = $request->description;
        $aboutUs->save();
        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('about-us.index');
    }

    public function destroy($id)
    {
        //
    }
}
