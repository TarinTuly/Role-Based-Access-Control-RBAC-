<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\DoctorDetailShortCollection;
use App\Http\Resources\MedicalCategoryDetailShortCollection;
//IMPORT_CLASS
class DoctorMedicalCategoryDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'doctor' => new DoctorDetailShortCollection($this->doctor),
            'medicalCategory' => new MedicalCategoryDetailShortCollection($this->medicalCategory),
            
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