<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Advice;


class AdviceController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:advice-view|advice-create|advice-update|advice-delete', ['only' => ['index']]);
        $this->middleware('permission:advice-create', ['only' => ['create','store']]);
        $this->middleware('permission:advice-update', ['only' => ['edit','update']]);
        $this->middleware('permission:advice-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Advice';
        $info=new stdClass();
        $info->title = 'Advice';
        $info->first_button_title = 'Add Advice';
        $info->first_button_route = 'admin.advices.create';
        $info->route_index = 'admin.advices.index';
        $info->description = 'These all are Advice';


        $with_data=[];

        $data = Advice::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.advices.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Advice Create';
        $info=new stdClass();
        $info->title = 'Advice';
        $info->first_button_title = 'All Advice';
        $info->first_button_route = 'admin.advices.index';
        $info->form_route = 'admin.advices.store';

        return view('admin.advices.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'advice' => 'required|string',
                    
            'consultation' => 'required|boolean',
                    
            'prescription_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Advice;
        
        $row->advice = $request->advice;
        
        $row->prescription_id = $request->prescription_id;
        
            $row->consultation=$request->consultation? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.advices.index')
        ->with('success','Advice created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Advice Details';
        $info = new stdClass();
        $info->title = 'Advice Details';
        $info->first_button_title = 'Edit Advice';
        $info->first_button_route = 'admin.advices.edit';
        $info->second_button_title = 'All Advice';
        $info->second_button_route = 'admin.advices.index';
        $info->description = '';


        $data = Advice::findOrFail($id);


        return view('admin.advices.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Advice Edit';
        $info=new stdClass();
        $info->title = 'Advice';
        $info->first_button_title = 'Add Advice';
        $info->first_button_route = 'admin.advices.create';
        $info->second_button_title = 'All Advice';
        $info->second_button_route = 'admin.advices.index';
        $info->form_route = 'admin.advices.update';
        $info->route_destroy = 'admin.advices.destroy';

        $data=Advice::where('id',$id)->first();

        return view('admin.advices.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'advice' => 'required|string',
                    
            'consultation' => 'required|boolean',
                    
            'prescription_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Advice::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->advice=$request->advice;
        
        $row->prescription_id=$request->prescription_id;
        
            $row->consultation=$request->consultation? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.advices.show',$id)
        ->with('success','Advice updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Advice::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.advices.index')
        ->with('success','Advice deleted successfully!');
    }
}