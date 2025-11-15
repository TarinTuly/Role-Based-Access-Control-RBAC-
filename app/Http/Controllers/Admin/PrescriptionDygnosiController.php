<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\PrescriptionDygnosi;


class PrescriptionDygnosiController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:prescription-dygnosi-view|prescription-dygnosi-create|prescription-dygnosi-update|prescription-dygnosi-delete', ['only' => ['index']]);
        $this->middleware('permission:prescription-dygnosi-create', ['only' => ['create','store']]);
        $this->middleware('permission:prescription-dygnosi-update', ['only' => ['edit','update']]);
        $this->middleware('permission:prescription-dygnosi-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Prescription Dygnosi';
        $info=new stdClass();
        $info->title = 'Prescription Dygnosis';
        $info->first_button_title = 'Add Prescription Dygnosi';
        $info->first_button_route = 'admin.prescription-dygnosis.create';
        $info->route_index = 'admin.prescription-dygnosis.index';
        $info->description = 'These all are Prescription Dygnosis';


        $with_data=[];

        $data = PrescriptionDygnosi::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.prescription-dygnosis.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Prescription Dygnosi Create';
        $info=new stdClass();
        $info->title = 'Prescription Dygnosis';
        $info->first_button_title = 'All Prescription Dygnosi';
        $info->first_button_route = 'admin.prescription-dygnosis.index';
        $info->form_route = 'admin.prescription-dygnosis.store';

        return view('admin.prescription-dygnosis.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'prescription_id' => 'required|integer',
                    
            'diagnosis_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new PrescriptionDygnosi;
        
        $row->prescription_id = $request->prescription_id;
        
        $row->diagnosis_id = $request->diagnosis_id;
        
        $row->save();
        
        return redirect()->route('admin.prescription-dygnosis.index')
        ->with('success','Prescription Dygnosi created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Prescription Dygnosi Details';
        $info = new stdClass();
        $info->title = 'Prescription Dygnosis Details';
        $info->first_button_title = 'Edit Prescription Dygnosi';
        $info->first_button_route = 'admin.prescription-dygnosis.edit';
        $info->second_button_title = 'All Prescription Dygnosi';
        $info->second_button_route = 'admin.prescription-dygnosis.index';
        $info->description = '';


        $data = PrescriptionDygnosi::findOrFail($id);


        return view('admin.prescription-dygnosis.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Prescription Dygnosi Edit';
        $info=new stdClass();
        $info->title = 'Prescription Dygnosis';
        $info->first_button_title = 'Add Prescription Dygnosi';
        $info->first_button_route = 'admin.prescription-dygnosis.create';
        $info->second_button_title = 'All Prescription Dygnosi';
        $info->second_button_route = 'admin.prescription-dygnosis.index';
        $info->form_route = 'admin.prescription-dygnosis.update';
        $info->route_destroy = 'admin.prescription-dygnosis.destroy';

        $data=PrescriptionDygnosi::where('id',$id)->first();

        return view('admin.prescription-dygnosis.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'prescription_id' => 'required|integer',
                    
            'diagnosis_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = PrescriptionDygnosi::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->prescription_id=$request->prescription_id;
        
        $row->diagnosis_id=$request->diagnosis_id;
        
        $row->save();
        
        return redirect()->route('admin.prescription-dygnosis.show',$id)
        ->with('success','Prescription Dygnosi updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=PrescriptionDygnosi::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.prescription-dygnosis.index')
        ->with('success','Prescription Dygnosi deleted successfully!');
    }
}