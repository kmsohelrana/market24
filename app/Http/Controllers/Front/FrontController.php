<?php
namespace App\Http\Controllers\Front;
use App\AboutUs;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceSchedule;
use http\Client\Response;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class FrontController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function faq(){



        return view('front.pages.faq');
    }

    public function pageDetails($id, $slug){

        $page=Page::where(['id'=>$id,'slug'=>$slug])->first();

        return view('front.pages.index',compact('page'));
    }

    public function subCategoriesProduct($id ,$slug){


        $data = [
            'categories'=>Category::orderBy('id','desc')->get(),

//            'products'=>Product::where('category_id',$id)->get(),

            'products'=>Product::with(['productImage'=> function ($q){
                $q->groupBy('product_id')->get();
            }])->where(['subcategory_id'=>$id])->paginate(30),

            'brands'=>Brand::orderBy('id','desc')->get(),
        ];

        return view('front.product.index',$data);


    }


    public function storeSchedule(Request $request){

        $ServiceSchedule=new ServiceSchedule();
        $ServiceSchedule->user_id=Auth::user()->id;
        $ServiceSchedule->service_id=Session::get('service_id');
        $ServiceSchedule->servicecategory_id=Session::get('servicecategory_id');
        $ServiceSchedule->mobile_number=$request->mobile_number;
        $ServiceSchedule->address=$request->address;
        $ServiceSchedule->city=$request->city;
        $ServiceSchedule->zip_code=$request->zip_code;
        $ServiceSchedule->date=$request->date;
        $ServiceSchedule->time=$request->time;
        $ServiceSchedule->budget=$request->budget;
        $ServiceSchedule->description=$request->description;
        $ServiceSchedule->save();

        Session::forget('service_id');
        Session::forget('servicecategory_id');

        session()->flash('status', 'Schedule request send to admin successfully.Your Personal Assistant will contact as soon as possible');
        return back();
    }

    public function about(){

             $about=AboutUs::first();

//             return response()->json($about);

        return view('front.about.index',compact('about'));
    }

    public function searchService(Request $request)
    {

        $q = request()->input('search');

        $services = Service::with('serviceCategory')
            ->where('name', 'like', "%" . $q . "%")
//                ->paginate(30);
            ->get();

//
//        $data = [
//            'categories'=>ServiceCategory::orderBy('id','desc')->get(),
//            'products'=>$products,
//            'brands'=>Brand::orderBy('id','desc')->get(),
//        ];

        $data=ServiceCategory::all();


        return view('front.service.index',compact('services','data'));
    }


    public function schedule()
    {

        return view('front.schedule.create');
    }

    public function service()
    {
        $services=Service::with('serviceCategory')->get();
        $data=ServiceCategory::all();


        return view('front.service.index',compact('services','data'));
    }

    public function serviceCategory($id,$slug)
    {
        $services=Service::with('serviceCategory')->where(['servicecategory_id'=>$id])->get();
        $data=ServiceCategory::all();

        return view('front.service.index',compact('services','data'));
    }

    public function details($id,$slug)
    {
        $service=Service::with('serviceCategory')->where(['id'=>$id,'slug'=>$slug])->first();
        $data=ServiceCategory::all();

        session()->put('service_id',$service->id);
        session()->put('servicecategory_id',$service->servicecategory_id);

        return view('front.service.details',compact('service','data'));
    }

    public function index()
    {
        $districts=DB::table('districts')->select('name')->get();

        return view('front.home.index',compact('districts'));
    }

    public function register()
    {
        return view('front.register.register');
    }

    public function productSearch(Request $request)
    {
//        $data = [];
//        $page = request()->input('page') ?? 1;
//
////        dd($page);
//
////        dd(request()->input('search'));

//        if(request()->input('search') !== null) {
            $q = request()->input('q');
//            $data['q'] = $q;

            $products = Product::with(['category', 'productImage'=> function ($q){
                $q->groupBy('product_id')->get();
            },'subcategory','brand'])
//                ->select(['slug', 'name', 'price', 'category_id', 'id'])
                ->where('name', 'like', "%" . $q . "%")
//                ->paginate(30);
                ->paginate(30);

//            return response()->json($products);
//        }

//        else {
//            $products = cache()->rememberForever('products_' . $page, function() {
//                return Product::with(['category', 'images'])
//                    ->select(['slug', 'name', 'price', 'category_id', 'id'])
//                    ->paginate(30);
//            });
//
////            return 'Hello';
//        }

        $data = [
            'categories'=>Category::orderBy('id','desc')->get(),
            'products'=>$products,
            'brands'=>Brand::orderBy('id','desc')->get(),
        ];
        return view('front.product.index',$data);
    }

    public function filterCarer(Request $request)
    {
        $cityQuery = $request->query('city');
        $genderQuery = $request->query('gender');
        $specialityQuery = $request->query('speciality');
        if ($cityQuery == null) {
            $cityQuery = "%%";
        } else {
            $cityQuery = "%$cityQuery%";
        }
        if ($genderQuery == null) {
            $genderQuery = "%%";
        } else {
            $genderQuery = "%$genderQuery%";
        }

        if ($specialityQuery == null) {
            $specialityQuery = "%%";
        } else {
            $specialityQuery = "%$specialityQuery%";
        }

        $user = ProviderDetails::with(['providers.works', 'providers.reviews'])
            ->where('type', 'carer')
            ->where(function ($query) use ($cityQuery, $genderQuery, $specialityQuery) {
                $query->where('city', 'LIKE', $cityQuery)
                    ->Where('speciality', 'LIKE', $specialityQuery)
                    ->Where('gender', 'LIKE', $genderQuery);

            })
            ->orderBy('available_time', 'ASC')
            ->get();
        if (count($user) == 0) {
            return $this->sendError(['success' => 'Carer Not Found'], 404);
        }
        return $this->sendResponse(['success' => $user], $this->successStatus);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function productByBrand($id , $slug)
    {
//        dd($id);

        $data = [
            'categories'=>Brand::orderBy('id','desc')->get(),

//            'products'=>Product::where('category_id',$id)->get(),

            'products'=>Product::with(['productImage'=> function ($q){
                $q->groupBy('product_id')->get();
            }])->where('brand_id',$id)->paginate(30),

            'brands'=>Brand::orderBy('id','desc')->get(),
        ];

        return view('front.product.index',$data);
    }

    public function productByCat($id , $slug)
    {
//        dd($id);

        $data = [
            'categories'=>Category::orderBy('id','desc')->get(),

//            'products'=>Product::where('category_id',$id)->get(),

            'products'=>Product::with(['productImage'=> function ($q){
                $q->groupBy('product_id')->get();
            }])->where('category_id',$id)->paginate(30),

            'brands'=>Brand::orderBy('id','desc')->get(),
        ];

        return view('front.product.index',$data);
    }
    public function product()
    {
//        $product=Product::with(['productImage'=> function ($q) {
//            $q->groupBy('product_id')->get();
//
//        }])->get();

//        $product=Product::with(['productImage'])->get();

        $data = [
            'categories'=>Category::with('subCategory')->orderBy('id','desc')->get(),
            'products'=>Product::with(['category','productImage'=> function ($q){
                $q->groupBy('product_id')->get();
            }])->paginate(30),

            'brands'=>Brand::orderBy('id','desc')->get(),
        ];

//        $product=Product::all();

//        return response()->json($product);

        return view('front.product.index',$data);
    }

    public function productDetails($id,$slug){

        $categories=Category::orderBy('id','desc')->get();
        $products=Product::with(['productImage','category','subcategory','brand'])
            ->where(['id'=>$id,'slug'=>$slug ])->first();

        $brands = $products->brand->name;

        $mightLikeHave=Product::with(['productImage'=> function ($q){
            $q->groupBy('product_id')->get();
        }])->whereHas('brand', function($query) use($products,$brands)
        {
            $query->where('name','LIKE',"$brands%")->latest()->take(4);
        }) ->whereNotIn('name', [$products->name])->get();


        $latestProduct=Product::with( ['productImage'=> function ($q){
            $q->groupBy('product_id')->get();
        } ])->latest()->take(10)->get();

        $reviews=Review::with('user')->where('product_id',$products->id)->latest()->take(5)->get();



//        $data = [

//            'categories'=>Category::orderBy('id','desc')->get(),
//            'products'=>Product::with(['productImage','category','subcategory','brand'])
//                ->where(['id'=>$id,'slug'=>$slug])
//                ->first(),
//            'mightLikeHave'=>Product::whereHas('category', function($query) use($product)
//            {
//                $query->where('name','LIKE', "$product->category%");
//            })->whereNotIn('name', [$product->name])->get(),
//        ];

        return view('front.product.details',compact('latestProduct','categories','products','mightLikeHave','reviews'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
