<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\DoctorProfileDetail;


class DoctorProfileDetailController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:doctor-profile-detail-view|doctor-profile-detail-create|doctor-profile-detail-update|doctor-profile-detail-delete', ['only' => ['index']]);
        $this->middleware('permission:doctor-profile-detail-create', ['only' => ['create','store']]);
        $this->middleware('permission:doctor-profile-detail-update', ['only' => ['edit','update']]);
        $this->middleware('permission:doctor-profile-detail-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Doctor Profile Detail';
        $info=new stdClass();
        $info->title = 'Doctor Profile Details';
        $info->first_button_title = 'Add Doctor Profile Detail';
        $info->first_button_route = 'admin.doctor-profile-details.create';
        $info->route_index = 'admin.doctor-profile-details.index';
        $info->description = 'These all are Doctor Profile Details';


        $with_data=[];

        $data = DoctorProfileDetail::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.doctor-profile-details.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Doctor Profile Detail Create';
        $info=new stdClass();
        $info->title = 'Doctor Profile Details';
        $info->first_button_title = 'All Doctor Profile Detail';
        $info->first_button_route = 'admin.doctor-profile-details.index';
        $info->form_route = 'admin.doctor-profile-details.store';

        return view('admin.doctor-profile-details.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'is_personal_profile_created' => 'required|boolean',
                    
            'is_professional_profile_created' => 'required|boolean',
                    
            'is_availability_details_completed' => 'required|boolean',
                    
            'is_bank_details_completed' => 'required|boolean',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new DoctorProfileDetail;
        
        $row->doctor_id = $request->doctor_id;
        
            $row->is_personal_profile_created=$request->is_personal_profile_created? 1:0;
        
            $row->is_professional_profile_created=$request->is_professional_profile_created? 1:0;
        
            $row->is_availability_details_completed=$request->is_availability_details_completed? 1:0;
        
            $row->is_bank_details_completed=$request->is_bank_details_completed? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.doctor-profile-details.index')
        ->with('success','Doctor Profile Detail created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Doctor Profile Detail Details';
        $info = new stdClass();
        $info->title = 'Doctor Profile Details Details';
        $info->first_button_title = 'Edit Doctor Profile Detail';
        $info->first_button_route = 'admin.doctor-profile-details.edit';
        $info->second_button_title = 'All Doctor Profile Detail';
        $info->second_button_route = 'admin.doctor-profile-details.index';
        $info->description = '';


        $data = DoctorProfileDetail::findOrFail($id);


        return view('admin.doctor-profile-details.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Doctor Profile Detail Edit';
        $info=new stdClass();
        $info->title = 'Doctor Profile Details';
        $info->first_button_title = 'Add Doctor Profile Detail';
        $info->first_button_route = 'admin.doctor-profile-details.create';
        $info->second_button_title = 'All Doctor Profile Detail';
        $info->second_button_route = 'admin.doctor-profile-details.index';
        $info->form_route = 'admin.doctor-profile-details.update';
        $info->route_destroy = 'admin.doctor-profile-details.destroy';

        $data=DoctorProfileDetail::where('id',$id)->first();

        return view('admin.doctor-profile-details.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'is_personal_profile_created' => 'required|boolean',
                    
            'is_professional_profile_created' => 'required|boolean',
                    
            'is_availability_details_completed' => 'required|boolean',
                    
            'is_bank_details_completed' => 'required|boolean',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = DoctorProfileDetail::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
            $row->is_personal_profile_created=$request->is_personal_profile_created? 1:0;
        
            $row->is_professional_profile_created=$request->is_professional_profile_created? 1:0;
        
            $row->is_availability_details_completed=$request->is_availability_details_completed? 1:0;
        
            $row->is_bank_details_completed=$request->is_bank_details_completed? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.doctor-profile-details.show',$id)
        ->with('success','Doctor Profile Detail updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=DoctorProfileDetail::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.doctor-profile-details.index')
        ->with('success','Doctor Profile Detail deleted successfully!');
    }
}