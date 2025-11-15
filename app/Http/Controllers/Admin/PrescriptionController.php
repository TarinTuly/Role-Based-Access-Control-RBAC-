<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Prescription;


class PrescriptionController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:prescription-view|prescription-create|prescription-update|prescription-delete', ['only' => ['index']]);
        $this->middleware('permission:prescription-create', ['only' => ['create','store']]);
        $this->middleware('permission:prescription-update', ['only' => ['edit','update']]);
        $this->middleware('permission:prescription-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Prescription';
        $info=new stdClass();
        $info->title = 'Prescriptions';
        $info->first_button_title = 'Add Prescription';
        $info->first_button_route = 'admin.prescriptions.create';
        $info->route_index = 'admin.prescriptions.index';
        $info->description = 'These all are Prescriptions';


        $with_data=[];

        $data = Prescription::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.prescriptions.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Prescription Create';
        $info=new stdClass();
        $info->title = 'Prescriptions';
        $info->first_button_title = 'All Prescription';
        $info->first_button_route = 'admin.prescriptions.index';
        $info->form_route = 'admin.prescriptions.store';

        return view('admin.prescriptions.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'advice' => 'required|string',
                    
            'investigation' => 'nullable|string',
                    
            'need_follow_up_consultation' => 'required|boolean',
                    
            'appointment_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Prescription;
        
        $row->advice = $request->advice;
        
        $row->investigation = $request->investigation;
        
        $row->appointment_id = $request->appointment_id;
        
            $row->need_follow_up_consultation=$request->need_follow_up_consultation? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.prescriptions.index')
        ->with('success','Prescription created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Prescription Details';
        $info = new stdClass();
        $info->title = 'Prescriptions Details';
        $info->first_button_title = 'Edit Prescription';
        $info->first_button_route = 'admin.prescriptions.edit';
        $info->second_button_title = 'All Prescription';
        $info->second_button_route = 'admin.prescriptions.index';
        $info->description = '';


        $data = Prescription::findOrFail($id);


        return view('admin.prescriptions.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Prescription Edit';
        $info=new stdClass();
        $info->title = 'Prescriptions';
        $info->first_button_title = 'Add Prescription';
        $info->first_button_route = 'admin.prescriptions.create';
        $info->second_button_title = 'All Prescription';
        $info->second_button_route = 'admin.prescriptions.index';
        $info->form_route = 'admin.prescriptions.update';
        $info->route_destroy = 'admin.prescriptions.destroy';

        $data=Prescription::where('id',$id)->first();

        return view('admin.prescriptions.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'advice' => 'required|string',
                    
            'investigation' => 'nullable|string',
                    
            'need_follow_up_consultation' => 'required|boolean',
                    
            'appointment_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Prescription::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->advice=$request->advice;
        
        $row->investigation=$request->investigation;
        
        $row->appointment_id=$request->appointment_id;
        
            $row->need_follow_up_consultation=$request->need_follow_up_consultation? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.prescriptions.show',$id)
        ->with('success','Prescription updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Prescription::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.prescriptions.index')
        ->with('success','Prescription deleted successfully!');
    }
}