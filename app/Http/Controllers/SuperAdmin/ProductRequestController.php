<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Models\UnknownProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProductRequestController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:productrequest-list');
        $this->middleware('permission:productrequest-create', ['only' => ['create','store']]);
        $this->middleware('permission:productrequest-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:productrequest-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    protected function path(string $link){

        return "admin_layout.admin.productrequest.{$link}";

    }

    public function productApproved($id){
        $order=UnknownProduct::find($id);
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

    public function productRejected($id)
    {
        $order=UnknownProduct::find($id);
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
        $order=UnknownProduct::find($id);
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
        $order=UnknownProduct::find($id);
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
            'product'=>UnknownProduct::paginate(40),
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
        //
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
        $data = [
            'product'=>UnknownProduct::with(['user'])->where(['id'=>$id])->first(),
        ];

        return view($this->path('show'),$data);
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
