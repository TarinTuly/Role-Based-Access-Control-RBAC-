<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\User;


class UserController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:user-view|user-create|user-update|user-delete', ['only' => ['index']]);
        $this->middleware('permission:user-create', ['only' => ['create','store']]);
        $this->middleware('permission:user-update', ['only' => ['edit','update']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'User';
        $info=new stdClass();
        $info->title = 'Users';
        $info->first_button_title = 'Add User';
        $info->first_button_route = 'admin.users.create';
        $info->route_index = 'admin.users.index';
        $info->description = 'These all are Users';


        $with_data=[];

        $data = User::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.users.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'User Create';
        $info=new stdClass();
        $info->title = 'Users';
        $info->first_button_title = 'All User';
        $info->first_button_route = 'admin.users.index';
        $info->form_route = 'admin.users.store';

        return view('admin.users.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email'),
            ],
                    
            'password' => 'required|min:8',
                    
            'full_name' => 'required|string',
                    
            'phone_number' => 'required|string',
                    
            'otp' => 'nullable|string',
                    
            'timezone_code' => 'nullable|string',
                    
            'timezone_utc' => 'nullable|string',
                    
            'address' => 'nullable|string',
                    
            'area' => 'nullable|string',
                    
            'city' => 'nullable|string',
                    
            'country' => 'nullable|string',
                    
            'division' => 'nullable|string',
                    
            'dob' => 'nullable|date',
                    
            'is_profile_created' => 'nullable|boolean',
                    
            'is_information_completed' => 'nullable|boolean',
                    
            'is_active' => 'required|boolean',
                    
            'is_verified' => 'required|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'usertype' => 'required|string|in:admin,doctor,patient',
                    
            'language' => 'nullable|array|in:english,bangla,hindi,urdu,spanish,french,german,chinese,japanese',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new User;
        
        $row->email = $request->email;
        
        $row->full_name = $request->full_name;
        
        $row->phone_number = $request->phone_number;
        
        $row->otp = $request->otp;
        
        $row->timezone_code = $request->timezone_code;
        
        $row->timezone_utc = $request->timezone_utc;
        
        $row->address = $request->address;
        
        $row->area = $request->area;
        
        $row->city = $request->city;
        
        $row->country = $request->country;
        
        $row->division = $request->division;
        
        $row->dob = $request->dob;
        
        $row->gender = $request->gender;
        
        $row->usertype = $request->usertype;
        
        $row->password=$request->password!=''? Hash::make($request->password):'';
        
            $row->is_profile_created=$request->is_profile_created? 1:0;
        
            $row->is_information_completed=$request->is_information_completed? 1:0;
        
            $row->is_active=$request->is_active? 1:0;
        
            $row->is_verified=$request->is_verified? 1:0;
        
        if(is_array($request->language))
        {
            $row->language=implode(',',$request->language);
        }
        else
        {
            $row->language=$request->language;
        }
        
        $row->save();
        
        return redirect()->route('admin.users.index')
        ->with('success','User created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'User Details';
        $info = new stdClass();
        $info->title = 'Users Details';
        $info->first_button_title = 'Edit User';
        $info->first_button_route = 'admin.users.edit';
        $info->second_button_title = 'All User';
        $info->second_button_route = 'admin.users.index';
        $info->description = '';


        $data = User::findOrFail($id);


        return view('admin.users.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'User Edit';
        $info=new stdClass();
        $info->title = 'Users';
        $info->first_button_title = 'Add User';
        $info->first_button_route = 'admin.users.create';
        $info->second_button_title = 'All User';
        $info->second_button_route = 'admin.users.index';
        $info->form_route = 'admin.users.update';
        $info->route_destroy = 'admin.users.destroy';

        $data=User::where('id',$id)->first();

        return view('admin.users.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($id),
            ],
                    
            'password' => 'required|min:8',
                    
            'full_name' => 'required|string',
                    
            'phone_number' => 'required|string',
                    
            'otp' => 'nullable|string',
                    
            'timezone_code' => 'nullable|string',
                    
            'timezone_utc' => 'nullable|string',
                    
            'address' => 'nullable|string',
                    
            'area' => 'nullable|string',
                    
            'city' => 'nullable|string',
                    
            'country' => 'nullable|string',
                    
            'division' => 'nullable|string',
                    
            'dob' => 'nullable|date',
                    
            'is_profile_created' => 'nullable|boolean',
                    
            'is_information_completed' => 'nullable|boolean',
                    
            'is_active' => 'required|boolean',
                    
            'is_verified' => 'required|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'usertype' => 'required|string|in:admin,doctor,patient',
                    
            'language' => 'nullable|array|in:english,bangla,hindi,urdu,spanish,french,german,chinese,japanese',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = User::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->email=$request->email;
        
        $row->full_name=$request->full_name;
        
        $row->phone_number=$request->phone_number;
        
        $row->otp=$request->otp;
        
        $row->timezone_code=$request->timezone_code;
        
        $row->timezone_utc=$request->timezone_utc;
        
        $row->address=$request->address;
        
        $row->area=$request->area;
        
        $row->city=$request->city;
        
        $row->country=$request->country;
        
        $row->division=$request->division;
        
        $row->dob=$request->dob;
        
        $row->gender=$request->gender;
        
        $row->usertype=$request->usertype;
        
        if($request->password!='')
        {
            $row->password=Hash::make($request->password);
        }
            $row->is_profile_created=$request->is_profile_created? 1:0;
        
            $row->is_information_completed=$request->is_information_completed? 1:0;
        
            $row->is_active=$request->is_active? 1:0;
        
            $row->is_verified=$request->is_verified? 1:0;
        
        if(is_array($request->language))
        {
            $row->language=implode(',',$request->language);
        }
        else
        {
            $row->language=$request->language;
        }
        
        $row->save();
        
        return redirect()->route('admin.users.show',$id)
        ->with('success','User updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=User::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.users.index')
        ->with('success','User deleted successfully!');
    }
}