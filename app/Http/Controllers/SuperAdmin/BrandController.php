<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Brand;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Mockery\Exception;

class BrandController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:brand-list');
        $this->middleware('permission:brand-create', ['only' => ['create','store']]);
        $this->middleware('permission:brand-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:brand-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    protected function path(string $link){

        return "admin_layout.admin.brand.{$link}";

    }


    public function index()
    {
        $data = [
            'brands'=>Brand::orderBy('id','desc')->get(),
        ];
        return view($this->path('index'),$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'model'=>new Brand(),
        ];
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:brands,name',
        ]);

        $data = $request->except(['_token']);

        try{
            $data['slug'] = Str::slug($data['name']);
            Brand::create($data);
            \Session::put('alert-success',"Successfully Created");

        }catch (\Exception $e){
            \Session::put('alert-danger', $e->getMessage());
        }

        return back();
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Brand $brand)
    {
        $data = [
            'model'=>$brand,
        ];
        return view($this->path('create'),$data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Brand $brand)
    {
        $validatedData = $request->validate([
            'name' => 'required',

        ]);

        $brand->name = $request->name;
        $brand->slug = Str::slug($request->name);
        $brand->details = $request->details;
        $brand->save();
        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('brand.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();
        \Session::put('alert-danger',"Successfully Delete.");
        return back();
    }
}
