<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\GovtDetail;


class GovtDetailController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:govt-detail-view|govt-detail-create|govt-detail-update|govt-detail-delete', ['only' => ['index']]);
        $this->middleware('permission:govt-detail-create', ['only' => ['create','store']]);
        $this->middleware('permission:govt-detail-update', ['only' => ['edit','update']]);
        $this->middleware('permission:govt-detail-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Govt Detail';
        $info=new stdClass();
        $info->title = 'Govt Details';
        $info->first_button_title = 'Add Govt Detail';
        $info->first_button_route = 'admin.govt-details.create';
        $info->route_index = 'admin.govt-details.index';
        $info->description = 'These all are Govt Details';


        $with_data=[];

        $data = GovtDetail::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.govt-details.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Govt Detail Create';
        $info=new stdClass();
        $info->title = 'Govt Details';
        $info->first_button_title = 'All Govt Detail';
        $info->first_button_route = 'admin.govt-details.index';
        $info->form_route = 'admin.govt-details.store';

        return view('admin.govt-details.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'number' => 'required|string',
                    
            'name' => 'required|string',
                    
            'key' => 'required|string',
                    
            'url' => 'required|string',
                    
            'duration_unit' => 'required|string|in:front,back',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new GovtDetail;
        
        $row->number = $request->number;
        
        $row->name = $request->name;
        
        $row->key = $request->key;
        
        $row->url = $request->url;
        
        $row->duration_unit = $request->duration_unit;
        
        $row->save();
        
        return redirect()->route('admin.govt-details.index')
        ->with('success','Govt Detail created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Govt Detail Details';
        $info = new stdClass();
        $info->title = 'Govt Details Details';
        $info->first_button_title = 'Edit Govt Detail';
        $info->first_button_route = 'admin.govt-details.edit';
        $info->second_button_title = 'All Govt Detail';
        $info->second_button_route = 'admin.govt-details.index';
        $info->description = '';


        $data = GovtDetail::findOrFail($id);


        return view('admin.govt-details.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Govt Detail Edit';
        $info=new stdClass();
        $info->title = 'Govt Details';
        $info->first_button_title = 'Add Govt Detail';
        $info->first_button_route = 'admin.govt-details.create';
        $info->second_button_title = 'All Govt Detail';
        $info->second_button_route = 'admin.govt-details.index';
        $info->form_route = 'admin.govt-details.update';
        $info->route_destroy = 'admin.govt-details.destroy';

        $data=GovtDetail::where('id',$id)->first();

        return view('admin.govt-details.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'number' => 'required|string',
                    
            'name' => 'required|string',
                    
            'key' => 'required|string',
                    
            'url' => 'required|string',
                    
            'duration_unit' => 'required|string|in:front,back',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = GovtDetail::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->number=$request->number;
        
        $row->name=$request->name;
        
        $row->key=$request->key;
        
        $row->url=$request->url;
        
        $row->duration_unit=$request->duration_unit;
        
        $row->save();
        
        return redirect()->route('admin.govt-details.show',$id)
        ->with('success','Govt Detail updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=GovtDetail::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.govt-details.index')
        ->with('success','Govt Detail deleted successfully!');
    }
}