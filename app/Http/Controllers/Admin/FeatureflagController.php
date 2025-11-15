<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Featureflag;


class FeatureflagController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:featureflag-view|featureflag-create|featureflag-update|featureflag-delete', ['only' => ['index']]);
        $this->middleware('permission:featureflag-create', ['only' => ['create','store']]);
        $this->middleware('permission:featureflag-update', ['only' => ['edit','update']]);
        $this->middleware('permission:featureflag-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Featureflag';
        $info=new stdClass();
        $info->title = 'Featureflags';
        $info->first_button_title = 'Add Featureflag';
        $info->first_button_route = 'admin.featureflags.create';
        $info->route_index = 'admin.featureflags.index';
        $info->description = 'These all are Featureflags';


        $with_data=[];

        $data = Featureflag::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.featureflags.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Featureflag Create';
        $info=new stdClass();
        $info->title = 'Featureflags';
        $info->first_button_title = 'All Featureflag';
        $info->first_button_route = 'admin.featureflags.index';
        $info->form_route = 'admin.featureflags.store';

        return view('admin.featureflags.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'name' => 'required|string',
                    
            'description' => 'nullable|string',
                    
            'enabled' => 'required|boolean',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Featureflag;
        
        $row->name = $request->name;
        
        $row->description = $request->description;
        
            $row->enabled=$request->enabled? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.featureflags.index')
        ->with('success','Featureflag created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Featureflag Details';
        $info = new stdClass();
        $info->title = 'Featureflags Details';
        $info->first_button_title = 'Edit Featureflag';
        $info->first_button_route = 'admin.featureflags.edit';
        $info->second_button_title = 'All Featureflag';
        $info->second_button_route = 'admin.featureflags.index';
        $info->description = '';


        $data = Featureflag::findOrFail($id);


        return view('admin.featureflags.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Featureflag Edit';
        $info=new stdClass();
        $info->title = 'Featureflags';
        $info->first_button_title = 'Add Featureflag';
        $info->first_button_route = 'admin.featureflags.create';
        $info->second_button_title = 'All Featureflag';
        $info->second_button_route = 'admin.featureflags.index';
        $info->form_route = 'admin.featureflags.update';
        $info->route_destroy = 'admin.featureflags.destroy';

        $data=Featureflag::where('id',$id)->first();

        return view('admin.featureflags.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'name' => 'required|string',
                    
            'description' => 'nullable|string',
                    
            'enabled' => 'required|boolean',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Featureflag::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->name=$request->name;
        
        $row->description=$request->description;
        
            $row->enabled=$request->enabled? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.featureflags.show',$id)
        ->with('success','Featureflag updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Featureflag::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.featureflags.index')
        ->with('success','Featureflag deleted successfully!');
    }
}