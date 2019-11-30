<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:product-list');
        $this->middleware('permission:product-create', ['only' => ['create','store']]);
        $this->middleware('permission:product-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:product-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected function path(string $link){

        return "admin_layout.admin.products.{$link}";

    }


    public function index()
    {
        $data = [
            'products'=>Product::with(['productImage'=>function ($q){
                $q->groupBy('product_id')->get();
            },'category','brand','subcategory'])->orderBy('id','desc')->paginate(40),
        ];

        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
            'model'=>new Category(),
            'categories'=>Category::orderBy('id','desc')->pluck('name','id'),
            'brands'=>Brand::orderBy('id','desc')->pluck('name','id'),
//            'commodity_type'=> DB::table('commodity_types')->pluck('name','id'),
        ];
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'brand_id' => 'required',
            'name' => 'required',
            'stock_quantity' => 'required',
            'price' => 'required',
            'reward_points' => 'nullable|numeric',
        ]);


        $data = $request->except(['_token']);

        try{
            DB::beginTransaction();

//            if($request->hasFile('product_image')) {
//                $data['product_image'] = $this->upload($data['product_image']);
//            }

            $data['slug'] = Str::slug($data['name']);
            $product=Product::create($data);

            if($request->hasfile('image'))
            {
                ProductImage::image($product->id,$request->image);
            }

            \Session::put('alert-success',"Successfully Created");
            DB::commit();
        }catch (\Exception $e){
            DB::rollBack();
            \Session::put('alert-danger', $e->getMessage());
        }

        return back();
    }

    public function subCategory(Request $request)
    {
        $commodities = DB::table("sub_categories")
            ->where("category_id",$request->id)
            ->get();

        $option ='';
        foreach($commodities as $menu)
        {
            $option =$option.'<option value="'.$menu->id.'">'.$menu->name.'</option>';
        }
        return response()->json($option);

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

    public function imageEdit($id){

        $data = [
            'productImage'=>ProductImage::find($id),
        ];

        return view($this->path('image_edit'),$data);
    }

    public function updateImage(Request $request , $id){


//        return response()->json($request);
//
//dd($request);

        $image=ProductImage::find($id);

//        return response()->json($image);
//
//        dd($image);

        $image->image=$this->imageUpdateAt($request->image,$image);
        $image->save();

        session()->flash('status','Image Update Successful');

        return redirect()->route('product.index');

    }


    public function edit($id)
    {
//        $products=Product::with(['productImage','category','brand','subcategory'])->find($id);
//        if (!$products){
//           abort(404,'Product Not Found');
//       }

        $data = [
            'model'=>new Category(),
            'categories'=>Category::orderBy('id','desc')->pluck('name','id'),
            'brands'=>Brand::orderBy('id','desc')->pluck('name','id'),
            'products'=>Product::with(['productImage','category','brand','subcategory'])->find($id),
        ];

        return view($this->path('edit'),$data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'brand_id' => 'required',
            'name' => 'required',
            'stock_quantity' => 'required',
            'price' => 'required',
            'reward_points' => 'nullable|numeric',
        ]);

        $product=Product::find($id);

        $product->update($request->all());

        session()->flash('status',' Update Successful');

        return redirect()->route('product.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        $product->delete();

        \Session::put('alert-success',"Successfully Deleted");
        return back();

    }
}
