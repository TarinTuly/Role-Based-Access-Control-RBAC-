<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\PatientRelative;
use App\Http\Resources\PatientRelativeCollection;
use App\Http\Resources\PatientRelativeDetailCollection;

class PatientRelativeController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = PatientRelative::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','full_name','height','bloodgroup','weight','dob','gender','is_under_doctor_care'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        if($request->patient_name!='')
        {
            $data=$data->whereHas('patient', function ($query) use ($request) {
                $query->where('name', $request->patient_name);
            });
        }
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new PatientRelativeCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'full_name' => 'required|string',
                    
            'height' => 'nullable|string',
                    
            'bloodgroup' => 'nullable|string',
                    
            'weight' => 'required|integer',
                    
            'dob' => 'nullable|date',
                    
            'is_under_doctor_care' => 'nullable|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'patient_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new PatientRelative;
        
        $row->full_name = $request->full_name;
        
        $row->height = $request->height;
        
        $row->bloodgroup = $request->bloodgroup;
        
        $row->weight = $request->weight;
        
        $row->dob = $request->dob;
        
        $row->gender = $request->gender;
        
        $row->patient_id = $request->patient_id;
        
            $row->is_under_doctor_care=$request->is_under_doctor_care? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = PatientRelative::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new PatientRelativeDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'full_name' => 'required|string',
                    
            'height' => 'nullable|string',
                    
            'bloodgroup' => 'nullable|string',
                    
            'weight' => 'required|integer',
                    
            'dob' => 'nullable|date',
                    
            'is_under_doctor_care' => 'nullable|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'patient_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = PatientRelative::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->full_name=$request->full_name;
        
        $row->height=$request->height;
        
        $row->bloodgroup=$request->bloodgroup;
        
        $row->weight=$request->weight;
        
        $row->dob=$request->dob;
        
        $row->gender=$request->gender;
        
        $row->patient_id=$request->patient_id;
        
            $row->is_under_doctor_care=$request->is_under_doctor_care? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=PatientRelative::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}