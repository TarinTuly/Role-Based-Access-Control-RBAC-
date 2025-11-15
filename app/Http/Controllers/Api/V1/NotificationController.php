<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Notification;
use App\Http\Resources\NotificationCollection;
use App\Http\Resources\NotificationDetailCollection;

class NotificationController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = Notification::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id','title','body','type'];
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
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new NotificationCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'title' => 'required|string',
                    
            'body' => 'required|string',
                    
            'type' => 'required|string|in:appointment_request,video_call,prescription',
                    
            'user_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new Notification;
        
        $row->title = $request->title;
        
        $row->body = $request->body;
        
        $row->type = $request->type;
        
        $row->user_id = $request->user_id;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = Notification::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new NotificationDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'title' => 'required|string',
                    
            'body' => 'required|string',
                    
            'type' => 'required|string|in:appointment_request,video_call,prescription',
                    
            'user_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = Notification::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->title=$request->title;
        
        $row->body=$request->body;
        
        $row->type=$request->type;
        
        $row->user_id=$request->user_id;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=Notification::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}