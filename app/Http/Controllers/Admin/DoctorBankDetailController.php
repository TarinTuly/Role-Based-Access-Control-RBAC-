<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\DoctorBankDetail;


class DoctorBankDetailController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:doctor-bank-detail-view|doctor-bank-detail-create|doctor-bank-detail-update|doctor-bank-detail-delete', ['only' => ['index']]);
        $this->middleware('permission:doctor-bank-detail-create', ['only' => ['create','store']]);
        $this->middleware('permission:doctor-bank-detail-update', ['only' => ['edit','update']]);
        $this->middleware('permission:doctor-bank-detail-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Doctor Bank Detail';
        $info=new stdClass();
        $info->title = 'Doctor Bank Details';
        $info->first_button_title = 'Add Doctor Bank Detail';
        $info->first_button_route = 'admin.doctor-bank-details.create';
        $info->route_index = 'admin.doctor-bank-details.index';
        $info->description = 'These all are Doctor Bank Details';


        $with_data=[];

        $data = DoctorBankDetail::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.doctor-bank-details.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Doctor Bank Detail Create';
        $info=new stdClass();
        $info->title = 'Doctor Bank Details';
        $info->first_button_title = 'All Doctor Bank Detail';
        $info->first_button_route = 'admin.doctor-bank-details.index';
        $info->form_route = 'admin.doctor-bank-details.store';

        return view('admin.doctor-bank-details.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'bank_details_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new DoctorBankDetail;
        
        $row->doctor_id = $request->doctor_id;
        
        $row->bank_details_id = $request->bank_details_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-bank-details.index')
        ->with('success','Doctor Bank Detail created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Doctor Bank Detail Details';
        $info = new stdClass();
        $info->title = 'Doctor Bank Details Details';
        $info->first_button_title = 'Edit Doctor Bank Detail';
        $info->first_button_route = 'admin.doctor-bank-details.edit';
        $info->second_button_title = 'All Doctor Bank Detail';
        $info->second_button_route = 'admin.doctor-bank-details.index';
        $info->description = '';


        $data = DoctorBankDetail::findOrFail($id);


        return view('admin.doctor-bank-details.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Doctor Bank Detail Edit';
        $info=new stdClass();
        $info->title = 'Doctor Bank Details';
        $info->first_button_title = 'Add Doctor Bank Detail';
        $info->first_button_route = 'admin.doctor-bank-details.create';
        $info->second_button_title = 'All Doctor Bank Detail';
        $info->second_button_route = 'admin.doctor-bank-details.index';
        $info->form_route = 'admin.doctor-bank-details.update';
        $info->route_destroy = 'admin.doctor-bank-details.destroy';

        $data=DoctorBankDetail::where('id',$id)->first();

        return view('admin.doctor-bank-details.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'bank_details_id' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = DoctorBankDetail::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
        $row->bank_details_id=$request->bank_details_id;
        
        $row->save();
        
        return redirect()->route('admin.doctor-bank-details.show',$id)
        ->with('success','Doctor Bank Detail updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=DoctorBankDetail::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.doctor-bank-details.index')
        ->with('success','Doctor Bank Detail deleted successfully!');
    }
}