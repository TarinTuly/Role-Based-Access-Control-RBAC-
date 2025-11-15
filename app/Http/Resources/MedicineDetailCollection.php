<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\PrescriptionMedicineCollection;
//IMPORT_CLASS
class MedicineDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'generic_name' => $this->generic_name,
            'brand_name' => $this->brand_name,
            'dose_frequency' => $this->dose_frequency,
            'dose_duration' => $this->dose_duration,
            'instruction' => $this->instruction,
            'duration_unit' => $this->duration_unit,
            
            'prescriptionMedicines'=> new PrescriptionMedicineCollection($this->prescriptionMedicines),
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