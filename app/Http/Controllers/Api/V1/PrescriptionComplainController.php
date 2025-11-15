<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\PrescriptionComplain;
use App\Http\Resources\PrescriptionComplainCollection;
use App\Http\Resources\PrescriptionComplainDetailCollection;

class PrescriptionComplainController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = PrescriptionComplain::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','complain'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        if($request->prescription_advice!='')
        {
            $data=$data->whereHas('prescription', function ($query) use ($request) {
                $query->where('advice', $request->prescription_advice);
            });
        }
                
        if($request->complain_description!='')
        {
            $data=$data->whereHas('complain', function ($query) use ($request) {
                $query->where('description', $request->complain_description);
            });
        }
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new PrescriptionComplainCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'complain' => 'required|string',
                    
            'prescription_id' => 'required|integer',
                    
            'complain_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new PrescriptionComplain;
        
        $row->complain = $request->complain;
        
        $row->prescription_id = $request->prescription_id;
        
        $row->complain_id = $request->complain_id;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = PrescriptionComplain::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new PrescriptionComplainDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'complain' => 'required|string',
                    
            'prescription_id' => 'required|integer',
                    
            'complain_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = PrescriptionComplain::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->complain=$request->complain;
        
        $row->prescription_id=$request->prescription_id;
        
        $row->complain_id=$request->complain_id;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=PrescriptionComplain::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}