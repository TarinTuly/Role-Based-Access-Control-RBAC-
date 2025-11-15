<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\DoctorDetailShortCollection;
//IMPORT_CLASS
class DoctorProfileDetailDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'is_personal_profile_created' => $this->is_personal_profile_created,
            'is_professional_profile_created' => $this->is_professional_profile_created,
            'is_availability_details_completed' => $this->is_availability_details_completed,
            'is_bank_details_completed' => $this->is_bank_details_completed,
            'doctor' => new DoctorDetailShortCollection($this->doctor),
            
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