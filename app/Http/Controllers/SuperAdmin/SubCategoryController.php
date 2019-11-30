<?php

namespace App\Http\Controllers\SuperAdmin;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Mockery\Exception;
use Illuminate\Support\Str;

class SubCategoryController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:subcategory-list');
        $this->middleware('permission:subcategory-create', ['only' => ['create','store']]);
        $this->middleware('permission:subcategory-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:subcategory-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.sub-categories.{$link}";

    }

    public function index()
    {
        $data = [
            'categories'=>SubCategory::with('category')->get()
        ];

//        return response()->json($data);
        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
            'model'=>new SubCategory(),
            'categories'=> DB::table('categories')->pluck('name','id'),
        ];
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_id' => 'required',
            'name' => 'required',
        ]);

        $data = $request->except(['_token']);

        try{
            $data['slug'] = Str::slug($data['name']);
            SubCategory::create($data);
            \Session::put('alert-success',"Successfully Created");

        }catch (\Exception $e){
            \Session::put('alert-danger', $e->getMessage());
        }
        return back();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */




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
    public function edit(SubCategory $sub_category)
    {

        $data = [
            'model'=>$sub_category,
            'categories'=> DB::table('categories')->pluck('name','id'),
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
    public function update(Request $request, SubCategory $subCategory)
    {
        $validatedData = $request->validate([
            'category_id' => 'required',
            'name' => 'required',
        ]);

        try{
            $subCategory->category_id = $request->category_id;
            $subCategory->name = $request->name;
            $subCategory->slug = Str::slug($request->name);
            $subCategory->details = $request->details;
            $subCategory->save();
            \Session::put('alert-success',"Successfully Updated.");

        }catch (\Exception $e){
            \Session::put('alert-danger', $e->getMessage());
        }
        return redirect()->route('sub-category.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubCategory $subCategory)
    {
        $subCategory->delete();
        \Session::put('alert-danger',"Successfully Delete.");
        return back();
    }

}
