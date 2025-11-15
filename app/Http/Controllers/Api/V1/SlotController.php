<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Slot;
use App\Http\Resources\SlotCollection;
use App\Http\Resources\SlotDetailCollection;

class SlotController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = Slot::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','date','from','to','is_booked','is_active'];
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

        return new SlotCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'date' => 'required|date',
                    
            'from' => 'required|date_format:H:i',
                    
            'to' => 'required|date_format:H:i',
                    
            'is_booked' => 'required|boolean',
                    
            'is_active' => 'required|boolean',
                    
            'doctor_id' => 'nullable|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new Slot;
        
        $row->date = $request->date;
        
        $row->from = $request->from;
        
        $row->to = $request->to;
        
        $row->doctor_id = $request->doctor_id;
        
            $row->is_booked=$request->is_booked? 1:0;
        
            $row->is_active=$request->is_active? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = Slot::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new SlotDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'date' => 'required|date',
                    
            'from' => 'required|date_format:H:i',
                    
            'to' => 'required|date_format:H:i',
                    
            'is_booked' => 'required|boolean',
                    
            'is_active' => 'required|boolean',
                    
            'doctor_id' => 'nullable|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = Slot::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->date=$request->date;
        
        $row->from=$request->from;
        
        $row->to=$request->to;
        
        $row->doctor_id=$request->doctor_id;
        
            $row->is_booked=$request->is_booked? 1:0;
        
            $row->is_active=$request->is_active? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=Slot::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}