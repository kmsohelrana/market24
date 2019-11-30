<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Mockery\Exception;

class CategoryController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:category-list');
        $this->middleware('permission:category-create', ['only' => ['create','store']]);
        $this->middleware('permission:category-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:category-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.category.{$link}";

    }


    public function index()
    {
        $data = [
            'categories'=>Category::orderBy('id','desc')->get(),
        ];

        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
            'model'=>new Category(),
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
            Category::create($data);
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
    public function edit(Category $category)
    {
        $data = [
            'model'=>$category,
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
    public function update(Request $request, Category $category)
    {
        $validatedData = $request->validate([
//            'commodity_type_id' => 'required',
            'name' => 'required',

        ]);

        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->details = $request->details;
        $category->save();
        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('category.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        $category->delete();
        \Session::put('alert-success',"Successfully Delete.");
        return back();
    }
}
