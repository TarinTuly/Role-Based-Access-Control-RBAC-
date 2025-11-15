<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Diagnosi;


class DiagnosiController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:diagnosi-view|diagnosi-create|diagnosi-update|diagnosi-delete', ['only' => ['index']]);
        $this->middleware('permission:diagnosi-create', ['only' => ['create','store']]);
        $this->middleware('permission:diagnosi-update', ['only' => ['edit','update']]);
        $this->middleware('permission:diagnosi-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Diagnosi';
        $info=new stdClass();
        $info->title = 'Diagnosis';
        $info->first_button_title = 'Add Diagnosi';
        $info->first_button_route = 'admin.diagnosis.create';
        $info->route_index = 'admin.diagnosis.index';
        $info->description = 'These all are Diagnosis';


        $with_data=[];

        $data = Diagnosi::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.diagnosis.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Diagnosi Create';
        $info=new stdClass();
        $info->title = 'Diagnosis';
        $info->first_button_title = 'All Diagnosi';
        $info->first_button_route = 'admin.diagnosis.index';
        $info->form_route = 'admin.diagnosis.store';

        return view('admin.diagnosis.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'name' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Diagnosi;
        
        $row->name = $request->name;
        
        $row->save();
        
        return redirect()->route('admin.diagnosis.index')
        ->with('success','Diagnosi created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Diagnosi Details';
        $info = new stdClass();
        $info->title = 'Diagnosis Details';
        $info->first_button_title = 'Edit Diagnosi';
        $info->first_button_route = 'admin.diagnosis.edit';
        $info->second_button_title = 'All Diagnosi';
        $info->second_button_route = 'admin.diagnosis.index';
        $info->description = '';


        $data = Diagnosi::findOrFail($id);


        return view('admin.diagnosis.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Diagnosi Edit';
        $info=new stdClass();
        $info->title = 'Diagnosis';
        $info->first_button_title = 'Add Diagnosi';
        $info->first_button_route = 'admin.diagnosis.create';
        $info->second_button_title = 'All Diagnosi';
        $info->second_button_route = 'admin.diagnosis.index';
        $info->form_route = 'admin.diagnosis.update';
        $info->route_destroy = 'admin.diagnosis.destroy';

        $data=Diagnosi::where('id',$id)->first();

        return view('admin.diagnosis.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'name' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Diagnosi::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->name=$request->name;
        
        $row->save();
        
        return redirect()->route('admin.diagnosis.show',$id)
        ->with('success','Diagnosi updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Diagnosi::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.diagnosis.index')
        ->with('success','Diagnosi deleted successfully!');
    }
}