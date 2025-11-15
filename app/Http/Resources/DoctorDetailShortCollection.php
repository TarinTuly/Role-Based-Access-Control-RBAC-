<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DoctorDetailShortCollection extends JsonResource
{
    public function toArray($request)
    {
            if ($this->resource === null) 
            {
                return [];
            }
            
            return [
                
            'id' => $this->id,
            'title' => $this->title,
            'degree' => $this->degree,
            'institute' => $this->institute,
            'medical_field' => $this->medical_field,
            'chamber_address' => $this->chamber_address,
            'experience_year' => $this->experience_year,
            'consultation_fee' => $this->consultation_fee,
            'followup_fee' => $this->followup_fee,
            'gender' => $this->gender,
            'is_24_7' => $this->is_24_7,
            'about' => $this->about,
            
            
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