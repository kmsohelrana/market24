<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TeamController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:team-list');
        $this->middleware('permission:team-create', ['only' => ['create','store']]);
        $this->middleware('permission:team-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:team-delete', ['only' => ['destroy']]);
    }

    protected function path(string $link){

        return "admin_layout.admin.team.{$link}";

    }

    public function index()
    {
        $data = [
            'teams'=>\App\Team::orderBy('id','desc')->get()
        ];
        return view($this->path('index'),$data);
    }

    public function create()
    {
        $data = [
          'model'=>new \App\Team(),
        ];
        return view($this->path('create'),$data);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'designation' => 'required',
            'facebook_url' => 'required',
            'linkedin_url' => 'required',
            'instagram_url' => 'required',
            'image_url' => 'required|image',
        ]);

        $image=$request->file('image_url');
        $imageName = uniqid('team_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
        $directory = 'uploads/images/';
        $imgUrl = $directory . $imageName;
        \Image::make($image)->resize(250, 250)->save($imgUrl);

        $team = new \App\Team();
        $team->name = $request->name;
        $team->designation = $request->designation;
        $team->facebook_url = $request->facebook_url;
        $team->linkedin_url = $request->linkedin_url;
        $team->instagram_url = $request->instagram_url;
        $team->image_url=$imageName;
        $team->save();
        \Session::put('alert-success',"Successfully Insert.");
        return back();
    }

    public function show($id)
    {
        //
    }

    public function edit(\App\Team $team)
    {
        $data = [
            'model'=>$team,
        ];
        return view($this->path('create'),$data);
    }

    public function update(Request $request, \App\Team $team)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'designation' => 'required',
            'facebook_url' => 'required',
            'linkedin_url' => 'required',
            'instagram_url' => 'required',
            'image_url' => 'image',
        ]);

        if($request->hasFile('image_url')) {

            $image=$request->file('image_url');
            $imageName = uniqid('team_', false) . str_random(12) . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/';
            $imgUrl = $directory . $imageName;
            \Image::make($image)->resize(250, 250)->save($imgUrl);

            if(file_exists('uploads/images/'.$team->image_url))
            {
                unlink('uploads/images/'.$team->image_url);
            }

            $team->image_url=$imageName;
        }




        $team->name = $request->name;
        $team->designation = $request->designation;
        $team->facebook_url = $request->facebook_url;
        $team->linkedin_url = $request->linkedin_url;
        $team->instagram_url = $request->instagram_url;
        $team->save();
        \Session::put('alert-success',"Successfully Update.");
        return redirect()->route('team.index');
    }

    public function destroy(\App\Team $team)
    {
        if(file_exists('uploads/images/'.$team->image_url))
        {
            unlink('uploads/images/'.$team->image_url);
        }

        $team->delete();
        \Session::put('alert-success',"Successfully Delete.");
        return back();
    }

    public function in_active(\App\Team $in_active){
        $in_active->status = 'in active';
        $in_active->update();
        \Session::put('alert-success',"Successfully In Active.");
        return back();
    }
    public function active(\App\Team $active){
        $active->status = 'active';
        $active->update();
        \Session::put('alert-success',"Successfully Active.");
        return back();
    }
}
