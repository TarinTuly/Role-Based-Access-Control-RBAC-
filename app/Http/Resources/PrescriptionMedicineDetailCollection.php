<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\PrescriptionDetailShortCollection;
use App\Http\Resources\MedicineDetailShortCollection;
//IMPORT_CLASS
class PrescriptionMedicineDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'prescription' => new PrescriptionDetailShortCollection($this->prescription),
            'medicine' => new MedicineDetailShortCollection($this->medicine),
            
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