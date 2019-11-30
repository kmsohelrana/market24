<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:blog-list');
        $this->middleware('permission:blog-create', ['only' => ['create','store']]);
        $this->middleware('permission:blog-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:blog-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.blog.{$link}";

    }

    public function index()
    {
        $data = [
            'blogs'=>\App\Blog::orderBy('id','desc')->get(),
        ];
        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
            'model'=>new \App\Blog(),
        ];
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image_url' => 'required|image',
        ]);

        $image=$request->file('image_url');
        $imageName = uniqid('blog_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
        $directory = 'uploads/images/';
        $imgUrl = $directory . $imageName;
        \Image::make($image)->resize(800, 530)->save($imgUrl);

        $blog = new \App\Blog();
        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->image_url=$imageName;
        $blog->save();

        \Session::put('alert-success',"Successfully Insert.");
        return back();
    }

    public function show($id)
    {
        //
    }

    public function edit(\App\Blog $blog)
    {
        $data = [
            'model'=>$blog,
        ];
        return view($this->path('create'),$data);
    }

    public function update(Request $request, \App\Blog $blog)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image_url' => 'image',
        ]);

        if($request->hasFile('image_url')) {

            $image=$request->file('image_url');
            $imageName = uniqid('blog_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/';
            $imgUrl = $directory . $imageName;
            \Image::make($image)->resize(800, 530)->save($imgUrl);

            if(file_exists('uploads/images/'.$blog->image_url))
            {
                unlink('uploads/images/'.$blog->image_url);
            }

            $blog->image_url=$imageName;
        }

        $blog->title = $request->title;
        $blog->description = $request->description;
        $blog->save();

        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('blog.index');
    }

    public function destroy(\App\Blog $blog)
    {
        if(file_exists('uploads/images/'.$blog->image_url))
        {
            unlink('uploads/images/'.$blog->image_url);
        }

        $blog->delete();

        \Session::put('alert-success',"Successfully Delete.");
        return back();
    }

    public function in_active(\App\Blog $in_active){

        $in_active->status = 'in active';
        $in_active->update();

        \Session::put('alert-success',"Successfully In Active.");
        return back();

    }
    public function active(\App\Blog $active){

        $active->status = 'active';
        $active->update();

        \Session::put('alert-success',"Successfully Active.");
        return back();

    }
}
