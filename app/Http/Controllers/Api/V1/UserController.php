<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Http\Resources\UserCollection;
use App\Http\Resources\UserDetailCollection;

class UserController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = User::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','email','full_name','phone_number','otp','timezone_code','timezone_utc','address','area','city','country','division','dob','gender','usertype','language','is_profile_created','is_information_completed','is_active','is_verified'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        $data =$data->orderBy('id', 'DESC')->get();

        return new UserCollection($data);
        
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
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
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
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = User::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new UserDetailCollection($data);
        
    }

    public function update(Request $request,$id)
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
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = User::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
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
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=User::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}