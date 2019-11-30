<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Image;

class ServiceController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:service-list');
        $this->middleware('permission:service-create', ['only' => ['create','store']]);
        $this->middleware('permission:service-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:service-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.service.{$link}";

    }

    public function index()
    {
        $data = [
            'services'=>Service::with('serviceCategory')->orderby('id','desc')->get()
        ];
//        dd($data);
        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
          'model'=>new Service(),
            'servicecategories'=>ServiceCategory::orderBy('id','desc')->pluck('name','id'),
        ];
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'image_url' => 'required|image',
        ]);

        $data = $request->except(['_token']);
        try{
            if($request->hasFile('image_url')) {
                $data['image_url'] = $this->upload($data['image_url']);
            }
            $data['slug'] = Str::slug($data['name']);
            Service::create($data);

            \Session::put('alert-success',"Successfully Created");
        }catch (\Exception $e){
            \Session::put('alert-danger', $e->getMessage());
        }
        return back();
    }

    public function show($id)
    {
        //
    }

    public function edit(Service $service)
    {
        $data = [
            'model'=>$service,
        ];
        return view($this->path('create'),$data);
    }

    public function update(Request $request,Service $service)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'image_url' => 'image',
        ]);

        if($request->hasFile('image_url')) {
            $image=$request->file('image_url');
            $imageName = uniqid('service_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/';
            $imgUrl = $directory . $imageName;
            Image::make($image)->resize(800, 530)->save($imgUrl);
            if(file_exists('uploads/images/'.$service->image_url))
            {
                unlink('uploads/images/'.$service->image_url);
            }

            $service->image_url=$imageName;
        }

        $service->name = $request->name;
        $service->servicecategory_id = $request->servicecategory_id;
        $service->short_description = $request->short_description;
        $service->description = $request->description;
        $service->save();
        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('service.index');
    }

    public function destroy(Service $service)
    {
        if(file_exists('uploads/images/'.$service->image_url))
        {
            unlink('uploads/images/'.$service->image_url);
        }

        $service->delete();
        \Session::put('alert-success',"Successfully Delete.");
        return back();
    }

    public function in_active(Service $in_active){
        $in_active->active = 0;
        $in_active->update();
        \Session::put('alert-success',"Successfully In Active.");
        return back();
    }
    public function active(Service $active){
        $active->active = 1;
        $active->update();
        \Session::put('alert-success',"Successfully Active.");
        return back();
    }
}
