<?php

namespace App\Http\Controllers\SuperAdmin;
use App\Models\Order;
use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{


    function __construct()
    {
        $this->middleware('permission:order-list');
        $this->middleware('permission:order-create', ['only' => ['create','store']]);
        $this->middleware('permission:order-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:order-delete', ['only' => ['destroy']]);
    }


      protected function path(string $link){

        return "admin_layout.admin.order.{$link}";

    }

    public function dispatchOrder($id){
        $order=Order::find($id);
        if (empty($order)){
            return response()->json('Order Not Found',404);
        }
        $order->delivery_status='dispatch';
        $order->admin_id=Auth::user()->id;
        $order->update();
        //        event(new BuyerRequestEvent($user,$password));
        session()->flash('status','Approved Successful');
        return back();

    }

    public function qualityCheck($id){
        $order=Order::find($id);
        if (empty($order)){
            return response()->json('Order Not Found',404);
        }
        $order->delivery_status='quality_check';
        $order->admin_id=Auth::user()->id;
        $order->update();
        //        event(new BuyerRequestEvent($user,$password));
        session()->flash('status','Quality Checked Enable');
        return back();

    }

    public function orderApproved($id){
        $order=Order::find($id);
        if (empty($order)){
            return response()->json('Order Not Found',404);
        }
        $order->delivery_status='approved';
        $order->admin_id=Auth::user()->id;
        $order->update();
        //        event(new BuyerRequestEvent($user,$password));
        session()->flash('status','Approved Successful');
        return back();

    }

    public function orderRejected($id)
    {
        $order=Order::find($id);
        if (empty($order)){
            return response()->json('Order Not Found',404);
        }
        $order->delivery_status='rejected';
        $order->admin_id=Auth::user()->id;
        $order->update();
        session()->flash('status','Rejected Successful');
        return back();
    }

    public function sellDone($id)
    {
        $order=Order::find($id);
        if (empty($order)){
            return response()->json('Order Not Found',404);
        }
        $order->delivery_status='delivered';
        $order->admin_id=Auth::user()->id;
        $order->update();
        session()->flash('status','Delivery Completed Successful');
        return back();
    }

    public function sellCancel($id)
    {
        $order=Order::find($id);
        if (empty($order)){
            return response()->json('Order Not Found',404);
        }
        $order->delivery_status='cancel';
        $order->admin_id=Auth::user()->id;
        $order->update();
        session()->flash('status','Delivery Cancel Successful');
        return back();
    }

    public function index()
    {
        $data = [
            'orders'=>Order::paginate(40),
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

        \Session::put('alert-success',"Successfully Inserted");
        return back();
    }

    public function show($id)
    {
        $data = [
            'order'=> Order::with(['user','orderProduct'])->where(['id'=>$id])->first(),
        ];

        return view($this->path('show'),$data);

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

    public function destroy(Order $order)
    {
//        if(file_exists('uploads/images/'.$order->image_url))
//        {
//            unlink('uploads/images/'.$order->image_url);
//        }

        $order->delete();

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
