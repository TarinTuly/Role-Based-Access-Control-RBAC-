<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Disease;


class DiseaseController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:disease-view|disease-create|disease-update|disease-delete', ['only' => ['index']]);
        $this->middleware('permission:disease-create', ['only' => ['create','store']]);
        $this->middleware('permission:disease-update', ['only' => ['edit','update']]);
        $this->middleware('permission:disease-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Disease';
        $info=new stdClass();
        $info->title = 'Diseases';
        $info->first_button_title = 'Add Disease';
        $info->first_button_route = 'admin.diseases.create';
        $info->route_index = 'admin.diseases.index';
        $info->description = 'These all are Diseases';


        $with_data=[];

        $data = Disease::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.diseases.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Disease Create';
        $info=new stdClass();
        $info->title = 'Diseases';
        $info->first_button_title = 'All Disease';
        $info->first_button_route = 'admin.diseases.index';
        $info->form_route = 'admin.diseases.store';

        return view('admin.diseases.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'disease' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Disease;
        
        $row->disease = $request->disease;
        
        $row->save();
        
        return redirect()->route('admin.diseases.index')
        ->with('success','Disease created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Disease Details';
        $info = new stdClass();
        $info->title = 'Diseases Details';
        $info->first_button_title = 'Edit Disease';
        $info->first_button_route = 'admin.diseases.edit';
        $info->second_button_title = 'All Disease';
        $info->second_button_route = 'admin.diseases.index';
        $info->description = '';


        $data = Disease::findOrFail($id);


        return view('admin.diseases.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Disease Edit';
        $info=new stdClass();
        $info->title = 'Diseases';
        $info->first_button_title = 'Add Disease';
        $info->first_button_route = 'admin.diseases.create';
        $info->second_button_title = 'All Disease';
        $info->second_button_route = 'admin.diseases.index';
        $info->form_route = 'admin.diseases.update';
        $info->route_destroy = 'admin.diseases.destroy';

        $data=Disease::where('id',$id)->first();

        return view('admin.diseases.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'disease' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Disease::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->disease=$request->disease;
        
        $row->save();
        
        return redirect()->route('admin.diseases.show',$id)
        ->with('success','Disease updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Disease::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.diseases.index')
        ->with('success','Disease deleted successfully!');
    }
}