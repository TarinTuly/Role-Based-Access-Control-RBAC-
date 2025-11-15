<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Patient;


class PatientController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:patient-view|patient-create|patient-update|patient-delete', ['only' => ['index']]);
        $this->middleware('permission:patient-create', ['only' => ['create','store']]);
        $this->middleware('permission:patient-update', ['only' => ['edit','update']]);
        $this->middleware('permission:patient-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Patient';
        $info=new stdClass();
        $info->title = 'Patients';
        $info->first_button_title = 'Add Patient';
        $info->first_button_route = 'admin.patients.create';
        $info->route_index = 'admin.patients.index';
        $info->description = 'These all are Patients';


        $with_data=[];

        $data = Patient::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.patients.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Patient Create';
        $info=new stdClass();
        $info->title = 'Patients';
        $info->first_button_title = 'All Patient';
        $info->first_button_route = 'admin.patients.index';
        $info->form_route = 'admin.patients.store';

        return view('admin.patients.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'bloodgroup' => 'required|string',
                    
            'height' => 'nullable|string',
                    
            'weight' => 'nullable|integer',
                    
            'is_under_doctor_care' => 'required|boolean',
                    
            'user_id' => 'required|integer',
                    
            'disease_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Patient;
        
        $row->bloodgroup = $request->bloodgroup;
        
        $row->height = $request->height;
        
        $row->weight = $request->weight;
        
        $row->user_id = $request->user_id;
        
        $row->disease_id = $request->disease_id;
        
            $row->is_under_doctor_care=$request->is_under_doctor_care? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.patients.index')
        ->with('success','Patient created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Patient Details';
        $info = new stdClass();
        $info->title = 'Patients Details';
        $info->first_button_title = 'Edit Patient';
        $info->first_button_route = 'admin.patients.edit';
        $info->second_button_title = 'All Patient';
        $info->second_button_route = 'admin.patients.index';
        $info->description = '';


        $data = Patient::findOrFail($id);


        return view('admin.patients.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Patient Edit';
        $info=new stdClass();
        $info->title = 'Patients';
        $info->first_button_title = 'Add Patient';
        $info->first_button_route = 'admin.patients.create';
        $info->second_button_title = 'All Patient';
        $info->second_button_route = 'admin.patients.index';
        $info->form_route = 'admin.patients.update';
        $info->route_destroy = 'admin.patients.destroy';

        $data=Patient::where('id',$id)->first();

        return view('admin.patients.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'bloodgroup' => 'required|string',
                    
            'height' => 'nullable|string',
                    
            'weight' => 'nullable|integer',
                    
            'is_under_doctor_care' => 'required|boolean',
                    
            'user_id' => 'required|integer',
                    
            'disease_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Patient::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->bloodgroup=$request->bloodgroup;
        
        $row->height=$request->height;
        
        $row->weight=$request->weight;
        
        $row->user_id=$request->user_id;
        
        $row->disease_id=$request->disease_id;
        
            $row->is_under_doctor_care=$request->is_under_doctor_care? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.patients.show',$id)
        ->with('success','Patient updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Patient::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.patients.index')
        ->with('success','Patient deleted successfully!');
    }
}