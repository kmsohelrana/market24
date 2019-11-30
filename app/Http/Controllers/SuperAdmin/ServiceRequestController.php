<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Models\Service;
use App\Models\ServiceSchedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ServiceRequestController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:servicerequest-list');
        $this->middleware('permission:servicerequest-create', ['only' => ['create','store']]);
        $this->middleware('permission:servicerequest-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:servicerequest-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected function path(string $link){

        return "admin_layout.admin.servicerequest.{$link}";

    }


    public function serviceApproved($id){

        $order=ServiceSchedule::find($id);
        if (empty($order)){
            return response()->json('service Not Found',404);
        }
        $order->delivery_status='approved';
        $order->admin_id=Auth::user()->id;
        $order->update();
        //        event(new BuyerRequestEvent($user,$password));
        session()->flash('status','Approved Successful');
        return back();

    }

    public function serviceRejected($id)
    {
        $order=ServiceSchedule::find($id);
        if (empty($order)){
            return response()->json('service Not Found',404);
        }
        $order->delivery_status='rejected';
        $order->admin_id=Auth::user()->id;
        $order->update();
        session()->flash('status','Rejected Successful');
        return back();
    }

    public function sellDone($id)
    {
        $order=ServiceSchedule::find($id);
        if (empty($order)){
            return response()->json('service Not Found',404);
        }
        $order->delivery_status='delivered';
        $order->admin_id=Auth::user()->id;
        $order->update();
        session()->flash('status','Delivery Completed Successful');
        return back();
    }

    public function sellCancel($id)
    {
        $order=ServiceSchedule::find($id);
        if (empty($order)){
            return response()->json('service Not Found',404);
        }
        $order->delivery_status='cancel';
        $order->admin_id=Auth::user()->id;
        $order->update();
        session()->flash('alert','Delivery Cancel Successful');
        return back();
    }

    public function index()
    {
        $data = [
            'services'=>ServiceSchedule::with(['user','service','serviceCategory'])->orderby('id','desc')->get()
        ];
//        dd($data);
//        return response()->json($data);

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
            'services'=>ServiceSchedule::with(['user','service','serviceCategory'])
                ->where(['id'=>$id])->first(),
        ];
//        return  response()->json($data);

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
    public function destroy($serviceSchedule)
    {
        $serviceSchedule=ServiceSchedule::find($serviceSchedule);

        if (empty($serviceSchedule)){
            return 'Service Schedule Not Found';
        }

        $serviceSchedule->delete();

        \Session::put('alert-success',"Successfully Deleted");
        return back();

    }


}
