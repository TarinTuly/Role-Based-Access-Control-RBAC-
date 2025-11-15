<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\PrescriptionMedicine;


class PrescriptionMedicineController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:prescription-medicine-view|prescription-medicine-create|prescription-medicine-update|prescription-medicine-delete', ['only' => ['index']]);
        $this->middleware('permission:prescription-medicine-create', ['only' => ['create','store']]);
        $this->middleware('permission:prescription-medicine-update', ['only' => ['edit','update']]);
        $this->middleware('permission:prescription-medicine-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Prescription Medicine';
        $info=new stdClass();
        $info->title = 'Prescription Medicines';
        $info->first_button_title = 'Add Prescription Medicine';
        $info->first_button_route = 'admin.prescription-medicines.create';
        $info->route_index = 'admin.prescription-medicines.index';
        $info->description = 'These all are Prescription Medicines';


        $with_data=[];

        $data = PrescriptionMedicine::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.prescription-medicines.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Prescription Medicine Create';
        $info=new stdClass();
        $info->title = 'Prescription Medicines';
        $info->first_button_title = 'All Prescription Medicine';
        $info->first_button_route = 'admin.prescription-medicines.index';
        $info->form_route = 'admin.prescription-medicines.store';

        return view('admin.prescription-medicines.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'prescription_id' => 'required|integer',
                    
            'medicine_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new PrescriptionMedicine;
        
        $row->prescription_id = $request->prescription_id;
        
        $row->medicine_id = $request->medicine_id;
        
        $row->save();
        
        return redirect()->route('admin.prescription-medicines.index')
        ->with('success','Prescription Medicine created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Prescription Medicine Details';
        $info = new stdClass();
        $info->title = 'Prescription Medicines Details';
        $info->first_button_title = 'Edit Prescription Medicine';
        $info->first_button_route = 'admin.prescription-medicines.edit';
        $info->second_button_title = 'All Prescription Medicine';
        $info->second_button_route = 'admin.prescription-medicines.index';
        $info->description = '';


        $data = PrescriptionMedicine::findOrFail($id);


        return view('admin.prescription-medicines.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Prescription Medicine Edit';
        $info=new stdClass();
        $info->title = 'Prescription Medicines';
        $info->first_button_title = 'Add Prescription Medicine';
        $info->first_button_route = 'admin.prescription-medicines.create';
        $info->second_button_title = 'All Prescription Medicine';
        $info->second_button_route = 'admin.prescription-medicines.index';
        $info->form_route = 'admin.prescription-medicines.update';
        $info->route_destroy = 'admin.prescription-medicines.destroy';

        $data=PrescriptionMedicine::where('id',$id)->first();

        return view('admin.prescription-medicines.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'prescription_id' => 'required|integer',
                    
            'medicine_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = PrescriptionMedicine::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->prescription_id=$request->prescription_id;
        
        $row->medicine_id=$request->medicine_id;
        
        $row->save();
        
        return redirect()->route('admin.prescription-medicines.show',$id)
        ->with('success','Prescription Medicine updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=PrescriptionMedicine::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.prescription-medicines.index')
        ->with('success','Prescription Medicine deleted successfully!');
    }
}