<?php
namespace App\Http\Controllers;
use App\Models\Courier;
use App\Models\Negotiation;
use App\Models\Order;
use App\Models\ServiceSchedule;
use App\Models\UnknownProduct;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index(){
//        return view('admin_layout.admin.home');
//        $data = [
//            'buyers'=>\App\User::where('user_type','buyers')->count(),
//            'suppliers'=>\App\User::where('user_type','suppliers')->count(),
//        ];

        $order=Order::where('delivery_status','pending')->count();
        $product=UnknownProduct::where('delivery_status','pending')->count();
        $service=ServiceSchedule::where('delivery_status','pending')->count();
        $courier=Courier::where('delivery_status','pending')->count();
        $nego=Negotiation::where('delivery_status','pending')->count();

        return view('admin_layout.home.home',compact('service','order','product','courier','nego'));
    }

    public function get_toaster_notification(){

        $types=[
            'alert-success'=>[
                'title' => '<i class="fas fa-check-circle"></i> Success',
                'text' => NULL,
                'type' => 'success',
                'styling' => 'bootstrap3',
            ],
            'alert-danger'=>[
                'title' => 'Error',
                'text' => NULL,
                'type' => 'error',
                'styling' => 'bootstrap3',
            ],
            'alert-info'=>[
                'title' => 'Info',
                'text' => NULL,
                'type' => 'info',
                'styling' => 'bootstrap3',
            ],
            'alert-warning'=>[
                'title' => '<i class="fas fa-exclamation-triangle"></i> Warning',
                'text' => NULL,
                'type' => 'notice',
                'styling' => 'bootstrap3',
            ]
        ];

        $data = NULL;

        foreach($types as $key=>$type){

            if(\Session::has($key) && !$data){

                $types[$key]['text']=\Session::pull($key);
                $data = $types[$key];

            }

            \Session::forget($key);

        }

        return $data;

    }
}
