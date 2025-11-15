<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Patient;
use App\Http\Resources\PatientCollection;
use App\Http\Resources\PatientDetailCollection;

class PatientController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = Patient::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','bloodgroup','height','weight','is_under_doctor_care'];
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
                
        if($request->disease_name!='')
        {
            $data=$data->whereHas('disease', function ($query) use ($request) {
                $query->where('name', $request->disease_name);
            });
        }
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new PatientCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'bloodgroup' => 'required|string',
                    
            'height' => 'nullable|string',
                    
            'weight' => 'nullable|integer',
                    
            'is_under_doctor_care' => 'required|boolean',
                    
            'user_id' => 'required|integer',
                    
            'disease_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new Patient;
        
        $row->bloodgroup = $request->bloodgroup;
        
        $row->height = $request->height;
        
        $row->weight = $request->weight;
        
        $row->user_id = $request->user_id;
        
        $row->disease_id = $request->disease_id;
        
            $row->is_under_doctor_care=$request->is_under_doctor_care? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = Patient::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new PatientDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'bloodgroup' => 'required|string',
                    
            'height' => 'nullable|string',
                    
            'weight' => 'nullable|integer',
                    
            'is_under_doctor_care' => 'required|boolean',
                    
            'user_id' => 'required|integer',
                    
            'disease_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = Patient::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->bloodgroup=$request->bloodgroup;
        
        $row->height=$request->height;
        
        $row->weight=$request->weight;
        
        $row->user_id=$request->user_id;
        
        $row->disease_id=$request->disease_id;
        
            $row->is_under_doctor_care=$request->is_under_doctor_care? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=Patient::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}