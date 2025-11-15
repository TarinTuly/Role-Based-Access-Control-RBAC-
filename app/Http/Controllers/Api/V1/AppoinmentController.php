<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Appoinment;
use App\Http\Resources\AppoinmentCollection;
use App\Http\Resources\AppoinmentDetailCollection;

class AppoinmentController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = Appoinment::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','status','is_prescription_written'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        if($request->doctor_title!='')
        {
            $data=$data->whereHas('doctor', function ($query) use ($request) {
                $query->where('title', $request->doctor_title);
            });
        }
                
        if($request->patient_user_id!='')
        {
            $data=$data->whereHas('patient', function ($query) use ($request) {
                $query->where('user_id', $request->patient_user_id);
            });
        }
                
        if($request->slot_doctor_id!='')
        {
            $data=$data->whereHas('slot', function ($query) use ($request) {
                $query->where('doctor_id', $request->slot_doctor_id);
            });
        }
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new AppoinmentCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'patient_id' => 'required|integer',
                    
            'slot_id' => 'required|integer',
                    
            'status' => 'required|string|in:active,awaiting,accepted,canceled',
                    
            'is_prescription_written' => 'nullable|boolean',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new Appoinment;
        
        $row->doctor_id = $request->doctor_id;
        
        $row->patient_id = $request->patient_id;
        
        $row->slot_id = $request->slot_id;
        
        $row->status = $request->status;
        
            $row->is_prescription_written=$request->is_prescription_written? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = Appoinment::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new AppoinmentDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'patient_id' => 'required|integer',
                    
            'slot_id' => 'required|integer',
                    
            'status' => 'required|string|in:active,awaiting,accepted,canceled',
                    
            'is_prescription_written' => 'nullable|boolean',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = Appoinment::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
        $row->patient_id=$request->patient_id;
        
        $row->slot_id=$request->slot_id;
        
        $row->status=$request->status;
        
            $row->is_prescription_written=$request->is_prescription_written? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=Appoinment::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}