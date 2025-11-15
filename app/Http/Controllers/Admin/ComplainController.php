<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Complain;


class ComplainController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:complain-view|complain-create|complain-update|complain-delete', ['only' => ['index']]);
        $this->middleware('permission:complain-create', ['only' => ['create','store']]);
        $this->middleware('permission:complain-update', ['only' => ['edit','update']]);
        $this->middleware('permission:complain-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Complain';
        $info=new stdClass();
        $info->title = 'Complains';
        $info->first_button_title = 'Add Complain';
        $info->first_button_route = 'admin.complains.create';
        $info->route_index = 'admin.complains.index';
        $info->description = 'These all are Complains';


        $with_data=[];

        $data = Complain::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.complains.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Complain Create';
        $info=new stdClass();
        $info->title = 'Complains';
        $info->first_button_title = 'All Complain';
        $info->first_button_route = 'admin.complains.index';
        $info->form_route = 'admin.complains.store';

        return view('admin.complains.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'description' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Complain;
        
        $row->description = $request->description;
        
        $row->save();
        
        return redirect()->route('admin.complains.index')
        ->with('success','Complain created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Complain Details';
        $info = new stdClass();
        $info->title = 'Complains Details';
        $info->first_button_title = 'Edit Complain';
        $info->first_button_route = 'admin.complains.edit';
        $info->second_button_title = 'All Complain';
        $info->second_button_route = 'admin.complains.index';
        $info->description = '';


        $data = Complain::findOrFail($id);


        return view('admin.complains.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Complain Edit';
        $info=new stdClass();
        $info->title = 'Complains';
        $info->first_button_title = 'Add Complain';
        $info->first_button_route = 'admin.complains.create';
        $info->second_button_title = 'All Complain';
        $info->second_button_route = 'admin.complains.index';
        $info->form_route = 'admin.complains.update';
        $info->route_destroy = 'admin.complains.destroy';

        $data=Complain::where('id',$id)->first();

        return view('admin.complains.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'description' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Complain::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->description=$request->description;
        
        $row->save();
        
        return redirect()->route('admin.complains.show',$id)
        ->with('success','Complain updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Complain::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.complains.index')
        ->with('success','Complain deleted successfully!');
    }
}