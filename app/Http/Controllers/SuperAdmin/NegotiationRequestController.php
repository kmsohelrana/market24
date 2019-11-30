<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Models\Negotiation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NegotiationRequestController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:negotiationrequest-list');
        $this->middleware('permission:negotiationrequest-create', ['only' => ['create','store']]);
        $this->middleware('permission:negotiationrequest-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:negotiationrequest-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function negoApproved($id){
        $order=Negotiation::find($id);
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

    public function negoRejected($id)
    {
        $order=Negotiation::find($id);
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
        $order=Negotiation::find($id);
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
        $order=Negotiation::find($id);
        if (empty($order)){
            return response()->json('Order Not Found',404);
        }
        $order->delivery_status='cancel';
        $order->admin_id=Auth::user()->id;
        $order->update();
        session()->flash('alert','Delivery Cancel Successful');
        return back();
    }

    public function negotiationList(){

        $negotiation=Negotiation::with('user')->get();

        return view('admin_layout.admin.negotiationrequest.index',compact('negotiation'));
    }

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
        $negotiations=Negotiation::with('user')->find($id);

        if (!$negotiations){
            abort('404');
        }

        return view('admin_layout.admin.negotiationrequest.show',compact('negotiations'));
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
