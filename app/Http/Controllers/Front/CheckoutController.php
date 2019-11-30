<?php
namespace App\Http\Controllers\Front;
use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mockery\Exception;
use Cart;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Cart::isEmpty()){

            return 'Your Shopping Cart Is Empty.Before doing checkout . you have to add product on cart';
        }

        $districts=DB::table('districts')->select('name')->get();
        return view('front.checkout.index',compact('districts'));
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
        $input=$request->all();

        try{

            DB::beginTransaction();

            $input['user_id'] = Auth::user()->id;
            $input['totalQty'] = Cart::getTotalQuantity();
            $input['subTotal'] =Cart::getSubTotal();
            $input['grandTotal'] = Cart::getTotal();;
            $order = Order::create($input);

            $cart=Cart::getContent();

            foreach ($cart as $cartProduct){
                $orderDetail = new OrderProduct();

                $orderDetail->order_id = $order->id;
                $orderDetail->product_id =$cartProduct->id;
                $orderDetail->product_name = $cartProduct->name;
                $orderDetail->price = $cartProduct->price;
                $orderDetail->reward_points = $cartProduct->attributes->reward_points;
                $orderDetail->quantity = $cartProduct->quantity;
                $orderDetail->total = $cartProduct->quantity*$cartProduct->price;
                $orderDetail->save();
            }

            Cart::clear();

            $this->sendMail($order,$cart);

    DB::commit();

    session()->flash('status','Congratulation Your Order Has Been Submitted Successfully Done.We will contact soon');

    return view('front.checkout.complete_order',compact('order'));

   } catch (Exception $ex){
            DB::rollBack();
            session()->flash('status', $ex->getMessage());
            return redirect()->back();
        }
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
