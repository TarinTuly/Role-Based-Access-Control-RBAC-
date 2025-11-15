<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class DoctorProfileDetailCollection extends ResourceCollection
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
            'is_personal_profile_created' => $data->is_personal_profile_created,
            'is_professional_profile_created' => $data->is_professional_profile_created,
            'is_availability_details_completed' => $data->is_availability_details_completed,
            'is_bank_details_completed' => $data->is_bank_details_completed,
            'doctor_name' => $data?->doctor?->name,
                    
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