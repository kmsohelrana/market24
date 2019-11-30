<?php

namespace App\Http\Controllers\Front;
use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Mockery\Exception;

class UserController extends Controller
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
//        $validatedData = $request->validate([
//            'full_name' => 'required',
//            'mobile_number' => 'required|numeric|unique:users|max:11',
//            'password' => 'required',
//        ]);


        $request->validate([
            'full_name' => 'required',
            'mobile_number' => 'required|numeric|unique:users,mobile_number',
            'password' => 'required',
        ]);

        if ($request->email){
            $request->validate([

//                'email' => 'required|unique:users',
                'email' => 'required|email|unique:users,email',
            ]);
        }

//        return response()->json($request);
        $input=$request->all();
        try{

            $input['password'] = bcrypt($input['password']);
            $user = User::create($input);
            session()->flash('status','Congratulation Registration Successfully Done');

            $this->guard()->login($user);

            return $this->registered($request, $user)
                ?: redirect($this->redirectPath());

        } catch (Exception $ex){
            session()->flash('status', $ex->getMessage());
        }

        return back();
    }

    protected function registered(Request $request, $user)
    {
        //
    }

    public function redirectPath()
    {
        if (method_exists($this, 'redirectTo')) {
            return $this->redirectTo();
        }

        return property_exists($this, 'redirectTo') ? $this->redirectTo : '/';
    }

    protected function guard()
    {
        return Auth::guard();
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
