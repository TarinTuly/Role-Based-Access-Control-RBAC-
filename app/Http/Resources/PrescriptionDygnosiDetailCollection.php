<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\PrescriptionDetailShortCollection;
use App\Http\Resources\DiagnosiDetailShortCollection;
//IMPORT_CLASS
class PrescriptionDygnosiDetailCollection extends JsonResource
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
            'diagnosi' => new DiagnosiDetailShortCollection($this->diagnosi),
            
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