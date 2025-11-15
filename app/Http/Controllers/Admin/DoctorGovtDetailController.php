<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\DoctorGovtDetail;


class DoctorGovtDetailController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:doctor-govt-detail-view|doctor-govt-detail-create|doctor-govt-detail-update|doctor-govt-detail-delete', ['only' => ['index']]);
        $this->middleware('permission:doctor-govt-detail-create', ['only' => ['create','store']]);
        $this->middleware('permission:doctor-govt-detail-update', ['only' => ['edit','update']]);
        $this->middleware('permission:doctor-govt-detail-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Doctor Govt Detail';
        $info=new stdClass();
        $info->title = 'Doctor Govt Details';
        $info->first_button_title = 'Add Doctor Govt Detail';
        $info->first_button_route = 'admin.doctor-govt-details.create';
        $info->route_index = 'admin.doctor-govt-details.index';
        $info->description = 'These all are Doctor Govt Details';


        $with_data=[];

        $data = DoctorGovtDetail::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.doctor-govt-details.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Doctor Govt Detail Create';
        $info=new stdClass();
        $info->title = 'Doctor Govt Details';
        $info->first_button_title = 'All Doctor Govt Detail';
        $info->first_button_route = 'admin.doctor-govt-details.index';
        $info->form_route = 'admin.doctor-govt-details.store';

        return view('admin.doctor-govt-details.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'govt_details_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new DoctorGovtDetail;
        
        $row->doctor_id = $request->doctor_id;
        
        $row->govt_details_id = $request->govt_details_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-govt-details.index')
        ->with('success','Doctor Govt Detail created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Doctor Govt Detail Details';
        $info = new stdClass();
        $info->title = 'Doctor Govt Details Details';
        $info->first_button_title = 'Edit Doctor Govt Detail';
        $info->first_button_route = 'admin.doctor-govt-details.edit';
        $info->second_button_title = 'All Doctor Govt Detail';
        $info->second_button_route = 'admin.doctor-govt-details.index';
        $info->description = '';


        $data = DoctorGovtDetail::findOrFail($id);


        return view('admin.doctor-govt-details.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Doctor Govt Detail Edit';
        $info=new stdClass();
        $info->title = 'Doctor Govt Details';
        $info->first_button_title = 'Add Doctor Govt Detail';
        $info->first_button_route = 'admin.doctor-govt-details.create';
        $info->second_button_title = 'All Doctor Govt Detail';
        $info->second_button_route = 'admin.doctor-govt-details.index';
        $info->form_route = 'admin.doctor-govt-details.update';
        $info->route_destroy = 'admin.doctor-govt-details.destroy';

        $data=DoctorGovtDetail::where('id',$id)->first();

        return view('admin.doctor-govt-details.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'govt_details_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = DoctorGovtDetail::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
        $row->govt_details_id=$request->govt_details_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-govt-details.show',$id)
        ->with('success','Doctor Govt Detail updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=DoctorGovtDetail::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.doctor-govt-details.index')
        ->with('success','Doctor Govt Detail deleted successfully!');
    }
}