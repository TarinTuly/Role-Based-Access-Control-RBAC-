<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class DoctorCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return $this->collection->map(function ($data) 
        {
            if ($this->collection->isEmpty()) 
            {
                return [];
            }
            
            return [
                
            'id' => $data->id,
            'title' => $data->title,
            'degree' => $data->degree,
            'institute' => $data->institute,
            'medical_field' => $data->medical_field,
            'chamber_address' => $data->chamber_address,
            'experience_year' => $data->experience_year,
            'consultation_fee' => $data->consultation_fee,
            'followup_fee' => $data->followup_fee,
            'gender' => $data->gender,
            'is_24_7' => $data->is_24_7,
            'user_name' => $data?->user?->name,
                    'about' => $data->about,
            
            ];
        });
    }
    public function with($request)
    {
        if ($this->collection->isEmpty()) 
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