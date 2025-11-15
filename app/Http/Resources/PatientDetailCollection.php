<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserDetailShortCollection;
use App\Http\Resources\DiseaseDetailShortCollection;
use App\Http\Resources\AppoinmentCollection;
use App\Http\Resources\PatientRelativeCollection;
//IMPORT_CLASS
class PatientDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'bloodgroup' => $this->bloodgroup,
            'height' => $this->height,
            'weight' => $this->weight,
            'is_under_doctor_care' => $this->is_under_doctor_care,
            'user' => new UserDetailShortCollection($this->user),
            'disease' => new DiseaseDetailShortCollection($this->disease),
            
            'appoinments'=> new AppoinmentCollection($this->appoinments),
            'patientRelatives'=> new PatientRelativeCollection($this->patientRelatives),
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