<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class AppoinmentCollection extends ResourceCollection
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
            'status' => $data->status,
            'is_prescription_written' => $data->is_prescription_written,
            'doctor_title' => $data?->doctor?->title,
                    'patient_user_id' => $data?->patient?->user_id,
                    'slot_doctor_id' => $data?->slot?->doctor_id,
                    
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