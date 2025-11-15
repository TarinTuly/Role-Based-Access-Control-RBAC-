<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Doctor;
use App\Http\Resources\DoctorCollection;
use App\Http\Resources\DoctorDetailCollection;

class DoctorController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = Doctor::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','title','degree','institute','medical_field','chamber_address','experience_year','consultation_fee','followup_fee','gender','is_24_7'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        if($request->user_name!='')
        {
            $data=$data->whereHas('user', function ($query) use ($request) {
                $query->where('name', $request->user_name);
            });
        }
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new DoctorCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'title' => 'required|string',
                    
            'degree' => 'required|string',
                    
            'institute' => 'required|string',
                    
            'medical_field' => 'required|string',
                    
            'chamber_address' => 'required|string',
                    
            'experience_year' => 'required|integer',
                    
            'consultation_fee' => 'required|integer',
                    
            'followup_fee' => 'required|integer',
                    
            'is_24_7' => 'required|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'user_id' => 'required|integer',
                    
            'about' => 'required|string',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new Doctor;
        
        $row->title = $request->title;
        
        $row->degree = $request->degree;
        
        $row->institute = $request->institute;
        
        $row->medical_field = $request->medical_field;
        
        $row->chamber_address = $request->chamber_address;
        
        $row->experience_year = $request->experience_year;
        
        $row->consultation_fee = $request->consultation_fee;
        
        $row->followup_fee = $request->followup_fee;
        
        $row->about = $request->about;
        
        $row->gender = $request->gender;
        
        $row->user_id = $request->user_id;
        
            $row->is_24_7=$request->is_24_7? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = Doctor::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new DoctorDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'title' => 'required|string',
                    
            'degree' => 'required|string',
                    
            'institute' => 'required|string',
                    
            'medical_field' => 'required|string',
                    
            'chamber_address' => 'required|string',
                    
            'experience_year' => 'required|integer',
                    
            'consultation_fee' => 'required|integer',
                    
            'followup_fee' => 'required|integer',
                    
            'is_24_7' => 'required|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'user_id' => 'required|integer',
                    
            'about' => 'required|string',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = Doctor::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->title=$request->title;
        
        $row->degree=$request->degree;
        
        $row->institute=$request->institute;
        
        $row->medical_field=$request->medical_field;
        
        $row->chamber_address=$request->chamber_address;
        
        $row->experience_year=$request->experience_year;
        
        $row->consultation_fee=$request->consultation_fee;
        
        $row->followup_fee=$request->followup_fee;
        
        $row->about=$request->about;
        
        $row->gender=$request->gender;
        
        $row->user_id=$request->user_id;
        
            $row->is_24_7=$request->is_24_7? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=Doctor::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}