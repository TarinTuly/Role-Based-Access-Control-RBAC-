<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\PatientDetailShortCollection;
//IMPORT_CLASS
class PatientRelativeDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'full_name' => $this->full_name,
            'height' => $this->height,
            'bloodgroup' => $this->bloodgroup,
            'weight' => $this->weight,
            'dob' => $this->dob,
            'gender' => $this->gender,
            'is_under_doctor_care' => $this->is_under_doctor_care,
            'patient' => new PatientDetailShortCollection($this->patient),
            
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