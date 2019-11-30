<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Models\Courier;
use App\Models\Negotiation;
use App\Models\Order;
use App\Models\ServiceSchedule;
use App\Models\UnknownProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CheckController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $orders=Order::with(['user'])->where('delivery_status','pending')->get();

        return view('admin_layout.admin.requestcheck.ordercheck',compact('orders'));
    }

    public function productRequestList()
    {

        $products=UnknownProduct::with(['user'])->where('delivery_status','pending')->get();

        return view('admin_layout.admin.requestcheck.productcheck',compact('products'));
    }

    public function serviceRequestList()
    {

        $service=ServiceSchedule::with(['user'])->where('delivery_status','pending')->get();

        return view('admin_layout.admin.requestcheck.servicecheck',compact('service'));
    }

    public function courierRequestList()
    {

        $courier=Courier::with(['user'])->where('delivery_status','pending')->get();

        return view('admin_layout.admin.requestcheck.couriercheck',compact('courier'));
    }

    public function negoRequestList()
    {

        $nego=Negotiation::with(['user'])->where('delivery_status','pending')->get();

        return view('admin_layout.admin.requestcheck.negocheck',compact('nego'));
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
