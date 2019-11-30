<?php
namespace App\Http\Controllers;
use App\Company;
use App\FileUpload;
use App\User;
use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;

class UserRegisterController extends Controller
{
    use FileUpload;

    protected function path(string $link){

        return "front_layout.user_register.{$link}";

    }

    public function index()
    {
        $data =  [
            'division'=>\App\Division::orderBy('id','desc')->get(),
        ];
        return view($this->path('index'),$data);
    }


    public function getCommodityCategory(Request $request)
    {
        $categories = DB::table("categories")
            ->where("commodity_type_id",$request->id)
            ->get();

        $option ='<option selected disabled hidden value="">Select Category</option>';
        foreach($categories as $menu)
        {
            $option =$option.'<option value="'.$menu->id.'">'.$menu->name.'</option>';
        }
        return response()->json($option);

    }

    public function getSubCommodity(Request $request)
    {
        $commodities = DB::table("sub_commodities")
            ->where("category_id",$request->id)
            ->get();

        $option ='';
        foreach($commodities as $menu)
        {
            $option =$option.'<option value="'.$menu->id.'">'.$menu->name.'</option>';
        }
        return response()->json($option);

    }

    public function create()
    {
        $data = [
            'model'=>new \App\User(),
            'apps_countries'=>DB::table('apps_countries')->pluck('country_name'),
            'commodity_type'=>DB::table('commodity_types')->pluck('name','id'),
        ];
//        dd($data);
        return view($this->path('register'),$data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'email' => 'required|unique:users',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:1024',
        ]);
        $data=$request->except('_token');

//        return \response()->json($data);

        try {
            DB::beginTransaction();
            $image=$request->file('image');
            $imageName = uniqid('image_', true) . str_random(12) . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/';
            $imgUrl = $directory . $imageName;
            Image::make($image)->save($imgUrl);
            $user=User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'user_address' => $data['user_address'],
                'occupation' => $data['occupation'],
                'cell_number' => $data['cell_number'],
                'country' => $data['country'],
                'image' => $imageName,
                'user_type' => $data['user_type'],
            ]);

//            return response()->json($request['sub_commodity_id']);

            if ($data['user_type'] == 'suppliers' ){
                Company::company_info($data,$user);
            }
            DB::commit();
            session()->flash('success','Your request has been sent to admin for approval.If approved of not.you will notify by email ');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());

            session()->flash('alert','Some thing went wrong');

            return redirect()->back();
        }



    }

    public function show($id)
    {

        $user=User::findOrFail($id);
        if($user->id !== Auth::user()->id){
            abort(403, 'Unauthorized action.');
        }
        $company=Company::where('user_id',$user->id)->first();
        return view('front_layout.user_profile.profile.profile_show',compact('user','company'));

    }

    public function edit($user)
    {

//        dd($user);

//        return response()->json($user);

        $data = [
            'model'=>User::findOrFail($user),
            'apps_countries'=>DB::table('apps_countries')->pluck('country_name'),
        ];
        return view($this->path('register'),$data);
    }

    public function update(Request $request, $user)
    {
        $request->validate([
            'email' => 'required|unique:users,email,'.$user,
        ]);

        $user=User::findOrFail($user);
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->user_address = $request->user_address;
        $user->occupation = $request->occupation;
        $user->cell_number = $request->cell_number;
        $user->country = $request->country;
        $user->user_type = $request->user_type;

        if (!empty($request->image)){

            $image=$request->file('image');
//            dd($image);

            $imageName = uniqid('image_', true) . str_random(12) . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/';
            $imgUrl = $directory . $imageName;
            Image::make($image)->save($imgUrl);

            $user->image = $imageName;
        }

        $user->save();
        return redirect('/home');
    }






    public function destroy($id)
    {
        //
    }
}
