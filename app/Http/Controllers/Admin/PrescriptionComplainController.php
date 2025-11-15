<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\PrescriptionComplain;


class PrescriptionComplainController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:prescription-complain-view|prescription-complain-create|prescription-complain-update|prescription-complain-delete', ['only' => ['index']]);
        $this->middleware('permission:prescription-complain-create', ['only' => ['create','store']]);
        $this->middleware('permission:prescription-complain-update', ['only' => ['edit','update']]);
        $this->middleware('permission:prescription-complain-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Prescription Complain';
        $info=new stdClass();
        $info->title = 'Prescription Complains';
        $info->first_button_title = 'Add Prescription Complain';
        $info->first_button_route = 'admin.prescription-complains.create';
        $info->route_index = 'admin.prescription-complains.index';
        $info->description = 'These all are Prescription Complains';


        $with_data=[];

        $data = PrescriptionComplain::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.prescription-complains.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Prescription Complain Create';
        $info=new stdClass();
        $info->title = 'Prescription Complains';
        $info->first_button_title = 'All Prescription Complain';
        $info->first_button_route = 'admin.prescription-complains.index';
        $info->form_route = 'admin.prescription-complains.store';

        return view('admin.prescription-complains.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'complain' => 'required|string',
                    
            'prescription_id' => 'required|integer',
                    
            'complain_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new PrescriptionComplain;
        
        $row->complain = $request->complain;
        
        $row->prescription_id = $request->prescription_id;
        
        $row->complain_id = $request->complain_id;
        
        $row->save();
        
        return redirect()->route('admin.prescription-complains.index')
        ->with('success','Prescription Complain created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Prescription Complain Details';
        $info = new stdClass();
        $info->title = 'Prescription Complains Details';
        $info->first_button_title = 'Edit Prescription Complain';
        $info->first_button_route = 'admin.prescription-complains.edit';
        $info->second_button_title = 'All Prescription Complain';
        $info->second_button_route = 'admin.prescription-complains.index';
        $info->description = '';


        $data = PrescriptionComplain::findOrFail($id);


        return view('admin.prescription-complains.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Prescription Complain Edit';
        $info=new stdClass();
        $info->title = 'Prescription Complains';
        $info->first_button_title = 'Add Prescription Complain';
        $info->first_button_route = 'admin.prescription-complains.create';
        $info->second_button_title = 'All Prescription Complain';
        $info->second_button_route = 'admin.prescription-complains.index';
        $info->form_route = 'admin.prescription-complains.update';
        $info->route_destroy = 'admin.prescription-complains.destroy';

        $data=PrescriptionComplain::where('id',$id)->first();

        return view('admin.prescription-complains.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'complain' => 'required|string',
                    
            'prescription_id' => 'required|integer',
                    
            'complain_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = PrescriptionComplain::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->complain=$request->complain;
        
        $row->prescription_id=$request->prescription_id;
        
        $row->complain_id=$request->complain_id;
        
        $row->save();
        
        return redirect()->route('admin.prescription-complains.show',$id)
        ->with('success','Prescription Complain updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=PrescriptionComplain::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.prescription-complains.index')
        ->with('success','Prescription Complain deleted successfully!');
    }
}