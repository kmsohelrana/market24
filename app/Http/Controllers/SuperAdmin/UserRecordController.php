<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserRecordController extends Controller
{
    public function orderProcessingRecord(){
        $orders=Order::where([
            'admin_id'=>Auth::user('admin')->id ,
            'delivery_status'=>'approved' ,

        ])->get();
        return view('admin_layout.admin.userrecord.index',compact('orders'));
    }

    public function orderSellRecord(){
        $orders=Order::where([
            'admin_id'=>Auth::user('admin')->id ,
            'delivery_status'=>'delivered' ,
        ])->get();
        return view('admin_layout.admin.userrecord.sellrecord',compact('orders'));
    }

    public function orderSellDoneRecord(){
    }

    public function orderCancelRecord(){
    }

    public function orderRejectedRecord(){
    }


}
