<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\GovtDetail;
use App\Http\Resources\GovtDetailCollection;
use App\Http\Resources\GovtDetailDetailCollection;

class GovtDetailController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = GovtDetail::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','number','name','key','url','duration_unit'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        $data =$data->orderBy('id', 'DESC')->get();

        return new GovtDetailCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'number' => 'required|string',
                    
            'name' => 'required|string',
                    
            'key' => 'required|string',
                    
            'url' => 'required|string',
                    
            'duration_unit' => 'required|string|in:front,back',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new GovtDetail;
        
        $row->number = $request->number;
        
        $row->name = $request->name;
        
        $row->key = $request->key;
        
        $row->url = $request->url;
        
        $row->duration_unit = $request->duration_unit;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = GovtDetail::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new GovtDetailDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'number' => 'required|string',
                    
            'name' => 'required|string',
                    
            'key' => 'required|string',
                    
            'url' => 'required|string',
                    
            'duration_unit' => 'required|string|in:front,back',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = GovtDetail::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->number=$request->number;
        
        $row->name=$request->name;
        
        $row->key=$request->key;
        
        $row->url=$request->url;
        
        $row->duration_unit=$request->duration_unit;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=GovtDetail::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}