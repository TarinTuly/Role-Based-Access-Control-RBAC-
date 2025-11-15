<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\DoctorMedicalCertificate;
use App\Http\Resources\DoctorMedicalCertificateCollection;
use App\Http\Resources\DoctorMedicalCertificateDetailCollection;

class DoctorMedicalCertificateController extends Controller
{

    public function __construct()
    {
        //CONSTRUCT_METHOD
    }



    public function index(Request $request)
    {
        $data = DoctorMedicalCertificate::where('is_active',1);

        if(isset($request->search) && trim($request->search)!='')
        {
            $search_columns = ['id',''];
            $data=keywordBaseSearch(
                $searh_key=$request->search,
                $columns_array=$search_columns,
                $model_query=$data
            );
        }
        
        if($request->doctor_id!='')
        {
            $data=$data->whereHas('doctor', function ($query) use ($request) {
                $query->where('id', $request->doctor_id);
            });
        }
                
        if($request->medical_certificate_name!='')
        {
            $data=$data->whereHas('medicalCertificate', function ($query) use ($request) {
                $query->where('name', $request->medical_certificate_name);
            });
        }
                
        $data =$data->orderBy('id', 'DESC')->get();

        return new DoctorMedicalCertificateCollection($data);
        
    }

    


    public function store(Request $request)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'medical_certificate_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row =new DoctorMedicalCertificate;
        
        $row->doctor_id = $request->doctor_id;
        
        $row->medical_certificate_id = $request->medical_certificate_id;
        
        $row->save();
        
        return apiResponse($result=true,$message='Stored Successfully',$data=null);
    }

    public function show(Request $request,$id)
    {
        $data = DoctorMedicalCertificate::where('id',$id)->where('is_active',1);
        $data =$data->first();
        return new DoctorMedicalCertificateDetailCollection($data);
        
    }

    public function update(Request $request,$id)
    {
        
        $validation_rules=[
            'doctor_id' => 'required|integer',
                    
            'medical_certificate_id' => 'required|integer',
                    
        ];
        
        $validator = Validator::make($request->all(), $validation_rules);

        if ($validator->fails()) 
        {
            $error_arr=$validator->errors()->toArray();
            return apiResponse($result=false,$message='Error',$data=$error_arr,$code=200);
        }
        
        
        $row = DoctorMedicalCertificate::find($id);    
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        $row->doctor_id=$request->doctor_id;
        
        $row->medical_certificate_id=$request->medical_certificate_id;
        
        $row->save();
        
        return apiResponse($result=true,$message='Updated Successfully',$data=null);
    }

    public function destroy(Request $request,$id)
    {
        
        $row=DoctorMedicalCertificate::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return apiResponse($result=false,$message='Not Found',$data=null);
        }
        
        
        
        $row->delete();
        
        return apiResponse($result=true,$message='Deleted Successfully',$data=null);
    }
}