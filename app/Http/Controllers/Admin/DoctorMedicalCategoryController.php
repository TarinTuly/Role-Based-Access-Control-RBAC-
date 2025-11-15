<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\DoctorMedicalCategory;


class DoctorMedicalCategoryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:doctor-medical-category-view|doctor-medical-category-create|doctor-medical-category-update|doctor-medical-category-delete', ['only' => ['index']]);
        $this->middleware('permission:doctor-medical-category-create', ['only' => ['create','store']]);
        $this->middleware('permission:doctor-medical-category-update', ['only' => ['edit','update']]);
        $this->middleware('permission:doctor-medical-category-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Doctor Medical Category';
        $info=new stdClass();
        $info->title = 'Doctor Medical Categories';
        $info->first_button_title = 'Add Doctor Medical Category';
        $info->first_button_route = 'admin.doctor-medical-category.create';
        $info->route_index = 'admin.doctor-medical-category.index';
        $info->description = 'These all are Doctor Medical Categories';


        $with_data=[];

        $data = DoctorMedicalCategory::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.doctor-medical-category.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Doctor Medical Category Create';
        $info=new stdClass();
        $info->title = 'Doctor Medical Categories';
        $info->first_button_title = 'All Doctor Medical Category';
        $info->first_button_route = 'admin.doctor-medical-category.index';
        $info->form_route = 'admin.doctor-medical-category.store';

        return view('admin.doctor-medical-category.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'medical_category_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new DoctorMedicalCategory;
        
        $row->doctor_id = $request->doctor_id;
        
        $row->medical_category_id = $request->medical_category_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-medical-category.index')
        ->with('success','Doctor Medical Category created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Doctor Medical Category Details';
        $info = new stdClass();
        $info->title = 'Doctor Medical Categories Details';
        $info->first_button_title = 'Edit Doctor Medical Category';
        $info->first_button_route = 'admin.doctor-medical-category.edit';
        $info->second_button_title = 'All Doctor Medical Category';
        $info->second_button_route = 'admin.doctor-medical-category.index';
        $info->description = '';


        $data = DoctorMedicalCategory::findOrFail($id);


        return view('admin.doctor-medical-category.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Doctor Medical Category Edit';
        $info=new stdClass();
        $info->title = 'Doctor Medical Categories';
        $info->first_button_title = 'Add Doctor Medical Category';
        $info->first_button_route = 'admin.doctor-medical-category.create';
        $info->second_button_title = 'All Doctor Medical Category';
        $info->second_button_route = 'admin.doctor-medical-category.index';
        $info->form_route = 'admin.doctor-medical-category.update';
        $info->route_destroy = 'admin.doctor-medical-category.destroy';

        $data=DoctorMedicalCategory::where('id',$id)->first();

        return view('admin.doctor-medical-category.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'medical_category_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = DoctorMedicalCategory::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
        $row->medical_category_id=$request->medical_category_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-medical-category.show',$id)
        ->with('success','Doctor Medical Category updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=DoctorMedicalCategory::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.doctor-medical-category.index')
        ->with('success','Doctor Medical Category deleted successfully!');
    }
}