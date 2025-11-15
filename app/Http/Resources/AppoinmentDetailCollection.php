<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\DoctorDetailShortCollection;
use App\Http\Resources\PatientDetailShortCollection;
use App\Http\Resources\SlotDetailShortCollection;
//IMPORT_CLASS
class AppoinmentDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'status' => $this->status,
            'is_prescription_written' => $this->is_prescription_written,
            'doctor' => new DoctorDetailShortCollection($this->doctor),
            'patient' => new PatientDetailShortCollection($this->patient),
            'slot' => new SlotDetailShortCollection($this->slot),
            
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