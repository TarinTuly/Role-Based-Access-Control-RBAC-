<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Notification;


class NotificationController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:notification-view|notification-create|notification-update|notification-delete', ['only' => ['index']]);
        $this->middleware('permission:notification-create', ['only' => ['create','store']]);
        $this->middleware('permission:notification-update', ['only' => ['edit','update']]);
        $this->middleware('permission:notification-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Notification';
        $info=new stdClass();
        $info->title = 'Notifications';
        $info->first_button_title = 'Add Notification';
        $info->first_button_route = 'admin.notifications.create';
        $info->route_index = 'admin.notifications.index';
        $info->description = 'These all are Notifications';


        $with_data=[];

        $data = Notification::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.notifications.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Notification Create';
        $info=new stdClass();
        $info->title = 'Notifications';
        $info->first_button_title = 'All Notification';
        $info->first_button_route = 'admin.notifications.index';
        $info->form_route = 'admin.notifications.store';

        return view('admin.notifications.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'title' => 'required|string',
                    
            'body' => 'required|string',
                    
            'type' => 'required|string|in:appointment_request,video_call,prescription',
                    
            'user_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Notification;
        
        $row->title = $request->title;
        
        $row->body = $request->body;
        
        $row->type = $request->type;
        
        $row->user_id = $request->user_id;
        
        $row->save();
        
        return redirect()->route('admin.notifications.index')
        ->with('success','Notification created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Notification Details';
        $info = new stdClass();
        $info->title = 'Notifications Details';
        $info->first_button_title = 'Edit Notification';
        $info->first_button_route = 'admin.notifications.edit';
        $info->second_button_title = 'All Notification';
        $info->second_button_route = 'admin.notifications.index';
        $info->description = '';


        $data = Notification::findOrFail($id);


        return view('admin.notifications.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Notification Edit';
        $info=new stdClass();
        $info->title = 'Notifications';
        $info->first_button_title = 'Add Notification';
        $info->first_button_route = 'admin.notifications.create';
        $info->second_button_title = 'All Notification';
        $info->second_button_route = 'admin.notifications.index';
        $info->form_route = 'admin.notifications.update';
        $info->route_destroy = 'admin.notifications.destroy';

        $data=Notification::where('id',$id)->first();

        return view('admin.notifications.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'title' => 'required|string',
                    
            'body' => 'required|string',
                    
            'type' => 'required|string|in:appointment_request,video_call,prescription',
                    
            'user_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Notification::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->title=$request->title;
        
        $row->body=$request->body;
        
        $row->type=$request->type;
        
        $row->user_id=$request->user_id;
        
        $row->save();
        
        return redirect()->route('admin.notifications.show',$id)
        ->with('success','Notification updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Notification::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.notifications.index')
        ->with('success','Notification deleted successfully!');
    }
}