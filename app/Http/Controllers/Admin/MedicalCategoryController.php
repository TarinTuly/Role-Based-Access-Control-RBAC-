<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\MedicalCategory;


class MedicalCategoryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:medical-category-view|medical-category-create|medical-category-update|medical-category-delete', ['only' => ['index']]);
        $this->middleware('permission:medical-category-create', ['only' => ['create','store']]);
        $this->middleware('permission:medical-category-update', ['only' => ['edit','update']]);
        $this->middleware('permission:medical-category-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Medical Category';
        $info=new stdClass();
        $info->title = 'Medical Categories';
        $info->first_button_title = 'Add Medical Category';
        $info->first_button_route = 'admin.medical-categories.create';
        $info->route_index = 'admin.medical-categories.index';
        $info->description = 'These all are Medical Categories';


        $with_data=[];

        $data = MedicalCategory::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.medical-categories.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Medical Category Create';
        $info=new stdClass();
        $info->title = 'Medical Categories';
        $info->first_button_title = 'All Medical Category';
        $info->first_button_route = 'admin.medical-categories.index';
        $info->form_route = 'admin.medical-categories.store';

        return view('admin.medical-categories.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'category' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new MedicalCategory;
        
        $row->category = $request->category;
        
        $row->save();
        
        return redirect()->route('admin.medical-categories.index')
        ->with('success','Medical Category created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Medical Category Details';
        $info = new stdClass();
        $info->title = 'Medical Categories Details';
        $info->first_button_title = 'Edit Medical Category';
        $info->first_button_route = 'admin.medical-categories.edit';
        $info->second_button_title = 'All Medical Category';
        $info->second_button_route = 'admin.medical-categories.index';
        $info->description = '';


        $data = MedicalCategory::findOrFail($id);


        return view('admin.medical-categories.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Medical Category Edit';
        $info=new stdClass();
        $info->title = 'Medical Categories';
        $info->first_button_title = 'Add Medical Category';
        $info->first_button_route = 'admin.medical-categories.create';
        $info->second_button_title = 'All Medical Category';
        $info->second_button_route = 'admin.medical-categories.index';
        $info->form_route = 'admin.medical-categories.update';
        $info->route_destroy = 'admin.medical-categories.destroy';

        $data=MedicalCategory::where('id',$id)->first();

        return view('admin.medical-categories.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'category' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = MedicalCategory::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->category=$request->category;
        
        $row->save();
        
        return redirect()->route('admin.medical-categories.show',$id)
        ->with('success','Medical Category updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=MedicalCategory::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.medical-categories.index')
        ->with('success','Medical Category deleted successfully!');
    }
}