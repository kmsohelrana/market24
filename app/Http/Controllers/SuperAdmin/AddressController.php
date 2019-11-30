<?php

namespace App\Http\Controllers\SuperAdmin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AddressController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:address-list');
        $this->middleware('permission:address-create', ['only' => ['create','store']]);
        $this->middleware('permission:address-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:address-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.address.{$link}";

    }

    public function index()
    {
        $data = [
            'address'=>\App\Address::get()
        ];
        return view($this->path('index'),$data);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit(\App\Address $address)
    {
        $data = [
            'model'=>$address,
        ];
        return view($this->path('create'),$data);
    }

    public function update(Request $request, \App\Address $address)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'cell' => 'required',
            'address' => 'required',
        ]);

        $address->email = $request->email;
        $address->cell = $request->cell;
        $address->address = $request->address;
        $address->save();
        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('address.index');
    }

    public function destroy($id)
    {
        //
    }
}
