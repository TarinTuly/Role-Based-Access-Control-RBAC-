<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\DoctorMedicalCertificate;


class DoctorMedicalCertificateController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:doctor-medical-certificate-view|doctor-medical-certificate-create|doctor-medical-certificate-update|doctor-medical-certificate-delete', ['only' => ['index']]);
        $this->middleware('permission:doctor-medical-certificate-create', ['only' => ['create','store']]);
        $this->middleware('permission:doctor-medical-certificate-update', ['only' => ['edit','update']]);
        $this->middleware('permission:doctor-medical-certificate-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Doctor Medical Certificate';
        $info=new stdClass();
        $info->title = 'Doctor Medical Certificates';
        $info->first_button_title = 'Add Doctor Medical Certificate';
        $info->first_button_route = 'admin.doctor-medical-certificates.create';
        $info->route_index = 'admin.doctor-medical-certificates.index';
        $info->description = 'These all are Doctor Medical Certificates';


        $with_data=[];

        $data = DoctorMedicalCertificate::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.doctor-medical-certificates.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Doctor Medical Certificate Create';
        $info=new stdClass();
        $info->title = 'Doctor Medical Certificates';
        $info->first_button_title = 'All Doctor Medical Certificate';
        $info->first_button_route = 'admin.doctor-medical-certificates.index';
        $info->form_route = 'admin.doctor-medical-certificates.store';

        return view('admin.doctor-medical-certificates.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'medical_certificate_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new DoctorMedicalCertificate;
        
        $row->doctor_id = $request->doctor_id;
        
        $row->medical_certificate_id = $request->medical_certificate_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-medical-certificates.index')
        ->with('success','Doctor Medical Certificate created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Doctor Medical Certificate Details';
        $info = new stdClass();
        $info->title = 'Doctor Medical Certificates Details';
        $info->first_button_title = 'Edit Doctor Medical Certificate';
        $info->first_button_route = 'admin.doctor-medical-certificates.edit';
        $info->second_button_title = 'All Doctor Medical Certificate';
        $info->second_button_route = 'admin.doctor-medical-certificates.index';
        $info->description = '';


        $data = DoctorMedicalCertificate::findOrFail($id);


        return view('admin.doctor-medical-certificates.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Doctor Medical Certificate Edit';
        $info=new stdClass();
        $info->title = 'Doctor Medical Certificates';
        $info->first_button_title = 'Add Doctor Medical Certificate';
        $info->first_button_route = 'admin.doctor-medical-certificates.create';
        $info->second_button_title = 'All Doctor Medical Certificate';
        $info->second_button_route = 'admin.doctor-medical-certificates.index';
        $info->form_route = 'admin.doctor-medical-certificates.update';
        $info->route_destroy = 'admin.doctor-medical-certificates.destroy';

        $data=DoctorMedicalCertificate::where('id',$id)->first();

        return view('admin.doctor-medical-certificates.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'medical_certificate_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = DoctorMedicalCertificate::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
        $row->medical_certificate_id=$request->medical_certificate_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-medical-certificates.show',$id)
        ->with('success','Doctor Medical Certificate updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=DoctorMedicalCertificate::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.doctor-medical-certificates.index')
        ->with('success','Doctor Medical Certificate deleted successfully!');
    }
}