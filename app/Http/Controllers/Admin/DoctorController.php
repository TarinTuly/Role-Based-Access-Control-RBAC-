<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Doctor;


class DoctorController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:doctor-view|doctor-create|doctor-update|doctor-delete', ['only' => ['index']]);
        $this->middleware('permission:doctor-create', ['only' => ['create','store']]);
        $this->middleware('permission:doctor-update', ['only' => ['edit','update']]);
        $this->middleware('permission:doctor-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Doctor';
        $info=new stdClass();
        $info->title = 'Doctors';
        $info->first_button_title = 'Add Doctor';
        $info->first_button_route = 'admin.doctors.create';
        $info->route_index = 'admin.doctors.index';
        $info->description = 'These all are Doctors';


        $with_data=[];

        $data = Doctor::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.doctors.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Doctor Create';
        $info=new stdClass();
        $info->title = 'Doctors';
        $info->first_button_title = 'All Doctor';
        $info->first_button_route = 'admin.doctors.index';
        $info->form_route = 'admin.doctors.store';

        return view('admin.doctors.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'title' => 'required|string',
                    
            'degree' => 'required|string',
                    
            'institute' => 'required|string',
                    
            'medical_field' => 'required|string',
                    
            'chamber_address' => 'required|string',
                    
            'experience_year' => 'required|integer',
                    
            'consultation_fee' => 'required|integer',
                    
            'followup_fee' => 'required|integer',
                    
            'is_24_7' => 'required|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'user_id' => 'required|integer',
                    
            'about' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Doctor;
        
        $row->title = $request->title;
        
        $row->degree = $request->degree;
        
        $row->institute = $request->institute;
        
        $row->medical_field = $request->medical_field;
        
        $row->chamber_address = $request->chamber_address;
        
        $row->experience_year = $request->experience_year;
        
        $row->consultation_fee = $request->consultation_fee;
        
        $row->followup_fee = $request->followup_fee;
        
        $row->about = $request->about;
        
        $row->gender = $request->gender;
        
        $row->user_id = $request->user_id;
        
            $row->is_24_7=$request->is_24_7? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.doctors.index')
        ->with('success','Doctor created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Doctor Details';
        $info = new stdClass();
        $info->title = 'Doctors Details';
        $info->first_button_title = 'Edit Doctor';
        $info->first_button_route = 'admin.doctors.edit';
        $info->second_button_title = 'All Doctor';
        $info->second_button_route = 'admin.doctors.index';
        $info->description = '';


        $data = Doctor::findOrFail($id);


        return view('admin.doctors.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Doctor Edit';
        $info=new stdClass();
        $info->title = 'Doctors';
        $info->first_button_title = 'Add Doctor';
        $info->first_button_route = 'admin.doctors.create';
        $info->second_button_title = 'All Doctor';
        $info->second_button_route = 'admin.doctors.index';
        $info->form_route = 'admin.doctors.update';
        $info->route_destroy = 'admin.doctors.destroy';

        $data=Doctor::where('id',$id)->first();

        return view('admin.doctors.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'title' => 'required|string',
                    
            'degree' => 'required|string',
                    
            'institute' => 'required|string',
                    
            'medical_field' => 'required|string',
                    
            'chamber_address' => 'required|string',
                    
            'experience_year' => 'required|integer',
                    
            'consultation_fee' => 'required|integer',
                    
            'followup_fee' => 'required|integer',
                    
            'is_24_7' => 'required|boolean',
                    
            'gender' => 'nullable|string|in:male,female',
                    
            'user_id' => 'required|integer',
                    
            'about' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Doctor::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->title=$request->title;
        
        $row->degree=$request->degree;
        
        $row->institute=$request->institute;
        
        $row->medical_field=$request->medical_field;
        
        $row->chamber_address=$request->chamber_address;
        
        $row->experience_year=$request->experience_year;
        
        $row->consultation_fee=$request->consultation_fee;
        
        $row->followup_fee=$request->followup_fee;
        
        $row->about=$request->about;
        
        $row->gender=$request->gender;
        
        $row->user_id=$request->user_id;
        
            $row->is_24_7=$request->is_24_7? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.doctors.show',$id)
        ->with('success','Doctor updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Doctor::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.doctors.index')
        ->with('success','Doctor deleted successfully!');
    }
}