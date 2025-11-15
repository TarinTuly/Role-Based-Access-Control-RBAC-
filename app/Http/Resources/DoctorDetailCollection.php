<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserDetailShortCollection;
use App\Http\Resources\SlotCollection;
use App\Http\Resources\AppoinmentCollection;
use App\Http\Resources\DoctorProfileDetailCollection;
use App\Http\Resources\DoctorBankDetailCollection;
use App\Http\Resources\DoctorMedicalCategoryCollection;
use App\Http\Resources\DoctorMedicalCertificateCollection;
use App\Http\Resources\DoctorMedicalSpecialityCollection;
use App\Http\Resources\DoctorGovtDetailCollection;
//IMPORT_CLASS
class DoctorDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'title' => $this->title,
            'degree' => $this->degree,
            'institute' => $this->institute,
            'medical_field' => $this->medical_field,
            'chamber_address' => $this->chamber_address,
            'experience_year' => $this->experience_year,
            'consultation_fee' => $this->consultation_fee,
            'followup_fee' => $this->followup_fee,
            'gender' => $this->gender,
            'is_24_7' => $this->is_24_7,
            'user' => new UserDetailShortCollection($this->user),
            'about' => $this->about,
            
            'slots'=> new SlotCollection($this->slots),
            'appoinments'=> new AppoinmentCollection($this->appoinments),
            'doctorProfileDetails'=> new DoctorProfileDetailCollection($this->doctorProfileDetails),
            'doctorBankDetails'=> new DoctorBankDetailCollection($this->doctorBankDetails),
            'doctorMedicalCategories'=> new DoctorMedicalCategoryCollection($this->doctorMedicalCategories),
            'doctorMedicalCertificates'=> new DoctorMedicalCertificateCollection($this->doctorMedicalCertificates),
            'doctorMedicalSpecialities'=> new DoctorMedicalSpecialityCollection($this->doctorMedicalSpecialities),
            'doctorGovtDetails'=> new DoctorGovtDetailCollection($this->doctorGovtDetails),
            //MORE_KEYS
            ];
    }


    public function with($request)
    {
            if ($this->resource === null) 
            {
                return [
                    'success' => false,
                    'result' => false,
                    'status' => 404
                ];
            }
            return [
                'success' => true,
                'result' => true,
                'status' => 200
            ];
    }
}