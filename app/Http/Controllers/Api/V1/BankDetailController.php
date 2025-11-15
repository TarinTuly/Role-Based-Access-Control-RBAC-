<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\BankDetail;
use App\Http\Resources\BankDetailCollection;
use App\Http\Resources\BankDetailDetailCollection;

class BankDetailController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = BankDetail::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','bank_name','mobile_account','account_holder_name','address','branch','swift_code','name','account_number'];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        $data =$data->orderBy('id', 'DESC')->get();

        return new BankDetailCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'bank_name' => 'required|string',
                    
            'mobile_account' => 'nullable|string',
                    
            'account_holder_name' => 'required|string',
                    
            'address' => 'nullable|string',
                    
            'branch' => 'nullable|string',
                    
            'swift_code' => 'nullable|string',
                    
            'name' => 'required|string',
                    
            'account_number' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new BankDetail;
        
        $row->bank_name = $request->bank_name;
        
        $row->mobile_account = $request->mobile_account;
        
        $row->account_holder_name = $request->account_holder_name;
        
        $row->address = $request->address;
        
        $row->branch = $request->branch;
        
        $row->swift_code = $request->swift_code;
        
        $row->name = $request->name;
        
        $row->account_number = $request->account_number;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = BankDetail::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new BankDetailDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'bank_name' => 'required|string',
                    
            'mobile_account' => 'nullable|string',
                    
            'account_holder_name' => 'required|string',
                    
            'address' => 'nullable|string',
                    
            'branch' => 'nullable|string',
                    
            'swift_code' => 'nullable|string',
                    
            'name' => 'required|string',
                    
            'account_number' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = BankDetail::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->bank_name=$request->bank_name;
        
        $row->mobile_account=$request->mobile_account;
        
        $row->account_holder_name=$request->account_holder_name;
        
        $row->address=$request->address;
        
        $row->branch=$request->branch;
        
        $row->swift_code=$request->swift_code;
        
        $row->name=$request->name;
        
        $row->account_number=$request->account_number;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=BankDetail::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}