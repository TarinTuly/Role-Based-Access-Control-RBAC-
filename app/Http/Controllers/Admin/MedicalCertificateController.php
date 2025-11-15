<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\MedicalCertificate;


class MedicalCertificateController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:medical-certificate-view|medical-certificate-create|medical-certificate-update|medical-certificate-delete', ['only' => ['index']]);
        $this->middleware('permission:medical-certificate-create', ['only' => ['create','store']]);
        $this->middleware('permission:medical-certificate-update', ['only' => ['edit','update']]);
        $this->middleware('permission:medical-certificate-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Medical Certificate';
        $info=new stdClass();
        $info->title = 'Medical Certificates';
        $info->first_button_title = 'Add Medical Certificate';
        $info->first_button_route = 'admin.medical-certificates.create';
        $info->route_index = 'admin.medical-certificates.index';
        $info->description = 'These all are Medical Certificates';


        $with_data=[];

        $data = MedicalCertificate::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.medical-certificates.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Medical Certificate Create';
        $info=new stdClass();
        $info->title = 'Medical Certificates';
        $info->first_button_title = 'All Medical Certificate';
        $info->first_button_route = 'admin.medical-certificates.index';
        $info->form_route = 'admin.medical-certificates.store';

        return view('admin.medical-certificates.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'number' => 'required|string',
                    
            'name' => 'required|string',
                    
            'key' => 'required|string',
                    
            'url' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new MedicalCertificate;
        
        $row->number = $request->number;
        
        $row->name = $request->name;
        
        $row->key = $request->key;
        
        $row->url = $request->url;
        
        $row->save();
        
        return redirect()->route('admin.medical-certificates.index')
        ->with('success','Medical Certificate created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Medical Certificate Details';
        $info = new stdClass();
        $info->title = 'Medical Certificates Details';
        $info->first_button_title = 'Edit Medical Certificate';
        $info->first_button_route = 'admin.medical-certificates.edit';
        $info->second_button_title = 'All Medical Certificate';
        $info->second_button_route = 'admin.medical-certificates.index';
        $info->description = '';


        $data = MedicalCertificate::findOrFail($id);


        return view('admin.medical-certificates.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Medical Certificate Edit';
        $info=new stdClass();
        $info->title = 'Medical Certificates';
        $info->first_button_title = 'Add Medical Certificate';
        $info->first_button_route = 'admin.medical-certificates.create';
        $info->second_button_title = 'All Medical Certificate';
        $info->second_button_route = 'admin.medical-certificates.index';
        $info->form_route = 'admin.medical-certificates.update';
        $info->route_destroy = 'admin.medical-certificates.destroy';

        $data=MedicalCertificate::where('id',$id)->first();

        return view('admin.medical-certificates.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'number' => 'required|string',
                    
            'name' => 'required|string',
                    
            'key' => 'required|string',
                    
            'url' => 'required|string',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = MedicalCertificate::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->number=$request->number;
        
        $row->name=$request->name;
        
        $row->key=$request->key;
        
        $row->url=$request->url;
        
        $row->save();
        
        return redirect()->route('admin.medical-certificates.show',$id)
        ->with('success','Medical Certificate updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=MedicalCertificate::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.medical-certificates.index')
        ->with('success','Medical Certificate deleted successfully!');
    }
}