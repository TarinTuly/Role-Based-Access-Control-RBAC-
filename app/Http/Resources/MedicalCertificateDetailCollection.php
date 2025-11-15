<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\DoctorMedicalCertificateCollection;
//IMPORT_CLASS
class MedicalCertificateDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'number' => $this->number,
            'name' => $this->name,
            'key' => $this->key,
            'url' => $this->url,
            
            'doctorMedicalCertificates'=> new DoctorMedicalCertificateCollection($this->doctorMedicalCertificates),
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