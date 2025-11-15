<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Medicine;


class MedicineController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:medicine-view|medicine-create|medicine-update|medicine-delete', ['only' => ['index']]);
        $this->middleware('permission:medicine-create', ['only' => ['create','store']]);
        $this->middleware('permission:medicine-update', ['only' => ['edit','update']]);
        $this->middleware('permission:medicine-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Medicine';
        $info=new stdClass();
        $info->title = 'Medicines';
        $info->first_button_title = 'Add Medicine';
        $info->first_button_route = 'admin.medicines.create';
        $info->route_index = 'admin.medicines.index';
        $info->description = 'These all are Medicines';


        $with_data=[];

        $data = Medicine::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.medicines.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Medicine Create';
        $info=new stdClass();
        $info->title = 'Medicines';
        $info->first_button_title = 'All Medicine';
        $info->first_button_route = 'admin.medicines.index';
        $info->form_route = 'admin.medicines.store';

        return view('admin.medicines.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'generic_name' => 'required|string',
                    
            'brand_name' => 'required|string',
                    
            'dose_frequency' => 'required|string',
                    
            'dose_duration' => 'required|string',
                    
            'instruction' => 'required|string',
                    
            'duration_unit' => 'required|string|in:days,months,years,once',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Medicine;
        
        $row->generic_name = $request->generic_name;
        
        $row->brand_name = $request->brand_name;
        
        $row->dose_frequency = $request->dose_frequency;
        
        $row->dose_duration = $request->dose_duration;
        
        $row->instruction = $request->instruction;
        
        $row->duration_unit = $request->duration_unit;
        
        $row->save();
        
        return redirect()->route('admin.medicines.index')
        ->with('success','Medicine created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Medicine Details';
        $info = new stdClass();
        $info->title = 'Medicines Details';
        $info->first_button_title = 'Edit Medicine';
        $info->first_button_route = 'admin.medicines.edit';
        $info->second_button_title = 'All Medicine';
        $info->second_button_route = 'admin.medicines.index';
        $info->description = '';


        $data = Medicine::findOrFail($id);


        return view('admin.medicines.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Medicine Edit';
        $info=new stdClass();
        $info->title = 'Medicines';
        $info->first_button_title = 'Add Medicine';
        $info->first_button_route = 'admin.medicines.create';
        $info->second_button_title = 'All Medicine';
        $info->second_button_route = 'admin.medicines.index';
        $info->form_route = 'admin.medicines.update';
        $info->route_destroy = 'admin.medicines.destroy';

        $data=Medicine::where('id',$id)->first();

        return view('admin.medicines.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'generic_name' => 'required|string',
                    
            'brand_name' => 'required|string',
                    
            'dose_frequency' => 'required|string',
                    
            'dose_duration' => 'required|string',
                    
            'instruction' => 'required|string',
                    
            'duration_unit' => 'required|string|in:days,months,years,once',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Medicine::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->generic_name=$request->generic_name;
        
        $row->brand_name=$request->brand_name;
        
        $row->dose_frequency=$request->dose_frequency;
        
        $row->dose_duration=$request->dose_duration;
        
        $row->instruction=$request->instruction;
        
        $row->duration_unit=$request->duration_unit;
        
        $row->save();
        
        return redirect()->route('admin.medicines.show',$id)
        ->with('success','Medicine updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Medicine::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.medicines.index')
        ->with('success','Medicine deleted successfully!');
    }
}