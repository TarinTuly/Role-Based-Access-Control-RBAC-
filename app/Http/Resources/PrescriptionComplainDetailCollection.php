<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\PrescriptionDetailShortCollection;
use App\Http\Resources\ComplainDetailShortCollection;
//IMPORT_CLASS
class PrescriptionComplainDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'complain' => $this->complain,
            'prescription' => new PrescriptionDetailShortCollection($this->prescription),
            'complain' => new ComplainDetailShortCollection($this->complain),
            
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