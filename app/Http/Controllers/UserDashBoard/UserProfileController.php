<?php

namespace App\Http\Controllers\UserDashBoard;
use App\Models\Order;
use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function invoice(){

        return view('admin_layout.emails.invoice');
    }

    public function rewardCount(){

//        Order::where('user_id',Auth::user()->id)

        $orders = \DB::table('orders')
            ->join('order_products', 'orders.id', '=', 'order_products.order_id')
            ->select( DB::raw('SUM(order_products.reward_points) as rewards') )
            ->where([
                'user_id'=>Auth::user()->id,
                'delivery_status'=>'delivered',
                ])
            ->get();
        return  view('user_profile.order.reward_count',compact('orders'));

    }

    public function index()
    {
        $user=Auth::user();

        return view('user_profile.user.index',compact('user'));
    }

    public function orderTracking($id)
    {
        $order=Order::select('delivery_status')->where(['id'=>$id,'user_id'=>Auth::user()->id ])->first();
        if (!$order){
            abort('403','UnAuthorized Action');
        }

        return view('user_profile.order.order_track',compact('ord\er'));
    }
    public function accountOrders()
    {
        $order=Order::where('user_id',Auth::user()->id)->latest()->paginate(30);

        return view('user_profile.order.user_order',compact('order'));
    }

    public function userUpdate(Request $request){

        $id=Auth::user()->id;

        $this->validate($request, [
            'full_name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'assistant_name' => 'required',
            'mobile_number' => 'required',
//            'password' => 'same:confirm-password',
//            'roles' => 'required'
        ]);

//        return $request->all();

        $user=User::find(Auth::user()->id);

//        dd($user);

        $user->update($request->all());

        session()->flash('status','User Update Successful');
        return back();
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
