<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Prescription;
use App\Http\Resources\PrescriptionCollection;
use App\Http\Resources\PrescriptionDetailCollection;

class PrescriptionController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = Prescription::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','advice','investigation','need_follow_up_consultation'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        if($request->appointment_id!='')
        {
            $data=$data->whereHas('appointment', function ($query) use ($request) {
                $query->where('id', $request->appointment_id);
            });
        }
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new PrescriptionCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'advice' => 'required|string',
                    
            'investigation' => 'nullable|string',
                    
            'need_follow_up_consultation' => 'required|boolean',
                    
            'appointment_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new Prescription;
        
        $row->advice = $request->advice;
        
        $row->investigation = $request->investigation;
        
        $row->appointment_id = $request->appointment_id;
        
            $row->need_follow_up_consultation=$request->need_follow_up_consultation? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = Prescription::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new PrescriptionDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'advice' => 'required|string',
                    
            'investigation' => 'nullable|string',
                    
            'need_follow_up_consultation' => 'required|boolean',
                    
            'appointment_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = Prescription::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->advice=$request->advice;
        
        $row->investigation=$request->investigation;
        
        $row->appointment_id=$request->appointment_id;
        
            $row->need_follow_up_consultation=$request->need_follow_up_consultation? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=Prescription::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}