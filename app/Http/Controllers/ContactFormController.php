<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactFormController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin')->except('store');
    }

    protected function path(string $link){

        return "admin_layout.admin.contact-form.{$link}";
    }

    public function index()
    {
        $data = [
            'contact_forms'=>\App\ContactForm::orderBy('id','desc')->get()
        ];
       return view($this->path('index'),$data);
    }


    public function create()
    {

    }


    public function store(Request $request)
    {
//        dump(\Log::info(print_r($request->all(),true)));

        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        $contact_form =new \App\ContactForm();
        $contact_form->name = $request->name;
        $contact_form->email = $request->email;
        $contact_form->subject = $request->subject;
        $contact_form->message = $request->message;
        $contact_form->save();

        return response()->json('Insert Successfully',201);
    }

    public function show(\App\ContactForm $contactForm)
    {
        $contactForm->status = 'seen';
        $contactForm->save();
        $data = [
            'contact_forms'=>$contactForm
        ];
        return view($this->path('show'),$data);
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }


    public function destroy($id)
    {
        //
    }
}
