<?php
namespace App\Http\Controllers;
use App\User;
//use Barryvdh\DomPDF\PDF;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Request;
use Intervention\Image\Facades\Image;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;


    public function sendMail($order,$cart){

        $user=User::find($order->id);

        $pdf=\PDF::loadView('admin_layout.emails.invoice',compact('order','cart','user'));

        Mail::send('admin_layout.emails.invoice',['order'=>$order,'cart'=>$cart,'user'=>$user], function ($message) use($pdf,$order,$cart,$user) {

            $message->to($order->email);
            $message->subject('Invoice');
            $message->attachData($pdf->output(), "invoice.pdf");
        });

    }

    public function sendResponse($result, $message)
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];
        return response()->json($response, 200);
    }


    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if(!empty($errorMessages)){
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }

//    public function upload($request,$path)
//    {
//        $uniqueFileName = uniqid() . time() . '.' . $request->getClientOriginalExtension();
////        dd($uniqueFileName);
//
//        $request->move($path , $uniqueFileName);
//
//        return $uniqueFileName;
//    }

    public function upload($request)
    {
        if($request->isValid()){

            //        $path = '/uploads/profile_pic';
            $uniqueFileName = uniqid() . time() . '.' . $request->getClientOriginalExtension();
            $directory= 'uploads/images/';
            $imgUrl=$directory.$uniqueFileName;
            //        $request->move('uploads/images/' , $uniqueFileName);
            Image::make($request)->resize(200, 200)->save($imgUrl);

            return $imgUrl;
        } else {

            return 'Request is not valid';
        }

    }




    public function uploadPage($request)
    {
        if($request->isValid()){

            //        $path = '/uploads/profile_pic';
            $uniqueFileName = uniqid() . time() . '.' . $request->getClientOriginalExtension();
            $directory= 'uploads/images/';
            $imgUrl=$directory.$uniqueFileName;
            //        $request->move('uploads/images/' , $uniqueFileName);
            Image::make($request)->save($imgUrl);

            return $imgUrl;
        }

    }

    public function uploadImage($request)
    {
        if($request->isValid()){

            //        $path = '/uploads/profile_pic';
            $uniqueFileName = uniqid() . time() . '.' . $request->getClientOriginalExtension();
            $directory= 'uploads/images/';
            $imgUrl=$directory.$uniqueFileName;
            //        $request->move('uploads/images/' , $uniqueFileName);
            Image::make($request)->save($imgUrl);

            return $imgUrl;
        }

    }

    public function uploadFile($request)
    {
        if($request->isValid()){
            $uniqueFileName = uniqid() . time() . '.' . $request->getClientOriginalExtension();
            $directory= 'uploads/files/';
            $imgUrl=$directory.$uniqueFileName;
            //        $request->move('uploads/images/' , $uniqueFileName);
//            Image::make($request)->resize(200, 200)->save($imgUrl);

            $path=$request->storeAs('files/',$uniqueFileName);

            return $imgUrl;
        }

    }

    public function imageUpdate($request,$page)
    {
        if($request->isValid()){

            if(file_exists('uploads/images/'.$page->image_url))
            {
                unlink('uploads/images/'.$page->image_url);
            }

            //        $path = '/uploads/profile_pic';
            $uniqueFileName = uniqid() . time() . '.' . $request->getClientOriginalExtension();
            $directory= 'uploads/images/';
            $imgUrl=$directory.$uniqueFileName;
            //        $request->move('uploads/images/' , $uniqueFileName);
            Image::make($request)->save($imgUrl);

            return $imgUrl;
        }

    }



    public function imageUpdateAt($request,$image)
    {
        if($request->isValid()){
            if(file_exists('uploads/images/'.$image->image))
            {
                unlink('uploads/images/'.$image->image);
            }

            $uniqueFileName = uniqid() . time() . '.' . $request->getClientOriginalExtension();
            $directory= 'uploads/images/';
            $imgUrl=$directory.$uniqueFileName;
            Image::make($request)->save($imgUrl);
            return $imgUrl;
        } else {
            return 'Request is not valid';
        }
    }






}
