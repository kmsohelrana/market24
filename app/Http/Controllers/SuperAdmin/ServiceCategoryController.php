<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Mockery\Exception;

class ServiceCategoryController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:servicecategory-list');
        $this->middleware('permission:servicecategory-create', ['only' => ['create','store']]);
        $this->middleware('permission:servicecategory-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:servicecategory-delete', ['only' => ['destroy']]);
    }


    protected function path(string $link){

        return "admin_layout.admin.servicecategory.{$link}";

    }


    public function index()
    {
        $data = [
            'categories'=>ServiceCategory::orderBy('id','desc')->get(),
        ];

        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
            'model'=>new ServiceCategory(),
//            'commodity_type'=> DB::table('commodity_types')->pluck('name','id'),
        ];
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
//            'slug' => 'required|unique:categories,slug',
        ]);

        $data = $request->except(['_token']);

        try{
            $data['slug'] = Str::slug($data['name']);
            ServiceCategory::create($data);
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
    public function edit(ServiceCategory $serviceCategory)
    {
        $data = [
            'model'=>$serviceCategory,
//            'commodity_type'=> DB::table('commodity_types')->pluck('name','id'),
        ];

//        return $data;
        return view($this->path('create'),$data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ServiceCategory $serviceCategory)
    {
        $validatedData = $request->validate([
//            'commodity_type_id' => 'required',
            'name' => 'required',

        ]);

        $serviceCategory->name = $request->name;
        $serviceCategory->slug = Str::slug($request->name);
        $serviceCategory->details = $request->details;
        $serviceCategory->save();
        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('servicecategory.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ServiceCategory $serviceCategory)
    {
        $serviceCategory->delete();
        \Session::put('alert-success',"Successfully Delete.");
        return back();
    }
}
