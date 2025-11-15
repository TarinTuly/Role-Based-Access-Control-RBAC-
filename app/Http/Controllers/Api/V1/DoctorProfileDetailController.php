<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\DoctorProfileDetail;
use App\Http\Resources\DoctorProfileDetailCollection;
use App\Http\Resources\DoctorProfileDetailDetailCollection;

class DoctorProfileDetailController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = DoctorProfileDetail::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','is_personal_profile_created','is_professional_profile_created','is_availability_details_completed','is_bank_details_completed'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        if($request->doctor_name!='')
        {
            $data=$data->whereHas('doctor', function ($query) use ($request) {
                $query->where('name', $request->doctor_name);
            });
        }
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new DoctorProfileDetailCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'is_personal_profile_created' => 'required|boolean',
                    
            'is_professional_profile_created' => 'required|boolean',
                    
            'is_availability_details_completed' => 'required|boolean',
                    
            'is_bank_details_completed' => 'required|boolean',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new DoctorProfileDetail;
        
        $row->doctor_id = $request->doctor_id;
        
            $row->is_personal_profile_created=$request->is_personal_profile_created? 1:0;
        
            $row->is_professional_profile_created=$request->is_professional_profile_created? 1:0;
        
            $row->is_availability_details_completed=$request->is_availability_details_completed? 1:0;
        
            $row->is_bank_details_completed=$request->is_bank_details_completed? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = DoctorProfileDetail::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new DoctorProfileDetailDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'is_personal_profile_created' => 'required|boolean',
                    
            'is_professional_profile_created' => 'required|boolean',
                    
            'is_availability_details_completed' => 'required|boolean',
                    
            'is_bank_details_completed' => 'required|boolean',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = DoctorProfileDetail::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
            $row->is_personal_profile_created=$request->is_personal_profile_created? 1:0;
        
            $row->is_professional_profile_created=$request->is_professional_profile_created? 1:0;
        
            $row->is_availability_details_completed=$request->is_availability_details_completed? 1:0;
        
            $row->is_bank_details_completed=$request->is_bank_details_completed? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=DoctorProfileDetail::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}