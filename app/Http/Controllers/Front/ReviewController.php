<?php
namespace App\Http\Controllers\Front;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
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

//        dd();

//        dd( Session::get('product_id'));

//        dd(session()->get('product_id'));


        $this->validate($request, [
            'review_rating' => 'required',
        ]);

//        if(session()->has('product_id')){
//            session()->get('product_id');
//
//            dd(session()->get('product_id'));
//
//        }
//
//
//        $q=$request->session()->pull('product_id');
//
//        dd($q);

//        $q=$request->session()->get('product_id');
//
//        dd($q);

//        $data=$request->except('_token');
//
//        $data['user_id']=Auth::user()->id;
//        $data['product_id']=Session::get('product_id') ;

        $review=new Review();
        $review->user_id=Auth::user()->id;
        $review->product_id= $request->product_id;
        $review->review_rating= $request->review_rating;
        $review->comments= $request->comments;
        $review->save();

//        Review::create($data);

        session()->flash('status','thanks for your reviewed');

        return back();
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
