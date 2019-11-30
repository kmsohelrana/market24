<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Courier;
use App\Models\Negotiation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CourierRequestController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:courierrequest-list');
        $this->middleware('permission:courierrequest-create', ['only' => ['create','store']]);
        $this->middleware('permission:courierrequest-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:courierrequest-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function courierApproved($id){
        $order=Courier::find($id);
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

    public function courierRejected($id)
    {
        $order=Courier::find($id);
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
        $order=Courier::find($id);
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
        $order=Courier::find($id);
        if (empty($order)){
            return response()->json('Order Not Found',404);
        }
        $order->delivery_status='cancel';
        $order->admin_id=Auth::user()->id;
        $order->update();
        session()->flash('alert','Delivery Cancel Successful');
        return back();
    }

    public function courierList(){

        $data=[
                    'couriers'=>Courier::with('user')->get(),
        ];
//        return response()->json($data);

        return view('admin_layout.admin.courierrequest.index',$data);
    }

//    public function courierList(){
//
//        return view('admin_layout.admin.courierrequest.index');
//    }

    public function index()
    {
        //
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
        $courier= Courier::with('user')->find($id);
        if (!$courier){
            abort('404');
        }
        return view('admin_layout.admin.courierrequest.show',compact('courier'));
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
