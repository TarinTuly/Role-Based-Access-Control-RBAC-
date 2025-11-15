<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\DoctorDetailShortCollection;
use App\Http\Resources\AppoinmentCollection;
//IMPORT_CLASS
class SlotDetailCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'date' => $this->date,
            'from' => $this->from,
            'to' => $this->to,
            'is_booked' => $this->is_booked,
            'is_active' => $this->is_active,
            'doctor' => new DoctorDetailShortCollection($this->doctor),
            
            'appoinments'=> new AppoinmentCollection($this->appoinments),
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