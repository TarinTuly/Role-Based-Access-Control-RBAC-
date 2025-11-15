<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\PrescriptionDetailShortCollection;
//IMPORT_CLASS
class InvestigationDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'investigation' => $this->investigation,
            'prescription' => new PrescriptionDetailShortCollection($this->prescription),
            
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