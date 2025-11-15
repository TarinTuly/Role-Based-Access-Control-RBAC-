<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\MedicalCertificate;
use App\Http\Resources\MedicalCertificateCollection;
use App\Http\Resources\MedicalCertificateDetailCollection;

class MedicalCertificateController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = MedicalCertificate::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','number','name','key','url'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        $data =$data->orderBy('id', 'DESC')->get();

        return new MedicalCertificateCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'number' => 'required|string',
                    
            'name' => 'required|string',
                    
            'key' => 'required|string',
                    
            'url' => 'required|string',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new MedicalCertificate;
        
        $row->number = $request->number;
        
        $row->name = $request->name;
        
        $row->key = $request->key;
        
        $row->url = $request->url;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = MedicalCertificate::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new MedicalCertificateDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'number' => 'required|string',
                    
            'name' => 'required|string',
                    
            'key' => 'required|string',
                    
            'url' => 'required|string',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = MedicalCertificate::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->number=$request->number;
        
        $row->name=$request->name;
        
        $row->key=$request->key;
        
        $row->url=$request->url;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=MedicalCertificate::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}