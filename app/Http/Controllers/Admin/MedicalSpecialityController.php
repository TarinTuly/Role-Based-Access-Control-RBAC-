<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\MedicalSpeciality;


class MedicalSpecialityController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:medical-speciality-view|medical-speciality-create|medical-speciality-update|medical-speciality-delete', ['only' => ['index']]);
        $this->middleware('permission:medical-speciality-create', ['only' => ['create','store']]);
        $this->middleware('permission:medical-speciality-update', ['only' => ['edit','update']]);
        $this->middleware('permission:medical-speciality-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Medical Speciality';
        $info=new stdClass();
        $info->title = 'Medical Specialities';
        $info->first_button_title = 'Add Medical Speciality';
        $info->first_button_route = 'admin.medical-specialities.create';
        $info->route_index = 'admin.medical-specialities.index';
        $info->description = 'These all are Medical Specialities';


        $with_data=[];

        $data = MedicalSpeciality::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.medical-specialities.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Medical Speciality Create';
        $info=new stdClass();
        $info->title = 'Medical Specialities';
        $info->first_button_title = 'All Medical Speciality';
        $info->first_button_route = 'admin.medical-specialities.index';
        $info->form_route = 'admin.medical-specialities.store';

        return view('admin.medical-specialities.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'speciality' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new MedicalSpeciality;
        
        $row->speciality = $request->speciality;
        
        $row->save();
        
        return redirect()->route('admin.medical-specialities.index')
        ->with('success','Medical Speciality created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Medical Speciality Details';
        $info = new stdClass();
        $info->title = 'Medical Specialities Details';
        $info->first_button_title = 'Edit Medical Speciality';
        $info->first_button_route = 'admin.medical-specialities.edit';
        $info->second_button_title = 'All Medical Speciality';
        $info->second_button_route = 'admin.medical-specialities.index';
        $info->description = '';


        $data = MedicalSpeciality::findOrFail($id);


        return view('admin.medical-specialities.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Medical Speciality Edit';
        $info=new stdClass();
        $info->title = 'Medical Specialities';
        $info->first_button_title = 'Add Medical Speciality';
        $info->first_button_route = 'admin.medical-specialities.create';
        $info->second_button_title = 'All Medical Speciality';
        $info->second_button_route = 'admin.medical-specialities.index';
        $info->form_route = 'admin.medical-specialities.update';
        $info->route_destroy = 'admin.medical-specialities.destroy';

        $data=MedicalSpeciality::where('id',$id)->first();

        return view('admin.medical-specialities.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'speciality' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = MedicalSpeciality::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->speciality=$request->speciality;
        
        $row->save();
        
        return redirect()->route('admin.medical-specialities.show',$id)
        ->with('success','Medical Speciality updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=MedicalSpeciality::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.medical-specialities.index')
        ->with('success','Medical Speciality deleted successfully!');
    }
}