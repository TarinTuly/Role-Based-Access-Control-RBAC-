<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Advice;
use App\Http\Resources\AdviceCollection;
use App\Http\Resources\AdviceDetailCollection;

class AdviceController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = Advice::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','advice','consultation'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        if($request->prescription_id!='')
        {
            $data=$data->whereHas('prescription', function ($query) use ($request) {
                $query->where('id', $request->prescription_id);
            });
        }
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new AdviceCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'advice' => 'required|string',
                    
            'consultation' => 'required|boolean',
                    
            'prescription_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new Advice;
        
        $row->advice = $request->advice;
        
        $row->prescription_id = $request->prescription_id;
        
            $row->consultation=$request->consultation? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = Advice::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new AdviceDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'advice' => 'required|string',
                    
            'consultation' => 'required|boolean',
                    
            'prescription_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = Advice::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->advice=$request->advice;
        
        $row->prescription_id=$request->prescription_id;
        
            $row->consultation=$request->consultation? 1:0;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=Advice::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}