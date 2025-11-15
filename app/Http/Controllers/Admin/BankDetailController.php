<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\BankDetail;


class BankDetailController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:bank-detail-view|bank-detail-create|bank-detail-update|bank-detail-delete', ['only' => ['index']]);
        $this->middleware('permission:bank-detail-create', ['only' => ['create','store']]);
        $this->middleware('permission:bank-detail-update', ['only' => ['edit','update']]);
        $this->middleware('permission:bank-detail-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Bank Detail';
        $info=new stdClass();
        $info->title = 'Bank Details';
        $info->first_button_title = 'Add Bank Detail';
        $info->first_button_route = 'admin.bank-details.create';
        $info->route_index = 'admin.bank-details.index';
        $info->description = 'These all are Bank Details';


        $with_data=[];

        $data = BankDetail::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.bank-details.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Bank Detail Create';
        $info=new stdClass();
        $info->title = 'Bank Details';
        $info->first_button_title = 'All Bank Detail';
        $info->first_button_route = 'admin.bank-details.index';
        $info->form_route = 'admin.bank-details.store';

        return view('admin.bank-details.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'bank_name' => 'required|string',
                    
            'mobile_account' => 'nullable|string',
                    
            'account_holder_name' => 'required|string',
                    
            'address' => 'nullable|string',
                    
            'branch' => 'nullable|string',
                    
            'swift_code' => 'nullable|string',
                    
            'name' => 'required|string',
                    
            'account_number' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new BankDetail;
        
        $row->bank_name = $request->bank_name;
        
        $row->mobile_account = $request->mobile_account;
        
        $row->account_holder_name = $request->account_holder_name;
        
        $row->address = $request->address;
        
        $row->branch = $request->branch;
        
        $row->swift_code = $request->swift_code;
        
        $row->name = $request->name;
        
        $row->account_number = $request->account_number;
        
        $row->save();
        
        return redirect()->route('admin.bank-details.index')
        ->with('success','Bank Detail created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Bank Detail Details';
        $info = new stdClass();
        $info->title = 'Bank Details Details';
        $info->first_button_title = 'Edit Bank Detail';
        $info->first_button_route = 'admin.bank-details.edit';
        $info->second_button_title = 'All Bank Detail';
        $info->second_button_route = 'admin.bank-details.index';
        $info->description = '';


        $data = BankDetail::findOrFail($id);


        return view('admin.bank-details.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Bank Detail Edit';
        $info=new stdClass();
        $info->title = 'Bank Details';
        $info->first_button_title = 'Add Bank Detail';
        $info->first_button_route = 'admin.bank-details.create';
        $info->second_button_title = 'All Bank Detail';
        $info->second_button_route = 'admin.bank-details.index';
        $info->form_route = 'admin.bank-details.update';
        $info->route_destroy = 'admin.bank-details.destroy';

        $data=BankDetail::where('id',$id)->first();

        return view('admin.bank-details.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'bank_name' => 'required|string',
                    
            'mobile_account' => 'nullable|string',
                    
            'account_holder_name' => 'required|string',
                    
            'address' => 'nullable|string',
                    
            'branch' => 'nullable|string',
                    
            'swift_code' => 'nullable|string',
                    
            'name' => 'required|string',
                    
            'account_number' => 'required|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = BankDetail::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->bank_name=$request->bank_name;
        
        $row->mobile_account=$request->mobile_account;
        
        $row->account_holder_name=$request->account_holder_name;
        
        $row->address=$request->address;
        
        $row->branch=$request->branch;
        
        $row->swift_code=$request->swift_code;
        
        $row->name=$request->name;
        
        $row->account_number=$request->account_number;
        
        $row->save();
        
        return redirect()->route('admin.bank-details.show',$id)
        ->with('success','Bank Detail updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=BankDetail::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.bank-details.index')
        ->with('success','Bank Detail deleted successfully!');
    }
}