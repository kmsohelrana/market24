<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TestimonialController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:testimonial-list');
        $this->middleware('permission:testimonial-create', ['only' => ['create','store']]);
        $this->middleware('permission:testimonial-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:testimonial-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.testimonial.{$link}";

    }

    public function index()
    {
        $data = [
          'testimonials'=>\App\Testimonial::orderBy('id','desc')->get()
        ];
        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
            'model'=>new \App\Testimonial(),
        ];
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'designation' => 'required',
            'message' => 'required',
            'image_url' => 'required|image',
        ]);

        $image=$request->file('image_url');
        $imageName = uniqid('testimonial_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
        $directory = 'uploads/images/';
        $imgUrl = $directory . $imageName;
        \Image::make($image)->resize(150, 150)->save($imgUrl);

        $testimonial = new \App\Testimonial();
        $testimonial->name = $request->name;
        $testimonial->designation = $request->designation;
        $testimonial->message = $request->message;
        $testimonial->image_url=$imageName;
        $testimonial->save();
        \Session::put('alert-success',"Successfully Active.");
        return back();
    }

    public function show($id)
    {
        //
    }

    public function edit(\App\Testimonial $testimonial)
    {
        $data = [
            'model'=>$testimonial,
        ];
        return view($this->path('create'),$data);
    }

    public function update(Request $request, \App\Testimonial $testimonial)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'designation' => 'required',
            'message' => 'required',
            'image_url' => 'image',
        ]);

        if($request->hasFile('image_url')) {

            $image=$request->file('image_url');
            $imageName = uniqid('testimonial_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/';
            $imgUrl = $directory . $imageName;
            \Image::make($image)->resize(150, 150)->save($imgUrl);

            if(file_exists('uploads/images/'.$testimonial->image_url))
            {
                unlink('uploads/images/'.$testimonial->image_url);
            }

            $testimonial->image_url=$imageName;
        }

        $testimonial->name = $request->name;
        $testimonial->designation = $request->designation;
        $testimonial->message = $request->message;
        $testimonial->save();
        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('testimonial.index');
    }

    public function destroy(\App\Testimonial $testimonial)
    {
        if(file_exists('uploads/images/'.$testimonial->image_url))
        {
            unlink('uploads/images/'.$testimonial->image_url);
        }

        $testimonial->delete();
        \Session::put('alert-success',"Successfully Delete.");
        return back();
    }

    public function in_active(\App\Testimonial $in_active){

        $in_active->status = 'in active';
        $in_active->update();
        \Session::put('alert-success',"Successfully In Active.");
        return back();

    }
    public function active(\App\Testimonial $active){

        $active->status = 'active';
        $active->update();
        \Session::put('alert-success',"Successfully Active.");
        return back();

    }
}
