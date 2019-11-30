<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Page;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:page-list');
        $this->middleware('permission:page-create', ['only' => ['create','store']]);
        $this->middleware('permission:page-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:page-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.pages.{$link}";

    }

    public function index()
    {
        $data = [
            'pages'=>Page::get(),
        ];
//        dd($data);
        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
            'model'=>new Page(),
        ];
//        dd($data);
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'page_title' => 'required',
            'title' => 'required',
            'short_description' => 'required',
            'long_description' => 'required',
        ]);

        $data = $request->except(['_token']);

   try{

       if($request->hasFile('image_url')) {
           $data['image_url'] = $this->uploadPage($data['image_url']);
       }

       $data['slug'] = $data['page_title'];

       Page::create($data);
       \Session::put('alert-success',"Successfully Created");

   } catch (\Exception $ex){

       \Session::put('alert-danger', $ex->getMessage());

   }

   return back();

    }

    public function show($id)
    {
        //
    }

    public function edit(Page $page)
    {
        $data = [
            'model'=>$page,
        ];
        return view($this->path('create'),$data);
    }

    public function update(Request $request, Page $page)
    {
        $validatedData = $request->validate([
            'page_title' => 'required',
            'title' => 'required',
            'short_description' => 'required',
            'long_description' => 'required',
        ]);

        $input = $request->all();
        if(!empty($input['image_url'])){
            $input['image_url'] = $this->imageUpdate($request->image_url , $page);
        }

        if(!empty($input['page_title'])){
            $input['slug'] = $input['page_title'];
        }

        $page->update($input);

        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('pages.index');
    }

    public function destroy(Page $page)
    {
        if(file_exists('uploads/images/'.$page->image_url))
        {
            unlink('uploads/images/'.$page->image_url);
        }
        $page->delete();

        \Session::put('alert-success',"Successfully Delete.");
        return back();
    }
}
