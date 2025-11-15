<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Appoinment;


class AppoinmentController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:appoinment-view|appoinment-create|appoinment-update|appoinment-delete', ['only' => ['index']]);
        $this->middleware('permission:appoinment-create', ['only' => ['create','store']]);
        $this->middleware('permission:appoinment-update', ['only' => ['edit','update']]);
        $this->middleware('permission:appoinment-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Appoinment';
        $info=new stdClass();
        $info->title = 'Appoinments';
        $info->first_button_title = 'Add Appoinment';
        $info->first_button_route = 'admin.appoinments.create';
        $info->route_index = 'admin.appoinments.index';
        $info->description = 'These all are Appoinments';


        $with_data=[];

        $data = Appoinment::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.appoinments.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Appoinment Create';
        $info=new stdClass();
        $info->title = 'Appoinments';
        $info->first_button_title = 'All Appoinment';
        $info->first_button_route = 'admin.appoinments.index';
        $info->form_route = 'admin.appoinments.store';

        return view('admin.appoinments.create',compact('page_title','info'));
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
        $this->validate($request, $validation_rules);
        $row =new Appoinment;
        
        $row->doctor_id = $request->doctor_id;
        
        $row->patient_id = $request->patient_id;
        
        $row->slot_id = $request->slot_id;
        
        $row->status = $request->status;
        
            $row->is_prescription_written=$request->is_prescription_written? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.appoinments.index')
        ->with('success','Appoinment created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Appoinment Details';
        $info = new stdClass();
        $info->title = 'Appoinments Details';
        $info->first_button_title = 'Edit Appoinment';
        $info->first_button_route = 'admin.appoinments.edit';
        $info->second_button_title = 'All Appoinment';
        $info->second_button_route = 'admin.appoinments.index';
        $info->description = '';


        $data = Appoinment::findOrFail($id);


        return view('admin.appoinments.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Appoinment Edit';
        $info=new stdClass();
        $info->title = 'Appoinments';
        $info->first_button_title = 'Add Appoinment';
        $info->first_button_route = 'admin.appoinments.create';
        $info->second_button_title = 'All Appoinment';
        $info->second_button_route = 'admin.appoinments.index';
        $info->form_route = 'admin.appoinments.update';
        $info->route_destroy = 'admin.appoinments.destroy';

        $data=Appoinment::where('id',$id)->first();

        return view('admin.appoinments.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'patient_id' => 'required|integer',
                    
            'slot_id' => 'required|integer',
                    
            'status' => 'required|string|in:active,awaiting,accepted,canceled',
                    
            'is_prescription_written' => 'nullable|boolean',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Appoinment::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
        $row->patient_id=$request->patient_id;
        
        $row->slot_id=$request->slot_id;
        
        $row->status=$request->status;
        
            $row->is_prescription_written=$request->is_prescription_written? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.appoinments.show',$id)
        ->with('success','Appoinment updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Appoinment::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.appoinments.index')
        ->with('success','Appoinment deleted successfully!');
    }
}