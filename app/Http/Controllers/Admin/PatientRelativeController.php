<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\PatientRelative;


class PatientRelativeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:patient-relative-view|patient-relative-create|patient-relative-update|patient-relative-delete', ['only' => ['index']]);
        $this->middleware('permission:patient-relative-create', ['only' => ['create','store']]);
        $this->middleware('permission:patient-relative-update', ['only' => ['edit','update']]);
        $this->middleware('permission:patient-relative-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Patient Relative';
        $info=new stdClass();
        $info->title = 'Patient Relatives';
        $info->first_button_title = 'Add Patient Relative';
        $info->first_button_route = 'admin.patient-relatives.create';
        $info->route_index = 'admin.patient-relatives.index';
        $info->description = 'These all are Patient Relatives';


        $with_data=[];

        $data = PatientRelative::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.patient-relatives.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Patient Relative Create';
        $info=new stdClass();
        $info->title = 'Patient Relatives';
        $info->first_button_title = 'All Patient Relative';
        $info->first_button_route = 'admin.patient-relatives.index';
        $info->form_route = 'admin.patient-relatives.store';

        return view('admin.patient-relatives.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'full_name' => 'required|string',
                    
            'height' => 'nullable|string',
                    
            'bloodgroup' => 'nullable|string',
                    
            'weight' => 'required|integer',
                    
            'dob' => 'nullable|date',
                    
            'is_under_doctor_care' => 'nullable|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'patient_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new PatientRelative;
        
        $row->full_name = $request->full_name;
        
        $row->height = $request->height;
        
        $row->bloodgroup = $request->bloodgroup;
        
        $row->weight = $request->weight;
        
        $row->dob = $request->dob;
        
        $row->gender = $request->gender;
        
        $row->patient_id = $request->patient_id;
        
            $row->is_under_doctor_care=$request->is_under_doctor_care? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.patient-relatives.index')
        ->with('success','Patient Relative created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Patient Relative Details';
        $info = new stdClass();
        $info->title = 'Patient Relatives Details';
        $info->first_button_title = 'Edit Patient Relative';
        $info->first_button_route = 'admin.patient-relatives.edit';
        $info->second_button_title = 'All Patient Relative';
        $info->second_button_route = 'admin.patient-relatives.index';
        $info->description = '';


        $data = PatientRelative::findOrFail($id);


        return view('admin.patient-relatives.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Patient Relative Edit';
        $info=new stdClass();
        $info->title = 'Patient Relatives';
        $info->first_button_title = 'Add Patient Relative';
        $info->first_button_route = 'admin.patient-relatives.create';
        $info->second_button_title = 'All Patient Relative';
        $info->second_button_route = 'admin.patient-relatives.index';
        $info->form_route = 'admin.patient-relatives.update';
        $info->route_destroy = 'admin.patient-relatives.destroy';

        $data=PatientRelative::where('id',$id)->first();

        return view('admin.patient-relatives.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'full_name' => 'required|string',
                    
            'height' => 'nullable|string',
                    
            'bloodgroup' => 'nullable|string',
                    
            'weight' => 'required|integer',
                    
            'dob' => 'nullable|date',
                    
            'is_under_doctor_care' => 'nullable|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'patient_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = PatientRelative::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->full_name=$request->full_name;
        
        $row->height=$request->height;
        
        $row->bloodgroup=$request->bloodgroup;
        
        $row->weight=$request->weight;
        
        $row->dob=$request->dob;
        
        $row->gender=$request->gender;
        
        $row->patient_id=$request->patient_id;
        
            $row->is_under_doctor_care=$request->is_under_doctor_care? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.patient-relatives.show',$id)
        ->with('success','Patient Relative updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=PatientRelative::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.patient-relatives.index')
        ->with('success','Patient Relative deleted successfully!');
    }
}