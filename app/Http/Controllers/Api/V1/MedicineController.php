<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Medicine;
use App\Http\Resources\MedicineCollection;
use App\Http\Resources\MedicineDetailCollection;

class MedicineController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = Medicine::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','generic_name','brand_name','dose_frequency','dose_duration','instruction','duration_unit'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        $data =$data->orderBy('id', 'DESC')->get();

        return new MedicineCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'generic_name' => 'required|string',
                    
            'brand_name' => 'required|string',
                    
            'dose_frequency' => 'required|string',
                    
            'dose_duration' => 'required|string',
                    
            'instruction' => 'required|string',
                    
            'duration_unit' => 'required|string|in:days,months,years,once',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new Medicine;
        
        $row->generic_name = $request->generic_name;
        
        $row->brand_name = $request->brand_name;
        
        $row->dose_frequency = $request->dose_frequency;
        
        $row->dose_duration = $request->dose_duration;
        
        $row->instruction = $request->instruction;
        
        $row->duration_unit = $request->duration_unit;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = Medicine::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new MedicineDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'generic_name' => 'required|string',
                    
            'brand_name' => 'required|string',
                    
            'dose_frequency' => 'required|string',
                    
            'dose_duration' => 'required|string',
                    
            'instruction' => 'required|string',
                    
            'duration_unit' => 'required|string|in:days,months,years,once',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = Medicine::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->generic_name=$request->generic_name;
        
        $row->brand_name=$request->brand_name;
        
        $row->dose_frequency=$request->dose_frequency;
        
        $row->dose_duration=$request->dose_duration;
        
        $row->instruction=$request->instruction;
        
        $row->duration_unit=$request->duration_unit;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=Medicine::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}