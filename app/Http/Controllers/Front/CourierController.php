<?php

namespace App\Http\Controllers\Front;
use App\Models\Courier;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CourierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function courierList(){

//        'couriers'=>Courier::paginate(40);

        return view('admin_layout.admin.courierrequest.index');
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
    public function stored(Request $request)
    {
        Courier::create($request->all());

        session()->flash('status', 'Your request send to admin successfully.Your Personal Assistant will contact as soon as possible');



//        \Session::put('alert-success',"Your Courier Request Has Been Sent To Admin.Your Personal Assitant will contact you as soon as possible");

        return redirect()->back();

    }

    public function store(Request $request){

//        $validator = Validator::make($request->all(), [
//            'user_id' => 'required|numeric',
//            'provider_id' => 'required|numeric',
//            'provider_type' => 'required',
//            "prescription_file" => "required|file|mimes:pdf",
//            'audio_file' =>'required|file|mimes:audio/mpeg,mpga,mp3,wav,aac'
////            "file" => "required|mimes:pdf|max:10000"
//        ]);
//        if ($validator->fails()) {
//            return response()->json(['error'=>$validator->errors()], 401);
//        }

        $courier=new Courier();
        $courier->user_id=Auth::user()->id;
        $courier->service_type=$request->service_type;
        $courier->product_name=$request->product_name;
        $courier->product_details=$request->product_details;
        $courier->product_url=$request->product_url;
        $courier->pick_country=$request->pick_country;
        $courier->drop_country=$request->drop_country;
        $courier->pick_name=$request->pick_name;
        $courier->pick_email=$request->pick_email;
        $courier->pick_address=$request->pick_address;
        $courier->pick_contact=$request->pick_contact;
        $courier->pick_date=$request->pick_date;
        $courier->drop_name=$request->drop_name;
        $courier->drop_email=$request->drop_email;
        $courier->drop_address=$request->drop_address;
        $courier->drop_contact=$request->drop_contact;
        $courier->drop_date=$request->drop_date;
        $courier->additional_details=$request->additional_details;
        if($request->hasFile('product_image')) {
            $courier->product_image=$this->upload($request->product_image);
        }
        if($request->hasFile('product_audio')) {
            $courier->product_audio=$this->uploadFile($request->product_audio);
        }
        if($request->hasFile('product_video')) {
            $courier->product_video=$this->uploadFile($request->product_video);
        }

        $courier->save();

        session()->flash('status', 'Your request send to admin successfully.Your Personal Assistant will contact as soon as possible');


//        \Session::put('alert-success',"Your Courier Request Has Been Sent To Admin.Your Personal Assitant will contact you as soon as possible");

        return redirect()->back();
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
