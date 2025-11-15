<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\DoctorMedicalSpeciality;


class DoctorMedicalSpecialityController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:doctor-medical-speciality-view|doctor-medical-speciality-create|doctor-medical-speciality-update|doctor-medical-speciality-delete', ['only' => ['index']]);
        $this->middleware('permission:doctor-medical-speciality-create', ['only' => ['create','store']]);
        $this->middleware('permission:doctor-medical-speciality-update', ['only' => ['edit','update']]);
        $this->middleware('permission:doctor-medical-speciality-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Doctor Medical Speciality';
        $info=new stdClass();
        $info->title = 'Doctor Medical Specialities';
        $info->first_button_title = 'Add Doctor Medical Speciality';
        $info->first_button_route = 'admin.doctor-medical-specialities.create';
        $info->route_index = 'admin.doctor-medical-specialities.index';
        $info->description = 'These all are Doctor Medical Specialities';


        $with_data=[];

        $data = DoctorMedicalSpeciality::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.doctor-medical-specialities.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Doctor Medical Speciality Create';
        $info=new stdClass();
        $info->title = 'Doctor Medical Specialities';
        $info->first_button_title = 'All Doctor Medical Speciality';
        $info->first_button_route = 'admin.doctor-medical-specialities.index';
        $info->form_route = 'admin.doctor-medical-specialities.store';

        return view('admin.doctor-medical-specialities.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'medical_speciality_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new DoctorMedicalSpeciality;
        
        $row->doctor_id = $request->doctor_id;
        
        $row->medical_speciality_id = $request->medical_speciality_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-medical-specialities.index')
        ->with('success','Doctor Medical Speciality created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Doctor Medical Speciality Details';
        $info = new stdClass();
        $info->title = 'Doctor Medical Specialities Details';
        $info->first_button_title = 'Edit Doctor Medical Speciality';
        $info->first_button_route = 'admin.doctor-medical-specialities.edit';
        $info->second_button_title = 'All Doctor Medical Speciality';
        $info->second_button_route = 'admin.doctor-medical-specialities.index';
        $info->description = '';


        $data = DoctorMedicalSpeciality::findOrFail($id);


        return view('admin.doctor-medical-specialities.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Doctor Medical Speciality Edit';
        $info=new stdClass();
        $info->title = 'Doctor Medical Specialities';
        $info->first_button_title = 'Add Doctor Medical Speciality';
        $info->first_button_route = 'admin.doctor-medical-specialities.create';
        $info->second_button_title = 'All Doctor Medical Speciality';
        $info->second_button_route = 'admin.doctor-medical-specialities.index';
        $info->form_route = 'admin.doctor-medical-specialities.update';
        $info->route_destroy = 'admin.doctor-medical-specialities.destroy';

        $data=DoctorMedicalSpeciality::where('id',$id)->first();

        return view('admin.doctor-medical-specialities.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'medical_speciality_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = DoctorMedicalSpeciality::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
        $row->medical_speciality_id=$request->medical_speciality_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-medical-specialities.show',$id)
        ->with('success','Doctor Medical Speciality updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=DoctorMedicalSpeciality::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.doctor-medical-specialities.index')
        ->with('success','Doctor Medical Speciality deleted successfully!');
    }
}