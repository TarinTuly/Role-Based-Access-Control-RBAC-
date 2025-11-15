<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Investigation;


class InvestigationController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:investigation-view|investigation-create|investigation-update|investigation-delete', ['only' => ['index']]);
        $this->middleware('permission:investigation-create', ['only' => ['create','store']]);
        $this->middleware('permission:investigation-update', ['only' => ['edit','update']]);
        $this->middleware('permission:investigation-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Investigation';
        $info=new stdClass();
        $info->title = 'Investigations';
        $info->first_button_title = 'Add Investigation';
        $info->first_button_route = 'admin.investigations.create';
        $info->route_index = 'admin.investigations.index';
        $info->description = 'These all are Investigations';


        $with_data=[];

        $data = Investigation::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.investigations.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Investigation Create';
        $info=new stdClass();
        $info->title = 'Investigations';
        $info->first_button_title = 'All Investigation';
        $info->first_button_route = 'admin.investigations.index';
        $info->form_route = 'admin.investigations.store';

        return view('admin.investigations.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'investigation' => 'required|string',
                    
            'prescription_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Investigation;
        
        $row->investigation = $request->investigation;
        
        $row->prescription_id = $request->prescription_id;
        
        $row->save();
        
        return redirect()->route('admin.investigations.index')
        ->with('success','Investigation created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Investigation Details';
        $info = new stdClass();
        $info->title = 'Investigations Details';
        $info->first_button_title = 'Edit Investigation';
        $info->first_button_route = 'admin.investigations.edit';
        $info->second_button_title = 'All Investigation';
        $info->second_button_route = 'admin.investigations.index';
        $info->description = '';


        $data = Investigation::findOrFail($id);


        return view('admin.investigations.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Investigation Edit';
        $info=new stdClass();
        $info->title = 'Investigations';
        $info->first_button_title = 'Add Investigation';
        $info->first_button_route = 'admin.investigations.create';
        $info->second_button_title = 'All Investigation';
        $info->second_button_route = 'admin.investigations.index';
        $info->form_route = 'admin.investigations.update';
        $info->route_destroy = 'admin.investigations.destroy';

        $data=Investigation::where('id',$id)->first();

        return view('admin.investigations.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'investigation' => 'required|string',
                    
            'prescription_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Investigation::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->investigation=$request->investigation;
        
        $row->prescription_id=$request->prescription_id;
        
        $row->save();
        
        return redirect()->route('admin.investigations.show',$id)
        ->with('success','Investigation updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Investigation::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.investigations.index')
        ->with('success','Investigation deleted successfully!');
    }
}